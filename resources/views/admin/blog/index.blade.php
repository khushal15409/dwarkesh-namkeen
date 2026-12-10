@extends('admin.layouts.app')

@section('title', 'Blog')

@php
    $statuses = ['' => 'All posts', 'published' => 'Published', 'draft' => 'Drafts'];
@endphp

@section('content')
    <x-admin.page-header eyebrow="Content" title="Blog"
        description="Articles for the website’s blog, newest first. Drafts stay here until you publish them." />

    @include('admin.partials.flash')

    <x-admin.list-toolbar id="post-filters" placeholder="Search title or web address" :clear="route('admin.blog.index')">
        <x-slot:filters>
            <x-admin.filter label="Status">
                <select name="status" class="control">
                    @foreach ($statuses as $value => $label)
                        <option value="{{ $value }}" @selected(($filters['status'] ?? '') === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </x-admin.filter>
        </x-slot:filters>
        <x-slot:actions>
        <a href="{{ route('admin.blog.create') }}" class="btn btn-primary max-sm:px-3.5"><x-admin.icon name="plus" :size="17" /> <span class="max-sm:sr-only">New post</span></a>
        </x-slot:actions>
    </x-admin.list-toolbar>

    @if ($posts->isEmpty())
        <div class="card grid place-items-center px-6 py-16 text-center">
            <span class="grid size-14 place-items-center rounded-2xl bg-saffron/10 text-saffron"><x-admin.icon name="pen" :size="26" /></span>
            @if ($total === 0)
                <h2 class="mt-4 text-lg font-bold">No posts yet</h2>
                <p class="mt-1 max-w-sm text-sm text-ink-soft">Share recipes, festival ideas or storage tips with your customers.</p>
                <a href="{{ route('admin.blog.create') }}" class="btn btn-primary mt-6"><x-admin.icon name="plus" :size="17" /> New post</a>
            @else
                <h2 class="mt-4 text-lg font-bold">Nothing matches</h2>
                <p class="mt-1 max-w-sm text-sm text-ink-soft">Try another search or clear the filters.</p>
                <a href="{{ route('admin.blog.index') }}" class="btn btn-ghost mt-4">Clear filters</a>
            @endif
        </div>
    @else
        <x-admin.data-table label="Blog posts" filters="post-filters" :source="route('admin.blog.index')" :total="$total" :paginator="$posts"
            :columns="[['', null, 4, 'w-24'], ['Post', 'title', 1, ''], ['Date', 'date', 3, ''], ['Status', 'status', 2, ''], ['', null, 1, 'w-28 text-right']]">
            @include('admin.blog.rows')
        </x-admin.data-table>
    @endif
@endsection
