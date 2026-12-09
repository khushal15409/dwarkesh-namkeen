@extends('layouts.app')
@section('content')
  <div id="dnHead"></div>
  <section class="dn-page dn-pd-page"><div class="container-lg" id="dnProduct"></div></section>
  <section id="related-products" class="products-carousel dn-related">
    <div class="container-lg overflow-hidden pb-5">
      <div class="section-header d-flex flex-wrap justify-content-between align-items-center my-4">
        <h2 class="section-title" data-i18n="sec.related"></h2>
        <div class="swiper-buttons">
          <button class="swiper-prev products-carousel-prev btn btn-primary" aria-label="Previous">❮</button>
          <button class="swiper-next products-carousel-next btn btn-primary" aria-label="Next">❯</button>
        </div>
      </div>
      <div class="swiper"><div class="swiper-wrapper" id="dnRelated"></div></div>
    </div>
  </section>
@endsection
