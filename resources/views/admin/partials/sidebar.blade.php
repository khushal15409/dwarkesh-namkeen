@php($admin = auth('admin')->user())
<aside id="admin-nav"
    class="fixed top-16 bottom-0 left-0 z-40 flex w-[min(17rem,85vw)] -translate-x-full flex-col bg-olive-2 text-white transition-transform duration-200 ease-snap
           group-data-[nav-open]/shell:translate-x-0 lg:sticky lg:top-0 lg:h-dvh lg:w-auto lg:translate-x-0
           bg-[radial-gradient(circle_at_1px_1px,rgb(255_255_255/0.06)_1px,transparent_0)] bg-[size:16px_16px]">
    <div class="hidden h-20 items-center px-6 lg:flex">
        @include('admin.partials.wordmark')
    </div>

    <nav aria-label="Admin" class="flex-1 overflow-y-auto px-3 pt-4 lg:pt-2">
        <p class="px-3 pb-2 text-[0.6875rem] font-bold uppercase tracking-[0.18em] text-white/40">Manage</p>
        <ul class="grid gap-0.5">
            @foreach (config('admin.nav') as $item)
                @php($active = $item['route'] && request()->routeIs(\Illuminate\Support\Str::beforeLast($item['route'], '.').'.*'))
                <li>
                    @if ($item['route'])
                        <a href="{{ route($item['route']) }}" @if ($active) aria-current="page" @endif
                            @class([
                                'relative flex min-h-11 items-center gap-3 rounded-xl px-3 text-sm font-semibold transition duration-150',
                                'bg-paper text-olive-2 shadow-sm' => $active,
                                'text-white/80 hover:bg-white/[0.07] hover:text-white' => ! $active,
                            ])>
                            @if ($active)
                                <span class="absolute inset-y-2.5 -left-3 w-1 rounded-r-full bg-saffron"></span>
                            @endif
                            <x-admin.icon :name="$item['icon']" :size="19" @class(['text-saffron' => $active]) />
                            {{ $item['label'] }}
                        </a>
                    @else
                        <span class="flex min-h-11 cursor-default items-center gap-3 rounded-xl px-3 text-sm font-semibold text-white/35">
                            <x-admin.icon :name="$item['icon']" :size="19" />
                            {{ $item['label'] }}
                            <span class="ml-auto rounded-full bg-white/[0.08] px-2 py-0.5 text-[0.625rem] font-bold uppercase tracking-wider text-white/45">Soon</span>
                        </span>
                    @endif
                </li>
            @endforeach
        </ul>
    </nav>

    <div class="border-t border-white/10 p-3">
        <a href="{{ route('home') }}" target="_blank" rel="noopener"
            class="flex min-h-11 items-center gap-3 rounded-xl px-3 text-sm font-semibold text-white/80 transition hover:bg-white/[0.07] hover:text-white">
            <x-admin.icon name="external" :size="18" /> View website
        </a>
        <div class="mt-2 flex items-center gap-3 rounded-xl bg-white/[0.05] p-2.5">
            <span class="grid size-9 shrink-0 place-items-center rounded-full bg-leaf/90 text-sm font-bold text-olive-2">
                {{ mb_strtoupper(mb_substr($admin->name, 0, 1)) }}
            </span>
            <span class="min-w-0 flex-1 leading-tight">
                <span class="block truncate text-sm font-semibold">{{ $admin->name }}</span>
                <span class="block truncate text-xs text-white/50">{{ $admin->email }}</span>
            </span>
            <form method="POST" action="{{ route('admin.logout') }}">
                @csrf
                <button type="submit" title="Log out"
                    class="grid size-11 place-items-center rounded-full text-white/60 transition hover:bg-white/10 hover:text-white">
                    <x-admin.icon name="logout" :size="18" /><span class="sr-only">Log out</span>
                </button>
            </form>
        </div>
    </div>
</aside>
