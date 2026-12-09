<?php

/*
 * Store setting defaults, used until an admin saves a value.
 * They match the values in public/js/data.js (DN.config).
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
];
