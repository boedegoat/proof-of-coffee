<x-layout.app title="Order - Proof of Coffee">
    {{-- Hero --}}
    <section id="heroSection">
        <div class="max-w-[1060px] mx-auto py-12 px-6">
            <div class="">
                <div
                    class="flex items-center gap-2 border border-[rgba(2,6,23,.08)] shadow-sm rounded-full bg-white w-max px-3 py-1 mx-auto mb-4">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none">
                        <path
                            d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"
                            stroke="#37322F" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                    <span class="font-medium text-[12px] leading-3">Our Store</span>
                </div>
                <h3
                    class="text-center text-[#49423D] font-serif font-semibold tracking-wide text-4xl md:text-5xl leading-tight mb-2">
                    Premium Products Collection</h3>
                <p class="text-center">
                    Discover our curated selection of quality products.<br>
                    Easy ordering with real-time cart management.
                </p>
            </div>
        </div>
    </section>
    </header>

    {{-- View Toggle --}}
    <section id="viewToggleSection" class="relative py-9">
        <div class="max-w-[1060px] mx-auto px-6 flex justify-center">
            <div id="toggleWrap"
                class="mode-products relative p-3 bg-[rgba(55,50,47,0.03)] border border-[rgba(55,50,47,0.02)] rounded-xl backdrop-saturate-[1.5] backdrop-blur-[10px]">
                <div
                    class="relative grid grid-cols-2 gap-2 rounded-full border border-[rgba(55,50,47,0.08)] bg-[rgba(55,50,47,0.10)] p-1 items-stretch">
                    <div id="toggleThumb"
                        class="absolute top-1 bottom-1 left-1 right-[calc(50%+4px)] rounded-full bg-white shadow transition-[left,right] duration-200 ease-in-out z-[1]">
                    </div>
                    <button id="btnProducts" type="button"
                        class="relative z-[2] w-full h-9 flex items-center justify-center rounded-full px-5 text-[13px] font-medium text-gray-700 is-active">Products</button>
                    <button id="btnCart" type="button"
                        class="relative z-[2] w-full h-9 flex items-center justify-center rounded-full px-5 text-[13px] font-medium text-gray-700">
                        <span>Cart</span>
                        <span id="cartBadge"
                            class="absolute right-2 top-1/2 -translate-y-1/2 min-w-[18px] h-[18px] px-1 rounded-full text-[11px] leading-[18px] text-white bg-gray-500">0</span>
                    </button>
                </div>
            </div>
        </div>
    </section>


    {{-- Products --}}
    <section id="productsSection" class="">
        <div class="max-w-[1060px] mx-auto px-6">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 py-6">
                @foreach ($products as $product)
                    @php
                        $raw = (string) ($product->image ?? '');
                        $img = null;
                        if ($raw !== '') {
                            if (filter_var($raw, FILTER_VALIDATE_URL)) {
                                $img = $raw;
                            } elseif (str_starts_with($raw, 'images/') || str_starts_with($raw, '/images/')) {
                                $img = asset(ltrim($raw, '/'));
                            } else {
                                $img = asset('images/' . ltrim($raw, '/'));
                            }
                        }
                        $priceInt = (int) ($product->price ?? 0);
                    @endphp
                    <div
                        class="flex-1 max-w-full md:max-w-none border min-h-[600px] border-[#E0DEDB] flex flex-col bg-white">
                        {{-- Item Image --}}
                        <div class="">
                            <img src="{{ $img ?: 'https://placehold.co/400x400/f5f5f5/999999?text=Product' }}"
                                alt="{{ $product->name }}">
                        </div>
                        <div class="p-5 flex-1 flex flex-col">
                            {{-- Item Header --}}
                            <div class="flex flex-col justify-start items-start flex-1">
                                <div class="self-stretch flex flex-col justify-start items-start gap-2">
                                    <h4
                                        class="text-[rgba(55,50,47,0.90)] text-xl font-bold tracking-wide leading-7 font-serif">
                                        {{ $product->name }}</h4>
                                    <p
                                        class="w-full text-[rgba(41,37,35,0.70)] text-sm font-normal leading-5 font-sans">
                                        {{ $product->description }}</p>
                                </div>

                                <div class="flex flex-col justify-start items-start gap-2 my-auto">
                                    <div class="flex flex-col justify-start items-start gap-1">
                                        <p
                                            class="flex items-center text-[#37322F] text-4xl font-medium leading-[60px] font-serif">
                                            <span x-text="item.pricePrefix ? item.pricePrefix : ''"></span>
                                            Rp {{ number_format($priceInt, 0, ',', '.') }}
                                        </p>
                                    </div>
                                </div>
                            </div>

                            {{-- Order Button --}}
                            <button type="button" data-role="add-to-cart" data-id="{{ (int) $product->id }}"
                                data-name="{{ e($product->name) }}" data-price="{{ $priceInt }}"
                                data-img="{{ $img ?: '' }}" data-type="{{ e($product->type) }}"
                                class="w-full mt-auto cursor-pointer relative px-4 py-[10px] bg-[#37322F] shadow-[0px_2px_4px_rgba(55,50,47,0.12)] overflow-hidden rounded-[99px] flex justify-center items-center">
                                <div
                                    class="w-full h-[41px] absolute left-0 top-[-0.5px] bg-gradient-to-b from-[rgba(255,255,255,0.20)] to-[rgba(0,0,0,0.10)] mix-blend-multiply pointer-events-none">
                                </div>
                                <div
                                    class="flex justify-center flex-col text-[#FBFAF9] text-[13px] font-medium leading-5 font-sans">
                                    <span>Add to Cart</span>
                                </div>
                            </button>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Cart --}}
    <section id="cartSection" class=" py-12">
        <div class="px-6">
            <div id="cartEmpty" class="text-center py-16">
                <svg width="96" height="96" viewBox="0 0 24 24" fill="none" class="mx-auto mb-4"
                    style="color:rgba(55,50,47,.30)">
                    <path stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"
                        d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                </svg>
                <h3 class="font-serif font-medium text-2xl text-[#49423D] mb-2">Your cart is empty</h3>
                <p class="text-gray-500 mb-4">Add some products to get started</p>
                <button id="browseBtn"
                    class="rounded-full bg-[#37322F] text-[#FBFAF9] hover:opacity-90 px-6 py-3">Browse Products</button>
            </div>

            <div id="cartFilled" class="grid gap-6 w-full max-w-md mx-auto">
                <div class="grid gap-4 w-full">
                    <h3 class="font-serif font-medium text-2xl text-[#49423D] mb-2">Cart Items</h3>
                    <div id="cartItems" class="w-full flex flex-col gap-3"></div>
                </div>

                <div class="bg-white border border-[#E0DEDB] p-6 sticky top-6 w-full">
                    <h3 class="font-serif font-medium text-xl text-[#49423D] mb-4">Order Summary</h3>

                    <div class="border-b border-[#E0DEDB] pb-4 mb-4">
                        <div class="flex justify-between text-sm mb-1">
                            <span class="">Subtotal</span>
                            <span>Rp <span id="subtotalAmount">0</span></span>
                        </div>
                        <div id="discountRow" class="flex justify-between text-sm mb-1 text-[#DC2626]" hidden>
                            <span class="">Coffee + Donut Discount</span>
                            <span>−Rp <span id="discountAmount">0</span></span>
                        </div>
                    </div>

                    <div class="flex justify-between items-center mb-4">
                        <span class="font-serif font-bold text-lg text-[#37322F]">Total</span>
                        <span class="font-serif font-bold text-2xl text-[#37322F]">Rp <span
                                id="totalAmount">0</span></span>
                    </div>

                    <button id="checkoutBtn"
                        class="rounded-full bg-[#37322F] text-[#FBFAF9] hover:opacity-90 w-full py-3 mb-2">Proceed to
                        Checkout</button>
                    <button id="clearBtn"
                        class="rounded-full border border-[#E0DEDB] text-[#37322F] bg-transparent hover:bg-[rgba(55,50,47,0.03)] w-full py-3">Clear
                        Cart</button>
                </div>

            </div>
        </div>
    </section>
    {{-- ============================
     PAYMENT SELECTOR (NEW)
============================= --}} <section id="paymentSection" hidden class="px-6 py-12">
        <div class="max-w-[1060px] mx-auto">
            <button id="paymentBackBtn" class="text-sm text-[#605A57] mb-6 hover:underline">← Back to Cart</button>

            <div class="payment-card">
                <h2 class="text-3xl font-semibold text-[#37322F] mb-1">Select Payment Method</h2>
                <p class="text-sm text-[#605A57] mb-6">Choose how you would like to pay for your order</p>

                <div class="pay-methods mb-6">
                    <label class="pay-option flex items-center gap-2">
                        <input id="paymentOptionQris" type="radio" name="payment" value="qris" checked>
                        <div class="pay-icon">
                            <img src="/images/qris-logo.png" alt='qris-logo' class="h-[120px] object-contain" />
                        </div>
                        <div>
                            <div class="pay-title font-semibold">QRIS</div>
                            <div class="pay-sub">Bayar instan dengan e-wallet</div>
                        </div>
                    </label>

                    <label class="pay-option flex items-center gap-2">
                        <input id="paymentOptionCrypto" type="radio" name="payment" value="crypto">
                        <div class="pay-icon">
                            <img src="/images/ethereum-logo.png" alt='ethereum-logo'
                                class="h-[80px] object-contain" />
                        </div>
                        <div>
                            <div class="pay-title font-semibold">Crypto</div>
                            <div class="pay-sub">Bayar dengan aset kripto (ETH, USDT, USDC)</div>
                        </div>
                    </label>
                </div>

                <div class="pay-figure mb-6">
                    <div class="pay-row text-lg">
                        <span class="pay-label">Total Amount: </span>
                        <span class="pay-value font-bold font-serif text-xl">Rp <span id="idrTotalPay"
                                class="font-bold">0</span></span>
                    </div>
                </div>

                <div class="payment-actions">
                    <button id="paymentContinueBtn"
                        class="rounded-full bg-[#37322F] text-[#FBFAF9] hover:opacity-90 w-full py-3 mb-2">Continue to
                        Payment</button>
                </div>
            </div>
        </div>
    </section>

    {{-- ============================
     QRIS SCREEN (NEW)
============================= --}}
    <section id="qrisSection" hidden class="px-6 py-12">
        <div class="max-w-md mx-auto px-6">
            <button id="qrisBackBtn" class="text-sm text-[#605A57] mb-6 hover:underline">← Back to
                Payment</button>

            <div class="payment-card text-center">
                <h2 class="text-3xl font-semibold text-[#37322F] mb-1">Scan QR Code</h2>
                <p class="text-sm text-[#605A57] mb-6">Gunakan aplikasi e-wallet kamu untuk scan & bayar</p>

                <div class="qr-box mb-6">
                    <img src="{{ asset('images/qris.png') }}" alt="QRIS Code"
                        class="max-w-sm mx-auto max-h-full rounded-xl object-contain" loading="lazy">
                </div>

                <div class="crypto-card mb-6">
                    <div class="text-sm text-[#605A57] mb-1">Amount to Pay</div>
                    <div class="text-3xl font-bold text-[#37322F]">Rp <span id="idrTotalQris">0</span></div>
                </div>

                <div class="note note-warn text-center mb-6">
                    <strong class="text-[#37322F]">Penting:</strong> Setelah pembayaran, simpan bukti pembayaran
                    (screenshot) untuk verifikasi.
                </div>

                <div id="pickupQris" class="mt-4"></div>

                <div id="qrisUploadWrap" class="mt-6">
                    <div class="payment-card">
                        <h3 class="text-xl font-semibold text-[#37322F] mb-3">Upload Bukti Pembayaran (QRIS)</h3>

                        <label
                            class="block border-2 border-dashed border-[#E0DEDB] rounded-xl p-10 text-center cursor-pointer bg-[rgba(55,50,47,0.02)]">
                            <input id="qrisProofInput" type="file" accept="image/*" class="hidden">
                            <div id="qrisProofEmpty" class="text-sm text-[#605A57]">Klik untuk pilih gambar
                                (JPG/PNG/WebP, maks 5MB)</div>
                            <img id="qrisProofPreview" src="" alt="Payment proof"
                                class="mx-auto max-h-[360px] rounded-lg hidden">
                        </label>

                        {{-- <div class="payment-actions mt-4">
                            <button id="qrisUploadBtn" class="btn btn-primary py-3.5">Submit Payment
                                Proof</button>
                        </div> --}}
                    </div>
                </div>

                <button id="completePaymentBtn"
                    class="rounded-full bg-[#37322F] text-[#FBFAF9] hover:opacity-90 w-full py-3 mb-2 mt-4">I have Made
                    the
                    Payment</button>
            </div>
        </div>
    </section>

    {{-- ============================
     CRYPTO SCREEN (NEW) — with Upload Proof
============================= --}}
    <section id="cryptoSection" hidden class="px-6 py-12">
        <div class="max-w-md mx-auto">
            <button id="cryptoBackBtn" class="text-sm text-[#605A57] mb-6 hover:underline">← Back to
                Payment</button>

            <div class="payment-card">
                <h2 class="text-3xl font-semibold text-[#37322F] mb-4">Crypto Payment</h2>

                <div class="flow-steps">
                    <div class="flow-step is-active">OFFCHAIN: convert</div>
                    <span class="flow-arrow">→</span>
                    <div class="flow-step">ONCHAIN: call contract</div>
                </div>

                <div class="asset-wrap">
                    <div class="asset-row">
                        <label class="asset-chip">
                            <input id="assetOptionEth" type="radio" name="cryptoAsset" value="ETH" checked>
                            <span>ETH</span>
                        </label>
                    </div>
                    <select id="tokenSymbolSelect" class="token-select">
                        <option value="USDT">USDT</option>
                        <option value="USDC">USDC</option>
                    </select>
                </div>

                <div class="asset-row" style="margin-top:8px">
                    <label class="asset-chip">
                        <input id="assetOptionToken" type="radio" name="cryptoAsset" value="TOKEN">
                        <span>ERC-20 (USDT/USDC)</span>
                    </label>
                </div>

                <div class="rate-line">
                    <span id="rateEthTag" class="rate-tag">1 ETH ≈ Rp —</span>
                    <span id="rateUsdTag" class="rate-tag">1 USD ≈ Rp —</span>
                    <button id="rateRefreshBtn" type="button"
                        class="btn btn-outline btn-sm rate-refresh">Refresh</button>
                </div>

                <div class="est-line">
                    <span class="est-label">Network</span>
                    <span id="networkPill" class="network-pill">Ethereum (ERC-20)</span>
                </div>

                <div class="bg-white border border-[#E0DEDB] rounded-xl p-4 flex items-start justify-between mb-4">
                    <div>
                        <div class="pay-row"><span class="pay-label">Network:</span></div>
                        <div class="pay-row"><span class="pay-label">Amount:</span></div>
                        <div class="pay-row"><span class="pay-label">USD Value:</span></div>
                    </div>
                    <div class="text-right">
                        <div id="cryptoNetwork" class="pay-label font-semibold">Ethereum (ERC-20)</div>
                        <div id="cryptoAmount" class="font-semibold text-[#37322F]">—</div>
                        <div id="cryptoUsd" class="text-sm text-[#605A57]">—</div>
                    </div>
                </div>

                <div class="mb-4">
                    <label for="cryptoAddressInput" class="block text-sm text-[#37322F] font-medium mb-2">Send
                        Payment To:</label>
                    <div class="flex gap-2">
                        <input id="cryptoAddressInput" type="text" class="readonly-input"
                            value="{{ env('POC_VAULT_ADDRESS') }}">
                        <button id="copyAddressBtn" type="button" class="btn btn-outline btn-sm">Copy</button>
                    </div>
                </div>

                <div id="cryptoBanner" class="banner banner-info" hidden></div>

                <div class="note note-warn mt-4 mb-6">
                    ⚠️ Mohon cek kembali alamat wallet sebelum mengirim pembayaran.
                </div>

                <div id="pickupCrypto" class="mt-4"></div>

                {{-- Upload bukti pembayaran untuk CRYPTO --}}
                <div id="cryptoUploadWrap" hidden class="mt-6">
                    <div class="payment-card">
                        <h3 class="text-xl font-semibold text-[#37322F] mb-3">Upload Bukti Pembayaran (Crypto)</h3>

                        <label
                            class="block border-2 border-dashed border-[#E0DEDB] rounded-xl p-10 text-center cursor-pointer bg-[rgba(55,50,47,0.02)]">
                            <input id="cryptoProofInput" type="file" accept="image/*" class="hidden">
                            <div id="cryptoProofEmpty" class="text-sm text-[#605A57]">Klik untuk pilih gambar
                                (JPG/PNG/WebP, maks 5MB)</div>
                            <img id="cryptoProofPreview" src="" alt="Crypto payment proof"
                                class="mx-auto max-h-[360px] rounded-lg hidden">
                        </label>

                        <div class="payment-actions mt-4">
                            <button id="cryptoUploadBtn" class="btn btn-primary py-3.5">Submit Payment
                                Proof</button>
                        </div>
                    </div>
                </div>

                <div class="payment-actions mt-4">
                    <button id="cryptoConfirmBtn" class="btn btn-primary w-full py-3.5">I have Sent the
                        Crypto</button>
                    <button id="completePaymentBtn" class="btn btn-outline w-full py-3.5">Complete Payment
                        (On-chain)</button>
                </div>
            </div>
        </div>
    </section>

    <script>
        (function() {
            'use strict';

            const LS_KEY = 'cart';
            let cart = [];

            // EL
            const toggleWrap = document.getElementById('toggleWrap');
            const btnProducts = document.getElementById('btnProducts');
            const btnCart = document.getElementById('btnCart');
            const cartBadge = document.getElementById('cartBadge');
            const viewToggleSection = document.getElementById('viewToggleSection');
            const heroSection = document.getElementById('heroSection');
            const toggleThumb = document.getElementById('toggleThumb');

            const productsSection = document.getElementById('productsSection');
            const cartSection = document.getElementById('cartSection');
            const cartEmpty = document.getElementById('cartEmpty');
            const cartFilled = document.getElementById('cartFilled');
            const cartItemsEl = document.getElementById('cartItems');

            const subtotalEl = document.getElementById('subtotalAmount');
            const totalEl = document.getElementById('totalAmount');
            const discountRow = document.getElementById('discountRow');
            const discountAmountEl = document.getElementById('discountAmount');

            const browseBtn = document.getElementById('browseBtn');
            const checkoutBtn = document.getElementById('checkoutBtn');
            const clearBtn = document.getElementById('clearBtn');
            const toastEl = document.getElementById('toast');

            // Payment sections
            const paymentSection = document.getElementById('paymentSection');
            const paymentBackBtn = document.getElementById('paymentBackBtn');
            const paymentContinueBtn = document.getElementById('paymentContinueBtn');
            const paymentOptionQris = document.getElementById('paymentOptionQris');
            const paymentOptionCrypto = document.getElementById('paymentOptionCrypto');
            const idrTotalPayEl = document.getElementById('idrTotalPay');

            // QRIS
            const qrisSection = document.getElementById('qrisSection');
            const qrisBackBtn = document.getElementById('qrisBackBtn');
            const idrTotalQrisEl = document.getElementById('idrTotalQris');
            const qrisUploadWrap = document.getElementById('qrisUploadWrap');
            const qrisProofInput = document.getElementById('qrisProofInput');
            const qrisProofEmpty = document.getElementById('qrisProofEmpty');
            const qrisProofPreview = document.getElementById('qrisProofPreview');
            const qrisUploadBtn = document.getElementById('qrisUploadBtn');
            // Note: duplicate id 'completePaymentBtn' exists; scope within section
            const qrisCompleteBtn = qrisSection ? qrisSection.querySelector('#completePaymentBtn') : null;

            // Crypto
            const cryptoSection = document.getElementById('cryptoSection');
            const cryptoBackBtn = document.getElementById('cryptoBackBtn');
            const cryptoConfirmBtn = document.getElementById('cryptoConfirmBtn');
            const cryptoUploadWrap = document.getElementById('cryptoUploadWrap');
            const cryptoProofInput = document.getElementById('cryptoProofInput');
            const cryptoProofEmpty = document.getElementById('cryptoProofEmpty');
            const cryptoProofPreview = document.getElementById('cryptoProofPreview');
            const cryptoUploadBtn = document.getElementById('cryptoUploadBtn');
            // duplicate id, scope within crypto section
            const cryptoCompleteBtn = cryptoSection ? cryptoSection.querySelector('#completePaymentBtn') : null;
            const copyAddressBtn = document.getElementById('copyAddressBtn');
            const cryptoAddressInput = document.getElementById('cryptoAddressInput');
            const cryptoBanner = document.getElementById('cryptoBanner');
            const cryptoNetworkEl = document.getElementById('cryptoNetwork');
            const cryptoAmountEl = document.getElementById('cryptoAmount');
            const cryptoUsdEl = document.getElementById('cryptoUsd');
            const networkPill = document.getElementById('networkPill');
            const rateRefreshBtn = document.getElementById('rateRefreshBtn');
            const assetOptionEth = document.getElementById('assetOptionEth');
            const assetOptionToken = document.getElementById('assetOptionToken');
            const tokenSymbolSelect = document.getElementById('tokenSymbolSelect');

            // Utils
            const fmt = (v) => new Intl.NumberFormat('id-ID').format(Math.round(v || 0));
            const save = () => localStorage.setItem(LS_KEY, JSON.stringify(cart));
            const load = () => {
                try {
                    cart = JSON.parse(localStorage.getItem(LS_KEY) || '[]') || [];
                } catch {
                    cart = [];
                }
            };
            const toast = (msg) => {
                if (!toastEl) return;
                toastEl.textContent = msg;
                toastEl.hidden = false;
                setTimeout(() => {
                    if (toastEl) toastEl.hidden = true;
                }, 2000);
            };

            const computeSubtotal = () => cart.reduce((s, i) => s + (i.price * i.quantity), 0);
            const computeCoffeeDonutDiscount = () => {
                let coffeeQty = 0;
                let donutQty = 0;
                for (const item of cart) {
                    const n = (item.type || '').toLowerCase();
                    if (n.includes('coffee')) coffeeQty += item.quantity || 0;
                    if (n.includes('donut')) donutQty += item.quantity || 0;
                }
                const pairs = Math.min(coffeeQty, donutQty);
                const discountPerPair = 2000; // 7000 → 5000
                return Math.max(0, pairs * discountPerPair);
            };
            const getCartTotal = () => {
                const subtotal = computeSubtotal();
                const discount = computeCoffeeDonutDiscount();
                return Math.max(0, subtotal - discount);
            };

            function showOnlySection(section) {
                // Core sections
                productsSection.hidden = section !== productsSection;
                cartSection.hidden = section !== cartSection;
                paymentSection.hidden = section !== paymentSection;
                qrisSection.hidden = section !== qrisSection;
                cryptoSection.hidden = section !== cryptoSection;
            }

            function goToPayment() {
                const total = getCartTotal();
                if (idrTotalPayEl) idrTotalPayEl.textContent = fmt(total);
                // Reset upload areas
                // if (qrisUploadWrap) qrisUploadWrap.hidden = true;
                // if (cryptoUploadWrap) cryptoUploadWrap.hidden = true;
                showOnlySection(paymentSection);
                // Update toggle visual to neither mode
                toggleWrap.classList.remove('mode-products', 'mode-cart');
                btnProducts.classList.remove('is-active');
                btnCart.classList.remove('is-active');
                if (viewToggleSection) viewToggleSection.hidden = true;
                if (heroSection) heroSection.hidden = true;
                window.scrollTo({
                    top: 0,
                    behavior: 'smooth'
                });
            }

            function goToQris() {
                const total = getCartTotal();
                if (idrTotalQrisEl) idrTotalQrisEl.textContent = fmt(total);
                showOnlySection(qrisSection);
                window.scrollTo({
                    top: 0,
                    behavior: 'smooth'
                });
            }

            function goToCrypto() {
                const total = getCartTotal();
                // Keep simple placeholders for amount display
                if (cryptoAmountEl) cryptoAmountEl.textContent = '—';
                if (cryptoUsdEl) cryptoUsdEl.textContent = '—';
                showOnlySection(cryptoSection);
                window.scrollTo({
                    top: 0,
                    behavior: 'smooth'
                });
            }

            // Render
            function renderBadge() {
                const count = cart.reduce((s, i) => s + i.quantity, 0);
                if (count > 0) {
                    cartBadge.style.display = 'inline-block';
                    cartBadge.textContent = String(count);
                } else {
                    cartBadge.style.display = 'none';
                    cartBadge.textContent = '0';
                }
            }

            function renderSummary() {
                const subtotal = computeSubtotal();
                const discount = computeCoffeeDonutDiscount();
                subtotalEl.textContent = fmt(subtotal);
                if (discountRow && discountAmountEl) {
                    if (discount > 0) {
                        discountRow.hidden = false;
                        discountAmountEl.textContent = fmt(discount);
                    } else {
                        discountRow.hidden = true;
                        discountAmountEl.textContent = '0';
                    }
                }
                totalEl.textContent = fmt(Math.max(0, subtotal - discount));
            }

            function renderCartList() {
                if (cart.length === 0) {
                    cartEmpty.hidden = false;
                    cartFilled.hidden = true;
                    return;
                }
                cartEmpty.hidden = true;
                cartFilled.hidden = false;
                cartItemsEl.innerHTML = '';
                cart.forEach((item, index) => {
                    const row = document.createElement('div');
                    row.className = 'flex gap-4 border border-[#E0DEDB] bg-white p-4';
                    row.innerHTML = `
                        <div class="w-1/2 aspect-square overflow-hidden bg-[rgba(55,50,47,.03)] flex-shrink-0">
                            <img src="${item.image || 'https://placehold.co/96x96/f5f5f5/999999?text=Product'}" alt="${item.name}" class="w-full h-full object-cover" />
                        </div>
                        <div class="flex-1 flex flex-col justify-between">
                            <div>
                                <h4 class="font-serif font-bold text-2xl text-[rgba(55,50,47,.90)] mb-1">${item.name}</h4>
                                <p class="text-sm text-[#605A57]">Rp ${fmt(item.price * item.quantity)}</p>
                            </div>
                            <div class="flex justify-between items-center">
                                
                                <button data-role="dec" data-index="${index}" class="w-8 h-8 p-0 rounded-lg border border-[#E0DEDB] text-[#37322F] bg-transparent hover:bg-[rgba(55,50,47,0.03)]">-</button>
                                <span class="w-8 text-center font-semibold text-[#37322F]">${item.quantity}</span>
                                <button data-role="inc" data-index="${index}" class="w-8 h-8 p-0 rounded-lg border border-[#E0DEDB] text-[#37322F] bg-transparent hover:bg-[rgba(55,50,47,0.03)]">+</button>
                     
                            </div>
                        </div>
                    `;
                    cartItemsEl.appendChild(row);
                });
            }

            function renderAll() {
                renderBadge();
                renderSummary();
                renderCartList();
            }

            // View switch
            function switchView(mode) {
                const isProducts = mode === 'products';
                productsSection.hidden = !isProducts;
                cartSection.hidden = isProducts;
                toggleWrap.classList.toggle('mode-products', isProducts);
                toggleWrap.classList.toggle('mode-cart', !isProducts);
                btnProducts.classList.toggle('is-active', isProducts);
                btnCart.classList.toggle('is-active', !isProducts);
                if (toggleThumb) {
                    if (isProducts) {
                        toggleThumb.classList.remove('left-[calc(50%+4px)]', 'right-1');
                        toggleThumb.classList.add('left-1', 'right-[calc(50%+4px)]');
                    } else {
                        toggleThumb.classList.remove('left-1', 'right-[calc(50%+4px)]');
                        toggleThumb.classList.add('left-[calc(50%+4px)]', 'right-1');
                    }
                }
            }

            // Events
            btnProducts.addEventListener('click', () => switchView('products'));
            btnCart.addEventListener('click', () => switchView('cart'));
            browseBtn?.addEventListener('click', () => switchView('products'));

            const addToCartButtons = document.querySelectorAll('[data-role="add-to-cart"]');
            addToCartButtons.forEach(addToCartButton => {
                addToCartButton.addEventListener('click', (e) => {
                    const id = parseInt(addToCartButton.getAttribute('data-id'), 10);
                    const name = addToCartButton.getAttribute('data-name') || 'Product';
                    const price = parseInt(addToCartButton.getAttribute('data-price'), 10) || 0;
                    const img = addToCartButton.getAttribute('data-img') || '';
                    const type = addToCartButton.getAttribute('data-type');
                    const existing = cart.find(i => i.id === id);
                    if (existing) existing.quantity += 1;
                    else cart.push({
                        id,
                        name,
                        price,
                        image: img,
                        quantity: 1,
                        type
                    });
                    save();
                    renderAll();
                    notyf.success(`${name} added to cart`);
                });
            })


            cartItemsEl.addEventListener('click', (e) => {
                const decBtn = e.target.closest('[data-role="dec"]');
                const incBtn = e.target.closest('[data-role="inc"]');
                const rmBtn = e.target.closest('[data-role="remove"]');
                if (decBtn) {
                    const idx = parseInt(decBtn.getAttribute('data-index'), 10);
                    cart[idx].quantity -= 1;
                    if (cart[idx].quantity <= 0) cart.splice(idx, 1);
                    save();
                    renderAll();
                } else if (incBtn) {
                    const idx = parseInt(incBtn.getAttribute('data-index'), 10);
                    cart[idx].quantity += 1;
                    save();
                    renderAll();
                } else if (rmBtn) {
                    const idx = parseInt(rmBtn.getAttribute('data-index'), 10);
                    const name = cart[idx]?.name || 'Item';
                    cart.splice(idx, 1);
                    save();
                    renderAll();
                    toast(`${name} removed from cart`);
                }
            });

            checkoutBtn.addEventListener('click', () => {
                if (cart.length === 0) return;
                goToPayment();
            });

            // Payment selector events
            paymentBackBtn?.addEventListener('click', () => {
                showOnlySection(cartSection);
                switchView('cart');
                if (viewToggleSection) viewToggleSection.hidden = false;
                if (heroSection) heroSection.hidden = false;
            });
            paymentContinueBtn?.addEventListener('click', () => {
                const useQris = paymentOptionQris?.checked;
                if (useQris) goToQris();
                else goToCrypto();
            });

            // QRIS events
            qrisBackBtn?.addEventListener('click', () => {
                goToPayment();
            });
            qrisCompleteBtn?.addEventListener('click', () => {
                // if (qrisUploadWrap) qrisUploadWrap.hidden = false;
                toast('Please upload payment proof.');
            });
            qrisProofInput?.addEventListener('change', () => {
                const file = qrisProofInput.files && qrisProofInput.files[0];
                if (!file) return;
                const url = URL.createObjectURL(file);
                if (qrisProofEmpty) qrisProofEmpty.classList.add('hidden');
                if (qrisProofPreview) {
                    qrisProofPreview.src = url;
                    qrisProofPreview.classList.remove('hidden');
                }
            });
            qrisUploadBtn?.addEventListener('click', () => {
                toast('QRIS proof submitted.');
            });

            // Crypto events
            cryptoBackBtn?.addEventListener('click', () => {
                goToPayment();
            });
            cryptoConfirmBtn?.addEventListener('click', () => {
                if (cryptoUploadWrap) cryptoUploadWrap.hidden = false;
                toast('Please upload crypto transfer proof.');
            });
            cryptoProofInput?.addEventListener('change', () => {
                const file = cryptoProofInput.files && cryptoProofInput.files[0];
                if (!file) return;
                const url = URL.createObjectURL(file);
                if (cryptoProofEmpty) cryptoProofEmpty.classList.add('hidden');
                if (cryptoProofPreview) {
                    cryptoProofPreview.src = url;
                    cryptoProofPreview.classList.remove('hidden');
                }
            });
            cryptoUploadBtn?.addEventListener('click', () => {
                toast('Crypto proof submitted.');
            });
            cryptoCompleteBtn?.addEventListener('click', () => {
                if (cryptoBanner) {
                    cryptoBanner.hidden = false;
                    cryptoBanner.textContent = 'On-chain completion is not yet implemented in this demo.';
                }
                toast('On-chain completion is a placeholder.');
            });
            copyAddressBtn?.addEventListener('click', async () => {
                try {
                    await navigator.clipboard.writeText(cryptoAddressInput?.value || '');
                    toast('Address copied.');
                } catch {
                    toast('Failed to copy address.');
                }
            });
            rateRefreshBtn?.addEventListener('click', () => {
                toast('Rates refreshed.');
            });

            function updateNetworkLabels() {
                const isEth = assetOptionEth?.checked;
                const token = tokenSymbolSelect?.value || 'USDT';
                const networkName = 'Ethereum (ERC-20)';
                if (networkPill) networkPill.textContent = networkName;
                if (cryptoNetworkEl) cryptoNetworkEl.textContent = networkName;
                if (isEth) {
                    cryptoAmountEl && (cryptoAmountEl.textContent = '— ETH');
                } else {
                    cryptoAmountEl && (cryptoAmountEl.textContent = `— ${token}`);
                }
            }
            assetOptionEth?.addEventListener('change', updateNetworkLabels);
            assetOptionToken?.addEventListener('change', updateNetworkLabels);
            tokenSymbolSelect?.addEventListener('change', updateNetworkLabels);

            // Init
            load();
            renderAll();
            switchView('products');
        })();
    </script>
</x-layout.app>
