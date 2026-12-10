<div class="dn-topbar"><div class="dn-topbar-in">
  <ul class="dn-top-list">
    <li><span class="dn-top-ic dn-top-truck"><x-store.icon name="truck" :size="26" :stroke="1.7" /></span>{{ __('dn.top.delivery') }}</li>
    <li class="d-none d-md-flex"><span class="dn-top-ic"><x-store.icon name="cart" :size="24" :stroke="1.7" /></span><b class="dn-top-hl">{{ __('dn.top.min', ['min' => $store->get('min_order')]) }}</b></li>
    <li class="d-none d-lg-flex"><span class="dn-top-ic dn-top-leaf"><x-store.icon name="leaf" :size="22" :stroke="1.5" /></span>{{ __('dn.top.fresh') }}</li>
    @if ($store->phoneHref())
      <li class="d-none d-xxl-flex"><a href="{{ $store->phoneHref() }}">{{ __('dn.top.call') }}: {{ $store->get('phone') }}</a></li>
    @endif
  </ul>
  <div class="dn-top-lang">@include('partials.store.lang-switch')</div>
</div></div>
