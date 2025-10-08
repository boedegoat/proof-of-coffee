<div class="w-full border-b border-[rgba(55,50,47,0.12)] flex flex-col justify-center items-center"
    x-data="testimonialsSection()" x-init="init()">
    {{-- Header Section (optional placeholder to match structure) --}}

    {{-- Testimonial Content --}}
    <div
        class="self-stretch px-2 overflow-hidden flex justify-start items-center bg-background border border-b border-l-0 border-r-0 border-t-0">
        <div class="flex-1 py-16 md:py-17 flex flex-col md:flex-row justify-center items-end gap-6">
            <div class="self-stretch px-3 md:px-12 justify-center items-start gap-4 flex flex-col md:flex-row">
                {{-- <img
                    class="w-48 h-50 md:w-48 md:h-50 rounded-lg object-cover transition-all duration-700 ease-in-out"
                    :style="{ opacity: isTransitioning ? 0.6 : 1, transform: isTransitioning ? 'scale(0.95)' : 'scale(1)', transition: 'opacity 0.7s ease-in-out, transform 0.7s ease-in-out' }"
                    :src="testimonials[activeTestimonial].image || '/placeholder.svg'"
                    :alt="testimonials[activeTestimonial].name"
                /> --}}
                <div
                    class="flex-1 px-6 py-6 shadow-[0px_0px_0px_0.75px_rgba(50,45,43,0.12)] overflow-hidden flex flex-col justify-start items-start gap-6 shadow-none pb-0 pt-0">
                    <div class="self-stretch justify-start flex flex-col text-[#49423D] text-2xl md:text-[32px] font-medium leading-10 md:leading-[42px] font-sans h-[200px] md:h-[210px] overflow-hidden line-clamp-5 transition-all duration-700 ease-in-out tracking-tight"
                        :style="{ filter: isTransitioning ? 'blur(4px)' : 'blur(0px)', transition: 'filter 0.7s ease-in-out' }"
                        x-text="testimonials[activeTestimonial].quote"></div>
                    <div class="self-stretch flex flex-col justify-start items-start gap-1 transition-all duration-700 ease-in-out"
                        :style="{ filter: isTransitioning ? 'blur(4px)' : 'blur(0px)', transition: 'filter 0.7s ease-in-out' }">
                        <div class="self-stretch justify-center flex flex-col text-[rgba(73,66,61,0.90)] text-lg font-medium leading-[26px] font-sans"
                            x-text="testimonials[activeTestimonial].name"></div>
                        <div class="self-stretch justify-center flex flex-col text-[rgba(73,66,61,0.70)] text-lg font-medium leading-[26px] font-sans"
                            x-text="testimonials[activeTestimonial].company"></div>
                    </div>
                </div>
            </div>

            {{-- Navigation Arrows --}}
            <div class="pr-6 justify-start items-start gap-[14px] flex">
                <button @click="navigate((activeTestimonial - 1 + testimonials.length) % testimonials.length)"
                    class="w-9 h-9 shadow-[0px_1px_2px_rgba(0,0,0,0.08)] overflow-hidden rounded-full border border-[rgba(0,0,0,0.15)] justify-center items-center gap-2 flex hover:bg-gray-50 transition-colors">
                    <div class="w-6 h-6 relative overflow-hidden">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none"
                            xmlns="http://www.w3.org/2000/svg">
                            <path d="M15 18L9 12L15 6" stroke="#46413E" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round" />
                        </svg>
                    </div>
                </button>
                <button @click="navigate((activeTestimonial + 1) % testimonials.length)"
                    class="w-9 h-9 shadow-[0px_1px_2px_rgba(0,0,0,0.08)] overflow-hidden rounded-full border border-[rgba(0,0,0,0.15)] justify-center items-center gap-2 flex hover:bg-gray-50 transition-colors">
                    <div class="w-6 h-6 relative overflow-hidden">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none"
                            xmlns="http://www.w3.org/2000/svg">
                            <path d="M9 18L15 12L9 6" stroke="#46413E" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round" />
                        </svg>
                    </div>
                </button>
            </div>
        </div>
    </div>
    <p class="text-left py-4 text-xs text-muted-foreground italic">
        *These testimonials are for illustrative purposes only. We are actively working on bringing real testimonials
        soon.
    </p>

    @push('scripts')
        <script>
            function testimonialsSection() {
                return {
                    activeTestimonial: 0,
                    isTransitioning: false,
                    intervalId: null,
                    testimonials: [{
                            quote: "The blockchain rewards system is genius! I've earned enough tokens for free coffee just by being a regular customer. Plus, the Arencrypt with palm sugar is my new favorite.",
                            name: 'Alex Chen',
                            company: 'Computer Science Student',
                        },
                        {
                            quote: 'Finally, a coffee shop that gets tech culture! The pre-order system saves me so much time between classes, and the NFT vouchers are a fun way to get discounts.',
                            name: 'Sarah Putri',
                            company: 'Cyber Security Student',
                        },
                        {
                            quote: 'As a professor, I appreciate the lactose-free options with Oatside milk. The Root Access americano is perfect for those long grading sessions, and the student-friendly pricing is excellent.',
                            name: 'Dr. Rahman Wijaya',
                            company: 'Computer Science Professor',
                        },
                    ],
                    init() {
                        this.startAutoAdvance();
                    },
                    startAutoAdvance() {
                        this.clearAutoAdvance();
                        this.intervalId = setInterval(() => {
                            this.isTransitioning = true;
                            setTimeout(() => {
                                this.activeTestimonial = (this.activeTestimonial + 1) % this.testimonials
                                    .length;
                                setTimeout(() => {
                                    this.isTransitioning = false;
                                }, 100);
                            }, 300);
                        }, 12000);
                    },
                    clearAutoAdvance() {
                        if (this.intervalId) {
                            clearInterval(this.intervalId);
                            this.intervalId = null;
                        }
                    },
                    navigate(index) {
                        this.clearAutoAdvance();
                        this.isTransitioning = true;
                        setTimeout(() => {
                            this.activeTestimonial = index;
                            setTimeout(() => {
                                this.isTransitioning = false;
                                this.startAutoAdvance();
                            }, 100);
                        }, 300);
                    },
                }
            }
        </script>
    @endpush
</div>
