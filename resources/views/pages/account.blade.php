@extends('layouts.app')

@section('title', __('dn.acc.title'))
@section('reload', '1')

@section('content')
  @include('partials.store.page-head', ['title' => __('dn.acc.title')])
  <section class="dn-page dn-account-page"><div class="container-lg" id="dnAccount">
    @if ($user)
      <div class="dn-panel dn-acc-hello"><span class="dn-acc-av">{{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}</span><div><h2 class="dn-panel-title mb-0">{{ __('dn.acc.hello', ['n' => $user->name]) }}</h2><small class="text-muted">{{ $user->email }}</small></div>
        <form method="POST" action="{{ route('logout') }}" class="ms-auto">@csrf<button class="dn-btn dn-btn-outline" type="submit"><x-store.icon name="logout" :size="18" />{{ __('dn.acc.logout') }}</button></form>
      </div>
      @include('pages.account.profile')
    @else
      @include('pages.account.auth')
    @endif
    <div class="dn-panel mt-4"><h3 class="dn-panel-title" id="wishlist"><x-store.icon name="heart" :size="22" />{{ __('dn.acc.wishlist') }}</h3>
      @if ($wishlist->isNotEmpty())
        <div class="product-grid row row-cols-2 row-cols-md-3 row-cols-xl-4 g-3 g-md-4">
          @foreach ($wishlist as $product)
            <x-store.product-card :product="$product" />
          @endforeach
        </div>
      @else
        <x-store.empty icon="heart" :text="__('dn.acc.nowish')" :href="route('shop')" :button="__('dn.cart.shopmore')" />
      @endif
    </div>
    <div class="dn-panel mt-4"><h3 class="dn-panel-title"><x-store.icon name="box" :size="22" />{{ __('dn.acc.orders') }}</h3>
      @forelse ($orders as $order)
        <div class="dn-order"><div class="dn-order-head"><strong>#{{ $order->number }}</strong><span><x-store.icon name="cal" :size="16" />{{ $order->created_at->timezone(config('admin.timezone'))->locale(\App\Support\Locale::REGIONS[app()->getLocale()])->isoFormat('D MMM YYYY') }}</span></div>
          <div class="dn-order-items">@include('partials.store.order-summary', ['items' => $order->items])</div>
          <div class="dn-order-foot"><strong>{{ money($order->total) }}</strong><span class="dn-pill">{{ __('dn.os.'.$order->status) }}</span></div></div>
      @empty
        <x-store.empty icon="box" :text="__('dn.acc.noorders')" :href="route('shop')" :button="__('dn.cart.shopmore')" />
      @endforelse
    </div>
  </div></section>
@endsection
