@extends('admin.layouts.app')

@php
    $editing = $post->exists;
    $examples = [
        'gu' => ['title' => 'સુરતી સેવની ખાસિયત', 'tag' => 'સ્વાદ'],
        'en' => ['title' => 'What makes Surti Sev special', 'tag' => 'taste'],
        'hi' => ['title' => 'सूरती सेव की ख़ासियत', 'tag' => 'स्वाद'],
    ];
@endphp

@section('title', $editing ? 'Edit '.$post->title_en : 'New post')

@section('content')
    <x-admin.page-header eyebrow="Blog" :title="$editing ? $post->title_en : 'New post'" :back="route('admin.blog.index')"
        :description="$editing ? 'Changes show on the website as soon as you save.' : 'Write it in Gujarati and English; Hindi is optional and falls back to English.'" />

    @include('admin.partials.flash')

    <form method="POST" enctype="multipart/form-data" data-dirty-guard="#save-status" novalidate
        action="{{ $editing ? route('admin.blog.update', $post) : route('admin.blog.store') }}">
        @csrf
        @if ($editing) @method('PUT') @endif

        <div class="grid items-start gap-5 sm:gap-6 xl:grid-cols-[minmax(0,1fr)_20rem]">
            <div class="grid min-w-0 gap-5 sm:gap-6">
                <x-admin.lang-tabs title="Article" icon="pen" description="Gujarati and English are required; empty Hindi fields show the English text."
                    view="admin.blog.lang-fields" :with="['post' => $post, 'examples' => $examples]" />
            </div>

            <div class="grid gap-5 sm:gap-6 xl:sticky xl:top-6">
                <x-admin.card title="Cover" icon="image">
                    <x-admin.image-upload label="Cover photo"
                        :current="$post->image ? asset('storage/'.$post->image) : null"
                        :fallback="asset(config('admin.placeholder_images.blog'))" />
                </x-admin.card>

                <x-admin.card title="Publishing" icon="eye">
                    <x-admin.toggle name="is_published" label="Published" :checked="$post->is_published"
                        hint="Drafts are hidden from the website." class="sm:col-span-2" />
                    <x-admin.input name="published_on" label="Post date" type="date" :value="$post->published_on?->toDateString()" required
                        hint="Shown on the post. Newest posts come first." class="sm:col-span-2" />
                    <x-admin.input name="slug" label="Web address" prefix="/blog/" :value="$post->slug" required maxlength="80" placeholder="surti-sev" data-slug-target
                        :hint="$editing ? 'Changing this breaks old links to the post.' : 'Filled from the English title.'" class="sm:col-span-2" />
                </x-admin.card>
            </div>
        </div>

        <x-admin.save-bar :label="$editing ? 'Save changes' : 'Add post'" :cancel="route('admin.blog.index')" />
    </form>
@endsection
