{{-- Guest: login and register tabs (register opens when its form came back with errors). --}}
@php
    $login = $errors->getBag('login');
    $register = $errors->getBag('register');
    $canRegister = (bool) $store->get('registration_open');
    $onRegister = $canRegister && $register->any();
    $field = fn ($bag, string $name) => 'form-control'.($bag->has($name) ? ' is-invalid' : '');
@endphp
<div class="row g-4 align-items-stretch mb-4">
  <div class="col-lg-5 d-none d-lg-block"><div class="dn-acc-art"><img src="{{ asset('images/promo-2.jpg') }}" alt="" loading="lazy"><div><h3>{{ __('dn.brand') }}</h3><p>{{ __('dn.ft.aboutText') }}</p></div></div></div>
  <div class="col-lg-7"><div class="dn-panel dn-form h-100">
    <ul class="nav dn-tabs dn-tabs-pill" role="tablist">
      <li class="nav-item"><button class="nav-link{{ $onRegister ? '' : ' active' }}" data-bs-toggle="tab" data-bs-target="#tabLogin" type="button" role="tab"><x-store.icon name="user" :size="18" />{{ __('dn.acc.login') }}</button></li>
      @if ($canRegister)
        <li class="nav-item"><button class="nav-link{{ $onRegister ? ' active' : '' }}" data-bs-toggle="tab" data-bs-target="#tabReg" type="button" role="tab">{{ __('dn.acc.register') }}</button></li>
      @endif
    </ul>
    <div class="tab-content pt-4">
      <div class="tab-pane fade{{ $onRegister ? '' : ' show active' }}" id="tabLogin" role="tabpanel">
        <form method="POST" action="{{ route('login.store') }}">
          @csrf
          <div class="mb-3"><label class="form-label" for="loginEmail">{{ __('dn.acc.loginid') }}</label><input class="{{ $field($login, 'email') }}" id="loginEmail" name="email" type="text" autocapitalize="none" spellcheck="false" value="{{ $onRegister ? '' : old('email') }}" required autocomplete="email"><div class="invalid-feedback">{{ $login->first('email') }}</div></div>
          <div class="mb-3"><label class="form-label" for="loginPw">{{ __('dn.acc.password') }}</label><input class="{{ $field($login, 'password') }}" id="loginPw" name="password" type="password" required autocomplete="current-password"><div class="invalid-feedback">{{ $login->first('password') }}</div></div>
          <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
            <div class="form-check"><input class="form-check-input" type="checkbox" name="remember" value="1" id="loginRemember"><label class="form-check-label" for="loginRemember">{{ __('dn.acc.remember') }}</label></div>
            <a href="{{ route('password.request') }}" class="dn-link">{{ __('dn.acc.forgot') }}</a>
          </div>
          <button class="dn-btn dn-btn-red dn-btn-lg w-100" type="submit">{{ __('dn.acc.login') }}</button>
        </form>
      </div>
      @if ($canRegister)
      <div class="tab-pane fade{{ $onRegister ? ' show active' : '' }}" id="tabReg" role="tabpanel">
        <form method="POST" action="{{ route('register') }}">
          @csrf
          <div class="mb-3"><label class="form-label" for="regName">{{ __('dn.co.name') }}</label><input class="{{ $field($register, 'name') }}" id="regName" name="name" value="{{ $onRegister ? old('name') : '' }}" required autocomplete="name"><div class="invalid-feedback">{{ $register->first('name') }}</div></div>
          <div class="row g-3 mb-3">
            <div class="col-sm-6"><label class="form-label" for="regEmail">{{ __('dn.acc.email') }}</label><input class="{{ $field($register, 'email') }}" id="regEmail" name="email" type="email" value="{{ $onRegister ? old('email') : '' }}" required autocomplete="email"><div class="invalid-feedback">{{ $register->first('email') }}</div></div>
            <div class="col-sm-6"><label class="form-label" for="regPhone">{{ __('dn.co.phone') }}</label><input class="{{ $field($register, 'phone') }}" id="regPhone" name="phone" value="{{ $onRegister ? old('phone') : '' }}" inputmode="numeric" maxlength="10" required autocomplete="tel"><div class="invalid-feedback">{{ $register->first('phone') }}</div></div>
          </div>
          <div class="row g-3 mb-4">
            <div class="col-sm-6"><label class="form-label" for="regPw">{{ __('dn.acc.password') }}</label><input class="{{ $field($register, 'password') }}" id="regPw" name="password" type="password" minlength="8" required autocomplete="new-password"><div class="invalid-feedback">{{ $register->first('password') }}</div></div>
            <div class="col-sm-6"><label class="form-label" for="regPw2">{{ __('dn.acc.confirm') }}</label><input class="form-control" id="regPw2" name="password_confirmation" type="password" minlength="8" required autocomplete="new-password"></div>
          </div>
          <button class="dn-btn dn-btn-red dn-btn-lg w-100" type="submit">{{ __('dn.acc.register') }}</button>
        </form>
      </div>
      @endif
    </div>
  </div></div>
</div>
