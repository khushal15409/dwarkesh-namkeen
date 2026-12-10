<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\BlogPostRequest;
use App\Models\BlogPost;
use App\Services\UploadedImages;
use App\Support\DataTable;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class BlogPostController extends Controller
{
    public function __construct(private UploadedImages $images) {}

    /** Sortable columns of the blog table. */
    private const SORTS = ['title' => 'title_en', 'date' => 'published_on', 'status' => 'is_published'];

    public function index(Request $request): View|JsonResponse
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:80'],
            'status' => ['nullable', 'in:published,draft'],
        ]);

        $posts = BlogPost::query()
            ->when($filters['q'] ?? null, fn (Builder $q, string $term) => $q->where(fn (Builder $w) => $w
                ->where('title_en', 'like', "%$term%")
                ->orWhere('title_gu', 'like', "%$term%")
                ->orWhere('title_hi', 'like', "%$term%")
                ->orWhere('slug', 'like', "%$term%")))
            ->when($filters['status'] ?? null, fn (Builder $q, string $status) => $q->where('is_published', $status === 'published'))
            ->newestFirst();
        $total = BlogPost::query()->count();

        if (DataTable::requested($request)) {
            return DataTable::respond($request, $posts, self::SORTS, 'admin.blog.rows', 'posts', $total);
        }

        return view('admin.blog.index', [
            'posts' => DataTable::sort($request, $posts, self::SORTS)->paginate(config('admin.per_page'))->withQueryString(),
            'filters' => $filters,
            'total' => $total,
        ]);
    }

    public function create(): View
    {
        $post = new BlogPost(['published_on' => now(), 'is_published' => true]);

        return view('admin.blog.form', compact('post'));
    }

    public function store(BlogPostRequest $request): RedirectResponse
    {
        $post = new BlogPost($request->fields());
        $this->saveWithImage($post, $request);

        return redirect()->route('admin.blog.index')->with('status', "“{$post->title_en}” was added.");
    }

    public function edit(BlogPost $post): View
    {
        return view('admin.blog.form', compact('post'));
    }

    public function update(BlogPostRequest $request, BlogPost $post): RedirectResponse
    {
        $post->fill($request->fields());
        $this->saveWithImage($post, $request);

        return redirect()->route('admin.blog.index')->with('status', "“{$post->title_en}” was updated.");
    }

    public function destroy(BlogPost $post): RedirectResponse
    {
        $post->delete();
        $this->images->delete($post->image);

        return back()->with('status', "“{$post->title_en}” was deleted.");
    }

    private function saveWithImage(BlogPost $post, BlogPostRequest $request): void
    {
        $old = $post->getOriginal('image');
        $post->image = $this->images->resolve($old, $request->file('image'), $request->boolean('remove_image'), 'blog');

        try {
            $post->save();
        } catch (\Throwable $e) {
            $this->images->discardReplaced($post->image, $old); // drop the new upload, keep the old file
            throw $e;
        }

        $this->images->discardReplaced($old, $post->image);
    }
}
