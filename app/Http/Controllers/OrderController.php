<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Services\BlockchainClient;
use App\Support\PoCTokenFormatter;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class OrderController extends Controller
{
    public function store(Request $request, BlockchainClient $blockchainClient)
    {
        $user = $request->user();

        $itemsPayload = $this->decodeJson($request->input('items'));
        if (! is_array($itemsPayload) || count($itemsPayload) === 0) {
            throw ValidationException::withMessages([
                'items' => 'Your cart is empty.',
            ]);
        }

        $pickupPayload = $this->decodeJson($request->input('pickup'));
        if (
            ! is_array($pickupPayload) ||
            empty($pickupPayload['date']) ||
            empty($pickupPayload['time'])
        ) {
            throw ValidationException::withMessages([
                'pickup' => 'Pickup time is required before checkout.',
            ]);
        }

        $validated = $request->validate([
            'payment_method' => ['required', Rule::in(['QRIS', 'crypto'])],
            'poc_tokens_to_use' => ['nullable', 'integer', 'min:0'],
            'transaction_hash' => ['nullable', 'string', 'max:191'],
            'crypto_asset' => ['required_if:payment_method,crypto', 'nullable', Rule::in(['ETH', 'USDT', 'USDC'])],
            'network' => ['nullable', 'string', 'max:50'],
            'payment_proof' => ['required', 'file', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ], [
            'payment_proof.required' => 'Upload your payment proof before finishing checkout.',
        ]);

        $normalizedItems = collect($itemsPayload)->map(function ($item) {
            $productId = (int) ($item['id'] ?? $item['product_id'] ?? 0);
            $quantity = (int) ($item['quantity'] ?? 0);

            if ($productId <= 0 || $quantity <= 0) {
                throw ValidationException::withMessages([
                    'items' => 'Invalid product data in cart.',
                ]);
            }

            return [
                'id' => $productId,
                'quantity' => min($quantity, 50),
            ];
        });

        $productIds = $normalizedItems->pluck('id')->unique()->values();
        $products = Product::whereIn('id', $productIds)->get()->keyBy('id');

        if ($products->count() !== $productIds->count()) {
            throw ValidationException::withMessages([
                'items' => 'Some products in your cart are no longer available.',
            ]);
        }

        [$orderItems, $subtotal, $comboDiscount] = $this->buildOrderItems($normalizedItems, $products);
        $subtotalAfterDiscount = max(0, $subtotal - $comboDiscount);

        $requestedTokens = max(0, (int) ($validated['poc_tokens_to_use'] ?? 0));
        $walletBalance = $this->resolveWalletBalance($user->wallet_address, $blockchainClient);
        $tokensToUse = min($requestedTokens, $walletBalance, $subtotalAfterDiscount);
        $cashPortion = $subtotalAfterDiscount - $tokensToUse;
        $pointsEarned = (int) floor($cashPortion * 0.10);

        $walletToken = $request->cookie('wallet_token');
        if ($tokensToUse > 0) {
            if (! $user->wallet_address) {
                throw ValidationException::withMessages([
                    'wallet' => 'Wallet address is required when spending PoC tokens.',
                ]);
            }

            if (! $walletToken) {
                throw ValidationException::withMessages([
                    'wallet' => 'Wallet session expired. Please reconnect your wallet before using PoC tokens.',
                ]);
            }
        }

        $pickupAt = $this->parsePickup($pickupPayload);
        $pickupMode = $pickupPayload['mode'] ?? null;
        $pickupOption = $pickupMode === 'now' ? 'now' : 'scheduled';
        $pickupLabel = $pickupPayload['label'] ?? ($pickupAt?->translatedFormat('l, d M Y H:i') ?? null);

        $paymentProofUrl = $this->storePaymentProof($request);
        $transactionHash = $validated['payment_method'] === 'crypto'
            ? ($validated['transaction_hash'] ?? null)
            : null;
        $network = $validated['payment_method'] === 'crypto'
            ? ($validated['network'] ?? 'Arbitrum One')
            : null;

        $cryptoAsset = $validated['payment_method'] === 'crypto'
            ? ($validated['crypto_asset'] ?? null)
            : null;

        $order = DB::transaction(function () use (
            $user,
            $validated,
            $cashPortion,
            $subtotal,
            $comboDiscount,
            $tokensToUse,
            $pointsEarned,
            $orderItems,
            $paymentProofUrl,
            $transactionHash,
            $pickupAt,
            $pickupOption,
            $pickupLabel,
            $cryptoAsset,
            $network,
            $walletToken,
            $blockchainClient
        ) {
            $order = Order::create([
                'user_id' => $user->id,
                'pickup_option' => $pickupOption,
                'pickup_at' => $pickupAt,
                'pickup_label' => $pickupLabel,
                'status' => 'received',
                'payment_method' => $validated['payment_method'],
                'transaction_hash' => $transactionHash,
                'payment_proof' => $paymentProofUrl,
                'crypto_asset' => $cryptoAsset,
                'network' => $network,
                'subtotal_cents' => $subtotal,
                'total_cents' => $cashPortion,
                'points_spent' => $tokensToUse,
                'points_earned' => $pointsEarned,
            ]);

            $itemsToInsert = collect($orderItems)->map(function ($item) use ($order) {
                return array_merge($item, [
                    'order_id' => $order->id,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            })->all();

            OrderItem::insert($itemsToInsert);

            if ($tokensToUse > 0) {
                $rawTokensToUse = $this->toRawTokenValue($tokensToUse);
                $permit = $blockchainClient->signTypedDataForPoCPermit(
                    $walletToken,
                    $user->wallet_address,
                    $rawTokensToUse,
                );

                $burnTxHash = $blockchainClient->vaultUsePoints(
                    $user->wallet_address,
                    $rawTokensToUse,
                    (int) $permit['v'],
                    (string) $permit['r'],
                    (string) $permit['s'],
                );

                $order->update([
                    'poc_burn_tx_hash' => $burnTxHash,
                ]);
            }

            return $order;
        });

        return response()->json([
            'message' => 'Order created successfully.',
            'redirect_url' => route('orders.show', $order),
        ]);
    }

    public function show(Request $request, Order $order)
    {
        $this->authorizeAccess($request, $order);

        $order->load('items.product');
        $discount = $this->computeComboDiscountFromOrder($order);

        return view('pages.order-detail', [
            'order' => $order,
            'comboDiscount' => $discount,
        ]);
    }

    public function history(Request $request)
    {
        $orders = Order::where('user_id', $request->user()->id)
            ->orderByDesc('id')
            ->paginate(10);

        return view('pages.order-history', compact('orders'));
    }

    private function decodeJson(?string $value): mixed
    {
        if ($value === null || $value === '') {
            return null;
        }

        return json_decode($value, true);
    }

    private function buildOrderItems(Collection $items, Collection $products): array
    {
        $subtotal = 0;
        $coffeeQty = 0;
        $donutQty = 0;

        $lines = $items->map(function ($item) use ($products, &$subtotal, &$coffeeQty, &$donutQty) {
            $product = $products[$item['id']];
            $quantity = $item['quantity'];
            $lineTotal = $product->price_cents * $quantity;
            $subtotal += $lineTotal;

            $type = strtolower((string) $product->type);
            if (str_contains($type, 'coffee')) {
                $coffeeQty += $quantity;
            }
            if (str_contains($type, 'donut')) {
                $donutQty += $quantity;
            }

            return [
                'product_id' => $product->id,
                'unit_price_cents' => $product->price_cents,
                'quantity' => $quantity,
                'line_total_cents' => $lineTotal,
            ];
        });

        $pairs = min($coffeeQty, $donutQty);
        $comboDiscount = max(0, $pairs * 2000);

        return [$lines, $subtotal, $comboDiscount];
    }

    private function resolveWalletBalance(?string $walletAddress, BlockchainClient $blockchainClient): int
    {
        if (! $walletAddress) {
            return 0;
        }

        try {
            $raw = $blockchainClient->pocTokenBalanceOf($walletAddress);

            return PoCTokenFormatter::toWholeTokens($raw);
        } catch (\Throwable $exception) {
            report($exception);

            return 0;
        }
    }

    private function parsePickup(array $pickupPayload): ?Carbon
    {
        try {
            $iso = $pickupPayload['iso'] ?? ($pickupPayload['date'] . 'T' . $pickupPayload['time']);

            return Carbon::parse($iso, 'Asia/Jakarta')->setTimezone(config('app.timezone'));
        } catch (\Throwable $exception) {
            report($exception);

            return null;
        }
    }

    private function storePaymentProof(Request $request): ?string
    {
        if (! $request->hasFile('payment_proof')) {
            return null;
        }

        $path = $request->file('payment_proof')->store('payment-proofs', 'public');

        return asset('storage/' . $path);
    }

    private function computeComboDiscountFromOrder(Order $order): int
    {
        $order->loadMissing('items.product');

        $coffeeQty = 0;
        $donutQty = 0;

        foreach ($order->items as $item) {
            $type = strtolower((string) optional($item->product)->type);
            if (str_contains($type, 'coffee')) {
                $coffeeQty += $item->quantity;
            }
            if (str_contains($type, 'donut')) {
                $donutQty += $item->quantity;
            }
        }

        $pairs = min($coffeeQty, $donutQty);

        return max(0, $pairs * 2000);
    }

    private function authorizeAccess(Request $request, Order $order): void
    {
        $user = $request->user();

        if ($user->is_admin) {
            return;
        }

        abort_unless($order->user_id === $user->id, 403);
    }

    private function toRawTokenValue(int $wholeTokens): string
    {
        if ($wholeTokens <= 0) {
            return "0";
        }

        $decimals = PoCTokenFormatter::TOKEN_DECIMALS;
        $multiplier = 10 ** $decimals;

        return (string) ($wholeTokens * $multiplier);
    }
}
