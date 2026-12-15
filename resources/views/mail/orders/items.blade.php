<x-mail::table>
| {{ __('dn.mail.item') }} | {{ __('dn.mail.qty') }} | {{ __('dn.cart.total') }} |
|:--|:--:|--:|
@foreach ($order->items as $item)
| {{ $item->product_name }} ({{ $item->packLabel() }}) | {{ $item->quantity }} | ₹{{ number_format($item->line_total) }} |
@endforeach
| {{ __('dn.cart.delivery') }} | | ₹{{ number_format($order->delivery_charge) }} |
| **{{ __('dn.cart.total') }}** | | **₹{{ number_format($order->total) }}** |
</x-mail::table>
