@extends('layouts.app')

@section('content')
    @include('home.sections.hero')
    @include('home.sections.best-sellers')
    @include('home.sections.promo-banners')
    @include('home.sections.carousel', ['id' => 'featured-products', 'title' => 'sec.featured', 'products' => $featured])
    @include('home.sections.newsletter')
    @include('home.sections.carousel', ['id' => 'popular-products', 'title' => 'sec.popular', 'products' => $popular])
    @include('home.sections.carousel', ['id' => 'latest-products', 'title' => 'sec.fresh', 'products' => $fresh])
    @include('home.sections.blog')
    @include('home.sections.benefits')
@endsection

@push('scripts')
<script src="{{ asset('js/home.js') }}"></script>
@endpush
