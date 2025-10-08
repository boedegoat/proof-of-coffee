<div class="w-full flex flex-col justify-center items-center gap-2" x-data="pricingSection()">
    {{-- Header Section --}}
    <div
        class="self-stretch px-6 md:px-24 py-12 md:py-16 border-b border-[rgba(55,50,47,0.12)] flex justify-center items-center gap-6">
        <div
            class="w-full max-w-[586px] px-6 py-5 overflow-hidden rounded-lg flex flex-col justify-start items-center gap-4">
            <div
                class="px-[14px] py-[6px] bg-white overflow-hidden rounded-[90px] flex justify-start items-center gap-[8px] border border-[rgba(2,6,23,0.08)] shadow-xs">
                <div class="w-[14px] h-[14px] relative overflow-hidden flex items-center justify-center">
                    <svg width="12" height="12" viewBox="0 0 12 12" fill="none"
                        xmlns="http://www.w3.org/2000/svg">
                        <path d="M2 3h8M2 6h8M2 9h8" stroke="#37322F" stroke-width="1" stroke-linecap="round"
                            stroke-linejoin="round" />
                    </svg>
                </div>
                <div
                    class="text-center flex justify-center flex-col text-[#37322F] text-xs font-medium leading-3 font-sans">
                    Our Menu
                </div>
            </div>

            <div
                class="self-stretch text-center flex justify-center flex-col text-[#49423D] text-3xl md:text-5xl font-medium leading-tight md:leading-[60px] font-serif tracking-wide">
                Tech-themed coffee & donuts
            </div>

            <div class="self-stretch text-center text-[#605A57] text-base font-normal leading-7 font-sans">
                Premium coffee with lactose-free Oat milk by default.
                <br />
                Student-friendly pricing that won't break your budget.
            </div>
        </div>
    </div>

    {{-- Menu Toggle Section --}}
    <div class="self-stretch px-6 md:px-16 py-9 relative flex justify-center items-center gap-4">
        {{-- Horizontal line --}}
        <div
            class="w-full max-w-[1060px] h-0 absolute left-1/2 transform -translate-x-1/2 top-[63px] border-t border-[rgba(55,50,47,0.12)] z-0">
        </div>

        <div
            class="p-3 relative bg-[rgba(55,50,47,0.03)] border border-[rgba(55,50,47,0.02)] backdrop-blur-[44px] backdrop-saturate-150 backdrop-brightness-110 flex justify-center items-center rounded-lg z-20 before:absolute before:inset-0 before:bg-white before:opacity-60 before:rounded-lg before:-z-10">
            <div
                class="p-[2px] bg-[rgba(55,50,47,0.10)] shadow-[0px_1px_0px_white] rounded-[99px] border-[0.5px] border-[rgba(55,50,47,0.08)] flex justify-center items-center gap-[2px] relative">
                <div class="absolute top-[2px] w-[calc(50%-1px)] h-[calc(100%-4px)] bg-white shadow-[0px_2px_4px_rgba(0,0,0,0.08)] rounded-[99px] transition-all duration-300 ease-in-out"
                    :class="menuCategory === 'coffee' ? 'left-[2px]' : 'right-[2px]'"></div>

                <button @click="menuCategory = 'coffee'"
                    class="px-4 py-1 rounded-[99px] flex justify-center items-center gap-2 transition-colors duration-300 relative z-10 flex-1">
                    <div class="text-[13px] font-medium leading-5 font-sans transition-colors duration-300"
                        :class="menuCategory === 'coffee' ? 'text-[#37322F]' : 'text-[#6B7280]'">
                        Coffee
                    </div>
                </button>

                <button @click="menuCategory = 'donuts'"
                    class="px-4 py-1 rounded-[99px] flex justify-center items-center gap-2 transition-colors duration-300 relative z-10 flex-1">
                    <div class="text-[13px] font-medium leading-5 font-sans transition-colors duration-300"
                        :class="menuCategory === 'donuts' ? 'text-[#37322F]' : 'text-[#6B7280]'">
                        Donuts
                    </div>
                </button>
            </div>

            {{-- Decorative dots --}}
            <div
                class="w-[3px] h-[3px] absolute left-[5px] top-[5.25px] bg-[rgba(55,50,47,0.10)] shadow-[0px_0px_0.5px_rgba(0,0,0,0.12)] rounded-[99px]">
            </div>
            <div
                class="w-[3px] h-[3px] absolute right-[5px] top-[5.25px] bg-[rgba(55,50,47,0.10)] shadow-[0px_0px_0.5px_rgba(0,0,0,0.12)] rounded-[99px]">
            </div>
            <div
                class="w-[3px] h-[3px] absolute left-[5px] bottom-[5.25px] bg-[rgba(55,50,47,0.10)] shadow-[0px_0px_0.5px_rgba(0,0,0,0.12)] rounded-[99px]">
            </div>
            <div
                class="w-[3px] h-[3px] absolute right-[5px] bottom-[5.25px] bg-[rgba(55,50,47,0.10)] shadow-[0px_0px_0.5px_rgba(0,0,0,0.12)] rounded-[99px]">
            </div>
        </div>
    </div>

    {{-- Menu Items Section --}}
    <div class="self-stretch border-b border-t border-[rgba(55,50,47,0.12)] flex justify-center items-center">
        <div class="flex justify-center items-start w-full">
            {{-- Left Decorative Pattern --}}
            <div class="w-12 self-stretch relative overflow-hidden hidden md:block">
                <div class="w-[162px] left-[-58px] top-[-120px] absolute flex flex-col justify-start items-start">
                    <template x-for="i in 200" :key="i">
                        <div
                            class="self-stretch h-4 -rotate-45 origin-top-left outline-[0.5px] outline-[rgba(3,7,18,0.08)] outline-offset-[-0.25px]">
                        </div>
                    </template>
                </div>
            </div>

            <div class="flex-1 flex flex-col md:flex-row justify-center items-stretch gap-6 py-12 md:py-0">
                <template x-for="item in menuItems[menuCategory]" :key="item.name">
                    <div
                        class="flex-1 max-w-full md:max-w-none self-stretch px-6 py-8 border border-[#E0DEDB] overflow-hidden flex flex-col justify-between items-start gap-6 bg-white">
                        {{-- Item Header --}}
                        <div class="self-stretch flex flex-col justify-start items-start gap-4 h-full">
                            <div class="self-stretch flex flex-col justify-start items-start gap-2">
                                <div class="text-[rgba(55,50,47,0.90)] text-xl font-bold tracking-wide leading-7 font-serif"
                                    x-text="item.name"></div>
                                <div class="w-full text-[rgba(41,37,35,0.70)] text-sm font-normal leading-5 font-sans"
                                    x-text="item.description"></div>
                            </div>

                            <div class="self-stretch flex flex-col justify-start items-start gap-2 mt-auto">
                                <div class="flex flex-col justify-start items-start gap-1">
                                    <div
                                        class="relative h-[60px] flex items-center text-[#37322F] text-4xl font-medium leading-[60px] font-serif">
                                        <span x-text="item.pricePrefix ? item.pricePrefix : ''"></span>
                                        Rp <span x-text="formatPrice(item.price)"></span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Order Button --}}
                        <a href="#"
                            class="self-stretch px-4 py-[10px] relative bg-[#37322F] shadow-[0px_2px_4px_rgba(55,50,47,0.12)] overflow-hidden rounded-[99px] flex justify-center items-center">
                            <div
                                class="w-full h-[41px] absolute left-0 top-[-0.5px] bg-gradient-to-b from-[rgba(255,255,255,0.20)] to-[rgba(0,0,0,0.10)] mix-blend-multiply">
                            </div>
                            <div
                                class="flex justify-center flex-col text-[#FBFAF9] text-[13px] font-medium leading-5 font-sans">
                                Pre-order now
                            </div>
                        </a>
                    </div>
                </template>
            </div>

            {{-- Right Decorative Pattern --}}
            <div class="w-12 self-stretch relative overflow-hidden hidden md:block">
                <div class="w-[162px] left-[-58px] top-[-120px] absolute flex flex-col justify-start items-start">
                    <template x-for="i in 200" :key="i">
                        <div
                            class="self-stretch h-4 -rotate-45 origin-top-left outline-[0.5px] outline-[rgba(3,7,18,0.08)] outline-offset-[-0.25px]">
                        </div>
                    </template>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            function pricingSection() {
                return {
                    menuCategory: 'coffee',
                    menuItems: {
                        coffee: [{
                                name: 'Root Access',
                                description: 'Bold and energizing classic Americano coffee.',
                                price: 10000
                            },
                            {
                                name: 'Arencrypt',
                                description: 'Creamy palm sugar coffee with Oatside milk, naturally sweet.',
                                price: 15000
                            },
                            {
                                name: 'Buffer Overflow',
                                description: 'Ice cream coffee with a refreshing and sweet cold sensation.',
                                price: 20000
                            },
                            {
                                name: 'Any Coffee + Donut',
                                description: 'Pair any coffee with a donut for a delightful combo.',
                                price: 5000,
                                pricePrefix: '+'
                            },
                        ],
                        donuts: [{
                                name: 'Cheese Chain',
                                description: 'Savory soft cheese donut with a delightful touch.',
                                price: 7000
                            },
                            {
                                name: 'Chocolate Debug',
                                description: 'Sweet chocolate donut, perfect for classic flavor lovers.',
                                price: 7000
                            },
                            {
                                name: 'Blocknut',
                                description: 'Crunchy nutty donut with a unique texture experience.',
                                price: 7000
                            },
                            {
                                name: 'Powder Proof',
                                description: 'Lightly powdered sugar donut with simple sweetness.',
                                price: 7000
                            },
                        ],
                    },
                    formatPrice(value) {
                        return new Intl.NumberFormat('id-ID').format(value);
                    }
                }
            }
        </script>
    @endpush
</div>
