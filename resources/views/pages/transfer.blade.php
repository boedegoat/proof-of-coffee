@php
  // Dummy data - nanti bisa diganti dengan data dari database
  $balance = 1500.50;
  $tokenPrice = 0.01;

  $recentRecipients = [
    [
      'address' => '0x742d35Cc6634C0532925a3b844Bc9e7595f0bEb',
      'ens' => 'alice.eth',
      'short_address' => '0x742d...0bEb',
      'last_amount' => 100,
      'last_sent' => '2 days ago'
    ],
    [
      'address' => '0x8ba1f109551bD432803012645Hac136c220C9C28',
      'ens' => null,
      'short_address' => '0x8ba1...C9C28',
      'last_amount' => 50,
      'last_sent' => '5 days ago'
    ]
  ];

  $transferHistory = [
    [
      'id' => 1,
      'type' => 'sent',
      'address' => '0x742d35Cc6634C0532925a3b844Bc9e7595f0bEb',
      'short_address' => '0x742d...0bEb',
      'amount' => 100,
      'status' => 'success',
      'tx_hash' => '0x1234567890abcdef1234567890abcdef1234567890abcdef1234567890abcdef',
      'timestamp' => '2 days ago'
    ],
    [
      'id' => 2,
      'type' => 'sent',
      'address' => '0x8ba1f109551bD432803012645Hac136c220C9C28',
      'short_address' => '0x8ba1...C9C28',
      'amount' => 50,
      'status' => 'success',
      'tx_hash' => '0xabcdef1234567890abcdef1234567890abcdef1234567890abcdef1234567890',
      'timestamp' => '5 days ago'
    ],
    [
      'id' => 3,
      'type' => 'received',
      'address' => '0x1234567890123456789012345678901234567890',
      'short_address' => '0x1234...7890',
      'amount' => 200,
      'status' => 'success',
      'tx_hash' => '0x9876543210fedcba9876543210fedcba9876543210fedcba9876543210fedcba',
      'timestamp' => '10 days ago'
    ]
  ];

  // Helper functions
  function formatBalance($value) {
    return number_format($value, 2, '.', ',');
  }

  function formatCurrency($value) {
    return number_format($value, 2, '.', ',');
  }

  function isValidAddress($address) {
    if (!$address) return false;
    if (strpos($address, '.') !== false) return true; // ENS domain
    return preg_match('/^0x[a-fA-F0-9]{40}$/', $address);
  }

  function getShortAddress($address) {
    if (strlen($address) <= 10) return $address;
    return substr($address, 0, 6) . '...' . substr($address, -4);
  }
@endphp

<!doctype html>
<html lang="{{ str_replace('_','-', app()->getLocale()) }}">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Transfer & Gift — Proof of Coffee</title>
  @vite(['resources/css/app.css','resources/js/app.js'])
  <script src="https://cdn.jsdelivr.net/npm/qrcode@1.5.3/build/qrcode.min.js"></script>
</head>
<body>
  <x-layout.navbar />
