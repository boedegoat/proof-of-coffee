<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Carbon\Carbon;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $query = Order::with('items.product')->orderByDesc('id');

        if (! $user->is_admin) {
            $query->where('user_id', $user->id);
        }

        return $query->paginate(20);
    }

    public function show(Request $request, Order $order)
    {
        $user = $request->user();
        if (! $user->is_admin && $order->user_id !== $user->id) {
            abort(403);
        }

        return $order->load('items.product');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'pickup_option' => ['required', Rule::in(['asap', 'later_today', 'tomorrow'])],
            'pickup_at' => ['required_if:pickup_option,later_today,tomorrow', 'nullable', 'date'],
            'payment_method' => ['required', Rule::in(['QRIS', 'crypto'])],
            'payment_proof' => ['required_if:payment_method,QRIS', 'nullable', 'file', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'transactionHash' => ['required_if:payment_method,crypto', 'nullable', 'string', 'max:191'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['required', 'integer', 'exists:products,id'],
            'items.*.quantity' => ['required', 'integer', 'min:1', 'max:50'],
            'items.*.eligible_for_points' => ['nullable', 'boolean'],
            'redeem_points' => ['nullable', 'boolean'],
        ]);

        // Enforce pickup_at alignment with pickup_option in GMT+7 (Asia/Jakarta)
        $timezone = 'Asia/Jakarta';
        $nowJakarta = now($timezone);
        $todayJakarta = $nowJakarta->toDateString();
        $tomorrowJakarta = $nowJakarta->copy()->addDay()->toDateString();

        if (($validated['pickup_option'] === 'later_today' || $validated['pickup_option'] === 'tomorrow') && ! empty($validated['pickup_at'])) {
            $pickupAt = Carbon::parse($validated['pickup_at'])->setTimezone($timezone);
            $pickupAtDate = $pickupAt->toDateString();

            // must not be in the past
            if ($pickupAt->lessThan($nowJakarta)) {
                return response()->json([
                    'message' => 'Invalid pickup_at. Time cannot be in the past (GMT+7).',
                    'errors' => [
                        'pickup_at' => ['pickup_at must be equal or after current time (GMT+7).'],
                    ],
                ], 422);
            }

            if ($validated['pickup_option'] === 'later_today' && $pickupAtDate !== $todayJakarta) {
                return response()->json([
                    'message' => 'Invalid pickup_at for later_today. Use a time today in GMT+7.',
                    'errors' => [
                        'pickup_at' => ['pickup_at must be today (GMT+7) when pickup_option is later_today.'],
                    ],
                ], 422);
            }

            if ($validated['pickup_option'] === 'tomorrow' && $pickupAtDate !== $tomorrowJakarta) {
                return response()->json([
                    'message' => 'Invalid pickup_at for tomorrow. Use a time tomorrow in GMT+7.',
                    'errors' => [
                        'pickup_at' => ['pickup_at must be tomorrow (GMT+7) when pickup_option is tomorrow.'],
                    ],
                ], 422);
            }

            // Business hours window: 09:00–17:00 (inclusive) in GMT+7
            $startWindow = $pickupAt->copy()->setTime(9, 0, 0);
            $endWindow = $pickupAt->copy()->setTime(17, 0, 0);
            if ($pickupAt->lt($startWindow) || $pickupAt->gt($endWindow)) {
                return response()->json([
                    'message' => 'Invalid pickup_at time window. Use a time between 09:00 and 17:00 (GMT+7).',
                    'errors' => [
                        'pickup_at' => ['pickup_at must be between 09:00 and 17:00 (GMT+7).'],
                    ],
                ], 422);
            }
        }

        $user = $request->user();

        return DB::transaction(function () use ($validated, $user, $request) {
            $productIds = collect($validated['items'])->pluck('product_id')->all();
            $products = Product::whereIn('id', $productIds)->get()->keyBy('id');

            $subtotal = 0;
            $eligibleSubtotal = 0;
            foreach ($validated['items'] as $idx => $item) {
                $product = $products[$item['product_id']];
                $line = $product->price_cents * $item['quantity'];
                $subtotal += $line;
                $eligible = array_key_exists('eligible_for_points', $item) ? (bool) $item['eligible_for_points'] : true;
                if ($eligible) {
                    $eligibleSubtotal += $line;
                }
            }

            // Handle optional payment proof upload (QRIS only)
            $paymentProofUrl = null;
            if ($request->hasFile('payment_proof')) {
                $path = $request->file('payment_proof')->store('payment-proofs', 'public');
                $paymentProofUrl = asset('storage/' . $path);
            }

            // Handle crypto transaction hash (crypto only)
            $txHash = null;
            if (($validated['payment_method'] ?? null) === 'crypto') {
                $txHash = $validated['transactionHash'] ?? null;
            }

            // Apply points redemption (cannot exceed eligible subtotal)
            $redeem = (bool) ($validated['redeem_points'] ?? false);
            $pointsToUse = 0;
            if ($redeem && $user->loyalty_points > 0) {
                $pointsToUse = (int) min($user->loyalty_points, $eligibleSubtotal);
            }

            $totalAfterPoints = max(0, $subtotal - $pointsToUse);
            $pointsEarned = (int) floor($eligibleSubtotal * 0.10); // 10% of eligible subtotal

            $order = Order::create([
                'user_id' => $user->id,
                'pickup_option' => $validated['pickup_option'],
                'pickup_at' => $validated['pickup_at'] ?? null,
                'status' => 'received',
                'payment_method' => $validated['payment_method'],
                'transaction_hash' => $txHash,
                'payment_proof' => $paymentProofUrl,
                'subtotal_cents' => $subtotal,
                'total_cents' => $totalAfterPoints,
                'points_spent' => $pointsToUse,
                'points_earned' => $pointsEarned,
            ]);

            $itemsToCreate = [];
            foreach ($validated['items'] as $item) {
                $product = $products[$item['product_id']];
                $line = $product->price_cents * $item['quantity'];
                $itemsToCreate[] = [
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'unit_price_cents' => $product->price_cents,
                    'quantity' => $item['quantity'],
                    'line_total_cents' => $line,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }

            OrderItem::insert($itemsToCreate);

            // Deduct redeemed points immediately
            if ($pointsToUse > 0) {
                $user->decrement('loyalty_points', $pointsToUse);
            }

            return $order->load('items.product');
        });
    }

    public function updateStatus(Request $request, Order $order)
    {
        $request->validate([
            'status' => ['required', Rule::in(['received', 'processed', 'completed'])],
        ]);

        $prevStatus = $order->status;
        $newStatus = $request->input('status');
        $order->update(['status' => $newStatus]);

        // Credit points when transitioning to completed; points do not expire
        if ($prevStatus !== 'completed' && $newStatus === 'completed') {
            $points = (int) ($order->points_earned ?? 0);
            if ($points > 0) {
                $order->user()->increment('loyalty_points', $points);
            }
        }

        return $order;
    }

    // payment_proof is now handled within store()
}
