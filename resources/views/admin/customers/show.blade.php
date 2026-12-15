@extends('admin.layouts.app')

@section('title', $customer->name)

@php
    $tz = config('admin.timezone');
    $blocked = $customer->isBlocked();
    $stats = [
        ['Orders', number_format($customer->orders_count)],
        ['Spent', '₹'.number_format((int) $customer->spent)],
        ['Last order', $customer->last_order_at ? \Illuminate\Support\Carbon::parse($customer->last_order_at)->timezone($tz)->format('j M Y') : '—'],
    ];
@endphp

@section('content')
    <x-admin.page-header eyebrow="Customer" :title="$customer->name" :back="route('admin.customers.index')"
        description="Joined {{ $customer->created_at->timezone($tz)->format('j M Y') }}">
        <x-slot:actions>
            <a href="{{ route('admin.customers.edit', $customer) }}" class="btn btn-primary"><x-admin.icon name="edit" :size="17" /> Edit</a>
            @if ($customer->phone)
                <a href="tel:+91{{ $customer->phone }}" class="btn border border-line bg-white text-ink hover:border-ink-soft/40">
                    <x-admin.icon name="phone" :size="17" /> Call
                </a>
            @endif
        </x-slot:actions>
    </x-admin.page-header>

    @include('admin.partials.flash')

    <div class="grid items-start gap-5 lg:grid-cols-[minmax(0,1fr)_22rem] lg:gap-6">
        <div class="grid min-w-0 gap-5 lg:gap-6">
            <dl class="grid grid-cols-3 gap-3">
                @foreach ($stats as [$label, $value])
                    <div class="card min-w-0 p-3 sm:p-5">
                        <dt class="text-xs font-bold uppercase tracking-wider text-ink-soft">{{ $label }}</dt>
                        <dd class="mt-1 truncate text-base font-bold tabular-nums text-ink sm:text-xl">{{ $value }}</dd>
                    </div>
                @endforeach
            </dl>

            <section aria-labelledby="orders-title" class="card overflow-hidden">
                <h2 id="orders-title" class="border-b border-line/70 px-4 py-3.5 text-[0.9375rem] font-bold sm:px-5">Orders</h2>
                @if ($orders->isEmpty())
                    <div class="grid place-items-center px-6 py-12 text-center">
                        <span class="grid size-12 place-items-center rounded-2xl bg-saffron/10 text-saffron"><x-admin.icon name="receipt" :size="22" /></span>
                        <p class="mt-3 font-bold">No orders yet</p>
                        <p class="mt-1 max-w-xs text-sm text-ink-soft">Orders this customer places while signed in will show here.</p>
                    </div>
                @else
                    <ul class="divide-y divide-line/70">
                        @foreach ($orders as $order)
                            <li>
                                <a href="{{ route('admin.orders.show', $order) }}"
                                    class="group grid grid-cols-[minmax(0,1fr)_auto] items-center gap-x-4 gap-y-1 px-4 py-3.5 transition hover:bg-paper/50 sm:grid-cols-[minmax(0,1fr)_5rem_6.5rem_9rem_1.25rem] sm:px-5">
                                    <span class="min-w-0">
                                        <span class="block font-bold tabular-nums text-ink">{{ $order->number }}</span>
                                        <span class="block text-sm text-ink-soft">{{ $order->created_at->timezone($tz)->format('j M Y, g:i a') }}</span>
                                    </span>
                                    <span class="hidden text-sm text-ink-soft sm:block">{{ $order->items_count }} {{ \Illuminate\Support\Str::plural('item', $order->items_count) }}</span>
                                    <span class="col-start-2 row-start-2 text-right font-bold tabular-nums text-ink sm:col-start-auto sm:row-start-auto">₹{{ number_format($order->total) }}</span>
                                    <span class="col-start-2 row-start-1 justify-self-end sm:col-start-auto sm:row-start-auto sm:justify-self-start">
                                        @include('admin.orders.status', ['status' => $order->status])
                                    </span>
                                    <x-admin.icon name="next" :size="18" class="hidden text-ink-soft/50 transition group-hover:translate-x-0.5 group-hover:text-saffron sm:block" />
                                </a>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </section>

            {{ $orders->links('admin.partials.pagination') }}
        </div>

        <div class="grid gap-5 lg:sticky lg:top-6 lg:gap-6">
            <section aria-labelledby="profile-title" class="card p-4 sm:p-6">
                <div class="flex items-center gap-3">
                    @include('admin.customers.avatar', ['class' => 'size-12 text-base'])
                    <div class="min-w-0">
                        <h2 id="profile-title" class="truncate text-[0.9375rem] font-bold">{{ $customer->name }}</h2>
                        @if ($blocked)
                            @include('admin.customers.blocked')
                        @else
                            <p class="text-sm text-ink-soft">Can sign in</p>
                        @endif
                    </div>
                </div>
                <dl class="mt-5 grid gap-4 text-sm">
                    <div>
                        <dt class="text-xs font-bold uppercase tracking-wider text-ink-soft">Email</dt>
                        <dd class="mt-1 break-all"><a href="mailto:{{ $customer->email }}" class="text-ink hover:text-saffron">{{ $customer->email }}</a></dd>
                    </div>
                    <div>
                        <dt class="text-xs font-bold uppercase tracking-wider text-ink-soft">Mobile</dt>
                        <dd class="mt-1 font-semibold tabular-nums text-ink">{{ $customer->phone ? '+91 '.$customer->phone : '—' }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-bold uppercase tracking-wider text-ink-soft">Saved address</dt>
                        @if ($customer->address)
                            <dd class="mt-1 whitespace-pre-line break-words leading-relaxed text-ink">{{ $customer->address }}</dd>
                            <dd class="mt-1 font-semibold tabular-nums text-ink">{{ $customer->pincode }}</dd>
                        @else
                            <dd class="mt-1 text-ink-soft">None saved yet</dd>
                        @endif
                    </div>
                    @php($others = $addresses->reject(fn ($a) => $a->address === $customer->address && $a->pincode === $customer->pincode))
                    @if ($others->isNotEmpty())
                        <div>
                            <dt class="text-xs font-bold uppercase tracking-wider text-ink-soft">Other delivery addresses</dt>
                            @foreach ($others as $address)
                                <dd class="mt-2 break-words border-l-2 border-line pl-3 leading-relaxed text-ink">{{ $address->address }} <span class="font-semibold tabular-nums">{{ $address->pincode }}</span></dd>
                            @endforeach
                        </div>
                    @endif
                </dl>
            </section>

            <section aria-labelledby="access-title" class="card p-4 sm:p-6">
                <h2 id="access-title" class="text-[0.9375rem] font-bold">Account access</h2>
                <p class="mt-1 text-sm text-ink-soft">
                    {{ $blocked
                        ? 'Blocked on '.$customer->blocked_at->timezone($tz)->format('j M Y').'. Their past orders stay as they are.'
                        : 'Blocking signs the customer out and stops them signing in. Their orders are kept.' }}
                </p>
                <form method="POST" action="{{ route('admin.customers.block', $customer) }}" class="mt-4"
                    @unless ($blocked) data-confirm="{{ $customer->name }} will be signed out and will not be able to sign in." data-confirm-label="Block customer" @endunless>
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="blocked" value="{{ $blocked ? 0 : 1 }}">
                    <button type="submit" @class(['btn w-full', 'btn-primary' => $blocked, 'text-chili hover:bg-chili/10' => ! $blocked])>
                        <x-admin.icon :name="$blocked ? 'check' : 'lock'" :size="17" /> {{ $blocked ? 'Unblock customer' : 'Block customer' }}
                    </button>
                </form>
            </section>

            @include('admin.customers.access')
        </div>
    </div>
@endsection
