<aside id="admin-nav"
    class="fixed top-16 bottom-0 left-0 z-40 flex w-[min(17rem,85vw)] -translate-x-full flex-col bg-olive-2 text-white transition-transform duration-200 ease-snap
           group-data-[nav-open]/shell:translate-x-0 lg:sticky lg:top-0 lg:h-dvh lg:w-auto lg:translate-x-0">
    <div class="hidden h-[4.5rem] shrink-0 items-center border-b border-white/[0.07] px-6 lg:flex">
        @include('admin.partials.wordmark')
    </div>

    <nav aria-label="Admin" class="admin-scroll flex-1 overflow-y-auto px-3 py-4">
        @foreach (config('admin.nav') as $group => $items)
            <p @class(['px-3 pb-1.5 text-[0.6875rem] font-bold uppercase tracking-[0.16em] text-white/35', 'mt-5' => ! $loop->first])>{{ $group }}</p>
            <ul class="grid gap-0.5">
                @foreach ($items as $item)
                    @php($active = request()->routeIs($item['match'] ?? \Illuminate\Support\Str::beforeLast($item['route'], '.').'.*'))
                    <li>
                        <a href="{{ route($item['route']) }}" @if ($active) aria-current="page" @endif
                            @class([
                                'group relative flex min-h-11 items-center gap-3 rounded-xl px-3 text-sm font-semibold transition duration-150 ease-snap',
                                'bg-white/[0.09] text-white' => $active,
                                'text-white/70 hover:bg-white/[0.05] hover:text-white' => ! $active,
                            ])>
                            @if ($active)
                                <span class="absolute inset-y-2 -left-3 w-1 rounded-r-full bg-saffron"></span>
                            @endif
                            <span @class(['grid size-8 shrink-0 place-items-center rounded-lg transition',
                                'bg-saffron text-white shadow-[0_6px_16px_-6px] shadow-saffron' => $active,
                                'bg-white/[0.05] text-white/70 group-hover:text-white' => ! $active])>
                                <x-admin.icon :name="$item['icon']" :size="17" />
                            </span>
                            <span class="truncate">{{ $item['label'] }}</span>
                            @if ($count = $navBadges[$item['route']] ?? 0)
                                <span class="ml-auto min-w-6 rounded-full bg-saffron px-1.5 py-0.5 text-center text-[0.6875rem] font-bold tabular-nums text-white"
                                    title="{{ $count }} new">{{ $count > 99 ? '99+' : $count }}<span class="sr-only"> new</span></span>
                            @endif
                        </a>
                    </li>
                @endforeach
            </ul>
        @endforeach
    </nav>

    <div class="shrink-0 border-t border-white/[0.07] p-3">
        <a href="{{ route('home') }}" target="_blank" rel="noopener"
            class="flex min-h-11 items-center gap-3 rounded-xl bg-white/[0.05] px-3 text-sm font-semibold text-white/80 transition hover:bg-white/[0.09] hover:text-white">
            <span class="relative flex size-2"><span class="absolute inline-flex size-full animate-ping rounded-full bg-leaf/70"></span><span class="relative inline-flex size-2 rounded-full bg-leaf"></span></span>
            Store is live
            <x-admin.icon name="external" :size="16" class="ml-auto text-white/50" />
        </a>
    </div>
</aside>
