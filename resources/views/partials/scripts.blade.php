    <script src="{{ asset('js/jquery-1.11.0.min.js') }}"></script>
    <script src="{{ asset('vendor/swiper/swiper-bundle.min.js') }}"></script>
    <script src="{{ asset('vendor/bootstrap/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('js/plugins.js') }}"></script>
    <script src="{{ asset('js/sprite.js') }}"></script>
    <script src="{{ asset('js/data.js') }}"></script>
    <script>
      Object.assign(DN.config, @json($storeConfig));
      DN.categories = @json($catalogue['categories']).map(function (c) { c.img = c.img || DN_CAT_IMG; return c; });
      DN.products = @json($catalogue['products']);
    </script>
    <script src="{{ asset('js/i18n.js') }}"></script>
    <script src="{{ asset('js/i18n-content.js') }}"></script>
    <script>I18N.extend(@json($catalogue['i18n']));</script>
    <script src="{{ asset('js/store.js') }}"></script>
    <script src="{{ asset('js/layout.js') }}"></script>
    <script src="{{ asset('js/pages.js') }}"></script>
    <script src="{{ asset('js/script.js') }}"></script>
    @stack('scripts')
