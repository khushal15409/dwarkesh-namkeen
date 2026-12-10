{{-- Product carousel section (featured / popular / fresh). Swiper is set up by js/script.js. --}}
<section id="{{ $id }}" class="products-carousel">
  <div class="container-lg overflow-hidden py-5">
    <div class="row"><div class="col-md-12">
      <div class="section-header d-flex flex-wrap justify-content-between my-4">
        <h2 class="section-title">{{ __('dn.'.$title) }}</h2>
        <div class="d-flex align-items-center">
          <a href="{{ route('shop') }}" class="btn btn-primary me-2">{{ __('dn.view.all') }}</a>
          <div class="swiper-buttons">
            <button class="swiper-prev products-carousel-prev btn btn-primary" aria-label="Previous">❮</button>
            <button class="swiper-next products-carousel-next btn btn-primary" aria-label="Next">❯</button>
          </div>
        </div>
      </div>
    </div></div>
    <div class="row"><div class="col-md-12"><div class="swiper"><div class="swiper-wrapper">
      @foreach ($products as $product)
        <x-store.product-card :product="$product" mode="slide" />
      @endforeach
    </div></div></div></div>
  </div>
</section>
