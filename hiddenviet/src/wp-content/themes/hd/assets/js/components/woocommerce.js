(function($, window2, document2) {
  function showNotification(message) {
    document2.querySelectorAll(".notification").forEach((n) => n.remove());
    const el = document2.createElement("div");
    el.className = "notification";
    el.textContent = message;
    el.style.cssText = `
      position: fixed; top: 50px; right: 20px; z-index: 10000;
      background:#fcc116; color:#3E3E3E; padding:10px 20px; font-size:15px;
      border-radius:8px; box-shadow:0 4px 15px rgba(0,0,0,.2);
      font-weight:700; transform:translateX(100%); transition:transform .3s ease;`;
    document2.body.appendChild(el);
    setTimeout(() => {
      el.style.transform = "translateX(0)";
    }, 100);
    setTimeout(() => {
      el.style.transform = "translateX(100%)";
      setTimeout(() => el.remove(), 300);
    }, 3e3);
  }
  function toInt(v, def = 0) {
    v = parseInt(v, 10);
    return Number.isNaN(v) ? def : v;
  }
  function initBookTabs() {
    const card = document2.querySelector(".product-detail-right .book-card");
    if (!card) return;
    const tabs = card.querySelectorAll(".book-tab");
    const panes = card.querySelectorAll(".book-pane");
    tabs.forEach((tab) => {
      tab.addEventListener("click", function(e) {
        e.preventDefault();
        const target = this.dataset.pane;
        tabs.forEach((t) => t.classList.remove("active"));
        panes.forEach((p) => p.classList.add("is-hidden"));
        this.classList.add("active");
        const pane = card.querySelector(
          '.book-pane[data-pane="' + target + '"]'
        );
        if (pane) pane.classList.remove("is-hidden");
      });
    });
  }
  function initVariationPriceSync() {
    const $forms = $(".variations_form");
    if (!$forms.length) return;
    $forms.each(function() {
      $(this).on("found_variation", function(_event, variation) {
        if (variation.price_html) {
          $(".product-detail .single-price").html(variation.price_html);
        }
      });
    });
  }
  function initMiniCartQty() {
    const rootSel = ".mini-cart-dropdown";
    function toggleMinusDisabled($input) {
      const min = toInt($input.attr("min"), 1);
      const qty = toInt($input.val(), 0);
      const $minus = $input.closest(".qty-control").find(".minus");
      $minus.prop("disabled", qty <= min);
    }
    function updateMiniCartQty(cartItemKey, quantity) {
      $.post(
        window2.hdConfig.ajaxUrl,
        {
          action: "update_mini_cart_qty",
          cart_item_key: cartItemKey,
          quantity
        },
        function(data) {
          if (data && data.fragments) {
            $.each(data.fragments, function(selector, html) {
              const $content = $("<div>").html(html).find(selector).html();
              $(selector).html($content);
              if (selector === rootSel) {
                $(selector).find(".qty").each(function() {
                  toggleMinusDisabled($(this));
                });
              }
            });
            $(document2.body).trigger("wc_fragments_refreshed");
          }
        },
        "json"
      );
    }
    $(document2).on(
      "click",
      `${rootSel} .plus, ${rootSel} .minus`,
      function(e) {
        const $btn = $(e.currentTarget);
        const $qtyInput = $btn.closest(".qty-control").find(".qty");
        let qty = toInt($qtyInput.val(), 1);
        const min = toInt($qtyInput.attr("min"), 1);
        const $cartItem = $btn.closest("[data-cart-item-key]");
        const cartItemKey = $cartItem.data("cart-item-key");
        if (!cartItemKey) return;
        if ($btn.hasClass("plus")) qty++;
        else if ($btn.hasClass("minus")) qty = Math.max(qty - 1, min);
        $qtyInput.val(qty);
        toggleMinusDisabled($qtyInput);
        updateMiniCartQty(cartItemKey, qty);
      }
    );
    $(document2).on("change", `${rootSel} .qty`, function() {
      const $input = $(this);
      const qty = toInt($input.val(), 0);
      const cartItemKey = $input.closest("[data-cart-item-key]").data("cart-item-key");
      if (!cartItemKey) return;
      toggleMinusDisabled($input);
      updateMiniCartQty(cartItemKey, qty);
    });
    $(`${rootSel} .qty`).each(function() {
      toggleMinusDisabled($(this));
    });
  }
  function initOrderbyTrigger() {
    const trigger = document2.querySelector(".woocommerce-orderby-trigger");
    const select = document2.querySelector("select.orderby");
    const form = select == null ? void 0 : select.closest("form");
    if (!trigger || !select) return;
    const ul = trigger.querySelector("ul");
    const lis = ul.querySelectorAll("li");
    trigger.addEventListener("click", function(e) {
      e.stopPropagation();
      trigger.classList.toggle("open");
    });
    document2.addEventListener("click", function(e) {
      if (!trigger.contains(e.target)) trigger.classList.remove("open");
    });
    lis.forEach((li) => {
      li.addEventListener("click", function(e) {
        e.stopPropagation();
        const value = li.getAttribute("data-id");
        const option = select.querySelector(`option[value="${value}"]`);
        if (!option) return;
        select.value = value;
        if (form) form.submit();
        else select.dispatchEvent(new Event("change", { bubbles: true }));
        lis.forEach((it) => it.classList.remove("selected"));
        li.classList.add("selected");
        const span = trigger.querySelector("span");
        if (span) span.textContent = li.textContent;
        trigger.classList.remove("open");
      });
    });
  }
  function initReviewModal() {
    const modal = document2.getElementById("reviewModal");
    const openBtn = document2.getElementById("openReviewBtn");
    const closeBtn = document2.getElementById("closeReviewBtn");
    if (!modal || !openBtn || !closeBtn) return;
    let lastFocus = null;
    function openModal() {
      lastFocus = document2.activeElement;
      modal.setAttribute("aria-hidden", "false");
      document2.body.style.overflow = "hidden";
      const focusable = modal.querySelector("input,select,textarea,button");
      if (focusable) focusable.focus();
    }
    function closeModal() {
      modal.setAttribute("aria-hidden", "true");
      document2.body.style.overflow = "";
      if (lastFocus) lastFocus.focus();
    }
    openBtn.addEventListener("click", openModal);
    closeBtn.addEventListener("click", closeModal);
    modal.addEventListener("click", function(e) {
      if (e.target === modal) closeModal();
    });
    document2.addEventListener("keydown", function(e) {
      if (e.key === "Escape" && modal.getAttribute("aria-hidden") === "false") {
        closeModal();
      }
    });
  }
  function initWooEvents() {
    $(document2.body).on(
      "added_to_cart",
      function(_e, fragments, cart_hash, $button) {
        var _a, _b;
        showNotification(
          ((_b = (_a = window2.hdConfig) == null ? void 0 : _a.lang) == null ? void 0 : _b.added_to_cart) || "Added to cart"
        );
      }
    );
  }
  function boot() {
    initBookTabs();
    initVariationPriceSync();
    initMiniCartQty();
    initOtpLoginForm();
    initOrderbyTrigger();
    initReviewModal();
    initWooEvents();
  }
  $(boot);
})(jQuery, window, document);
//# sourceMappingURL=woocommerce.js.map
