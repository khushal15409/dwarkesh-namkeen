@extends('layouts.app')
@section('content')
  <section class="dn-page dn-404">
    <div class="container-lg">
      <div class="dn-404-box">
        <img src="{{ asset('images/footer/bowl-right.png') }}" alt="" class="dn-404-img" width="340" height="186">
        <div class="dn-404-code">404</div>
        <h1 class="dn-404-title" data-i18n="err404"></h1>
        <p class="dn-404-text" data-i18n="err404d"></p>
        <div class="d-flex flex-wrap justify-content-center gap-3">
          <a href="index.html" class="dn-btn dn-btn-red" data-i18n="back.home"></a>
          <a href="shop.html" class="dn-btn dn-btn-outline" data-i18n="hero.cta"></a>
        </div>
      </div>
    </div>
  </section>
@endsection
