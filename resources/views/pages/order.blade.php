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

                    {{-- <div class="card border border-[#E0DEDB] product-card">
                        <div class="aspect-square">
                            <img src="{{ $img ?: 'https://placehold.co/400x400/f5f5f5/999999?text=Product' }}"
                                alt="{{ $product->name }}">
                        </div>

                        <div class="flex flex-col gap-3 flex-1">
                            <div>
                                <h4 class="text-[rgba(55,50,47,.90)] font-serif font-bold text-xl leading-7 mb-1">
                                    {{ $product->name }}
                                </h4>
                                <p class="text-muted text-sm">{{ $product->description }}</p>
                            </div>

                            <div class="mt-auto">
                                <p class="price">Rp {{ number_format($priceInt, 0, ',', '.') }}</p>
                            </div>
                        </div>

                        <button class="btn btn-primary w-full py-[10px] relative" data-role="add-to-cart"
                            data-id="{{ (int) $product->id }}" data-name="{{ e($product->name) }}"
                            data-price="{{ $priceInt }}" data-img="{{ $img ?: '' }}">
                            <span>Add to Cart</span>
                        </button>
                    </div> --}}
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
