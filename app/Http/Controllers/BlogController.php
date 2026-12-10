<?php

namespace App\Http\Controllers;

use App\Services\Blog;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Response;

class BlogController extends Controller
{
    public function index(Blog $blog): View
    {
        return view('pages.blog', ['posts' => $blog->posts()]);
    }

    /** /blog/{slug} */
    public function show(Blog $blog, string $slug): Response
    {
        $post = $blog->find($slug);

        return response()->view('pages.post', [
            'post' => $post,
            'more' => $post ? $blog->posts()->reject(fn ($p) => $p->is($post))->take(3) : collect(),
        ], $post ? 200 : 404);
    }
}
