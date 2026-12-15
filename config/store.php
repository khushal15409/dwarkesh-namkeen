<?php

/*
 * Store setting defaults, used until an admin saves a value.
 */
return [
    'brand' => 'Dwarkesh Namkeen',
    'phone' => '',
    'whatsapp' => '',
    'email' => '',
    'address' => '',
    'social' => ['facebook' => '', 'instagram' => '', 'youtube' => '', 'twitter' => ''],

    'min_order' => 500,
    'delivery_charge' => 50,
    'service_city' => 'Surat',
    'service_pincodes' => ['395001', '395002', '395003', '395004', '395005', '395006', '395007', '395008', '395009', '395010'],
    'area_charges' => [], // list of ['pincode' => '395007', 'charge' => 40]

    'demo_prices' => true,

    // Payment methods shown at checkout. Online also needs the Razorpay keys in .env.
    'cod_enabled' => true,
    'online_enabled' => false,

    'registration_open' => true,
    'guest_checkout' => true,

    // Branding: paths on the public disk; empty means the bundled files in public/images.
    'logo' => '',
    'favicon' => '',
    'og_image' => '',
    // Default meta description and keywords per language; empty uses the built-in text.
    'seo' => [
        'gu' => ['description' => '', 'keywords' => ''],
        'en' => ['description' => '', 'keywords' => ''],
        'hi' => ['description' => '', 'keywords' => ''],
    ],
];
