<?php

/*
 * Admin sidebar. Items without a route are planned features, shown as "Soon".
 */
return [
    'nav' => [
        ['label' => 'Store settings', 'icon' => 'sliders', 'route' => 'admin.settings.edit'],
        ['label' => 'Categories', 'icon' => 'tag', 'route' => 'admin.categories.index'],
        ['label' => 'Products', 'icon' => 'package', 'route' => 'admin.products.index'],
        ['label' => 'Home sections', 'icon' => 'layout', 'route' => null],
        ['label' => 'Orders', 'icon' => 'receipt', 'route' => null],
        ['label' => 'Blog', 'icon' => 'pen', 'route' => null],
        ['label' => 'Pages & policies', 'icon' => 'file', 'route' => null],
        ['label' => 'Customers', 'icon' => 'users', 'route' => null],
    ],

    // Shown when a category or product has no uploaded image (same files the storefront falls back to).
    'placeholder_images' => [
        'category' => 'images/categories/Vibrant Chivda Bowl Icon.png',
        'product' => 'images/products/Vibrant Chivda Bowl Icon.png',
    ],

    'per_page' => 20,
];
