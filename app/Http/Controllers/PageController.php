<?php

namespace App\Http\Controllers;

use App\Services\SitePages;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Response;

/** About, contact, the four policies and the 404 page. */
class PageController extends Controller
{
    /** URL slug => [admin page slug, menu icon] */
    public const POLICIES = [
        'privacy-policy' => ['privacy', 'shield'],
        'terms-conditions' => ['terms', 'doc'],
        'shipping-policy' => ['shipping', 'truck'],
        'refund-policy' => ['refund', 'cash'],
    ];

    public function about(SitePages $pages): View
    {
        return view('pages.about', ['page' => $pages->find('about')]);
    }

    public function contact(): View
    {
        return view('pages.contact');
    }

    public function policy(SitePages $pages, string $policy): View
    {
        [$slug] = self::POLICIES[$policy];

        return view('pages.policy', ['slug' => $slug, 'page' => $pages->find($slug)]);
    }

    public function notFound(): Response
    {
        return response()->view('pages.404', [], 404);
    }
}
