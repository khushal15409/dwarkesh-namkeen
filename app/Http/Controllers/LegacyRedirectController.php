<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

/**
 * The original static site used ".html" addresses (shop.html?cat=sev, product.html?id=...).
 * They are kept alive as permanent redirects to the clean routes, carrying the filters over.
 */
class LegacyRedirectController extends Controller
{
    /** <name>.html pages that simply drop the extension. */
    public const PAGES = [
        'about', 'contact', 'blog', 'cart', 'checkout', 'account', 'forgot-password',
        'privacy-policy', 'terms-conditions', 'shipping-policy', 'refund-policy',
    ];

    public function home(): RedirectResponse
    {
        return $this->moved(route('home'));
    }

    /** shop.html?cat=sev&q=&sort=&offers= → /shop/sev?q=&sort=&offers= */
    public function shop(Request $request): RedirectResponse
    {
        return $this->moved(route('shop', $this->only($request, ['q', 'sort', 'offers']) + array_filter(['category' => $this->query($request, 'cat')])));
    }

    public function product(Request $request): RedirectResponse
    {
        $slug = $this->query($request, 'id');

        return $this->moved($slug !== '' ? route('product', $slug) : route('shop'));
    }

    public function post(Request $request): RedirectResponse
    {
        $slug = $this->query($request, 'id');

        return $this->moved($slug !== '' ? route('post', $slug) : route('blog'));
    }

    /** The old thank-you page had no order in its address; show this browser's last order if there is one. */
    public function thanks(Request $request): RedirectResponse
    {
        $number = $request->session()->get(CheckoutController::LAST_ORDER);

        return redirect($number ? route('thanks', $number) : route('home'));
    }

    public function page(string $page): RedirectResponse
    {
        return $this->moved(url($page));
    }

    private function moved(string $to): RedirectResponse
    {
        return redirect($to, 301);
    }

    private function query(Request $request, string $key): string
    {
        $value = $request->query($key);

        return is_string($value) ? trim($value) : '';
    }

    /** The listed query values that are set, as plain strings. */
    private function only(Request $request, array $keys): array
    {
        return array_filter(array_combine($keys, array_map(fn ($k) => $this->query($request, $k), $keys)), fn ($v) => $v !== '');
    }
}
