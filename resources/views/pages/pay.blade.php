@extends('layouts.app')

@section('title', __('dn.pay.title'))

@push('styles')
  <link rel="stylesheet" href="{{ asset('css/checkout.css') }}">
@endpush

@section('content')
  @include('partials.store.page-head', ['title' => __('dn.pay.title')])
  <section class="dn-page dn-co"><div class="container-lg">
    <div class="dn-payp" id="dnPay" @if ($checkout) data-checkout='@json($checkout)' @endif>
      <span class="dn-payp-ic"><x-store.icon name="shield" :size="36" /></span>
      <h2>{{ __('dn.pay.heading') }}</h2>
      <p class="text-muted mb-0">{{ __('dn.ty.id') }}: <strong>{{ $order->number }}</strong></p>
      <strong class="dn-payp-amt">{{ money($order->total) }}</strong>
      <div class="dn-payp-marks" aria-hidden="true">@include('partials.store.pay-marks')</div>

      @if (session('pay_error') || $order->payment_status === 'failed')
        <p class="dn-payp-msg is-err" role="alert">{{ session('pay_error') ?? __('dn.pay.err.failed') }}</p>
      @endif
      <p class="dn-payp-msg is-err" role="alert" data-pay-error hidden>{{ __('dn.pay.err.failed') }}</p>

      @if ($checkout)
        <button type="button" class="dn-btn dn-btn-red dn-btn-lg" data-pay>{{ __('dn.pay.now', ['amt' => money($order->total)]) }}</button>
        <form method="POST" action="{{ route('pay.verify', $order->number) }}" data-pay-form hidden>
          @csrf
          <input type="hidden" name="razorpay_order_id">
          <input type="hidden" name="razorpay_payment_id">
          <input type="hidden" name="razorpay_signature">
        </form>
        <p class="dn-co-safe"><x-store.icon name="shield" :size="16" />{{ __('dn.pay.secure') }}</p>
      @else
        <p class="dn-payp-msg is-wait" role="status">{{ __('dn.pay.err.unavailable') }}</p>
        <a href="{{ route('pay', $order->number) }}" class="dn-btn dn-btn-red dn-btn-lg">{{ __('dn.pay.retry') }}</a>
      @endif

      <div class="dn-payp-alt">
        <a href="{{ route('account') }}" class="dn-link">{{ __('dn.acc.orders') }}</a>
        @if ($store->whatsappLink())
          <a href="{{ $store->whatsappLink(__('dn.ty.id').' '.$order->number) }}" class="dn-link" target="_blank" rel="noopener">{{ __('dn.pay.help') }}</a>
        @endif
      </div>

      <div class="dn-panel">
        @include('partials.store.order-items', ['items' => $order->items])
        <div class="dn-sum"><div class="dn-sum-row"><span>{{ __('dn.cart.delivery') }}</span><span>{{ money($order->delivery_charge) }}</span></div><div class="dn-sum-row dn-sum-total"><span>{{ __('dn.cart.total') }}</span><strong>{{ money($order->total) }}</strong></div></div>
      </div>
    </div>
  </div></section>
@endsection

@if ($checkout)
  @push('scripts')
    <script src="https://checkout.razorpay.com/v1/checkout.js" defer></script>
    <script src="{{ asset('js/pay.js') }}" defer></script>
  @endpush
@endif
