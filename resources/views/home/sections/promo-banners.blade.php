@php($cards = app(\App\Services\SiteContent::class)->banners('promo'))
@if ($cards->isNotEmpty())
<section class="py-4 dn-promo">
  <div class="container-lg"><div class="row"><div class="col-md-12">
    <div class="banner-blocks">
      @foreach ($cards as $card)
        <div class="banner-ad dn-promo-card dn-promo-{{ $card->tone }} block-{{ $loop->iteration }}{{ $loop->first ? ' large' : '' }}" style="background-image:url('{{ $card->imageUrl() }}')">
          <div class="dn-promo-content">
            @if ($eyebrow = $card->tr('eyebrow'))
              <span class="dn-promo-eyebrow">{{ $eyebrow }}</span>
            @endif
            <h3 class="dn-promo-title">{{ $card->tr('title') }}</h3>
            @if ($text = $card->tr('text'))
              <p class="dn-promo-desc">{{ str_replace(':min', $store->get('min_order'), $text) }}</p>
            @endif
            @if ($points = $card->points())
              <ul class="dn-promo-points">
                @foreach ($points as $point)
                  <li>{{ $point }}</li>
                @endforeach
              </ul>
            @endif
            <a href="{{ $card->href() }}" class="dn-promo-btn"><span>{{ $card->tr('cta') ?: __('dn.shop.now') }}</span> <span aria-hidden="true">&rarr;</span></a>
          </div>
        </div>
      @endforeach
    </div>
  </div></div></div>
</section>
@endif
