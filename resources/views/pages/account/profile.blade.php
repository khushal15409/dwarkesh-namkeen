@php($field = fn (string $name) => 'form-control'.($errors->has($name) ? ' is-invalid' : ''))
<div class="dn-acc-head"><h2>{{ __('dn.acc.profile') }}</h2><p>{{ __('dn.acc.profile.sub') }}</p></div>
<div class="dn-panel dn-form">
  <form method="POST" action="{{ route('account.update') }}" class="row g-3">
    @csrf
    @method('PUT')
    <div class="col-md-6"><label class="form-label" for="pfName">{{ __('dn.co.name') }}</label><input class="{{ $field('name') }}" id="pfName" name="name" value="{{ old('name', $user->name) }}" required autocomplete="name"><div class="invalid-feedback">{{ $errors->first('name') }}</div></div>
    <div class="col-md-6"><label class="form-label" for="pfEmail">{{ __('dn.acc.email') }}</label><input class="form-control" id="pfEmail" value="{{ $user->email }}" readonly></div>
    <div class="col-md-6"><label class="form-label" for="pfPhone">{{ __('dn.co.phone') }}</label><input class="{{ $field('phone') }}" id="pfPhone" name="phone" value="{{ old('phone', $user->phone) }}" inputmode="numeric" maxlength="10" required autocomplete="tel"><div class="invalid-feedback">{{ $errors->first('phone') }}</div></div>
    <div class="col-md-8"><label class="form-label" for="pfAddr">{{ __('dn.co.address') }}</label><textarea class="{{ $field('address') }}" id="pfAddr" name="address" rows="2" autocomplete="street-address">{{ old('address', $user->address) }}</textarea><div class="invalid-feedback">{{ $errors->first('address') }}</div></div>
    <div class="col-md-4"><label class="form-label" for="pfPin">{{ __('dn.co.pin') }}</label><input class="{{ $field('pincode') }}" id="pfPin" name="pincode" value="{{ old('pincode', $user->pincode) }}" inputmode="numeric" maxlength="6" autocomplete="postal-code"><div class="invalid-feedback">{{ $errors->first('pincode') }}</div></div>
    <div class="col-12"><button class="dn-btn dn-btn-red" type="submit">{{ __('dn.acc.save') }}</button></div>
  </form>
</div>
