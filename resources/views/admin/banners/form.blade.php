@extends('admin.layouts.app')

@php($editing = $banner->exists)

@section('title', $editing ? 'Edit banner' : 'New banner')

@section('content')
    <x-admin.page-header eyebrow="Banners" :title="$editing ? $banner->title_en : 'New banner'" :back="route('admin.banners.index')"
        description="Gujarati and English are required; empty Hindi fields show the English text." />

    @include('admin.partials.flash')

    <form method="POST" enctype="multipart/form-data" data-dirty-guard="#save-status" novalidate data-placement-form
        action="{{ $editing ? route('admin.banners.update', $banner) : route('admin.banners.store') }}">
        @csrf
        @if ($editing) @method('PUT') @endif

        <div class="grid items-start gap-5 sm:gap-6 xl:grid-cols-[minmax(0,1fr)_20rem]">
            <div class="grid min-w-0 gap-5 sm:gap-6">
                <x-admin.lang-tabs title="Words" icon="type" description="What shoppers read on the banner, in the language they pick."
                    view="admin.banners.lang-fields" :with="['banner' => $banner]" />

                <x-admin.card title="Picture" icon="image" description="Wide photos work best (at least 1600 × 700). Text sits on the left.">
                    <x-admin.image-upload label="Banner image" :current="$banner->image ? $banner->imageUrl() : null"
                        :fallback="\App\Services\Catalogue::placeholder('banner')" />
                </x-admin.card>
            </div>

            <div class="grid gap-5 sm:gap-6 xl:sticky xl:top-24">
                <x-admin.card title="Placement" icon="layout">
                    <div class="sm:col-span-2">
                        <label for="f-placement" class="field-label">Where it shows</label>
                        <select id="f-placement" name="placement" class="control" data-placement>
                            @foreach (\App\Models\Banner::PLACEMENTS as $key => [$label])
                                <option value="{{ $key }}" @selected(old('placement', $banner->placement) === $key)>{{ $label }}</option>
                            @endforeach
                        </select>
                        <x-admin.error :message="$errors->first('placement')" />
                    </div>
                    <div class="sm:col-span-2">
                        <span class="field-label">Colour</span>
                        <div class="flex flex-wrap gap-2" role="radiogroup" aria-label="Colour">
                            @foreach (['cream' => '#f6eedb', 'gold' => '#e2b13c', 'red' => '#b5121b', 'green' => '#364127'] as $tone => $hex)
                                <label class="tone-swatch" data-tone-for="{{ collect(\App\Models\Banner::PLACEMENTS)->filter(fn ($p) => in_array($tone, $p[1]))->keys()->implode(' ') }}">
                                    <input type="radio" name="tone" value="{{ $tone }}" class="peer sr-only" @checked(old('tone', $banner->tone) === $tone)>
                                    <span class="size-6 rounded-full border border-black/10" style="background: {{ $hex }}"></span>
                                    <span class="text-sm font-semibold capitalize">{{ $tone }}</span>
                                </label>
                            @endforeach
                        </div>
                        <x-admin.error :message="$errors->first('tone')" />
                    </div>
                    <x-admin.input name="link" label="Button link" :value="$banner->link" maxlength="255" placeholder="/shop/sev" class="sm:col-span-2"
                        hint="A page on this site such as /shop/giftpack or /shop?offers=1." />
                    <x-admin.input name="sort_order" label="Order" type="number" min="0" max="999" :value="$banner->sort_order" required class="sm:col-span-2" />
                    <x-admin.toggle name="is_active" label="Live" :checked="$banner->is_active" hint="Hidden banners stay saved." class="sm:col-span-2" />
                </x-admin.card>
            </div>
        </div>

        <x-admin.save-bar :label="$editing ? 'Save changes' : 'Add banner'" :cancel="route('admin.banners.index')" />
    </form>
@endsection
