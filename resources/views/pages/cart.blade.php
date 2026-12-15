@extends('layouts.app')

@section('title', __('dn.nav.cart'))
@section('reload', '1')

@push('styles')
  <link rel="stylesheet" href="{{ asset('css/checkout.css') }}">
  <link rel="stylesheet" href="{{ asset('css/cart.css') }}">
@endpush

@section('content')
  @include('partials.store.page-head', ['title' => __('dn.nav.cart')])
  <section class="dn-page dn-co dn-cartp"><div class="container-lg" id="dnCartPage">
    @if ($cart['lines']->isEmpty())
      <x-store.empty icon="bag" :text="__('dn.cart.empty')" :href="route('shop')" :button="__('dn.cart.shopmore')" />
    @else
      @include('pages.checkout.steps', ['step' => 1])
      <div class="dn-co-grid">
        <div class="dn-co-main">
          <section class="dn-co-card" aria-labelledby="cartTitle">
            <header class="dn-co-head dn-cartp-head">
              <span class="dn-co-ic"><x-store.icon name="bag" :size="20" /></span>
              <h2 id="cartTitle">{{ __('dn.cart.title') }} <span class="dn-cartp-count">{{ __('dn.co.items', ['n' => $cart['count']]) }}</span></h2>
              <form method="POST" action="{{ route('cart.destroy') }}" class="ms-auto">@csrf @method('DELETE')
                <button type="submit" class="dn-cartp-clear" id="dnClear"><x-store.icon name="trash" :size="16" /><span>{{ __('dn.cart.clear') }}</span></button>
              </form>
            </header>
            @include('partials.store.min-bar')
            <ul class="dn-cl">
              @foreach ($cart['lines'] as $i => $line)
                @php($name = $line['product']->name())
                <li class="dn-cl-item">
                  @include('partials.store.cart-line-form', ['formId' => 'cl-'.$i])
                  <a href="{{ $line['product']->url() }}" class="dn-cl-img" tabindex="-1" aria-hidden="true"><img src="{{ $line['product']->imageUrl() }}" alt="" width="88" height="88" loading="lazy"></a>
                  <div class="dn-cl-info">
                    <a href="{{ $line['product']->url() }}" class="dn-cl-name">{{ $name }}</a>
                    <span class="dn-cl-meta"><span class="dn-cl-w">{{ __('dn.w.'.$line['weight']) }}</span>{{ money($line['unit']) }} / {{ __('dn.w.'.$line['weight']) }}</span>
                  </div>
                  <div class="dn-qty dn-cl-qty" role="group" aria-label="{{ $name }}">
                    <button type="submit" form="cl-{{ $i }}" name="q" value="{{ $line['qty'] - 1 }}" class="dn-dec" aria-label="−">−</button>
                    <span class="dn-qty-v" aria-live="polite">{{ $line['qty'] }}</span>
                    <button type="submit" form="cl-{{ $i }}" name="q" value="{{ $line['qty'] + 1 }}" class="dn-inc" aria-label="+">+</button>
                  </div>
                  <strong class="dn-cl-total">{{ money($line['total']) }}</strong>
                  <button type="submit" form="cl-{{ $i }}" name="q" value="0" class="dn-cl-del" aria-label="{{ __('dn.cart.remove') }}: {{ $name }}" title="{{ __('dn.cart.remove') }}"><x-store.icon name="trash" :size="18" /></button>
                </li>
              @endforeach
            </ul>
          </section>
          <a href="{{ route('shop') }}" class="dn-cartp-back"><x-store.icon name="back" :size="18" :stroke="2.2" />{{ __('dn.cart.shopmore') }}</a>
        </div>

        <aside class="dn-co-side">
          <section class="dn-co-card dn-co-sum" aria-labelledby="sumTitle">
            <div class="dn-co-sum-head"><h2 id="sumTitle">{{ __('dn.co.summary') }}</h2><small>{{ __('dn.co.items', ['n' => $cart['count']]) }}</small></div>
            <form id="dnPinBox" class="mb-3" method="POST" action="{{ route('cart.pincode') }}">@csrf @include('partials.store.pin-field', ['id' => 'dnPinBox'])</form>
            <div class="dn-sum">@include('partials.store.sum-rows')</div>
            <a href="{{ route('checkout') }}" class="dn-btn dn-btn-red dn-btn-lg w-100 mt-3{{ $cart['minOk'] ? '' : ' disabled' }}" @unless ($cart['minOk']) aria-disabled="true" tabindex="-1" @endunless>{{ __('dn.cart.checkout') }}<x-store.icon name="next" :size="18" :stroke="2.4" /></a>
            @if ($store->onlinePaymentReady())
              <div class="dn-cartp-marks" aria-hidden="true">@include('partials.store.pay-marks')</div>
            @endif
            @include('partials.store.trust')
          </section>
        </aside>

        <div class="dn-co-bar">
          <div><small>{{ __('dn.cart.total') }}</small><strong>{{ money($cart['total']) }}</strong></div>
          <a href="{{ route('checkout') }}" class="dn-btn dn-btn-red{{ $cart['minOk'] ? '' : ' disabled' }}" @unless ($cart['minOk']) aria-disabled="true" tabindex="-1" @endunless>{{ __('dn.cart.checkout') }}</a>
        </div>
      </div>
    @endif
  </div></section>
@endsection
