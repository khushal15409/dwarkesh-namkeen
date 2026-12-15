@extends('layouts.app')

@section('title', __('dn.ty.title'))

@section('content')
  @include('partials.store.page-head', ['title' => __('dn.ty.title')])
  <section class="dn-page dn-thanks-page"><div class="container-lg" id="dnThanks">
    @unless ($order)
      <x-store.empty icon="box" :text="__('dn.ty.none')" :href="route('home')" :button="__('dn.back.home')" />
    @else
      <div class="dn-ty"><div class="dn-ty-check"><x-store.icon name="check" :size="46" :stroke="2.6" /></div><h2 class="dn-ty-title">{{ __('dn.ty.title') }}</h2>
        <p class="dn-ty-id">{{ __('dn.ty.id') }}: <strong>{{ $order->number }}</strong></p><p class="small text-muted">{{ __('dn.ty.demo') }}</p>
        <div class="dn-panel text-start mt-4">
          @include('partials.store.order-items', ['items' => $order->items])
          <div class="dn-sum"><div class="dn-sum-row"><span>{{ __('dn.cart.delivery') }}</span><span>{{ money($order->delivery_charge) }}</span></div><div class="dn-sum-row dn-sum-total"><span>{{ __('dn.cart.total') }}</span><strong>{{ money($order->total) }}</strong></div></div>
          <div class="dn-ty-addr"><x-store.icon name="pin" /><div><strong>{{ __('dn.ty.to') }}</strong><br>{{ $order->customer_name }}, {{ $order->customer_phone }}<br>{{ $order->address }} – {{ $order->pincode }}</div></div>
          @if ($order->isOnline())
            <div class="dn-ty-pay"><x-store.icon name="shield" />{{ __('dn.pay.online') }} · {{ __('dn.pay.status.'.$order->payment_status) }}</div>
          @else
            <div class="dn-ty-pay"><x-store.icon name="cash" />{{ __('dn.pay.cod') }}</div>
          @endif
        </div>
        <div class="d-flex flex-wrap justify-content-center gap-3 mt-4">@if ($order->awaitsPayment())<a href="{{ route('pay', $order->number) }}" class="dn-btn dn-btn-red">{{ __('dn.pay.now', ['amt' => money($order->total)]) }}</a>@endif<a href="{{ route('shop') }}" class="dn-btn dn-btn-red">{{ __('dn.cart.shopmore') }}</a><a href="{{ route('account') }}" class="dn-btn dn-btn-outline">{{ __('dn.acc.orders') }}</a></div>
      </div>
    @endunless
  </div></section>
@endsection
