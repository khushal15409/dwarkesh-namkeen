{{-- Progress: cart done, details current, order placed next. --}}
<ol class="dn-co-steps" aria-label="{{ __('dn.nav.checkout') }}">
  <li class="is-done"><a href="{{ route('cart') }}"><span><x-store.icon name="check" :size="16" :stroke="3" /></span>{{ __('dn.co.step.cart') }}</a></li>
  <li class="is-current" aria-current="step"><span>2</span>{{ __('dn.co.step.details') }}</li>
  <li><span>3</span>{{ __('dn.co.step.done') }}</li>
</ol>
