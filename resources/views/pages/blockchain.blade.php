<x-layout.app title="Blockchain — Proof of Coffee">
    <section class="py-12 px-4 sm:px-6 lg:px-0 w-full max-w-3xl mx-auto space-y-8">
        <header class="text-center space-y-2">
            <p class="text-xs uppercase tracking-[0.2em] text-[#8C7C73]">On-chain Transparency</p>
            <h1 class="text-4xl font-serif font-semibold text-[#2F241E]">Arbitrum One Network</h1>
            <p class="text-sm text-[#6C625B]">Proof of Coffee runs entirely on Arbitrum One for fast, low-cost loyalty
                transactions. Explore the key contracts and your wallet below.</p>
        </header>

        <div class="grid gap-4">
            <div class="rounded-2xl border border-[#E0DEDB] bg-white p-5 space-y-3">
                <div class="flex items-center gap-2 text-xs uppercase tracking-[0.2em] text-[#8C7C73]">
                    <span
                        class="inline-flex h-2.5 w-2.5 rounded-full bg-[#12B76A] shadow-[0_0_0_4px_rgba(18,183,106,0.15)]"></span>
                    Live Network
                </div>
                <div class="flex items-center gap-3">
                    <img src="{{ asset('images/arbitrum-logo.png') }}" alt="Arbitrum One"
                        class="h-8 w-8 rounded-full" />
                    <div>
                        <p class="text-base font-serif font-semibold text-[#2F241E]">Arbitrum One</p>
                        <p class="text-xs text-[#6C625B]">Layer 2 rollup secured by Ethereum. Low gas and fast
                            confirmations.</p>
                    </div>
                </div>
            </div>

            <div class="rounded-2xl border border-[#E0DEDB] bg-white p-5 space-y-3">
                <p class="text-xs uppercase tracking-[0.2em] text-[#8C7C73]">Your Wallet</p>
                @if ($userAddress)
                    <div class="flex flex-col gap-3">
                        <p class="text-sm text-[#6C625B]">Wallet address:</p>
                        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:gap-4">
                            <div class="w-full overflow-x-auto rounded-xl border border-[#E0DEDB] bg-[#F7F4F1] px-3 py-1">
                            <code class="block text-sm font-mono text-[#37322F] break-all md:whitespace-nowrap">
                                    {{ $userAddress }}
                                </code>
                            </div>
                            <button type="button" onclick="navigator.clipboard.writeText('{{ $userAddress }}')"
                                class="rounded-full border border-[#E0DEDB] px-3 py-1 text-xs text-[#37322F] hover:bg-[#F7F4F1] sm:w-auto w-full text-center">Copy</button>
                        </div>
                        <a href="{{ $userExplorerUrl }}" target="_blank"
                            class="inline-flex items-center gap-1 text-sm text-[#37322F] underline decoration-dotted">
                            View on Arbiscan →
                        </a>
                    </div>
                @else
                    <p class="text-sm text-[#6C625B]">Log in to see your embedded wallet address.</p>
                @endif
            </div>

            <div class="rounded-2xl border border-[#E0DEDB] bg-white p-5 space-y-3">
                <p class="text-xs uppercase tracking-[0.2em] text-[#8C7C73]">Contracts</p>

                <div class="space-y-3">
                    <div class="flex flex-col gap-2">
                        <p class="text-sm font-semibold text-[#2F241E]">PoC Vault (custodian)</p>
                        <div class="w-full overflow-x-auto rounded-xl border border-[#E0DEDB] bg-[#F7F4F1] px-3 py-1">
                            <code class="block text-sm font-mono text-[#37322F] break-all md:whitespace-nowrap">
                                {{ $vaultAddress }}
                            </code>
                        </div>
                        <a href="https://arbiscan.io/address/{{ $vaultAddress }}" target="_blank"
                            class="text-xs text-[#37322F] underline decoration-dotted">Open on Arbiscan</a>
                        <p class="text-xs text-[#6C625B]">Handles rewards minting, PoC token burns when you redeem, and
                            peer-to-peer transfers.</p>
                    </div>

                    <div class="flex flex-col gap-2">
                        <p class="text-sm font-semibold text-[#2F241E]">PoC Token (ERC-20)</p>
                        <div class="w-full overflow-x-auto rounded-xl border border-[#E0DEDB] bg-[#F7F4F1] px-3 py-1">
                            <code class="block text-sm font-mono text-[#37322F] break-all md:whitespace-nowrap">
                                {{ $tokenAddress }}
                            </code>
                        </div>
                        <a href="https://arbiscan.io/token/{{ $tokenAddress }}" target="_blank"
                            class="text-xs text-[#37322F] underline decoration-dotted">Open on Arbiscan</a>
                        <p class="text-xs text-[#6C625B]">ERC-20 token with 2 decimals (1 PoC = Rp 1). Minted
                            automatically when an order completes.</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="rounded-2xl border border-[#E0DEDB] bg-white p-5 space-y-3">
            <p class="text-xs uppercase tracking-[0.2em] text-[#8C7C73]">How it works</p>
            <ul class="space-y-2 text-sm text-[#493F39]">
                <li>• Every sign up creates an embedded Arbitrum wallet for you.
                </li>
                <li>• Pay with QRIS, USDT, USDC, or ETH. You earn 10% PoC on the portion paid with those methods.</li>
                <li>• PoC tokens live on Arbitrum One; you can view them on Arbiscan anytime.</li>
                <li>• Transfers and burns are executed via our PoC Vault contract with secure EIP-712 signatures.</li>
            </ul>
        </div>
    </section>
</x-layout.app>
