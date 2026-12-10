@extends('layouts.app')

@php
    $title = $page?->tr('title') ?: __('dn.pol.'.$slug);
    // A page saved in the admin shows its own notice (may be empty); the draft line only before that.
    $note = $page ? $page->text('note') : __('dn.pol.draft');
    $points = array_map(fn ($p) => str_replace('{min}', $store->get('min_order'), $p), $page?->text('points') ?? []);
@endphp

@section('title', $title)

@section('content')
  @include('partials.store.page-head', ['title' => $title])
  <section class="dn-page">
    <div class="container-lg">
      <div class="row g-4">
        <aside class="col-lg-3"><nav class="dn-panel dn-side" id="dnPolicyNav" aria-label="Policies">
          <h3 class="dn-side-title">{{ __('dn.ft.policies') }}</h3>
          <ul class="dn-side-list">
            @foreach (\App\Http\Controllers\PageController::POLICIES as $url => [$key, $icon])
              <li><a class="dn-side-link{{ $key === $slug ? ' active' : '' }}" href="{{ route('policy', $url) }}" @if ($key === $slug) aria-current="page" @endif><span class="dn-side-all"><x-store.icon :name="$icon" :size="18" /></span><span>{{ __('dn.pol.'.$key) }}</span></a></li>
            @endforeach
          </ul>
        </nav></aside>
        <div class="col-lg-9"><div class="dn-panel" id="dnPolicy">
          <h2 class="dn-panel-title">{{ $title }}</h2>
          @if ($note)<div class="dn-note mb-4">{{ $note }}</div>@endif
          <ul class="dn-checklist">
            @foreach ($points as $point)
              <li><x-store.icon name="check" :size="18" :stroke="2.6" /><span>{{ $point }}</span></li>
            @endforeach
          </ul>
          <div class="dn-policy-help"><x-store.icon name="phone" :size="22" /><span>{{ __('dn.ct.sub') }}</span><a href="{{ route('contact') }}" class="dn-btn dn-btn-red">{{ __('dn.ct.title') }}</a></div>
        </div></div>
      </div>
    </div>
  </section>
@endsection
