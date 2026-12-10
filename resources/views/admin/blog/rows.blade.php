{{-- Blog table rows; also sent to DataTables as JSON. --}}
@foreach ($posts as $post)
    <tr>
        <td><img src="{{ $post->image ? asset('storage/'.$post->image) : asset(config('admin.placeholder_images.blog')) }}" alt=""
                class="aspect-[4/3] w-20 rounded-xl border border-line bg-paper object-cover" loading="lazy"></td>
        <td class="max-w-0 min-w-48">
            <a href="{{ route('admin.blog.edit', $post) }}" class="block truncate font-bold text-ink hover:text-saffron">{{ $post->title_gu }}</a>
            <span class="block truncate text-sm text-ink-soft">{{ $post->title_en }}</span>
        </td>
        <td class="text-sm whitespace-nowrap text-ink-soft">
            <time datetime="{{ $post->published_on->toDateString() }}">{{ $post->published_on->format('j M Y') }}</time>
            <span class="ml-1 rounded-md bg-saffron/15 px-1.5 py-0.5 text-[0.625rem] font-bold tracking-wide text-saffron-deep uppercase">{{ $post->tag_en }}</span>
        </td>
        <td>
            <span @class([
                'inline-flex items-center gap-1.5 rounded-full px-2.5 py-0.5 text-xs font-bold whitespace-nowrap',
                'bg-leaf/15 text-olive' => $post->is_published,
                'bg-ink-soft/10 text-ink-soft' => ! $post->is_published,
            ])>
                <span @class(['size-1.5 rounded-full', 'bg-leaf' => $post->is_published, 'bg-ink-soft/50' => ! $post->is_published])></span>
                {{ $post->is_published ? 'Published' : 'Draft' }}
            </span>
        </td>
        <td class="text-right">
            @include('admin.partials.row-actions', [
                'edit' => route('admin.blog.edit', $post),
                'delete' => route('admin.blog.destroy', $post),
                'name' => $post->title_en,
            ])
        </td>
    </tr>
@endforeach
