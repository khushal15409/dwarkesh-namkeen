@php($slides = app(\App\Services\SiteContent::class)->banners('hero'))
@if ($slides->isNotEmpty())
<section class="dn-hero-slider position-relative">
  <div class="swiper dn-hero-swiper">
    <div class="swiper-wrapper">
      @foreach ($slides as $slide)
        <div class="swiper-slide dn-slide dn-slide--{{ $slide->tone }}">
          <div class="dn-slide-bg" style="background-image: url('{{ $slide->imageUrl() }}');"></div>
          <div class="container-lg h-100">
            <div class="dn-slide-text">
              <h1 class="dn-anim dn-anim-1">{{ $slide->tr('title') }}</h1>
              @if ($text = $slide->tr('text'))
                <p class="dn-anim dn-anim-2">{{ str_replace(':min', $store->get('min_order'), $text) }}</p>
              @endif
              @if ($cta = $slide->tr('cta'))
                <a href="{{ $slide->href() }}" class="btn dn-slide-btn dn-anim dn-anim-3">{{ $cta }} <span aria-hidden="true">&rarr;</span></a>
              @endif
            </div>
          </div>
        </div>
      @endforeach
    </div>
    @if ($slides->count() > 1)
      <button class="dn-hero-prev" aria-label="{{ __('dn.hero.prev') }}">&#10094;</button>
      <button class="dn-hero-next" aria-label="{{ __('dn.hero.next') }}">&#10095;</button>
      <div class="swiper-pagination dn-hero-pagination"></div>
    @endif
  </div>
</section>
@endif
