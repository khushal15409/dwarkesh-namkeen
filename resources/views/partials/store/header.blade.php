@php
    $activeCat = request()->routeIs('shop') ? request()->route('category') : null;
    $navLink = fn (string $route) => 'dn-hnav-link'.(request()->routeIs($route) ? ' active' : '');
@endphp
<header class="dn-header"><div class="dn-header-in">
  <a href="{{ route('home') }}" class="dn-brand" aria-label="{{ __('dn.brand') }}"><img src="{{ asset('images/logo.png') }}" alt="{{ $store->get('brand') }}" class="dn-logo" width="96" height="76"></a>
  <span class="dn-hsep d-none d-lg-block"></span>
  <form id="search-form" class="dn-search" action="{{ route('shop') }}" method="get" role="search">
    <div class="dn-search-cat d-none d-md-flex">
      <select name="cat" aria-label="{{ __('dn.search.all') }}">
        <option value="">{{ __('dn.search.all') }}</option>
        @foreach ($categories as $c)
          <option value="{{ $c->slug }}" @selected($activeCat === $c->slug)>{{ $c->name() }}</option>
        @endforeach
      </select>
      <x-store.icon name="chev" :size="18" :stroke="2.2" />
    </div>
    <input type="text" name="q" placeholder="{{ __('dn.search.ph') }}" value="{{ is_string(request()->query('q')) ? request()->query('q') : '' }}" aria-label="{{ __('dn.search.btn') }}">
    <button type="submit" aria-label="{{ __('dn.search.btn') }}"><x-store.icon name="search" :size="22" :stroke="2.4" /></button>
  </form>
  <nav class="dn-hnav d-none d-lg-flex" aria-label="{{ __('dn.nav.menu') }}">
    <a href="{{ route('about') }}" class="{{ $navLink('about') }}"><span>{{ __('dn.nav.about') }}</span></a>
    <div class="dropdown dn-cats-dd">
      <a class="dn-hnav-link{{ $activeCat ? ' active' : '' }}" role="button" id="dnCatsDd" data-bs-toggle="dropdown" data-bs-display="static" aria-expanded="false" href="{{ route('shop') }}"><span>{{ __('dn.nav.cats') }}</span><x-store.icon name="chev" :size="16" :stroke="2.4" /></a>
      <div class="dropdown-menu dn-cats-menu" aria-labelledby="dnCatsDd">
        @foreach ($categories as $c)
          <a href="{{ $c->url() }}" class="dn-cats-item"><img src="{{ $c->thumbUrl() }}" alt="" width="40" height="40" loading="lazy"><span>{{ $c->name() }}</span></a>
        @endforeach
        <a href="{{ route('shop') }}" class="dn-cats-all">{{ __('dn.nav.all') }} &rarr;</a>
      </div>
    </div>
    <a href="{{ route('shop') }}" class="{{ $navLink('shop') }}"><span>{{ __('dn.nav.shop') }}</span></a>
    <a href="{{ route('contact') }}" class="{{ $navLink('contact') }}"><span>{{ __('dn.nav.contact') }}</span></a>
  </nav>
  <div class="dn-hicons">
    <a href="{{ route('account') }}" class="dn-hicon" aria-label="{{ __('dn.nav.account') }}" title="{{ __('dn.nav.account') }}"><x-store.icon name="user" :size="21" /></a>
    <a href="{{ route('account') }}#wishlist" class="dn-hicon" aria-label="{{ __('dn.nav.wishlist') }}" title="{{ __('dn.nav.wishlist') }}"><x-store.icon name="heart" :size="21" /><span class="dn-badge dn-wish-count">{{ $wishCount }}</span></a>
    <a href="{{ route('cart') }}" class="dn-hicon dn-hicon-cart" data-bs-toggle="offcanvas" data-bs-target="#offcanvasCart" aria-controls="offcanvasCart" aria-label="{{ __('dn.aria.cart') }}" title="{{ __('dn.aria.cart') }}"><x-store.icon name="bag" :size="21" /><span class="dn-badge dn-cart-count">{{ $cart['count'] }}</span></a>
    <button class="dn-hicon dn-menu-btn d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasNavbar" aria-controls="offcanvasNavbar" aria-label="{{ __('dn.aria.menu') }}"><x-store.icon name="menu" :size="22" :stroke="2" /></button>
  </div>
</div></header>
