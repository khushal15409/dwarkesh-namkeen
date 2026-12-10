@extends('layouts.app')

@section('title', __('dn.nav.checkout'))
@section('reload', '1')

@php
    $field = fn (string $name) => 'form-control'.($errors->has($name) ? ' is-invalid' : '');
    $feedback = fn (string $name, string $fallback) => $errors->first($name) ?: __($fallback);
    $city = $store->get('service_city') === 'Surat' ? __('dn.co.surat') : $store->get('service_city');
@endphp

@section('content')
  @include('partials.store.page-head', ['title' => __('dn.nav.checkout')])
  <section class="dn-page dn-checkout-page"><div class="container-lg" id="dnCheckout">
    @if ($cart['lines']->isEmpty())
      <x-store.empty icon="bag" :text="__('dn.co.empty')" :href="route('shop')" :button="__('dn.cart.shopmore')" />
    @else
      <form id="dnCoForm" class="row g-4" method="POST" action="{{ route('orders.store') }}">
        @csrf
        <input type="hidden" name="key" value="{{ $key }}">
        <div class="col-lg-7">
          <div class="dn-panel dn-form"><h3 class="dn-panel-title"><span class="dn-step">1</span>{{ __('dn.co.details') }}</h3><div class="row g-3">
            <div class="col-md-6"><label class="form-label" for="coName">{{ __('dn.co.name') }}</label><input class="{{ $field('name') }}" id="coName" name="name" value="{{ old('name', $user?->name) }}" autocomplete="name" required><div class="invalid-feedback">{{ $feedback('name', 'dn.co.err.name') }}</div></div>
            <div class="col-md-6"><label class="form-label" for="coPhone">{{ __('dn.co.phone') }}</label><input class="{{ $field('phone') }}" id="coPhone" name="phone" value="{{ old('phone', $user?->phone) }}" inputmode="numeric" maxlength="10" autocomplete="tel" required><div class="invalid-feedback">{{ $feedback('phone', 'dn.co.err.phone') }}</div></div>
            <div class="col-12"><label class="form-label" for="coEmail">{{ __('dn.co.email') }}</label><input class="{{ $field('email') }}" id="coEmail" name="email" type="email" value="{{ old('email', $user?->email) }}" autocomplete="email"><div class="invalid-feedback">{{ $feedback('email', 'dn.co.err.email') }}</div></div>
            <div class="col-12"><label class="form-label" for="coAddr">{{ __('dn.co.address') }}</label><textarea class="{{ $field('address') }}" id="coAddr" name="address" rows="3" autocomplete="street-address" required>{{ old('address', $user?->address) }}</textarea><div class="invalid-feedback">{{ $feedback('address', 'dn.co.err.addr') }}</div></div>
            <div class="col-md-6" id="coPin">@include('partials.store.pin-field', ['id' => 'coPin', 'inForm' => true])</div>
            <div class="col-md-6"><label class="form-label" for="coCity">{{ __('dn.co.city') }}</label><input class="form-control" id="coCity" value="{{ $city }}" readonly></div>
            <div class="col-12"><label class="form-label" for="coNote">{{ __('dn.co.note') }}</label><textarea class="{{ $field('notes') }}" id="coNote" name="notes" rows="2" maxlength="500">{{ old('notes') }}</textarea></div>
          </div></div>
          <div class="dn-panel mt-4"><h3 class="dn-panel-title"><span class="dn-step">2</span>{{ __('dn.co.payment') }}</h3><div class="dn-payopts">
            @foreach ([['payCod', 'cod', 'cash', 'pay.cod', true], ['payUpi', 'upi', 'phone', 'pay.upi', false], ['payCard', 'card', 'shield', 'pay.card', false]] as [$id, $value, $icon, $label, $on])
              <label class="dn-payopt{{ $on ? '' : ' is-off' }}" for="{{ $id }}"><input type="radio" name="pay" id="{{ $id }}" value="{{ $value }}" @checked($on) @disabled(! $on)><span class="dn-payopt-ic"><x-store.icon :name="$icon" :size="22" /></span><span class="dn-payopt-txt">{{ __('dn.'.$label) }}@unless ($on)<small>{{ __('dn.soon') }}</small>@endunless</span><span class="dn-payopt-dot"></span></label>
            @endforeach
          </div><div class="small text-muted mt-2">{{ __('dn.pay.soon') }}</div></div>
        </div>
        <div class="col-lg-5"><div class="dn-panel dn-sticky"><h3 class="dn-panel-title"><span class="dn-step">3</span>{{ __('dn.co.summary') }}</h3>
          <div id="coSum">
            <div class="dn-co-items">
              @foreach ($cart['lines'] as $line)
                <div class="dn-co-item"><img src="{{ $line['product']->imageUrl() }}" alt="" width="54" height="54"><span class="dn-co-q">{{ $line['qty'] }}</span><div><strong>{{ $line['product']->name() }}</strong><small>{{ __('dn.w.'.$line['weight']) }}</small></div><span>{{ money($line['total']) }}</span></div>
              @endforeach
            </div>
            <div class="dn-sum">@include('partials.store.sum-rows')</div>
          </div>
          <div id="coAlert" role="alert">
            @unless ($cart['minOk'])<div class="dn-msg-box is-warn">{{ __('dn.cart.minmsg', ['min' => $cart['min'], 'rem' => $cart['remaining']]) }}</div>@endunless
            @if ($cart['serviceable'] === false)<div class="dn-msg-box is-bad">{{ __('dn.pin.bad') }}</div>@endif
            @if ($cart['serviceable'] === null)<div class="dn-msg-box is-info">{{ __('dn.pin.invalid') }}</div>@endif
            @if (session('checkout_error'))<div class="dn-msg-box is-bad mt-3">{{ session('checkout_error') }}</div>@endif
            @if ($errors->hasAny(['key', 'name', 'phone', 'email', 'address', 'notes']))<div class="dn-msg-box is-bad mt-3">{{ $errors->has('key') ? $errors->first('key') : __('dn.co.err.form') }}</div>@endif
          </div>
          <button class="dn-btn dn-btn-red dn-btn-lg w-100 mt-3" id="coBtn" type="submit" @disabled(! $cart['minOk'] || $cart['serviceable'] === false)><x-store.icon name="check" :stroke="2.4" />{{ __('dn.co.place') }}</button>
          <p class="dn-note mt-3 mb-0">{{ __('dn.co.demo') }}</p>
        </div></div>
      </form>
    @endif
  </div></section>
@endsection
