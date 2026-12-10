<section class="py-5 dn-ben">
  <div class="container-lg">
    <div class="row row-cols-2 row-cols-md-3 row-cols-xl-5 g-3 g-md-4 justify-content-center">
      @foreach (range(1, 5) as $i)
        <div class="col">
          <div class="dn-ben-card">
            <img class="dn-ben-icon" src="{{ asset('images/benefits/icon-' . $i . '.png') }}" alt="" width="318" height="198" loading="lazy">
            <h3 class="dn-ben-title">{{ __('dn.ben.'.$i, ['min' => $store->get('min_order')]) }}</h3>
            <span class="dn-ben-line" aria-hidden="true"></span>
            <p class="dn-ben-text">{{ __('dn.ben.'.$i.'d') }}</p>
            <img class="dn-ben-deco" src="{{ asset('images/benefits/deco-' . $i . '.png') }}" alt="" width="392" height="114" loading="lazy">
          </div>
        </div>
      @endforeach
    </div>
  </div>
</section>
