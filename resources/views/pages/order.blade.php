<x-layout.app title="Order - Proof of Coffee">
    {{-- Hero --}}
    <section class="border-b border-[rgba(55,50,47,0.12)]">
        <div class="container pad-hero">
            <div class="">
                <div class="chip">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none">
                        <path
                            d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"
                            stroke="#37322F" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                    <span class="font-medium text-[12px] leading-3">Our Store</span>
                </div>
                <h3 class="title">Premium Products Collection</h3>
                <p class="center">
                    Discover our curated selection of quality products.<br>
                    Easy ordering with real-time cart management.
                </p>
            </div>
        </div>
    </section>
    </header>

    {{-- View Toggle --}}
    <section class="view-toggle relative py-9">
        <div class="container flex justify-center">
            <div id="toggleWrap" class="toggle-wrap mode-products">
                <div class="toggle">
                    <div class="toggle-thumb"></div>
                    <button id="btnProducts" type="button" class="pill is-active">Products</button>
                    <button id="btnCart" type="button" class="pill has-badge">
                        <span>Cart</span>
                        <span id="cartBadge" class="badge">0</span>
                    </button>
                </div>
            </div>
        </div>
    </section>


    {{-- Products --}}
    <section id="productsSection" class="">
        <div class="container">
            <div class="products-grid">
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
                            <button
                                class="w-full mt-auto cursor-pointer relative px-4 py-[10px] bg-[#37322F] shadow-[0px_2px_4px_rgba(55,50,47,0.12)] overflow-hidden rounded-[99px] flex justify-center items-center">
                                <div
                                    class="w-full h-[41px] absolute left-0 top-[-0.5px] bg-gradient-to-b from-[rgba(255,255,255,0.20)] to-[rgba(0,0,0,0.10)] mix-blend-multiply">
                                </div>
                                <div class="flex justify-center flex-col text-[#FBFAF9] text-[13px] font-medium leading-5 font-sans"
                                    data-role="add-to-cart" data-id="{{ (int) $product->id }}"
                                    data-name="{{ e($product->name) }}" data-price="{{ $priceInt }}"
                                    data-img="{{ $img ?: '' }}">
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
    <section id="cartSection" hidden class="section-ruled py-12">
        <div class="container">
            <div id="cartEmpty" class="text-center py-16">
                <svg width="96" height="96" viewBox="0 0 24 24" fill="none" class="mx-auto mb-4"
                    style="color:rgba(55,50,47,.30)">
                    <path stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"
                        d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                </svg>
                <h3 class="font-serif font-medium text-2xl text-[#49423D] mb-2">Your cart is empty</h3>
                <p class="text-muted mb-4">Add some products to get started</p>
                <button id="browseBtn" class="btn btn-primary px-6 py-3">Browse Products</button>
            </div>

            <div id="cartFilled" hidden class="grid gap-6">
                <div class="grid gap-4">
                    <h3 class="font-serif font-medium text-2xl text-[#49423D] mb-2">Cart Items</h3>
                    <div id="cartItems" class="grid gap-3"></div>
                </div>

                <div class="card p-6 sticky top-6">
                    <h3 class="font-serif font-medium text-xl text-[#49423D] mb-4">Order Summary</h3>

                    <div class="border-b border-[#E0DEDB] pb-4 mb-4">
                        <div class="flex justify-between text-sm mb-1">
                            <span class="text-muted">Subtotal</span>
                            <span>Rp <span id="subtotalAmount">0</span></span>
                        </div>
                    </div>

                    <div class="flex justify-between items-center mb-4">
                        <span class="font-serif font-bold text-lg text-[#37322F]">Total</span>
                        <span class="font-serif font-bold text-2xl text-[#37322F]">Rp <span
                                id="totalAmount">0</span></span>
                    </div>

                    <button id="checkoutBtn" class="btn btn-primary w-full py-3 mb-2">Proceed to Checkout</button>
                    <button id="clearBtn" class="btn btn-outline w-full py-3">Clear Cart</button>
                </div>

            </div>
        </div>
    </section>

    <<<<<<< HEAD {{-- ============================
     PAYMENT SELECTOR (NEW)
============================= --}} <section id="paymentSection" hidden
        class="px-6 py-12 border-t border-[rgba(55,50,47,0.12)]">
        <div class="max-w-[1060px] mx-auto">
            <button id="paymentBackBtn" class="text-sm text-[#605A57] mb-6 hover:underline">← Back to Cart</button>

            <div class="payment-card">
                <h2 class="text-3xl font-semibold text-[#37322F] mb-1">Select Payment Method</h2>
                <p class="text-sm text-[#605A57] mb-6">Choose how you would like to pay for your order</p>

                <div class="pay-methods mb-6">
                    <label class="pay-option">
                        <input id="paymentOptionQris" type="radio" name="payment" value="qris" checked>
                        <div class="pay-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" width="22" height="22" fill="currentColor">
                                <rect x="3" y="3" width="6" height="6" rx="1"></rect>
                                <rect x="15" y="3" width="6" height="6" rx="1"></rect>
                                <rect x="3" y="15" width="6" height="6" rx="1"></rect>
                                <path d="M15 15h2v2h-2zM19 15h2v6h-6v-2h4z"></path>
                            </svg>
                        </div>
                        <div>
                            <div class="pay-title">QRIS</div>
                            <div class="pay-sub">Bayar instan dengan e-wallet</div>
                        </div>
                    </label>

                    <label class="pay-option">
                        <input id="paymentOptionCrypto" type="radio" name="payment" value="crypto">
                        <div class="pay-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" width="22" height="22" fill="currentColor">
                                <circle cx="12" cy="12" r="9"></circle>
                                <path d="M9 8h4.5a2.5 2.5 0 0 1 0 5H9V8zm0 5h5.5a2.5 2.5 0 1 1 0 5H9v-5z"
                                    opacity=".25"></path>
                            </svg>
                        </div>
                        <div>
                            <div class="pay-title">Crypto</div>
                            <div class="pay-sub">Bayar dengan aset kripto</div>
                        </div>
                    </label>
                </div>

                <div class="pay-figure mb-6">
                    <div class="pay-row">
                        <span class="pay-label">Total Amount</span>
                        <span class="pay-value">Rp <span id="idrTotalPay">0</span></span>
                    </div>
                </div>

                <div class="payment-actions">
                    <button id="paymentContinueBtn" class="btn btn-primary w-full py-3">Continue to Payment</button>
                </div>
            </div>
        </div>
        </section>

        {{-- ============================
     QRIS SCREEN (NEW)
============================= --}}
        <section id="qrisSection" hidden class="px-6 py-12">
            <div class="max-w-[1060px] mx-auto">
                <button id="qrisBackBtn" class="text-sm text-[#605A57] mb-6 hover:underline">← Back to
                    Payment</button>

                <div class="payment-card text-center">
                    <h2 class="text-3xl font-semibold text-[#37322F] mb-1">Scan QR Code</h2>
                    <p class="text-sm text-[#605A57] mb-6">Gunakan aplikasi e-wallet kamu untuk scan & bayar</p>

                    <div class="qr-box mb-6">
                        <img src="{{ asset('images/qris.png') }}" alt="QRIS Code"
                            class="max-w-full max-h-full rounded-xl object-contain" loading="lazy">
                    </div>

                    <div class="crypto-card mb-6">
                        <div class="text-sm text-[#605A57] mb-1">Amount to Pay</div>
                        <div class="text-3xl font-bold text-[#37322F]">Rp <span id="idrTotalQris">0</span></div>
                    </div>

                    <div class="note note-warn text-left mb-6">
                        <strong class="text-[#37322F]">Penting:</strong> Setelah pembayaran, simpan bukti pembayaran
                        (screenshot) untuk verifikasi.
                    </div>

                    <div id="pickupQris" class="mt-4"></div>

                    <div id="qrisUploadWrap" hidden class="mt-6">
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

                            <div class="payment-actions mt-4">
                                <button id="qrisUploadBtn" class="btn btn-primary py-3.5">Submit Payment
                                    Proof</button>
                            </div>
                        </div>
                    </div>

                    <button id="completePaymentBtn" class="btn btn-primary w-full py-3.5">I have Made the
                        Payment</button>
                </div>
            </div>
        </section>

        {{-- ============================
     CRYPTO SCREEN (NEW) — with Upload Proof
============================= --}}
        <section id="cryptoSection" hidden class="px-6 py-12">
            <div class="max-w-[1060px] mx-auto">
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
                                value="0x742d35Cc6634C0532925a3b844Bc9e7599f0bEbc">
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

                const productsSection = document.getElementById('productsSection');
                const cartSection = document.getElementById('cartSection');
                const cartEmpty = document.getElementById('cartEmpty');
                const cartFilled = document.getElementById('cartFilled');
                const cartItemsEl = document.getElementById('cartItems');

                const subtotalEl = document.getElementById('subtotalAmount');
                const totalEl = document.getElementById('totalAmount');

                const browseBtn = document.getElementById('browseBtn');
                const checkoutBtn = document.getElementById('checkoutBtn');
                const clearBtn = document.getElementById('clearBtn');
                const toastEl = document.getElementById('toast');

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
                    toastEl.textContent = msg;
                    toastEl.hidden = false;
                    setTimeout(() => {
                        toastEl.hidden = true;
                    }, 2000);
                };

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
                    const subtotal = cart.reduce((s, i) => s + (i.price * i.quantity), 0);
                    subtotalEl.textContent = fmt(subtotal);
                    totalEl.textContent = fmt(subtotal); // Total = subtotal (tanpa pajak & shipping)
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
                        row.className = 'cart-row';
                        row.innerHTML = `
        <div class="cart-thumb">
          <img src="${item.image || 'https://placehold.co/96x96/f5f5f5/999999?text=Product'}" alt="${item.name}" style="width:100%;height:100%;object-fit:cover;">
        </div>
        <div style="flex:1;display:flex;flex-direction:column;justify-content:space-between;">
          <div>
            <h4 style="margin:0 0 4px;font:700 18px serif;color:rgba(55,50,47,.90);">${item.name}</h4>
            <p class="text-muted" style="margin:0;font:400 14px system-ui;">Rp ${fmt(item.price)}</p>
          </div>
          <div style="display:flex;justify-content:space-between;align-items:center;margin-top:12px;">
            <div style="display:flex;align-items:center;gap:12px;">
              <button data-role="dec" data-index="${index}" class="btn btn-outline qty-btn">-</button>
              <span style="width:32px;text-align:center;font:600 14px system-ui;color:#37322F;">${item.quantity}</span>
              <button data-role="inc" data-index="${index}" class="btn btn-outline qty-btn">+</button>
            </div>
            <div style="display:flex;align-items:center;gap:12px;">
              <p style="margin:0;font:700 18px serif;color:#37322F;">Rp ${fmt(item.price * item.quantity)}</p>
              <button data-role="remove" data-index="${index}" style="color:#DC2626;">✕</button>
            </div>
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
                }

                // Events
                btnProducts.addEventListener('click', () => switchView('products'));
                btnCart.addEventListener('click', () => switchView('cart'));
                browseBtn?.addEventListener('click', () => switchView('products'));

                document.addEventListener('click', (e) => {
                    const btn = e.target.closest('[data-role="add-to-cart"]');
                    if (!btn) return;
                    const id = parseInt(btn.getAttribute('data-id'), 10);
                    const name = btn.getAttribute('data-name') || 'Product';
                    const price = parseInt(btn.getAttribute('data-price'), 10) || 0;
                    const img = btn.getAttribute('data-img') || '';
                    const existing = cart.find(i => i.id === id);
                    if (existing) existing.quantity += 1;
                    else cart.push({
                        id,
                        name,
                        price,
                        image: img,
                        quantity: 1
                    });
                    save();
                    renderAll();
                    toast(`${name} added to cart!`);
                });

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

                clearBtn.addEventListener('click', () => {
                    if (confirm('Clear your cart?')) {
                        cart = [];
                        save();
                        renderAll();
                        toast('Cart cleared');
                    }
                });
                checkoutBtn.addEventListener('click', () => {
                    if (cart.length === 0) return;
                    toast('Proceeding to checkout...');
                    // TODO: window.location.href = '/checkout';
                });

                // Init
                load();
                renderAll();
                switchView('products');
            })();
        </script>
</x-layout.app>
