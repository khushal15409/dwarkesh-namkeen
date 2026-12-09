@extends('layouts.app')
@section('content')
  <div id="dnHead"></div>
  <section class="dn-page dn-shop">
    <div class="container-lg">
      <div class="row g-4">
        <aside class="col-lg-3" aria-label="Categories">
          <div class="dn-panel dn-side" id="dnSide"></div>
        </aside>
        <div class="col-lg-9">
          <div class="dn-toolbar">
            <span id="dnCount" class="dn-toolbar-count"></span>
            <div class="dn-toolbar-sort">
              <label for="dnSort" data-i18n="shop.sort"></label>
              <select id="dnSort" class="dn-select"></select>
            </div>
          </div>
          <div class="product-grid row row-cols-2 row-cols-md-3 row-cols-xxl-4 g-3 g-md-4" id="dnGrid"></div>
        </div>
      </div>
    </div>
  </section>
@endsection
