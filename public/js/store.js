/* Dwarkesh Namkeen – cart / wishlist / pincode store (localStorage, frontend demo)
   Backend-ready: replace the read()/write() calls with API calls (e.g. Laravel). */
(function () {
  var CK = 'dn_cart', WK = 'dn_wish', PK = 'dn_pin';
  function read(k, d) { try { var v = JSON.parse(localStorage.getItem(k)); return v == null ? d : v; } catch (e) { return d; } }
  function write(k, v) { try { localStorage.setItem(k, JSON.stringify(v)); } catch (e) {} }
  function fire() { document.dispatchEvent(new CustomEvent('dn:cart')); }
  function fireW() { document.dispatchEvent(new CustomEvent('dn:wish')); }

  var S = DN.store = {
    cart: function () {
      return read(CK, []).filter(function (i) { var p = DN.byId(i.id); return p && DN.pWeights(p).indexOf(i.w) !== -1 && i.q > 0; });
    },
    /* returns {ok:true} or {ok:false, max:n} when the stock limit is hit */
    add: function (id, w, q) {
      var p = DN.byId(id), c = S.cart(), stock = DN.stock(p, w), hit;
      c.forEach(function (i) { if (i.id === id && i.w === w) hit = i; });
      var want = (hit ? hit.q : 0) + q;
      if (stock <= 0) return { ok: false, max: 0 };
      if (want > stock) { want = stock; var res = { ok: false, max: stock }; }
      if (hit) hit.q = want; else c.push({ id: id, w: w, q: want });
      write(CK, c); fire();
      return res || { ok: true };
    },
    setQty: function (id, w, q) {
      var p = DN.byId(id), stock = DN.stock(p, w), c = S.cart(), out = { ok: true };
      if (q > stock) { q = stock; out = { ok: false, max: stock }; }
      c = c.filter(function (i) { if (i.id === id && i.w === w) { i.q = q; } return i.q > 0; });
      write(CK, c); fire(); return out;
    },
    remove: function (id, w) {
      write(CK, S.cart().filter(function (i) { return !(i.id === id && i.w === w); })); fire();
    },
    clear: function () { write(CK, []); fire(); },

    pin: function () { return read(PK, ''); },
    setPin: function (p) { write(PK, p); fire(); },

    totals: function () {
      var items = S.cart().map(function (i) {
        var p = DN.byId(i.id), u = DN.price(p, i.w);
        return { p: p, w: i.w, q: i.q, unit: u, line: u.sell * i.q };
      });
      var sub = items.reduce(function (a, i) { return a + i.line; }, 0);
      var count = items.reduce(function (a, i) { return a + i.q; }, 0);
      var pin = S.pin();
      var service = pin ? DN.isServiceable(pin) : null;      // null = not entered yet
      var delivery = items.length ? (service ? DN.deliveryFor(pin) : DN.config.defaultDeliveryCharge) : 0;
      var min = DN.config.minOrder;
      return { items: items, count: count, subtotal: sub, delivery: delivery, total: sub + delivery,
               min: min, minOk: sub >= min, remaining: Math.max(0, min - sub), pin: pin, serviceable: service };
    },

    wish: function () { return read(WK, []).filter(function (id) { return DN.byId(id); }); },
    hasWish: function (id) { return S.wish().indexOf(id) !== -1; },
    toggleWish: function (id) {
      var w = S.wish(), i = w.indexOf(id);
      if (i === -1) w.push(id); else w.splice(i, 1);
      write(WK, w); fireW(); return i === -1;
    },

    orders: function () { return read('dn_orders', []); },
    addOrder: function (o) { var l = S.orders(); l.unshift(o); write('dn_orders', l.slice(0, 20)); write('dn_last_order', o); },
    lastOrder: function () { return read('dn_last_order', null); },
    user: function () { return read('dn_user', null); },
    setUser: function (u) { write('dn_user', u); }
  };

  /* ---------- product card (same markup/classes as the original template) ---------- */
  function esc(s) { return String(s).replace(/[&<>"]/g, function (c) { return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;' }[c]; }); }
  DN.esc = esc;
  DN.firstWeight = function (p) {
    var ws = DN.pWeights(p);
    for (var i = 0; i < ws.length; i++) if (DN.stock(p, ws[i]) > 0) return ws[i];
    return ws[0];
  };
  DN.priceHtml = function (p, w) {
    var u = DN.price(p, w);
    return (u.off ? '<del>' + DN.money(u.mrp) + '</del>' : '') +
      '<span class="text-dark fw-semibold">' + DN.money(u.sell) + '</span>' +
      (u.off ? '<span class="badge border border-dark-subtle rounded-0 fw-normal px-1 fs-7 lh-1 text-body-tertiary">' + I18N.t('card.off', { n: u.off }) + '</span>' : '');
  };
  /* price row used inside the product card:  ~~₹90~~  ₹80  [11% છૂટ] */
  DN.cardPriceHtml = function (p, w) {
    var u = DN.price(p, w);
    return (u.off ? '<del class="dn-pc-mrp">' + DN.money(u.mrp) + '</del>' : '') +
      '<span class="dn-pc-sell">' + DN.money(u.sell) + '</span>' +
      (u.off ? '<span class="dn-pc-save">' + I18N.t('card.off', { n: u.off }) + '</span>' : '');
  };
  var ICON_HEART = '<svg viewBox="0 0 24 24" width="24" height="24" aria-hidden="true"><path d="M12 20.7s-7.6-4.6-9.6-9.3C1 8 3 4.5 6.6 4.3c2.1-.1 3.7 1 5.4 3 1.7-2 3.3-3.1 5.4-3 3.6.2 5.6 3.7 4.2 7.1-2 4.7-9.6 9.3-9.6 9.3z"/></svg>';
  var ICON_CART = '<svg viewBox="0 0 24 24" width="20" height="20" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 3h3l2.6 12.2a1.5 1.5 0 0 0 1.5 1.2h8.6a1.5 1.5 0 0 0 1.5-1.1L21 8H6.2"/><circle cx="9.5" cy="20" r="1.3"/><circle cx="17.5" cy="20" r="1.3"/></svg>';
  var ICON_PLUS = '<svg viewBox="0 0 24 24" width="12" height="12" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="3.5" stroke-linecap="round"><path d="M12 5v14M5 12h14"/></svg>';

  DN.card = function (p, mode) {
    if (!p) return ''; // product removed or hidden in the admin
    var w = DN.firstWeight(p), name = esc(I18N.pick(p.n)), url = 'product.html?id=' + p.id, u = DN.price(p, w);
    var opts = DN.pWeights(p).map(function (x) {
      return '<option value="' + x + '"' + (x === w ? ' selected' : '') + '>' + I18N.t('w.' + x) + (DN.stock(p, x) <= 0 ? ' – ' + I18N.t('card.out') : '') + '</option>';
    }).join('');
    var html =
      '<div class="product-item dn-pc' + (mode === 'slide' ? ' swiper-slide' : '') + '" data-id="' + p.id + '">' +
      '<div class="dn-pc-media">' +
      '<span class="dn-pc-ribbon"' + (u.off ? '' : ' hidden') + '>' + u.off + '% OFF</span>' +
      '<a href="#" class="dn-pc-wish dn-wish' + (S.hasWish(p.id) ? ' active' : '') + '" title="' + esc(I18N.t('card.wish')) + '" aria-label="' + esc(I18N.t('card.wish')) + '">' + ICON_HEART + '</a>' +
      '<a href="' + url + '" title="' + name + '"><img ' + DN.pic(DN.img(p)) + ' alt="' + name + ' – ' + esc(I18N.t('brand')) + '" loading="lazy" width="240" height="200"></a>' +
      '</div>' +
      '<div class="dn-pc-body">' +
      '<h3 class="dn-pc-title"><a href="' + url + '">' + name + '</a></h3>' +
      '<select class="dn-pc-weight dn-w" aria-label="' + esc(I18N.t('card.weight')) + '">' + opts + '</select>' +
      '<div class="dn-pc-price dn-price">' + DN.cardPriceHtml(p, w) + '</div>' +
      '<div class="dn-stock dn-pc-stock"></div>' +
      '<a href="#" class="dn-pc-add btn-cart dn-add">' + ICON_CART + '<span>' + I18N.t('card.add') + '</span><i class="dn-pc-plus">' + ICON_PLUS + '</i></a>' +
      '</div></div>';
    return mode === 'grid' ? '<div class="col">' + html + '</div>' : html;
  };
  /* refresh price / stock state of one card after weight change */
  DN.updateCard = function (card) {
    var p = DN.byId(card.getAttribute('data-id')), sel = card.querySelector('.dn-w');
    if (!p || !sel) return;
    var w = parseInt(sel.value, 10), stock = DN.stock(p, w), u = DN.price(p, w);
    card.querySelector('.dn-price').innerHTML = DN.cardPriceHtml(p, w);
    var rib = card.querySelector('.dn-pc-ribbon');
    if (rib) { rib.textContent = u.off + '% OFF'; rib.hidden = !u.off; }
    var msg = card.querySelector('.dn-stock'), add = card.querySelector('.dn-add'), q = card.querySelector('.dn-qty');
    msg.textContent = stock <= 0 ? I18N.t('card.out') : (stock <= 5 ? I18N.t('card.low', { n: stock }) : '');
    add.classList.toggle('disabled', stock <= 0);
    if (q) q.max = Math.max(stock, 1);
  };

  /* ---------- toast ---------- */
  DN.toast = function (msg, link) {
    var box = document.getElementById('dnToasts');
    if (!box) return;
    var el = document.createElement('div');
    el.className = 'toast align-items-center text-bg-dark border-0';
    el.setAttribute('role', 'status');
    el.innerHTML = '<div class="d-flex"><div class="toast-body">' + esc(msg) + (link ? ' · <a class="text-warning" href="' + link.href + '"' + (link.attr || '') + '>' + esc(link.text) + '</a>' : '') + '</div><button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="' + esc(I18N.t('aria.close')) + '"></button></div>';
    box.appendChild(el);
    var t = new bootstrap.Toast(el, { delay: 2800 });
    el.addEventListener('hidden.bs.toast', function () { el.remove(); });
    t.show();
  };
})();
