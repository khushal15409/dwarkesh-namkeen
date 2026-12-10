{{-- ~~MRP~~  price  [n% OFF] for one pack --}}
@php($off = $product->offPercent($weight))
@if ($off)<del class="dn-pc-mrp">{{ money($product->packMrp($weight)) }}</del>@endif<span class="dn-pc-sell">{{ money($product->packPrice($weight)) }}</span>@if ($off)<span class="dn-pc-save">{{ __('dn.card.off', ['n' => $off]) }}</span>@endif
