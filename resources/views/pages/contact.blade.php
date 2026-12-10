@extends('layouts.app')

@section('title', __('dn.nav.contact'))

@php
    $soon = '<span class="text-muted">'.e(__('dn.soon')).'</span>';
    $min = ['min' => $store->get('min_order')];
    $field = fn (string $name) => 'form-control'.($errors->has($name) ? ' is-invalid' : '');
@endphp

@section('content')
  @include('partials.store.page-head', ['title' => __('dn.nav.contact')])
  <section class="dn-page dn-contact">
    <div class="container-lg">
      <div class="row g-4">
        <div class="col-lg-5">
          <div class="dn-panel h-100">
            <span class="dn-eyebrow">{{ __('dn.nav.contact') }}</span>
            <h2 class="dn-panel-title">{{ __('dn.ct.title') }}</h2>
            <p class="text-muted">{{ __('dn.ct.sub') }}</p>
            <div id="dnContactInfo"><ul class="dn-ci">
              <li><span class="dn-ci-ic"><x-store.icon name="phone" :size="22" /></span><div><small>{{ __('dn.ft.phone') }}</small><div>@if ($store->phoneHref())<a href="{{ $store->phoneHref() }}">{{ $store->get('phone') }}</a>@else{!! $soon !!}@endif</div></div></li>
              <li><span class="dn-ci-ic"><x-store.icon name="mail" :size="22" /></span><div><small>{{ __('dn.ft.email') }}</small><div>@if ($store->get('email'))<a href="mailto:{{ $store->get('email') }}">{{ $store->get('email') }}</a>@else{!! $soon !!}@endif</div></div></li>
              <li><span class="dn-ci-ic"><x-store.icon name="pin" :size="22" /></span><div><small>{{ __('dn.ft.address') }}</small><div>@if ($store->get('address')){{ $store->get('address') }}@else{!! $soon !!}@endif</div></div></li>
              <li><span class="dn-ci-ic"><x-store.icon name="map" :size="22" /></span><div><small>{{ __('dn.ct.area') }}</small><div>{{ __('dn.ct.city') }}</div></div></li>
            </ul>
            @if ($store->whatsappLink())<a href="{{ $store->whatsappLink('Hello Dwarkesh Namkeen') }}" target="_blank" rel="noopener" class="dn-btn dn-btn-green mt-2">{{ __('dn.app.wa') }}</a>@endif
            </div>
          </div>
        </div>
        <div class="col-lg-7">
          <form id="dnContactForm" class="dn-panel dn-form h-100" method="POST" action="{{ route('contact.send') }}">
            @csrf
            <h3 class="dn-panel-title">{{ __('dn.ct.send') }}</h3>
            <div class="row g-3">
              <div class="col-md-6"><label class="form-label" for="ctName">{{ __('dn.co.name') }}</label><input id="ctName" name="name" class="{{ $field('name') }}" value="{{ old('name') }}" required autocomplete="name"><div class="invalid-feedback">{{ $errors->first('name') }}</div></div>
              <div class="col-md-6"><label class="form-label" for="ctEmail">{{ __('dn.nl.email') }}</label><input id="ctEmail" name="email" type="email" class="{{ $field('email') }}" value="{{ old('email') }}" required autocomplete="email"><div class="invalid-feedback">{{ $errors->first('email') }}</div></div>
              <div class="col-12"><label class="form-label" for="ctMsg">{{ __('dn.ct.msg') }}</label><textarea id="ctMsg" name="msg" rows="6" class="{{ $field('msg') }}" required maxlength="2000">{{ old('msg') }}</textarea><div class="invalid-feedback">{{ $errors->first('msg') }}</div></div>
              <div class="col-12"><button class="dn-btn dn-btn-red" type="submit">{{ __('dn.ct.send') }}</button></div>
            </div>
            <div id="dnContactMsg" role="status">@if (session('contact_sent'))<div class="dn-msg-box is-ok mt-3">{{ __('dn.ct.sent') }}</div>@endif</div>
          </form>
        </div>
      </div>
      <div class="dn-panel mt-4" id="faq">
        <h3 class="dn-panel-title">{{ __('dn.ft.faq') }}</h3>
        <div class="accordion dn-faq" id="dnFaq">
          @foreach (app(\App\Services\SiteContent::class)->faqs() as $faq)
            @php($n = $loop->iteration)
            <div class="accordion-item"><h4 class="accordion-header"><button class="accordion-button{{ $n > 1 ? ' collapsed' : '' }}" type="button" data-bs-toggle="collapse" data-bs-target="#faq{{ $n }}" aria-expanded="{{ $n === 1 ? 'true' : 'false' }}">{{ str_replace(':min', $min['min'], $faq->tr('question')) }}</button></h4>
              <div id="faq{{ $n }}" class="accordion-collapse collapse{{ $n === 1 ? ' show' : '' }}" data-bs-parent="#dnFaq"><div class="accordion-body">{{ str_replace(':min', $min['min'], $faq->tr('answer')) }}</div></div></div>
          @endforeach
        </div>
      </div>
    </div>
  </section>
@endsection
