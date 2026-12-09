@extends('layouts.app')

@section('page', 'home')
@section('page_title', 'brand')

@section('content')
    @include('home.sections.hero')
    @include('home.sections.best-sellers')
    @include('home.sections.promo-banners')
    @include('home.sections.featured-products')
    @include('home.sections.newsletter')
    @include('home.sections.popular-products')
    @include('home.sections.latest-products')
    @include('home.sections.blog')
    @include('home.sections.benefits')
@endsection

@push('scripts')
<script>
  if (window.Swiper) new Swiper('.dn-hero-swiper', {
    loop: true,
    speed: 900,
    effect: 'fade',
    fadeEffect: { crossFade: true },
    autoplay: { delay: 5500, disableOnInteraction: false, pauseOnMouseEnter: true },
    pagination: { el: '.dn-hero-pagination', clickable: true },
    navigation: { prevEl: '.dn-hero-prev', nextEl: '.dn-hero-next' }
  });
</script>
@endpush
