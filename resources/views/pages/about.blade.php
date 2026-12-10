@extends('layouts.app')

@php($title = $page?->tr('title') ?: __('dn.about.title'))

@section('title', $title)

@section('content')
  @include('partials.store.page-head', ['title' => $title])
  <section class="dn-page dn-about">
    <div class="container-lg">
      <div class="row align-items-center g-5">
        <div class="col-lg-6">
          <span class="dn-eyebrow">{{ $title }}</span>
          <h2 class="dn-about-lead">{{ $page?->text('lead') }}</h2>
          <p class="dn-about-p">{{ $page?->text('intro') }}</p>
          <p class="dn-about-p">{{ $page?->text('body') }}</p>
          <p class="small text-muted">{{ $page?->text('note') }}</p>
          <div class="d-flex flex-wrap gap-3 mt-4">
            <a href="{{ route('shop') }}" class="dn-btn dn-btn-red">{{ __('dn.hero.cta') }}</a>
            <a href="{{ route('contact') }}" class="dn-btn dn-btn-outline">{{ __('dn.ct.title') }}</a>
          </div>
        </div>
        <div class="col-lg-6">
          <div class="dn-about-img"><img src="{{ asset('images/promo-1.jpg') }}" alt="Dwarkesh Namkeen" width="959" height="696" loading="lazy"></div>
        </div>
      </div>
      <div class="row row-cols-2 row-cols-lg-4 g-4 mt-4" id="dnVals">
        {{-- Highlight n uses benefit icon m. --}}
        @foreach ([0 => 5, 1 => 3, 2 => 2, 3 => 1] as $n => $icon)
          <div class="col"><div class="dn-val"><img src="{{ asset('images/benefits/icon-'.$icon.'.png') }}" alt="" width="318" height="198" loading="lazy"><h3>{{ ($page?->text('values') ?? [])[$n] ?? '' }}</h3></div></div>
        @endforeach
      </div>
    </div>
  </section>
@endsection
