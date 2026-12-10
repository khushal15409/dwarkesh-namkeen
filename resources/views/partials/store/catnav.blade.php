{{-- Full-width category strip; the list is repeated so the auto-scrolling loop never shows a gap. --}}
@php($activeCat = request()->routeIs('shop') ? request()->query('cat') : null)
<nav class="dn-catnav" aria-label="{{ __('dn.nav.all') }}"><div class="swiper dn-cat-strip"><div class="swiper-wrapper">
  @foreach ([1, 2] as $copy)
    @foreach ($categories as $c)
      <a class="swiper-slide dn-cat-chip{{ $activeCat === $c->slug ? ' active' : '' }}" href="{{ $c->url() }}" @if ($copy === 2) aria-hidden="true" tabindex="-1" @endif><img src="{{ $c->thumbUrl() }}" alt="" width="64" height="64" loading="lazy"><span>{{ $c->name() }}</span></a>
    @endforeach
  @endforeach
</div></div></nav>
