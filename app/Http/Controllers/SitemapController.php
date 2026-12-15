<?php

namespace App\Http\Controllers;

use App\Services\Blog;
use App\Services\Catalogue;
use Illuminate\Http\Response;

/** sitemap.xml and robots.txt for search engines. Only live pages are listed. */
class SitemapController extends Controller
{
    public function sitemap(Catalogue $catalogue, Blog $blog): Response
    {
        $urls = collect([
            ['loc' => route('home'), 'priority' => '1.0'],
            ['loc' => route('shop'), 'priority' => '0.9'],
        ])
            ->concat($catalogue->categories()->map(fn ($c) => ['loc' => $c->url(), 'lastmod' => $c->updated_at, 'priority' => '0.8']))
            ->concat($catalogue->products()->map(fn ($p) => ['loc' => $p->url(), 'lastmod' => $p->updated_at, 'priority' => '0.8']))
            ->push(['loc' => route('blog'), 'priority' => '0.6'])
            ->concat($blog->posts()->map(fn ($post) => ['loc' => $post->url(), 'lastmod' => $post->updated_at, 'priority' => '0.6']))
            ->concat(collect(['about', 'contact'])->map(fn ($page) => ['loc' => route($page), 'priority' => '0.5']))
            ->concat(collect(array_keys(PageController::POLICIES))->map(fn ($policy) => ['loc' => route('policy', $policy), 'priority' => '0.3']));

        return response()->view('sitemap', ['urls' => $urls], 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
    }

    public function robots(): Response
    {
        $lines = [
            'User-agent: *',
            'Disallow: /admin',
            'Disallow: /cart',
            'Disallow: /checkout',
            'Disallow: /account',
            'Disallow: /order/',
            '',
            'Sitemap: '.route('sitemap'),
        ];

        return response(implode("\n", $lines)."\n", 200, ['Content-Type' => 'text/plain; charset=UTF-8']);
    }
}
