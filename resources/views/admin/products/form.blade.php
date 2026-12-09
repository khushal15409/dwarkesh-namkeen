@extends('admin.layouts.app')

@php
    $editing = $product->exists;
    $packLabel = fn (int $w) => $w >= 1000 ? ($w / 1000).' kg' : $w.' g';
    $packsError = $errors->first('packs');
@endphp

@section('title', $editing ? 'Edit '.$product->name_en : 'New product')

@section('content')
    <x-admin.page-header eyebrow="Products" :title="$editing ? $product->name_en : 'New product'" :back="route('admin.products.index')"
        :description="$editing ? 'Changes show on the website as soon as you save.' : 'Set the per-KG price once; pack prices are worked out for you.'" />

    @include('admin.partials.flash')

    <form method="POST" enctype="multipart/form-data" data-dirty-guard="#save-status" novalidate
        action="{{ $editing ? route('admin.products.update', $product) : route('admin.products.store') }}">
        @csrf
        @if ($editing) @method('PUT') @endif

        <div class="grid items-start gap-5 sm:gap-6 xl:grid-cols-[minmax(0,1fr)_20rem]">
            <div class="grid min-w-0 gap-5 sm:gap-6">
                <x-admin.card title="Product details" icon="package" description="Shoppers see the name in the language they pick.">
                    <x-admin.input name="name_gu" label="Name in Gujarati" :value="$product->name_gu" required maxlength="120" placeholder="સુરતી સેવ" class="sm:col-span-2" />
                    <x-admin.input name="name_en" label="Name in English" :value="$product->name_en" required maxlength="120" placeholder="Surti Sev" data-slug-source />
                    <x-admin.input name="name_hi" label="Name in Hindi" :value="$product->name_hi" maxlength="120" placeholder="सूरती सेव" hint="Optional. English is shown if empty." />

                    <div>
                        <label for="f-category_id" class="field-label">Category</label>
                        <select id="f-category_id" name="category_id" class="control" required @error('category_id') aria-invalid="true" @enderror>
                            <option value="">Choose…</option>
                            @foreach ($categories as $c)
                                <option value="{{ $c->id }}" @selected(old('category_id', $product->category_id) == $c->id)>
                                    {{ $c->name_en }} · {{ $c->name_gu }}{{ $c->is_active ? '' : ' (hidden)' }}
                                </option>
                            @endforeach
                        </select>
                        <p class="field-hint">Description and ingredients come from the category.</p>
                        <x-admin.error :message="$errors->first('category_id')" />
                    </div>
                    <x-admin.input name="slug" label="Web address" prefix="?id=" :value="$product->slug" required maxlength="80" placeholder="surti-sev" data-slug-target
                        :hint="$editing ? 'Changing this breaks old links and empties it from carts.' : 'Filled from the English name.'" />
                </x-admin.card>

                <x-admin.card title="Price & packs" icon="rupee" description="Whole rupees per KG. Untick a pack size to stop selling it." data-pack-pricing>
                    <x-admin.input name="price_per_kg" label="Selling price / KG" type="number" prefix="₹" :value="$product->price_per_kg" min="1" max="100000" required placeholder="320" />
                    <x-admin.input name="mrp_per_kg" label="MRP / KG" type="number" prefix="₹" :value="$product->mrp_per_kg" min="1" max="100000" required placeholder="360"
                        hint="Shown crossed out when higher than the price." />

                    <fieldset class="sm:col-span-2">
                        <legend class="field-label">Packs</legend>
                        <div class="overflow-hidden rounded-field border border-line">
                            @foreach (\App\Models\Product::WEIGHTS as $w)
                                @php
                                    $on = (bool) old("packs.$w.enabled", in_array($w, $product->weights ?? [], true));
                                    $stockError = $errors->first("packs.$w.stock");
                                @endphp
                                <div data-pack="{{ $w }}" class="group/pack grid grid-cols-[auto_minmax(0,1fr)] items-center gap-x-4 gap-y-3 border-line px-4 py-3.5 transition not-first:border-t
                                                            data-[off]:bg-paper/60 sm:grid-cols-[7rem_minmax(0,1fr)_10rem]">
                                    <label class="flex min-h-11 cursor-pointer items-center gap-3 text-sm font-bold">
                                        <input type="hidden" name="packs[{{ $w }}][enabled]" value="0">
                                        <input type="checkbox" name="packs[{{ $w }}][enabled]" value="1" data-pack-toggle class="size-5 rounded accent-saffron" @checked($on)>
                                        {{ $packLabel($w) }}
                                    </label>
                                    <p class="flex flex-wrap items-baseline gap-x-2 text-sm group-data-[off]/pack:opacity-40">
                                        <span data-pack-price class="font-bold text-ink">—</span>
                                        <span data-pack-mrp class="text-ink-soft line-through"></span>
                                        <span data-pack-off class="text-xs font-bold text-leaf"></span>
                                    </p>
                                    <div class="col-span-2 sm:col-span-1">
                                        <label class="affix">
                                            <input type="number" name="packs[{{ $w }}][stock]" data-pack-stock min="0" max="100000" step="1"
                                                value="{{ old("packs.$w.stock", $product->stockFor($w)) }}" aria-label="Stock for {{ $packLabel($w) }} pack"
                                                class="control disabled:cursor-not-allowed disabled:bg-paper disabled:text-ink-soft/50"
                                                @if ($stockError) aria-invalid="true" @endif>
                                            <span>packs</span>
                                        </label>
                                        <x-admin.error :message="$stockError" />
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        <p class="field-hint">Shoppers cannot add more packs than you have in stock. A pack at 0 shows as sold out.</p>
                        <x-admin.error :message="$packsError" />
                    </fieldset>
                </x-admin.card>
            </div>

            <div class="grid gap-5 sm:gap-6 xl:sticky xl:top-6">
                <x-admin.card title="Image" icon="image">
                    <x-admin.image-upload label="Product photo"
                        :current="$product->image ? asset('storage/'.$product->image) : null"
                        :fallback="asset(config('admin.placeholder_images.product'))" />
                </x-admin.card>

                <x-admin.card title="Visibility" icon="eye">
                    <x-admin.toggle name="is_active" label="Show on website" :checked="$product->is_active" class="sm:col-span-2" />
                    <x-admin.toggle name="is_offer" label="Offer badge" :checked="$product->is_offer" hint="Listed under “Offers” in the shop." class="sm:col-span-2" />
                    <x-admin.input name="sort_order" label="Position" type="number" :value="$product->sort_order" min="0" max="9999" required
                        hint="Lower numbers come first in the shop." class="sm:col-span-2" />
                </x-admin.card>
            </div>
        </div>

        <x-admin.save-bar :label="$editing ? 'Save changes' : 'Add product'" :cancel="route('admin.products.index')" />
    </form>
@endsection
