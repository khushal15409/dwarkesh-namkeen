@extends('admin.layouts.app')

@section('title', 'Order '.$order->number)

@php
    $placed = $order->created_at->timezone(config('admin.timezone'));
    $flow = array_slice(array_keys(\App\Models\Order::STATUSES), 0, 5); // every status except cancelled
    $step = array_search($order->status, $flow, true);
    $next = $step !== false ? ($flow[$step + 1] ?? null) : null;
@endphp

@section('content')
    <x-admin.page-header eyebrow="Order" :title="$order->number" :back="route('admin.orders.index')"
        description="Placed {{ $placed->format('j M Y, g:i a') }} · {{ $order->paymentLabel() }}">
        <x-slot:actions>
            <a href="{{ $order->whatsappUrl() }}" target="_blank" rel="noopener" class="btn btn-primary">
                <x-admin.icon name="share" :size="17" /> WhatsApp customer
            </a>
            <a href="tel:+91{{ $order->customer_phone }}" class="btn border border-line bg-white text-ink hover:border-ink-soft/40">
                <x-admin.icon name="phone" :size="17" /> Call
            </a>
        </x-slot:actions>
    </x-admin.page-header>

    @include('admin.partials.flash')

    <div class="grid items-start gap-5 lg:grid-cols-[minmax(0,1fr)_22rem] lg:gap-6">
        <div class="grid min-w-0 gap-5 lg:gap-6">
            {{-- Progress --}}
            <section aria-label="Order progress" class="card p-4 sm:p-6">
                @if ($order->isCancelled())
                    <div class="flex items-start gap-3 text-chili">
                        <span class="grid size-10 shrink-0 place-items-center rounded-xl bg-chili/10"><x-admin.icon name="x" :size="20" /></span>
                        <div>
                            <p class="font-bold">This order was cancelled</p>
                            <p class="mt-0.5 text-sm text-ink-soft">
                                @if ($order->restocked_at)
                                    Its packs went back into stock on {{ $order->restocked_at->timezone(config('admin.timezone'))->format('j M Y, g:i a') }}.
                                @endif
                            </p>
                        </div>
                    </div>
                @else
                    <ol class="grid grid-cols-5 gap-1.5 sm:gap-2">
                        @foreach ($flow as $i => $status)
                            <li class="min-w-0" @if ($i === $step) aria-current="step" @endif>
                                <span @class(['block h-1.5 rounded-full', 'bg-leaf' => $i <= $step, 'bg-paper-deep' => $i > $step])></span>
                                <span @class([
                                    'mt-2 block text-[0.6875rem] font-semibold leading-tight sm:text-xs',
                                    'text-ink' => $i === $step,
                                    'text-ink-soft' => $i !== $step,
                                ])>{{ \App\Models\Order::STATUSES[$status] }}</span>
                            </li>
                        @endforeach
                    </ol>
                @endif
            </section>

            {{-- Items --}}
            <section aria-labelledby="items-title" class="card overflow-hidden">
                <header class="flex items-center gap-3.5 border-b border-line/70 bg-paper/60 px-4 py-4 sm:px-6">
                    <span class="grid size-10 shrink-0 place-items-center rounded-xl bg-saffron/10 text-saffron"><x-admin.icon name="package" :size="20" /></span>
                    <h2 id="items-title" class="text-[0.9375rem] font-bold">Items <span class="font-semibold text-ink-soft">· {{ $order->items->sum('quantity') }} packs</span></h2>
                </header>
                <ul class="divide-y divide-line/70">
                    @foreach ($order->items as $item)
                        <li class="grid grid-cols-[minmax(0,1fr)_auto] items-center gap-x-4 px-4 py-3.5 sm:px-6">
                            <div class="min-w-0">
                                <p class="font-semibold text-ink">
                                    @if ($item->product_id)
                                        <a href="{{ route('admin.products.edit', $item->product_id) }}" class="hover:text-saffron">{{ $item->product_name }}</a>
                                    @else
                                        {{ $item->product_name }}
                                    @endif
                                </p>
                                <p class="text-sm tabular-nums text-ink-soft">{{ $item->packLabel() }} · {{ $item->quantity }} × ₹{{ number_format($item->unit_price) }}</p>
                            </div>
                            <p class="font-bold tabular-nums text-ink">₹{{ number_format($item->line_total) }}</p>
                        </li>
                    @endforeach
                </ul>
                <dl class="grid gap-2 border-t border-line/70 bg-paper/40 px-4 py-4 text-sm sm:px-6">
                    <div class="flex justify-between gap-4"><dt class="text-ink-soft">Subtotal</dt><dd class="tabular-nums">₹{{ number_format($order->subtotal) }}</dd></div>
                    <div class="flex justify-between gap-4"><dt class="text-ink-soft">Delivery ({{ $order->pincode }})</dt><dd class="tabular-nums">₹{{ number_format($order->delivery_charge) }}</dd></div>
                    <div class="flex justify-between gap-4 border-t border-line/70 pt-2 text-base font-bold"><dt>{{ $order->isOnline() ? ($order->isPaid() ? 'Total paid online' : 'Total') : 'Total to collect' }}</dt><dd class="tabular-nums">₹{{ number_format($order->total) }}</dd></div>
                </dl>
            </section>
        </div>

        <div class="grid min-w-0 gap-5 lg:sticky lg:top-6 lg:gap-6">
            {{-- Status --}}
            <section aria-labelledby="status-title" class="card p-4 sm:p-6">
                <div class="flex items-center justify-between gap-3">
                    <h2 id="status-title" class="text-[0.9375rem] font-bold">Status</h2>
                    @include('admin.orders.status', ['status' => $order->status])
                </div>

                @unless ($order->isCancelled())
                    @if ($next)
                        <form method="POST" action="{{ route('admin.orders.update', $order) }}" class="mt-4">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="status" value="{{ $next }}">
                            <button type="submit" class="btn btn-primary w-full">
                                Mark as {{ strtolower(\App\Models\Order::STATUSES[$next]) }} <x-admin.icon name="next" :size="17" />
                            </button>
                        </form>
                    @endif

                    <form method="POST" action="{{ route('admin.orders.update', $order) }}" class="mt-4 grid gap-2 border-t border-line/70 pt-4">
                        @csrf
                        @method('PATCH')
                        <label for="f-status" class="field-label mb-0">Or set any status</label>
                        <div class="flex gap-2">
                            <select id="f-status" name="status" class="control min-w-0 flex-1">
                                @foreach ($flow as $status)
                                    <option value="{{ $status }}" @selected($order->status === $status)>{{ \App\Models\Order::STATUSES[$status] }}</option>
                                @endforeach
                            </select>
                            <button type="submit" class="btn shrink-0 border border-line bg-white text-ink hover:border-ink-soft/40">Save</button>
                        </div>
                        <x-admin.error :message="$errors->first('status')" id="f-status-error" />
                    </form>

                    <form method="POST" action="{{ route('admin.orders.update', $order) }}" class="mt-4 border-t border-line/70 pt-4"
                        data-confirm="Order {{ $order->number }} will be cancelled and its packs put back in stock. This cannot be undone."
                        data-confirm-label="Cancel order">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="status" value="cancelled">
                        <button type="submit" class="btn w-full text-chili hover:bg-chili/10">
                            <x-admin.icon name="x" :size="17" /> Cancel order
                        </button>
                    </form>
                @endunless
            </section>

            @include('admin.orders.payment-card')

            {{-- Customer --}}
            <section aria-labelledby="customer-title" class="card p-4 sm:p-6">
                <h2 id="customer-title" class="text-[0.9375rem] font-bold">Customer</h2>
                <dl class="mt-4 grid gap-4 text-sm">
                    <div>
                        <dt class="text-xs font-bold uppercase tracking-wider text-ink-soft">Name</dt>
                        <dd class="mt-1 break-words font-semibold text-ink">{{ $order->customer_name }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-bold uppercase tracking-wider text-ink-soft">Mobile</dt>
                        <dd class="mt-1"><a href="tel:+91{{ $order->customer_phone }}" class="font-semibold tabular-nums text-ink hover:text-saffron">+91 {{ $order->customer_phone }}</a></dd>
                    </div>
                    @if ($order->customer_email)
                        <div>
                            <dt class="text-xs font-bold uppercase tracking-wider text-ink-soft">Email</dt>
                            <dd class="mt-1 break-all"><a href="mailto:{{ $order->customer_email }}" class="text-ink hover:text-saffron">{{ $order->customer_email }}</a></dd>
                        </div>
                    @endif
                    <div>
                        <dt class="text-xs font-bold uppercase tracking-wider text-ink-soft">Delivery address</dt>
                        <dd class="mt-1 whitespace-pre-line break-words leading-relaxed text-ink">{{ $order->address }}</dd>
                        <dd class="mt-1 font-semibold tabular-nums text-ink">{{ $order->pincode }}</dd>
                    </div>
                    @if ($order->notes)
                        <div class="rounded-field border border-saffron/30 bg-saffron/5 p-3">
                            <dt class="text-xs font-bold uppercase tracking-wider text-saffron-deep">Customer note</dt>
                            <dd class="mt-1 whitespace-pre-line break-words leading-relaxed text-ink">{{ $order->notes }}</dd>
                        </div>
                    @endif
                </dl>
            </section>
        </div>
    </div>
@endsection
