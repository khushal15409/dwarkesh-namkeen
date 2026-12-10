<?php

/*
 * Storefront wording the admin can change under Website › Website text.
 * group => [title, description, [dn.php key => field label]]. Write :min where the minimum order amount goes.
 */
return [
    'topbar' => ['Top bar', 'The thin strip above the header on every page.', [
        'top.delivery' => 'Delivery message',
        'top.min' => 'Minimum order message',
        'top.fresh' => 'Freshness message',
    ]],
    'sections' => ['Home page headings', 'Titles above the product rows and the blog row.', [
        'sec.best' => 'Best sellers',
        'sec.featured' => 'Featured products',
        'sec.popular' => 'Most popular',
        'sec.fresh' => 'Just arrived',
        'sec.blog' => 'Blog row',
    ]],
    'benefits' => ['Why shop with us', 'The five cards at the bottom of the home page.', [
        'ben.1' => 'Card 1 title', 'ben.1d' => 'Card 1 text',
        'ben.2' => 'Card 2 title', 'ben.2d' => 'Card 2 text',
        'ben.3' => 'Card 3 title', 'ben.3d' => 'Card 3 text',
        'ben.4' => 'Card 4 title', 'ben.4d' => 'Card 4 text',
        'ben.5' => 'Card 5 title', 'ben.5d' => 'Card 5 text',
    ]],
    'newsletter' => ['Newsletter box', 'The sign-up box on the home page and in the footer.', [
        'nl.eyebrow' => 'Small heading',
        'nl.title' => 'Title',
        'nl.sub' => 'Text',
        'nl.p1' => 'Point 1', 'nl.p2' => 'Point 2', 'nl.p3' => 'Point 3',
        'nl.btn' => 'Button',
        'nl.note' => 'Note under the form',
        'nl.ok' => 'Thank-you message',
        'ft.nlTitle' => 'Footer box title',
        'ft.nlSub' => 'Footer box text',
    ]],
    'footer' => ['Footer', 'Text in the footer of every page.', [
        'ft.aboutText' => 'About the shop',
        'ft.copy' => 'Copyright line',
    ]],
    'contact' => ['Contact page', 'Heading and messages of the contact form.', [
        'ct.title' => 'Form title',
        'ct.sub' => 'Form text',
        'ct.sent' => 'Message sent',
    ]],
];
