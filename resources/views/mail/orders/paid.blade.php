<x-mail::message>
# {{ __('dn.mail.paid.title') }}

{{ __('dn.mail.hi', ['name' => $order->customer_name]) }} {{ __('dn.mail.paid.intro', ['amt' => '₹'.number_format($order->total), 'n' => $order->number]) }}

@include('mail.orders.items')

<x-mail::button :url="$link">
{{ __('dn.mail.view') }}
</x-mail::button>

{{ __('dn.mail.thanks') }}<br>
{{ $brand }}
</x-mail::message>
