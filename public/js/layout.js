/* Dwarkesh Namkeen – shared layout (preloader, top bar, header, nav, drawers, footer).
   One source for every page, so header/footer stay identical everywhere.
   Uses the original template's markup + classes. */
(function () {
  var t = I18N.t, esc = DN.esc, C = DN.config;
  var page = document.body.getAttribute('data-page') || '';
  var qs = new URLSearchParams(location.search);

  /* ---------- extra Namkeen category icons (added to the template's icon sprite) ---------- */
  var S = 'fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"';
  var ICONS = {
    'dn-sev': '<path d="M3 7c3-3 4 3 7 0s4 3 7 0 3 1 4 0M3 12c3-3 4 3 7 0s4 3 7 0 3 1 4 0M3 17c3-3 4 3 7 0s4 3 7 0 3 1 4 0"/>',
    'dn-gathiya': '<rect x="3" y="5" width="18" height="3.5" rx="1.75"/><rect x="3" y="10.5" width="14" height="3.5" rx="1.75"/><rect x="6" y="16" width="15" height="3.5" rx="1.75"/>',
    'dn-chevdo': '<circle cx="7" cy="8" r="2.2"/><circle cx="16" cy="7" r="2.2"/><circle cx="11" cy="14" r="2.2"/><circle cx="18" cy="16" r="2.2"/><circle cx="6" cy="18" r="1.6"/>',
    'dn-mix': '<path d="M3 11h18a9 7 0 0 1-18 0z"/><path d="M7 11c0-3 2-4 3-4s1 1 2 1 2-1 3-1 2 1 2 4"/>',
    'dn-farsan': '<ellipse cx="12" cy="17" rx="9" ry="3"/><path d="M12 4l3 4-3 4-3-4z"/><path d="M5.5 9l2 2.5-2 2.5-2-2.5zM18.5 9l2 2.5-2 2.5-2-2.5z"/>',
    'dn-chakri': '<circle cx="12" cy="12" r="9"/><circle cx="12" cy="12" r="5.5"/><circle cx="12" cy="12" r="1.8"/>',
    'dn-khakhra': '<circle cx="12" cy="12" r="9"/><circle cx="9" cy="9" r=".8"/><circle cx="15" cy="10" r=".8"/><circle cx="12" cy="15" r=".8"/><circle cx="8" cy="14" r=".8"/><circle cx="16" cy="15" r=".8"/>',
    'dn-papad': '<ellipse cx="12" cy="12" rx="9" ry="6"/><path d="M5 12c3 2 11 2 14 0"/>',
    'dn-mithai': '<path d="M12 3l9 9-9 9-9-9z"/><path d="M12 8l4 4-4 4-4-4z"/>',
    'dn-dryfruits': '<path d="M12 3c4 3 6 8 4 13-1 3-3 5-4 5s-3-2-4-5c-2-5 0-10 4-13z"/><path d="M12 7v10"/>',
    'dn-wafers': '<path d="M4 14c0-5 4-9 9-9s7 3 7 6-3 8-9 8-7-2-7-5z"/><path d="M8 13c2-3 5-3 8-1"/>',
    'dn-giftpack': '<rect x="3" y="9" width="18" height="12" rx="1"/><rect x="2" y="6" width="20" height="3.5" rx="1"/><path d="M12 6v15M12 6c-3-4-6-2-4 0M12 6c3-4 6-2 4 0"/>'
  };
  var custom = Object.keys(ICONS).map(function (k) { return '<symbol id="' + k + '" viewBox="0 0 24 24" ' + S + '>' + ICONS[k] + '</symbol>'; }).join('');
  var sprite = '<svg xmlns="http://www.w3.org/2000/svg" style="display:none">' + window.DN_SPRITE.replace(/<\/defs>\s*$/, custom + '</defs>') + '</svg>';

  function icon(id, s) { return '<svg width="' + (s || 24) + '" height="' + (s || 24) + '" viewBox="0 0 24 24"><use xlink:href="#' + id + '"></use></svg>'; }
  function cname(c) { return t('cat.' + c.id); }
  function curl(id) { return 'shop.html?cat=' + id; }

  /* ---------- offcanvas: cart ---------- */
  var cartDrawer =
    '<div class="offcanvas offcanvas-end" data-bs-scroll="true" tabindex="-1" id="offcanvasCart" aria-labelledby="cartTitle">' +
    '<div class="offcanvas-header justify-content-between"><h4 class="mb-0 fs-5 text-primary" id="cartTitle">' + t('cart.title') + ' <span class="badge bg-primary rounded-pill dn-cart-count">0</span></h4>' +
    '<button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="' + esc(t('aria.close')) + '"></button></div>' +
    '<div class="offcanvas-body d-flex flex-column"><div id="dnCartBody" class="flex-grow-1"></div><div id="dnCartFoot"></div></div></div>';

  /* ---------- offcanvas: category menu (collapse kept from the template) ---------- */
  function menuItem(c, active) {
    return '<li class="nav-item border-dashed' + (active ? ' active' : '') + '"><a href="' + curl(c.id) + '" class="nav-link d-flex align-items-center gap-3 text-dark p-2">' + icon(c.icon) + '<span>' + cname(c) + '</span></a></li>';
  }
  function cats(ids) { return ids.map(function (id) { return DN.cat(id); }); }
  var navDrawer =
    '<div class="offcanvas offcanvas-start" tabindex="-1" id="offcanvasNavbar" aria-labelledby="menuTitle">' +
    '<div class="offcanvas-header justify-content-between"><h4 class="fw-normal text-uppercase fs-6" id="menuTitle">' + t('nav.menu') + '</h4>' +
    '<button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="' + esc(t('aria.close')) + '"></button></div>' +
    '<div class="offcanvas-body"><ul class="navbar-nav justify-content-end menu-list list-unstyled d-flex gap-md-3 mb-0">' +
    '<li class="nav-item border-dashed"><a href="index.html" class="nav-link d-flex align-items-center gap-3 text-dark p-2">' + icon('category') + '<span>' + t('nav.home') + '</span></a></li>' +
    [['about.html', 'nav.about', 'quality'], ['shop.html', 'nav.shop', 'shopping-bag'], ['blog.html', 'nav.blog', 'calendar'], ['contact.html', 'nav.contact', 'link'], ['account.html', 'nav.account', 'user']].map(function (x) {
      return '<li class="nav-item border-dashed' + (page === x[0].replace('.html', '') ? ' active' : '') + '"><a href="' + x[0] + '" class="nav-link d-flex align-items-center gap-3 text-dark p-2 fw-bold">' + icon(x[2]) + '<span>' + t(x[1]) + '</span></a></li>';
    }).join('') +
    cats(['sev', 'gathiya', 'chevdo', 'mix', 'farsan', 'chakri']).map(function (c) { return menuItem(c, qs.get('cat') === c.id); }).join('') +
    '<li class="nav-item border-dashed"><button class="btn btn-toggle dropdown-toggle position-relative w-100 d-flex justify-content-between align-items-center text-dark p-2" data-bs-toggle="collapse" data-bs-target="#more-collapse" aria-expanded="false"><span class="d-flex align-items-center gap-3">' + icon('dn-khakhra') + '<span>' + t('nav.more') + '</span></span></button>' +
    '<div class="collapse" id="more-collapse"><ul class="btn-toggle-nav list-unstyled fw-normal pb-1 small ps-4">' +
    cats(['khakhra', 'papad', 'wafers']).map(function (c) { return '<li><a href="' + curl(c.id) + '" class="nav-link d-flex align-items-center gap-2 text-dark p-2">' + icon(c.icon, 20) + cname(c) + '</a></li>'; }).join('') + '</ul></div></li>' +
    cats(['mithai', 'dryfruits', 'giftpack']).map(function (c) { return menuItem(c, qs.get('cat') === c.id); }).join('') +
    '<li class="nav-item border-dashed"><a href="shop.html?offers=1" class="nav-link d-flex align-items-center gap-3 text-dark p-2">' + icon('savings') + '<span>' + t('nav.offers') + '</span></a></li>' +
    '</ul><div class="mt-4 dn-lang-wrap">' + langSwitch() + '</div></div></div>';

  function langSwitch() {
    var names = { gu: 'ગુજરાતી', en: 'English', hi: 'Hindi' };
    return '<div class="btn-group btn-group-sm dn-lang" role="group" aria-label="' + esc(t('lang.label')) + '">' +
      I18N.langs.map(function (l) { return '<button type="button" class="btn ' + (l === I18N.lang ? 'btn-light active' : 'btn-outline-light') + '" data-lang="' + l + '" lang="' + l + '">' + names[l] + '</button>'; }).join('') + '</div>';
  }

  /* ---------- top bar + header + category nav ---------- */
  /* modern line icons used in the top bar / header */
  var HI = {
    truck: '<path d="M1.5 7h11v9h-11zM12.5 10h4.2l3.3 3.3V16h-7.5z"/><circle cx="5.5" cy="17.5" r="1.8"/><circle cx="16.5" cy="17.5" r="1.8"/>',
    cart: '<path d="M2.5 3.5h2.6l2.4 11.2a1.6 1.6 0 0 0 1.6 1.3h8.6a1.6 1.6 0 0 0 1.6-1.2l1.9-7.3H6.1"/><circle cx="9.5" cy="20" r="1.4"/><circle cx="17.5" cy="20" r="1.4"/>',
    leaf: '<path d="M20.5 3.5C9 3.5 4 9 4 15.5c0 1.4.3 2.6.8 3.6C7 13.5 11 10.5 15.5 9c-4 2.2-7.3 5.6-9.4 10.4 1.1.6 2.4.9 3.9.9 7 0 10.5-6.3 10.5-16.8z"/>',
    user: '<circle cx="12" cy="8" r="4.2"/><path d="M3.8 21c.6-4.2 4-6.8 8.2-6.8s7.6 2.6 8.2 6.8"/>',
    bookmark: '<path d="M6.5 3h11a1.5 1.5 0 0 1 1.5 1.5V21l-7-4.6L5 21V4.5A1.5 1.5 0 0 1 6.5 3z"/>',
    home: '<path d="M3 10.6 12 3l9 7.6V20a1 1 0 0 1-1 1h-5.2v-6.2H9.2V21H4a1 1 0 0 1-1-1z"/>',
    search: '<circle cx="10.8" cy="10.8" r="6.8"/><path d="m16 16 4.8 4.8"/>',
    chev: '<path d="m6 9 6 6 6-6"/>',
    menu: '<path d="M4 6.5h16M4 12h16M4 17.5h16"/>',
    heart: '<path d="M12 20.5s-7.5-4.6-9.2-9.4C1.6 7.6 3.8 4.5 7.2 4.5c2 0 3.5 1.1 4.8 2.8 1.3-1.7 2.8-2.8 4.8-2.8 3.4 0 5.6 3.1 4.4 6.6-1.7 4.8-9.2 9.4-9.2 9.4z"/>',
    bag: '<path d="M5.5 8h13l-1 12.2a1.5 1.5 0 0 1-1.5 1.3H8a1.5 1.5 0 0 1-1.5-1.3z"/><path d="M8.8 10.5V7a3.2 3.2 0 0 1 6.4 0v3.5"/>'
  };
  function navLink(href, pg, key) { return '<a href="' + href + '" class="dn-hnav-link' + (page === pg ? ' active' : '') + '"><span>' + t(key) + '</span></a>'; }
  function hi(n, sz, sw) { return '<svg viewBox="0 0 24 24" width="' + (sz || 24) + '" height="' + (sz || 24) + '" fill="none" stroke="currentColor" stroke-width="' + (sw || 1.8) + '" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' + HI[n] + '</svg>'; }

  var phoneItem = C.phone ? '<li class="d-none d-xxl-flex"><a href="tel:' + esc(C.phone.replace(/[^+\d]/g, '')) + '">' + t('top.call') + ': ' + esc(C.phone) + '</a></li>' : '';
  var topbar =
    '<div class="dn-topbar"><div class="dn-topbar-in">' +
    '<ul class="dn-top-list">' +
    '<li><span class="dn-top-ic dn-top-truck">' + hi('truck', 26, 1.7) + '</span>' + t('top.delivery') + '</li>' +
    '<li class="d-none d-md-flex"><span class="dn-top-ic">' + hi('cart', 24, 1.7) + '</span><b class="dn-top-hl">' + t('top.min', { min: C.minOrder }) + '</b></li>' +
    '<li class="d-none d-lg-flex"><span class="dn-top-ic dn-top-leaf">' + hi('leaf', 22, 1.5) + '</span>' + t('top.fresh') + '</li>' + phoneItem +
    '</ul>' +
    '<div class="dn-top-lang">' + langSwitch() + '</div></div></div>';

  var catOpts = DN.categories.map(function (c) { return '<option value="' + c.id + '"' + (qs.get('cat') === c.id ? ' selected' : '') + '>' + cname(c) + '</option>'; }).join('');
  var header =
    '<header class="dn-header"><div class="dn-header-in">' +
    '<a href="index.html" class="dn-brand" aria-label="' + esc(t('brand')) + '"><img src="images/logo.png" alt="' + esc(C.brand) + '" class="dn-logo" width="96" height="76"></a>' +
    '<span class="dn-hsep d-none d-lg-block"></span>' +
    '<form id="search-form" class="dn-search" action="shop.html" method="get" role="search">' +
    '<div class="dn-search-cat d-none d-md-flex"><select name="cat" aria-label="' + esc(t('search.all')) + '"><option value="">' + t('search.all') + '</option>' + catOpts + '</select>' + hi('chev', 18, 2.2) + '</div>' +
    '<input type="text" name="q" placeholder="' + esc(t('search.ph')) + '" value="' + esc(qs.get('q') || '') + '" aria-label="' + esc(t('search.btn')) + '">' +
    '<button type="submit" aria-label="' + esc(t('search.btn')) + '">' + hi('search', 22, 2.4) + '</button></form>' +
    '<nav class="dn-hnav d-none d-lg-flex" aria-label="' + esc(t('nav.menu')) + '">' +
    navLink('about.html', 'about', 'nav.about') +
    '<div class="dropdown dn-cats-dd"><a class="dn-hnav-link' + (page === 'shop' && qs.get('cat') ? ' active' : '') + '" role="button" id="dnCatsDd" data-bs-toggle="dropdown" data-bs-display="static" aria-expanded="false" href="#"><span>' + t('nav.cats') + '</span>' + hi('chev', 16, 2.4) + '</a>' +
    '<div class="dropdown-menu dn-cats-menu" aria-labelledby="dnCatsDd">' +
    DN.categories.map(function (c) { return '<a href="' + curl(c.id) + '" class="dn-cats-item"><img src="images/categories/thumbs/' + c.id + '.png" alt="" width="40" height="40" loading="lazy"><span>' + cname(c) + '</span></a>'; }).join('') +
    '<a href="shop.html" class="dn-cats-all">' + t('nav.all') + ' &rarr;</a></div></div>' +
    navLink('shop.html', 'shop', 'nav.shop') +
    navLink('contact.html', 'contact', 'nav.contact') +
    '</nav>' +
    '<div class="dn-hicons">' +
    '<a href="account.html" class="dn-hicon" aria-label="' + esc(t('nav.account')) + '" title="' + esc(t('nav.account')) + '">' + hi('user', 21, 1.9) + '</a>' +
    '<a href="account.html#wishlist" class="dn-hicon" aria-label="' + esc(t('nav.wishlist')) + '" title="' + esc(t('nav.wishlist')) + '">' + hi('heart', 21, 1.9) + '<span class="dn-badge dn-wish-count">0</span></a>' +
    '<a href="#" class="dn-hicon dn-hicon-cart" data-bs-toggle="offcanvas" data-bs-target="#offcanvasCart" aria-controls="offcanvasCart" aria-label="' + esc(t('aria.cart')) + '" title="' + esc(t('aria.cart')) + '">' + hi('bag', 21, 1.9) + '<span class="dn-badge dn-cart-count">0</span></a>' +
    '<button class="dn-hicon dn-menu-btn d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasNavbar" aria-controls="offcanvasNavbar" aria-label="' + esc(t('aria.menu')) + '">' + hi('menu', 22, 2) + '</button>' +
    '</div></div></header>';

  /* ---------- category strip: full width, auto-scrolling carousel ---------- */
  function chip(c) {
    return '<a class="swiper-slide dn-cat-chip' + (qs.get('cat') === c.id && page === 'shop' ? ' active' : '') + '" href="' + curl(c.id) + '"><img src="images/categories/thumbs/' + c.id + '.png" alt="" width="64" height="64" loading="lazy"><span>' + cname(c) + '</span></a>';
  }
  var catNav =
    '<nav class="dn-catnav" aria-label="' + esc(t('nav.all')) + '"><div class="swiper dn-cat-strip"><div class="swiper-wrapper">' +
    DN.categories.map(chip).join('') + DN.categories.map(chip).join('') +
    '</div></div></nav>';

  /* ---------- footer ---------- */
  var FI = {
    home: HI.home,
    info: '<circle cx="12" cy="12" r="9"/><path d="M12 11v5.5M12 7.6v.1"/>',
    box: '<path d="M3.5 7.5 12 3l8.5 4.5v9L12 21l-8.5-4.5z"/><path d="M3.5 7.5 12 12l8.5-4.5M12 12v9"/>',
    store: '<path d="M4 9.5V20h16V9.5"/><path d="M3 9.5 4.5 4h15L21 9.5c0 1.4-1.1 2.5-2.5 2.5S16 10.9 16 9.5c0 1.4-1.1 2.5-2.5 2.5h-3C9.1 12 8 10.9 8 9.5 8 10.9 6.9 12 5.5 12S3 10.9 3 9.5z"/><path d="M9.5 20v-4.5h5V20"/>',
    headset: '<path d="M4 14v-2a8 8 0 0 1 16 0v2"/><rect x="3" y="13" width="4" height="6" rx="1.5"/><rect x="17" y="13" width="4" height="6" rx="1.5"/><path d="M19 19c0 1.5-2 2.5-5 2.5"/>',
    truck: HI.truck,
    refund: '<path d="M4 9h13.5L14 5.5M20 15H6.5l3.5 3.5"/>',
    shield: '<path d="M12 3 4.5 6v5.5c0 4.6 3.2 8.3 7.5 9.5 4.3-1.2 7.5-4.9 7.5-9.5V6z"/><path d="m8.8 12 2.3 2.3 4.3-4.6"/>',
    doc: '<path d="M6 3h8.5L19 7.5V21H6z"/><path d="M14 3v5h5M9 12h7M9 15.5h7M9 19h4"/>',
    bookmark: HI.bookmark,
    cart: HI.cart, leaf: '<path d="M20.5 3.5C9 3.5 4 9 4 15.5c0 1.4.3 2.6.8 3.6C7 13.5 11 10.5 15.5 9c-4 2.2-7.3 5.6-9.4 10.4 1.1.6 2.4.9 3.9.9 7 0 10.5-6.3 10.5-16.8z"/>',
    wallet: '<path d="M4 7.5h15a1.5 1.5 0 0 1 1.5 1.5v9.5A1.5 1.5 0 0 1 19 20H5a2 2 0 0 1-2-2V6.5A2 2 0 0 1 5 4.5h11.5v3"/><path d="M20.5 11.5h-4a2 2 0 0 0 0 4h4z"/>',
    mail: '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/>',
    next: '<path d="m9 6 6 6-6 6"/>'
  };
  function fi(n, sz, sw) { return '<svg viewBox="0 0 24 24" width="' + (sz || 22) + '" height="' + (sz || 22) + '" fill="none" stroke="currentColor" stroke-width="' + (sw || 1.7) + '" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' + FI[n] + '</svg>'; }
  /* brand glyphs (filled) */
  var SOC = {
    whatsapp: '<path d="M12 2.2A9.8 9.8 0 0 0 3.6 17l-1.4 4.8 5-1.3A9.8 9.8 0 1 0 12 2.2zm0 17.8a8 8 0 0 1-4.1-1.1l-.3-.2-3 .8.8-2.9-.2-.3A8 8 0 1 1 12 20zm4.4-6c-.2-.1-1.4-.7-1.7-.8s-.4-.1-.5.1-.6.8-.8 1-.3.2-.5.1a6.6 6.6 0 0 1-3.3-2.9c-.2-.4.2-.4.7-1.3.1-.2 0-.3 0-.4l-.8-1.8c-.2-.5-.4-.4-.5-.4h-.5a.9.9 0 0 0-.7.3 2.8 2.8 0 0 0-.9 2.1 4.9 4.9 0 0 0 1 2.6 11.2 11.2 0 0 0 4.3 3.8c1.6.7 2.2.7 3 .6a2.6 2.6 0 0 0 1.7-1.2 2.1 2.1 0 0 0 .1-1.2c0-.1-.2-.2-.4-.3z"/>',
    facebook: '<path d="M13.5 21v-7.6h2.6l.4-3h-3V8.5c0-.9.3-1.5 1.5-1.5h1.6V4.3a21 21 0 0 0-2.3-.1c-2.3 0-3.9 1.4-3.9 4v2.2H7.8v3h2.6V21z"/>',
    instagram: '<path d="M12 7.3a4.7 4.7 0 1 0 0 9.4 4.7 4.7 0 0 0 0-9.4zm0 7.7a3 3 0 1 1 0-6 3 3 0 0 1 0 6zm4.9-8.9a1.1 1.1 0 1 0 0 2.2 1.1 1.1 0 0 0 0-2.2zM20.9 7.2a5.4 5.4 0 0 0-1.5-3.6 5.5 5.5 0 0 0-3.8-1.5C14.1 2 9.9 2 8.4 2.1a5.5 5.5 0 0 0-3.8 1.5 5.4 5.4 0 0 0-1.5 3.6C3 8.7 3 15.3 3.1 16.8a5.4 5.4 0 0 0 1.5 3.6 5.5 5.5 0 0 0 3.8 1.5c1.5.1 5.7.1 7.2 0a5.4 5.4 0 0 0 3.8-1.5 5.4 5.4 0 0 0 1.5-3.6c.1-1.5.1-8.1 0-9.6zm-2 11.2a3 3 0 0 1-1.7 1.7c-1.2.5-4 .4-5.2.4s-4 .1-5.2-.4a3 3 0 0 1-1.7-1.7c-.5-1.2-.4-4-.4-5.2s-.1-4 .4-5.2a3 3 0 0 1 1.7-1.7c1.2-.5 4-.4 5.2-.4s4-.1 5.2.4a3 3 0 0 1 1.7 1.7c.5 1.2.4 4 .4 5.2s.1 4-.4 5.2z"/>',
    youtube: '<path d="M21.6 7.2a2.5 2.5 0 0 0-1.8-1.8C18.2 5 12 5 12 5s-6.2 0-7.8.4a2.5 2.5 0 0 0-1.8 1.8A26 26 0 0 0 2 12a26 26 0 0 0 .4 4.8 2.5 2.5 0 0 0 1.8 1.8C5.8 19 12 19 12 19s6.2 0 7.8-.4a2.5 2.5 0 0 0 1.8-1.8A26 26 0 0 0 22 12a26 26 0 0 0-.4-4.8zM10 15V9l5.2 3z"/>'
  };
  var soc = ['whatsapp', 'facebook', 'instagram', 'youtube'].map(function (k) {
    var u = k === 'whatsapp' ? DN.waLink('') : C.social[k];
    var g = '<svg viewBox="0 0 24 24" width="20" height="20" fill="currentColor" aria-hidden="true">' + SOC[k] + '</svg>';
    return u ? '<a href="' + esc(u) + '" class="dn-ft-soc" target="_blank" rel="noopener" aria-label="' + k + '">' + g + '</a>'
      : '<span class="dn-ft-soc is-soon" title="' + esc(t('soon')) + '" aria-label="' + k + ' – ' + esc(t('soon')) + '">' + g + '</span>';
  }).join('');
  function fl(list) { return list.map(function (l) { return '<li><a href="' + l[0] + '">' + l[2] + '<span>' + t(l[1]) + '</span></a></li>'; }).join(''); }
  var payBadges =
    '<span class="dn-pay dn-pay-upi">UPI<i>&#9656;</i></span>' +
    '<span class="dn-pay dn-pay-visa">VISA</span>' +
    '<span class="dn-pay dn-pay-mc"><i></i><i></i></span>' +
    '<span class="dn-pay dn-pay-rupay">RuPay<i>&#9656;</i></span>' +
    '<span class="dn-pay dn-pay-nb"><svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round" aria-hidden="true"><path d="M3 9.5 12 4l9 5.5zM5 10v7M9.5 10v7M14.5 10v7M19 10v7M3 20h18"/></svg><b>Net<br>Banking</b></span>';
  var feats = [['truck', 'ben.1'], ['cart', 'ben.2'], ['leaf', 'ft.f3'], ['shield', 'ben.5'], ['wallet', 'ben.4']];
  var footer =
    '<footer class="dn-footer">' +
    '<img class="dn-ft-mandala" src="images/footer/mandala.png" alt="" aria-hidden="true">' +
    '<img class="dn-ft-bowl dn-ft-bowl-l" src="images/footer/bowl-left.png" alt="" aria-hidden="true" loading="lazy">' +
    '<img class="dn-ft-bowl dn-ft-bowl-r" src="images/footer/bowl-right.png" alt="" aria-hidden="true" loading="lazy">' +
    '<div class="dn-ft-in">' +
    '<div class="dn-ft-grid">' +
    /* brand */
    '<div class="dn-ft-col dn-ft-brand"><a href="index.html" class="dn-ft-logo" aria-label="' + esc(t('brand')) + '"><img src="images/logo.png" alt="' + esc(C.brand) + '" width="150" height="120" loading="lazy"></a>' +
    '<p class="dn-ft-about">' + t('ft.aboutText') + '</p><span class="dn-ft-swash" aria-hidden="true"></span>' +
    '<div class="dn-ft-socials"><span class="visually-hidden">' + t('ft.follow') + '</span>' + soc + '</div></div>' +
    /* quick links */
    '<div class="dn-ft-col"><h5 class="dn-ft-title">' + t('ft.quick') + '</h5><ul class="dn-ft-list">' +
    fl([['index.html', 'nav.home', fi('home')], ['about.html', 'nav.about', fi('info')], ['blog.html', 'nav.blog', fi('box')], ['contact.html', 'ft.contactUs', fi('store')]]) + '</ul></div>' +
    /* categories */
    '<div class="dn-ft-col"><h5 class="dn-ft-title">' + t('ft.cats') + '</h5><ul class="dn-ft-list dn-ft-cats">' +
    DN.categories.slice(0, 8).map(function (c) { return '<li><a href="' + curl(c.id) + '">' + icon(c.icon, 22) + '<span>' + cname(c) + '</span></a></li>'; }).join('') + '</ul></div>' +
    /* support */
    '<div class="dn-ft-col"><h5 class="dn-ft-title">' + t('ft.support') + '</h5><ul class="dn-ft-list">' +
    fl([['contact.html', 'ft.help', fi('headset')], ['shipping-policy.html', 'ft.delivery', fi('truck')], ['refund-policy.html', 'ft.refund', fi('refund')], ['privacy-policy.html', 'ft.privacy', fi('shield')], ['terms-conditions.html', 'pol.terms', fi('doc')], ['contact.html#faq', 'ft.faq', fi('bookmark')]]) + '</ul></div>' +
    /* newsletter */
    '<div class="dn-ft-col dn-ft-nl"><h5 class="dn-ft-nl-title">' + t('ft.nlTitle') + '</h5><p>' + t('ft.nlSub') + '</p>' +
    '<form class="dn-news-form dn-ft-form" novalidate><span class="dn-ft-form-ic">' + fi('mail', 20) + '</span><input type="email" name="email" placeholder="' + esc(t('ft.nlPh')) + '" aria-label="' + esc(t('nl.email')) + '"><button type="submit">' + t('nl.btn') + fi('next', 16, 2.4) + '</button></form>' +
    '<div class="dn-news-msg small mt-2"></div></div>' +
    '</div>' +
    /* feature bar */
    '<div class="dn-ft-feats">' + feats.map(function (f) { return '<div class="dn-ft-feat">' + fi(f[0], 30, 1.6) + '<span>' + t(f[1], { min: C.minOrder }) + '</span></div>'; }).join('') + '</div>' +
    /* bottom */
    '<div class="dn-ft-bottom"><p class="dn-ft-copy">' + t('ft.copy') + '</p>' +
    '<div class="dn-ft-pay"><span>' + t('ft.pay') + '</span>' + payBadges + '</div></div>' +
    '</div></footer>';

  /* ---------- inject ---------- */
  var pre = '<div class="preloader-wrapper"><div class="preloader"></div></div>';
  var toasts = '<div class="toast-container position-fixed bottom-0 end-0 p-3" id="dnToasts" style="z-index:2000"></div>';
  document.body.insertAdjacentHTML('afterbegin', sprite + pre + cartDrawer + navDrawer + topbar + header + catNav + toasts);
  var main = document.querySelector('main');
  main.insertAdjacentHTML('afterend', footer);

  /* ---------- cart UI ---------- */
  function renderCart() {
    var T = DN.store.totals(), body = document.getElementById('dnCartBody'), foot = document.getElementById('dnCartFoot');
    Array.prototype.forEach.call(document.querySelectorAll('.dn-cart-count'), function (e) { e.textContent = T.count;  });
    var wc = DN.store.wish().length;
    Array.prototype.forEach.call(document.querySelectorAll('.dn-wish-count'), function (e) { e.textContent = wc; });
    if (!body) return;
    if (!T.items.length) {
      body.innerHTML = '<p class="text-center my-5">' + t('cart.empty') + '</p><div class="text-center"><a href="shop.html" class="btn btn-primary">' + t('cart.shopmore') + '</a></div>';
      foot.innerHTML = ''; return;
    }
    body.innerHTML = '<ul class="list-group mb-3">' + T.items.map(function (i) {
      var n = esc(I18N.pick(i.p.n));
      return '<li class="list-group-item d-flex gap-2 lh-sm align-items-center" data-id="' + i.p.id + '" data-w="' + i.w + '">' +
        '<img ' + DN.pic(DN.img(i.p)) + ' alt="' + n + '" width="48" height="58" class="flex-shrink-0" style="object-fit:contain">' +
        '<div class="flex-grow-1"><h6 class="my-0">' + n + '</h6><small class="text-body-secondary">' + t('w.' + i.w) + ' · ' + DN.money(i.unit.sell) + '</small>' +
        '<div class="d-flex align-items-center gap-2 mt-1"><button class="btn btn-sm btn-outline-dark py-0 px-2 dn-dec" aria-label="−">−</button><span class="px-1">' + i.q + '</span><button class="btn btn-sm btn-outline-dark py-0 px-2 dn-inc" aria-label="+">+</button></div></div>' +
        '<div class="text-end"><strong>' + DN.money(i.line) + '</strong><br><button class="btn btn-link btn-sm p-0 text-danger dn-del" aria-label="' + esc(t('cart.remove')) + '" title="' + esc(t('cart.remove')) + '">' + icon('trash', 18) + '</button></div></li>';
    }).join('') + '</ul>';
    foot.innerHTML = '<ul class="list-group mb-3">' +
      '<li class="list-group-item d-flex justify-content-between"><span>' + t('cart.sub') + '</span><strong>' + DN.money(T.subtotal) + '</strong></li>' +
      '<li class="list-group-item d-flex justify-content-between"><span>' + t('cart.delivery') + '</span><span>' + DN.money(T.delivery) + '</span></li>' +
      '<li class="list-group-item d-flex justify-content-between"><span>' + t('cart.total') + '</span><strong>' + DN.money(T.total) + '</strong></li></ul>' +
      (T.minOk ? '' : '<div class="alert alert-warning py-2 small" role="alert">' + t('cart.minmsg', { min: T.min, rem: T.remaining }) + '</div>') +
      '<a href="checkout.html" class="w-100 btn btn-primary btn-lg mb-2' + (T.minOk ? '' : ' disabled') + '"' + (T.minOk ? '' : ' aria-disabled="true" tabindex="-1"') + '>' + t('cart.checkout') + '</a>' +
      '<a href="cart.html" class="w-100 btn btn-outline-dark">' + t('cart.view') + '</a>';
  }
  DN.renderCart = renderCart;
  document.addEventListener('dn:cart', renderCart);
  document.addEventListener('dn:wish', renderCart);
  renderCart();

  /* ---------- global event delegation ---------- */
  document.addEventListener('click', function (e) {
    var el;
    if ((el = e.target.closest('[data-lang]'))) { I18N.setLang(el.getAttribute('data-lang')); return; }
    if ((el = e.target.closest('.dn-add'))) {
      e.preventDefault();
      var card = el.closest('.product-item'); if (!card || el.classList.contains('disabled')) return;
      var id = card.getAttribute('data-id'), w = parseInt(card.querySelector('.dn-w').value, 10);
      var qi = card.querySelector('.dn-qty'), q = Math.max(1, (qi && parseInt(qi.value, 10)) || 1);
      var r = DN.store.add(id, w, q);
      if (r.ok) DN.toast(t('toast.added'), { href: '#', text: t('cart.view'), attr: ' data-bs-toggle="offcanvas" data-bs-target="#offcanvasCart"' });
      else DN.toast(t('toast.stock', { n: r.max }));
      return;
    }
    if ((el = e.target.closest('.dn-wish'))) {
      e.preventDefault();
      var c2 = el.closest('.product-item'), pid = c2 ? c2.getAttribute('data-id') : el.getAttribute('data-id');
      var on = DN.store.toggleWish(pid); el.classList.toggle('active', on);
      DN.toast(on ? t('toast.wish') : t('toast.unwish'));
      return;
    }
    var li = e.target.closest('#dnCartBody li[data-id]');
    if (li) {
      var cid = li.getAttribute('data-id'), cw = parseInt(li.getAttribute('data-w'), 10);
      var cur = DN.store.cart().filter(function (i) { return i.id === cid && i.w === cw; })[0];
      if (e.target.closest('.dn-del')) DN.store.remove(cid, cw);
      else if (e.target.closest('.dn-inc')) { var rr = DN.store.setQty(cid, cw, cur.q + 1); if (!rr.ok) DN.toast(t('toast.stock', { n: rr.max })); }
      else if (e.target.closest('.dn-dec')) DN.store.setQty(cid, cw, cur.q - 1);
    }
  });
  document.addEventListener('change', function (e) {
    if (e.target.classList && e.target.classList.contains('dn-w')) { var c = e.target.closest('.product-item'); if (c) DN.updateCard(c); }
  });
  document.addEventListener('submit', function (e) {
    var f = e.target.closest('.dn-news-form');
    if (!f) return;
    e.preventDefault();
    var em = f.querySelector('[name=email]'), msg = f.parentNode.querySelector('.dn-news-msg');
    if (!/^[^@\s]+@[^@\s]+\.[^@\s]+$/.test(em.value)) { msg.className = 'dn-news-msg small mt-2 text-danger'; msg.textContent = t('nl.err'); return; }
    try { var l = JSON.parse(localStorage.getItem('dn_news') || '[]'); l.push({ email: em.value, name: (f.querySelector('[name=name]') || {}).value || '' }); localStorage.setItem('dn_news', JSON.stringify(l)); } catch (x) {}
    msg.className = 'dn-news-msg small mt-2 text-success'; msg.textContent = t('nl.ok'); f.reset();
  });

  /* ---------- page title ---------- */
  DN.setTitle = function (txt) { document.title = txt + ' | ' + t('brand'); };

  /* ---------- breadcrumb page header (used by inner pages) ---------- */
  DN.pageHead = function (title, crumbs) {
    var items = [['index.html', t('nav.home')]].concat(crumbs || []);
    var sep = '<span class="dn-crumb-sep" aria-hidden="true">›</span>';
    return '<section class="dn-phead"><img class="dn-phead-mandala" src="images/footer/mandala.png" alt="" aria-hidden="true">' +
      '<img class="dn-phead-bowl" src="images/footer/bowl-right.png" alt="" aria-hidden="true">' +
      '<div class="container-lg dn-phead-in"><h1 class="dn-phead-title">' + esc(title) + '</h1>' +
      '<nav aria-label="breadcrumb"><ol class="dn-crumbs">' + items.map(function (c, i) { return '<li><a href="' + c[0] + '">' + (i === 0 ? hi('home', 16, 2.2) : '') + esc(c[1]) + '</a>' + sep + '</li>'; }).join('') +
      '<li aria-current="page">' + esc(title) + '</li></ol></nav></div></section>';
  };
  DN.waButton = function (text, cls) {
    var l = DN.waLink(text);
    return l ? '<a href="' + l + '" target="_blank" rel="noopener" class="' + cls + '">' + t('app.wa') + '</a>' : '';
  };
  if (window.Swiper && document.querySelector('.dn-cat-strip')) {
    new Swiper('.dn-cat-strip', {
      loop: true, slidesPerView: 'auto', spaceBetween: 14,
      speed: 5000, allowTouchMove: true, freeMode: true,
      autoplay: { delay: 0, disableOnInteraction: false, pauseOnMouseEnter: true }
    });
  }
})();
