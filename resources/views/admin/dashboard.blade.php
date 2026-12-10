@extends('admin.layouts.app')

@section('title', 'Dashboard')

@php
    $admin = auth('admin')->user();
    $hour = (int) now(config('admin.timezone'))->format('G');
    $greeting = $hour < 12 ? 'Good morning' : ($hour < 17 ? 'Good afternoon' : 'Good evening');
    $period = \App\Services\Admin\DashboardStats::RANGES[$stats->days];
    $cards = [
        ['Revenue', 'rupee', '₹'.number_format($kpis['revenue'][0]), $kpis['revenue'][1], 'Paid and pending orders, cancelled left out'],
        ['Orders', 'receipt', number_format($kpis['orders'][0]), $kpis['orders'][1], 'Orders placed, cancelled left out'],
        ['Average order', 'wallet', '₹'.number_format($kpis['average'][0]), $kpis['average'][1], 'Revenue ÷ orders'],
        ['New customers', 'users', number_format($kpis['customers'][0]), $kpis['customers'][1], 'Accounts created'],
    ];
    $statusTotal = max(1, array_sum($statuses));
    $statusColor = ['new' => 'bg-saffron', 'confirmed' => 'bg-olive', 'packed' => 'bg-[#c9a227]', 'out_for_delivery' => 'bg-leaf/60', 'delivered' => 'bg-leaf', 'cancelled' => 'bg-chili'];
    $chartPoints = array_map(fn ($d) => [$d['date']->format($stats->days > 30 ? 'j M' : 'j M'), $d['revenue'], $d['orders'].' '.\Illuminate\Support\Str::plural('order', $d['orders'])], $daily);
    $tz = config('admin.timezone');
@endphp

