@extends('layouts.app')

@section('title', $title)

@php
    $sideLink = fn (bool $active, string $extra = '') => 'dn-side-link'.($active ? ' active' : '').$extra;
@endphp

@section('content')
  @include('partials.store.page-head', ['title' => $title, 'crumbs' => $category || $offers ? [[route('shop'), __('dn.nav.shop')]] : []])
  <section class="dn-page dn-shop">
    <div class="container-lg">
      <div class="row g-4">
        <aside class="col-lg-3" aria-label="Categories">
          <div class="dn-panel dn-side" id="dnSide">
            <h3 class="dn-side-title">{{ __('dn.nav.cats') }}</h3>
            <ul class="dn-side-list">
              <li><a class="{{ $sideLink(! $category && ! $offers) }}" href="{{ route('shop') }}"><span class="dn-side-all"><x-store.icon name="bag" :size="18" /></span><span>{{ __('dn.nav.all') }}</span><em>{{ $total }}</em></a></li>
              @foreach ($categories as $c)
                <li><a class="{{ $sideLink($category?->is($c) ?? false) }}" href="{{ $c->url() }}"><img src="{{ $c->thumbUrl() }}" alt="" width="34" height="34" loading="lazy"><span>{{ $c->name() }}</span><em>{{ $counts[$c->id] ?? 0 }}</em></a></li>
              @endforeach
              <li><a class="{{ $sideLink($offers, ' dn-side-offerlink') }}" href="{{ route('shop', ['offers' => 1]) }}"><span class="dn-side-all dn-side-offer"><x-store.icon name="tag" :size="18" /></span><span>{{ __('dn.nav.offers') }}</span></a></li>
            </ul>
          </div>
        </aside>
        <div class="col-lg-9">
          <div class="dn-toolbar">
            <span id="dnCount" class="dn-toolbar-count"><b>{{ $products->count() }}</b> {{ trim(__('dn.shop.results', ['n' => ''])) }}</span>
            <form class="dn-toolbar-sort" method="get" action="{{ $category?->url() ?? route('shop') }}">
              @foreach (array_filter(['q' => $q, 'offers' => $offers ? 1 : null]) as $name => $value)
                <input type="hidden" name="{{ $name }}" value="{{ $value }}">
              @endforeach
              <label for="dnSort">{{ __('dn.shop.sort') }}</label>
              <select id="dnSort" name="sort" class="dn-select" data-dn-autosubmit>
                @foreach (\App\Http\Controllers\ShopController::SORTS as $value => $label)
                  <option value="{{ $value }}" @selected($value === $sort)>{{ __('dn.'.$label) }}</option>
                @endforeach
              </select>
              <noscript><button type="submit" class="dn-btn dn-btn-outline">{{ __('dn.shop.apply') }}</button></noscript>
            </form>
          </div>
          <div class="product-grid row row-cols-2 row-cols-md-3 row-cols-xxl-4 g-3 g-md-4" id="dnGrid">
            @forelse ($products as $product)
              <x-store.product-card :product="$product" />
            @empty
              <div class="col-12"><x-store.empty icon="bag" :text="__('dn.shop.none')" :href="route('shop')" :button="__('dn.nav.all')" /></div>
            @endforelse
          </div>
        </div>
      </div>
    </div>
  </section>
@endsection
