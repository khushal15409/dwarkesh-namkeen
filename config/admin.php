<?php

/*
 * Admin sidebar: group heading => items. 'match' (optional) is the route pattern that marks an item active;
 * by default every route next to the item's own (admin.products.*) does.
 */
return [
    'nav' => [
        'Overview' => [
            ['label' => 'Dashboard', 'icon' => 'grid', 'route' => 'admin.home', 'match' => 'admin.home'],
        ],
        'Sales' => [
            ['label' => 'Orders', 'icon' => 'receipt', 'route' => 'admin.orders.index'],
            ['label' => 'Customers', 'icon' => 'users', 'route' => 'admin.customers.index'],
            ['label' => 'Messages', 'icon' => 'mail', 'route' => 'admin.messages.index'],
        ],
        'Catalogue' => [
            ['label' => 'Products', 'icon' => 'package', 'route' => 'admin.products.index'],
            ['label' => 'Categories', 'icon' => 'tag', 'route' => 'admin.categories.index'],
        ],
        'Website' => [
            ['label' => 'Home sections', 'icon' => 'layout', 'route' => 'admin.home-sections.edit'],
            ['label' => 'Banners', 'icon' => 'image', 'route' => 'admin.banners.index'],
            ['label' => 'Website text', 'icon' => 'type', 'route' => 'admin.site-texts.edit'],
            ['label' => 'FAQs', 'icon' => 'help', 'route' => 'admin.faqs.index'],
            ['label' => 'Blog', 'icon' => 'pen', 'route' => 'admin.blog.index'],
            ['label' => 'Pages & policies', 'icon' => 'file', 'route' => 'admin.pages.index'],
        ],
        'Marketing' => [
            ['label' => 'Newsletter', 'icon' => 'mail', 'route' => 'admin.subscribers.index'],
        ],
        'Settings' => [
            ['label' => 'Store settings', 'icon' => 'sliders', 'route' => 'admin.settings.edit'],
            ['label' => 'My account', 'icon' => 'user', 'route' => 'admin.profile.edit'],
        ],
    ],

    // Shown when a category or product has no uploaded image (same files the storefront falls back to).
    'placeholder_images' => [
        'category' => 'images/categories/Vibrant Chivda Bowl Icon.png',
        'product' => 'images/products/Vibrant Chivda Bowl Icon.png',
        'blog' => 'images/blog-1.jpg',
        'banner' => 'images/banners/01.jpg',
    ],

    'per_page' => 20,

    // Order dates are shown and filtered in shop time (stored in UTC).
    'timezone' => 'Asia/Kolkata',
];
