@extends('layouts.app')

@if ($product)
  @php
    $name = $product->name();
    $weight = $product->firstWeight();
    $stock = $product->stockFor($weight);
    $off = $product->offPercent($weight);
    $wished = app(\App\Services\Wishlist::class)->has($product->slug);
    $category = $product->category;
  @endphp
  @section('title', $name)
  @section('description', $product->description())
@else
  @section('title', __('dn.pd.notfound'))
@endif

@section('content')
  @unless ($product)
    @include('partials.store.page-head', ['title' => __('dn.pd.notfound'), 'crumbs' => [[route('shop'), __('dn.nav.shop')]]])
    <section class="dn-page dn-pd-page"><div class="container-lg"><x-store.empty icon="bag" :text="__('dn.pd.notfound')" :href="route('shop')" :button="__('dn.cart.shopmore')" /></div></section>
  @else
    @include('partials.store.page-head', ['title' => $name, 'crumbs' => [[route('shop'), __('dn.nav.shop')], [$category->url(), $category->name()]]])
    <section class="dn-page dn-pd-page"><div class="container-lg" id="dnProduct">
      <div class="row g-4 g-xl-5">
        <div class="col-md-6"><div class="dn-pd-gallery">
          {{-- One picture per product for now, shown three times so the gallery keeps its layout. --}}
          <div class="dn-pd-thumbs"><div class="swiper product-thumbnail-slider"><div class="swiper-wrapper">
            @foreach (range(1, 3) as $i)
              <div class="swiper-slide"><img src="{{ $product->imageUrl() }}" alt="{{ $name }}" class="thumb-image" width="100" height="100"></div>
            @endforeach
          </div></div></div>
          <div class="dn-pd-main"><span class="dn-pc-ribbon" id="dnPdRibbon" @unless ($off) hidden @endunless>{{ $off }}% OFF</span><div class="swiper product-large-slider"><div class="swiper-wrapper">
            @foreach (range(1, 3) as $i)
              <div class="swiper-slide"><a href="{{ $product->imageUrl() }}" class="image-link" title="{{ $name }}"><img src="{{ $product->imageUrl() }}" alt="{{ $name }} – {{ __('dn.brand') }}" width="520" height="520"></a></div>
            @endforeach
          </div><div class="swiper-pagination"></div></div></div>
        </div></div>
        <div class="col-md-6" data-id="{{ $product->slug }}" id="dnBuy">
          <form class="dn-pd-info" method="POST" action="{{ route('cart.store') }}" data-dn-ajax data-packs="{{ json_encode($product->packs()) }}">
            @csrf
            <input type="hidden" name="id" value="{{ $product->slug }}">
            <a class="dn-pd-cat" href="{{ $category->url() }}"><img src="{{ $category->thumbUrl() }}" alt="" width="26" height="26">{{ $category->name() }}</a>
            <h1 class="dn-pd-title">{{ $name }}</h1>
            <div class="dn-pd-price dn-pc-price" id="dnPrice">@include('partials.store.price', ['product' => $product, 'weight' => $weight])</div>
            <div class="dn-pd-per" id="dnPer">{{ __('dn.pd.per', ['w' => __('dn.w.'.$weight)]) }}</div>
            <p class="dn-pd-desc">{{ $product->description() }}</p>
            <div class="dn-pd-label">{{ __('dn.card.weight') }}</div>
            <div class="dn-wbtns">
              @foreach ($product->weights as $w)
                <input type="radio" class="btn-check dn-pw" name="w" id="pw{{ $w }}" value="{{ $w }}" data-label="{{ __('dn.w.'.$w) }}" @checked($w == $weight) @disabled($product->stockFor($w) <= 0)><label class="dn-wbtn" for="pw{{ $w }}">{{ __('dn.w.'.$w) }}</label>
              @endforeach
            </div>
            <div class="dn-pd-label">{{ __('dn.card.qty') }}</div>
            <div class="dn-pd-actions">
              <div class="dn-qty dn-qty-lg"><button type="button" id="dnMinus" aria-label="−">−</button><input type="number" id="dnQty" name="q" value="1" min="1" max="{{ max(1, $stock) }}" aria-label="{{ __('dn.card.qty') }}"><button type="button" id="dnPlus" aria-label="+">+</button></div>
              <button class="dn-btn dn-btn-red dn-btn-lg" id="dnAddBtn" type="submit" @disabled($stock <= 0)><x-store.icon name="bag" /><span>{{ __('dn.card.add') }}</span></button>
              <button class="dn-pd-wish dn-wish{{ $wished ? ' active' : '' }}" type="submit" form="dnWishForm" aria-label="{{ __('dn.card.wish') }}" title="{{ __('dn.card.wish') }}" aria-pressed="{{ $wished ? 'true' : 'false' }}"><x-store.icon name="heart" :size="22" /></button>
            </div>
            <div class="dn-pd-stock" id="dnStock">
              @if ($stock <= 0)
                <span class="is-out">{{ __('dn.card.out') }}</span>
              @elseif ($stock <= \App\Models\Product::LOW_STOCK)
                <span class="is-low">{{ __('dn.card.low', ['n' => $stock]) }}</span>
              @else
                <span class="is-in"><x-store.icon name="check" :size="16" :stroke="2.6" />{{ __('dn.pd.instock') }}</span>
              @endif
            </div>
            @include('partials.store.trust')
            @if ($store->get('demo_prices'))<div class="dn-note">{{ __('dn.pd.demo') }}</div>@endif
          </form>
          <form id="dnWishForm" method="POST" action="{{ route('wishlist.toggle') }}" data-dn-ajax hidden>@csrf<input type="hidden" name="id" value="{{ $product->slug }}"></form>
        </div>
      </div>
      <div class="dn-tabs-wrap"><ul class="nav dn-tabs" role="tablist">
        <li class="nav-item"><button class="nav-link active" data-bs-toggle="tab" data-bs-target="#tabDesc" type="button" role="tab">{{ __('dn.pd.desc') }}</button></li>
        <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#tabIng" type="button" role="tab">{{ __('dn.pd.ing') }}</button></li>
        <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#tabRev" type="button" role="tab">{{ __('dn.pd.reviews') }} (0)</button></li></ul>
        <div class="tab-content dn-tab-body">
          <div class="tab-pane fade show active" id="tabDesc" role="tabpanel"><p>{{ $product->description() }}</p></div>
          <div class="tab-pane fade" id="tabIng" role="tabpanel"><p>{{ $product->ingredients() }}</p><p class="small text-muted mb-0">{{ __('dn.pd.demo') }}</p></div>
          <div class="tab-pane fade" id="tabRev" role="tabpanel"><p class="mb-0">{{ __('dn.pd.noreviews') }}</p></div>
        </div>
      </div>
    </div></section>
    <section id="related-products" class="products-carousel dn-related">
      <div class="container-lg overflow-hidden pb-5">
        <div class="section-header d-flex flex-wrap justify-content-between align-items-center my-4">
          <h2 class="section-title">{{ __('dn.sec.related') }}</h2>
          <div class="swiper-buttons">
            <button class="swiper-prev products-carousel-prev btn btn-primary" aria-label="Previous">❮</button>
            <button class="swiper-next products-carousel-next btn btn-primary" aria-label="Next">❯</button>
          </div>
        </div>
        <div class="swiper"><div class="swiper-wrapper" id="dnRelated">
          @foreach ($related as $r)
            <x-store.product-card :product="$r" mode="slide" />
          @endforeach
        </div></div>
      </div>
    </section>
  @endunless
@endsection
