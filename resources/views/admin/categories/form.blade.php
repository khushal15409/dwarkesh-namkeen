@extends('admin.layouts.app')

@php
    $editing = $category->exists;
    $langs = ['gu' => 'Gujarati', 'en' => 'English', 'hi' => 'Hindi'];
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
                <x-admin.card title="Name" icon="language" description="Shoppers see the name in the language they pick.">
                    <x-admin.input name="name_gu" label="Name in Gujarati" :value="$category->name_gu" required maxlength="80" placeholder="સેવ" class="sm:col-span-2" />
                    <x-admin.input name="name_en" label="Name in English" :value="$category->name_en" required maxlength="80" placeholder="Sev" data-slug-source />
                    <x-admin.input name="name_hi" label="Name in Hindi" :value="$category->name_hi" maxlength="80" placeholder="सेव"
                        hint="Optional. English is shown if empty." />
                    <x-admin.input name="slug" label="Web address" prefix="?cat=" :value="$category->slug" required maxlength="60" placeholder="sev"
                        data-slug-target class="sm:col-span-2"
                        :hint="$editing ? 'Changing this breaks old links to the category.' : 'Filled from the English name. Lowercase letters, numbers and dashes.'" />
                </x-admin.card>

                <x-admin.card title="Product page text" icon="file" description="Used on every product in this category. Write {n} where the product name should appear.">
                    @foreach ($langs as $code => $language)
                        <fieldset class="grid gap-4 sm:col-span-2 @if (! $loop->first) border-t border-line/70 pt-5 @endif">
                            <legend class="mb-3 flex items-center gap-2 text-sm font-bold"><x-admin.lang-label :lang="$code" /> {{ $language }}</legend>
                            <x-admin.textarea :name="'description_'.$code" label="Description" :value="$category->{'description_'.$code}" rows="3" maxlength="1000"
                                :placeholder="$code === 'en' ? '{n} – thin, crispy sev made from gram flour.' : null" />
                            <x-admin.input :name="'ingredients_'.$code" label="Ingredients" :value="$category->{'ingredients_'.$code}" maxlength="500"
                                :placeholder="$code === 'en' ? 'Gram flour, oil, salt, spices' : null" />
                        </fieldset>
                    @endforeach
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
