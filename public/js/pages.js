/* Dwarkesh Namkeen – page renderers. Runs synchronously BEFORE the template's script.js,
   so Swiper / lightbox / quantity plugins initialise on the rendered markup. */
(function () {
  var t = I18N.t, esc = DN.esc, C = DN.config, page = document.body.getAttribute('data-page');
  var qs = new URLSearchParams(location.search);
  var $ = function (s, r) { return (r || document).querySelector(s); };
  var P = {};

  function ids(list) { return list.map(DN.byId); }
  function slides(list) { return ids(list).map(function (p) { return DN.card(p, 'slide'); }).join(''); }
  function setSlides(sectionId, list) { var w = $('#' + sectionId + ' .swiper-wrapper'); if (w) w.innerHTML = slides(list); }
  function plink(id) { return 'product.html?id=' + id; }
  function fmtDate(d) {
    try { return new Date(d).toLocaleDateString(I18N.lang === 'gu' ? 'gu-IN' : I18N.lang === 'hi' ? 'hi-IN' : 'en-IN', { day: 'numeric', month: 'short', year: 'numeric' }); } catch (e) { return d; }
  }
  function blogCard(b) {
    var ttl = t('post.' + b.id + '.t'), u = 'post.html?id=' + b.id;
    return '<article class="dn-blog-card h-100">' +
      '<a href="' + u + '" class="dn-blog-media"><img ' + DN.pic(b.img) + ' alt="' + esc(ttl) + '" loading="lazy" width="660" height="400"><span class="dn-blog-tag">' + t(b.tag) + '</span></a>' +
      '<div class="dn-blog-body">' +
      '<div class="dn-blog-date"><svg viewBox="0 0 24 24" width="15" height="15" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4.5" width="18" height="16" rx="2"/><path d="M3 9.5h18M8 2.5v4M16 2.5v4"/></svg>' + fmtDate(b.date) + '</div>' +
      '<h3 class="dn-blog-title"><a href="' + u + '">' + esc(ttl) + '</a></h3>' +
      '<p class="dn-blog-excerpt">' + esc(t('post.' + b.id + '.x')) + '</p>' +
      '<a href="' + u + '" class="dn-blog-more">' + t('read.more') + ' <span aria-hidden="true">&rarr;</span></a>' +
      '</div></article>';
  }

  /* ================= HOME ================= */
  P.home = function () {
    // category carousel
    if ($('#dnCatWrap')) $('#dnCatWrap').innerHTML = DN.categories.map(function (c) {
      return '<a href="shop.html?cat=' + c.id + '" class="nav-link swiper-slide text-center"><img ' + DN.pic(c.img) + ' class="rounded-circle" alt="' + esc(t('cat.' + c.id)) + '" width="160" height="160" loading="lazy"><h4 class="fs-6 mt-3 fw-normal category-title">' + t('cat.' + c.id) + '</h4></a>';
    }).join('');
    // best sellers grid
    $('#dnBest').innerHTML = ids(DN.sections.best).map(function (p) { return DN.card(p, 'grid'); }).join('');
    setSlides('featured-products', DN.sections.featured);
    setSlides('popular-products', DN.sections.popular);
    setSlides('latest-products', DN.sections.fresh);
    // blog (first 3)
    $('#dnBlog').innerHTML = DN.blogPosts.slice(0, 3).map(function (b) { return '<div class="col-md-6 col-lg-4 mb-4">' + blogCard(b) + '</div>'; }).join('');
  };

  /* ---- small line icons used by the inner pages ---- */
  var IC = {
    check: '<path d="m5 12.5 4.5 4.5L19 7.5"/>',
    truck: '<path d="M1.5 7h11v9h-11zM12.5 10h4.2l3.3 3.3V16h-7.5z"/><circle cx="5.5" cy="17.5" r="1.8"/><circle cx="16.5" cy="17.5" r="1.8"/>',
    shield: '<path d="M12 3 4.5 6v5.5c0 4.6 3.2 8.3 7.5 9.5 4.3-1.2 7.5-4.9 7.5-9.5V6z"/><path d="m8.8 12 2.3 2.3 4.3-4.6"/>',
    leaf: '<path d="M20.5 3.5C9 3.5 4 9 4 15.5c0 1.4.3 2.6.8 3.6C7 13.5 11 10.5 15.5 9c-4 2.2-7.3 5.6-9.4 10.4 1.1.6 2.4.9 3.9.9 7 0 10.5-6.3 10.5-16.8z"/>',
    cash: '<rect x="2.5" y="6" width="19" height="12" rx="2"/><circle cx="12" cy="12" r="2.6"/><path d="M6 9.5v5M18 9.5v5"/>',
    phone: '<path d="M5 3.5h3.5l1.8 4.5-2.3 1.4a11 11 0 0 0 6.6 6.6l1.4-2.3 4.5 1.8V19a1.5 1.5 0 0 1-1.5 1.5A16.5 16.5 0 0 1 3.5 5 1.5 1.5 0 0 1 5 3.5z"/>',
    mail: '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/>',
    pin: '<path d="M12 21s-7-6.2-7-11.5a7 7 0 0 1 14 0C19 14.8 12 21 12 21z"/><circle cx="12" cy="9.5" r="2.5"/>',
    map: '<path d="M9 4 3.5 6v14L9 18l6 2 5.5-2V4L15 6z"/><path d="M9 4v14M15 6v14"/>',
    trash: '<path d="M4 7h16M9.5 7V4.5h5V7M6 7l1 13h10l1-13"/><path d="M10 11v5.5M14 11v5.5"/>',
    bag: '<path d="M5.5 8h13l-1 12.2a1.5 1.5 0 0 1-1.5 1.3H8a1.5 1.5 0 0 1-1.5-1.3z"/><path d="M8.8 10.5V7a3.2 3.2 0 0 1 6.4 0v3.5"/>',
    heart: '<path d="M12 20.5s-7.5-4.6-9.2-9.4C1.6 7.6 3.8 4.5 7.2 4.5c2 0 3.5 1.1 4.8 2.8 1.3-1.7 2.8-2.8 4.8-2.8 3.4 0 5.6 3.1 4.4 6.6-1.7 4.8-9.2 9.4-9.2 9.4z"/>',
    user: '<circle cx="12" cy="8" r="4.2"/><path d="M3.8 21c.6-4.2 4-6.8 8.2-6.8s7.6 2.6 8.2 6.8"/>',
    box: '<path d="M3.5 7.5 12 3l8.5 4.5v9L12 21l-8.5-4.5z"/><path d="M3.5 7.5 12 12l8.5-4.5M12 12v9"/>',
    tag: '<path d="M3 12V4h8l10 10-8 8z"/><circle cx="7.5" cy="8.5" r="1.4"/>',
    back: '<path d="M15 6l-6 6 6 6"/>',
    next: '<path d="m9 6 6 6-6 6"/>',
    cal: '<rect x="3" y="4.5" width="18" height="16" rx="2"/><path d="M3 9.5h18M8 2.5v4M16 2.5v4"/>',
    doc: '<path d="M6 3h8.5L19 7.5V21H6z"/><path d="M14 3v5h5M9 12h7M9 15.5h7M9 19h4"/>',
    logout: '<path d="M14 4h5a1 1 0 0 1 1 1v14a1 1 0 0 1-1 1h-5M10 16l-4-4 4-4M6 12h10"/>',
    wa: '<path d="M12 2.2A9.8 9.8 0 0 0 3.6 17l-1.4 4.8 5-1.3A9.8 9.8 0 1 0 12 2.2z"/><path d="M8.8 7.5c.3-.5.9-.5 1.2 0l.8 1.8c.1.3 0 .6-.2.8l-.6.6a6.5 6.5 0 0 0 3.3 3.3l.6-.6c.2-.2.5-.3.8-.2l1.8.8c.5.3.5.9 0 1.2-1 .9-2.3 1.2-4 .4a10 10 0 0 1-4.1-4.1c-.8-1.7-.5-3 .4-4z"/>'
  };
  function ic(n, sz, sw) { return '<svg viewBox="0 0 24 24" width="' + (sz || 20) + '" height="' + (sz || 20) + '" fill="none" stroke="currentColor" stroke-width="' + (sw || 1.9) + '" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' + IC[n] + '</svg>'; }
  function thumb(cat) { return (DN.cat(cat) || {}).thumb || 'images/categories/thumbs/' + cat + '.png'; }
  function empty(icon, text, btnHref, btnText) {
    return '<div class="dn-empty"><span class="dn-empty-ic">' + ic(icon, 40, 1.6) + '</span><p>' + text + '</p>' +
      (btnHref ? '<a href="' + btnHref + '" class="dn-btn dn-btn-red">' + btnText + '</a>' : '') + '</div>';
  }
  function sumRows(T) {
    return '<div class="dn-sum-row"><span>' + t('cart.sub') + '</span><strong>' + DN.money(T.subtotal) + '</strong></div>' +
      '<div class="dn-sum-row"><span>' + t('cart.delivery') + '</span><span>' + DN.money(T.delivery) + '</span></div>' +
      '<div class="dn-sum-row dn-sum-total"><span>' + t('cart.total') + '</span><strong>' + DN.money(T.total) + '</strong></div>';
  }
  function stepper(cls) { return '<div class="dn-qty ' + (cls || '') + '"><button type="button" class="dn-dec" aria-label="−">−</button><span class="dn-qty-v"></span><button type="button" class="dn-inc" aria-label="+">+</button></div>'; }
  function trust() {
    return '<ul class="dn-trust">' +
      '<li>' + ic('truck', 22) + '<span>' + t('ben.1') + '</span></li>' +
      '<li>' + ic('cash', 22) + '<span>' + t('pay.cod') + '</span></li>' +
      '<li>' + ic('leaf', 22) + '<span>' + t('ben.3') + '</span></li></ul>';
  }

  /* ================= SHOP ================= */
  P.shop = function () {
    var cat = qs.get('cat') || '', q = (qs.get('q') || '').trim(), offers = qs.get('offers'), sort = qs.get('sort') || '';
    var list = DN.products.slice();
    if (cat) list = list.filter(function (p) { return p.cat === cat; });
    if (offers) list = list.filter(function (p) { return p.offer; });
    if (q) {
      var ql = q.toLowerCase();
      list = list.filter(function (p) {
        return p.n.concat([p.id, t('cat.' + p.cat)]).some(function (s) { return String(s).toLowerCase().indexOf(ql) !== -1; });
      });
    }
    var base = function (p) { return DN.price(p, 1000).sell; };
    if (sort === 'lo') list.sort(function (a, b) { return base(a) - base(b); });
    if (sort === 'hi') list.sort(function (a, b) { return base(b) - base(a); });
    if (sort === 'az') list.sort(function (a, b) { return I18N.pick(a.n).localeCompare(I18N.pick(b.n)); });
    var title = offers ? t('shop.offers') : cat && DN.cat(cat) ? t('cat.' + cat) : t('shop.title');
    if (q) title = t('shop.search', { q: q });
    DN.setTitle(title);
    $('#dnHead').innerHTML = DN.pageHead(title, cat || offers ? [['shop.html', t('nav.shop')]] : []);
    function item(href, active, img, label, n, extra) {
      return '<li><a class="dn-side-link' + (active ? ' active' : '') + (extra || '') + '" href="' + href + '">' + img + '<span>' + label + '</span>' + (n != null ? '<em>' + n + '</em>' : '') + '</a></li>';
    }
    $('#dnSide').innerHTML = '<h3 class="dn-side-title">' + t('nav.cats') + '</h3><ul class="dn-side-list">' +
      item('shop.html', !cat && !offers, '<span class="dn-side-all">' + ic('bag', 18) + '</span>', t('nav.all'), DN.products.length) +
      DN.categories.map(function (c) {
        var n = DN.products.filter(function (p) { return p.cat === c.id; }).length;
        return item('shop.html?cat=' + c.id, cat === c.id, '<img src="' + thumb(c.id) + '" alt="" width="34" height="34" loading="lazy">', t('cat.' + c.id), n);
      }).join('') +
      item('shop.html?offers=1', !!offers, '<span class="dn-side-all dn-side-offer">' + ic('tag', 18) + '</span>', t('nav.offers'), null, ' dn-side-offerlink') + '</ul>';
    $('#dnCount').innerHTML = '<b>' + list.length + '</b> ' + t('shop.results', { n: '' }).trim();
    var sel = $('#dnSort');
    sel.innerHTML = [['', 'sort.def'], ['lo', 'sort.lo'], ['hi', 'sort.hi'], ['az', 'sort.az']].map(function (o) { return '<option value="' + o[0] + '"' + (o[0] === sort ? ' selected' : '') + '>' + t(o[1]) + '</option>'; }).join('');
    sel.addEventListener('change', function () { qs.set('sort', sel.value); location.search = qs.toString(); });
    $('#dnGrid').innerHTML = list.length ? list.map(function (p) { return DN.card(p, 'grid'); }).join('') : '<div class="col-12">' + empty('bag', t('shop.none'), 'shop.html', t('nav.all')) + '</div>';
  };

  /* ================= PRODUCT ================= */
  P.product = function () {
    var p = DN.byId(qs.get('id'));
    var root = $('#dnProduct');
    if (!p) { $('#dnHead').innerHTML = DN.pageHead(t('pd.notfound'), [['shop.html', t('nav.shop')]]); root.innerHTML = empty('bag', t('pd.notfound'), 'shop.html', t('cart.shopmore')); var rp = $('#related-products'); if (rp) rp.remove(); return; }
    var name = I18N.pick(p.n), w = DN.firstWeight(p), gal = DN.gallery(p);
    DN.setTitle(name);
    document.querySelector('meta[property="og:title"]').setAttribute('content', name + ' | ' + t('brand'));
    document.querySelector('meta[name="description"]').setAttribute('content', t('desc.' + p.cat, { n: name }));
    $('#dnHead').innerHTML = DN.pageHead(name, [['shop.html', t('nav.shop')], ['shop.html?cat=' + p.cat, t('cat.' + p.cat)]]);
    var thumbs = gal.map(function (g) { return '<div class="swiper-slide"><img ' + DN.pic(g) + ' alt="' + esc(name) + '" class="thumb-image" width="100" height="100"></div>'; }).join('');
    var large = gal.map(function (g) { return '<div class="swiper-slide"><a href="' + g + '" class="image-link" title="' + esc(name) + '"><img ' + DN.pic(g) + ' alt="' + esc(name) + ' – ' + esc(t('brand')) + '" width="520" height="520"></a></div>'; }).join('');
    var wbtn = DN.pWeights(p).map(function (x) {
      var out = DN.stock(p, x) <= 0;
      return '<input type="radio" class="btn-check dn-pw" name="pw" id="pw' + x + '" value="' + x + '"' + (x === w ? ' checked' : '') + (out ? ' disabled' : '') + '><label class="dn-wbtn" for="pw' + x + '">' + t('w.' + x) + '</label>';
    }).join('');
    var related = DN.products.filter(function (r) { return r.cat === p.cat && r.id !== p.id; });
    related = related.concat(DN.products.filter(function (r) { return r.cat !== p.cat && r.id !== p.id; })).slice(0, 8);
    root.innerHTML =
      '<div class="row g-4 g-xl-5">' +
      '<div class="col-md-6"><div class="dn-pd-gallery">' +
      '<div class="dn-pd-thumbs"><div class="swiper product-thumbnail-slider"><div class="swiper-wrapper">' + thumbs + '</div></div></div>' +
      '<div class="dn-pd-main"><span class="dn-pc-ribbon" id="dnPdRibbon" hidden></span><div class="swiper product-large-slider"><div class="swiper-wrapper">' + large + '</div><div class="swiper-pagination"></div></div></div>' +
      '</div></div>' +
      '<div class="col-md-6" data-id="' + p.id + '" id="dnBuy"><div class="dn-pd-info">' +
      '<a class="dn-pd-cat" href="shop.html?cat=' + p.cat + '"><img src="' + thumb(p.cat) + '" alt="" width="26" height="26">' + t('cat.' + p.cat) + '</a>' +
      '<h1 class="dn-pd-title">' + esc(name) + '</h1>' +
      '<div class="dn-pd-price dn-pc-price" id="dnPrice"></div><div class="dn-pd-per" id="dnPer"></div>' +
      '<p class="dn-pd-desc">' + esc(t('desc.' + p.cat, { n: name })) + '</p>' +
      '<div class="dn-pd-label">' + t('card.weight') + '</div><div class="dn-wbtns">' + wbtn + '</div>' +
      '<div class="dn-pd-label">' + t('card.qty') + '</div>' +
      '<div class="dn-pd-actions"><div class="dn-qty dn-qty-lg"><button type="button" id="dnMinus" aria-label="−">−</button><input type="number" id="dnQty" value="1" min="1" aria-label="' + esc(t('card.qty')) + '"><button type="button" id="dnPlus" aria-label="+">+</button></div>' +
      '<button class="dn-btn dn-btn-red dn-btn-lg" id="dnAddBtn" type="button">' + ic('bag', 20) + '<span>' + t('card.add') + '</span></button>' +
      '<button class="dn-pd-wish dn-wish' + (DN.store.hasWish(p.id) ? ' active' : '') + '" type="button" data-id="' + p.id + '" aria-label="' + esc(t('card.wish')) + '" title="' + esc(t('card.wish')) + '">' + ic('heart', 22) + '</button></div>' +
      '<div class="dn-pd-stock" id="dnStock"></div>' +
      trust() +
      (C.demoPrices ? '<div class="dn-note">' + t('pd.demo') + '</div>' : '') + '</div></div></div>' +
      '<div class="dn-tabs-wrap"><ul class="nav dn-tabs" role="tablist"><li class="nav-item"><button class="nav-link active" data-bs-toggle="tab" data-bs-target="#tabDesc" type="button" role="tab">' + t('pd.desc') + '</button></li>' +
      '<li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#tabIng" type="button" role="tab">' + t('pd.ing') + '</button></li>' +
      '<li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#tabRev" type="button" role="tab">' + t('pd.reviews') + ' (0)</button></li></ul>' +
      '<div class="tab-content dn-tab-body"><div class="tab-pane fade show active" id="tabDesc" role="tabpanel"><p>' + esc(t('desc.' + p.cat, { n: name })) + '</p></div>' +
      '<div class="tab-pane fade" id="tabIng" role="tabpanel"><p>' + esc(t('ing.' + p.cat)) + '</p><p class="small text-muted mb-0">' + t('pd.demo') + '</p></div>' +
      '<div class="tab-pane fade" id="tabRev" role="tabpanel"><p class="mb-0">' + t('pd.noreviews') + '</p></div></div></div>';
    Array.prototype.forEach.call(root.querySelectorAll('.image-link img'), function (im) {
      var sync = function () { im.parentNode.setAttribute('href', im.currentSrc || im.src); };
      im.addEventListener('load', sync); if (im.complete) sync();
    });
    $('#dnRelated').innerHTML = slides(related.map(function (r) { return r.id; }));

    function curW() { var c = root.querySelector('.dn-pw:checked'); return c ? parseInt(c.value, 10) : w; }
    function refresh() {
      var cw = curW(), s = DN.stock(p, cw), u = DN.price(p, cw), rib = $('#dnPdRibbon');
      $('#dnPrice').innerHTML = DN.cardPriceHtml(p, cw);
      $('#dnPer').textContent = t('pd.per', { w: t('w.' + cw) });
      rib.textContent = u.off + '% OFF'; rib.hidden = !u.off;
      $('#dnStock').innerHTML = s <= 0 ? '<span class="is-out">' + t('card.out') + '</span>' : (s <= 5 ? '<span class="is-low">' + t('card.low', { n: s }) + '</span>' : '<span class="is-in">' + ic('check', 16, 2.6) + t('pd.instock') + '</span>');
      $('#dnAddBtn').disabled = s <= 0;
      $('#dnQty').max = Math.max(1, s);
    }
    root.addEventListener('change', function (e) { if (e.target.classList.contains('dn-pw')) refresh(); });
    $('#dnPlus').addEventListener('click', function () { var q = $('#dnQty'); q.value = Math.min((parseInt(q.value, 10) || 1) + 1, DN.stock(p, curW())); });
    $('#dnMinus').addEventListener('click', function () { var q = $('#dnQty'); q.value = Math.max(1, (parseInt(q.value, 10) || 1) - 1); });
    $('#dnAddBtn').addEventListener('click', function () {
      var r = DN.store.add(p.id, curW(), Math.max(1, parseInt($('#dnQty').value, 10) || 1));
      if (r.ok) DN.toast(t('toast.added'), { href: '#', text: t('cart.view'), attr: ' data-bs-toggle="offcanvas" data-bs-target="#offcanvasCart"' });
      else DN.toast(t('toast.stock', { n: r.max }));
    });
    refresh();
  };

  /* ---- pincode checker shared by cart + checkout ---- */
  function pinBox(id, onChange) {
    var el = $('#' + id); if (!el) return;
    el.innerHTML = '<label class="form-label" for="' + id + 'In">' + t('co.pin') + '</label><div class="dn-pin">' + ic('pin', 20) + '<input id="' + id + 'In" inputmode="numeric" maxlength="6" placeholder="' + esc(t('pin.ph')) + '" value="' + esc(DN.store.pin()) + '"><button type="button">' + t('pin.check') + '</button></div><div class="small mt-2" id="' + id + 'Msg" role="status"></div>';
    var inp = $('#' + id + 'In'), msg = $('#' + id + 'Msg');
    function check(save) {
      var v = inp.value.replace(/\D/g, '');
      if (!v) { msg.textContent = ''; return; }
      if (!/^\d{6}$/.test(v)) { msg.className = 'dn-msg is-bad'; msg.textContent = t('pin.invalid'); return; }
      if (save) DN.store.setPin(v);
      if (DN.isServiceable(v)) { msg.className = 'dn-msg is-ok'; msg.textContent = t('pin.ok', { c: DN.deliveryFor(v) }); }
      else { msg.className = 'dn-msg is-bad'; msg.textContent = t('pin.bad'); }
      if (onChange) onChange();
    }
    el.querySelector('button').addEventListener('click', function () { check(true); });
    inp.addEventListener('keydown', function (e) { if (e.key === 'Enter') { e.preventDefault(); check(true); } });
    if (inp.value) check(false);
  }
  function minBar(T) {
    var pct = Math.min(100, Math.round(T.subtotal * 100 / (T.min || 1)));
    return '<div class="dn-minbar' + (T.minOk ? ' is-ok' : '') + '"><div class="dn-minbar-text">' + (T.minOk ? ic('check', 16, 2.6) + t('cart.minok', { min: T.min }) : t('cart.minmsg', { min: T.min, rem: T.remaining })) + '</div>' +
      '<div class="dn-minbar-track"><span style="width:' + pct + '%"></span></div></div>';
  }

  /* ================= CART PAGE ================= */
  P.cart = function () {
    var root = $('#dnCartPage');
    function draw() {
      var T = DN.store.totals();
      if (!T.items.length) { root.innerHTML = empty('bag', t('cart.empty'), 'shop.html', t('cart.shopmore')); return; }
      var rows = T.items.map(function (i) {
        var n = esc(I18N.pick(i.p.n));
        return '<div class="dn-citem" data-id="' + i.p.id + '" data-w="' + i.w + '">' +
          '<a href="' + plink(i.p.id) + '" class="dn-citem-img"><img ' + DN.pic(DN.img(i.p)) + ' alt="' + n + '" width="96" height="96"></a>' +
          '<div class="dn-citem-info"><a href="' + plink(i.p.id) + '" class="dn-citem-name">' + n + '</a><span class="dn-citem-w">' + t('w.' + i.w) + '</span><span class="dn-citem-unit">' + DN.money(i.unit.sell) + ' / ' + t('w.' + i.w) + '</span></div>' +
          stepper() +
          '<strong class="dn-citem-line">' + DN.money(i.line) + '</strong>' +
          '<button type="button" class="dn-citem-del dn-del" aria-label="' + esc(t('cart.remove')) + '" title="' + esc(t('cart.remove')) + '">' + ic('trash', 20) + '</button></div>';
      }).join('');
      root.innerHTML = '<div class="row g-4"><div class="col-lg-8"><div class="dn-panel"><div class="dn-panel-head"><h2 class="dn-panel-title mb-0">' + t('cart.title') + ' <span class="dn-pill">' + T.count + '</span></h2><button type="button" class="dn-link-danger" id="dnClear">' + ic('trash', 16) + t('cart.clear') + '</button></div>' +
        minBar(T) + '<div class="dn-citems">' + rows + '</div>' +
        '<a href="shop.html" class="dn-btn dn-btn-outline mt-3">' + ic('back', 18, 2.2) + t('cart.shopmore') + '</a></div></div>' +
        '<div class="col-lg-4"><div class="dn-panel dn-sticky"><h3 class="dn-panel-title">' + t('co.summary') + '</h3><div id="dnPinBox" class="mb-3"></div>' +
        '<div class="dn-sum">' + sumRows(T) + '</div>' +
        '<a href="checkout.html" class="dn-btn dn-btn-red dn-btn-lg w-100 mt-3' + (T.minOk ? '' : ' disabled') + '"' + (T.minOk ? '' : ' aria-disabled="true" tabindex="-1"') + '>' + t('cart.checkout') + ic('next', 18, 2.4) + '</a>' +
        trust() + '</div></div></div>';
      pinBox('dnPinBox', null);
      root.querySelector('#dnClear').addEventListener('click', function () { DN.store.clear(); });
      Array.prototype.forEach.call(root.querySelectorAll('.dn-citem'), function (tr) {
        var id = tr.getAttribute('data-id'), w = parseInt(tr.getAttribute('data-w'), 10);
        var cur = function () { return DN.store.cart().filter(function (i) { return i.id === id && i.w === w; })[0]; };
        tr.querySelector('.dn-qty-v').textContent = cur().q;
        tr.querySelector('.dn-del').addEventListener('click', function () { DN.store.remove(id, w); });
        tr.querySelector('.dn-inc').addEventListener('click', function (e) { e.stopPropagation(); var r = DN.store.setQty(id, w, cur().q + 1); if (!r.ok) DN.toast(t('toast.stock', { n: r.max })); });
        tr.querySelector('.dn-dec').addEventListener('click', function (e) { e.stopPropagation(); DN.store.setQty(id, w, cur().q - 1); });
      });
    }
    document.addEventListener('dn:cart', draw);
    draw();
  };

  /* ================= CHECKOUT ================= */
  P.checkout = function () {
    var root = $('#dnCheckout');
    var T0 = DN.store.totals();
    if (!T0.items.length) { root.innerHTML = empty('bag', t('co.empty'), 'shop.html', t('cart.shopmore')); return; }
    var user = DN.store.user() || {};
    function fld(col, id, label, input, err) { return '<div class="' + col + '"><label class="form-label" for="' + id + '">' + label + '</label>' + input + (err ? '<div class="invalid-feedback">' + err + '</div>' : '') + '</div>'; }
    function payOpt(id, val, icon, label, on) {
      return '<label class="dn-payopt' + (on ? '' : ' is-off') + '" for="' + id + '"><input type="radio" name="pay" id="' + id + '" value="' + val + '"' + (on ? ' checked' : ' disabled') + '><span class="dn-payopt-ic">' + ic(icon, 22) + '</span><span class="dn-payopt-txt">' + label + (on ? '' : '<small>' + t('soon') + '</small>') + '</span><span class="dn-payopt-dot"></span></label>';
    }
    root.innerHTML = '<form id="dnCoForm" novalidate class="row g-4"><div class="col-lg-7">' +
      '<div class="dn-panel dn-form"><h3 class="dn-panel-title"><span class="dn-step">1</span>' + t('co.details') + '</h3><div class="row g-3">' +
      fld('col-md-6', 'coName', t('co.name'), '<input class="form-control" id="coName" name="name" value="' + esc(user.name || '') + '" autocomplete="name" required>', t('co.err.name')) +
      fld('col-md-6', 'coPhone', t('co.phone'), '<input class="form-control" id="coPhone" name="phone" inputmode="numeric" maxlength="10" autocomplete="tel" required>', t('co.err.phone')) +
      fld('col-12', 'coEmail', t('co.email'), '<input class="form-control" id="coEmail" name="email" type="email" value="' + esc(user.email || '') + '" autocomplete="email">', t('co.err.email')) +
      fld('col-12', 'coAddr', t('co.address'), '<textarea class="form-control" id="coAddr" name="address" rows="3" autocomplete="street-address" required></textarea>', t('co.err.addr')) +
      '<div class="col-md-6" id="coPin"></div>' +
      fld('col-md-6', 'coCity', t('co.city'), '<input class="form-control" id="coCity" value="' + (C.serviceCity === 'Surat' ? { gu: 'સુરત', en: 'Surat', hi: 'सूरत' }[I18N.lang] : C.serviceCity) + '" readonly>') +
      fld('col-12', 'coNote', t('co.note'), '<textarea class="form-control" id="coNote" name="note" rows="2"></textarea>') + '</div></div>' +
      '<div class="dn-panel mt-4"><h3 class="dn-panel-title"><span class="dn-step">2</span>' + t('co.payment') + '</h3><div class="dn-payopts">' +
      payOpt('payCod', 'cod', 'cash', t('pay.cod'), true) + payOpt('payUpi', 'upi', 'phone', t('pay.upi'), false) + payOpt('payCard', 'card', 'shield', t('pay.card'), false) +
      '</div><div class="small text-muted mt-2">' + t('pay.soon') + '</div></div></div>' +
      '<div class="col-lg-5"><div class="dn-panel dn-sticky"><h3 class="dn-panel-title"><span class="dn-step">3</span>' + t('co.summary') + '</h3><div id="coSum"></div>' +
      '<div id="coAlert" role="alert"></div><button class="dn-btn dn-btn-red dn-btn-lg w-100 mt-3" id="coBtn" type="submit">' + ic('check', 20, 2.4) + t('co.place') + '</button>' +
      '<p class="dn-note mt-3 mb-0">' + t('co.demo') + '</p></div></div></form>';
    var form = $('#dnCoForm');
    function sum() {
      var T = DN.store.totals();
      if (!T.items.length) { location.reload(); return; }
      var bad = T.serviceable === false || T.serviceable === null || !T.minOk, msg = '';
      if (!T.minOk) msg += '<div class="dn-msg-box is-warn">' + t('cart.minmsg', { min: T.min, rem: T.remaining }) + '</div>';
      if (T.serviceable === false) msg += '<div class="dn-msg-box is-bad">' + t('pin.bad') + '</div>';
      if (T.serviceable === null) msg += '<div class="dn-msg-box is-info">' + t('pin.invalid') + '</div>';
      $('#coSum').innerHTML = '<div class="dn-co-items">' + T.items.map(function (i) {
        var n = esc(I18N.pick(i.p.n));
        return '<div class="dn-co-item"><img ' + DN.pic(DN.img(i.p)) + ' alt="" width="54" height="54"><span class="dn-co-q">' + i.q + '</span><div><strong>' + n + '</strong><small>' + t('w.' + i.w) + '</small></div><span>' + DN.money(i.line) + '</span></div>';
      }).join('') + '</div><div class="dn-sum">' + sumRows(T) + '</div>';
      $('#coAlert').innerHTML = msg; $('#coBtn').disabled = bad;
    }
    pinBox('coPin', sum);
    document.addEventListener('dn:cart', sum);
    sum();
    form.addEventListener('submit', function (e) {
      e.preventDefault();
      var T = DN.store.totals(), ok = true, f = form.elements;
      function mark(el, good) { el.classList.toggle('is-invalid', !good); if (!good) ok = false; }
      mark(f.name, f.name.value.trim().length > 1);
      mark(f.phone, /^[6-9]\d{9}$/.test(f.phone.value.trim()));
      mark(f.address, f.address.value.trim().length > 5);
      mark(f.email, !f.email.value || /^[^@\s]+@[^@\s]+\.[^@\s]+$/.test(f.email.value));
      if (!ok || !T.minOk || !T.serviceable) return;
      var order = { id: 'DN' + Date.now().toString().slice(-8), date: new Date().toISOString(), name: f.name.value.trim(), phone: f.phone.value.trim(), email: f.email.value.trim(), address: f.address.value.trim(), pin: T.pin, note: f.note.value.trim(), pay: 'cod',
        items: T.items.map(function (i) { return { id: i.p.id, w: i.w, q: i.q, price: i.unit.sell }; }), subtotal: T.subtotal, delivery: T.delivery, total: T.total };
      DN.store.addOrder(order); DN.store.setUser(Object.assign({}, user, { name: order.name, email: order.email || user.email }));
      DN.store.clear(); location.href = 'thank-you.html';
    });
  };

  /* ================= THANK YOU ================= */
  P.thanks = function () {
    var o = DN.store.lastOrder(), root = $('#dnThanks');
    if (!o) { root.innerHTML = empty('box', t('ty.none'), 'index.html', t('back.home')); return; }
    root.innerHTML = '<div class="dn-ty"><div class="dn-ty-check">' + ic('check', 46, 2.6) + '</div><h2 class="dn-ty-title">' + t('ty.title') + '</h2>' +
      '<p class="dn-ty-id">' + t('ty.id') + ': <strong>' + esc(o.id) + '</strong></p><p class="small text-muted">' + t('ty.demo') + '</p>' +
      '<div class="dn-panel text-start mt-4"><div class="dn-co-items">' + o.items.map(function (i) { var p = DN.byId(i.id); return p ? '<div class="dn-co-item"><img ' + DN.pic(DN.img(p)) + ' alt="" width="54" height="54"><span class="dn-co-q">' + i.q + '</span><div><strong>' + esc(I18N.pick(p.n)) + '</strong><small>' + t('w.' + i.w) + '</small></div><span>' + DN.money(i.price * i.q) + '</span></div>' : ''; }).join('') + '</div>' +
      '<div class="dn-sum"><div class="dn-sum-row"><span>' + t('cart.delivery') + '</span><span>' + DN.money(o.delivery) + '</span></div><div class="dn-sum-row dn-sum-total"><span>' + t('cart.total') + '</span><strong>' + DN.money(o.total) + '</strong></div></div>' +
      '<div class="dn-ty-addr">' + ic('pin', 20) + '<div><strong>' + t('ty.to') + '</strong><br>' + esc(o.name) + ', ' + esc(o.phone) + '<br>' + esc(o.address) + ' – ' + esc(o.pin) + '</div></div>' +
      '<div class="dn-ty-pay">' + ic('cash', 20) + t('pay.cod') + '</div></div>' +
      '<div class="d-flex flex-wrap justify-content-center gap-3 mt-4"><a href="shop.html" class="dn-btn dn-btn-red">' + t('cart.shopmore') + '</a><a href="account.html" class="dn-btn dn-btn-outline">' + t('acc.orders') + '</a></div></div>';
  };

  /* ================= BLOG ================= */
  P.blog = function () {
    $('#dnBlogList').innerHTML = DN.blogPosts.map(function (b) { return '<div class="col-md-6 col-lg-4 mb-4">' + blogCard(b) + '</div>'; }).join('');
  };
  P.post = function () {
    var b = DN.blogPosts.filter(function (x) { return x.id === qs.get('id'); })[0], root = $('#dnPost');
    if (!b) { $('#dnHead').innerHTML = DN.pageHead(t('blog.notfound'), [['blog.html', t('nav.blog')]]); root.innerHTML = empty('doc', t('blog.notfound'), 'blog.html', t('nav.blog')); return; }
    var title = t('post.' + b.id + '.t');
    DN.setTitle(title);
    document.querySelector('meta[property="og:title"]').setAttribute('content', title + ' | ' + t('brand'));
    document.querySelector('meta[name="description"]').setAttribute('content', t('post.' + b.id + '.x'));
    $('#dnHead').innerHTML = DN.pageHead(title, [['blog.html', t('nav.blog')]]);
    root.innerHTML = '<article class="dn-post"><div class="dn-post-img"><img ' + DN.pic(b.img) + ' alt="' + esc(title) + '" width="660" height="400"></div>' +
      '<div class="dn-post-meta"><span>' + ic('cal', 16) + fmtDate(b.date) + '</span><span class="dn-blog-tag">' + t(b.tag) + '</span></div>' +
      '<h1 class="dn-post-title">' + esc(title) + '</h1><p class="dn-post-lead">' + esc(t('post.' + b.id + '.x')) + '</p>' +
      t('post.' + b.id + '.b').split('|').map(function (x) { return '<p>' + esc(x) + '</p>'; }).join('') +
      '<div class="d-flex flex-wrap gap-3 mt-4"><a href="blog.html" class="dn-btn dn-btn-outline">' + ic('back', 18, 2.2) + t('nav.blog') + '</a><a href="shop.html" class="dn-btn dn-btn-red">' + t('shop.now') + '</a></div></article>';
    $('#dnMorePosts').innerHTML = DN.blogPosts.filter(function (x) { return x.id !== b.id; }).slice(0, 3).map(function (x) { return '<div class="col-md-6 col-lg-4 mb-4">' + blogCard(x) + '</div>'; }).join('');
  };

  /* ================= ABOUT / CONTACT / POLICY / ACCOUNT / 404 ================= */
  P.about = function () {
    $('#dnVals').innerHTML = [[5, 'about.v1'], [3, 'about.v2'], [2, 'about.v3'], [1, 'about.v4']].map(function (v) {
      return '<div class="col"><div class="dn-val"><img src="images/benefits/icon-' + v[0] + '.png" alt="" width="318" height="198" loading="lazy"><h3>' + t(v[1]) + '</h3></div></div>';
    }).join('');
  };
  P.contact = function () {
    var f = $('#dnContactForm');
    function row(icon, label, val) { return '<li><span class="dn-ci-ic">' + ic(icon, 22) + '</span><div><small>' + label + '</small><div>' + val + '</div></div></li>'; }
    $('#dnContactInfo').innerHTML = '<ul class="dn-ci">' +
      row('phone', t('ft.phone'), C.phone ? '<a href="tel:' + esc(C.phone.replace(/[^+\d]/g, '')) + '">' + esc(C.phone) + '</a>' : '<span class="text-muted">' + t('soon') + '</span>') +
      row('mail', t('ft.email'), C.email ? '<a href="mailto:' + esc(C.email) + '">' + esc(C.email) + '</a>' : '<span class="text-muted">' + t('soon') + '</span>') +
      row('pin', t('ft.address'), C.address ? esc(C.address) : '<span class="text-muted">' + t('soon') + '</span>') +
      row('map', t('ct.area'), t('ft.city').replace(/^[^:：]*[:：]\s*/, '')) + '</ul>' + DN.waButton('Hello Dwarkesh Namkeen', 'dn-btn dn-btn-green mt-2');
    var faq = $('#dnFaq');
    if (faq) faq.innerHTML = [1, 2, 3, 4, 5].map(function (n) {
      return '<div class="accordion-item"><h4 class="accordion-header"><button class="accordion-button' + (n > 1 ? ' collapsed' : '') + '" type="button" data-bs-toggle="collapse" data-bs-target="#faq' + n + '" aria-expanded="' + (n === 1) + '">' + t('faq.q' + n, { min: C.minOrder }) + '</button></h4>' +
        '<div id="faq' + n + '" class="accordion-collapse collapse' + (n === 1 ? ' show' : '') + '" data-bs-parent="#dnFaq"><div class="accordion-body">' + t('faq.a' + n, { min: C.minOrder }) + '</div></div></div>';
    }).join('');
    f.addEventListener('submit', function (e) {
      e.preventDefault();
      if (!f.checkValidity()) { f.classList.add('was-validated'); return; }
      var body = f.elements.msg.value + '\n\n' + f.elements.name.value + ' ' + f.elements.email.value;
      if (C.email) { location.href = 'mailto:' + C.email + '?subject=' + encodeURIComponent(t('brand')) + '&body=' + encodeURIComponent(body); return; }
      $('#dnContactMsg').innerHTML = '<div class="dn-msg-box is-ok mt-3">' + t('ct.sent') + '</div>'; f.reset(); f.classList.remove('was-validated');
    });
  };
  P.policy = function () {
    var k = document.body.getAttribute('data-policy');
    var all = [['privacy', 'privacy-policy.html', 'shield'], ['terms', 'terms-conditions.html', 'doc'], ['shipping', 'shipping-policy.html', 'truck'], ['refund', 'refund-policy.html', 'cash']];
    DN.setTitle(t('pol.' + k));
    $('#dnHead').innerHTML = DN.pageHead(t('pol.' + k), []);
    $('#dnPolicyNav').innerHTML = '<h3 class="dn-side-title">' + t('ft.policies') + '</h3><ul class="dn-side-list">' + all.map(function (x) {
      return '<li><a class="dn-side-link' + (x[0] === k ? ' active' : '') + '" href="' + x[1] + '"><span class="dn-side-all">' + ic(x[2], 18) + '</span><span>' + t('pol.' + x[0]) + '</span></a></li>';
    }).join('') + '</ul>';
    $('#dnPolicy').innerHTML = '<h2 class="dn-panel-title">' + t('pol.' + k) + '</h2><div class="dn-note mb-4">' + t('pol.draft') + '</div><ul class="dn-checklist">' +
      t('pol.' + k + '.b', { min: C.minOrder }).split('|').map(function (x) { return '<li>' + ic('check', 18, 2.6) + '<span>' + esc(x) + '</span></li>'; }).join('') + '</ul>' +
      '<div class="dn-policy-help">' + ic('phone', 22) + '<span>' + t('ct.sub') + '</span><a href="contact.html" class="dn-btn dn-btn-red">' + t('ct.title') + '</a></div>';
  };
  P.account = function () {
    var root = $('#dnAccount');
    function wishHtml() {
      var w = DN.store.wish();
      return w.length ? '<div class="product-grid row row-cols-2 row-cols-md-3 row-cols-xl-4 g-3 g-md-4">' + w.map(function (id) { return DN.card(DN.byId(id), 'grid'); }).join('') + '</div>' : empty('heart', t('acc.nowish'), 'shop.html', t('cart.shopmore'));
    }
    function ordersHtml() {
      var o = DN.store.orders();
      return o.length ? o.map(function (x) {
        return '<div class="dn-order"><div class="dn-order-head"><strong>#' + esc(x.id) + '</strong><span>' + ic('cal', 16) + fmtDate(x.date) + '</span></div><div class="dn-order-items">' + x.items.map(function (i) { var p = DN.byId(i.id); return p ? esc(I18N.pick(p.n)) + ' (' + t('w.' + i.w) + ') × ' + i.q : ''; }).join(', ') + '</div><div class="dn-order-foot"><strong>' + DN.money(x.total) + '</strong><span class="dn-pill">' + t('pay.cod') + '</span></div></div>';
      }).join('') : empty('box', t('acc.noorders'), 'shop.html', t('cart.shopmore'));
    }
    function draw() {
      var u = DN.store.user(), auth;
      if (u && u.loggedIn) auth = '<div class="dn-panel dn-acc-hello"><span class="dn-acc-av">' + esc((u.name || u.email || '?').charAt(0).toUpperCase()) + '</span><div><h2 class="dn-panel-title mb-0">' + t('acc.hello', { n: esc(u.name || u.email || '') }) + '</h2><small class="text-muted">' + esc(u.email || '') + '</small></div><button class="dn-btn dn-btn-outline ms-auto" id="dnLogout">' + ic('logout', 18) + t('acc.logout') + '</button></div>';
      else {
        var mail = t('co.email').replace(/\s*\(.*\)/, '');
        auth = '<div class="row g-4 align-items-stretch"><div class="col-lg-5 d-none d-lg-block"><div class="dn-acc-art"><img src="images/promo-2.jpg" alt="" loading="lazy"><div><h3>' + t('brand') + '</h3><p>' + t('ft.aboutText') + '</p></div></div></div>' +
          '<div class="col-lg-7"><div class="dn-panel dn-form h-100"><ul class="nav dn-tabs dn-tabs-pill" role="tablist"><li class="nav-item"><button class="nav-link active" data-bs-toggle="tab" data-bs-target="#tabLogin" type="button">' + ic('user', 18) + t('acc.login') + '</button></li><li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#tabReg" type="button">' + t('acc.register') + '</button></li></ul>' +
          '<div class="tab-content pt-4"><div class="tab-pane fade show active" id="tabLogin"><form class="dn-auth" data-mode="login" novalidate><div class="mb-3"><label class="form-label">' + mail + '</label><input class="form-control" name="email" type="email" required autocomplete="email"></div><div class="mb-4"><label class="form-label">' + t('acc.password') + '</label><input class="form-control" name="pw" type="password" required autocomplete="current-password"></div><button class="dn-btn dn-btn-red dn-btn-lg w-100" type="submit">' + t('acc.login') + '</button></form></div>' +
          '<div class="tab-pane fade" id="tabReg"><form class="dn-auth" data-mode="reg" novalidate><div class="mb-3"><label class="form-label">' + t('co.name') + '</label><input class="form-control" name="name" required autocomplete="name"></div><div class="mb-3"><label class="form-label">' + mail + '</label><input class="form-control" name="email" type="email" required autocomplete="email"></div><div class="mb-4"><label class="form-label">' + t('acc.password') + '</label><input class="form-control" name="pw" type="password" required autocomplete="new-password"></div><button class="dn-btn dn-btn-red dn-btn-lg w-100" type="submit">' + t('acc.register') + '</button></form></div></div>' +
          '<div class="dn-note mt-3 mb-0" id="dnAuthMsg">' + t('acc.demo') + '</div></div></div></div>';
      }
      root.innerHTML = auth +
        '<div class="dn-panel mt-4"><h3 class="dn-panel-title" id="wishlist">' + ic('heart', 22) + t('acc.wishlist') + '</h3>' + wishHtml() + '</div>' +
        '<div class="dn-panel mt-4"><h3 class="dn-panel-title">' + ic('box', 22) + t('acc.orders') + '</h3>' + ordersHtml() + '</div>';
      var lo = $('#dnLogout'); if (lo) lo.addEventListener('click', function () { var x = DN.store.user() || {}; x.loggedIn = false; DN.store.setUser(x); draw(); });
      Array.prototype.forEach.call(root.querySelectorAll('.dn-auth'), function (fm) {
        fm.addEventListener('submit', function (e) {
          e.preventDefault();
          var em = fm.elements.email.value.trim(), pw = fm.elements.pw.value, nm = fm.elements.name ? fm.elements.name.value.trim() : '';
          if (!em || !pw || (fm.dataset.mode === 'reg' && !nm)) { $('#dnAuthMsg').className = 'dn-msg-box is-bad mt-3 mb-0'; $('#dnAuthMsg').textContent = t('acc.fill'); return; }
          var old = DN.store.user() || {};
          DN.store.setUser({ name: nm || old.name || em.split('@')[0], email: em, loggedIn: true }); draw();
        });
      });
      if (location.hash === '#wishlist') { var wl = $('#wishlist'); if (wl) wl.scrollIntoView(); }
    }
    draw();
    document.addEventListener('dn:wish', function () { if (!document.activeElement || !document.activeElement.closest('form')) draw(); });
  };
  P.notfound = function () {};

  if (P[page]) P[page]();
  var hk = document.body.getAttribute('data-head'), hd = $('#dnHead');
  if (hk && hd && !hd.innerHTML) hd.innerHTML = DN.pageHead(t(hk), []);
  /* static pages: translate data-i18n markers */
  I18N.apply(document);
  var key = document.body.getAttribute('data-title');
  if (key) DN.setTitle(t(key));
})();
