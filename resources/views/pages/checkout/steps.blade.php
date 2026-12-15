{{-- Progress: cart, details, order placed. Pass $step (1 on the cart page, 2 at checkout). --}}
@php($step = $step ?? 2)
<ol class="dn-co-steps" aria-label="{{ __('dn.nav.checkout') }}">
  @if ($step > 1)
    <li class="is-done"><a href="{{ route('cart') }}"><span><x-store.icon name="check" :size="16" :stroke="3" /></span>{{ __('dn.co.step.cart') }}</a></li>
  @else
    <li class="is-current" aria-current="step"><span>1</span>{{ __('dn.co.step.cart') }}</li>
  @endif
  <li @class(['is-current' => $step === 2]) @if ($step === 2) aria-current="step" @endif><span>2</span>{{ __('dn.co.step.details') }}</li>
  <li><span>3</span>{{ __('dn.co.step.done') }}</li>
</ol>
