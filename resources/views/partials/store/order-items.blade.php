{{-- Packs of a placed order; the name is the live product's in the current language, else the one saved with the order. --}}
@php($catalogue = app(\App\Services\Catalogue::class))
<div class="dn-co-items">
  @foreach ($items as $item)
    @php($product = $catalogue->product($item->product_slug))
    <div class="dn-co-item"><img src="{{ $product?->imageUrl() ?? \App\Services\Catalogue::placeholder('product') }}" alt="" width="54" height="54"><span class="dn-co-q">{{ $item->quantity }}</span><div><strong>{{ $product?->name() ?? $item->product_name }}</strong><small>{{ __('dn.w.'.$item->weight) }}</small></div><span>{{ money($item->line_total) }}</span></div>
  @endforeach
</div>
