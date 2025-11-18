<nav class="w-full border bg-transparent backdrop-blur relative z-[999]">
    <div class="max-w-7xl mx-auto px-4">
        <div class="h-16 flex items-center justify-between">
            <div class="flex items-center gap-4 flex-nowrap">
                <a href="/" class="flex justify-center items-center">
                    <div class="flex justify-start items-center">
                        <img src="{{ asset('images/poc-logo.png') }}" alt="poc token" width="45" height="45" />
                    </div>
                    <div class="pl-1 flex justify-start items-start sm:flex flex-row gap-2 sm:gap-3 md:gap-4 lg:gap-4">
                        <h1 class="font-serif font-semibold">Proof of Coffee</h1>
                    </div>
                </a>

                {{-- <a href="{{ url('/order') }}"
                    class="text-sm font-medium text-neutral-700 hover:text-neutral-900 hover:underline">
                    Order
                </a> --}}
            </div>
            @auth
                <div x-data="{
                    open: false,
                    copyAddress(address) {
                        if (!address) {
                            return;
                        }
                        const notify = () => window?.notyf?.success('Wallet address copied');
                        if (navigator.clipboard?.writeText) {
                            navigator.clipboard.writeText(address)
                                .then(notify)
                                .catch(() => this.fallbackCopy(address, notify));
                        } else {
                            this.fallbackCopy(address, notify);
                        }
                    },
                    fallbackCopy(address, notify) {
                        const textarea = document.createElement('textarea');
                        textarea.value = address;
                        textarea.style.position = 'fixed';
                        textarea.style.opacity = '0';
                        document.body.appendChild(textarea);
                        textarea.focus();
                        textarea.select();
                        try {
                            document.execCommand('copy');
                            notify();
                        } catch (error) {
                            window?.notyf?.error('Unable to copy address');
                        }
                        document.body.removeChild(textarea);
                    }
                }" class="relative z-[999]" x-id="['wallet-menu']">
                    <button type="button" @click="open = !open" @keydown.escape.window="open = false"
                        :aria-expanded="open.toString()" :aria-controls="$id('wallet-menu')" id="auth-cta"
                        class="h-8 sm:h-9 md:h-10 flex items-center gap-2 sm:gap-3 px-3 sm:px-4 bg-white rounded-full shadow-[0px_1px_3px_rgba(55,50,47,0.18)] border border-[rgba(55,50,47,0.08)] transition focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#C37D4F]"
                        aria-haspopup="true">
                        <div class="flex items-center gap-2">
                            <span
                                class="flex h-7 w-7 sm:h-8 sm:w-8 items-center justify-center rounded-full text-[#8C7C73]">
                                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M3 7h18v12H3z" />
                                    <path d="M16 7V5a2 2 0 0 0-2-2H3v4" />
                                    <path d="M15 12h5" />
                                    <circle cx="17.5" cy="12" r="0.5" />
                                </svg>
                            </span>
                            <span class="text-xs sm:text-sm font-semibold text-[#2F241E]">{{ $walletDisplay }}</span>
                        </div>
                        <svg class="w-4 h-4 text-[#77655C] transition-transform duration-200"
                            :class="open ? 'rotate-180' : ''" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="m6 9 6 6 6-6" />
                        </svg>
                    </button>

                    <div x-show="open" x-transition.origin.top.opacity.scale.duration.150ms @click.outside="open = false"
                        class="absolute right-0 mt-3 w-72 sm:w-80 rounded-2xl bg-white shadow-[0px_18px_35px_rgba(55,50,47,0.18)] border border-[rgba(55,50,47,0.08)] z-[999] overflow-hidden"
                        :id="$id('wallet-menu')">
                        <div class="px-4 py-3 border-b border-[rgba(55,50,47,0.08)]">
                            <div class="flex items-center gap-3">
                                <div
                                    class="h-10 w-10 rounded-xl bg-[#F4ECE4] flex items-center justify-center overflow-hidden">
                                    <img src="{{ asset('images/poc-token.png') }}" alt="PoC token"
                                        class="h-7 w-7 object-contain" loading="lazy" />
                                </div>
                                <div class="flex flex-col flex-1">
                                    <span class="text-[11px] uppercase tracking-[0.08em] text-[#8C7C73]">PoC
                                        BALANCE</span>
                                    <span class="text-base font-semibold text-[#2F241E]">
                                        {{ $tokenBalanceDisplay }}
                                        <span class="text-[11px] font-medium text-[#8C7C73]">PoC</span>
                                    </span>
                                </div>
                                <a href="{{ route('transfer') }}" aria-label="Transfer PoC tokens"
                                    class="h-8 w-8 flex items-center justify-center rounded-full border border-[#E0DEDB] text-[#8C7C73] hover:bg-[#F7F4F1] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#C37D4F]">
                                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"
                                        aria-hidden="true">
                                        <path d="M5 8h14l-3-3" />
                                        <path d="M19 16H5l3 3" />
                                    </svg>
                                </a>
                            </div>
                        </div>

                        <div class="px-4 py-3 border-b border-[rgba(55,50,47,0.08)]">
                            <p class="text-[11px] uppercase tracking-[0.08em] text-[#8C7C73]">Signed in as</p>
                            <p class="text-sm font-semibold text-[#2F241E]">{{ $userName ?? 'Guest' }}</p>
                            <div class="mt-1 flex items-center gap-2 text-xs text-[#6C625B]">
                                <span class="font-mono truncate">{{ $walletDisplay }}</span>
                                @if ($walletAddress)
                                    <button type="button" @click="copyAddress(@js($walletAddress))"
                                        class="p-1 flex-shrink-0 rounded-full bg-[#F0E9E2] hover:bg-[#E4D8CF] transition focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#C37D4F]"
                                        aria-label="Copy wallet address">
                                        <svg class="w-3.5 h-3.5 text-[#77655C]" viewBox="0 0 24 24" fill="none"
                                            stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                            stroke-linejoin="round" aria-hidden="true">
                                            <path d="M8 8h12v12H8z" />
                                            <path d="M16 4H4v12" />
                                        </svg>
                                    </button>
                                @endif
                            </div>
                            <div class="mt-3 flex items-center gap-3 rounded-xl bg-[#F7F4F1] px-3 py-2">
                                <div class="flex items-center gap-3">
                                    <div
                                        class="h-8 w-8 rounded-full bg-white border border-[rgba(55,50,47,0.08)] flex items-center justify-center">
                                        <img src="{{ asset('images/arbitrum-logo.png') }}" alt="Arbitrum One network"
                                            class="rounded-full" class="h-5 w-5 object-contain" loading="lazy" />
                                    </div>
                                    <div class="flex flex-col leading-tight">
                                        <span class="text-[11px] uppercase tracking-[0.08em] text-[#8C7C73]">Network</span>
                                        <span class="text-sm font-semibold text-[#2F241E]">Arbitrum One</span>
                                    </div>
                                </div>
                                <div class="ml-auto flex items-center gap-2 text-xs font-semibold text-[#0F8A4B]">
                                    <span
                                        class="inline-flex h-2.5 w-2.5 rounded-full bg-[#12B76A] shadow-[0_0_0_4px_rgba(18,183,106,0.15)]"></span>
                                    <span>Connected</span>
                                </div>
                            </div>
                        </div>

                        <nav class="py-2">
                            @foreach ($menuLinks as $link)
                                <a href="{{ $link['href'] }}"
                                    class="flex items-center gap-3 px-4 py-2 text-sm font-medium text-[#49423D] hover:bg-[#F7F4F1] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#C37D4F] rounded-xl transition-colors">
                                    @if ($link['icon'] === 'transfer')
                                        <svg class="w-4 h-4 text-[#8C7C73]" viewBox="0 0 24 24" fill="none"
                                            stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                            stroke-linejoin="round" aria-hidden="true">
                                            <path d="M5 8h14l-3-3" />
                                            <path d="M19 16H5l3 3" />
                                        </svg>
                                    @elseif ($link['icon'] === 'profile')
                                        <svg class="w-4 h-4 text-[#8C7C73]" viewBox="0 0 24 24" fill="none"
                                            stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                            stroke-linejoin="round" aria-hidden="true">
                                            <path d="M12 12a5 5 0 1 0-5-5 5 5 0 0 0 5 5z" />
                                            <path d="M4 21a8 8 0 0 1 16 0" />
                                        </svg>
                                    @elseif ($link['icon'] === 'orders')
                                        <svg class="w-4 h-4 text-[#8C7C73]" viewBox="0 0 24 24" fill="none"
                                            stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                            stroke-linejoin="round" aria-hidden="true">
                                            <path d="M9 4h11v16H4V4z" />
                                            <path d="M9 8h6" />
                                            <path d="M9 12h6" />
                                            <path d="M9 16h4" />
                                        </svg>
                                    @elseif ($link['icon'] === 'queue')
                                        <svg class="w-4 h-4 text-[#8C7C73]" viewBox="0 0 24 24" fill="none"
                                            stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                            stroke-linejoin="round" aria-hidden="true">
                                            <path d="M3 6h18" />
                                            <path d="M3 12h14" />
                                            <path d="M3 18h10" />
                                            <path d="m17 16 4 2-4 2" />
                                        </svg>
                                    @endif
                                    <span>{{ $link['label'] }}</span>
                                </a>
                            @endforeach

                            <div class="mt-2 pt-2 border-t border-[rgba(55,50,47,0.08)]">
                                <form method="POST" action="{{ url('/auth/logout') }}" aria-label="Logout">
                                    @csrf
                                    <button type="submit"
                                        class="w-full flex items-center gap-3 px-4 py-2 text-sm font-semibold text-[#B5471B] hover:bg-[#FEF4F0] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#F4B397] rounded-xl transition-colors">
                                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                            stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"
                                            aria-hidden="true">
                                            <path d="M9 6H5a2 2 0 0 0-2 2v8a2 2 0 0 0 2 2h4" />
                                            <path d="m16 17 5-5-5-5" />
                                            <path d="M21 12H9" />
                                        </svg>
                                        <span>Logout</span>
                                    </button>
                                </form>
                            </div>
                        </nav>
                    </div>
                </div>
            @else
                <a href="{{ url('/login') }}" id="auth-cta"
                    class="h-6 sm:h-7 md:h-8 flex justify-start items-start gap-2 sm:gap-3" aria-label="Login">
                    <div
                        class="px-2 sm:px-3 md:px-[14px] py-1 sm:py-[6px] bg-white shadow-[0px_1px_2px_rgba(55,50,47,0.12)] overflow-hidden rounded-full flex justify-center items-center">
                        <span id="auth-cta-label"
                            class="flex flex-col justify-center text-[#37322F] text-xs md:text-[13px] font-medium leading-5 font-sans">
                            Join Rewards
                        </span>
                    </div>
                </a>
            @endauth
        </div>
    </div>
</nav>
