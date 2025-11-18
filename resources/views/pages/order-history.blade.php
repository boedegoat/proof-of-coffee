@php
    $formatCurrency = fn (int $value) => number_format($value, 0, ',', '.');
@endphp

<x-layout.app title="Order History - Proof of Coffee">
    <section class="px-6 py-10 w-full">
        <div class="max-w-[1060px] mx-auto space-y-6">
            <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <p class="text-sm text-[#6C625B] uppercase tracking-[0.08em]">Account</p>
                    <h1 class="text-3xl font-serif font-semibold text-[#2F241E]">Order History</h1>
                    <p class="text-sm text-[#6C625B]">Track every Proof of Coffee transaction.</p>
                </div>
                <a href="{{ route('order') }}"
                    class="inline-flex items-center gap-2 rounded-full border border-[#E0DEDB] px-4 py-2 text-sm font-medium text-[#37322F] hover:bg-[#F7F4F1]">←
                    Back to Order Page</a>
            </div>

            @if ($orders->isEmpty())
                <div class="rounded-2xl border border-dashed border-[#E0DEDB] bg-white px-6 py-10 text-center">
                    <p class="text-xl font-serif font-semibold text-[#2F241E] mb-2">No orders yet</p>
                    <p class="text-sm text-[#6C625B] mb-4">Create your first order to start earning PoC tokens.</p>
                    <a href="{{ route('order') }}"
                        class="inline-flex items-center gap-2 rounded-full bg-[#37322F] text-white px-4 py-2 text-sm font-medium hover:opacity-90">Shop
                        now</a>
                </div>
            @else
                <div class="bg-white border border-[#E0DEDB] rounded-2xl overflow-hidden">
                    <div class="divide-y divide-[#F0E9E2]">
                        @foreach ($orders as $order)
                            @php
                                $orderLabel = sprintf('#%05d', $order->id);
                                $placedAt = optional($order->created_at)
                                    ->timezone('Asia/Jakarta')
                                    ->format('d M Y, H:i');
                                $statusClass = match ($order->status) {
                                    'completed' => 'bg-[#E7F7EF] text-[#0F8A4B]',
                                    'processed' => 'bg-[#FFF7E6] text-[#B5471B]',
                                    default => 'bg-[#F4ECE4] text-[#8C7C73]',
                                };
                            @endphp
                            <a href="{{ route('orders.show', $order) }}"
                                class="flex flex-col gap-3 p-5 hover:bg-[#FBFAF9] transition sm:flex-row sm:items-center sm:justify-between">
                                <div>
                                    <p class="text-base font-semibold text-[#2F241E]">{{ $orderLabel }}</p>
                                    <p class="text-xs text-[#8C7C73]">Placed {{ $placedAt }}</p>
                                </div>
                                <div class="flex flex-1 flex-col gap-2 sm:flex-row sm:items-center sm:justify-end sm:gap-6 text-sm text-[#37322F]">
                                    <div>
                                        <p class="text-xs text-[#8C7C73]">Cash total</p>
                                        <p class="font-semibold">Rp {{ $formatCurrency($order->total_cents) }}</p>
                                    </div>
                                    <div>
                                        <p class="text-xs text-[#8C7C73]">PoC earn</p>
                                        <p class="font-semibold">+{{ number_format($order->points_earned, 0, ',', '.') }} PoC</p>
                                    </div>
                                    <div class="flex items-center gap-2">
                                        <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $statusClass }}">
                                            {{ ucfirst($order->status) }}
                                        </span>
                                    </div>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </div>

                <div>
                    {{ $orders->links() }}
                </div>
            @endif
        </div>
    </section>
</x-layout.app>

