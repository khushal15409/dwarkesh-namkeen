{{-- Pincode box. On its own (cart) it is a form; inside the checkout form its button posts the form to the pincode check instead. --}}
@php
    $pin = old('pincode', $cart['pincode']);
    $msg = match (true) {
        $errors->has('pincode') => ['is-bad', $errors->first('pincode')],
        $cart['serviceable'] === true => ['is-ok', __('dn.pin.ok', ['c' => $store->deliveryChargeFor($cart['pincode'])])],
        $cart['serviceable'] === false => ['is-bad', __('dn.pin.bad')],
        default => null,
    };
@endphp
<label class="form-label" for="{{ $id }}In">{{ __('dn.co.pin') }}</label>
<div class="dn-pin"><x-store.icon name="pin" :size="20" /><input id="{{ $id }}In" name="pincode" inputmode="numeric" maxlength="6" autocomplete="postal-code" placeholder="{{ __('dn.pin.ph') }}" value="{{ $pin }}" @if ($inForm ?? false) required @endif><button type="submit" @if ($inForm ?? false) formaction="{{ route('cart.pincode') }}" formnovalidate @endif>{{ __('dn.pin.check') }}</button></div>
<div class="{{ $msg ? 'dn-msg '.$msg[0] : 'small mt-2' }}" id="{{ $id }}Msg" role="status">{{ $msg[1] ?? '' }}</div>
