{{-- Only cash on delivery is offered until a payment gateway is connected. --}}
<section class="dn-co-card">
  <header class="dn-co-head"><span class="dn-co-ic"><x-store.icon name="wallet" :size="20" /></span><h2>{{ __('dn.co.payment') }}</h2></header>
  <label class="dn-co-pay" for="payCod">
    <input type="radio" name="pay" id="payCod" value="cod" checked>
    <span class="dn-co-pay-ic"><x-store.icon name="cash" :size="24" /></span>
    <span class="dn-co-pay-txt"><strong>{{ __('dn.pay.cod') }}</strong><small>{{ __('dn.co.cod.sub') }}</small></span>
    <span class="dn-co-pay-dot" aria-hidden="true"></span>
  </label>
</section>
