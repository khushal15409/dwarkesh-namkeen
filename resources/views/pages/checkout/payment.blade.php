{{-- Payment methods switched on in Store settings → Payments (online needs the Razorpay keys). --}}
@php($chosen = in_array(old('pay'), $methods, true) ? old('pay') : $methods[0])
<section class="dn-co-card">
  <header class="dn-co-head"><span class="dn-co-ic"><x-store.icon name="wallet" :size="20" /></span><h2>{{ __('dn.co.payment') }}</h2></header>
  <div class="dn-co-pays" role="radiogroup" aria-label="{{ __('dn.co.payment') }}">
    @if (in_array('online', $methods, true))
      <label class="dn-co-pay" for="payOnline">
        <input type="radio" name="pay" id="payOnline" value="online" @checked($chosen === 'online')>
        <span class="dn-co-pay-ic"><x-store.icon name="shield" :size="24" /></span>
        <span class="dn-co-pay-txt"><strong>{{ __('dn.pay.online') }}</strong><small>{{ __('dn.co.online.sub') }}</small>
          <span class="dn-co-pay-marks" aria-hidden="true">@include('partials.store.pay-marks')</span></span>
        <span class="dn-co-pay-dot" aria-hidden="true"></span>
      </label>
    @endif
    @if (in_array('cod', $methods, true))
      <label class="dn-co-pay" for="payCod">
        <input type="radio" name="pay" id="payCod" value="cod" @checked($chosen === 'cod')>
        <span class="dn-co-pay-ic"><x-store.icon name="cash" :size="24" /></span>
        <span class="dn-co-pay-txt"><strong>{{ __('dn.pay.cod') }}</strong><small>{{ __('dn.co.cod.sub') }}</small></span>
        <span class="dn-co-pay-dot" aria-hidden="true"></span>
      </label>
    @endif
  </div>
  @error('pay')<p class="dn-co-pay-err" role="alert">{{ $message }}</p>@enderror
</section>
