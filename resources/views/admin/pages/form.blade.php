@extends('admin.layouts.app')

@php
    $langs = ['gu' => 'Gujarati', 'en' => 'English', 'hi' => 'Hindi'];
    // A language tab gets a red dot when any of its fields (…_gu, …_gu.0) failed.
    $tabErrors = collect($langs)->map(fn ($name, $code) => collect($errors->keys())
        ->filter(fn ($key) => preg_match('/_'.$code.'(\.|$)/', $key))->count());
    $active = $tabErrors->filter()->keys()->first() ?? 'gu';
@endphp

@section('title', 'Edit '.$page->title_en)

@section('content')
    <x-admin.page-header :eyebrow="$page->isAbout() ? 'Page' : 'Policy'" :title="$page->title_en" :back="route('admin.pages.index')"
        description="Changes show on the website as soon as you save. Hindi fields left empty show the English text." />

    @include('admin.partials.flash')

    <form method="POST" action="{{ route('admin.pages.update', $page) }}" data-dirty-guard="#save-status" novalidate
        data-tabs @if ($errors->any()) data-tabs-locked @endif>
        @csrf
        @method('PUT')

        <div class="mb-6">
            <div role="tablist" aria-label="Languages" class="grid grid-cols-3 gap-1 rounded-2xl border border-line bg-white p-1.5 sm:inline-flex">
                @foreach ($langs as $code => $language)
                    <button type="button" role="tab" id="tab-{{ $code }}" data-tab="{{ $code }}" aria-controls="panel-{{ $code }}"
                        aria-selected="{{ $code === $active ? 'true' : 'false' }}" tabindex="{{ $code === $active ? 0 : -1 }}"
                        class="relative flex min-h-11 items-center justify-center gap-2 rounded-xl px-2 text-sm font-semibold text-ink-soft transition duration-150
                               hover:bg-paper hover:text-ink aria-selected:bg-olive aria-selected:text-white aria-selected:shadow-sm sm:px-5">
                        {{ $language }}
                        @if ($tabErrors[$code])
                            <span class="absolute top-1.5 right-1.5 size-2 rounded-full bg-chili ring-2 ring-white"><span class="sr-only">has errors</span></span>
                        @endif
                    </button>
                @endforeach
            </div>
        </div>

        <div class="grid items-start gap-5 sm:gap-6 xl:grid-cols-[minmax(0,1fr)_19rem]">
            <div class="min-w-0">
                @foreach ($langs as $code => $language)
                    @php($c = $page->contentFor($code))
                    <div role="tabpanel" id="panel-{{ $code }}" aria-labelledby="tab-{{ $code }}" class="grid gap-5 sm:gap-6" @if ($code !== $active) hidden @endif>
                        @include($page->isAbout() ? 'admin.pages.partials.about-fields' : 'admin.pages.partials.policy-fields')
                    </div>
                @endforeach
            </div>

            <aside class="grid gap-5 sm:gap-6 xl:sticky xl:top-6">
                <x-admin.card title="On the website" icon="eye">
                    <dl class="grid gap-3 text-sm sm:col-span-2">
                        <div class="flex items-center justify-between gap-3">
                            <dt class="text-ink-soft">Address</dt>
                            <dd class="truncate font-semibold">/{{ $page->url() }}</dd>
                        </div>
                        <div class="flex items-center justify-between gap-3">
                            <dt class="text-ink-soft">Last updated</dt>
                            <dd class="font-semibold"><time datetime="{{ $page->updated_at?->toIso8601String() }}">{{ $page->updated_at?->format('j M Y, g:i a') }}</time></dd>
                        </div>
                    </dl>
                    <a href="{{ url($page->url()) }}" target="_blank" rel="noopener" class="btn btn-ghost sm:col-span-2">
                        <x-admin.icon name="external" :size="17" /> View page
                    </a>
                    <p class="field-hint sm:col-span-2">Write <code class="font-mono text-ink">{min}</code> where the minimum order amount from Store settings should appear. Text is shown exactly as typed; HTML is not used.</p>
                </x-admin.card>
            </aside>
        </div>

        <x-admin.save-bar label="Save changes" :cancel="route('admin.pages.index')" />
    </form>
@endsection
