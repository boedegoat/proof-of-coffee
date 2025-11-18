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

    <div id="pocMeta" data-balance="{{ $pocTokenBalance ?? 0 }}" data-display="{{ $pocBalanceDisplay ?? '0.00' }}"
        class="hidden" aria-hidden="true"></div>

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

                <div class="bg-white border border-[#E0DEDB] p-6 sticky top-6 w-full space-y-4">
                    <h3 class="font-serif font-medium text-xl text-[#49423D] mb-4">Order Summary</h3>

                    <div id="pocRedeemSection" @class([
                        'rounded-2xl border border-[#E0DEDB] px-4 py-3 space-y-3 bg-white',
                        'hidden' => ($pocTokenBalance ?? 0) <= 0,
                    ])>
                        <div class="flex items-center gap-3">
                            <div class="flex-1">
                                <p class="text-[11px] uppercase tracking-[0.08em] text-[#8C7C73]">Use PoC Tokens</p>
                                <p class="text-sm text-[#49423D]">Available:
                                    <span class="font-semibold" id="pocBalanceLabel">
                                        {{ number_format($pocTokenBalance ?? 0, 0, '.', ',') }}
                                    </span>
                                    PoC
                                </p>
                            </div>
                            <img src="{{ asset('images/poc-token.png') }}" alt="PoC token"
                                class="h-10 w-10 object-contain">
                        </div>
                        <div class="flex items-center gap-2">
                            <input type="number" min="0" step="1" id="pocRedeemInput"
                                class="flex-1 rounded-xl border border-[#E0DEDB] px-3 py-2 text-sm focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#C37D4F]"
                                placeholder="Enter tokens to use">
                            <button type="button" id="pocRedeemMax"
                                class="px-4 py-2 rounded-xl border border-[#E0DEDB] text-sm font-medium text-[#37322F] hover:bg-[#F7F4F1]">Use
                                Max</button>
                        </div>
                        <p class="text-[12px] text-[#6C625B]">1 PoC Token = Rp 1. Discount applies instantly to this
                            order.</p>
                        <div class="flex justify-between text-sm font-semibold text-[#0F8A4B]">
                            <span>Discount from tokens</span>
                            <span>−Rp <span id="pocRedeemSummaryValue">0</span></span>
                        </div>
                    </div>

                    <div class="border-b border-[#E0DEDB] pb-4 mb-4">
                        <div class="flex justify-between text-sm mb-1">
                            <span class="">Subtotal</span>
                            <span>Rp <span id="subtotalAmount">0</span></span>
                        </div>
                        <div id="discountRow" class="flex justify-between text-sm mb-1 text-[#0F8A4B]" hidden>
                            <span class="">Coffee + Donut Discount</span>
                            <span>−Rp <span id="discountAmount">0</span></span>
                        </div>
                        <div id="pocDiscountRow"
                            class="flex justify-between text-sm mb-1 text-[#0F8A4B] font-semibold" hidden>
                            <span>PoC Token Discount</span>
                            <span>−Rp <span id="pocDiscountValue">0</span></span>
                        </div>
                    </div>

                    <div class="flex justify-between items-center mb-4">
                        <span class="font-serif font-bold text-lg text-[#37322F]">Total</span>
                        <span class="font-serif font-bold text-2xl text-[#37322F]">Rp <span
                                id="totalAmount">0</span></span>
                    </div>

                    <div id="pocEarnBox"
                        class="rounded-2xl border border-[#E0DEDB] bg-[#FBFAF9] px-4 py-3 flex flex-col gap-2">
                        <div class="flex flex-col items-start justify-between gap-4">
                            <div>
                                <p class="text-[11px] uppercase tracking-[0.08em] text-[#8C7C73] mb-1">PoC tokens
                                    you'll
                                    earn</p>
                                <div class="flex items-center gap-2">
                                    <img src="{{ asset('images/poc-token.png') }}" alt="PoC token"
                                        class="h-8 w-8 object-contain">
                                    <p class="text-2xl font-serif text-[#2F241E]">
                                        +<span id="pocEarnValue">0</span> PoC
                                    </p>
                                </div>
                            </div>
                            <p class="text-[10px] text-[#6C625B]">
                                Earn 10% tokens on every completed payment. PoC tokens spent don’t
                                generate new rewards.
                            </p>
                        </div>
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

            <div class="payment-card text-center rounded-2xl border border-[#E0DEDB] bg-white p-5 shadow-sm sm:p-8">
                <h2 class="text-3xl font-semibold text-[#37322F] mb-1">Scan QR Code</h2>
                <p class="text-sm text-[#605A57] mb-6">Gunakan aplikasi e-wallet kamu untuk scan & bayar</p>

                <div class="qr-box mb-6">
                    <img src="{{ asset('images/qris.jpeg') }}" alt="QRIS Code"
                        class="max-w-sm mx-auto max-h-full w-full rounded-xl object-contain" loading="lazy">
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

                <div
                    class="mt-4 flex items-start gap-3 rounded-xl border border-[#F4B397] bg-[#FEF4F0] px-4 py-3 text-sm text-[#B5471B]">
                    <svg class="w-4 h-4 mt-0.5 flex-shrink-0" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10"></circle>
                        <path d="M12 8v5" />
                        <path d="M12 16h.01" />
                    </svg>
                    <span>Please upload your payment proof before tapping “I have Made the Payment”.</span>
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

            <div class="payment-card rounded-2xl border border-[#E0DEDB] bg-white p-5 shadow-sm sm:p-8">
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

                <div class="mb-4">
                    <label for="cryptoTxHash" class="block text-sm text-[#37322F] font-semibold mb-1">Transaction hash
                        (optional but recommended)</label>
                    <input id="cryptoTxHash" type="text" placeholder="0x..."
                        class="w-full rounded-xl border border-[#E0DEDB] px-4 py-2 text-sm focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#C37D4F]">
                    <p class="text-xs text-[#6C625B] mt-1">Paste the Arbiscan transaction hash once your transfer is
                        broadcast.</p>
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

                <div
                    class="mt-4 flex items-start gap-3 rounded-xl border border-[#F4B397] bg-[#FEF4F0] px-4 py-3 text-sm text-[#B5471B]">
                    <svg class="w-4 h-4 mt-0.5 flex-shrink-0" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10"></circle>
                        <path d="M12 8v5" />
                        <path d="M12 16h.01" />
                    </svg>
                    <span>Upload your payment proof or tx screenshot before confirming this payment.</span>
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

    @push('scripts')
        @vite('resources/js/order.js')
    @endpush
</x-layout.app>
