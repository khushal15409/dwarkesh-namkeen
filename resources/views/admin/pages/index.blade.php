@extends('admin.layouts.app')

@section('title', 'Pages & policies')

@php($icons = ['about' => 'store', 'privacy' => 'lock', 'terms' => 'file', 'shipping' => 'truck', 'refund' => 'rupee'])

@section('content')
    <x-admin.page-header eyebrow="Content" title="Pages & policies"
        description="The About page and the four policies linked in the website footer. Edit the text in all three languages." />

    @include('admin.partials.flash')

    @if ($pages->isEmpty())
        <div class="card grid place-items-center px-6 py-16 text-center">
            <span class="grid size-14 place-items-center rounded-2xl bg-saffron/10 text-saffron"><x-admin.icon name="file" :size="26" /></span>
            <h2 class="mt-4 text-lg font-bold">No pages loaded yet</h2>
            <p class="mt-1 max-w-sm text-sm text-ink-soft">The website still shows its built-in text. Load the pages once with <code class="font-mono text-ink">php artisan db:seed --class=PageSeeder</code>.</p>
        </div>
    @else
        <div class="card overflow-hidden">
            {{-- Column labels (desktop only) --}}
            <div class="hidden grid-cols-[3rem_minmax(0,1fr)_10rem_6.5rem] items-center gap-4 border-b border-line/70 bg-paper/60 px-5 py-3 text-xs font-bold uppercase tracking-wider text-ink-soft md:grid">
                <span></span><span>Page</span><span>Last updated</span><span class="text-right">Actions</span>
            </div>
            <ul class="divide-y divide-line/70">
                @foreach ($pages as $page)
                    <li class="grid grid-cols-[3rem_minmax(0,1fr)_auto] items-center gap-x-4 gap-y-2 px-4 py-3.5 transition hover:bg-paper/50 sm:px-5 md:grid-cols-[3rem_minmax(0,1fr)_10rem_6.5rem]">
                        <span class="grid size-12 place-items-center rounded-xl bg-saffron/10 text-saffron"><x-admin.icon :name="$icons[$page->slug]" :size="22" /></span>
                        <div class="min-w-0">
                            <a href="{{ route('admin.pages.edit', $page) }}" class="block truncate font-bold text-ink hover:text-saffron">{{ $page->title_gu }}</a>
                            <p class="truncate text-sm text-ink-soft">{{ $page->title_en }} <span class="text-ink-soft/60">· /{{ $page->url() }}</span></p>
                            <p class="mt-1 text-xs text-ink-soft md:hidden">Updated {{ $page->updated_at?->format('j M Y') }}</p>
                        </div>
                        <time datetime="{{ $page->updated_at?->toDateString() }}" class="hidden text-sm text-ink-soft md:block">{{ $page->updated_at?->format('j M Y') }}</time>
                        <div class="flex justify-end gap-1">
                            <a href="{{ url($page->url()) }}" target="_blank" rel="noopener" title="View on website"
                                class="grid size-11 place-items-center rounded-full text-ink-soft transition hover:bg-olive/10 hover:text-olive">
                                <x-admin.icon name="external" :size="18" /><span class="sr-only">View {{ $page->title_en }} on the website</span>
                            </a>
                            <a href="{{ route('admin.pages.edit', $page) }}" title="Edit"
                                class="grid size-11 place-items-center rounded-full text-ink-soft transition hover:bg-saffron/10 hover:text-saffron">
                                <x-admin.icon name="edit" :size="18" /><span class="sr-only">Edit {{ $page->title_en }}</span>
                            </a>
                        </div>
                    </li>
                @endforeach
            </ul>
        </div>
    @endif
@endsection
