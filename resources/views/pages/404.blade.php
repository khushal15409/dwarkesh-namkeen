@extends('layouts.app')

@section('title', __('dn.err404'))

@section('content')
  <section class="dn-page dn-404">
    <div class="container-lg">
      <div class="dn-404-box">
        <img src="{{ asset('images/footer/bowl-right.png') }}" alt="" class="dn-404-img" width="340" height="186">
        <div class="dn-404-code">404</div>
        <h1 class="dn-404-title">{{ __('dn.err404') }}</h1>
        <p class="dn-404-text">{{ __('dn.err404d') }}</p>
        <div class="d-flex flex-wrap justify-content-center gap-3">
          <a href="{{ route('home') }}" class="dn-btn dn-btn-red">{{ __('dn.back.home') }}</a>
          <a href="{{ route('shop') }}" class="dn-btn dn-btn-outline">{{ __('dn.hero.cta') }}</a>
        </div>
      </div>
    </div>
  </section>
@endsection
