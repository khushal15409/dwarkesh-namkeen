{{-- "Name (pack) × qty, …" for one order --}}
@php($catalogue = app(\App\Services\Catalogue::class))
{{ $items->map(fn ($i) => ($catalogue->product($i->product_slug)?->name() ?? $i->product_name).' ('.__('dn.w.'.$i->weight).') × '.$i->quantity)->implode(', ') }}
