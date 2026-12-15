<x-mail::message>
# {{ __('dn.mail.placed.title') }}

{{ __('dn.mail.hi', ['name' => $order->customer_name]) }} {{ __('dn.mail.placed.intro', ['n' => $order->number]) }}

@include('mail.orders.items')

**{{ __('dn.ty.to') }}:** {{ $order->address }} – {{ $order->pincode }}

@if ($order->awaitsPayment())
{{ __('dn.mail.placed.unpaid') }}

<x-mail::button :url="\Illuminate\Support\Facades\URL::signedRoute('pay', $order->number)" color="success">
{{ __('dn.pay.now', ['amt' => '₹'.number_format($order->total)]) }}
</x-mail::button>
@else
**{{ __('dn.co.payment') }}:** {{ $order->isOnline() ? __('dn.pay.online') : __('dn.pay.cod') }}

<x-mail::button :url="$link">
{{ __('dn.mail.view') }}
</x-mail::button>
@endif

{{ __('dn.mail.thanks') }}<br>
{{ $brand }}
</x-mail::message>
