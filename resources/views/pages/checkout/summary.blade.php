{{-- Order summary with totals, warnings and the place-order button. --}}
<div class="dn-co-card dn-co-sum">
  <header class="dn-co-sum-head">
    <h2>{{ __('dn.co.summary') }} <small>{{ __('dn.co.items', ['n' => $cart['lines']->sum('qty')]) }}</small></h2>
    <a href="{{ route('cart') }}" class="dn-link">{{ __('dn.co.edit') }}</a>
  </header>
  <div class="dn-co-items" id="coSum">
    @foreach ($cart['lines'] as $line)
      <div class="dn-co-item"><img src="{{ $line['product']->imageUrl() }}" alt="" width="54" height="54"><span class="dn-co-q">{{ $line['qty'] }}</span><div><strong>{{ $line['product']->name() }}</strong><small>{{ __('dn.w.'.$line['weight']) }}</small></div><span>{{ money($line['total']) }}</span></div>
    @endforeach
  </div>
  <div class="dn-sum">@include('partials.store.sum-rows')</div>

  <div id="coAlert" role="alert">
    @unless ($cart['minOk'])<div class="dn-msg-box is-warn">{{ __('dn.cart.minmsg', ['min' => $cart['min'], 'rem' => $cart['remaining']]) }}</div>@endunless
    @if ($cart['serviceable'] === false)<div class="dn-msg-box is-bad">{{ __('dn.pin.bad') }}</div>@endif
    @if ($cart['serviceable'] === null)<div class="dn-msg-box is-info">{{ __('dn.pin.invalid') }}</div>@endif
    @if (session('checkout_error'))<div class="dn-msg-box is-bad">{{ session('checkout_error') }}</div>@endif
    @if ($errors->hasAny(['key', 'name', 'phone', 'email', 'address', 'notes']))<div class="dn-msg-box is-bad">{{ $errors->has('key') ? $errors->first('key') : __('dn.co.err.form') }}</div>@endif
  </div>

  <button class="dn-btn dn-btn-red dn-btn-lg w-100 mt-3" id="coBtn" type="submit" data-place @disabled(! $canPlace)><x-store.icon name="check" :stroke="2.4" />{{ __('dn.co.place') }} · {{ money($cart['total']) }}</button>
  <p class="dn-co-safe"><x-store.icon name="shield" :size="16" />{{ __('dn.co.secure') }}</p>
  <p class="dn-co-confirm">{{ __('dn.co.demo') }}</p>
</div>
