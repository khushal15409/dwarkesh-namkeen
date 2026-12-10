<?php

namespace App\Services;

use App\Models\BlogPost;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Cache;

/** Published blog posts, newest first, cached until a post changes. */
class Blog
{
    private const CACHE_KEY = 'store.blog.posts';

    public static function flush(): void
    {
        Cache::forget(self::CACHE_KEY);
    }

    /** @return Collection<int, BlogPost> */
    public function posts(): Collection
    {
        return Cache::rememberForever(self::CACHE_KEY, fn () => BlogPost::query()->where('is_published', true)->newestFirst()->get());
    }

    public function find(?string $slug): ?BlogPost
    {
        return $slug ? $this->posts()->firstWhere('slug', $slug) : null;
    }
}
