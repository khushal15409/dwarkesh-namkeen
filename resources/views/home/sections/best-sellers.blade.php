<section class="pb-5">
  <div class="container-lg">
    <div class="row"><div class="col-md-12">
      <div class="section-header d-flex flex-wrap justify-content-between my-4">
        <h2 class="section-title">{{ __('dn.sec.best') }}</h2>
        <div class="d-flex align-items-center"><a href="{{ route('shop') }}" class="btn btn-primary rounded-1">{{ __('dn.view.all') }}</a></div>
      </div>
    </div></div>
    <div class="row"><div class="col-md-12">
      <div class="product-grid row row-cols-2 row-cols-md-3 row-cols-xl-4 row-cols-xxl-5 g-3 g-md-4" id="dnBest">
        @foreach ($best as $product)
          <x-store.product-card :product="$product" />
        @endforeach
      </div>
    </div></div>
  </div>
</section>
