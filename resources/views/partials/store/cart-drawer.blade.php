<div class="offcanvas offcanvas-end" data-bs-scroll="true" tabindex="-1" id="offcanvasCart" aria-labelledby="cartTitle">
  <div class="offcanvas-header justify-content-between"><h4 class="mb-0 fs-5 text-primary" id="cartTitle">{{ __('dn.cart.title') }} <span class="badge bg-primary rounded-pill dn-cart-count">{{ $cart['count'] }}</span></h4>
    <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="{{ __('dn.aria.close') }}"></button></div>
  <div class="offcanvas-body d-flex flex-column" id="dnCartDrawer">@include('partials.store.cart-drawer-content')</div>
</div>
