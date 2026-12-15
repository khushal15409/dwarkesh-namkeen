@extends('layouts.app')

@section('title', __('dn.acc.title'))
@section('reload', '1')

@push('styles')
  <link rel="stylesheet" href="{{ asset('css/account.css') }}">
@endpush

@php
    // Tab to open: the one whose form came back with errors, else ?tab=, else orders.
    $tabs = $user ? ['orders' => ['box', 'acc.orders'], 'wishlist' => ['heart', 'acc.wishlist'], 'profile' => ['user', 'acc.profile'], 'security' => ['shield', 'acc.security']]
        : ['orders' => ['box', 'acc.orders'], 'wishlist' => ['heart', 'acc.wishlist']];
    $active = match (true) {
        $user && $errors->getBag('password')->any() => 'security',
        $user && $errors->getBag('default')->any() => 'profile',
        default => array_key_exists((string) request('tab'), $tabs) ? request('tab') : 'orders',
    };
    $counts = ['orders' => $orders->count(), 'wishlist' => $wishlist->count()];
@endphp

@section('content')
  @include('partials.store.page-head', ['title' => __('dn.acc.title')])
  <section class="dn-page dn-account-page"><div class="container-lg" id="dnAccount">
    @unless ($user)
      @include('pages.account.auth')
    @endunless

    <div class="dn-acc{{ $user ? '' : ' dn-acc-guest' }}">
      <aside class="dn-acc-side">
        @if ($user)
          <div class="dn-acc-me">
            <span class="dn-acc-av" aria-hidden="true">{{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}</span>
            <div class="dn-acc-me-txt"><strong>{{ __('dn.acc.hello', ['n' => $user->name]) }}</strong><small>{{ $user->email }}</small></div>
          </div>
        @endif
        <nav class="dn-acc-nav" role="tablist" aria-label="{{ __('dn.acc.title') }}">
          @foreach ($tabs as $key => [$icon, $label])
            <button type="button" role="tab" id="acc-tab-{{ $key }}" class="dn-acc-tab{{ $key === $active ? ' active' : '' }}" data-bs-toggle="tab" data-bs-target="#acc-{{ $key }}"
              data-tab="{{ $key }}" aria-controls="acc-{{ $key }}" aria-selected="{{ $key === $active ? 'true' : 'false' }}">
              <x-store.icon :name="$icon" :size="19" /><span>{{ __('dn.'.$label) }}</span>
              @isset($counts[$key])<span class="dn-acc-count">{{ $counts[$key] }}</span>@endisset
            </button>
          @endforeach
        </nav>
        @if ($user)
          <form method="POST" action="{{ route('logout') }}" class="dn-acc-out">@csrf<button class="dn-acc-tab" type="submit"><x-store.icon name="logout" :size="19" /><span>{{ __('dn.acc.logout') }}</span></button></form>
        @endif
      </aside>

      <div class="tab-content dn-acc-main">
        <div class="tab-pane fade{{ $active === 'orders' ? ' show active' : '' }}" id="acc-orders" role="tabpanel" aria-labelledby="acc-tab-orders" tabindex="0">
          @include('pages.account.orders')
        </div>
        <div class="tab-pane fade{{ $active === 'wishlist' ? ' show active' : '' }}" id="acc-wishlist" role="tabpanel" aria-labelledby="acc-tab-wishlist" tabindex="0">
          <div class="dn-acc-head"><h2>{{ __('dn.acc.wishlist') }}</h2><p>{{ __('dn.acc.wish.sub') }}</p></div>
          @if ($wishlist->isNotEmpty())
            <div class="product-grid row row-cols-2 row-cols-md-3 g-3 g-md-4">
              @foreach ($wishlist as $product)
                <x-store.product-card :product="$product" />
              @endforeach
            </div>
          @else
            <x-store.empty icon="heart" :text="__('dn.acc.nowish')" :href="route('shop')" :button="__('dn.cart.shopmore')" />
          @endif
        </div>
        @if ($user)
          <div class="tab-pane fade{{ $active === 'profile' ? ' show active' : '' }}" id="acc-profile" role="tabpanel" aria-labelledby="acc-tab-profile" tabindex="0">
            @include('pages.account.profile')
          </div>
          <div class="tab-pane fade{{ $active === 'security' ? ' show active' : '' }}" id="acc-security" role="tabpanel" aria-labelledby="acc-tab-security" tabindex="0">
            @include('pages.account.security')
          </div>
        @endif
      </div>
    </div>
  </div></section>
@endsection

@push('scripts')
  <script src="{{ asset('js/account.js') }}" defer></script>
@endpush
