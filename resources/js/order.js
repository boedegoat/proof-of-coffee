(function () {
    "use strict";

    const LS_KEY = "cart";
    const ORDERS_ENDPOINT = "/orders";
    const csrfToken =
        document
            .querySelector('meta[name="csrf-token"]')
            ?.getAttribute("content") || "";
    let cart = [];
    let isSubmittingOrder = false;

    // EL
    const toggleWrap = document.getElementById("toggleWrap");
    const btnProducts = document.getElementById("btnProducts");
    const btnCart = document.getElementById("btnCart");
    const cartBadge = document.getElementById("cartBadge");
    const viewToggleSection = document.getElementById("viewToggleSection");
    const heroSection = document.getElementById("heroSection");
    const toggleThumb = document.getElementById("toggleThumb");

    const productsSection = document.getElementById("productsSection");
    const cartSection = document.getElementById("cartSection");
    const cartEmpty = document.getElementById("cartEmpty");
    const cartFilled = document.getElementById("cartFilled");
    const cartItemsEl = document.getElementById("cartItems");

    const subtotalEl = document.getElementById("subtotalAmount");
    const totalEl = document.getElementById("totalAmount");
    const discountRow = document.getElementById("discountRow");
    const discountAmountEl = document.getElementById("discountAmount");
    const pocMetaEl = document.getElementById("pocMeta");
    const pocRedeemSection = document.getElementById("pocRedeemSection");
    const pocBalanceLabel = document.getElementById("pocBalanceLabel");
    const pocRedeemInput = document.getElementById("pocRedeemInput");
    const pocRedeemMax = document.getElementById("pocRedeemMax");
    const pocRedeemSummaryValue = document.getElementById(
        "pocRedeemSummaryValue"
    );
    const pocDiscountRow = document.getElementById("pocDiscountRow");
    const pocDiscountValue = document.getElementById("pocDiscountValue");
    const pocEarnValue = document.getElementById("pocEarnValue");
    const pocEarnBase = document.getElementById("pocEarnBase");

    const pocState = {
        balance: parseInt(pocMetaEl?.dataset.balance ?? "0", 10) || 0,
        display: pocMetaEl?.dataset.display ?? "0",
        toUse: 0,
    };

    const browseBtn = document.getElementById("browseBtn");
    const checkoutBtn = document.getElementById("checkoutBtn");
    const clearBtn = document.getElementById("clearBtn");
    const toastEl = document.getElementById("toast");

    // Payment sections
    const paymentSection = document.getElementById("paymentSection");
    const paymentBackBtn = document.getElementById("paymentBackBtn");
    const paymentContinueBtn = document.getElementById("paymentContinueBtn");
    const paymentOptionQris = document.getElementById("paymentOptionQris");
    const paymentOptionCrypto = document.getElementById("paymentOptionCrypto");
    const idrTotalPayEl = document.getElementById("idrTotalPay");
    // Pretty pay-card selection
    const payCardQris = paymentSection
        ? paymentSection.querySelector('label[data-pay-card="qris"]')
        : null;
    const payCardCrypto = paymentSection
        ? paymentSection.querySelector('label[data-pay-card="crypto"]')
        : null;

    function refreshPayCards() {
        const isQris = !!paymentOptionQris?.checked;
        const base =
            "cursor-pointer rounded-xl border p-4 flex items-center gap-3 transition ";
        if (payCardQris) {
            payCardQris.className =
                base +
                (isQris
                    ? "border-[#37322F] bg-[#FBFAF9] ring-1 ring-[#37322F]"
                    : "border-[#E0DEDB] bg-white hover:bg-gray-50");
        }
        if (payCardCrypto) {
            payCardCrypto.className =
                base +
                (!isQris
                    ? "border-[#37322F] bg-[#FBFAF9] ring-1 ring-[#37322F]"
                    : "border-[#E0DEDB] bg-white hover:bg-gray-50");
        }
    }
    paymentOptionQris?.addEventListener("change", refreshPayCards);
    paymentOptionCrypto?.addEventListener("change", refreshPayCards);

    // QRIS
    const qrisSection = document.getElementById("qrisSection");
    const qrisBackBtn = document.getElementById("qrisBackBtn");
    const idrTotalQrisEl = document.getElementById("idrTotalQris");
    const qrisUploadWrap = document.getElementById("qrisUploadWrap");
    const qrisProofInput = document.getElementById("qrisProofInput");
    const qrisProofEmpty = document.getElementById("qrisProofEmpty");
    const qrisProofPreview = document.getElementById("qrisProofPreview");
    const qrisUploadBtn = document.getElementById("qrisUploadBtn");
    // Note: duplicate id 'completePaymentBtn' exists; scope within section
    const qrisCompleteBtn = qrisSection
        ? qrisSection.querySelector("#completePaymentBtn")
        : null;

    // Crypto
    const cryptoSection = document.getElementById("cryptoSection");
    const cryptoBackBtn = document.getElementById("cryptoBackBtn");
    const cryptoUploadWrap = document.getElementById("cryptoUploadWrap");
    const cryptoProofInput = document.getElementById("cryptoProofInput");
    const cryptoProofEmpty = document.getElementById("cryptoProofEmpty");
    const cryptoProofPreview = document.getElementById("cryptoProofPreview");
    const cryptoUploadBtn = document.getElementById("cryptoUploadBtn");
    // duplicate id, scope within crypto section
    const cryptoCompleteBtn = cryptoSection
        ? cryptoSection.querySelector("#completePaymentBtn")
        : null;
    const cryptoTxHashInput = document.getElementById("cryptoTxHash");
    const copyAddressBtn = document.getElementById("copyAddressBtn");
    const addressDisplay = document.getElementById("addressDisplay");
    const cryptoAddressInput = document.getElementById("cryptoAddressInput");
    const cryptoNetworkEl = document.getElementById("cryptoNetwork");
    const cryptoAmountEl = document.getElementById("cryptoAmount");
    const cryptoUsdEl = document.getElementById("cryptoUsd");
    const cryptoAssetLogo = document.getElementById("cryptoAssetLogo");
    const networkPill = document.getElementById("networkPill");
    const rateRefreshBtn = document.getElementById("rateRefreshBtn");
    const cryptoChoiceEth = document.getElementById("cryptoChoiceEth");
    const cryptoChoiceUsdt = document.getElementById("cryptoChoiceUsdt");
    const cryptoChoiceUsdc = document.getElementById("cryptoChoiceUsdc");

    // Utils
    const fmt = (v) =>
        new Intl.NumberFormat("id-ID").format(Math.round(v || 0));
    const save = () => localStorage.setItem(LS_KEY, JSON.stringify(cart));
    const load = () => {
        try {
            cart = JSON.parse(localStorage.getItem(LS_KEY) || "[]") || [];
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

    const computeSubtotal = () =>
        cart.reduce((s, i) => s + i.price * i.quantity, 0);
    const computeCoffeeDonutDiscount = () => {
        let coffeeQty = 0;
        let donutQty = 0;
        for (const item of cart) {
            const n = (item.type || "").toLowerCase();
            if (n.includes("coffee")) coffeeQty += item.quantity || 0;
            if (n.includes("donut")) donutQty += item.quantity || 0;
        }
        const pairs = Math.min(coffeeQty, donutQty);
        const discountPerPair = 2000; // 7000 → 5000
        return Math.max(0, pairs * discountPerPair);
    };
    const computeTokenDiscount = (baseAmount) => {
        if (pocState.balance <= 0) {
            pocState.toUse = 0;
            return 0;
        }
        const maxRedeemable = Math.min(pocState.balance, baseAmount);
        const sanitized = Math.max(
            0,
            Math.min(Math.floor(pocState.toUse || 0), maxRedeemable)
        );
        pocState.toUse = sanitized;
        return sanitized;
    };

    const computeTotals = () => {
        const subtotal = computeSubtotal();
        const comboDiscount = computeCoffeeDonutDiscount();
        const afterCombo = Math.max(0, subtotal - comboDiscount);
        const tokenDiscount = computeTokenDiscount(afterCombo);
        const cashPortion = Math.max(0, afterCombo - tokenDiscount);
        const earnable = Math.floor(cashPortion * 0.1);
        return {
            subtotal,
            comboDiscount,
            tokenDiscount,
            cashPortion,
            earnable,
            totalDue: cashPortion,
        };
    };

    const buildCartPayload = () =>
        cart.map((item) => ({
            id: item.id,
            quantity: item.quantity,
        }));

    function setSubmitLoading(method, isLoading) {
        const target = method === "QRIS" ? qrisCompleteBtn : cryptoCompleteBtn;
        if (!target) return;
        if (!target.dataset.originalText) {
            target.dataset.originalText = target.textContent || "Submit";
        }
        target.disabled = isLoading;
        target.textContent = isLoading
            ? "Submitting..."
            : target.dataset.originalText;
    }

    async function submitOrderFlow(method) {
        if (isSubmittingOrder) return;
        if (cart.length === 0) {
            toast("Your cart is empty");
            return;
        }

        const pickupType = method === "QRIS" ? "qris" : "crypto";
        if (
            typeof requirePickupOrToast === "function" &&
            !requirePickupOrToast(pickupType)
        ) {
            return;
        }

        const pickupSelection =
            pickupType === "qris" ? selectedPickupQris : selectedPickupCrypto;
        if (
            !pickupSelection ||
            !pickupSelection.date ||
            !pickupSelection.time
        ) {
            toast("Pickup selection is incomplete");
            return;
        }

        const proofInput =
            method === "QRIS" ? qrisProofInput : cryptoProofInput;
        if (!proofInput || !proofInput.files || proofInput.files.length === 0) {
            toast("Upload your payment proof before submitting");
            proofInput?.scrollIntoView({
                behavior: "smooth",
                block: "center",
            });
            proofInput?.focus();
            return;
        }

        const formData = new FormData();
        if (csrfToken) formData.append("_token", csrfToken);
        formData.append("payment_method", method);
        formData.append("items", JSON.stringify(buildCartPayload()));
        formData.append("pickup", JSON.stringify(pickupSelection));
        formData.append("poc_tokens_to_use", String(pocState.toUse || 0));
        formData.append("payment_proof", proofInput.files[0]);

        if (method === "crypto") {
            formData.append("crypto_asset", getSelectedCrypto());
            formData.append(
                "network",
                cryptoNetworkEl?.textContent?.trim() || "Arbitrum One"
            );
            const txHash = cryptoTxHashInput?.value?.trim();
            if (txHash) {
                formData.append("transaction_hash", txHash);
            }
        }

        isSubmittingOrder = true;
        setSubmitLoading(method, true);

        try {
            const response = await fetch(ORDERS_ENDPOINT, {
                method: "POST",
                headers: {
                    "X-CSRF-TOKEN": csrfToken || "",
                    Accept: "application/json",
                },
                credentials: "same-origin",
                body: formData,
            });
            const data = await response.json().catch(() => ({}));
            if (!response.ok) {
                const errorMessage =
                    (data?.errors && Object.values(data.errors)?.[0]?.[0]) ||
                    data?.message ||
                    "Unable to place order. Please try again";
                throw new Error(errorMessage);
            }
            cart = [];
            save();
            const redirectUrl = data?.redirect_url;
            if (redirectUrl) {
                window.location.href = redirectUrl;
            } else {
                window.location.reload();
            }
        } catch (error) {
            const message =
                error?.message ||
                "Failed to submit your order. Please try again.";
            if (typeof notyf !== "undefined") {
                notyf.error(message);
            } else {
                toast(message);
            }
        } finally {
            isSubmittingOrder = false;
            setSubmitLoading(method, false);
        }
    }

    const getCartTotal = () => computeTotals().totalDue;

    function updatePocPanels(totals) {
        if (pocRedeemSection) {
            const hide = pocState.balance <= 0;
            pocRedeemSection.classList.toggle("hidden", hide);
            pocRedeemSection.hidden = hide;
            if (!hide) {
                if (pocBalanceLabel)
                    pocBalanceLabel.textContent = fmt(pocState.balance);
                if (pocRedeemInput) {
                    pocRedeemInput.max = String(pocState.balance);
                    if (document.activeElement !== pocRedeemInput) {
                        pocRedeemInput.value = pocState.toUse
                            ? String(pocState.toUse)
                            : "";
                    }
                }
                if (pocRedeemSummaryValue)
                    pocRedeemSummaryValue.textContent = fmt(
                        totals.tokenDiscount
                    );
            }
        }
        if (pocDiscountRow) {
            const showTokenDiscount = totals.tokenDiscount > 0;
            pocDiscountRow.classList.toggle("hidden", !showTokenDiscount);
            pocDiscountRow.hidden = !showTokenDiscount;
            if (pocDiscountValue)
                pocDiscountValue.textContent = fmt(totals.tokenDiscount);
        }
        if (pocEarnValue) pocEarnValue.textContent = fmt(totals.earnable);
        if (pocEarnBase) pocEarnBase.textContent = fmt(totals.cashPortion);
    }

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
        toggleWrap.classList.remove("mode-products", "mode-cart");
        btnProducts.classList.remove("is-active");
        btnCart.classList.remove("is-active");
        if (viewToggleSection) viewToggleSection.hidden = true;
        if (heroSection) heroSection.hidden = true;
        refreshPayCards && refreshPayCards();
        window.scrollTo({
            top: 0,
            behavior: "smooth",
        });
    }

    function goToQris() {
        const total = getCartTotal();
        if (idrTotalQrisEl) idrTotalQrisEl.textContent = fmt(total);
        showOnlySection(qrisSection);
        // Render pickup time options for QRIS on first entry
        if (typeof ensurePickupRenderedFor === "function") {
            ensurePickupRenderedFor("qris");
        }
        window.scrollTo({
            top: 0,
            behavior: "smooth",
        });
    }

    function goToCrypto() {
        const total = getCartTotal();
        // Keep simple placeholders for amount display
        renderCryptoBox && renderCryptoBox();
        showOnlySection(cryptoSection);
        // Render pickup time options for Crypto on first entry
        if (typeof ensurePickupRenderedFor === "function") {
            ensurePickupRenderedFor("crypto");
        }
        window.scrollTo({
            top: 0,
            behavior: "smooth",
        });
    }

    // Render
    function renderBadge() {
        const count = cart.reduce((s, i) => s + i.quantity, 0);
        if (count > 0) {
            cartBadge.style.display = "inline-block";
            cartBadge.textContent = String(count);
        } else {
            cartBadge.style.display = "none";
            cartBadge.textContent = "0";
        }
    }

    function renderSummary() {
        const totals = computeTotals();
        const subtotal = totals.subtotal;
        const comboDiscount = totals.comboDiscount;
        subtotalEl.textContent = fmt(subtotal);
        if (discountRow && discountAmountEl) {
            if (comboDiscount > 0) {
                discountRow.hidden = false;
                discountAmountEl.textContent = fmt(comboDiscount);
            } else {
                discountRow.hidden = true;
                discountAmountEl.textContent = "0";
            }
        }
        totalEl.textContent = fmt(totals.totalDue);
        updatePocPanels(totals);
    }

    function renderCartList() {
        if (cart.length === 0) {
            cartEmpty.hidden = false;
            cartFilled.hidden = true;
            return;
        }
        cartEmpty.hidden = true;
        cartFilled.hidden = false;
        cartItemsEl.innerHTML = "";
        cart.forEach((item, index) => {
            const row = document.createElement("div");
            row.className = "flex gap-4 border border-[#E0DEDB] bg-white p-4";
            row.innerHTML = `
              <div class="w-1/2 aspect-square overflow-hidden bg-[rgba(55,50,47,.03)] flex-shrink-0">
                  <img src="${
                      item.image ||
                      "https://placehold.co/96x96/f5f5f5/999999?text=Product"
                  }" alt="${item.name}" class="w-full h-full object-cover" />
              </div>
              <div class="flex-1 flex flex-col justify-between">
                  <div>
                      <h4 class="font-serif font-bold text-2xl text-[rgba(55,50,47,.90)] mb-1">${
                          item.name
                      }</h4>
                      <p class="text-sm text-[#605A57]">Rp ${fmt(
                          item.price * item.quantity
                      )}</p>
                  </div>
                  <div class="flex justify-between items-center">
                      
                      <button data-role="dec" data-index="${index}" class="w-8 h-8 p-0 rounded-lg border border-[#E0DEDB] text-[#37322F] bg-transparent hover:bg-[rgba(55,50,47,0.03)]">-</button>
                      <span class="w-8 text-center font-semibold text-[#37322F]">${
                          item.quantity
                      }</span>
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
        const isProducts = mode === "products";
        productsSection.hidden = !isProducts;
        cartSection.hidden = isProducts;
        toggleWrap.classList.toggle("mode-products", isProducts);
        toggleWrap.classList.toggle("mode-cart", !isProducts);
        btnProducts.classList.toggle("is-active", isProducts);
        btnCart.classList.toggle("is-active", !isProducts);
        if (toggleThumb) {
            if (isProducts) {
                toggleThumb.classList.remove("left-[calc(50%+4px)]", "right-1");
                toggleThumb.classList.add("left-1", "right-[calc(50%+4px)]");
            } else {
                toggleThumb.classList.remove("left-1", "right-[calc(50%+4px)]");
                toggleThumb.classList.add("left-[calc(50%+4px)]", "right-1");
            }
        }
    }

    // Events
    btnProducts.addEventListener("click", () => switchView("products"));
    btnCart.addEventListener("click", () => switchView("cart"));
    browseBtn?.addEventListener("click", () => switchView("products"));

    const addToCartButtons = document.querySelectorAll(
        '[data-role="add-to-cart"]'
    );
    addToCartButtons.forEach((addToCartButton) => {
        addToCartButton.addEventListener("click", (e) => {
            const id = parseInt(addToCartButton.getAttribute("data-id"), 10);
            const name = addToCartButton.getAttribute("data-name") || "Product";
            const price =
                parseInt(addToCartButton.getAttribute("data-price"), 10) || 0;
            const img = addToCartButton.getAttribute("data-img") || "";
            const type = addToCartButton.getAttribute("data-type");
            const existing = cart.find((i) => i.id === id);
            if (existing) existing.quantity += 1;
            else
                cart.push({
                    id,
                    name,
                    price,
                    image: img,
                    quantity: 1,
                    type,
                });
            save();
            renderAll();
            notyf.success(`${name} added to cart`);
        });
    });

    cartItemsEl.addEventListener("click", (e) => {
        const decBtn = e.target.closest('[data-role="dec"]');
        const incBtn = e.target.closest('[data-role="inc"]');
        const rmBtn = e.target.closest('[data-role="remove"]');
        if (decBtn) {
            const idx = parseInt(decBtn.getAttribute("data-index"), 10);
            cart[idx].quantity -= 1;
            if (cart[idx].quantity <= 0) cart.splice(idx, 1);
            save();
            renderAll();
        } else if (incBtn) {
            const idx = parseInt(incBtn.getAttribute("data-index"), 10);
            cart[idx].quantity += 1;
            save();
            renderAll();
        } else if (rmBtn) {
            const idx = parseInt(rmBtn.getAttribute("data-index"), 10);
            const name = cart[idx]?.name || "Item";
            cart.splice(idx, 1);
            save();
            renderAll();
            toast(`${name} removed from cart`);
        }
    });

    // Clear cart
    clearBtn?.addEventListener("click", () => {
        if (cart.length === 0) {
            toast("Cart is already empty");
            return;
        }
        if (confirm("Clear your cart?")) {
            cart = [];
            save();
            renderAll();
            // Return to products view for a clean state
            switchView("products");
            toast("Cart cleared");
        }
    });

    pocRedeemInput?.addEventListener("input", () => {
        pocState.toUse = Math.floor(Number(pocRedeemInput.value) || 0);
        renderSummary();
    });
    pocRedeemMax?.addEventListener("click", () => {
        pocState.toUse = pocState.balance;
        if (pocRedeemInput) pocRedeemInput.value = String(pocState.balance);
        renderSummary();
    });

    checkoutBtn.addEventListener("click", () => {
        if (cart.length === 0) return;
        goToPayment();
    });

    // Payment selector events
    paymentBackBtn?.addEventListener("click", () => {
        showOnlySection(cartSection);
        switchView("cart");
        if (viewToggleSection) viewToggleSection.hidden = false;
        if (heroSection) heroSection.hidden = false;
    });
    paymentContinueBtn?.addEventListener("click", () => {
        const useQris = paymentOptionQris?.checked;
        if (useQris) goToQris();
        else goToCrypto();
    });

    // QRIS events
    qrisBackBtn?.addEventListener("click", () => {
        goToPayment();
    });
    qrisCompleteBtn?.addEventListener("click", (ev) => {
        ev.preventDefault();
        submitOrderFlow("QRIS");
    });
    qrisProofInput?.addEventListener("change", () => {
        const file = qrisProofInput.files && qrisProofInput.files[0];
        if (!file) return;
        const url = URL.createObjectURL(file);
        if (qrisProofEmpty) qrisProofEmpty.classList.add("hidden");
        if (qrisProofPreview) {
            qrisProofPreview.src = url;
            qrisProofPreview.classList.remove("hidden");
        }
    });
    qrisUploadBtn?.addEventListener("click", () => {
        toast("QRIS proof submitted.");
    });

    // Crypto events
    cryptoBackBtn?.addEventListener("click", () => {
        goToPayment();
    });
    cryptoProofInput?.addEventListener("change", () => {
        const file = cryptoProofInput.files && cryptoProofInput.files[0];
        if (!file) return;
        const url = URL.createObjectURL(file);
        if (cryptoProofEmpty) cryptoProofEmpty.classList.add("hidden");
        if (cryptoProofPreview) {
            cryptoProofPreview.src = url;
            cryptoProofPreview.classList.remove("hidden");
        }
    });
    cryptoUploadBtn?.addEventListener("click", () => {
        toast("Crypto proof submitted.");
    });
    cryptoCompleteBtn?.addEventListener("click", (ev) => {
        ev.preventDefault();
        submitOrderFlow("crypto");
    });
    async function doCopyAddress() {
        const full =
            cryptoAddressInput?.getAttribute("data-full") ||
            cryptoAddressInput?.value ||
            "";
        try {
            await navigator.clipboard.writeText(full);
            if (typeof notyf !== "undefined") {
                notyf.success("Address copied to clipboard");
            } else {
                toast("Address copied.");
            }
        } catch {
            // fallback
            try {
                const tmp = document.createElement("textarea");
                tmp.value = full;
                document.body.appendChild(tmp);
                tmp.select();
                document.execCommand("copy");
                document.body.removeChild(tmp);
                if (typeof notyf !== "undefined") {
                    notyf.success("Address copied to clipboard");
                } else {
                    toast("Address copied.");
                }
            } catch {
                if (typeof notyf !== "undefined") {
                    notyf.error("Failed to copy address");
                } else {
                    toast("Failed to copy address.");
                }
            }
        }
    }
    copyAddressBtn?.addEventListener("click", doCopyAddress);
    addressDisplay?.addEventListener("click", doCopyAddress);

    async function getRates(from = "IDR", to, amount) {
        const res = await fetch(
            `/api/v1/price-conversion?from=${from}&to=${to}&amount=${amount}`
        );
        if (!res.ok) {
            return null;
        }
        const json = await res.json();
        const { data, status } = json;
        if (status.error_message) {
            return null;
        }
        return {
            price: data[0].quote[to].price,
            lastUpdated: data[0].quote[to].last_updated,
        };
    }

    function getSelectedCrypto() {
        if (cryptoChoiceEth?.checked) return "ETH";
        if (cryptoChoiceUsdt?.checked) return "USDT";
        if (cryptoChoiceUsdc?.checked) return "USDC";
        return "ETH";
    }

    async function renderCryptoBox() {
        const totalIdr = getCartTotal();
        const sel = getSelectedCrypto();
        if (networkPill) networkPill.textContent = "Arbitrum One";
        if (cryptoNetworkEl) cryptoNetworkEl.textContent = "Arbitrum One";
        if (cryptoAssetLogo) {
            cryptoAssetLogo.src = "";
            cryptoAssetLogo.alt = "";
        }
        cryptoAssetLogo.style.display = "none";
        cryptoAmountEl.textContent = `fetching...`;
        if (sel === "ETH") {
            const rates = await getRates("IDR", "ETH", totalIdr);
            const price = rates?.price ?? 0;
            cryptoAmountEl.textContent = `${price.toFixed(6)} ETH`;
            if (cryptoAssetLogo) {
                cryptoAssetLogo.style.display = "inline-block";
                cryptoAssetLogo.src = "/images/ethereum-logo.png";
                cryptoAssetLogo.alt = "ETH";
            }
        } else {
            const rates = await getRates("IDR", sel, totalIdr);
            const price = rates?.price ?? 0;
            cryptoAmountEl.textContent = `${price.toFixed(2)} ${sel}`;
            if (cryptoAssetLogo) {
                cryptoAssetLogo.style.display = "inline-block";
                cryptoAssetLogo.src =
                    sel === "USDT"
                        ? "/images/usdt-logo.png"
                        : "/images/usdc-logo.png";
                cryptoAssetLogo.alt = sel;
            }
        }
        // Update guide currency labels
        document.querySelectorAll(".guideSymbol").forEach((el) => {
            el.textContent = sel;
        });
        const guideTitle = document.getElementById("guideSymbol");
        if (guideTitle) guideTitle.textContent = sel;
    }

    // selection handlers
    [cryptoChoiceEth, cryptoChoiceUsdt, cryptoChoiceUsdc].forEach((el) => {
        el?.addEventListener("change", renderCryptoBox);
        // style selected pill
        el?.parentElement?.addEventListener("click", () => {
            const labels = [cryptoChoiceEth, cryptoChoiceUsdt, cryptoChoiceUsdc]
                .map((i) => i?.parentElement)
                .filter(Boolean);
            labels.forEach((label) => {
                const input = label.querySelector('input[type="radio"]');
                const checked = input && input.checked;
                label.className =
                    "inline-flex flex-col items-start gap-1.5 px-4 py-3 rounded-xl border text-sm cursor-pointer transition w-full " +
                    (checked
                        ? "border-[#37322F] bg-[#FBFAF9] text-[#37322F] ring-1 ring-[#37322F]"
                        : "border-[#E0DEDB] bg-white text-[#37322F] hover:bg-gray-50");
            });
        });
    });
    // Initialize selection styles and the amount box (USDT default)
    (function initCryptoChoiceUI() {
        const labels = [cryptoChoiceEth, cryptoChoiceUsdt, cryptoChoiceUsdc]
            .map((i) => i?.parentElement)
            .filter(Boolean);
        labels.forEach((label) => {
            const input = label.querySelector('input[type="radio"]');
            const checked = input && input.checked;
            label.className =
                "inline-flex flex-col items-start gap-1.5 px-4 py-3 rounded-xl border text-sm cursor-pointer transition w-full " +
                (checked
                    ? "border-[#37322F] bg-[#FBFAF9] text-[#37322F] ring-1 ring-[#37322F]"
                    : "border-[#E0DEDB] bg-white text-[#37322F] hover:bg-gray-50");
        });
        renderCryptoBox();
    })();
    // Toggle guide visibility
    const guideToggleBtn = document.getElementById("cryptoGuideToggle");
    const guideBody = document.getElementById("cryptoGuideBody");
    guideToggleBtn?.addEventListener("click", () => {
        if (!guideBody) return;
        const isHidden = guideBody.hasAttribute("hidden");
        if (isHidden) {
            guideBody.removeAttribute("hidden");
            guideToggleBtn.textContent = "Hide guide";
        } else {
            guideBody.setAttribute("hidden", "");
            guideToggleBtn.textContent = "Show guide";
        }
    });

    /* ============================
       Pickup Time Selector (QRIS & Crypto)
    ============================= */
    const pickupQrisContainer = document.getElementById("pickupQris");
    const pickupCryptoContainer = document.getElementById("pickupCrypto");

    let selectedPickupQris = null;
    let selectedPickupCrypto = null;

    const pickupSchedule = [
        {
            id: "fri-21",
            label: "Friday, 21 Nov",
            detail: "13:00 – 16:00",
            date: "2025-11-21",
            start: 13,
            end: 16,
        },
        {
            id: "sat-29",
            label: "Saturday, 29 Nov",
            detail: "09:00 – 17:00",
            date: "2025-11-29",
            start: 9,
            end: 17,
        },
    ];

    const pickupDaySelectorEnabled = true;
    const pickupCustomDayEnabled = false;
    const pickupTimeSlotsEnabled = false;

    function makeHourSlots(startHour = 9, endHour = 17) {
        const slots = ["Now"];
        for (let h = startHour; h <= endHour; h++) {
            const hh = String(h).padStart(2, "0");
            slots.push(`${hh}:00`);
        }
        return slots;
    }

    function renderPickup(containerEl, groupName, onChange) {
        if (!containerEl) return;
        containerEl.innerHTML = "";

        const wrap = document.createElement("div");
        wrap.className = "bg-white border border-[#E0DEDB] rounded-xl p-4";

        const title = document.createElement("div");
        title.className = "text-sm font-medium text-[#37322F] mb-2";
        title.textContent = "Pickup schedule";
        wrap.appendChild(title);

        const scheduleList = document.createElement("ul");
        scheduleList.className = "space-y-1 text-sm text-[#605A57] mb-3";
        pickupSchedule.forEach((slot) => {
            const item = document.createElement("li");
            item.innerHTML = `<span class="font-semibold">${slot.label}</span><span class="ml-2 text-xs text-[#8C7C73]">${slot.detail}</span>`;
            scheduleList.appendChild(item);
        });
        wrap.appendChild(scheduleList);

        let dayGrid = null;
        let customDateWrap = null;
        let customDateInput = null;

        if (pickupDaySelectorEnabled) {
            const dayTitle = document.createElement("div");
            dayTitle.className = "text-sm font-medium text-[#37322F] mb-2";
            dayTitle.textContent = "Choose pickup day";
            wrap.appendChild(dayTitle);

            dayGrid = document.createElement("div");
            dayGrid.className = "flex flex-wrap gap-2 items-center";
            wrap.appendChild(dayGrid);

            if (pickupCustomDayEnabled) {
                customDateWrap = document.createElement("div");
                customDateWrap.className = "mt-2 w-full";
                customDateWrap.style.display = "none";
                customDateInput = document.createElement("input");
                customDateInput.type = "date";
                customDateInput.className =
                    "pickup-input w-full rounded-lg border border-[#E0DEDB] px-3 py-2 text-sm";
                customDateInput.addEventListener("input", () => {
                    state.customDate = customDateInput.value;
                    emit();
                });
                customDateWrap.appendChild(customDateInput);
                wrap.appendChild(customDateWrap);
            }
        }

        const state = {
            scheduleId: pickupSchedule[0]?.id ?? "custom",
            customDate: "",
            time: "Now",
            customTime: "",
        };

        const timeTitle = document.createElement("div");
        timeTitle.className = "text-sm font-medium text-[#37322F] my-2";
        timeTitle.textContent = "Choose pickup time";
        wrap.appendChild(timeTitle);

        const timeRow = document.createElement("div");
        timeRow.className = "flex flex-col gap-2";
        wrap.appendChild(timeRow);

        const timeControls = document.createElement("div");
        timeControls.className = "flex flex-col gap-2";
        timeRow.appendChild(timeControls);

        const nowLabel = document.createElement("label");
        nowLabel.className =
            "inline-flex items-center justify-center rounded-full border px-3 py-1.5 text-sm font-medium text-[#2F241E] bg-[#F7F4F1] border-[#37322F] shadow-inner shrink-0";
        const nowInput = document.createElement("input");
        nowInput.type = "radio";
        nowInput.name = `${groupName}_time_mode`;
        nowInput.value = "now";
        nowInput.checked = true;
        nowInput.className = "sr-only";
        nowInput.addEventListener("change", () => {
            if (!nowInput.checked) return;
            state.time = "Now";
            state.customTime = "";
            hideTimePanel();
            updateTimeUI();
            emit();
        });
        nowLabel.appendChild(nowInput);
        const nowText = document.createElement("span");
        nowText.textContent = "Now";
        nowLabel.appendChild(nowText);
        timeControls.appendChild(nowLabel);

        const timePickerWrap = document.createElement("div");
        timePickerWrap.className = "flex-1 relative w-full";
        timeControls.appendChild(timePickerWrap);

        const timePickerButtonBase =
            "flex w-full shrink-0 items-center justify-between gap-2 rounded-lg border px-3 py-2 text-sm focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#C37D4F] transition";
        const timePickerButton = document.createElement("button");
        timePickerButton.type = "button";
        timePickerButton.className = `${timePickerButtonBase} border-[#E0DEDB] bg-white text-[#6C625B]`;
        timePickerButton.setAttribute("aria-haspopup", "listbox");
        timePickerButton.setAttribute("aria-expanded", "false");
        const timePickerButtonLabel = document.createElement("span");
        timePickerButtonLabel.className = "flex-1 text-left";
        timePickerButtonLabel.textContent = "Choose custom pickup time";
        const timePickerButtonIcon = document.createElement("span");
        timePickerButtonIcon.className = "text-[#8C7C73]";
        timePickerButtonIcon.innerHTML =
            '<svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"></circle><path d="M12 7v5l3 2"></path></svg>';
        timePickerButton.appendChild(timePickerButtonLabel);
        timePickerButton.appendChild(timePickerButtonIcon);
        timePickerWrap.appendChild(timePickerButton);

        const timeOptionsPanel = document.createElement("div");
        timeOptionsPanel.className =
            "hidden absolute left-0 right-0 z-10 mt-2 max-h-60 overflow-y-auto rounded-2xl border border-[#E0DEDB] bg-white p-3 shadow-xl";
        timePickerWrap.appendChild(timeOptionsPanel);

        const timeHint = document.createElement("p");
        timeHint.className = "text-xs text-[#6C625B]";
        timeHint.textContent =
            "Select “Now” for instant pickup on the same day or pick a time slot below.";
        timeRow.appendChild(timeHint);

        let outsideHandler = null;

        function getActiveSchedule() {
            return (
                pickupSchedule.find((slot) => slot.id === state.scheduleId) ||
                pickupSchedule[0] ||
                null
            );
        }

        function updateTimeHint() {
            const schedule = getActiveSchedule();
            if (!schedule) {
                timeHint.textContent =
                    "Select “Now” for instant pickup on the same day or pick a time slot below.";
                return;
            }
            const startLabel = String(schedule.start ?? 9).padStart(2, "0");
            const endLabel = String(schedule.end ?? 17).padStart(2, "0");
            timeHint.textContent = `Select “Now” for instant pickup on the same day, or choose a pre-order slot between ${startLabel}:00 – ${endLabel}:00.`;
        }

        function hideTimePanel() {
            timeOptionsPanel.classList.add("hidden");
            timePickerButton.setAttribute("aria-expanded", "false");
            if (outsideHandler) {
                document.removeEventListener("click", outsideHandler, true);
                outsideHandler = null;
            }
        }

        function showTimePanel() {
            populateTimeOptions();
            timeOptionsPanel.classList.remove("hidden");
            timePickerButton.setAttribute("aria-expanded", "true");
            if (!outsideHandler) {
                outsideHandler = (event) => {
                    if (!timePickerWrap.contains(event.target)) {
                        hideTimePanel();
                    }
                };
                setTimeout(() => {
                    document.addEventListener("click", outsideHandler, true);
                }, 0);
            }
        }

        function selectCustomTime(value) {
            state.customTime = value;
            state.time = "Custom";
            nowInput.checked = false;
            hideTimePanel();
            updateTimeUI();
            emit();
        }

        let manualTimeInput = null;

        function populateTimeOptions() {
            const schedule = getActiveSchedule();
            const startHour = schedule?.start ?? 9;
            const endHour = schedule?.end ?? 17;
            const slots = makeHourSlots(startHour, endHour).slice(1);
            timeOptionsPanel.innerHTML = "";
            if (!slots.length) {
                const emptyMsg = document.createElement("p");
                emptyMsg.className = "text-sm text-[#6C625B]";
                emptyMsg.textContent = "No time slots available for this day.";
                timeOptionsPanel.appendChild(emptyMsg);
                return;
            }
            const grid = document.createElement("div");
            grid.className = "grid grid-cols-2 gap-2 sm:grid-cols-3";
            timeOptionsPanel.appendChild(grid);
            slots.forEach((slot) => {
                const btn = document.createElement("button");
                btn.type = "button";
                const isActive = state.customTime === slot;
                btn.className =
                    "rounded-lg border px-3 py-2 text-sm font-medium transition " +
                    (isActive
                        ? "border-[#37322F] bg-[#FBFAF9] text-[#2F241E] shadow-inner"
                        : "border-[#E0DEDB] bg-white text-[#4A3F36] hover:bg-[#F7F4F1]");
                btn.textContent = slot;
                btn.addEventListener("click", () => selectCustomTime(slot));
                grid.appendChild(btn);
            });

            const customWrap = document.createElement("div");
            customWrap.className =
                "mt-3 border-t border-[#F0E9E2] pt-3 space-y-2 text-left";
            timeOptionsPanel.appendChild(customWrap);

            const customLabel = document.createElement("p");
            customLabel.className = "text-xs font-semibold text-[#2F241E]";
            customLabel.textContent = "Need a specific time?";
            customWrap.appendChild(customLabel);

            const customHelp = document.createElement("p");
            customHelp.className = "text-[11px] text-[#8C7C73]";
            customHelp.textContent = "Enter HH:MM below (24h format).";
            customWrap.appendChild(customHelp);

            manualTimeInput = document.createElement("input");
            manualTimeInput.type = "time";
            manualTimeInput.className =
                "w-full rounded-lg border border-[#E0DEDB] px-3 py-2 text-sm text-[#2F241E] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#C37D4F]";
            manualTimeInput.placeholder = "13:30";
            manualTimeInput.inputMode = "numeric";
            manualTimeInput.pattern = "[0-9]{2}:[0-9]{2}";
            manualTimeInput.value =
                state.customTime && state.customTime !== "Now"
                    ? state.customTime
                    : "";
            manualTimeInput.addEventListener("input", () => {
                const raw = manualTimeInput.value;
                if (!raw) {
                    return;
                }
                selectCustomTime(raw);
            });
            customWrap.appendChild(manualTimeInput);
        }

        timePickerButton.addEventListener("click", () => {
            const isHidden = timeOptionsPanel.classList.contains("hidden");
            if (isHidden) showTimePanel();
            else hideTimePanel();
        });

        function styleChip(labelEl, checked) {
            labelEl.className =
                "inline-flex w-full items-center justify-center rounded-full border px-3 py-1.5 text-sm font-medium transition-colors shrink-0 " +
                (checked
                    ? "border-[#37322F] bg-[#F7F4F1] text-[#2F241E] shadow-inner"
                    : "border-[#E0DEDB] text-[#4A3F36] bg-white hover:bg-[#F7F4F1]");
        }

        function updateTimeUI() {
            const usingNow = !state.customTime;
            styleChip(nowLabel, usingNow);
            if (usingNow) {
                timePickerButton.className = `${timePickerButtonBase} border-[#E0DEDB] bg-white text-[#6C625B]`;
                timePickerButtonLabel.textContent = "Choose custom pickup time";
            } else if (state.customTime) {
                timePickerButton.className = `${timePickerButtonBase} border-[#37322F] bg-[#FBFAF9] text-[#2F241E] font-semibold shadow-inner`;
                timePickerButtonLabel.textContent = state.customTime;
            }
            if (manualTimeInput && manualTimeInput.value !== state.customTime) {
                manualTimeInput.value =
                    state.customTime && !usingNow ? state.customTime : "";
            }
        }
        updateTimeHint();

        function renderDayOptions() {
            if (!pickupDaySelectorEnabled || !dayGrid) return;
            dayGrid.innerHTML = "";
            pickupSchedule.forEach((day) => {
                const label = document.createElement("label");
                const input = document.createElement("input");
                input.type = "radio";
                input.name = `${groupName}_day`;
                input.value = day.id;
                input.className = "sr-only";
                if (state.scheduleId === day.id) input.checked = true;
                styleChip(label, state.scheduleId === day.id);
                input.addEventListener("change", () => {
                    state.scheduleId = day.id;
                    state.customDate = "";
                    if (customDateInput) customDateInput.value = "";
                    state.time = "Now";
                    state.customTime = "";
                    nowInput.checked = true;
                    hideTimePanel();
                    renderDayOptions();
                    updateTimeUI();
                    updateTimeHint();
                    emit();
                });
                label.appendChild(input);
                const text = document.createElement("span");
                text.textContent = day.label;
                label.appendChild(text);
                dayGrid.appendChild(label);
            });

            if (pickupCustomDayEnabled && customDateWrap) {
                const customLabel = document.createElement("label");
                const customInput = document.createElement("input");
                customInput.type = "radio";
                customInput.name = `${groupName}_day`;
                customInput.value = "custom";
                customInput.className = "sr-only";
                if (state.scheduleId === "custom") customInput.checked = true;
                styleChip(customLabel, state.scheduleId === "custom");
                customInput.addEventListener("change", () => {
                    state.scheduleId = "custom";
                    customDateWrap.style.display = "block";
                    state.customTime = "";
                    nowInput.checked = true;
                    hideTimePanel();
                    renderDayOptions();
                    updateTimeUI();
                    updateTimeHint();
                    emit();
                });
                customLabel.appendChild(customInput);
                const customText = document.createElement("span");
                customText.textContent = "Custom day";
                customLabel.appendChild(customText);
                dayGrid.appendChild(customLabel);

                customDateWrap.style.display =
                    state.scheduleId === "custom" ? "block" : "none";
            }
        }

        function buildSelection() {
            const schedule = pickupSchedule.find(
                (slot) => slot.id === state.scheduleId
            );
            const fallbackDate = pickupSchedule[0]?.date ?? "";
            const dateValue =
                state.scheduleId === "custom"
                    ? state.customDate
                    : schedule?.date ?? fallbackDate;
            if (state.time === "Custom" && !state.customTime) {
                return null;
            }

            let timeValue = state.customTime || "";
            if (!timeValue) {
                if (state.time === "Now") {
                    const now = new Date();
                    const hh = String(now.getHours()).padStart(2, "0");
                    const mm = String(now.getMinutes()).padStart(2, "0");
                    timeValue = `${hh}:${mm}`;
                } else {
                    timeValue = state.time || "";
                }
            }

            if (!dateValue || !timeValue) {
                return null;
            }

            const isNow = state.time === "Now" && !state.customTime;
            const mode = isNow ? "now" : "scheduled";
            const displayLabelPart =
                schedule?.label || new Date(dateValue).toDateString();
            const displayLabel = isNow
                ? `${displayLabelPart} · Ready now`
                : `${displayLabelPart} · ${timeValue}`;

            return {
                date: dateValue,
                time: timeValue,
                iso: `${dateValue}T${timeValue}`,
                label: displayLabel,
                schedule_id: schedule?.id ?? null,
                mode,
            };
        }

        function emit() {
            const selection = buildSelection();
            onChange(selection);
        }

        if (pickupDaySelectorEnabled) {
            renderDayOptions();
        }
        updateTimeUI();
        emit();

        containerEl.appendChild(wrap);
    }

    function ensurePickupRenderedFor(panel) {
        if (
            panel === "qris" &&
            pickupQrisContainer &&
            !pickupQrisContainer.dataset.rendered
        ) {
            renderPickup(pickupQrisContainer, "pickup_qris", (val) => {
                selectedPickupQris = val;
            });
            pickupQrisContainer.dataset.rendered = "1";
        }
        if (
            panel === "crypto" &&
            pickupCryptoContainer &&
            !pickupCryptoContainer.dataset.rendered
        ) {
            renderPickup(pickupCryptoContainer, "pickup_crypto", (val) => {
                selectedPickupCrypto = val;
            });
            pickupCryptoContainer.dataset.rendered = "1";
        }
    }

    function requirePickupOrToast(type) {
        const val = type === "qris" ? selectedPickupQris : selectedPickupCrypto;
        if (!val || !val.date || !val.time) {
            toast("Please choose a pickup day and time first");
            return false;
        }
        return true;
    }

    // Note: ensure pickup sections are rendered when entering the panels via our navigation

    // Init
    load();
    renderAll();
    switchView("products");
})();
