@extends('admin.layouts.app')

@section('title', 'Banners')

@section('content')
    <x-admin.page-header eyebrow="Website" title="Banners"
        description="The big slides at the top of the home page and the promo cards under the best sellers. Lower numbers show first.">
        <x-slot:actions>
            <a href="{{ route('home') }}" target="_blank" rel="noopener" class="btn btn-ghost"><x-admin.icon name="eye" :size="17" /> Preview</a>
        </x-slot:actions>
    </x-admin.page-header>

    @include('admin.partials.flash')

    <div class="grid gap-8">
        @foreach (\App\Models\Banner::PLACEMENTS as $placement => [$title])
            @php($banners = $groups[$placement] ?? collect())
            @php($live = $banners->where('is_active', true)->count())
            <section aria-labelledby="bn-{{ $placement }}">
                <div class="mb-4 flex flex-wrap items-end justify-between gap-3">
                    <div>
                        <h2 id="bn-{{ $placement }}" class="text-lg font-bold">{{ $title }}</h2>
                        <p class="text-sm text-ink-soft">
                            {{ $live }} live
                            @if ($placement === 'promo')
                                · the first {{ \App\Models\Banner::PROMO_SLOTS }} live cards are shown, the first one large
                            @else
                                · they rotate every few seconds
                            @endif
                        </p>
                    </div>
                    <a href="{{ route('admin.banners.create', ['placement' => $placement]) }}" class="btn btn-primary"><x-admin.icon name="plus" :size="17" /> Add {{ $placement === 'hero' ? 'slide' : 'card' }}</a>
                </div>

                @if ($banners->isEmpty())
                    <div class="card grid place-items-center px-6 py-12 text-center">
                        <span class="grid size-12 place-items-center rounded-2xl bg-saffron/10 text-saffron"><x-admin.icon name="image" :size="22" /></span>
                        <p class="mt-3 font-semibold">Nothing here yet</p>
                        <p class="text-sm text-ink-soft">This part of the home page stays hidden until you add one.</p>
                    </div>
                @else
                    <ul class="grid gap-4 sm:grid-cols-2 2xl:grid-cols-3">
                        @foreach ($banners as $banner)
                            <li class="card group overflow-hidden">
                                <a href="{{ route('admin.banners.edit', $banner) }}" class="relative block aspect-[16/7] overflow-hidden bg-paper-deep">
                                    <img src="{{ $banner->imageUrl() }}" alt="" loading="lazy" class="size-full object-cover transition duration-300 ease-snap group-hover:scale-[1.03]">
                                    <span class="absolute inset-0 bg-gradient-to-t from-olive-2/85 via-olive-2/20 to-transparent"></span>
                                    <span class="absolute top-3 left-3 grid size-8 place-items-center rounded-full bg-white/90 text-xs font-bold tabular-nums text-ink">{{ $banner->sort_order }}</span>
                                    <span class="absolute right-4 bottom-3 left-4 text-white">
                                        @if ($banner->eyebrow_en)
                                            <span class="block text-[0.6875rem] font-bold uppercase tracking-wider text-white/75">{{ $banner->eyebrow_en }}</span>
                                        @endif
                                        <span class="line-clamp-2 block font-bold leading-snug">{{ $banner->title_gu }}</span>
                                    </span>
                                </a>
                                <div class="flex items-center gap-2 py-2 pr-2 pl-4">
                                    @include('admin.partials.status-pill', ['active' => $banner->is_active])
                                    <span class="min-w-0 flex-1 truncate text-sm text-ink-soft">{{ $banner->link ?: '/shop' }}</span>
                                    @include('admin.partials.row-actions', ['edit' => route('admin.banners.edit', $banner), 'delete' => route('admin.banners.destroy', $banner), 'name' => $banner->title_en])
                                </div>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </section>
        @endforeach
    </div>
@endsection
