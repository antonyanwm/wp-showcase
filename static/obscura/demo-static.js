/* Added by tools/export-static.mjs: this is a static snapshot with no WordPress server behind it. */
(function () {
  var MSG = 'Demo version: there is no server behind this site, so this action is unavailable.';
  var CLICK = '.add_to_cart_button, .single_add_to_cart_button, a[href*="add-to-cart"], a[href*="/my-account"], a[href*="/checkout"], a[href*="wp-login"], a[href*="/wp-admin"]';
  var SUBMIT = 'form.cart, form.woocommerce-cart-form, form.checkout, form[role="search"], form.search-form, form.woocommerce-ordering, form.comment-form';
  var box, timer;
  function say() {
    if (!box) {
      box = document.createElement('div');
      box.setAttribute('role', 'status');
      box.style.cssText = 'position:fixed;left:50%;bottom:24px;transform:translateX(-50%);z-index:2147483647;max-width:min(92vw,520px);padding:14px 20px;border-radius:10px;background:#111;color:#fff;font:500 14px/1.4 system-ui,sans-serif;box-shadow:0 10px 40px rgba(0,0,0,.35);text-align:center;transition:opacity .25s';
      document.body.appendChild(box);
    }
    box.textContent = MSG; box.style.opacity = '1';
    clearTimeout(timer); timer = setTimeout(function () { box.style.opacity = '0'; }, 3500);
  }
  function stop(e) { e.preventDefault(); e.stopImmediatePropagation(); say(); }
  window.addEventListener('click', function (e) { if (e.target.closest && e.target.closest(CLICK)) stop(e); }, true);
  window.addEventListener('submit', function (e) { if (e.target.matches && e.target.matches(SUBMIT)) stop(e); }, true);
})();