@section('content')
    <header class="mb-6 flex flex-col gap-4 sm:mb-8 md:flex-row md:items-end md:justify-between">
        <div class="min-w-0">
            <p class="text-xs font-bold uppercase tracking-[0.2em] text-saffron">Overview</p>
            <h1 class="mt-1 text-[clamp(1.75rem,4vw,2.25rem)] font-bold leading-tight tracking-tight">{{ $greeting }}, {{ \Illuminate\Support\Str::before($admin->name, ' ') }}</h1>
            <p class="mt-2 text-[0.9375rem] text-ink-soft">How the store did over the last {{ $period }}.</p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <nav aria-label="Period" class="inline-flex rounded-full border border-line bg-white p-1">
                @foreach (\App\Services\Admin\DashboardStats::RANGES as $days => $label)
                    <a href="{{ route('admin.home', ['range' => $days]) }}" @if ($days === $stats->days) aria-current="true" @endif
                        @class(['inline-flex min-h-9 items-center rounded-full px-3.5 text-sm font-semibold transition',
                            'bg-olive-2 text-white shadow-sm' => $days === $stats->days,
                            'text-ink-soft hover:text-ink' => $days !== $stats->days])>{{ $label }}</a>
                @endforeach
            </nav>
            <a href="{{ route('admin.products.create') }}" class="btn btn-primary"><x-admin.icon name="plus" :size="18" /> Add product</a>
        </div>
    </header>

    {{-- KPI cards --}}
    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        @foreach ($cards as [$label, $icon, $value, $change, $hint])
            <section @class(['card kpi', 'kpi--feature' => $loop->first]) title="{{ $hint }}">
                <div class="flex items-center justify-between gap-3">
                    <h2 class="text-sm font-semibold opacity-75">{{ $label }}</h2>
                    <span class="kpi-icon"><x-admin.icon :name="$icon" :size="18" /></span>
                </div>
                <p class="mt-3 text-[clamp(1.5rem,3vw,1.875rem)] font-bold leading-none tracking-tight tabular-nums">{{ $value }}</p>
                <p class="mt-3 flex items-center gap-2 text-xs">
                    @if ($change === null)
                        <span class="kpi-change">—</span>
                    @else
                        <span @class(['kpi-change', 'kpi-change--up' => $change >= 0, 'kpi-change--down' => $change < 0])>
                            <x-admin.icon :name="$change >= 0 ? 'trend-up' : 'trend-down'" :size="13" /> {{ abs($change) }}%
                        </span>
                    @endif
                    <span class="opacity-60">vs previous {{ $period }}</span>
                </p>
            </section>
        @endforeach
    </div>

    <div class="mt-5 grid gap-5 sm:mt-6 sm:gap-6 xl:grid-cols-3">
        {{-- Sales over time --}}
        <section class="card p-4 sm:p-6 xl:col-span-2" aria-labelledby="sales-title">
            <div class="mb-5 flex flex-wrap items-end justify-between gap-3">
                <div>
                    <h2 id="sales-title" class="text-[0.9375rem] font-bold">Sales</h2>
                    <p class="text-[0.8125rem] text-ink-soft">Daily revenue, cancelled orders left out</p>
                </div>
                <p class="text-right">
                    <span class="block text-xl font-bold tabular-nums">₹{{ number_format($kpis['revenue'][0]) }}</span>
                    <span class="text-xs text-ink-soft">{{ number_format($kpis['orders'][0]) }} {{ \Illuminate\Support\Str::plural('order', $kpis['orders'][0]) }}</span>
                </p>
            </div>
            <x-admin.area-chart :points="$chartPoints" />
        </section>

        {{-- Orders by status --}}
        <section class="card p-4 sm:p-6" aria-labelledby="status-title">
            <h2 id="status-title" class="text-[0.9375rem] font-bold">Orders by status</h2>
            <p class="text-[0.8125rem] text-ink-soft">{{ array_sum($statuses) }} placed in the last {{ $period }}</p>
            <div class="mt-5 flex h-3 overflow-hidden rounded-full bg-paper-deep" role="img" aria-label="Share of orders by status">
                @foreach ($statuses as $status => $count)
                    @if ($count)
                        <span class="{{ $statusColor[$status] }} h-full border-r-2 border-white last:border-0" style="width: {{ $count / $statusTotal * 100 }}%"></span>
                    @endif
                @endforeach
            </div>
            <ul class="mt-5 grid gap-1">
                @foreach ($statuses as $status => $count)
                    <li>
                        <a href="{{ route('admin.orders.index', ['status' => $status]) }}" class="-mx-2 flex min-h-11 items-center gap-3 rounded-xl px-2 text-sm transition hover:bg-paper">
                            <span class="size-2.5 rounded-full {{ $statusColor[$status] }}"></span>
                            <span class="flex-1 font-semibold">{{ \App\Models\Order::STATUSES[$status] }}</span>
                            <span class="tabular-nums text-ink-soft">{{ round($count / $statusTotal * 100) }}%</span>
                            <span class="w-8 text-right font-bold tabular-nums">{{ $count }}</span>
                        </a>
                    </li>
                @endforeach
            </ul>
        </section>
    </div>

    <div class="mt-5 grid gap-5 sm:mt-6 sm:gap-6 xl:grid-cols-3">
        {{-- Recent orders --}}
        <section class="card overflow-hidden xl:col-span-2" aria-labelledby="recent-title">
            <div class="flex items-center justify-between gap-3 border-b border-line/70 px-4 py-4 sm:px-6">
                <h2 id="recent-title" class="text-[0.9375rem] font-bold">Recent orders</h2>
                <a href="{{ route('admin.orders.index') }}" class="link-more">All orders <x-admin.icon name="next" :size="15" /></a>
            </div>
            @forelse ($recentOrders as $order)
                <a href="{{ route('admin.orders.show', $order) }}" class="flex items-center gap-3 border-b border-line/50 px-4 py-3 transition last:border-0 hover:bg-paper sm:gap-4 sm:px-6">
                    <span class="grid size-10 shrink-0 place-items-center rounded-full bg-paper-deep text-sm font-bold text-olive">{{ mb_strtoupper(mb_substr($order->customer_name, 0, 1)) }}</span>
                    <span class="min-w-0 flex-1">
                        <span class="block truncate text-sm font-semibold">{{ $order->customer_name }}</span>
                        <span class="block truncate text-xs text-ink-soft tabular-nums">{{ $order->number }} · {{ $order->created_at->timezone($tz)->diffForHumans() }}</span>
                    </span>
                    <span class="hidden sm:block">@include('admin.orders.status', ['status' => $order->status])</span>
                    <span class="w-20 text-right text-sm font-bold tabular-nums">₹{{ number_format($order->total) }}</span>
                </a>
            @empty
                <div class="grid place-items-center px-6 py-14 text-center">
                    <span class="grid size-12 place-items-center rounded-2xl bg-paper-deep text-ink-soft"><x-admin.icon name="receipt" :size="22" /></span>
                    <p class="mt-3 font-semibold">No orders yet</p>
                    <p class="text-sm text-ink-soft">New orders from the website show up here.</p>
                </div>
            @endforelse
        </section>

        {{-- Best sellers --}}
        <section class="card p-4 sm:p-6" aria-labelledby="top-title">
            <h2 id="top-title" class="text-[0.9375rem] font-bold">Best sellers</h2>
            <p class="text-[0.8125rem] text-ink-soft">Packs sold in the last {{ $period }}</p>
            @php($topQty = max(1, (int) ($topProducts->max('qty') ?? 1)))
            <ol class="mt-4 grid gap-4">
                @forelse ($topProducts as $row)
                    <li>
                        <div class="flex items-baseline justify-between gap-3 text-sm">
                            <span class="min-w-0 truncate font-semibold"><span class="mr-1.5 text-ink-soft tabular-nums">{{ $loop->iteration }}.</span>{{ $row->product_name }}</span>
                            <span class="shrink-0 tabular-nums text-ink-soft">{{ $row->qty }} · <b class="text-ink">₹{{ number_format($row->revenue) }}</b></span>
                        </div>
                        <div class="mt-1.5 h-1.5 overflow-hidden rounded-full bg-paper-deep"><div class="h-full rounded-full bg-saffron" style="width: {{ $row->qty / $topQty * 100 }}%"></div></div>
                    </li>
                @empty
                    <li class="py-8 text-center text-sm text-ink-soft">Nothing sold in this period yet.</li>
                @endforelse
            </ol>
        </section>
    </div>

    <div class="mt-5 grid gap-5 sm:mt-6 sm:gap-6 lg:grid-cols-2">
        {{-- Low stock --}}
        <section class="card overflow-hidden" aria-labelledby="stock-title">
            <div class="flex items-center justify-between gap-3 border-b border-line/70 px-4 py-4 sm:px-6">
                <div>
                    <h2 id="stock-title" class="text-[0.9375rem] font-bold">Running low</h2>
                    <p class="text-[0.8125rem] text-ink-soft">Packs with {{ \App\Models\Product::LOW_STOCK }} or fewer left</p>
                </div>
                <a href="{{ route('admin.products.index') }}" class="link-more">Products <x-admin.icon name="next" :size="15" /></a>
            </div>
            @forelse ($lowStock as ['product' => $product, 'packs' => $packs])
                <a href="{{ route('admin.products.edit', $product) }}" class="flex items-center gap-3 border-b border-line/50 px-4 py-3 transition last:border-0 hover:bg-paper sm:px-6">
                    <img src="{{ $product->imageUrl() }}" alt="" class="size-10 shrink-0 rounded-lg bg-paper-deep object-cover" loading="lazy">
                    <span class="min-w-0 flex-1 truncate text-sm font-semibold">{{ $product->name_en ?: $product->name_gu }}</span>
                    <span class="flex shrink-0 flex-wrap justify-end gap-1">
                        @foreach ($packs as $weight => $left)
                            <span @class(['rounded-full px-2 py-0.5 text-xs font-bold tabular-nums', 'bg-chili/10 text-chili' => ! $left, 'bg-saffron/10 text-saffron-deep' => $left])>
                                {{ $weight >= 1000 ? ($weight / 1000).' kg' : $weight.' g' }}: {{ $left ?: 'out' }}
                            </span>
                        @endforeach
                    </span>
                </a>
            @empty
                <div class="flex items-center gap-3 px-4 py-6 sm:px-6">
                    <span class="grid size-10 place-items-center rounded-full bg-leaf/15 text-olive"><x-admin.icon name="check" :size="20" /></span>
                    <p class="text-sm"><b>All stocked up.</b> <span class="text-ink-soft">No live product is running low.</span></p>
                </div>
            @endforelse
        </section>

        {{-- Shortcuts --}}
        <section class="card p-4 sm:p-6" aria-labelledby="quick-title">
            <h2 id="quick-title" class="text-[0.9375rem] font-bold">Quick actions</h2>
            <p class="text-[0.8125rem] text-ink-soft">{{ $catalogue['live'] }} of {{ $catalogue['all'] }} products are live on the website</p>
            <div class="mt-4 grid grid-cols-2 gap-3 sm:grid-cols-3">
                @foreach ([
                    ['New orders', 'bell', route('admin.orders.index', ['status' => 'new'])],
                    ['Add product', 'plus', route('admin.products.create')],
                    ['Banners', 'image', route('admin.banners.index')],
                    ['Home sections', 'layout', route('admin.home-sections.edit')],
                    ['Write a post', 'pen', route('admin.blog.create')],
                    ['Website text', 'type', route('admin.site-texts.edit')],
                ] as [$label, $icon, $href])
                    <a href="{{ $href }}" class="quick-tile group">
                        <span class="grid size-10 place-items-center rounded-xl bg-saffron/10 text-saffron transition group-hover:bg-saffron group-hover:text-white"><x-admin.icon :name="$icon" :size="19" /></span>
                        <span class="text-sm font-semibold">{{ $label }}</span>
                    </a>
                @endforeach
            </div>
        </section>
    </div>
@endsection
