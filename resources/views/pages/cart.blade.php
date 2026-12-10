@extends('layouts.app')

@section('title', __('dn.nav.cart'))
@section('reload', '1')

@section('content')
  @include('partials.store.page-head', ['title' => __('dn.nav.cart')])
  <section class="dn-page dn-cart-page"><div class="container-lg" id="dnCartPage">
    @if ($cart['lines']->isEmpty())
      <x-store.empty icon="bag" :text="__('dn.cart.empty')" :href="route('shop')" :button="__('dn.cart.shopmore')" />
    @else
      <div class="row g-4">
        <div class="col-lg-8"><div class="dn-panel">
          <div class="dn-panel-head"><h2 class="dn-panel-title mb-0">{{ __('dn.cart.title') }} <span class="dn-pill">{{ $cart['count'] }}</span></h2>
            <form method="POST" action="{{ route('cart.destroy') }}">@csrf @method('DELETE')<button type="submit" class="dn-link-danger" id="dnClear"><x-store.icon name="trash" :size="16" />{{ __('dn.cart.clear') }}</button></form>
          </div>
          @include('partials.store.min-bar')
          <div class="dn-citems">
            @foreach ($cart['lines'] as $i => $line)
              @php($name = $line['product']->name())
              <div class="dn-citem">
                @include('partials.store.cart-line-form', ['formId' => 'cl-'.$i])
                <a href="{{ $line['product']->url() }}" class="dn-citem-img"><img src="{{ $line['product']->imageUrl() }}" alt="{{ $name }}" width="96" height="96"></a>
                <div class="dn-citem-info"><a href="{{ $line['product']->url() }}" class="dn-citem-name">{{ $name }}</a><span class="dn-citem-w">{{ __('dn.w.'.$line['weight']) }}</span><span class="dn-citem-unit">{{ money($line['unit']) }} / {{ __('dn.w.'.$line['weight']) }}</span></div>
                <div class="dn-qty"><button type="submit" form="cl-{{ $i }}" name="q" value="{{ $line['qty'] - 1 }}" class="dn-dec" aria-label="−">−</button><span class="dn-qty-v">{{ $line['qty'] }}</span><button type="submit" form="cl-{{ $i }}" name="q" value="{{ $line['qty'] + 1 }}" class="dn-inc" aria-label="+">+</button></div>
                <strong class="dn-citem-line">{{ money($line['total']) }}</strong>
                <button type="submit" form="cl-{{ $i }}" name="q" value="0" class="dn-citem-del dn-del" aria-label="{{ __('dn.cart.remove') }}" title="{{ __('dn.cart.remove') }}"><x-store.icon name="trash" /></button>
              </div>
            @endforeach
          </div>
          <a href="{{ route('shop') }}" class="dn-btn dn-btn-outline mt-3"><x-store.icon name="back" :size="18" :stroke="2.2" />{{ __('dn.cart.shopmore') }}</a>
        </div></div>
        <div class="col-lg-4"><div class="dn-panel dn-sticky"><h3 class="dn-panel-title">{{ __('dn.co.summary') }}</h3>
          <form id="dnPinBox" class="mb-3" method="POST" action="{{ route('cart.pincode') }}">@csrf @include('partials.store.pin-field', ['id' => 'dnPinBox'])</form>
          <div class="dn-sum">@include('partials.store.sum-rows')</div>
          <a href="{{ route('checkout') }}" class="dn-btn dn-btn-red dn-btn-lg w-100 mt-3{{ $cart['minOk'] ? '' : ' disabled' }}" @unless ($cart['minOk']) aria-disabled="true" tabindex="-1" @endunless>{{ __('dn.cart.checkout') }}<x-store.icon name="next" :size="18" :stroke="2.4" /></a>
          @include('partials.store.trust')
        </div></div>
      </div>
    @endif
  </div></section>
@endsection
