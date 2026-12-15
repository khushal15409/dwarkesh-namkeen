@php
    $bag = $errors->getBag('password');
    $field = fn (string $name) => 'form-control'.($bag->has($name) ? ' is-invalid' : '');
@endphp
<div class="dn-acc-head"><h2>{{ __('dn.acc.security') }}</h2><p>{{ __('dn.acc.security.sub') }}</p></div>
<div class="dn-panel dn-form">
  <form method="POST" action="{{ route('account.password') }}" class="row g-3" novalidate>
    @csrf
    @method('PUT')
    <div class="col-12 col-md-6"><label class="form-label" for="pwCurrent">{{ __('dn.acc.pw.current') }}</label><input class="{{ $field('current_password') }}" id="pwCurrent" name="current_password" type="password" required autocomplete="current-password"><div class="invalid-feedback">{{ $bag->first('current_password') }}</div></div>
    <div class="w-100 d-none d-md-block"></div>
    <div class="col-md-6"><label class="form-label" for="pwNew">{{ __('dn.acc.newpass') }}</label><input class="{{ $field('password') }}" id="pwNew" name="password" type="password" minlength="8" required autocomplete="new-password" aria-describedby="pwHint"><div class="invalid-feedback">{{ $bag->first('password') }}</div><div id="pwHint" class="form-text">{{ __('dn.acc.pw.hint') }}</div></div>
    <div class="col-md-6"><label class="form-label" for="pwNew2">{{ __('dn.acc.confirm') }}</label><input class="form-control" id="pwNew2" name="password_confirmation" type="password" minlength="8" required autocomplete="new-password"></div>
    <div class="col-12"><button class="dn-btn dn-btn-red" type="submit">{{ __('dn.acc.pw.save') }}</button></div>
  </form>
</div>
