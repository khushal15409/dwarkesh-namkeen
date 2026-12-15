@extends('layouts.app')

@section('title', __('dn.nav.checkout'))
@section('reload', '1')

@push('styles')
  <link rel="stylesheet" href="{{ asset('css/checkout.css') }}">
@endpush

@php
    $field = fn (string $name) => 'form-control'.($errors->has($name) ? ' is-invalid' : '');
    $feedback = fn (string $name, string $fallback) => $errors->first($name) ?: __($fallback);
    $canPlace = $cart['minOk'] && $cart['serviceable'] !== false;
@endphp

@section('content')
  @include('partials.store.page-head', ['title' => __('dn.nav.checkout'), 'crumbs' => [[route('cart'), __('dn.nav.cart')]]])
  <section class="dn-page dn-co" id="dnCheckout"><div class="container-lg">
    @if ($cart['lines']->isEmpty())
      <x-store.empty icon="bag" :text="__('dn.co.empty')" :href="route('shop')" :button="__('dn.cart.shopmore')" />
    @else
      @include('pages.checkout.steps')
      <form id="dnCoForm" class="dn-co-grid" method="POST" action="{{ route('orders.store') }}">
        @csrf
        <input type="hidden" name="key" value="{{ $key }}">
        <div class="dn-co-main">
          @include('pages.checkout.details')
          @include('pages.checkout.payment')
        </div>
        <aside class="dn-co-side">@include('pages.checkout.summary')</aside>
        <div class="dn-co-bar">
          <div><small>{{ __('dn.cart.total') }}</small><strong>{{ money($cart['total']) }}</strong></div>
          <button class="dn-btn dn-btn-red" type="submit" data-place @disabled(! $canPlace)>{{ __('dn.co.place') }}</button>
        </div>
      </form>
    @endif
  </div></section>
@endsection
