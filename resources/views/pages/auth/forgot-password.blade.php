@extends('layouts.app')

@section('title', __('dn.acc.forgot.title'))

@section('content')
  @include('partials.store.page-head', ['title' => __('dn.acc.forgot.title'), 'crumbs' => [[route('account'), __('dn.acc.title')]]])
  <section class="dn-page dn-account-page"><div class="container-lg"><div class="row justify-content-center"><div class="col-md-8 col-lg-6">
    <form class="dn-panel dn-form" method="POST" action="{{ route('password.email') }}">
      @csrf
      <h2 class="dn-panel-title">{{ __('dn.acc.forgot.title') }}</h2>
      <p class="text-muted">{{ __('dn.acc.forgot.sub') }}</p>
      <div class="mb-4"><label class="form-label" for="fpEmail">{{ __('dn.acc.email') }}</label><input class="form-control{{ $errors->has('email') ? ' is-invalid' : '' }}" id="fpEmail" name="email" type="email" value="{{ old('email') }}" required autocomplete="email"><div class="invalid-feedback">{{ $errors->first('email') }}</div></div>
      <button class="dn-btn dn-btn-red dn-btn-lg w-100" type="submit">{{ __('dn.acc.forgot.send') }}</button>
      @if (session('status'))<div class="dn-msg-box is-ok mt-3" role="status">{{ session('status') }}</div>@endif
      <p class="mt-3 mb-0 text-center"><a href="{{ route('account') }}" class="dn-link">{{ __('dn.acc.back') }}</a></p>
    </form>
  </div></div></div></section>
@endsection
