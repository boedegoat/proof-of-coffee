import './bootstrap';

(function () {
  'use strict';

  /* ============================
     Cart state & elements
  ============================= */
  const LS_KEY = 'cart';
  const LS_SUCCESS_KEY = 'poc_payment_success';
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

  // success banner
  const orderSuccessSection = document.getElementById('orderSuccessSection');
  const orderSuccessText    = document.getElementById('orderSuccessText');

  /* ============================
     Utils
  ============================= */
  const fmt  = (v) => new Intl.NumberFormat('id-ID').format(Math.round(v || 0));
  const save = ()   => localStorage.setItem(LS_KEY, JSON.stringify(cart));
  const load = ()   => { try { cart = JSON.parse(localStorage.getItem(LS_KEY) || '[]') || []; } catch { cart = []; } };
  const toast = (msg) => { toastEl.textContent = msg; toastEl.hidden = false; setTimeout(() => { toastEl.hidden = true; }, 2200); };

  function subTotal() {
    return cart.reduce((s, i) => s + (i.price * i.quantity), 0);
  }

  function show(el){ if(el){ el.hidden = false; el.style.display = ''; } }
  function hide(el){ if(el){ el.hidden = true; el.style.display = 'none'; } }

  function showSuccessBanner(text='Pembayaran berhasil — pesanan sedang diproses.'){
    if(orderSuccessText) orderSuccessText.textContent = text;
    if(orderSuccessSection){
      show(orderSuccessSection);
      setTimeout(()=> hide(orderSuccessSection), 4500);
    }
  }
  function markSuccessForReload(){
    try{ localStorage.setItem(LS_SUCCESS_KEY, '1'); } catch {}
  }
  function maybeShowSuccessOnLoad(){
    const val = localStorage.getItem(LS_SUCCESS_KEY);
    if(val === '1'){
      showSuccessBanner();
      localStorage.removeItem(LS_SUCCESS_KEY);
    }
  }

  /* ============================
     Renderers
  ============================= */
  function renderBadge(){
    const count = cart.reduce((s,i)=>s+i.quantity,0);
    if(count>0){ cartBadge.style.display='inline-block'; cartBadge.textContent = String(count); }
    else { cartBadge.style.display='none'; cartBadge.textContent = '0'; }
  }

  function renderSummary(){
    const subtotal = subTotal();
    subtotalEl.textContent = fmt(subtotal);
    totalEl.textContent    = fmt(subtotal);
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

  /* ============================
     View switch (Products / Cart)
  ============================= */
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

  /* ============================
     Payment panels (selector / qris / crypto)
  ============================= */
  const paymentSection  = document.getElementById('paymentSection');
  const qrisSection     = document.getElementById('qrisSection');
  const cryptoSection   = document.getElementById('cryptoSection');

  const paymentBackBtn  = document.getElementById('paymentBackBtn');
  const qrisBackBtn     = document.getElementById('qrisBackBtn');
  const cryptoBackBtn   = document.getElementById('cryptoBackBtn');

  const paymentOptionQris   = document.getElementById('paymentOptionQris');
  const paymentOptionCrypto = document.getElementById('paymentOptionCrypto');
  const paymentContinueBtn  = document.getElementById('paymentContinueBtn');

  const idrTotalPayEl     = document.getElementById('idrTotalPay');
  const idrTotalQrisEl    = document.getElementById('idrTotalQris');
  const idrTotalCryptoEl  = document.getElementById('idrTotalCrypto');

  const cryptoAddressInput = document.getElementById('cryptoAddressInput');
  const copyAddressBtn     = document.getElementById('copyAddressBtn');
  const cryptoNetworkEl    = document.getElementById('cryptoNetwork');
  const cryptoAmountEl     = document.getElementById('cryptoAmount');
  const cryptoUsdEl        = document.getElementById('cryptoUsd');

  let selectedPayment = 'qris';

  const USD_PER_IDR = 1 / 16000;    // placeholder
  const ETH_PER_IDR = 1 / 75000000; // placeholder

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

    const estEth = +(sub * ETH_PER_IDR).toFixed(6);
    const estUsd = Math.round(sub * USD_PER_IDR);
    if (cryptoAmountEl) cryptoAmountEl.textContent = isFinite(estEth) ? `${estEth} ETH` : '—';
    if (cryptoUsdEl)    cryptoUsdEl.textContent    = isFinite(estUsd) ? `~$${new Intl.NumberFormat('en-US').format(estUsd)}` : '—';
  }

  function openPayment(){
    refreshPaymentFigures();
    selectedPayment = (paymentOptionQris && paymentOptionQris.checked) ? 'qris' : 'crypto';
    switchPanel('payment');
  }

  checkoutBtn.addEventListener('click', () => {
    if (cart.length === 0) return;
    openPayment();
  });

  [paymentOptionQris, paymentOptionCrypto].forEach((el) => {
    if (!el) return;
    el.addEventListener('change', () => {
      selectedPayment = (paymentOptionQris && paymentOptionQris.checked) ? 'qris' : 'crypto';
    });
  });

  if (paymentContinueBtn){
    paymentContinueBtn.addEventListener('click', () => {
      refreshPaymentFigures();
      if (selectedPayment === 'qris') switchPanel('qris');
      else                            switchPanel('crypto');
    });
  }

  if (paymentBackBtn) paymentBackBtn.addEventListener('click', () => switchPanel('cart'));
  if (qrisBackBtn)    qrisBackBtn.addEventListener('click',   () => switchPanel('payment'));
  if (cryptoBackBtn)  cryptoBackBtn.addEventListener('click', () => switchPanel('payment'));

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

  /* ============================
     Upload helpers (shared)
  ============================= */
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
    if (extra.pickup_time)   fd.append('pickup_time', extra.pickup_time);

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

  /* ============================
     QRIS — upload proof
  ============================= */
  const qrisUploadWrap    = document.getElementById('qrisUploadWrap');
  const qrisProofInput    = document.getElementById('qrisProofInput');
  const qrisProofPreview  = document.getElementById('qrisProofPreview');
  const qrisProofEmpty    = document.getElementById('qrisProofEmpty');
  const qrisUploadBtn     = document.getElementById('qrisUploadBtn');
  const qrisConfirmBtn    = document.getElementById('qrisConfirmBtn') || document.querySelector('#qrisSection #completePaymentBtn');

  if (qrisConfirmBtn) {
    qrisConfirmBtn.addEventListener('click', (ev) => {
      // Validasi pickup bila tersedia
      if(typeof requirePickupOrToast === 'function' && !requirePickupOrToast('qris')){
        ev.preventDefault(); ev.stopImmediatePropagation(); return;
      }
      ev.preventDefault(); ev.stopImmediatePropagation();
      if (qrisUploadWrap) { qrisUploadWrap.hidden = false; qrisUploadWrap.scrollIntoView({behavior:'smooth', block:'start'}); }
    }, true);
  }
  if (qrisProofInput) qrisProofInput.addEventListener('change', () => previewSelected(qrisProofInput, qrisProofPreview, qrisProofEmpty));
  if (qrisUploadBtn) {
    qrisUploadBtn.addEventListener('click', async () => {
      const f = qrisProofInput?.files?.[0];
      if (!f) return toast('Pilih gambar bukti pembayaran');
      qrisUploadBtn.disabled = true; qrisUploadBtn.textContent = 'Uploading...';
      try {
        await uploadProof('qris', f, { pickup_time: typeof selectedPickupQris !== 'undefined' ? selectedPickupQris : null });
        toast('Payment proof uploaded');
        cart = []; save(); renderAll();
        // kembali ke Products + banner sukses
        markSuccessForReload();
        switchPanel('products'); switchView('products');
        showSuccessBanner();
      } catch (e) {
        toast(e.message || 'Upload failed');
      } finally {
        qrisUploadBtn.disabled = false; qrisUploadBtn.textContent = 'Submit Payment Proof';
      }
    });
  }

  /* ============================
     Pickup Time Selector (QRIS & Crypto)
  ============================= */
  const pickupQrisContainer   = document.getElementById('pickupQris');
  const pickupCryptoContainer = document.getElementById('pickupCrypto');

  let selectedPickupQris = null;
  let selectedPickupCrypto = null;

  function makePickupSlots(){
    const slots = ['now'];
    for (let h = 9; h <= 17; h++){
      const hh = String(h).padStart(2,'0');
      slots.push(`${hh}:00`);
    }
    return slots;
  }
  function renderPickup(containerEl, groupName, onChange){
    if(!containerEl) return;
    const slots = makePickupSlots();
    containerEl.innerHTML = '';

    const wrap = document.createElement('div');
    wrap.className = 'pickup-wrap';

    const title = document.createElement('div');
    title.className = 'pickup-title';
    title.textContent = 'Pilih waktu pickup';
    wrap.appendChild(title);

    const grid = document.createElement('div');
    grid.className = 'pickup-grid';

    slots.forEach((s) => {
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
  function requirePickupOrToast(type){
    const val = (type === 'qris') ? selectedPickupQris : selectedPickupCrypto;
    if(!val){
      toast('Pilih waktu pickup dulu');
      return false;
    }
    return true;
  }

  // wrap switchPanel to also prep crypto UI & pickup
  const _switchPanelOrig = switchPanel;
  switchPanel = function(panel){
    _switchPanelOrig(panel);
    ensurePickupRenderedFor(panel);
    if (panel === 'crypto') ensureCryptoPanelReady();
  };

  /* ============================
     Crypto Payment Flow (offchain estimate + onchain template)
  ============================= */
  const assetOptionEth     = document.getElementById('assetOptionEth');
  const assetOptionToken   = document.getElementById('assetOptionToken');
  const tokenSymbolSelect  = document.getElementById('tokenSymbolSelect');
  const rateRefreshBtn     = document.getElementById('rateRefreshBtn');
  const rateEthTag         = document.getElementById('rateEthTag');
  const rateUsdTag         = document.getElementById('rateUsdTag');
  const cryptoBanner       = document.getElementById('cryptoBanner');
  const cryptoPayBtn       = document.querySelector('#cryptoSection #completePaymentBtn');
  const networkPill        = document.getElementById('networkPill');

  const TOKEN_DECIMALS = { USDT: 6, USDC: 6 };
  let rates = { IDR_PER_USD: 16000, IDR_PER_ETH: 75000000 };

  function formatUSD(num){
    return new Intl.NumberFormat('en-US', {minimumFractionDigits:2, maximumFractionDigits:2}).format(num || 0);
  }
  function formatCrypto(num, digits=6){
    if(!isFinite(num)) return '—';
    return Number(num).toFixed(digits);
  }

  async function fetchRates(){
    const jitter = (v, bp=0.003) => v * (1 + (Math.random()*bp*2 - bp));
    rates = {
      IDR_PER_USD: Math.round(jitter(rates.IDR_PER_USD)),
      IDR_PER_ETH: Math.round(jitter(rates.IDR_PER_ETH))
    };
    updateRateTags();
  }
  function updateRateTags(){
    if(rateEthTag) rateEthTag.textContent = `1 ETH ≈ Rp ${fmt(rates.IDR_PER_ETH)}`;
    if(rateUsdTag) rateUsdTag.textContent = `1 USD ≈ Rp ${fmt(rates.IDR_PER_USD)}`;
  }
  function getCryptoSelection(){
    const useEth = assetOptionEth ? assetOptionEth.checked : true;
    const symbol = tokenSymbolSelect ? tokenSymbolSelect.value : 'USDT';
    return { type: useEth ? 'ETH' : 'TOKEN', symbol };
  }
  function computeEstimates(){
    const totalIdr = subTotal();
    const sel = getCryptoSelection();
    const usd = totalIdr / rates.IDR_PER_USD;

    if(sel.type === 'ETH'){
      const eth = totalIdr / rates.IDR_PER_ETH;
      return {
        network: 'Ethereum (ERC-20)',
        displayAmount: `${formatCrypto(eth)} ETH`,
        raw: { eth, usd },
        usdDisplay: `~$${formatUSD(usd)}`
      };
    } else {
      const token = usd; // 1 token ≈ 1 USD
      return {
        network: `${sel.symbol} (ERC-20)`,
        displayAmount: `${formatCrypto(token, 2)} ${sel.symbol}`,
        raw: { token, usd, symbol: sel.symbol, decimals: TOKEN_DECIMALS[sel.symbol] ?? 6 },
        usdDisplay: `~$${formatUSD(usd)}`
      };
    }
  }
  function renderCryptoEstimates(){
    const est = computeEstimates();
    if(cryptoAmountEl) cryptoAmountEl.textContent = est.displayAmount;
    if(cryptoUsdEl)    cryptoUsdEl.textContent    = est.usdDisplay;
    if(cryptoNetworkEl)cryptoNetworkEl.textContent= est.network;
    if(networkPill)    networkPill.textContent    = est.network;
  }
  function ensureCryptoPanelReady(){
    updateRateTags();
    renderCryptoEstimates();
  }

  if(assetOptionEth)   assetOptionEth.addEventListener('change', renderCryptoEstimates);
  if(assetOptionToken) assetOptionToken.addEventListener('change', renderCryptoEstimates);
  if(tokenSymbolSelect)tokenSymbolSelect.addEventListener('change', renderCryptoEstimates);
  if(rateRefreshBtn)   rateRefreshBtn.addEventListener('click', async ()=>{
    rateRefreshBtn.classList.add('btn-loading');
    await fetchRates().catch(()=>{});
    renderCryptoEstimates();
    rateRefreshBtn.classList.remove('btn-loading');
  });

  function showBanner(type, msg){
    if(!cryptoBanner) return;
    const cls = {info:'banner-info', success:'banner-success', error:'banner-error'}[type] || 'banner-info';
    cryptoBanner.className = `banner ${cls}`;
    cryptoBanner.textContent = msg;
    cryptoBanner.hidden = false;
  }
  function hideBanner(){ if(cryptoBanner){ cryptoBanner.hidden = true; cryptoBanner.textContent=''; } }

  function setBtnLoading(btn, loading){
    if(!btn) return;
    if(loading){
      btn.classList.add('btn-loading');
      btn.dataset._txt = btn.textContent;
      btn.innerHTML = '<span class="spinner" aria-hidden="true"></span><span style="margin-left:8px">Processing…</span>';
    } else {
      btn.classList.remove('btn-loading');
      if(btn.dataset._txt) btn.textContent = btn.dataset._txt;
    }
  }

  // (Tetap ada: contoh on-chain; tidak dipakai saat upload proof)
  async function onchainPayETHTemplate(){ await new Promise(r=>setTimeout(r, 900)); return { ok:true, txHash:'0xethdeadbeef...' }; }
  async function onchainPayTokenTemplate(){ await new Promise(r=>setTimeout(r, 900)); return { ok:true, txHash:'0xtokencafebabe...' }; }

  /* ============================
     CRYPTO — upload proof (NEW)
  ============================= */
  const cryptoUploadWrap   = document.getElementById('cryptoUploadWrap');
  const cryptoProofInput   = document.getElementById('cryptoProofInput');
  const cryptoProofPreview = document.getElementById('cryptoProofPreview');
  const cryptoProofEmpty   = document.getElementById('cryptoProofEmpty');
  const cryptoUploadBtn    = document.getElementById('cryptoUploadBtn');
  const cryptoConfirmBtn   = document.getElementById('cryptoConfirmBtn') || document.querySelector('#cryptoSection #completePaymentBtn');

  // klik "I have Sent the Crypto" => buka form upload (override on-chain handler)
  if (cryptoConfirmBtn){
    cryptoConfirmBtn.addEventListener('click', (ev)=>{
      if(typeof requirePickupOrToast === 'function' && !requirePickupOrToast('crypto')){
        ev.preventDefault(); ev.stopImmediatePropagation(); return;
      }
      ev.preventDefault(); ev.stopImmediatePropagation();
      if(cryptoUploadWrap){ cryptoUploadWrap.hidden = false; cryptoUploadWrap.scrollIntoView({behavior:'smooth', block:'start'}); }
    }, true);
  }

  if (cryptoProofInput) {
    cryptoProofInput.addEventListener('change', ()=>{
      previewSelected(cryptoProofInput, cryptoProofPreview, cryptoProofEmpty);
    });
  }

  if (cryptoUploadBtn){
    cryptoUploadBtn.addEventListener('click', async ()=>{
      const f = cryptoProofInput?.files?.[0];
      if(!f) return toast('Pilih gambar bukti pembayaran');

      const est = computeEstimates();
      const sel = getCryptoSelection();
      const amountForServer = sel.type === 'ETH'
        ? `${est.raw.eth}`
        : `${est.raw.token} ${sel.raw?.symbol || sel.symbol}`;

      const extra = {
        address: cryptoAddressInput ? cryptoAddressInput.value : '',
        network: est.network,
        amount_crypto: amountForServer,
        pickup_time: selectedPickupCrypto
      };

      cryptoUploadBtn.disabled = true;
      cryptoUploadBtn.textContent = 'Uploading...';
      try{
        await uploadProof('crypto', f, extra);
        toast('Crypto payment proof uploaded');
        cart = []; save(); renderAll();
        // kembali ke Products + banner sukses
        markSuccessForReload();
        switchPanel('products'); switchView('products');
        showSuccessBanner();
      }catch(e){
        toast(e.message || 'Upload failed');
      }finally{
        cryptoUploadBtn.disabled = false;
        cryptoUploadBtn.textContent = 'Submit Payment Proof';
      }
    });
  }

  // Seed rates initially & show success if set
  updateRateTags();
  maybeShowSuccessOnLoad();

  /* ============================
     Init
  ============================= */
  load();
  renderAll();
  switchView('products');
})();
