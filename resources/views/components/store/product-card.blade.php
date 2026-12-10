@props(['product', 'mode' => 'grid'])
@php
    $weight = $product->firstWeight();
    $off = $product->offPercent($weight);
    $stock = $product->stockFor($weight);
    $name = $product->name();
    $wished = app(\App\Services\Wishlist::class)->has($product->slug);
@endphp
@if ($mode === 'grid')<div class="col">@endif
<div class="product-item dn-pc{{ $mode === 'slide' ? ' swiper-slide' : '' }}" data-id="{{ $product->slug }}" data-packs="{{ json_encode($product->packs()) }}">
  <div class="dn-pc-media">
    <span class="dn-pc-ribbon" @unless ($off) hidden @endunless>{{ $off }}% OFF</span>
    <form method="POST" action="{{ route('wishlist.toggle') }}" data-dn-ajax>
      @csrf
      <input type="hidden" name="id" value="{{ $product->slug }}">
      <button type="submit" class="dn-pc-wish dn-wish{{ $wished ? ' active' : '' }}" title="{{ __('dn.card.wish') }}" aria-label="{{ __('dn.card.wish') }}" aria-pressed="{{ $wished ? 'true' : 'false' }}"><svg viewBox="0 0 24 24" width="24" height="24" aria-hidden="true"><path d="M12 20.7s-7.6-4.6-9.6-9.3C1 8 3 4.5 6.6 4.3c2.1-.1 3.7 1 5.4 3 1.7-2 3.3-3.1 5.4-3 3.6.2 5.6 3.7 4.2 7.1-2 4.7-9.6 9.3-9.6 9.3z"/></svg></button>
    </form>
    <a href="{{ $product->url() }}" title="{{ $name }}"><img src="{{ $product->imageUrl() }}" alt="{{ $name }} – {{ __('dn.brand') }}" loading="lazy" width="240" height="200"></a>
  </div>
  <form class="dn-pc-body" method="POST" action="{{ route('cart.store') }}" data-dn-ajax>
    @csrf
    <input type="hidden" name="id" value="{{ $product->slug }}">
    <h3 class="dn-pc-title"><a href="{{ $product->url() }}">{{ $name }}</a></h3>
    <select name="w" class="dn-pc-weight dn-w" aria-label="{{ __('dn.card.weight') }}">
      @foreach ($product->weights as $w)
        <option value="{{ $w }}" @selected($w == $weight)>{{ __('dn.w.'.$w) }}{{ $product->stockFor($w) <= 0 ? ' – '.__('dn.card.out') : '' }}</option>
      @endforeach
    </select>
    <div class="dn-pc-price dn-price">@include('partials.store.price', ['product' => $product, 'weight' => $weight])</div>
    <div class="dn-stock dn-pc-stock">{{ $stock <= 0 ? __('dn.card.out') : ($stock <= \App\Models\Product::LOW_STOCK ? __('dn.card.low', ['n' => $stock]) : '') }}</div>
    <button type="submit" class="dn-pc-add btn-cart dn-add{{ $stock <= 0 ? ' disabled' : '' }}" @disabled($stock <= 0)><x-store.icon name="cart-add" :stroke="2" /><span>{{ __('dn.card.add') }}</span><i class="dn-pc-plus"><svg viewBox="0 0 24 24" width="12" height="12" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="3.5" stroke-linecap="round"><path d="M12 5v14M5 12h14"/></svg></i></button>
  </form>
</div>
@if ($mode === 'grid')</div>@endif
