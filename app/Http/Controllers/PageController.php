<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Http\Response;

/**
 * Serves every storefront page. The pages are rendered client-side by
 * public/js/pages.js; each view only provides the containers it fills, and
 * the body attributes (page / title / head / policy) tell the JS what to do.
 * URLs keep the ".html" form because all links in the JS use it.
 */
class PageController extends Controller
{
    /** slug => [view, data-page, data-title, data-head, data-policy] */
    private const PAGES = [
        'shop'              => ['pages.shop',     'shop',     null,           null],
        'product'           => ['pages.product',  'product',  null,           null],
        'cart'              => ['pages.cart',     'cart',     'nav.cart',     'nav.cart'],
        'checkout'          => ['pages.checkout', 'checkout', 'nav.checkout', 'nav.checkout'],
        'thank-you'         => ['pages.thanks',   'thanks',   'ty.title',     'ty.title'],
        'blog'              => ['pages.blog',     'blog',     'blog.title',   'blog.title'],
        'post'              => ['pages.post',     'post',     null,           null],
        'about'             => ['pages.about',    'about',    'about.title',  'about.title'],
        'contact'           => ['pages.contact',  'contact',  'nav.contact',  'nav.contact'],
        'account'           => ['pages.account',  'account',  'acc.title',    'acc.title'],
        'privacy-policy'    => ['pages.policy',   'policy',   null,           null, 'privacy'],
        'terms-conditions'  => ['pages.policy',   'policy',   null,           null, 'terms'],
        'shipping-policy'   => ['pages.policy',   'policy',   null,           null, 'shipping'],
        'refund-policy'     => ['pages.policy',   'policy',   null,           null, 'refund'],
    ];

    public function show(string $slug): View|Response
    {
        if (! isset(self::PAGES[$slug])) {
            return $this->notFound();
        }
        [$view, $page, $title, $head] = self::PAGES[$slug];

        return view($view, [
            'dnPage'   => $page,
            'dnTitle'  => $title,
            'dnHead'   => $head,
            'dnPolicy' => self::PAGES[$slug][4] ?? null,
        ]);
    }

    public function notFound(): Response
    {
        return response()->view('pages.404', ['dnPage' => 'notfound', 'dnTitle' => 'err404'], 404);
    }
}
