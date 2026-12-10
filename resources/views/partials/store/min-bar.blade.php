@php($pct = min(100, (int) round($cart['subtotal'] * 100 / max(1, $cart['min']))))
<div class="dn-minbar{{ $cart['minOk'] ? ' is-ok' : '' }}">
  <div class="dn-minbar-text">@if ($cart['minOk'])<x-store.icon name="check" :size="16" :stroke="2.6" />{{ __('dn.cart.minok', ['min' => $cart['min']]) }}@else{{ __('dn.cart.minmsg', ['min' => $cart['min'], 'rem' => $cart['remaining']]) }}@endif</div>
  <div class="dn-minbar-track"><span style="width:{{ $pct }}%"></span></div>
</div>
