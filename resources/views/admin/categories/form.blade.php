@extends('admin.layouts.app')

@php
    $editing = $category->exists;
@endphp

@section('title', $editing ? 'Edit '.$category->name_en : 'New category')

@section('content')
    <x-admin.page-header eyebrow="Categories" :title="$editing ? $category->name_en : 'New category'" :back="route('admin.categories.index')"
        :description="$editing ? 'Changes show on the website as soon as you save.' : 'Name it in all three languages the website offers.'" />

    @include('admin.partials.flash')

    <form method="POST" enctype="multipart/form-data" data-dirty-guard="#save-status" novalidate
        action="{{ $editing ? route('admin.categories.update', $category) : route('admin.categories.store') }}">
        @csrf
        @if ($editing) @method('PUT') @endif

        <div class="grid items-start gap-5 sm:gap-6 xl:grid-cols-[minmax(0,1fr)_20rem]">
            <div class="grid min-w-0 gap-5 sm:gap-6">
                <x-admin.lang-tabs title="Name & product text" description="Shoppers see the version in the language they pick."
                    view="admin.categories.lang-fields" :with="['category' => $category]" />

                <x-admin.card title="Web address" icon="external">
                    <x-admin.input name="slug" label="Web address" prefix="/shop/" :value="$category->slug" required maxlength="60" placeholder="sev"
                        data-slug-target class="sm:col-span-2"
                        :hint="$editing ? 'Changing this breaks old links to the category.' : 'Filled from the English name. Lowercase letters, numbers and dashes.'" />
                </x-admin.card>
            </div>

            <div class="grid gap-5 sm:gap-6 xl:sticky xl:top-6">
                <x-admin.card title="Image" icon="image">
                    <x-admin.image-upload label="Category image"
                        :current="$category->image ? asset('storage/'.$category->image) : null"
                        :fallback="asset(config('admin.placeholder_images.category'))" />
                </x-admin.card>

                <x-admin.card title="Visibility" icon="eye">
                    <x-admin.toggle name="is_active" label="Show on website" :checked="$category->is_active"
                        hint="Hidden categories hide their products too." class="sm:col-span-2" />
                    <x-admin.input name="sort_order" label="Position" type="number" :value="$category->sort_order" min="0" max="9999" required
                        hint="Lower numbers come first in menus." class="sm:col-span-2" />
                </x-admin.card>
            </div>
        </div>

        <x-admin.save-bar :label="$editing ? 'Save changes' : 'Add category'" :cancel="route('admin.categories.index')" />
    </form>
@endsection
