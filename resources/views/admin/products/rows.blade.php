{{-- Product table rows; also sent to DataTables as JSON. --}}
@php($packLabel = fn (int $w) => $w >= 1000 ? ($w / 1000).' kg' : $w.' g')
@foreach ($products as $product)
    <tr>
        <td><img src="{{ $product->image ? asset('storage/'.$product->image) : asset(config('admin.placeholder_images.product')) }}" alt=""
                class="size-12 rounded-xl border border-line bg-paper object-cover" loading="lazy"></td>
        <td class="max-w-0 min-w-44">
            <a href="{{ route('admin.products.edit', $product) }}" class="flex items-center gap-2 font-bold text-ink hover:text-saffron">
                <span class="truncate">{{ $product->name_gu }}</span>
                @if ($product->is_offer)
                    <span class="shrink-0 rounded-md bg-saffron/15 px-1.5 py-0.5 text-[0.625rem] font-bold tracking-wide text-saffron-deep uppercase">Offer</span>
                @endif
            </a>
            <span class="block truncate text-sm text-ink-soft">{{ $product->name_en }}</span>
        </td>
        <td class="text-ink-soft">{{ $product->category->name_en }}</td>
        <td class="whitespace-nowrap">
            <span class="font-bold text-ink tabular-nums">₹{{ number_format($product->price_per_kg) }}</span>
            @if ($product->mrp_per_kg > $product->price_per_kg)
                <span class="ml-1 text-ink-soft tabular-nums line-through">₹{{ number_format($product->mrp_per_kg) }}</span>
            @endif
        </td>
        <td>
            <span class="flex flex-wrap justify-end gap-1.5 lg:justify-start">
                @foreach ($product->weights as $w)
                    @php($qty = $product->stockFor($w))
                    <span @class([
                        'inline-flex items-center gap-1 rounded-lg border px-2 py-1 text-xs font-semibold whitespace-nowrap',
                        'border-chili/30 bg-chili/5 text-chili' => $qty === 0,
                        'border-saffron/30 bg-saffron/5 text-saffron-deep' => $qty > 0 && $qty <= \App\Models\Product::LOW_STOCK,
                        'border-line bg-white text-ink-soft' => $qty > \App\Models\Product::LOW_STOCK,
                    ]) title="{{ $qty === 0 ? 'Out of stock' : $qty.' packs' }}">
                        {{ $packLabel($w) }} <span class="text-ink">{{ $qty === 0 ? 'Out' : $qty }}</span>
                    </span>
                @endforeach
            </span>
        </td>
        <td>@include('admin.partials.status-pill', ['active' => $product->is_active])</td>
        <td class="text-right">
            @include('admin.partials.row-actions', [
                'edit' => route('admin.products.edit', $product),
                'delete' => route('admin.products.destroy', $product),
                'name' => $product->name_en,
            ])
        </td>
    </tr>
@endforeach
