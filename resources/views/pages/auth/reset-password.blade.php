@extends('layouts.app')

@section('title', __('dn.acc.forgot.title'))

@section('content')
  @include('partials.store.page-head', ['title' => __('dn.acc.forgot.title'), 'crumbs' => [[route('account'), __('dn.acc.title')]]])
  <section class="dn-page dn-account-page"><div class="container-lg"><div class="row justify-content-center"><div class="col-md-8 col-lg-6">
    <form class="dn-panel dn-form" method="POST" action="{{ route('password.store') }}">
      @csrf
      <input type="hidden" name="token" value="{{ $token }}">
      <h2 class="dn-panel-title">{{ __('dn.acc.forgot.title') }}</h2>
      <div class="mb-3"><label class="form-label" for="rpEmail">{{ __('dn.acc.email') }}</label><input class="form-control{{ $errors->has('email') ? ' is-invalid' : '' }}" id="rpEmail" name="email" type="email" value="{{ old('email', $email) }}" required autocomplete="email"><div class="invalid-feedback">{{ $errors->first('email') }}</div></div>
      <div class="row g-3 mb-4">
        <div class="col-sm-6"><label class="form-label" for="rpPw">{{ __('dn.acc.newpass') }}</label><input class="form-control{{ $errors->has('password') ? ' is-invalid' : '' }}" id="rpPw" name="password" type="password" minlength="8" required autocomplete="new-password"><div class="invalid-feedback">{{ $errors->first('password') }}</div></div>
        <div class="col-sm-6"><label class="form-label" for="rpPw2">{{ __('dn.acc.confirm') }}</label><input class="form-control" id="rpPw2" name="password_confirmation" type="password" minlength="8" required autocomplete="new-password"></div>
      </div>
      <button class="dn-btn dn-btn-red dn-btn-lg w-100" type="submit">{{ __('dn.acc.reset.btn') }}</button>
    </form>
  </div></div></div></section>
@endsection
