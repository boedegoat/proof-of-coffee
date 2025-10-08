<x-layout.app :title="'Terms & Conditions — Proof of Coffee'">
    <section class="w-full flex justify-center items-start pt-10">
        <div class="flex-1 px-4 md:px-12 py-12 md:py-16 max-w-3xl">
            <header class="mb-8">
                <h1 class="text-[#49423D] font-serif text-3xl md:text-4xl font-medium tracking-wide">
                    Terms & Conditions</h1>
                <p class="text-[#605A57] text-sm md:text-base mt-3">Effective Date: October 2025<br />Last Updated:
                    October 2025</p>
            </header>


            <p class="text-[rgba(73,66,61,0.90)] leading-7 mb-8">
                By accessing or purchasing from PoC, you agree to these Terms. Please read them carefully before
                completing your order.
            </p>

            <ol class="space-y-6 list-decimal pl-5">
                <li>
                    <h2 class="text-[#49423D] font-serif text-xl font-semibold mb-2">General Information</h2>
                    <div class="text-[rgba(73,66,61,0.90)] leading-7 space-y-3">
                        <p>Proof of Coffee (PoC) is a retail brand offering handcrafted coffee, donuts, and related
                            products.</p>
                        <p>You can order through our web application using:</p>
                        <ul class="list-disc pl-5">
                            <li>QRIS (via Midtrans) for local payments</li>
                            <li>Stablecoin payments (USDT or USDC) via Xellar, with an embedded wallet automatically
                                created in the app</li>
                        </ul>
                        <p>Each successful purchase earns PoC Tokens (ERC-20) as loyalty rewards, which can be redeemed
                            or exchanged for NFT vouchers and other on-chain perks.</p>
                    </div>
                </li>

                <li>
                    <h2 class="text-[#49423D] font-serif text-xl font-semibold mb-2">Product and Pricing</h2>
                    <ul class="text-[rgba(73,66,61,0.90)] leading-7 list-disc pl-5 space-y-1">
                        <li>All prices are displayed in Indonesian Rupiah (IDR) unless stated otherwise.</li>
                        <li>Prices already include applicable taxes unless noted.</li>
                        <li>We may adjust prices, product availability, or packaging at any time without prior notice.
                        </li>
                        <li>Product images shown are for illustration; actual items may vary slightly.</li>
                    </ul>
                </li>

                <li>
                    <h2 class="text-[#49423D] font-serif text-xl font-semibold mb-2">Orders and Payments</h2>
                    <div class="text-[rgba(73,66,61,0.90)] leading-7 space-y-3">
                        <p>Orders can be placed online through our web app.</p>
                        <p>Pre-orders are open from H-1 (one day before) or H-day for pickup or delivery.</p>
                        <p>Accepted payment methods:</p>
                        <ul class="list-disc pl-5">
                            <li>QRIS through Midtrans (bank transfer, debit, e-wallet)</li>
                            <li>Stablecoin payments (USDT or USDC) through Xellar</li>
                            <li>PoC Tokens (ERC-20) for partial redemption during certain campaigns</li>
                        </ul>
                        <p>Payments are processed securely by Midtrans and Xellar.</p>
                        <p>Once your order is confirmed and payment is verified, it cannot be canceled or refunded
                            except under the conditions stated in Section 7.</p>
                    </div>
                </li>

                <li>
                    <h2 class="text-[#49423D] font-serif text-xl font-semibold mb-2">Loyalty Points (PoC Tokens)</h2>
                    <ul class="text-[rgba(73,66,61,0.90)] leading-7 list-disc pl-5 space-y-1">
                        <li>Each successful purchase earns PoC Tokens (ERC-20) as reward points.</li>
                        <li>Reward rate: 1 PoC Token for every IDR 10,000 spent.</li>
                        <li>Tokens are automatically credited to your embedded Xellar wallet after a successful
                            transaction.</li>
                        <li>Tokens can be used to redeem rewards, exchanged for NFT vouchers, or transferred within the
                            PoC ecosystem.</li>
                        <li>All blockchain transactions are subject to standard network fees.</li>
                    </ul>
                </li>

                <li>
                    <h2 class="text-[#49423D] font-serif text-xl font-semibold mb-2">NFT Vouchers</h2>
                    <ul class="text-[rgba(73,66,61,0.90)] leading-7 list-disc pl-5 space-y-1">
                        <li>NFT Vouchers are digital coupons stored in your PoC wallet that can be redeemed for
                            discounts, free products, or exclusive items.</li>
                        <li>Each voucher includes its own validity period and redemption conditions.</li>
                        <li>NFT vouchers may be transferred to other users within the PoC ecosystem.</li>
                        <li>PoC is not responsible for expired vouchers or losses caused by user inaction or
                            unauthorized access.</li>
                    </ul>
                </li>

                <li>
                    <h2 class="text-[#49423D] font-serif text-xl font-semibold mb-2">Refunds and Cancellations</h2>
                    <div class="text-[rgba(73,66,61,0.90)] leading-7 space-y-3">
                        <p>Refunds are available only if:</p>
                        <ul class="list-disc pl-5">
                            <li>The ordered product is unavailable or arrives damaged, or</li>
                            <li>Payment was charged but not recorded successfully (subject to verification).</li>
                        </ul>
                        <p>Refunds for crypto payments will be issued in USDT or USDC, equal to the amount received at
                            the time of payment confirmation. Blockchain network fees, incorrect wallet details, or
                            expired vouchers are non-refundable.</p>
                    </div>
                </li>

                <li>
                    <h2 class="text-[#49423D] font-serif text-xl font-semibold mb-2">Delivery and Pick-Up</h2>
                    <ul class="text-[rgba(73,66,61,0.90)] leading-7 list-disc pl-5 space-y-1">
                        <li>Delivery schedules depend on distance, traffic, and order queue.</li>
                        <li>PoC is not responsible for delays caused by couriers, force majeure, or blockchain
                            transaction times.</li>
                        <li>Please verify your delivery address and contact information before confirming payment.</li>
                    </ul>
                </li>

                <li>
                    <h2 class="text-[#49423D] font-serif text-xl font-semibold mb-2">Wallet and Account</h2>
                    <ul class="text-[rgba(73,66,61,0.90)] leading-7 list-disc pl-5 space-y-1">
                        <li>Every customer automatically receives an embedded Xellar wallet when using the PoC web app.
                        </li>
                        <li>No external wallet (such as MetaMask) is required.</li>
                        <li>Wallet creation, asset storage, and blockchain interactions are securely managed by Xellar’s
                            infrastructure.</li>
                        <li>Users are responsible for keeping their PoC account credentials secure.</li>
                        <li>PoC and Xellar will never request your private key or password outside the official
                            platform.</li>
                    </ul>
                </li>

                <li>
                    <h2 class="text-[#49423D] font-serif text-xl font-semibold mb-2">Limitation of Liability</h2>
                    <ul class="text-[rgba(73,66,61,0.90)] leading-7 list-disc pl-5 space-y-1">
                        <li>PoC is not liable for: Any loss of tokens, vouchers, or funds due to account misuse or
                            third-party compromise.</li>
                        <li>Gas fees, token value fluctuations, or blockchain network issues.</li>
                        <li>Any indirect or consequential damages related to the use of our services.</li>
                    </ul>
                </li>

                <li>
                    <h2 class="text-[#49423D] font-serif text-xl font-semibold mb-2">Intellectual Property</h2>
                    <p class="text-[rgba(73,66,61,0.90)] leading-7">All content, branding, and digital materials under
                        Proof of Coffee are the exclusive property of PoC. Unauthorized reproduction, modification, or
                        distribution is prohibited without prior written permission.</p>
                </li>

                <li>
                    <h2 class="text-[#49423D] font-serif text-xl font-semibold mb-2">Data Privacy</h2>
                    <ul class="text-[rgba(73,66,61,0.90)] leading-7 list-disc pl-5 space-y-1">
                        <li>Customer data (name, contact details, and transaction information) is handled in accordance
                            with Indonesia’s Personal Data Protection Law (UU PDP).</li>
                        <li>Blockchain transactions processed via Xellar are pseudonymous and recorded on-chain.</li>
                        <li>PoC does not have access to private keys or wallet seed phrases.</li>
                    </ul>
                </li>

                <li>
                    <h2 class="text-[#49423D] font-serif text-xl font-semibold mb-2">Governing Law</h2>
                    <p class="text-[rgba(73,66,61,0.90)] leading-7">These Terms are governed by the laws of the Republic
                        of Indonesia. Any disputes shall be settled under the jurisdiction of the District Court of
                        South Jakarta (Pengadilan Negeri Jakarta Selatan).</p>
                </li>

                <li>
                    <h2 class="text-[#49423D] font-serif text-xl font-semibold mb-2">Updates to Terms</h2>
                    <p class="text-[rgba(73,66,61,0.90)] leading-7">We may revise these Terms from time to time. Updates
                        will be posted on our website and will become effective immediately upon publication.</p>
                </li>
            </ol>
        </div>
    </section>
</x-layout.app>
