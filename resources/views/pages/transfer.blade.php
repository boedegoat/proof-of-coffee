@php
    $balanceNumeric = number_format($balanceRaw / 100, 2, '.', '');
@endphp

<x-layout.app title="Transfer PoC Tokens">
    <section class="py-10 px-4">
        <div class="max-w-xl mx-auto space-y-6">
            <header class="space-y-1">
                <p class="text-xs uppercase tracking-[0.1em] text-[#8C7C73]">PoC wallet</p>
                <h1 class="text-3xl font-serif font-semibold text-[#2F241E]">Transfer PoC tokens</h1>
                <p class="text-sm text-[#6C625B]">Send loyalty tokens to any Arbitrum One address. We’ll use your
                    embedded wallet
                    session to sign and broadcast on-chain.</p>
            </header>

            @if (session('status'))
                <div class="rounded-xl border border-[#A3E5C0] bg-[#F1FCF6] px-4 py-3 text-sm text-[#0F8A4B]">
                    <p class="font-semibold">{{ session('status') }}</p>
                    @if (session('tx_hash'))
                        <a href="https://arbiscan.io/tx/{{ session('tx_hash') }}" target="_blank"
                            class="underline text-[#0F8A4B]/80">View transaction on Arbiscan</a>
                    @endif
                </div>
            @endif

            @if ($errors->any())
                <div class="rounded-xl border border-[#FCD2D2] bg-[#FEF5F5] px-4 py-3 text-sm text-[#A02222]">
                    <ul class="list-disc pl-4 space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="rounded-2xl border border-[#E0DEDB] bg-white p-4 flex flex-col gap-2">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-xs uppercase tracking-[0.1em] text-[#8C7C73]">Available balance</p>
                        <p class="text-2xl font-serif font-semibold text-[#2F241E]">
                            {{ $balanceDisplay }} <span class="text-base font-sans">PoC</span>
                        </p>
                    </div>
                    @if ($walletExplorerUrl)
                        <a href="{{ $walletExplorerUrl }}" target="_blank"
                            class="inline-flex items-center gap-2 rounded-full border border-[#E0DEDB] px-3 py-1.5 text-xs font-semibold text-[#37322F] hover:bg-[#F7F4F1]">
                            View on Arbiscan
                        </a>
                    @endif
                </div>
                <p class="text-xs text-[#6C625B]">Network: Arbitrum One • Token contract managed by PoC Vault</p>
            </div>

            <div class="rounded-2xl border border-[#E0DEDB] bg-white p-5 space-y-4">
                <form action="{{ route('transfer.submit') }}" method="POST" class="space-y-4">
                    @csrf
                    <div class="space-y-1">
                        <label for="recipient" class="text-sm font-medium text-[#2F241E]">Recipient address</label>
                        <input type="text" id="recipient" name="recipient" value="{{ old('recipient') }}"
                            placeholder="0x..." required
                            class="w-full rounded-xl border border-[#E0DEDB] px-4 py-3 text-sm focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#C37D4F]" />
                        <p class="text-xs text-[#8C7C73]">Only standard 0x-prefixed EVM addresses are accepted.</p>
                    </div>

                    <div class="space-y-1">
                        <label for="amount" class="text-sm font-medium text-[#2F241E]">Amount (PoC tokens)</label>
                        <input type="number" step="0.01" min="0.01" max="{{ $balanceNumeric }}" id="amount"
                            name="amount" value="{{ old('amount') }}" placeholder="0.00" required
                            class="w-full rounded-xl border border-[#E0DEDB] px-4 py-3 text-sm focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#C37D4F]" />
                        <p class="text-xs text-[#8C7C73]">Maximum transferable: {{ $balanceDisplay }} PoC</p>
                    </div>

                    <button type="submit"
                        class="w-full rounded-full bg-[#37322F] px-4 py-3 text-sm font-semibold text-white hover:opacity-90">
                        Transfer tokens
                    </button>
                </form>
            </div>

            @if ($walletExplorerUrl)
                <p class="text-xs text-[#6C625B]">
                    Need to review past transfers? <a href="{{ $walletExplorerUrl }}" target="_blank"
                        class="underline text-[#6C625B]">Open your wallet on Arbiscan</a> to see the full on-chain
                    history.
                </p>
            @endif
        </div>
    </section>
</x-layout.app>
