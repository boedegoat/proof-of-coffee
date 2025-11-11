<nav class="w-full border bg-transparent backdrop-blur">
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

                <a href="{{ url('/order') }}"
                    class="text-sm font-medium text-neutral-700 hover:text-neutral-900 hover:underline">
                    Order
                </a>
            </div>
            @auth
                <form method="POST" action="{{ url('/auth/logout') }}" id="auth-cta"
                    class="h-6 sm:h-7 md:h-8 flex justify-start items-start gap-2 sm:gap-3" aria-label="Logout">
                    @csrf
                    <button type="submit"
                        class="px-2 sm:px-3 md:px-[14px] cursor-pointer py-1 sm:py-[6px] bg-white shadow-[0px_1px_2px_rgba(55,50,47,0.12)] overflow-hidden rounded-full flex justify-center items-center">
                        <span id="auth-cta-label"
                            class="flex flex-col justify-center text-[#37322F] text-xs md:text-[13px] font-medium leading-5 font-sans">
                            Logout
                        </span>
                    </button>
                </form>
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
