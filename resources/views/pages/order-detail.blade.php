@php
    use Illuminate\Support\Str;
    $formatCurrency = fn(int $value) => number_format($value, 0, ',', '.');
    $orderIdLabel = sprintf('#%05d', $order->id);
    $placedAt = optional($order->created_at)->timezone('Asia/Jakarta')->format('d M Y, H:i');
    $pickupAt = optional($order->pickup_at)->timezone('Asia/Jakarta');
    $pickupLabel = $order->pickup_label ?? optional($pickupAt)->format('l, d M Y · H:i');
    $statusSteps = [
        ['key' => 'received', 'label' => 'Received'],
        ['key' => 'processed', 'label' => 'In progress'],
        ['key' => 'completed', 'label' => 'Completed'],
    ];
@endphp

<x-layout.app :title="'Order ' . $orderIdLabel">
    <section class="px-6 py-10 w-full">
        <div class="max-w-[1060px] mx-auto space-y-6">
            <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
                <div>
                    <p class="text-sm text-[#6C625B] uppercase tracking-[0.08em]">Order</p>
                    <h1 class="text-3xl font-serif font-semibold text-[#2F241E]">{{ $orderIdLabel }}</h1>
                    <p class="text-sm text-[#6C625B]">Placed on {{ $placedAt }}</p>
                </div>
                <div class="flex items-center gap-3">
                    @if (request()->query('from') === 'queue')
                        <a href="{{ route('queue') }}"
                            class="text-sm text-[#37322F] underline decoration-dotted hover:opacity-80">← Back to
                            Queue</a>
                    @else
                        <a href="{{ route('orders.history') }}"
                            class="text-sm text-[#37322F] underline decoration-dotted hover:opacity-80">← Back to Order
                            History</a>
                    @endif
                </div>
            </div>

            <div class="grid gap-6 lg:grid-cols-3">
                <div class="lg:col-span-2 space-y-6">
                    <div class="bg-white border border-[#E0DEDB] rounded-2xl p-5">
                        <div class="flex items-center justify-between mb-4">
                            <div>
                                <p class="text-[11px] uppercase tracking-[0.08em] text-[#8C7C73]">Current status</p>
                                <p class="text-xl font-serif font-semibold text-[#2F241E]">
                                    {{ ucfirst($order->status) }}
                                </p>
                            </div>
                            <span
                                class="px-3 py-1 rounded-full text-xs font-semibold {{ $order->status === 'completed' ? 'bg-[#E7F7EF] text-[#0F8A4B]' : 'bg-[#F4ECE4] text-[#8C7C73]' }}">
                                {{ ucfirst($order->status) }}
                            </span>
                        </div>
                        <div class="flex flex-col gap-4 md:flex-row md:items-center md:gap-3">
                            @foreach ($statusSteps as $step)
                                @php
                                    $state = $order->status;
                                    $isCompleted = $state === $step['key'];
                                    $isPast =
                                        array_search($step['key'], array_column($statusSteps, 'key')) <
                                        array_search($state, array_column($statusSteps, 'key'));
                                @endphp
                                <div
                                    class="flex flex-col gap-2 flex-1 rounded-2xl border border-[#F0E9E2] p-3 md:flex-row md:items-center md:gap-3 md:border-0 md:p-0">
                                    <div
                                        class="h-10 w-10 rounded-full flex items-center justify-center text-sm font-semibold {{ $isPast || $isCompleted ? 'bg-[#37322F] text-white' : 'bg-[#EFE9E2] text-[#8C7C73]' }}">
                                        {{ $loop->iteration }}
                                    </div>
                                    <div class="flex-1">
                                        <p class="text-sm font-semibold text-[#2F241E]">{{ $step['label'] }}</p>
                                        <p class="text-xs text-[#8C7C73]">
                                            @if ($step['key'] === 'completed')
                                                Tokens earned will be released after completion.
                                            @elseif ($step['key'] === 'processed')
                                                Baristas are preparing your order.
                                            @else
                                                We received your order details.
                                            @endif
                                        </p>
                                    </div>
                                    @if (!$loop->last)
                                        <span class="hidden lg:block h-px flex-1 bg-[#E0DEDB]"></span>
                                    @endif
                                </div>
                            @endforeach
                        </div>

                    </div>

                    <div class="bg-white border border-[#E0DEDB] rounded-2xl p-5">
                        <h2 class="text-xl font-serif font-semibold text-[#2F241E] mb-4">Items</h2>
                        <div class="space-y-4">
                            @foreach ($order->items as $item)
                                <div class="flex items-center justify-between border-b border-[#F0E9E2] pb-3">
                                    <div>
                                        <p class="font-medium text-[#37322F]">
                                            {{ $item->product->name ?? 'Product #' . $item->product_id }}
                                        </p>
                                        <p class="text-xs text-[#8C7C73]">Qty {{ $item->quantity }}</p>
                                    </div>
                                    <div class="text-sm font-semibold text-[#2F241E]">
                                        Rp {{ $formatCurrency($item->line_total_cents) }}
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <div class="border-t border-[#E0DEDB] mt-4 pt-4 space-y-2">
                            <div class="flex items-center justify-between text-sm">
                                <span>Subtotal</span>
                                <span>Rp {{ $formatCurrency($order->subtotal_cents) }}</span>
                            </div>
                            @if ($comboDiscount > 0)
                                <div class="flex items-center justify-between text-sm text-[#0F8A4B]">
                                    <span>Coffee + Donut discount</span>
                                    <span>−Rp {{ $formatCurrency($comboDiscount) }}</span>
                                </div>
                            @endif
                            @if ($order->points_spent > 0)
                                <div class="flex items-center justify-between text-sm text-[#0F8A4B]">
                                    <span>PoC tokens spent ({{ number_format($order->points_spent, 0, ',', '.') }}
                                        PoC)</span>
                                    <span>−Rp {{ $formatCurrency($order->points_spent) }}</span>
                                </div>
                            @endif
                            <div class="flex items-center justify-between text-base font-semibold text-[#2F241E] pt-2">
                                <span>Total paid in cash/cards</span>
                                <span>Rp {{ $formatCurrency($order->total_cents) }}</span>
                            </div>
                        </div>

                        <div class="mt-4 rounded-2xl border border-[#E0DEDB] bg-[#FBFAF9] p-4 space-y-2">
                            <p class="text-sm text-[#37322F] font-semibold">
                                PoC reward after completion: +{{ number_format($order->points_earned, 0, ',', '.') }}
                                PoC
                            </p>
                            <p class="text-xs text-[#8C7C73]">
                                Rewards are minted after the order is marked completed.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="space-y-6">
                    <div class="bg-white border border-[#E0DEDB] rounded-2xl p-5">
                        <h3 class="text-lg font-serif font-semibold text-[#2F241E] mb-3">Pickup details</h3>
                        <div class="space-y-2 text-sm text-[#37322F]">
                            <p class="font-medium">{{ $pickupLabel ?? 'Schedule pending' }}</p>
                            @if ($pickupAt)
                                <p class="text-[#6C625B]">Approx. {{ $pickupAt->format('d M Y, H:i') }} WIB</p>
                            @endif
                            <p class="text-xs text-[#8C7C73]">
                                Mode:
                                {{ $order->pickup_option === 'now' ? 'Pick up immediately' : 'Scheduled pickup' }}
                            </p>
                        </div>
                    </div>

                    <div class="bg-white border border-[#E0DEDB] rounded-2xl p-5 space-y-3">
                        <h3 class="text-lg font-serif font-semibold text-[#2F241E]">Payment</h3>
                        <div class="space-y-2 text-sm text-[#37322F]">
                            <div class="flex justify-between">
                                <span>Method</span>
                                <span class="font-semibold">{{ strtoupper($order->payment_method) }}</span>
                            </div>
                            @if ($order->payment_method === 'crypto')
                                <div class="flex justify-between">
                                    <span>Asset</span>
                                    <span class="font-semibold">{{ $order->crypto_asset ?? '—' }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span>Network</span>
                                    <span class="font-semibold">{{ $order->network ?? 'Arbitrum One' }}</span>
                                </div>
                            @endif
                            <div class="flex justify-between">
                                <span>Cash portion</span>
                                <span class="font-semibold">Rp {{ $formatCurrency($order->total_cents) }}</span>
                            </div>
                        </div>
                        @if ($order->transaction_hash)
                            <div class="text-xs text-[#6C625B] space-y-1">
                                <span>tx hash:</span>
                                <div
                                    class="w-full overflow-x-auto rounded-xl border border-[#E0DEDB] bg-[#F7F4F1] px-3 py-1">
                                    <a href="https://arbiscan.io/tx/{{ $order->transaction_hash }}" target="_blank"
                                        class="block font-mono text-[#2563EB] underline decoration-dotted break-all md:whitespace-nowrap"
                                        title="{{ $order->transaction_hash }}">
                                        {{ $order->transaction_hash }}
                                    </a>
                                </div>
                            </div>
                        @endif
                        @if ($order->poc_burn_tx_hash)
                            <div class="text-xs text-[#6C625B] space-y-1">
                                <span>use PoC tx hash:</span>
                                <div
                                    class="w-full overflow-x-auto rounded-xl border border-[#E0DEDB] bg-[#F7F4F1] px-3 py-1">
                                    <a href="https://arbiscan.io/tx/{{ $order->poc_burn_tx_hash }}" target="_blank"
                                        class="block font-mono text-[#2563EB] underline decoration-dotted break-all md:whitespace-nowrap"
                                        title="{{ $order->poc_burn_tx_hash }}">
                                        {{ $order->poc_burn_tx_hash }}
                                    </a>
                                </div>
                            </div>
                        @endif
                        @if ($order->poc_mint_tx_hash)
                            <div class="text-xs text-[#6C625B] space-y-1">
                                <span>reward mint tx:</span>
                                <div
                                    class="w-full overflow-x-auto rounded-xl border border-[#E0DEDB] bg-[#F7F4F1] px-3 py-1">
                                    <a href="https://arbiscan.io/tx/{{ $order->poc_mint_tx_hash }}" target="_blank"
                                        class="block font-mono text-[#2563EB] underline decoration-dotted break-all md:whitespace-nowrap"
                                        title="{{ $order->poc_mint_tx_hash }}">
                                        {{ $order->poc_mint_tx_hash }}
                                    </a>
                                </div>
                            </div>
                        @endif
                        @if ($order->payment_proof)
                            @php
                                $paymentProofUrl = $order->payment_proof;
                                if (
                                    $paymentProofUrl &&
                                    !Str::startsWith($paymentProofUrl, ['http://', 'https://', '//'])
                                ) {
                                    $paymentProofUrl = asset($paymentProofUrl);
                                }
                            @endphp
                            <a href="{{ $paymentProofUrl }}" target="_blank"
                                class="inline-flex items-center gap-2 rounded-full border border-[#E0DEDB] px-4 py-2 text-sm font-medium text-[#37322F] hover:bg-[#F7F4F1] break-all text-left">
                                <span>View payment proof</span>
                            </a>
                        @endif
                    </div>

                    <div class="bg-white border border-[#E0DEDB] rounded-2xl p-5 text-sm text-[#6C625B]">
                        <p class="font-semibold text-[#37322F] mb-2">Need help?</p>
                        <p>Share this order ID with our barista if you need to adjust pickup time or resend your proof.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>
</x-layout.app>
