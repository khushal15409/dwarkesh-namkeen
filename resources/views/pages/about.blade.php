@extends('layouts.app')
@section('content')
  <div id="dnHead"></div>
  <section class="dn-page dn-about">
    <div class="container-lg">
      <div class="row align-items-center g-5">
        <div class="col-lg-6">
          <span class="dn-eyebrow" data-i18n="about.title"></span>
          <h2 class="dn-about-lead" data-i18n="about.lead"></h2>
          <p class="dn-about-p" data-i18n="about.p1"></p>
          <p class="dn-about-p" data-i18n-html="about.p2"></p>
          <p class="small text-muted" data-i18n="about.note"></p>
          <div class="d-flex flex-wrap gap-3 mt-4">
            <a href="shop.html" class="dn-btn dn-btn-red" data-i18n="hero.cta"></a>
            <a href="contact.html" class="dn-btn dn-btn-outline" data-i18n="ct.title"></a>
          </div>
        </div>
        <div class="col-lg-6">
          <div class="dn-about-img"><img src="{{ asset('images/promo-1.jpg') }}" alt="Dwarkesh Namkeen" width="959" height="696" loading="lazy"></div>
        </div>
      </div>
      <div class="row row-cols-2 row-cols-lg-4 g-4 mt-4" id="dnVals"></div>
    </div>
  </section>
@endsection
