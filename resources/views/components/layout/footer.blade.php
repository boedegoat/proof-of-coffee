<footer class="w-full flex flex-col justify-start items-start" x-data="{ boxes: 400 }">
    {{-- Main Footer Content --}}
    <div class="self-stretch h-auto flex flex-col md:flex-row justify-between items-stretch pr-0 pb-8 pt-0">
        <div class="h-auto p-4 md:p-8 flex flex-col justify-start items-start gap-4">
            {{-- Brand Section --}}
            <div class="self-stretch flex justify-start items-center gap-3 -ml-2">
                <a href="/" class="text-center text-[#49423D] text-xl font-semibold font-serif flex items-center">
                    <img src="{{ asset('images/poc-logo.png') }}" alt="poc token" width="40" height="40" />
                    <h3 class="ml-1">Proof of Coffee</h3>
                </a>
            </div>
            <div class="text-[rgba(73,66,61,0.90)] text-sm font-medium leading-[18px] font-sans">
                Premium coffee meets blockchain rewards
            </div>

            {{-- Contacts --}}
            <div class="flex justify-start items-center gap-4">
                {{-- Instagram --}}
                <div class="w-6 h-6 relative overflow-hidden">
                    <a href='https://www.instagram.com/proof.of.coffee' target='_blank'
                        class="group w-6 h-6 left-0 top-0 absolute flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="group-hover:stroke-[rgba(73,66,61,0.90)]"
                            width="20" height="20" viewBox="0 0 24 24" fill="none"
                            stroke="rgba(73,66,61,0.60)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                            class="lucide lucide-instagram-icon lucide-instagram">
                            <rect width="20" height="20" x="2" y="2" rx="5" ry="5" />
                            <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z" />
                            <line x1="17.5" x2="17.51" y1="6.5" y2="6.5" />
                        </svg>
                    </a>
                </div>

                {{-- GitHub --}}
                {{-- <div class="w-6 h-6 relative overflow-hidden">
                    <a href="#" target="_blank"
                        class="group w-6 h-6 left-0 top-0 absolute flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="group-hover:stroke-[rgba(73,66,61,0.90)]"
                            width="20" height="20" viewBox="0 0 24 24" fill="none"
                            stroke="rgba(73,66,61,0.60)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                            class="lucide lucide-github-icon lucide-github">
                            <path
                                d="M15 22v-4a4.8 4.8 0 0 0-1-3.5c3 0 6-2 6-5.5.08-1.25-.27-2.48-1-3.5.28-1.15.28-2.35 0-3.5 0 0-1 0-3 1.5-2.64-.5-5.36-.5-8 0C6 2 5 2 5 2c-.3 1.15-.3 2.35 0 3.5A5.403 5.403 0 0 0 4 9c0 3.5 3 5.5 6 5.5-.39.49-.68 1.05-.85 1.65-.17.6-.22 1.23-.15 1.85v4" />
                            <path d="M9 18c-4.51 2-5-2-7-2" />
                        </svg>
                    </a>
                </div> --}}

                {{-- Email --}}
                <div class="flex gap-4">
                    <a href="mailto:poc@bhremada.com" target="_blank"
                        class="group flex items-center gap-4 justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="group-hover:stroke-[rgba(73,66,61,0.90)]"
                            width="20" height="20" viewBox="0 0 24 24" fill="none"
                            stroke="rgba(73,66,61,0.60)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                            class="lucide lucide-mail-icon lucide-mail">
                            <path d="m22 7-8.991 5.727a2 2 0 0 1-2.009 0L2 7" />
                            <rect x="2" y="4" width="20" height="16" rx="2" />
                        </svg>
                    </a>
                    <span class="text-[12px] text-[rgba(73,66,61,0.80)]">
                        poc@bhremada.com
                    </span>
                </div>
            </div>
        </div>

        {{-- Navigation Links --}}
        <div
            class="self-stretch p-4 md:p-8 flex flex-col sm:flex-row flex-wrap justify-start sm:justify-between items-start gap-6 md:gap-8">
            {{-- Company Column --}}
            {{-- <div class="flex flex-col justify-start items-start gap-3 flex-1 min-w-[120px]">
                <div class="text-[rgba(73,66,61,0.50)] text-sm font-medium leading-5 font-sans">Company</div>
                <div class="flex flex-col justify-center items-start gap-2">
                    <div
                        class="text-[#49423D] text-sm font-normal leading-5 font-sans cursor-pointer hover:text-[#37322F] transition-colors">
                        About us</div>
                    <div
                        class="text-[#49423D] text-sm font-normal leading-5 font-sans cursor-pointer hover:text-[#37322F] transition-colors">
                        Our team</div>
                    <div
                        class="text-[#49423D] text-sm font-normal leading-5 font-sans cursor-pointer hover:text-[#37322F] transition-colors">
                        Careers</div>
                    <div
                        class="text-[#49423D] text-sm font-normal leading-5 font-sans cursor-pointer hover:text-[#37322F] transition-colors">
                        Brand</div>
                </div>
            </div> --}}

            {{-- Resources Column --}}
            <div class="flex flex-col justify-start items-start gap-3 flex-1 min-w-[150px]">
                <div class="text-[rgba(73,66,61,0.50)] text-sm font-medium leading-5 font-sans">Resources</div>
                <div class="flex flex-col justify-center items-center gap-2">
                    <a href="/terms-and-conditions"
                        class="self-stretch text-[#49423D] text-sm font-normal leading-5 font-sans cursor-pointer hover:text-[#37322F] transition-colors">
                        Terms & Conditions</a href="#">
                    <a href="{{ route('blockchain') }}"
                        class="self-stretch text-[#49423D] text-sm font-normal leading-5 font-sans cursor-pointer hover:text-[#37322F] transition-colors">
                        Transparancy</a href="#">
                    {{-- <a href="#"
                        class="self-stretch text-[#49423D] text-sm font-normal leading-5 font-sans cursor-pointer hover:text-[#37322F] transition-colors">
                        Community</a href="#">
                    <a href="#"
                        class="self-stretch text-[#49423D] text-sm font-normal leading-5 font-sans cursor-pointer hover:text-[#37322F] transition-colors">
                        Support</a href="#"> --}}
                </div>
            </div>
        </div>
    </div>

    {{-- Bottom Section with Pattern --}}
    <div class="self-stretch h-12 relative overflow-hidden border-t border-b border-[rgba(55,50,47,0.12)]">
        <div class="absolute inset-0 w-full h-full overflow-hidden">
            <div class="w-full h-full relative">
                <template x-for="i in boxes" :key="i">
                    <div class="absolute w-[300px] h-16 border border-[rgba(3,7,18,0.08)]"
                        :style="{
                            left: (i * 300 - 600) + 'px',
                            top: '-120px',
                            transform: 'rotate(-45deg)',
                            transformOrigin: 'top left'
                        }">
                    </div>
                </template>
            </div>
        </div>
    </div>
</footer>
