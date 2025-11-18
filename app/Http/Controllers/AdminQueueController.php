<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\BlockchainClient;
use App\Support\PoCTokenFormatter;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AdminQueueController extends Controller
{
    public function index(Request $request)
    {
        abort_unless($request->user()?->is_admin, 403);

        $filters = [
            'q' => $request->query('q', ''),
            'status' => $request->query('status', ''),
            'sort' => $request->query('sort', 'recent'),
        ];

        $orders = Order::with('user')
            ->when($filters['q'], function ($query, $search) {
                $query->where(function ($builder) use ($search) {
                    $builder->whereHas('user', function ($userQuery) use ($search) {
                        $userQuery->where('name', 'ILIKE', "%{$search}%")
                            ->orWhere('email', 'ILIKE', "%{$search}%")
                            ->orWhere('phone_number', 'ILIKE', "%{$search}%")
                            ->orWhere('wallet_address', 'ILIKE', "%{$search}%");
                    });

                    if (ctype_digit($search)) {
                        $builder->orWhere('id', (int) $search);
                    }
                });
            })
            ->when($filters['status'], fn($query, $status) => $query->where('status', $status))
            ->when($filters['sort'] === 'oldest', fn($query) => $query->orderBy('id'))
            ->when($filters['sort'] === 'amount', fn($query) => $query->orderByDesc('total_cents'))
            ->when($filters['sort'] === 'pickup', fn($query) => $query->orderBy('pickup_at'))
            ->when(
                !in_array($filters['sort'], ['oldest', 'amount', 'pickup'], true),
                fn($query) => $query->orderByDesc('id'),
            )
            ->paginate(10)
            ->withQueryString();

        $statusOptions = ['received', 'processed', 'completed', 'cancelled'];

        return view('pages.queue', [
            'orders' => $orders,
            'filters' => $filters,
            'statusOptions' => $statusOptions,
        ]);
    }

    public function update(Request $request, Order $order, BlockchainClient $blockchainClient)
    {
        abort_unless($request->user()?->is_admin, 403);

        $validated = $request->validate([
            'status' => ['required', Rule::in(['received', 'processed', 'completed', 'cancelled'])],
        ]);

        $previousStatus = $order->status;
        $order->update(['status' => $validated['status']]);

        if ($previousStatus !== 'completed' && $validated['status'] === 'completed') {
            $user = $order->user;
            if ($user?->wallet_address) {
                $claimAmount = $this->toRawTokenValue($order->points_earned);
                $burnAmount = $this->toRawTokenValue($order->points_spent);

                if ($claimAmount > 0 || $burnAmount > 0) {
                    try {
                        $txHash = $blockchainClient->vaultMarkOrderCompleted(
                            $user->wallet_address,
                            (string) $claimAmount,
                            (string) $burnAmount,
                        );

                        if (! empty($txHash)) {
                            $order->update(['poc_mint_tx_hash' => $txHash]);
                        }
                    } catch (\Throwable $exception) {
                        report($exception);
                    }
                }
            }
        }

        return back()->with('status', 'Order status updated.');
    }

    private function toRawTokenValue(?int $tokens): int
    {
        if (! $tokens || $tokens <= 0) {
            return 0;
        }

        return $tokens * (10 ** PoCTokenFormatter::TOKEN_DECIMALS);
    }
}
