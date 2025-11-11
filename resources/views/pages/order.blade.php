{{-- resources/views/pages/order.blade.php --}}
<!doctype html>
<html lang="{{ str_replace('_','-', app()->getLocale()) }}">
<head>
  <meta charset="utf-8">
  <meta name="csrf-token" content="{{ csrf_token() }}">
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

  {{-- SUCCESS BANNER (shown after successful payment) --}}
  <section id="orderSuccessSection" hidden class="px-6 pt-4">
    <div class="container">
      <div class="banner banner-success">
        <span id="orderSuccessText">Pembayaran berhasil — pesanan sedang diproses.</span>
      </div>
    </div>
  </section>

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

  {{-- ============================
     PAYMENT SELECTOR (NEW)
============================= --}}
<section id="paymentSection" hidden class="px-6 py-12 border-t border-[rgba(55,50,47,0.12)]">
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
              <path d="M9 8h4.5a2.5 2.5 0 0 1 0 5H9V8zm0 5h5.5a2.5 2.5 0 1 1 0 5H9v-5z" opacity=".25"></path>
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
    <button id="qrisBackBtn" class="text-sm text-[#605A57] mb-6 hover:underline">← Back to Payment</button>

    <div class="payment-card text-center">
      <h2 class="text-3xl font-semibold text-[#37322F] mb-1">Scan QR Code</h2>
      <p class="text-sm text-[#605A57] mb-6">Gunakan aplikasi e-wallet kamu untuk scan & bayar</p>

      <div class="qr-box mb-6">
        <img
          src="{{ asset('images/qris.png') }}"
          alt="QRIS Code"
          class="max-w-full max-h-full rounded-xl object-contain"
          loading="lazy"
        >
      </div>

      <div class="crypto-card mb-6">
        <div class="text-sm text-[#605A57] mb-1">Amount to Pay</div>
        <div class="text-3xl font-bold text-[#37322F]">Rp <span id="idrTotalQris">0</span></div>
      </div>

      <div class="note note-warn text-left mb-6">
        <strong class="text-[#37322F]">Penting:</strong> Setelah pembayaran, simpan bukti pembayaran (screenshot) untuk verifikasi.
      </div>

      <div id="pickupQris" class="mt-4"></div>

      <div id="qrisUploadWrap" hidden class="mt-6">
        <div class="payment-card">
          <h3 class="text-xl font-semibold text-[#37322F] mb-3">Upload Bukti Pembayaran (QRIS)</h3>

          <label class="block border-2 border-dashed border-[#E0DEDB] rounded-xl p-10 text-center cursor-pointer bg-[rgba(55,50,47,0.02)]">
            <input id="qrisProofInput" type="file" accept="image/*" class="hidden">
            <div id="qrisProofEmpty" class="text-sm text-[#605A57]">Klik untuk pilih gambar (JPG/PNG/WebP, maks 5MB)</div>
            <img id="qrisProofPreview" src="" alt="Payment proof" class="mx-auto max-h-[360px] rounded-lg hidden">
          </label>

          <div class="payment-actions mt-4">
            <button id="qrisUploadBtn" class="btn btn-primary py-3.5">Submit Payment Proof</button>
          </div>
        </div>
      </div>

      <button id="completePaymentBtn" class="btn btn-primary w-full py-3.5">I have Made the Payment</button>
    </div>
  </div>
</section>

{{-- ============================
     CRYPTO SCREEN (NEW) — with Upload Proof
============================= --}}
<section id="cryptoSection" hidden class="px-6 py-12">
  <div class="max-w-[1060px] mx-auto">
    <button id="cryptoBackBtn" class="text-sm text-[#605A57] mb-6 hover:underline">← Back to Payment</button>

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
        <button id="rateRefreshBtn" type="button" class="btn btn-outline btn-sm rate-refresh">Refresh</button>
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
        <label for="cryptoAddressInput" class="block text-sm text-[#37322F] font-medium mb-2">Send Payment To:</label>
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

          <label class="block border-2 border-dashed border-[#E0DEDB] rounded-xl p-10 text-center cursor-pointer bg-[rgba(55,50,47,0.02)]">
            <input id="cryptoProofInput" type="file" accept="image/*" class="hidden">
            <div id="cryptoProofEmpty" class="text-sm text-[#605A57]">Klik untuk pilih gambar (JPG/PNG/WebP, maks 5MB)</div>
            <img id="cryptoProofPreview" src="" alt="Crypto payment proof" class="mx-auto max-h-[360px] rounded-lg hidden">
          </label>

          <div class="payment-actions mt-4">
            <button id="cryptoUploadBtn" class="btn btn-primary py-3.5">Submit Payment Proof</button>
          </div>
        </div>
      </div>

      <div class="payment-actions mt-4">
        <button id="cryptoConfirmBtn" class="btn btn-primary w-full py-3.5">I have Sent the Crypto</button>
        <button id="completePaymentBtn" class="btn btn-outline w-full py-3.5">Complete Payment (On-chain)</button>
      </div>
    </div>
  </div>
</section>

  {{-- Toast --}}
  <div id="toast" hidden class="toast"></div>
</body>
</html>
