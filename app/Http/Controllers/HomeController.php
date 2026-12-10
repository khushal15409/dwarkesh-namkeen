<?php

namespace App\Http\Controllers;

use App\Services\Blog;
use App\Services\Catalogue;
use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    public function index(Catalogue $catalogue, Blog $blog): View
    {
        return view('home.index', [
            'best' => $catalogue->section('best'),
            'featured' => $catalogue->section('featured'),
            'popular' => $catalogue->section('popular'),
            'fresh' => $catalogue->section('fresh'),
            'posts' => $blog->posts()->take(3),
        ]);
    }
}
