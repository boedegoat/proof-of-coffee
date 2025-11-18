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

                <div class="pay-methods grid gap-3 mb-6">
                    <label data-pay-card="qris"
                        class="cursor-pointer rounded-xl border border-[#E0DEDB] bg-white hover:bg-gray-50 p-4 flex items-center gap-3 transition">
                        <input id="paymentOptionQris" type="radio" name="payment" value="qris" class="sr-only"
                            checked>
                        <div
                            class="w-20 h-12 flex items-center justify-center bg-white rounded-md border border-[#E0DEDB] overflow-hidden">
                            <img src="/images/qris-logo.png" alt="QRIS" class="h-10 object-contain">
                        </div>
                        <div class="flex-1">
                            <div class="text-base font-semibold text-[#37322F]">QRIS</div>
                            <div class="text-sm text-[#605A57]">Pay with QR Code</div>
                        </div>
                    </label>

                    <label data-pay-card="crypto"
                        class="cursor-pointer rounded-xl border border-[#E0DEDB] bg-white hover:bg-gray-50 p-4 flex items-center gap-3 transition">
                        <input id="paymentOptionCrypto" type="radio" name="payment" value="crypto"
                            class="sr-only">
                        <div
                            class="w-20 h-12 flex items-center justify-center bg-white rounded-md border border-[#E0DEDB] overflow-hidden">
                            <img src="/images/ethereum-logo.png" alt="Crypto" class="h-8 object-contain">
                        </div>
                        <div class="flex-1">
                            <div class="text-base font-semibold text-[#37322F]">Crypto</div>
                            <div class="text-sm text-[#605A57]">Pay with supported cryptocurrencies</div>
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
        <div class="max-w-md mx-auto">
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

                <div id="pickupQris" class="mt-4 text-left"></div>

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

                <div class="mb-4">
                    <div class="text-sm text-[#605A57] mb-2 font-semibold">Pay with</div>
                    <div class="flex flex-col gap-3">
                        <label
                            class="inline-flex flex-col items-start gap-1.5 px-4 py-3 rounded-xl border border-[#E0DEDB] bg-white hover:bg-gray-50 cursor-pointer w-full">
                            <input id="cryptoChoiceUsdt" type="radio" name="cryptoAssetChoice" value="USDT"
                                class="sr-only" checked>
                            <div class="flex items-center gap-2">
                                <div
                                    class="w-7 h-7 rounded-md bg-white border border-[#E0DEDB] overflow-hidden flex items-center justify-center">
                                    <img src="/images/usdt-logo.png" alt="USDT" class="h-5 object-contain">
                                </div>
                                <span class="text-sm font-semibold text-[#37322F] select-none">USDT</span>
                            </div>
                            <div class="text-xs text-[#605A57]">Pay with Tether (USDT) stablecoin</div>
                        </label>
                        <label
                            class="inline-flex flex-col items-start gap-1.5 px-4 py-3 rounded-xl border border-[#E0DEDB] bg-white hover:bg-gray-50 cursor-pointer w-full">
                            <input id="cryptoChoiceUsdc" type="radio" name="cryptoAssetChoice" value="USDC"
                                class="sr-only">
                            <div class="flex items-center gap-2">
                                <div
                                    class="w-7 h-7 rounded-md bg-white border border-[#E0DEDB] overflow-hidden flex items-center justify-center">
                                    <img src="/images/usdc-logo.png" alt="USDC" class="h-5 object-contain">
                                </div>
                                <span class="text-sm font-semibold text-[#37322F] select-none">USDC</span>
                            </div>
                            <div class="text-xs text-[#605A57]">Pay with USD Coin (USDC) stablecoin</div>
                        </label>
                        <label
                            class="inline-flex flex-col items-start gap-1.5 px-4 py-3 rounded-xl border border-[#E0DEDB] bg-white hover:bg-gray-50 cursor-pointer w-full">
                            <input id="cryptoChoiceEth" type="radio" name="cryptoAssetChoice" value="ETH"
                                class="sr-only">
                            <div class="flex items-center gap-2">
                                <div
                                    class="w-7 h-7 rounded-md bg-white border border-[#E0DEDB] overflow-hidden flex items-center justify-center">
                                    <img src="/images/ethereum-logo.png" alt="ETH" class="h-5 object-contain">
                                </div>
                                <span class="text-sm font-semibold text-[#37322F] select-none">ETH</span>
                            </div>
                            <div class="text-xs text-[#605A57]">Pay with Ethereum Native Coin</div>
                        </label>
                    </div>
                </div>

                <!-- simplified: rates control removed -->

                <div class="bg-white border border-[#E0DEDB] rounded-xl p-4 flex items-start justify-between mb-4">
                    <div>
                        <div class="pay-row"><span class="pay-label">Network:</span></div>
                        <div class="pay-row"><span class="pay-label">Amount:</span></div>
                    </div>
                    <div class="text-right">
                        <div class="flex items-center justify-end gap-2">
                            <img src="/images/arbitrum-logo.png" alt="Arbitrum One" class="h-5 w-5 rounded-full">
                            <div id="cryptoNetwork" class="pay-label font-semibold">Arbitrum One</div>
                        </div>
                        <div class="flex items-center justify-end gap-2">
                            <img id="cryptoAssetLogo" src="/images/usdt-logo.png" alt="Asset"
                                class="h-5 w-5 rounded-full">
                            <div id="cryptoAmount" class="font-semibold text-[#37322F]">—</div>
                        </div>
                    </div>
                </div>

                <div class="mb-4">
                    <div class="flex items-center justify-between mb-2">
                        <label for="cryptoAddressInput" class="block text-sm text-[#37322F] font-semibold">Send to
                            this address using Arbitrum One network</label>
                    </div>
                    @php
                        $vault = env('POC_VAULT_ADDRESS', '');
                        $vaultShort = $vault !== '' ? substr($vault, 0, 6) . '...' . substr($vault, -4) : '';
                    @endphp
                    <div class="flex gap-2">
                        <input id="cryptoAddressInput" type="hidden" value="{{ $vaultShort }}"
                            data-full="{{ $vault }}">
                        <div id="addressDisplay"
                            class="flex-1 rounded-xl border border-[#E0DEDB] bg-[#F9FAFB] px-4 py-3 flex items-center justify-between cursor-pointer group">
                            <div class="flex items-center gap-2">
                                <span class="inline-block w-2 h-2 rounded-full bg-emerald-500"></span>
                                <span
                                    class="font-mono text-[#111827] font-medium tracking-tight">{{ $vaultShort ?: '—' }}</span>
                            </div>
                            <span
                                class="text-sm text-[#6B7280] underline decoration-dotted group-hover:text-[#37322F]">
                                click to copy address
                            </span>
                        </div>
                    </div>
                    <a href="https://arbiscan.io/address/0xFa517273B5d094B8692567855D139C75fac1D235" target="_blank"
                        class="inline-block mt-2 text-indigo-600 hover:text-indigo-700 underline text-sm">view address
                        on
                        blockchain explorer</a>
                </div>

                <div id="cryptoBanner" class="banner banner-info" hidden></div>

                <div class="mt-4 mb-6 text-sm bg-yellow-100 text-yellow-800 p-2 rounded-lg border border-yellow-300">
                    ⚠️ Make sure you send to the correct address on the Arbitrum One network. Sending to a wrong
                    address/network can result in loss of funds.
                </div>

                <div id="cryptoGuide" class="mb-4">
                    <div class="flex items-center justify-between mb-2">
                        <h3 class="text-sm font-semibold text-[#37322F]">How to pay with <span
                                id="guideSymbol">USDT</span></h3>
                        <button id="cryptoGuideToggle" type="button"
                            class="text-sm text-[#37322F] underline decoration-dotted hover:opacity-80">Show
                            guide</button>
                    </div>
                    <div id="cryptoGuideBody" class="grid gap-3" hidden>
                        <div class="rounded-xl border border-[#E0DEDB] bg-white p-4">
                            <div class="text-xs font-semibold text-[#37322F] mb-2">If paying via Exchange (Indodax,
                                Pintu, Pluang, etc.)</div>
                            <ol class="list-decimal pl-5 text-sm text-[#605A57] space-y-1">
                                <li>Open your exchange app and go to Send/Transfer.</li>
                                <li>Select the asset <span class="guideSymbol">USDT</span> and network Arbitrum One
                                    (ARB).</li>
                                <li>Paste the address above, double‑check it carefully.</li>
                                <li>Enter the amount shown in “Amount” in <span class="guideSymbol">USDT</span>.</li>
                                <li>Confirm the withdrawal and wait for on‑chain confirmation.</li>
                                <li>Upload your payment proof (screenshot/receipt) below, then click “I have made the
                                    payment”.</li>
                            </ol>
                        </div>
                        <div class="rounded-xl border border-[#E0DEDB] bg-white p-4">
                            <div class="text-xs font-semibold text-[#37322F] mb-2">If paying via Wallet (MetaMask,
                                Rabby, etc.)</div>
                            <ol class="list-decimal pl-5 text-sm text-[#605A57] space-y-1">
                                <li>Open your wallet and switch network to Arbitrum One.</li>
                                <li>If needed, add/bridge <span class="guideSymbol">USDT</span> to Arbitrum One.
                                </li>
                                <li>Click “Send/Transfer”, paste the address above and verify it.</li>
                                <li>Set the amount to the exact “Amount” shown in <span
                                        class="guideSymbol">USDT</span>/ETH.</li>
                                <li>Confirm the transaction and wait for it to be confirmed.</li>
                                <li>Upload your payment proof (screenshot/tx hash) below, then click “I have made the
                                    payment”.</li>
                            </ol>
                        </div>
                    </div>
                </div>



                <div id="pickupCrypto" class="mt-4"></div>

                {{-- Upload bukti pembayaran untuk CRYPTO --}}
                <div id="cryptoUploadWrap" class="mt-6">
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
                    </div>
                </div>

                <div class="payment-actions mt-4">
                    <button id="completePaymentBtn"
                        class="rounded-full bg-[#37322F] text-[#FBFAF9] hover:opacity-90 w-full py-3 mb-2 mt-4">I have
                        Made
                        the
                        Payment</button>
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
            // Pretty pay-card selection
            const payCardQris = paymentSection ? paymentSection.querySelector('label[data-pay-card="qris"]') : null;
            const payCardCrypto = paymentSection ? paymentSection.querySelector('label[data-pay-card="crypto"]') : null;

            function refreshPayCards() {
                const isQris = !!paymentOptionQris?.checked;
                const base =
                    'cursor-pointer rounded-xl border p-4 flex items-center gap-3 transition ';
                if (payCardQris) {
                    payCardQris.className = base + (isQris ?
                        'border-[#37322F] bg-[#FBFAF9] ring-1 ring-[#37322F]' :
                        'border-[#E0DEDB] bg-white hover:bg-gray-50');
                }
                if (payCardCrypto) {
                    payCardCrypto.className = base + (!isQris ?
                        'border-[#37322F] bg-[#FBFAF9] ring-1 ring-[#37322F]' :
                        'border-[#E0DEDB] bg-white hover:bg-gray-50');
                }
            }
            paymentOptionQris?.addEventListener('change', refreshPayCards);
            paymentOptionCrypto?.addEventListener('change', refreshPayCards);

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
            const addressDisplay = document.getElementById('addressDisplay');
            const cryptoAddressInput = document.getElementById('cryptoAddressInput');
            const cryptoBanner = document.getElementById('cryptoBanner');
            const cryptoNetworkEl = document.getElementById('cryptoNetwork');
            const cryptoAmountEl = document.getElementById('cryptoAmount');
            const cryptoUsdEl = document.getElementById('cryptoUsd');
            const cryptoAssetLogo = document.getElementById('cryptoAssetLogo');
            const networkPill = document.getElementById('networkPill');
            const rateRefreshBtn = document.getElementById('rateRefreshBtn');
            const cryptoChoiceEth = document.getElementById('cryptoChoiceEth');
            const cryptoChoiceUsdt = document.getElementById('cryptoChoiceUsdt');
            const cryptoChoiceUsdc = document.getElementById('cryptoChoiceUsdc');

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
                refreshPayCards && refreshPayCards();
                window.scrollTo({
                    top: 0,
                    behavior: 'smooth'
                });
            }

            function goToQris() {
                const total = getCartTotal();
                if (idrTotalQrisEl) idrTotalQrisEl.textContent = fmt(total);
                showOnlySection(qrisSection);
                // Render pickup time options for QRIS on first entry
                if (typeof ensurePickupRenderedFor === 'function') {
                    ensurePickupRenderedFor('qris');
                }
                window.scrollTo({
                    top: 0,
                    behavior: 'smooth'
                });
            }

            function goToCrypto() {
                const total = getCartTotal();
                // Keep simple placeholders for amount display
                renderCryptoBox && renderCryptoBox();
                showOnlySection(cryptoSection);
                // Render pickup time options for Crypto on first entry
                if (typeof ensurePickupRenderedFor === 'function') {
                    ensurePickupRenderedFor('crypto');
                }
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

            // Clear cart
            clearBtn?.addEventListener('click', () => {
                if (cart.length === 0) {
                    toast('Cart is already empty');
                    return;
                }
                if (confirm('Clear your cart?')) {
                    cart = [];
                    save();
                    renderAll();
                    // Return to products view for a clean state
                    switchView('products');
                    toast('Cart cleared');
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
            qrisCompleteBtn?.addEventListener('click', (ev) => {
                // Require pickup selection before proceeding
                if (typeof requirePickupOrToast === 'function' && !requirePickupOrToast('qris')) {
                    ev.preventDefault();
                    ev.stopImmediatePropagation();
                    return;
                }
                // Guide user to upload proof
                if (qrisUploadWrap) {
                    qrisUploadWrap.hidden = false;
                    qrisUploadWrap.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                } else {
                    toast('Please upload payment proof.');
                }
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
            cryptoConfirmBtn?.addEventListener('click', (ev) => {
                // Require pickup selection before showing upload
                if (typeof requirePickupOrToast === 'function' && !requirePickupOrToast('crypto')) {
                    ev.preventDefault();
                    ev.stopImmediatePropagation();
                    return;
                }
                if (cryptoUploadWrap) {
                    cryptoUploadWrap.hidden = false;
                    cryptoUploadWrap.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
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
            async function doCopyAddress() {
                const full = cryptoAddressInput?.getAttribute('data-full') || cryptoAddressInput?.value ||
                    '';
                try {
                    await navigator.clipboard.writeText(full);
                    if (typeof notyf !== 'undefined') {
                        notyf.success('Address copied to clipboard');
                    } else {
                        toast('Address copied.');
                    }
                } catch {
                    // fallback
                    try {
                        const tmp = document.createElement('textarea');
                        tmp.value = full;
                        document.body.appendChild(tmp);
                        tmp.select();
                        document.execCommand('copy');
                        document.body.removeChild(tmp);
                        if (typeof notyf !== 'undefined') {
                            notyf.success('Address copied to clipboard');
                        } else {
                            toast('Address copied.');
                        }
                    } catch {
                        if (typeof notyf !== 'undefined') {
                            notyf.error('Failed to copy address');
                        } else {
                            toast('Failed to copy address.');
                        }
                    }
                }
            }
            copyAddressBtn?.addEventListener('click', doCopyAddress);
            addressDisplay?.addEventListener('click', doCopyAddress);

            async function getRates(from = "IDR", to, amount) {
                const res = await fetch(
                    `/api/v1/price-conversion?from=${from}&to=${to}&amount=${amount}`
                )
                if (!res.ok) {
                    return null
                }
                const json = await res.json()
                const {
                    data,
                    status
                } = json
                if (status.error_message) {
                    return null
                }
                return {
                    price: data[0].quote[to].price,
                    lastUpdated: data[0].quote[to].last_updated
                }
            }

            function getSelectedCrypto() {
                if (cryptoChoiceEth?.checked) return 'ETH';
                if (cryptoChoiceUsdt?.checked) return 'USDT';
                if (cryptoChoiceUsdc?.checked) return 'USDC';
                return 'ETH';
            }

            async function renderCryptoBox() {
                const totalIdr = getCartTotal();
                const sel = getSelectedCrypto();
                if (networkPill) networkPill.textContent = 'Arbitrum One';
                if (cryptoNetworkEl) cryptoNetworkEl.textContent = 'Arbitrum One';
                if (cryptoAssetLogo) {
                    cryptoAssetLogo.src = "";
                    cryptoAssetLogo.alt = "";
                }
                cryptoAmountEl.textContent = `fetching...`;
                if (sel === 'ETH') {
                    const rates = await getRates("IDR", "ETH", totalIdr)
                    const price = rates?.price ?? 0
                    cryptoAmountEl.textContent = `${price.toFixed(6)} ETH`;
                    if (cryptoAssetLogo) {
                        cryptoAssetLogo.src = '/images/ethereum-logo.png';
                        cryptoAssetLogo.alt = 'ETH';
                    }
                } else {
                    const rates = await getRates("IDR", sel, totalIdr)
                    const price = rates?.price ?? 0
                    cryptoAmountEl.textContent = `${price.toFixed(2)} ${sel}`;
                    if (cryptoAssetLogo) {
                        cryptoAssetLogo.src = sel === 'USDT' ? '/images/usdt-logo.png' : '/images/usdc-logo.png';
                        cryptoAssetLogo.alt = sel;
                    }
                }
                // Update guide currency labels
                document.querySelectorAll('.guideSymbol').forEach((el) => {
                    el.textContent = sel;
                });
                const guideTitle = document.getElementById('guideSymbol');
                if (guideTitle) guideTitle.textContent = sel;
            }

            // selection handlers
            [cryptoChoiceEth, cryptoChoiceUsdt, cryptoChoiceUsdc].forEach((el) => {
                el?.addEventListener('change', renderCryptoBox);
                // style selected pill
                el?.parentElement?.addEventListener('click', () => {
                    const labels = [cryptoChoiceEth, cryptoChoiceUsdt, cryptoChoiceUsdc].map(i => i
                        ?.parentElement).filter(Boolean);
                    labels.forEach(label => {
                        const input = label.querySelector('input[type="radio"]');
                        const checked = input && input.checked;
                        label.className =
                            'inline-flex flex-col items-start gap-1.5 px-4 py-3 rounded-xl border text-sm cursor-pointer transition w-full ' +
                            (checked ?
                                'border-[#37322F] bg-[#FBFAF9] text-[#37322F] ring-1 ring-[#37322F]' :
                                'border-[#E0DEDB] bg-white text-[#37322F] hover:bg-gray-50');
                    });
                });
            });
            // Initialize selection styles and the amount box (USDT default)
            (function initCryptoChoiceUI() {
                const labels = [cryptoChoiceEth, cryptoChoiceUsdt, cryptoChoiceUsdc].map(i => i
                    ?.parentElement).filter(Boolean);
                labels.forEach(label => {
                    const input = label.querySelector('input[type="radio"]');
                    const checked = input && input.checked;
                    label.className =
                        'inline-flex flex-col items-start gap-1.5 px-4 py-3 rounded-xl border text-sm cursor-pointer transition w-full ' +
                        (checked ?
                            'border-[#37322F] bg-[#FBFAF9] text-[#37322F] ring-1 ring-[#37322F]' :
                            'border-[#E0DEDB] bg-white text-[#37322F] hover:bg-gray-50');
                });
                renderCryptoBox();
            })();
            // Toggle guide visibility
            const guideToggleBtn = document.getElementById('cryptoGuideToggle');
            const guideBody = document.getElementById('cryptoGuideBody');
            guideToggleBtn?.addEventListener('click', () => {
                if (!guideBody) return;
                const isHidden = guideBody.hasAttribute('hidden');
                if (isHidden) {
                    guideBody.removeAttribute('hidden');
                    guideToggleBtn.textContent = 'Hide guide';
                } else {
                    guideBody.setAttribute('hidden', '');
                    guideToggleBtn.textContent = 'Show guide';
                }
            });

            /* ============================
                 Pickup Time Selector (QRIS & Crypto)
              ============================= */
            const pickupQrisContainer = document.getElementById('pickupQris');
            const pickupCryptoContainer = document.getElementById('pickupCrypto');

            let selectedPickupQris = null;
            let selectedPickupCrypto = null;

            function makePickupSlots() {
                // simplified: only "now" or custom time
                return ['now', 'custom'];
            }

            function renderPickup(containerEl, groupName, onChange) {
                if (!containerEl) return;
                containerEl.innerHTML = '';

                const wrap = document.createElement('div');
                wrap.className = 'bg-white border border-[#E0DEDB] rounded-xl p-4';

                const title = document.createElement('div');
                title.className = 'text-sm font-medium text-[#37322F] mb-2';
                title.textContent = 'Choose pickup time';
                wrap.appendChild(title);

                const grid = document.createElement('div');
                grid.className = 'flex flex-wrap gap-2 items-center';

                function styleChip(labelEl, checked) {
                    labelEl.className =
                        'inline-flex items-center gap-2 px-3 py-1.5 rounded-full border text-sm cursor-pointer transition ' +
                        (checked ?
                            'border-[#37322F] bg-[#FBFAF9] text-[#37322F] ring-1 ring-[#37322F]' :
                            'border-[#E0DEDB] bg-white text-[#37322F] hover:bg-gray-50');
                }

                // NOW chip
                const nowLabel = document.createElement('label');
                styleChip(nowLabel, true);
                const nowInput = document.createElement('input');
                nowInput.type = 'radio';
                nowInput.name = groupName;
                nowInput.value = 'now';
                nowInput.className = 'sr-only';
                const nowText = document.createElement('span');
                nowText.className = 'select-none';
                nowText.textContent = 'Now';
                nowLabel.appendChild(nowInput);
                nowLabel.appendChild(nowText);
                grid.appendChild(nowLabel);

                // CUSTOM chip with time input
                const customLabel = document.createElement('label');
                styleChip(customLabel, false);
                customLabel.style.display = 'inline-flex';
                const customInput = document.createElement('input');
                customInput.type = 'radio';
                customInput.name = groupName;
                customInput.value = 'custom';
                customInput.className = 'sr-only';
                const customText = document.createElement('span');
                customText.className = 'select-none';
                customText.textContent = 'At time';
                const timeField = document.createElement('input');
                timeField.type = 'time';
                timeField.className =
                    'ml-2 h-8 rounded-md border border-[#E0DEDB] px-2 text-sm text-[#37322F] bg-white disabled:opacity-50';
                timeField.disabled = true;

                customLabel.appendChild(customInput);
                customLabel.appendChild(customText);
                customLabel.appendChild(timeField);
                grid.appendChild(customLabel);

                // Behavior
                function selectNow() {
                    nowInput.checked = true;
                    customInput.checked = false;
                    timeField.disabled = true;
                    timeField.value = '';
                    styleChip(nowLabel, true);
                    styleChip(customLabel, false);
                    onChange('now');
                }

                function selectCustom() {
                    nowInput.checked = false;
                    customInput.checked = true;
                    timeField.disabled = false;
                    timeField.focus();
                    styleChip(nowLabel, false);
                    styleChip(customLabel, true);
                    onChange(timeField.value || null);
                }

                nowInput.addEventListener('change', selectNow);
                customInput.addEventListener('change', selectCustom);
                timeField.addEventListener('change', () => {
                    if (!customInput.checked) customInput.checked = true;
                    selectCustom();
                });

                // Default to NOW
                nowInput.checked = true;
                onChange('now');

                wrap.appendChild(grid);

                const hint = document.createElement('div');
                hint.className = 'text-xs text-[#605A57] mt-2';
                hint.textContent = '"Now" is for immediate pickup on the same day.';
                wrap.appendChild(hint);

                containerEl.appendChild(wrap);
            }

            function ensurePickupRenderedFor(panel) {
                if (panel === 'qris' && pickupQrisContainer && !pickupQrisContainer.dataset.rendered) {
                    renderPickup(pickupQrisContainer, 'pickup_qris', (val) => {
                        selectedPickupQris = val;
                    });
                    pickupQrisContainer.dataset.rendered = '1';
                }
                if (panel === 'crypto' && pickupCryptoContainer && !pickupCryptoContainer.dataset.rendered) {
                    renderPickup(pickupCryptoContainer, 'pickup_crypto', (val) => {
                        selectedPickupCrypto = val;
                    });
                    pickupCryptoContainer.dataset.rendered = '1';
                }
            }

            function requirePickupOrToast(type) {
                const val = (type === 'qris') ? selectedPickupQris : selectedPickupCrypto;
                if (!val) {
                    toast('Please choose a pickup time first');
                    return false;
                }
                return true;
            }

            // Note: ensure pickup sections are rendered when entering the panels via our navigation

            // Init
            load();
            renderAll();
            switchView('products');
        })();
    </script>
</x-layout.app>
