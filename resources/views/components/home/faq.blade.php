<section class="w-full flex justify-center items-start" x-data="faqSection()">
    <div class="flex-1 px-4 md:px-12 py-16 md:py-20 flex flex-col lg:flex-row justify-start items-start gap-6 lg:gap-12">
        {{-- Left Column - Header --}}
        <div class="w-full lg:flex-1 flex flex-col justify-center items-start gap-4 lg:py-5">
            <h3 class="w-full flex flex-col justify-center text-[#49423D] font-medium font-serif text-5xl tracking-wide">
                Frequently Asked Questions
            </h3>
            <p class="w-full text-[#605A57] text-base font-normal leading-7 font-sans">
                Learn about our blockchain rewards,
                <br class="hidden md:block" />
                menu options, and student benefits.
            </p>
        </div>

        {{-- Right Column - FAQ Items --}}
        <div class="w-full lg:flex-1 flex flex-col justify-center items-center">
            <div class="w-full flex flex-col">
                <template x-for="(item, index) in faqData" :key="index">
                    <div class="w-full border-b border-[rgba(73,66,61,0.16)] overflow-hidden">
                        <button @click="toggleItem(index)"
                            class="w-full px-5 py-[18px] flex justify-between items-center gap-5 text-left hover:bg-[rgba(73,66,61,0.02)] transition-colors duration-200"
                            :aria-expanded="isOpen(index)">
                            <h4 class="flex-1 text-[#49423D] text-base font-medium leading-6 font-sans"
                                x-text="item.question"></h4>
                            <div class="flex justify-center items-center">
                                <svg class="w-6 h-6 text-[rgba(73,66,61,0.60)] transition-transform duration-300 ease-in-out"
                                    :class="isOpen(index) ? 'rotate-180' : 'rotate-0'" width="24" height="24"
                                    viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="m6 9 6 6 6-6" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" />
                                </svg>
                            </div>
                        </button>

                        <div class="overflow-hidden transition-all duration-300 ease-in-out"
                            :class="isOpen(index) ? 'max-h-96 opacity-100' : 'max-h-0 opacity-0'">
                            <p class="px-5 pb-[18px] text-[#605A57] text-sm font-normal leading-6 font-sans"
                                x-text="item.answer"></p>
                        </div>
                    </div>
                </template>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            function faqSection() {
                return {
                    openIndex: null,
                    faqData: [{
                            question: 'What do you mean by lactose-free options?',
                            answer: "Lactose-free means that the product does not contain lactose, a sugar found in milk that some people have difficulty digesting. We use oat milk as our lactose-free alternative for all our coffee drinks. It's creamy, delicious, and perfect for those with lactose intolerance or anyone who prefers plant-based options.",
                        },
                        {
                            question: 'How does the pre-order system work?',
                            answer: 'Our pre-order system lets you order your coffee and donuts in advance to skip the queue. Simply place your order through our app, choose your pickup time, and your order will be ready when you arrive. Perfect for busy students and professionals!',
                        },
                        {
                            question: 'What makes your menu items special?',
                            answer: "Our menu features tech-themed names that resonate with our student and tech enthusiast community. From 'Root Access' americano to 'Buffer Overflow' ice cream coffee and 'Arencrypt' with palm sugar, each drink is crafted with premium ingredients at student-friendly prices.",
                        },
                        {
                            question: 'Are your prices really student-friendly?',
                            answer: 'Yes! We believe great coffee should be accessible to students. Our prices start from just Rp 5,000 for donuts and Rp 10,000 for coffee, making it affordable for daily consumption without compromising on quality.',
                        },
                        {
                            question: 'How do I start earning blockchain rewards?',
                            answer: "Checkout any order and you'll automatically earn PoC tokens once the payment is completed. You receive 10% of whatever you pay in QRIS or crypto. PoC tokens you spend toward that order won't generate additional rewards.",
                        },
                        {
                            question: 'What payment methods can I use?',
                            answer: 'QRIS, stablecoins (USDT/USDC) or ETH via your exchange or own managed wallet. All crypto payments run on Arbitrum One so fees stay low.',
                        },
                    ],
                    toggleItem(index) {
                        this.openIndex = this.openIndex === index ? null : index;
                    },
                    isOpen(index) {
                        return this.openIndex === index;
                    },
                }
            }
        </script>
    @endpush
</section>
