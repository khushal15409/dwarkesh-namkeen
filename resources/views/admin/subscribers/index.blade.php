@extends('admin.layouts.app')

@section('title', 'Newsletter')

@php
    $languages = ['gu' => 'Gujarati', 'en' => 'English', 'hi' => 'Hindi'];
@endphp

@section('content')
    <x-admin.page-header eyebrow="People" title="Newsletter"
        description="Emails collected by the sign-up boxes on the home page and in the footer, with the language the visitor was browsing in." />

    @include('admin.partials.flash')

    <x-admin.list-toolbar id="subscriber-filters" placeholder="Search email or name" :clear="route('admin.subscribers.index')">
        <x-slot:filters>
            <x-admin.filter label="Language">
                <select name="lang" class="control">
                    <option value="">All languages</option>
                    @foreach ($languages as $code => $label)
                        <option value="{{ $code }}" @selected(($filters['lang'] ?? '') === $code)>{{ $label }}</option>
                    @endforeach
                </select>
            </x-admin.filter>
        </x-slot:filters>
        @if ($total > 0)
            <x-slot:actions>
                <a href="{{ route('admin.subscribers.export', $filters) }}" data-keep-query="{{ route('admin.subscribers.export') }}" class="btn btn-primary max-sm:px-3.5">
                    <x-admin.icon name="download" :size="17" /> <span class="max-sm:sr-only">Export CSV</span>
                </a>
            </x-slot:actions>
        @endif
    </x-admin.list-toolbar>

    @if ($subscribers->isEmpty())
        <div class="card grid place-items-center px-6 py-16 text-center">
            <span class="grid size-14 place-items-center rounded-2xl bg-saffron/10 text-saffron"><x-admin.icon name="mail" :size="26" /></span>
            @if ($total === 0)
                <h2 class="mt-4 text-lg font-bold">No subscribers yet</h2>
                <p class="mt-1 max-w-sm text-sm text-ink-soft">When visitors join the newsletter on the website, their email will appear here.</p>
            @else
                <h2 class="mt-4 text-lg font-bold">Nothing matches</h2>
                <p class="mt-1 max-w-sm text-sm text-ink-soft">Try another email, name or language.</p>
                <a href="{{ route('admin.subscribers.index') }}" class="btn btn-ghost mt-4">Clear search</a>
            @endif
        </div>
    @else
        <x-admin.data-table label="Newsletter subscribers" filters="subscriber-filters" :source="route('admin.subscribers.index')" :total="$total" :paginator="$subscribers"
            :columns="[['Subscriber', 'email', 1, ''], ['Language', 'lang', 3, ''], ['Joined', 'joined', 4, ''], ['', null, 2, 'w-14 text-right']]">
            @include('admin.subscribers.rows')
        </x-admin.data-table>
    @endif
@endsection
