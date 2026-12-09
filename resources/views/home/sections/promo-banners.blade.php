<section class="py-4 dn-promo">
  <div class="container-lg"><div class="row"><div class="col-md-12">
    <div class="banner-blocks">
      {{-- 1. Big banner – special namkeen collection --}}
      <div class="banner-ad dn-promo-card dn-promo-green large block-1" style="background-image:url('{{ asset('images/promo-1.jpg') }}')">
        <div class="dn-promo-content">
          <span class="dn-promo-eyebrow" data-i18n="promo.1e"></span>
          <h3 class="dn-promo-title" data-i18n="promo.1"></h3>
          <p class="dn-promo-desc" data-i18n="promo.1d"></p>
          <ul class="dn-promo-points">
            <li data-i18n="promo.p1"></li>
            <li data-i18n="promo.p2"></li>
            <li data-i18n="promo.p3"></li>
          </ul>
          <a href="{{ url('shop.html') }}" class="dn-promo-btn"><span data-i18n="shop.now"></span> <span aria-hidden="true">&rarr;</span></a>
        </div>
      </div>
      {{-- 2. Family combo / gift pack --}}
      <div class="banner-ad dn-promo-card dn-promo-green block-2" style="background-image:url('{{ asset('images/promo-2.jpg') }}')">
        <div class="dn-promo-content">
          <span class="dn-promo-eyebrow" data-i18n="promo.2e"></span>
          <h3 class="dn-promo-title" data-i18n="promo.2"></h3>
          <p class="dn-promo-desc" data-i18n="promo.2d"></p>
          <a href="{{ url('shop.html?cat=giftpack') }}" class="dn-promo-btn"><span data-i18n="shop.now"></span> <span aria-hidden="true">&rarr;</span></a>
        </div>
      </div>
      {{-- 3. Festival offers --}}
      <div class="banner-ad dn-promo-card dn-promo-red block-3" style="background-image:url('{{ asset('images/promo-3.jpg') }}')">
        <div class="dn-promo-content">
          <span class="dn-promo-eyebrow" data-i18n="promo.3e"></span>
          <h3 class="dn-promo-title" data-i18n="promo.3"></h3>
          <p class="dn-promo-desc" data-i18n="promo.3d"></p>
          <a href="{{ url('shop.html?offers=1') }}" class="dn-promo-btn"><span data-i18n="shop.now"></span> <span aria-hidden="true">&rarr;</span></a>
        </div>
      </div>
    </div>
  </div></div></div>
</section>
