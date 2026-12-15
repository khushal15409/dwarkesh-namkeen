@php
    $brand = __('dn.brand');
    $title = View::hasSection('title') ? html_entity_decode(View::yieldContent('title'), ENT_QUOTES).' | '.$brand : $brand;
    // Page text first, then the admin's default for this language (Store settings → Branding & SEO), then the built-in text.
    $description = View::hasSection('description') ? html_entity_decode(View::yieldContent('description'), ENT_QUOTES)
        : ($store->seo('description') ?: 'સુરતનો અસલ અને વિશ્વાસપાત્ર નમકીન સ્વાદ. સેવ, ગાંઠિયા, ચેવડો, ફરસાણ, ચકરી, ખાખરા અને ગિફ્ટ પેક – સુરત શહેરમાં ડિલિવરી. Authentic Gujarati namkeen online in Surat.');
    $keywords = $store->seo('keywords') ?: 'Dwarkesh Namkeen, Gujarati namkeen, Surat namkeen, sev, gathiya, chevdo, farsan, online namkeen Surat, દ્વારકેશ નમકીન';
    $favicon = $store->imageUrl('favicon', 'images/favicon.png');
@endphp
    <title>{{ $title }}</title>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="format-detection" content="telephone=no">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="author" content="{{ $store->get('brand') }}">
    <meta name="keywords" content="{{ $keywords }}">
    <meta name="description" content="{{ $description }}">
    <meta name="theme-color" content="#364127">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="{{ $brand }}">
    <meta property="og:title" content="{{ $title }}">
    <meta property="og:description" content="{{ $description }}">
    <meta property="og:image" content="{{ $store->imageUrl('og_image', 'images/og-image.png') }}">
    <meta property="og:locale" content="{{ \App\Support\Locale::REGIONS[app()->getLocale()] }}">
    <meta name="twitter:card" content="summary_large_image">
    <link rel="icon" href="{{ $favicon }}">
    @unless ($store->get('favicon'))
      <link rel="shortcut icon" href="{{ asset('favicon.ico') }}">
    @endunless
    <link rel="apple-touch-icon" href="{{ $favicon }}">

    <link rel="stylesheet" href="{{ asset('vendor/swiper/swiper-bundle.min.css') }}">
    <link rel="stylesheet" href="{{ asset('vendor/bootstrap/bootstrap.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('css/vendor.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('style.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('css/namkeen.css') }}">
    @stack('styles')
