/* Dwarkesh Namkeen – small enhancements on top of the server-rendered pages.
   Everything works without this file: forms post normally and the server redirects back. */
(function () {
  var T = window.DN_T || {};

  function money(n) { return '₹' + Number(n).toLocaleString('en-IN'); }
  function fill(tpl, key, val) { return String(tpl).split(key).join(val); }
  function esc(s) { var d = document.createElement('div'); d.textContent = s; return d.innerHTML; }

  /* ---------- toasts ---------- */
  function showToast(el) {
    if (!window.bootstrap) return;
    el.addEventListener('hidden.bs.toast', function () { el.remove(); });
    new bootstrap.Toast(el, { delay: 2800 }).show();
  }
  function toast(msg, cartLink) {
    var box = document.getElementById('dnToasts');
    if (!box || !msg) return;
    var el = document.createElement('div');
    el.className = 'toast align-items-center text-bg-dark border-0';
    el.setAttribute('role', 'status');
    el.innerHTML = '<div class="d-flex"><div class="toast-body">' + esc(msg) +
      (cartLink ? ' · <a class="text-warning" href="#" data-bs-toggle="offcanvas" data-bs-target="#offcanvasCart">' + esc(T.viewCart) + '</a>' : '') +
      '</div><button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="' + esc(T.close) + '"></button></div>';
    box.appendChild(el);
    showToast(el);
  }
  document.querySelectorAll('[data-dn-flash]').forEach(showToast);

  /* ---------- category strip ---------- */
  if (window.Swiper && document.querySelector('.dn-cat-strip')) {
    new Swiper('.dn-cat-strip', {
      loop: true, slidesPerView: 'auto', spaceBetween: 14,
      speed: 5000, allowTouchMove: true, freeMode: true,
      autoplay: { delay: 0, disableOnInteraction: false, pauseOnMouseEnter: true }
    });
  }

  /* ---------- pack switch: price, ribbon and stock without a reload ---------- */
  function packs(el) { try { return JSON.parse(el.getAttribute('data-packs')); } catch (e) { return {}; } }
  function priceHtml(p) {
    return (p.off ? '<del class="dn-pc-mrp">' + money(p.mrp) + '</del>' : '') + '<span class="dn-pc-sell">' + money(p.sell) + '</span>' +
      (p.off ? '<span class="dn-pc-save">' + esc(fill(T.off, '__N__', p.off)) + '</span>' : '');
  }
  function stockText(s) { return s <= 0 ? T.out : (s <= 5 ? fill(T.low, '__N__', s) : ''); }
  function setRibbon(rib, p) { if (rib) { rib.textContent = p.off + '% OFF'; rib.hidden = !p.off; } }

  function updateCard(card, w) {
    var p = packs(card)[w]; if (!p) return;
    card.querySelector('.dn-price').innerHTML = priceHtml(p);
    setRibbon(card.querySelector('.dn-pc-ribbon'), p);
    card.querySelector('.dn-stock').textContent = stockText(p.stock);
    var add = card.querySelector('.dn-add');
    add.classList.toggle('disabled', p.stock <= 0); add.disabled = p.stock <= 0;
  }
  function updateBuy(radio) {
    var form = radio.form, p = packs(form)[radio.value]; if (!p) return;
    document.getElementById('dnPrice').innerHTML = priceHtml(p);
    document.getElementById('dnPer').textContent = fill(T.per, '__W__', radio.getAttribute('data-label'));
    setRibbon(document.getElementById('dnPdRibbon'), p);
    var st = document.getElementById('dnStock'), txt = stockText(p.stock);
    st.innerHTML = p.stock <= 0 ? '<span class="is-out">' + esc(txt) + '</span>' : (txt ? '<span class="is-low">' + esc(txt) + '</span>' : '<span class="is-in">' + esc(T.instock) + '</span>');
    document.getElementById('dnAddBtn').disabled = p.stock <= 0;
    var q = document.getElementById('dnQty'); q.max = Math.max(1, p.stock); if (+q.value > +q.max) q.value = q.max;
  }

  document.addEventListener('change', function (e) {
    var t = e.target;
    if (t.classList.contains('dn-w')) updateCard(t.closest('.product-item'), t.value);
    else if (t.classList.contains('dn-pw')) updateBuy(t);
    else if (t.hasAttribute('data-dn-autosubmit')) t.form.submit();
  });

  /* ---------- product page quantity stepper ---------- */
  document.addEventListener('click', function (e) {
    var b = e.target.closest('#dnMinus, #dnPlus'); if (!b) return;
    var q = document.getElementById('dnQty'), v = (parseInt(q.value, 10) || 1) + (b.id === 'dnPlus' ? 1 : -1);
    q.value = Math.max(1, Math.min(v, parseInt(q.max, 10) || 99));
  });

  /* ---------- cart / wishlist forms without a page reload ---------- */
  function setCounts(sel, n) { document.querySelectorAll(sel).forEach(function (el) { el.textContent = n; }); }
  function applyBasket(form, body) {
    setCounts('.dn-cart-count', body.cartCount);
    setCounts('.dn-wish-count', body.wishCount);
    var drawer = document.getElementById('dnCartDrawer'); if (drawer) drawer.innerHTML = body.drawer;
    if ('wished' in body) {
      var hearts = Array.prototype.slice.call(form.querySelectorAll('.dn-wish'));
      if (form.id) hearts = hearts.concat(Array.prototype.slice.call(document.querySelectorAll('[form="' + form.id + '"].dn-wish')));
      hearts.forEach(function (h) { h.classList.toggle('active', body.wished); h.setAttribute('aria-pressed', body.wished); });
    }
    if (document.body.hasAttribute('data-dn-reload')) { location.reload(); return; }
    toast(body.message, body.ok === true);
  }
  function firstError(body) {
    var errs = body && body.errors; if (!errs) return T.failed;
    for (var k in errs) return errs[k][0];
  }

  document.addEventListener('submit', function (e) {
    var form = e.target;
    if (form.id === 'dnCoForm' && e.submitter && e.submitter.hasAttribute('data-place')) {
      // stop a second click placing the order twice (the server also ignores a repeated key)
      setTimeout(function () { e.submitter.disabled = true; e.submitter.textContent = T.placing; }, 0);
      return;
    }
    if (!form.hasAttribute('data-dn-ajax') || !window.fetch || !window.FormData) return;
    e.preventDefault();
    if (form.dataset.busy) return;
    form.dataset.busy = '1';
    var data = new FormData(form);
    if (e.submitter && e.submitter.name) data.append(e.submitter.name, e.submitter.value);
    fetch(form.action, { method: 'POST', body: data, credentials: 'same-origin', headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' } })
      .then(function (r) { return r.json().then(function (body) { return { ok: r.ok, body: body }; }); })
      .then(function (res) { if (res.ok) applyBasket(form, res.body); else toast(firstError(res.body)); })
      .catch(function () { toast(T.failed); })
      .then(function () { delete form.dataset.busy; });
  });
})();
