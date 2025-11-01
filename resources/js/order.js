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

  // Init
  load();
  renderAll();
  switchView('products');
})();