<main
  class="min-h-screen"
  style="
    --coffee:#6B4F3A;
    min-height:calc(100vh - 64px);
    display:grid;
    place-items:center;
    background-image:linear-gradient(to bottom right, var(--coffee), #ffffff);
    padding-top:2rem;
    padding-bottom:2rem;
  "
>
  <section
    class="w-[92%] max-w-4xl rounded-2xl bg-white shadow-xl border border-black/5 p-6 sm:p-7"
    style="
      width:min(92%,64rem);
      max-width:64rem;
      background:#fff;
      border-radius:16px;
      box-shadow:0 10px 15px rgba(0,0,0,.05);
      border:1px solid rgba(0,0,0,.05);
      padding:24px;
    "
  >
    <header class="mb-6" style="display:flex;align-items:center;gap:.75rem;">
      <img src="{{ asset('images/poc-logo.png') }}" alt="Proof of Coffee" class="h-10 w-10 rounded-md" style="height:40px;width:40px;border-radius:8px;">
      <div style="min-width:0;">
        <h1 class="text-lg font-semibold leading-6 text-neutral-900" style="margin:0;font-size:1.125rem;font-weight:600;line-height:1.5;color:#111827;">Transfer & Gift Points</h1>
        <p class="text-sm text-neutral-500" style="margin:0;font-size:.875rem;color:#6b7280;">Send PoC Tokens to any EVM address. Standard ERC-20 transfer.</p>
      </div>
    </header>

    @if(session('status'))
      <div class="mb-4 p-3 bg-green-100 border border-green-400 text-green-700 rounded-lg" style="padding:12px;background:#D1FAE5;border:1px solid #A7F3D0;color:#065F46;border-radius:8px;">
        {{ session('status') }}
      </div>
    @endif

    @if($errors->any())
      <div class="mb-4 p-3 bg-red-100 border border-red-400 text-red-700 rounded-lg" style="padding:12px;background:#FEE2E2;border:1px solid #FCA5A5;color:#991B1B;border-radius:8px;">
        <ul style="margin:0;padding-left:20px;">
          @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
          @endforeach
        </ul>
      </div>
    @endif

    {{-- Balance Display --}}
    <div class="mb-6 rounded-xl border border-neutral-200 p-4" style="border-radius:12px;border:1px solid #e5e7eb;padding:16px;background:#f9fafb;">
      <div style="display:flex;align-items:center;justify-content:space-between;">
        <div style="display:flex;flex-direction:column;gap:4px;">
          <p class="text-sm text-neutral-500" style="margin:0;font-size:.875rem;color:#6b7280;font-weight:500;">Available Balance</p>
          <p class="text-2xl font-semibold text-neutral-900" style="margin:0;font-size:1.5rem;font-weight:600;color:#111827;">
            {{ formatBalance($balance) }} <span style="font-size:1rem;">PoC</span>
          </p>
        </div>
        <div style="display:flex;align-items:center;gap:8px;">
          <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M12 2L2 7L12 12L22 7L12 2Z" stroke="#37322F" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            <path d="M2 17L12 22L22 17" stroke="#37322F" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            <path d="M2 12L12 17L22 12" stroke="#37322F" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
          </svg>
        </div>
      </div>
    </div>

    {{-- Transfer Form --}}
    <div class="mb-6">
      <h2 class="text-base font-semibold text-neutral-900 mb-4" style="margin:0 0 16px 0;font-size:1rem;font-weight:600;color:#111827;">Send Points</h2>
      
      <form method="POST" action="{{ route('transfer.submit') }}" class="space-y-4" style="display:flex;flex-direction:column;gap:16px;">
        @csrf
        {{-- Recipient Address/ENS Input --}}
        <div style="display:flex;flex-direction:column;gap:8px;">
          <label for="recipient" class="text-sm font-medium text-neutral-700" style="font-size:.875rem;font-weight:500;color:#374151;">Recipient Address or ENS</label>
          <input 
            type="text" 
            id="recipient" 
            name="recipient"
            value="{{ old('recipient') }}"
            placeholder="0x... or name.eth"
            class="w-full px-4 py-3 border border-neutral-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-neutral-900 focus:border-transparent"
            style="width:100%;padding:12px 16px;border:1px solid #e5e7eb;border-radius:8px;font-size:.875rem;color:#111827;"
            required
          />
          @if(old('recipient') && isValidAddress(old('recipient')))
            <div class="flex items-center gap-2 text-xs text-green-600" style="display:flex;align-items:center;gap:8px;font-size:.75rem;color:#059669;">
              <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M13.3333 4L6 11.3333L2.66667 8" stroke="#10B981" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
              </svg>
              <span>Valid address format</span>
            </div>
          @endif
        </div>

        {{-- QR Code Section --}}
        <div class="p-4 bg-neutral-50 rounded-lg border border-neutral-200" style="padding:16px;background:#f9fafb;border-radius:8px;border:1px solid #e5e7eb;">
          <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:12px;">
            <p class="text-sm font-medium text-neutral-700" style="margin:0;font-size:.875rem;font-weight:500;color:#374151;">Scan QR Code (Mobile)</p>
            <button 
              type="button"
              onclick="toggleQR()"
              class="text-sm font-medium text-neutral-700 hover:underline"
              style="font-size:.875rem;font-weight:500;color:#374151;background:none;border:none;cursor:pointer;"
            >
              <span id="qrToggle">Show</span>
            </button>
          </div>
          <div id="qrContainer" style="display:none;justify-content:center;padding:16px;background:white;border-radius:8px;">
            <div id="qrCode" style="padding:8px;background:white;"></div>
          </div>
        </div>

        {{-- Amount Input --}}
        <div style="display:flex;flex-direction:column;gap:8px;">
          <label for="amount" class="text-sm font-medium text-neutral-700" style="font-size:.875rem;font-weight:500;color:#374151;">Amount (PoC Tokens)</label>
          <div style="position:relative;">
            <input 
              type="number" 
              id="amount" 
              name="amount"
              value="{{ old('amount') }}"
              step="0.01"
              min="0"
              max="{{ $balance }}"
              placeholder="0.00"
              class="w-full px-4 py-3 border border-neutral-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-neutral-900 focus:border-transparent"
              style="width:100%;padding:12px 16px;border:1px solid #e5e7eb;border-radius:8px;font-size:.875rem;color:#111827;padding-right:60px;"
              required
            />
            <button 
              type="button"
              onclick="setMaxAmount()"
              class="absolute right-2 top-1/2 -translate-y-1/2 px-3 py-1 text-xs font-medium text-neutral-700 hover:bg-neutral-100 rounded-md"
              style="position:absolute;right:8px;top:50%;transform:translateY(-50%);padding:4px 12px;font-size:.75rem;font-weight:500;color:#374151;background:none;border:none;cursor:pointer;border-radius:6px;"
            >
              Max
            </button>
          </div>
          <div style="display:flex;align-items:center;justify-content:space-between;font-size:.75rem;color:#6b7280;">
            <span>Maximum: {{ formatBalance($balance) }} PoC</span>
            <span id="amountValue" style="display:none;">≈ $<span id="currencyValue">0.00</span></span>
          </div>
        </div>

        {{-- Submit Button --}}
        <button 
          type="submit"
          class="w-full px-6 py-3 bg-neutral-900 text-white rounded-lg font-medium hover:bg-neutral-800 transition-colors"
          style="width:100%;padding:12px 24px;background:#111;color:#fff;border-radius:8px;font-size:.875rem;font-weight:500;border:none;cursor:pointer;"
        >
          Transfer Points
        </button>
      </form>
    </div>

    {{-- Recent Recipients --}}
    @if(count($recentRecipients) > 0)
      <div class="mb-6">
        <h2 class="text-base font-semibold text-neutral-900 mb-4" style="margin:0 0 16px 0;font-size:1rem;font-weight:600;color:#111827;">Recent Recipients</h2>
        <div class="space-y-3" style="display:flex;flex-direction:column;gap:12px;">
          @foreach($recentRecipients as $recipient)
            <button 
              type="button"
              onclick="selectRecipient('{{ $recipient['address'] }}')"
              class="w-full flex items-center justify-between p-4 border border-neutral-200 rounded-lg hover:bg-neutral-50 transition-colors text-left"
              style="width:100%;display:flex;align-items:center;justify-content:space-between;padding:16px;border:1px solid #e5e7eb;border-radius:8px;background:white;cursor:pointer;text-align:left;"
            >
              <div style="display:flex;flex-direction:column;gap:4px;">
                <p class="text-sm font-medium text-neutral-900" style="margin:0;font-size:.875rem;font-weight:500;color:#111827;">
                  {{ $recipient['ens'] ?? $recipient['short_address'] }}
                </p>
                <p class="text-xs font-mono text-neutral-500" style="margin:0;font-size:.75rem;font-family:monospace;color:#6b7280;">
                  {{ $recipient['address'] }}
                </p>
              </div>
              <div style="display:flex;flex-direction:column;align-items:flex-end;gap:4px;">
                <p class="text-sm font-medium text-neutral-900" style="margin:0;font-size:.875rem;font-weight:500;color:#111827;">
                  {{ formatBalance($recipient['last_amount']) }} PoC
                </p>
                <p class="text-xs text-neutral-500" style="margin:0;font-size:.75rem;color:#6b7280;">
                  {{ $recipient['last_sent'] }}
                </p>
              </div>
            </button>
          @endforeach
        </div>
      </div>
    @endif

    {{-- Transfer History --}}
    <div>
      <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:16px;">
        <h2 class="text-base font-semibold text-neutral-900" style="margin:0;font-size:1rem;font-weight:600;color:#111827;">Transfer History</h2>
        <a 
          href="{{ route('transfer') }}"
          class="px-3 py-1.5 text-sm font-medium text-neutral-700 hover:bg-neutral-100 rounded-md"
          style="padding:6px 12px;font-size:.875rem;font-weight:500;color:#374151;background:none;border:none;cursor:pointer;border-radius:6px;text-decoration:none;"
        >
          Refresh
        </a>
      </div>
      
      @if(count($transferHistory) > 0)
        <div class="space-y-3" style="display:flex;flex-direction:column;gap:12px;">
          @foreach($transferHistory as $transfer)
            <div class="flex items-center justify-between p-4 border border-neutral-200 rounded-lg" style="display:flex;align-items:center;justify-content:space-between;padding:16px;border:1px solid #e5e7eb;border-radius:8px;background:white;">
              <div style="display:flex;flex-direction:column;gap:4px;flex:1;min-width:0;">
                <div style="display:flex;align-items:center;gap:8px;">
                  <div 
                    class="w-2 h-2 rounded-full"
                    style="width:8px;height:8px;border-radius:9999px;background:{{ $transfer['status'] === 'success' ? '#10B981' : ($transfer['status'] === 'pending' ? '#F59E0B' : '#EF4444') }};"
                  ></div>
                  <p class="text-sm font-medium text-neutral-900" style="margin:0;font-size:.875rem;font-weight:500;color:#111827;">
                    {{ $transfer['type'] === 'sent' ? 'Sent to' : 'Received from' }}
                    <span class="font-mono text-xs" style="font-family:monospace;font-size:.75rem;">{{ $transfer['short_address'] }}</span>
                  </p>
                </div>
                <p class="text-xs text-neutral-500" style="margin:0;font-size:.75rem;color:#6b7280;">{{ $transfer['timestamp'] }}</p>
                @if($transfer['tx_hash'])
                  <a 
                    href="https://etherscan.io/tx/{{ $transfer['tx_hash'] }}" 
                    target="_blank"
                    class="text-xs text-neutral-700 hover:underline font-mono"
                    style="font-size:.75rem;color:#374151;text-decoration:none;font-family:monospace;"
                  >
                    View on Etherscan
                  </a>
                @endif
              </div>
              <div style="display:flex;flex-direction:column;align-items:flex-end;gap:4px;">
                <p 
                  class="text-sm font-medium"
                  style="margin:0;font-size:.875rem;font-weight:500;color:{{ $transfer['type'] === 'sent' ? '#DC2626' : '#059669' }};"
                >
                  {{ $transfer['type'] === 'sent' ? '-' : '+' }}{{ formatBalance($transfer['amount']) }} PoC
                </p>
                <span 
                  class="px-2 py-0.5 rounded-full text-xs font-medium"
                  style="padding:2px 8px;border-radius:9999px;font-size:.75rem;font-weight:500;background:{{ $transfer['status'] === 'success' ? '#D1FAE5' : ($transfer['status'] === 'pending' ? '#FEF3C7' : '#FEE2E2') }};color:{{ $transfer['status'] === 'success' ? '#065F46' : ($transfer['status'] === 'pending' ? '#92400E' : '#991B1B') }};"
                >
                  {{ ucfirst($transfer['status']) }}
                </span>
              </div>
            </div>
          @endforeach
        </div>
      @else
        <div class="text-center py-8" style="text-align:center;padding:32px 0;">
          <p class="text-sm text-neutral-500" style="margin:0;font-size:.875rem;color:#6b7280;">No transfer history yet</p>
        </div>
      @endif
    </div>
  </section>
</main>

<script>
  let qrVisible = false;
  
  function toggleQR() {
    qrVisible = !qrVisible;
    const container = document.getElementById('qrContainer');
    const toggle = document.getElementById('qrToggle');
    
    if (qrVisible) {
      container.style.display = 'flex';
      toggle.textContent = 'Hide';
      generateQR();
    } else {
      container.style.display = 'none';
      toggle.textContent = 'Show';
    }
  }
  
  function generateQR() {
    const recipient = document.getElementById('recipient').value;
    if (!recipient || !window.QRCode) return;
    
    const qrContainer = document.getElementById('qrCode');
    qrContainer.innerHTML = '';
    QRCode.toCanvas(qrContainer, recipient, {
      width: 200,
      margin: 2,
      color: {
        dark: '#37322F',
        light: '#FFFFFF'
      }
    }, function (error) {
      if (error) console.error('QR code generation error:', error);
    });
  }
  
  function selectRecipient(address) {
    document.getElementById('recipient').value = address;
    if (qrVisible) {
      generateQR();
    }
  }
  
  function setMaxAmount() {
    document.getElementById('amount').value = {{ $balance }};
    updateCurrency();
  }
  
  function updateCurrency() {
    const amount = parseFloat(document.getElementById('amount').value) || 0;
    const price = {{ $tokenPrice }};
    const currencyValue = amount * price;
    
    const amountValueEl = document.getElementById('amountValue');
    const currencyValueEl = document.getElementById('currencyValue');
    
    if (amount > 0) {
      amountValueEl.style.display = 'inline';
      currencyValueEl.textContent = currencyValue.toFixed(2);
    } else {
      amountValueEl.style.display = 'none';
    }
  }
  
  document.getElementById('amount').addEventListener('input', updateCurrency);
  
  // Generate QR when recipient changes
  document.getElementById('recipient').addEventListener('input', function() {
    if (qrVisible) {
      generateQR();
    }
  });
</script>
</body>
</html>
