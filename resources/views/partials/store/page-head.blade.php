{{-- Inner page banner with breadcrumbs. $crumbs: list of [url, label] between Home and this page. --}}
<section class="dn-phead"><img class="dn-phead-mandala" src="{{ asset('images/footer/mandala.png') }}" alt="" aria-hidden="true">
  <img class="dn-phead-bowl" src="{{ asset('images/footer/bowl-right.png') }}" alt="" aria-hidden="true">
  <div class="container-lg dn-phead-in"><h1 class="dn-phead-title">{{ $title }}</h1>
    <nav aria-label="breadcrumb"><ol class="dn-crumbs">
      <li><a href="{{ route('home') }}"><x-store.icon name="home" :size="16" :stroke="2.2" />{{ __('dn.nav.home') }}</a><span class="dn-crumb-sep" aria-hidden="true">›</span></li>
      @foreach ($crumbs ?? [] as [$href, $label])
        <li><a href="{{ $href }}">{{ $label }}</a><span class="dn-crumb-sep" aria-hidden="true">›</span></li>
      @endforeach
      <li aria-current="page">{{ $title }}</li>
    </ol></nav>
  </div>
</section>
