import './bootstrap';

(function () {
  'use strict';

  const LS_KEY = 'cart';
  let cart = [];

  // EL
  const toggleWrap   = document.getElementById('toggleWrap');
  const btnProducts  = document.getElementById('btnProducts');
  const btnCart      = document.getElementById('btnCart');
  const cartBadge    = document.getElementById('cartBadge');

  const productsSection = document.getElementById('productsSection');
  const cartSection     = document.getElementById('cartSection');
  const cartEmpty       = document.getElementById('cartEmpty');
  const cartFilled      = document.getElementById('cartFilled');
  const cartItemsEl     = document.getElementById('cartItems');

  const subtotalEl  = document.getElementById('subtotalAmount');
  const totalEl     = document.getElementById('totalAmount');

  const browseBtn   = document.getElementById('browseBtn');
  const checkoutBtn = document.getElementById('checkoutBtn');
  const clearBtn    = document.getElementById('clearBtn');
  const toastEl     = document.getElementById('toast');

  // Utils
  const fmt  = (v) => new Intl.NumberFormat('id-ID').format(Math.round(v || 0));
  const save = ()   => localStorage.setItem(LS_KEY, JSON.stringify(cart));
  const load = ()   => { try { cart = JSON.parse(localStorage.getItem(LS_KEY) || '[]') || []; } catch { cart = []; } };
  const toast = (msg) => { toastEl.textContent = msg; toastEl.hidden = false; setTimeout(() => { toastEl.hidden = true; }, 2000); };

  // Render
  function renderBadge(){
    const count = cart.reduce((s,i)=>s+i.quantity,0);
    if(count>0){ cartBadge.style.display='inline-block'; cartBadge.textContent = String(count); }
    else { cartBadge.style.display='none'; cartBadge.textContent = '0'; }
  }

  function renderSummary(){
    const subtotal = cart.reduce((s,i)=> s + (i.price * i.quantity), 0);
    subtotalEl.textContent = fmt(subtotal);
    totalEl.textContent    = fmt(subtotal); // Total = subtotal (tanpa pajak & shipping)
  }

  function renderCartList(){
    if(cart.length === 0){ cartEmpty.hidden=false; cartFilled.hidden=true; return; }
    cartEmpty.hidden=true; cartFilled.hidden=false;
    cartItemsEl.innerHTML = '';
    cart.forEach((item, index)=>{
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

  function renderAll(){ renderBadge(); renderSummary(); renderCartList(); }

  // View switch
  function switchView(mode){
    const isProducts = mode === 'products';
    productsSection.hidden = !isProducts;
    cartSection.hidden     =  isProducts;
    toggleWrap.classList.toggle('mode-products', isProducts);
    toggleWrap.classList.toggle('mode-cart', !isProducts);
    btnProducts.classList.toggle('is-active', isProducts);
    btnCart.classList.toggle('is-active', !isProducts);
  }

  // Events
  btnProducts.addEventListener('click', () => switchView('products'));
  btnCart.addEventListener('click',     () => switchView('cart'));
  browseBtn?.addEventListener('click',  () => switchView('products'));

  document.addEventListener('click', (e)=>{
    const btn = e.target.closest('[data-role="add-to-cart"]');
    if(!btn) return;
    const id    = parseInt(btn.getAttribute('data-id'),10);
    const name  = btn.getAttribute('data-name') || 'Product';
    const price = parseInt(btn.getAttribute('data-price'),10) || 0;
    const img   = btn.getAttribute('data-img') || '';
    const existing = cart.find(i=> i.id === id);
    if(existing) existing.quantity += 1;
    else cart.push({id,name,price,image:img,quantity:1});
    save(); renderAll(); toast(`${name} added to cart!`);
  });

  cartItemsEl.addEventListener('click', (e)=>{
    const decBtn = e.target.closest('[data-role="dec"]');
    const incBtn = e.target.closest('[data-role="inc"]');
    const rmBtn  = e.target.closest('[data-role="remove"]');
    if(decBtn){
      const idx = parseInt(decBtn.getAttribute('data-index'),10);
      cart[idx].quantity -= 1;
      if(cart[idx].quantity <= 0) cart.splice(idx,1);
      save(); renderAll();
    }else if(incBtn){
      const idx = parseInt(incBtn.getAttribute('data-index'),10);
      cart[idx].quantity += 1;
      save(); renderAll();
    }else if(rmBtn){
      const idx = parseInt(rmBtn.getAttribute('data-index'),10);
      const name = cart[idx]?.name || 'Item';
      cart.splice(idx,1);
      save(); renderAll(); toast(`${name} removed from cart`);
    }
  });

  clearBtn.addEventListener('click', ()=>{
    if(confirm('Clear your cart?')){ cart = []; save(); renderAll(); toast('Cart cleared'); }
  });
  checkoutBtn.addEventListener('click', ()=>{
    if(cart.length === 0) return;
    toast('Proceeding to checkout...');
    // TODO: window.location.href = '/checkout';
  });

  const paymentSection  = document.getElementById('paymentSection');
  const qrisSection     = document.getElementById('qrisSection');
  const cryptoSection   = document.getElementById('cryptoSection');

  // Nav/controls
  const paymentBackBtn   = document.getElementById('paymentBackBtn');
  const qrisBackBtn      = document.getElementById('qrisBackBtn');
  const cryptoBackBtn    = document.getElementById('cryptoBackBtn');

  const paymentOptionQris   = document.getElementById('paymentOptionQris');   // <input type="radio" value="qris">
  const paymentOptionCrypto = document.getElementById('paymentOptionCrypto'); // <input type="radio" value="crypto">
  const paymentContinueBtn  = document.getElementById('paymentContinueBtn');  // "Continue to Payment"

  // Figures (IDR total & crypto estimate)
  const idrTotalPayEl     = document.getElementById('idrTotalPay');     // total di layar selector
  const idrTotalQrisEl    = document.getElementById('idrTotalQris');    // total di layar QRIS
  const idrTotalCryptoEl  = document.getElementById('idrTotalCrypto');  // total di layar Crypto

  // Crypto details (read-only address, network, estimasi amount)
  const cryptoAddressInput = document.getElementById('cryptoAddressInput'); // read-only
  const copyAddressBtn     = document.getElementById('copyAddressBtn');     // copy to clipboard
  const cryptoNetworkEl    = document.getElementById('cryptoNetwork');      // e.g. "Ethereum (ERC-20)"
  const cryptoAmountEl     = document.getElementById('cryptoAmount');       // e.g. "0.001980 ETH"
  const cryptoUsdEl        = document.getElementById('cryptoUsd');          // e.g. "$4.95"

  // State
  let selectedPayment = 'qris';

  // Estimator (placeholder, bisa diganti nantinya)
  const USD_PER_IDR = 1 / 16000;     // asumsi 1 USD ≈ Rp 16.000
  const ETH_PER_IDR = 1 / 75000000;  // asumsi 1 ETH ≈ Rp 75.000.000

  // Helpers
  function subTotal() {
    return cart.reduce((s, i) => s + (i.price * i.quantity), 0);
  }
  function show(el){ if(el){ el.hidden = false; el.style.display = ''; } }
  function hide(el){ if(el){ el.hidden = true; el.style.display = 'none'; } }

  function switchPanel(panel){
    [productsSection, cartSection, paymentSection, qrisSection, cryptoSection].forEach(hide);
    if(panel === 'products') show(productsSection);
    if(panel === 'cart')     show(cartSection);
    if(panel === 'payment')  show(paymentSection);
    if(panel === 'qris')     show(qrisSection);
    if(panel === 'crypto')   show(cryptoSection);
  }

  function refreshPaymentFigures(){
    const sub = subTotal();

    if (idrTotalPayEl)     idrTotalPayEl.textContent     = fmt(sub);
    if (idrTotalQrisEl)    idrTotalQrisEl.textContent    = fmt(sub);
    if (idrTotalCryptoEl)  idrTotalCryptoEl.textContent  = fmt(sub);

    // Estimasi crypto (opsional; placeholder)
    const estEth = +(sub * ETH_PER_IDR).toFixed(6);
    const estUsd = Math.round(sub * USD_PER_IDR);

    if (cryptoAmountEl) cryptoAmountEl.textContent = isFinite(estEth) ? `${estEth} ETH` : '—';
    if (cryptoUsdEl)    cryptoUsdEl.textContent    = isFinite(estUsd) ? `~$${new Intl.NumberFormat('en-US').format(estUsd)}` : '—';
  }

  function openPayment(){
    refreshPaymentFigures();
    // default ke 'qris' bila radio belum ada/unchecked
    selectedPayment = (paymentOptionQris && paymentOptionQris.checked) ? 'qris' : 'crypto';
    switchPanel('payment');
  }

  // Integrasi ke tombol checkout lama (tanpa menghapus listener lama)
  if (checkoutBtn){
    checkoutBtn.addEventListener('click', () => {
      if (cart.length === 0) return;
      openPayment();
    });
  }

  // Radio selector
  [paymentOptionQris, paymentOptionCrypto].forEach((el) => {
    if (!el) return;
    el.addEventListener('change', () => {
      selectedPayment = (paymentOptionQris && paymentOptionQris.checked) ? 'qris' : 'crypto';
    });
  });

  // Lanjut dari selector → QRIS/Crypto
  if (paymentContinueBtn){
    paymentContinueBtn.addEventListener('click', () => {
      refreshPaymentFigures();
      if (selectedPayment === 'qris') switchPanel('qris');
      else                            switchPanel('crypto');
    });
  }

  // Back buttons
  if (paymentBackBtn) paymentBackBtn.addEventListener('click', () => switchPanel('cart'));
  if (qrisBackBtn)    qrisBackBtn.addEventListener('click',   () => switchPanel('payment'));
  if (cryptoBackBtn)  cryptoBackBtn.addEventListener('click', () => switchPanel('payment'));

  // Crypto address: paksa read-only + tombol copy
  if (cryptoAddressInput){
    cryptoAddressInput.readOnly = true;
    cryptoAddressInput.addEventListener('keydown', (e) => e.preventDefault());
    cryptoAddressInput.addEventListener('paste',   (e) => e.preventDefault());
  }
  if (copyAddressBtn && cryptoAddressInput){
    copyAddressBtn.addEventListener('click', async () => {
      try {
        await navigator.clipboard.writeText(cryptoAddressInput.value);
        toast('Wallet address copied');
      } catch {
        cryptoAddressInput.select();
        document.execCommand('copy');
        toast('Wallet address copied');
      }
    });
  }

  // Complete payment (placeholder; nanti bisa diarahkan ke verifikasi/submit)
  const completePaymentBtn = document.getElementById('completePaymentBtn');
  if (completePaymentBtn){
    completePaymentBtn.addEventListener('click', () => {
      toast('Payment submitted');
      // TODO: trigger verifikasi / redirect
    });
  }

  function getCsrf() {
    const t = document.querySelector('meta[name="csrf-token"]');
    return t ? t.getAttribute('content') : '';
  }
  async function uploadProof(method, file, extra = {}) {
    const fd = new FormData();
    fd.append('method', method);
    fd.append('amount_idr', String(subTotal()));
    fd.append('proof', file);
    if (extra.address)       fd.append('address', extra.address);
    if (extra.network)       fd.append('network', extra.network);
    if (extra.amount_crypto) fd.append('amount_crypto', extra.amount_crypto);

    const res  = await fetch('/payment-proof', {
      method: 'POST',
      headers: { 'X-CSRF-TOKEN': getCsrf() },
      body: fd
    });
    const json = await res.json().catch(() => ({}));
    if (!res.ok || !json || !json.ok) {
      throw new Error(json?.message || 'Upload failed');
    }
    return json;
  }
  function previewSelected(inputEl, imgEl, emptyEl){
    const f = inputEl?.files?.[0];
    if (!f) { if(imgEl) imgEl.classList.add('hidden'); if(emptyEl) emptyEl.style.display=''; return; }
    const reader = new FileReader();
    reader.onload = () => { if(imgEl){ imgEl.src = reader.result; imgEl.classList.remove('hidden'); } if(emptyEl) emptyEl.style.display='none'; };
    reader.readAsDataURL(f);
  }

  // Elements – QRIS
  const qrisUploadWrap    = document.getElementById('qrisUploadWrap');
  const qrisProofInput    = document.getElementById('qrisProofInput');
  const qrisProofPreview  = document.getElementById('qrisProofPreview');
  const qrisProofEmpty    = document.getElementById('qrisProofEmpty');
  const qrisUploadBtn     = document.getElementById('qrisUploadBtn');

  // Confirm buttons (support id lama atau baru)
  var qrisConfirmBtn   = document.getElementById('qrisConfirmBtn')   || document.querySelector('#qrisSection #completePaymentBtn');
  var cryptoConfirmBtn = document.getElementById('cryptoConfirmBtn') || document.querySelector('#cryptoSection #completePaymentBtn');

  // Tampilkan panel upload saat user klik "I have Made the Payment"
  // (capture phase + stopImmediatePropagation untuk override handler lama agar tidak hanya toast)
  if (qrisConfirmBtn) {
    qrisConfirmBtn.addEventListener('click', (ev) => {
      ev.preventDefault(); ev.stopImmediatePropagation();
      if (qrisUploadWrap) { qrisUploadWrap.hidden = false; qrisUploadWrap.scrollIntoView({behavior:'smooth', block:'start'}); }
    }, true);
  }
  // Preview listeners
  if (qrisProofInput)   qrisProofInput.addEventListener('change',   () => previewSelected(qrisProofInput,  qrisProofPreview,  qrisProofEmpty));

  // Submit handlers
  if (qrisUploadBtn) {
    qrisUploadBtn.addEventListener('click', async () => {
      const f = qrisProofInput?.files?.[0];
      if (!f) return toast('Pilih gambar bukti pembayaran');
      qrisUploadBtn.disabled = true; qrisUploadBtn.textContent = 'Uploading...';
      try {
        await uploadProof('qris', f);
        toast('Payment proof uploaded');
        cart = []; save(); renderAll(); switchPanel('products');
      } catch (e) {
        toast(e.message || 'Upload failed');
      } finally {
        qrisUploadBtn.disabled = false; qrisUploadBtn.textContent = 'Submit Payment Proof';
      }
    });
  }
  /* ============================
   Pickup Time Selector (QRIS & Crypto)
   — append just before // Init —
============================= */

// Target container (akan ada di HTML nanti)
const pickupQrisContainer   = document.getElementById('pickupQris');    // dalam #qrisSection
const pickupCryptoContainer = document.getElementById('pickupCrypto');  // dalam #cryptoSection

// State
let selectedPickupQris   = null;
let selectedPickupCrypto = null;

// Buat daftar slot: Now + 09:00..17:00
function makePickupSlots(){
  const slots = ['now'];
  for (let h = 9; h <= 17; h++){
    const hh = String(h).padStart(2,'0');
    slots.push(`${hh}:00`);
  }
  return slots;
}

// Render chip radio ke container
function renderPickup(containerEl, groupName, onChange){
  if(!containerEl) return;
  const slots = makePickupSlots();
  containerEl.innerHTML = ''; // (idempotent) re-render aman

  const wrap = document.createElement('div');
  wrap.className = 'pickup-wrap';

  const title = document.createElement('div');
  title.className = 'pickup-title';
  title.textContent = 'Pilih waktu pickup';
  wrap.appendChild(title);

  const grid = document.createElement('div');
  grid.className = 'pickup-grid';

  slots.forEach((s, idx) => {
    const label = document.createElement('label');
    label.className = 'pickup-chip';
    const input = document.createElement('input');
    input.type = 'radio';
    input.name = groupName;
    input.value = s;
    input.addEventListener('change', () => onChange(s));
    label.appendChild(input);

    const text = document.createElement('span');
    text.textContent = (s === 'now' ? 'Now' : s);
    label.appendChild(text);

    grid.appendChild(label);
  });

  wrap.appendChild(grid);

  const hint = document.createElement('div');
  hint.className = 'pickup-hint';
  hint.textContent = 'Silakan pilih salah satu waktu di atas sebelum melanjutkan.';
  wrap.appendChild(hint);

  containerEl.appendChild(wrap);
}

// Render saat panel dibuka
function ensurePickupRenderedFor(panel){
  if(panel === 'qris'   && pickupQrisContainer   && !pickupQrisContainer.dataset.rendered){
    renderPickup(pickupQrisContainer, 'pickup_qris', (val)=>{ selectedPickupQris = val; });
    pickupQrisContainer.dataset.rendered = '1';
  }
  if(panel === 'crypto' && pickupCryptoContainer && !pickupCryptoContainer.dataset.rendered){
    renderPickup(pickupCryptoContainer, 'pickup_crypto', (val)=>{ selectedPickupCrypto = val; });
    pickupCryptoContainer.dataset.rendered = '1';
  }
}

// Hook ke switchPanel yang sudah ada sebelumnya
const _switchPanelOrig = switchPanel;
switchPanel = function(panel){
  _switchPanelOrig(panel);
  ensurePickupRenderedFor(panel);
};

// Validasi sebelum confirm (QRIS & Crypto)
function requirePickupOrToast(type){
  const val = (type === 'qris') ? selectedPickupQris : selectedPickupCrypto;
  if(!val){
    toast('Pilih waktu pickup dulu');
    return false;
  }
  return true;
}

// QRIS: sebelum menampilkan upload, wajib pilih waktu
var qrisConfirmBtn = document.getElementById('qrisConfirmBtn') 
  || document.querySelector('#qrisSection #completePaymentBtn');

if(qrisConfirmBtn){
  qrisConfirmBtn.addEventListener('click', (ev)=>{
    if(!requirePickupOrToast('qris')){ ev.preventDefault(); ev.stopImmediatePropagation(); }
  }, true); // capture agar override listener lama
}

// Crypto: sebelum konfirmasi, wajib pilih waktu (meski tidak upload)
var cryptoConfirmBtn = document.getElementById('cryptoConfirmBtn') 
  || document.querySelector('#cryptoSection #completePaymentBtn');

if(cryptoConfirmBtn){
  cryptoConfirmBtn.addEventListener('click', (ev)=>{
    if(!requirePickupOrToast('crypto')){ ev.preventDefault(); ev.stopImmediatePropagation(); }
  }, true);
}

// Sertakan pickup_time ketika upload QRIS (tidak mengganggu bila belum ada)
const _uploadProofOrig = uploadProof;
uploadProof = async function(method, file, extra = {}){
  // tambahkan pickup_time kalau ada
  if(method === 'qris' && selectedPickupQris){
    extra.pickup_time = selectedPickupQris;
  }
  return _uploadProofOrig(method, file, extra);
};


  // Init
  load();
  renderAll();
  switchView('products');
})();
