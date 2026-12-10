<?php

namespace App\Models;

use App\Models\Concerns\Translatable;
use App\Services\Blog;
use App\Services\Catalogue;
use App\Support\Locale;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class BlogPost extends Model
{
    use Translatable;

    protected $fillable = [
        'slug', 'title_gu', 'title_en', 'title_hi',
        'excerpt_gu', 'excerpt_en', 'excerpt_hi',
        'body_gu', 'body_en', 'body_hi',
        'tag_gu', 'tag_en', 'tag_hi',
        'image', 'published_on', 'is_published',
    ];

    protected function casts(): array
    {
        return ['published_on' => 'date', 'is_published' => 'boolean'];
    }

    protected static function booted(): void
    {
        static::saved(fn () => Blog::flush());
        static::deleted(fn () => Blog::flush());
    }

    /** Body paragraphs: one per non-empty line. */
    public function paragraphs(): array
    {
        $lines = array_map('trim', explode("\n", str_replace("\r", '', $this->tr('body'))));

        return array_values(array_filter($lines, fn (string $l) => $l !== ''));
    }

    public function imageUrl(): string
    {
        return $this->image ? asset('storage/'.$this->image) : Catalogue::placeholder('blog');
    }

    public function url(): string
    {
        return route('post', $this->slug);
    }

    /** e.g. "18 Nov 2026", in the current language. */
    public function dateLabel(): string
    {
        return $this->published_on->locale(Locale::REGIONS[app()->getLocale()] ?? 'en_IN')->isoFormat('D MMM YYYY');
    }

    public function scopeNewestFirst(Builder $query): Builder
    {
        return $query->orderByDesc('published_on')->orderByDesc('id');
    }
}
