{{-- The customer's orders (or this browser's guest orders), newest first, with pay-again for unpaid online orders. --}}
<div class="dn-acc-head"><h2>{{ __('dn.acc.orders') }}</h2><p>{{ __('dn.acc.orders.sub') }}</p></div>
@forelse ($orders as $order)
  @php($tone = match (true) { $order->isCancelled() => 'is-bad', $order->status === 'delivered' => 'is-done', default => 'is-open' })
  <article class="dn-ord">
    <header class="dn-ord-head">
      <div><strong>#{{ $order->number }}</strong>
        <small><x-store.icon name="cal" :size="14" />{{ $order->created_at->timezone(config('admin.timezone'))->locale(\App\Support\Locale::REGIONS[app()->getLocale()])->isoFormat('D MMM YYYY') }}</small></div>
      <span class="dn-ord-status {{ $tone }}">{{ __('dn.os.'.$order->status) }}</span>
    </header>
    <div class="dn-ord-items">@include('partials.store.order-summary', ['items' => $order->items])</div>
    <footer class="dn-ord-foot">
      <div class="dn-ord-total"><strong>{{ money($order->total) }}</strong>
        <span class="dn-ord-pay{{ $order->awaitsPayment() ? ' is-due' : '' }}">
          <x-store.icon :name="$order->isOnline() ? 'shield' : 'cash'" :size="14" />{{ $order->isOnline() ? __('dn.pay.status.'.$order->payment_status) : __('dn.pay.cod') }}
        </span></div>
      <div class="dn-ord-actions">
        @if ($order->awaitsPayment())
          <a href="{{ route('pay', $order->number) }}" class="dn-btn dn-btn-red">{{ __('dn.pay.now', ['amt' => money($order->total)]) }}</a>
        @endif
        <a href="{{ route('thanks', $order->number) }}" class="dn-btn dn-btn-outline">{{ __('dn.acc.view') }}</a>
      </div>
    </footer>
  </article>
@empty
  <x-store.empty icon="box" :text="__('dn.acc.noorders')" :href="route('shop')" :button="__('dn.cart.shopmore')" />
@endforelse
