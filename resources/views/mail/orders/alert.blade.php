<x-mail::message>
# New order {{ $order->number }}

**{{ $order->customer_name }}** · +91 {{ $order->customer_phone }}@if ($order->customer_email) · {{ $order->customer_email }}@endif

{{ $order->address }} – {{ $order->pincode }}

@include('mail.orders.items')

**Payment:** {{ $order->paymentLabel() }}@if ($order->isOnline()) — waiting for payment; the order counts as new once it is paid.@endif

@if ($order->notes)
**Customer note:** {{ $order->notes }}
@endif

<x-mail::button :url="$link">
Open in admin
</x-mail::button>
</x-mail::message>
