@php
    $statusStyles = [
        'received' => 'bg-[#FFF6E5] text-[#B5471B]',
        'processed' => 'bg-[#E0EAFF] text-[#1D4ED8]',
        'completed' => 'bg-[#E5F9EF] text-[#0F8A4B]',
        'cancelled' => 'bg-[#FEE2E2] text-[#B42318]',
    ];
@endphp

<x-layout.app title="Order Queue">
    <section class="py-10 px-4 w-full">
        <div class="max-w-5xl mx-auto space-y-6">
            <header class="space-y-2">
                <p class="text-xs uppercase tracking-[0.2em] text-[#8C7C73]">Admin queue</p>
                <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-2">
                    <div>
                        <h1 class="text-3xl font-serif font-semibold text-[#2F241E]">Orders & Pickup Queue</h1>
                    </div>
                </div>
            </header>

            <form method="GET"
                class="rounded-2xl border border-[#E0DEDB] bg-white p-4 flex flex-col gap-3 md:flex-row md:items-end md:gap-4">
                <div class="flex-1 space-y-1">
                    <label class="text-xs uppercase tracking-[0.2em] text-[#8C7C73]">Search</label>
                    <input type="text" name="q" placeholder="Name, email, phone, wallet or order id"
                        value="{{ $filters['q'] }}"
                        class="w-full rounded-xl border border-[#E0DEDB] px-4 py-2.5 text-sm focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#C37D4F]" />
                </div>
                <div class="space-y-1">
                    <label class="text-xs uppercase tracking-[0.2em] text-[#8C7C73]">Status</label>
                    <select name="status"
                        class="rounded-xl border border-[#E0DEDB] px-3 py-2 text-sm focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#C37D4F]">
                        <option value="">All</option>
                        @foreach ($statusOptions as $status)
                            <option value="{{ $status }}" @selected($filters['status'] === $status)>
                                {{ ucfirst($status) }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="space-y-1">
                    <label class="text-xs uppercase tracking-[0.2em] text-[#8C7C73]">Sort</label>
                    <select name="sort"
                        class="rounded-xl border border-[#E0DEDB] px-3 py-2 text-sm focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#C37D4F]">
                        <option value="recent" @selected($filters['sort'] === 'recent')>Newest</option>
                        <option value="oldest" @selected($filters['sort'] === 'oldest')>Oldest</option>
                        <option value="amount" @selected($filters['sort'] === 'amount')>Largest total</option>
                        <option value="pickup" @selected($filters['sort'] === 'pickup')>Pickup time</option>
                    </select>
                </div>
                <button type="submit"
                    class="rounded-full bg-[#37322F] text-white px-5 py-2 text-sm font-semibold hover:opacity-90">Apply</button>
            </form>

            @if (session('status'))
                <div class="rounded-2xl border border-[#A3E5C0] bg-[#F1FCF6] px-4 py-3 text-sm text-[#0F8A4B]">
                    {{ session('status') }}
                </div>
            @endif

            @forelse ($orders as $order)
                <article class="rounded-2xl border border-[#E0DEDB] bg-white p-5 space-y-4">
                    <div class="flex flex-col gap-2 md:flex-row md:items-center md:justify-between">
                        <div>
                            <p class="text-xs uppercase tracking-[0.2em] text-[#8C7C73]">Order #{{ $order->id }}</p>
                            <p class="text-sm text-[#6C625B]">Placed
                                {{ $order->created_at->timezone('Asia/Jakarta')->format('d M Y, H:i') }}</p>
                        </div>
                        <span
                            class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-semibold {{ $statusStyles[$order->status] ?? 'bg-[#E5E7EB] text-[#374151]' }}">
                            {{ ucfirst($order->status) }}
                        </span>
                    </div>

                    <div class="grid gap-4 md:grid-cols-2">
                        <div class="space-y-2">
                            <p class="text-xs uppercase tracking-[0.2em] text-[#8C7C73]">Customer</p>
                            <p class="text-sm font-semibold text-[#2F241E]">
                                {{ optional($order->user)->name ?? 'Unknown user' }}</p>
                            <p class="text-xs text-[#6C625B]">{{ optional($order->user)->email ?? 'No email' }}</p>
                            <p class="text-xs text-[#6C625B]">Phone: {{ optional($order->user)->phone_number ?? '—' }}
                            </p>
                            <p class="text-xs text-[#6C625B]">
                                Wallet:
                                @if (optional($order->user)->wallet_address)
                                    <code class="font-mono text-xs bg-[#F7F4F1] px-2 py-1 rounded-lg">
                                        {{ optional($order->user)->wallet_address }}
                                    </code>
                                @else
                                    —
                                @endif
                            </p>
                        </div>
                        <div class="space-y-2">
                            <p class="text-xs uppercase tracking-[0.2em] text-[#8C7C73]">Pickup</p>
                            <p class="text-sm text-[#2F241E]">
                                {{ $order->pickup_label ?? 'Schedule pending' }}
                            </p>
                            <p class="text-xs text-[#6C625B]">
                                {{ $order->pickup_option === 'now' ? 'Immediate pickup' : 'Scheduled pickup' }}
                            </p>
                            <p class="text-xs text-[#6C625B]">Payment: {{ strtoupper($order->payment_method) }}</p>
                        </div>
                    </div>

                    <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
                        <div>
                            <p class="text-sm font-semibold text-[#2F241E]">Total: Rp
                                {{ number_format($order->total_cents, 0, ',', '.') }}</p>
                            <p class="text-xs text-[#6C625B]">Earned: {{ number_format($order->points_earned) }} PoC •
                                Spent:
                                {{ number_format($order->points_spent) }} PoC</p>
                        </div>

                        <div class="flex flex-col md:flex-row gap-2">
                            <a href="{{ route('orders.show', ['order' => $order->id, 'from' => 'queue']) }}"
                                class="rounded-full border border-[#E0DEDB] px-4 py-2 text-xs font-semibold text-[#37322F] hover:bg-[#F7F4F1] text-center">View
                                order</a>
                            <form method="POST" action="{{ route('queue.update', $order) }}" class="status-form">
                                @csrf
                                @method('PATCH')
                                <div class="flex items-center gap-2">
                                    <select name="status"
                                        class="rounded-xl border border-[#E0DEDB] px-3 py-2 text-xs focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#C37D4F]">
                                        @foreach ($statusOptions as $status)
                                            <option value="{{ $status }}" @selected($order->status === $status)>
                                                {{ ucfirst($status) }}</option>
                                        @endforeach
                                    </select>
                                    <button type="submit"
                                        class="rounded-full bg-[#37322F] px-4 py-2 text-xs font-semibold text-white hover:opacity-90">Update</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </article>
            @empty
                <div class="rounded-2xl border border-[#E0DEDB] bg-white p-6 text-center text-sm text-[#6C625B]">
                    No orders match your filters.
                </div>
            @endforelse

            {{ $orders->links() }}
        </div>
    </section>

    @push('scripts')
        <script>
            document.querySelectorAll('.status-form').forEach((form) => {
                form.addEventListener('submit', (event) => {
                    const select = form.querySelector('select[name="status"]');
                    const label = select?.selectedOptions?.[0]?.textContent ?? 'this status';
                    if (!confirm(`Update order to ${label.trim()}?`)) {
                        event.preventDefault();
                    }
                });
            });
        </script>
    @endpush
</x-layout.app>
