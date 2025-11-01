{{-- resources/views/pages/order.blade.php --}}
<!doctype html>
<html lang="{{ str_replace('_','-', app()->getLocale()) }}">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Products & Cart — Proof of Coffee</title>
  <meta name="description" content="Discover premium products and manage your cart in real-time.">

  {{-- Fonts --}}
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Instrument+Serif:ital,wght@0,400;1,400&display=swap" rel="stylesheet">

  @vite(['resources/css/app.css','resources/css/orderCart.css','resources/js/order.js'])
</head>
<body class="min-h-screen">

  {{-- HEADER (gradient + nav) --}}
  <header class="order-hero page-gradient">
    <nav class="order-nav w-full border-b bg-transparent backdrop-blur">
      <div class="max-w-7xl mx-auto px-4">
        <div class="h-16 flex items-center justify-between">
          <div class="flex items-center gap-4 flex-nowrap">
            <a href="/" class="flex items-center">
              <img src="{{ asset('images/poc-logo.png') }}" alt="poc token" width="45" height="45" />
              <span class="pl-1 font-serif font-semibold">Proof of Coffee</span>
            </a>

            <a href="{{ url('/order') }}" class="text-sm font-medium text-neutral-700 hover:text-neutral-900 hover:underline">
              Order
            </a>
            <a href="{{ url('/#') }}" class="text-sm font-medium text-neutral-700 hover:text-neutral-900 hover:underline">
              Rewards
            </a>
            <a href="{{ url('/#') }}" class="text-sm font-medium text-neutral-700 hover:text-neutral-900 hover:underline">
              Vouchers
            </a>
          </div>

          <a href="{{ url('/login') }}" id="auth-cta" class="h-6 sm:h-7 md:h-8 flex items-center" aria-label="Login">
            <div class="px-3 md:px-[14px] py-1 sm:py-[6px] bg-white shadow-[0px_1px_2px_rgba(55,50,47,0.12)] rounded-full">
              <span id="auth-cta-label" class="text-[#37322F] text-xs md:text-[13px] font-medium leading-5">
                Join Rewards
              </span>
            </div>
          </a>
        </div>
      </div>
    </nav>

    {{-- Hero --}}
    <section class="border-b border-[rgba(55,50,47,0.12)]">
      <div class="container pad-hero">
        <div class="card hero-card">
          <div class="chip">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none">
              <path d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"
                    stroke="#37322F" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
            <span class="font-medium text-[12px] leading-3">Our Store</span>
          </div>
          <h3 class="title">Premium Products Collection</h3>
          <p class="text-muted center">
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
  <section id="productsSection" class="section-ruled">
    <div class="container">
      <div class="products-grid">
        @foreach($products as $product)
          @php
          $raw = (string) ($product->image ?? '');
          $img = null;
          if ($raw !== '') {
            if (filter_var($raw, FILTER_VALIDATE_URL)) {
              $img = $raw;
            } elseif (str_starts_with($raw, 'images/') || str_starts_with($raw, '/images/')) {
              $img = asset(ltrim($raw, '/'));
            } else {
              $img = asset('images/'.ltrim($raw, '/'));
            }
          }
          $priceInt = (int) ($product->price ?? 0);
        @endphp
          <div class="card border border-[#E0DEDB] product-card">
            <div class="aspect-square">
              <img
                src="{{ $img ?: 'https://placehold.co/400x400/f5f5f5/999999?text=Product' }}"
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

            <button
              class="btn btn-primary w-full py-[10px] relative"
              data-role="add-to-cart"
              data-id="{{ (int)$product->id }}"
              data-name="{{ e($product->name) }}"
              data-price="{{ $priceInt }}"
              data-img="{{ $img ?: '' }}"
            >
              <span>Add to Cart</span>
            </button>
          </div>
        @endforeach
      </div>
    </div>
  </section>

  {{-- Cart --}}
  <section id="cartSection" hidden class="section-ruled py-12">
    <div class="container">
      <div id="cartEmpty" class="text-center py-16">
        <svg width="96" height="96" viewBox="0 0 24 24" fill="none" class="mx-auto mb-4" style="color:rgba(55,50,47,.30)">
          <path stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"
                d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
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
            <span class="font-serif font-bold text-2xl text-[#37322F]">Rp <span id="totalAmount">0</span></span>
          </div>

          <button id="checkoutBtn" class="btn btn-primary w-full py-3 mb-2">Proceed to Checkout</button>
          <button id="clearBtn" class="btn btn-outline w-full py-3">Clear Cart</button>
        </div>

      </div>
    </div>
  </section>

  {{-- Toast --}}
  <div id="toast" hidden class="toast"></div>
</body>
</html>
