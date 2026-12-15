    <script src="{{ asset('js/jquery-1.11.0.min.js') }}"></script>
    <script src="{{ asset('vendor/swiper/swiper-bundle.min.js') }}"></script>
    <script src="{{ asset('vendor/bootstrap/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('js/plugins.js') }}"></script>
    <script src="{{ asset('js/script.js') }}"></script>
    {{-- Texts the enhancement script shows when a pack changes or an action finishes without a reload. --}}
    <script>window.DN_T = {!! json_encode([
        'out' => __('dn.card.out'),
        'low' => __('dn.card.low', ['n' => '__N__']),
        'off' => __('dn.card.off', ['n' => '__N__']),
        'per' => __('dn.pd.per', ['w' => '__W__']),
        'instock' => __('dn.pd.instock'),
        'viewCart' => __('dn.cart.view'),
        'cartUrl' => route('cart'),
        'close' => __('dn.aria.close'),
        'placing' => __('dn.co.placing'),
        'failed' => __('dn.co.err.net'),
    ], JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!};</script>
    <script src="{{ asset('js/store.js') }}"></script>
    @stack('scripts')
