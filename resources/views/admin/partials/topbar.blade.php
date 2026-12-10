@php($admin = auth('admin')->user())
@php($newOrders = $navBadges['admin.orders.index'] ?? 0)
<header class="sticky top-0 z-50 flex h-16 items-center gap-2 border-b border-line/70 bg-paper/85 px-4 backdrop-blur-md sm:px-8 lg:h-[4.5rem] lg:px-12">
    <button type="button" data-nav-toggle aria-controls="admin-nav" aria-expanded="false"
        class="-ml-2 grid size-11 place-items-center rounded-full text-ink transition hover:bg-paper-deep lg:hidden">
        <x-admin.icon name="menu" :size="22" class="group-data-[nav-open]/shell:hidden" />
        <x-admin.icon name="x" :size="22" class="hidden group-data-[nav-open]/shell:block" />
        <span class="sr-only">Menu</span>
    </button>
    <div class="lg:hidden">@include('admin.partials.wordmark', ['dark' => true])</div>

    <p class="hidden text-sm text-ink-soft lg:block">
        {{ now(config('admin.timezone'))->format('l, j F') }}
    </p>

    <div class="ml-auto flex items-center gap-1 sm:gap-2">
        <a href="{{ route('home') }}" target="_blank" rel="noopener"
            class="hidden min-h-11 items-center gap-2 rounded-full px-4 text-sm font-semibold text-ink-soft transition hover:bg-paper-deep hover:text-ink sm:inline-flex">
            <x-admin.icon name="external" :size="16" /> View store
        </a>
        <a href="{{ route('admin.orders.index', ['status' => 'new']) }}" title="{{ $newOrders }} new orders"
            class="relative grid size-11 place-items-center rounded-full text-ink-soft transition hover:bg-paper-deep hover:text-ink">
            <x-admin.icon name="bell" :size="20" />
            @if ($newOrders)
                <span class="absolute top-2 right-2 grid min-w-4.5 place-items-center rounded-full bg-saffron px-1 text-[0.625rem] font-bold leading-4.5 text-white ring-2 ring-paper">{{ $newOrders > 9 ? '9+' : $newOrders }}</span>
            @endif
            <span class="sr-only">{{ $newOrders }} new orders</span>
        </a>

        <details class="relative" data-menu>
            <summary class="flex min-h-11 cursor-pointer list-none items-center gap-2.5 rounded-full py-1 pr-2 pl-1 transition hover:bg-paper-deep [&::-webkit-details-marker]:hidden">
                <span class="grid size-9 place-items-center rounded-full bg-olive-2 text-sm font-bold text-white">{{ mb_strtoupper(mb_substr($admin->name, 0, 1)) }}</span>
                <span class="hidden max-w-40 truncate text-sm font-semibold sm:block">{{ $admin->name }}</span>
                <x-admin.icon name="chevron" :size="16" class="hidden text-ink-soft sm:block" />
                <span class="sr-only">Account menu</span>
            </summary>
            <div class="absolute right-0 mt-2 w-64 origin-top-right rounded-2xl border border-line bg-white p-2 shadow-[0_24px_48px_-16px_rgb(42_51_32/0.25)]">
                <div class="border-b border-line/70 px-3 pt-2 pb-3">
                    <p class="truncate text-sm font-semibold">{{ $admin->name }}</p>
                    <p class="truncate text-xs text-ink-soft">{{ $admin->email }}</p>
                </div>
                <a href="{{ route('admin.profile.edit') }}" class="menu-item mt-1"><x-admin.icon name="user" :size="17" /> My account</a>
                <a href="{{ route('admin.settings.edit') }}" class="menu-item"><x-admin.icon name="sliders" :size="17" /> Store settings</a>
                <form method="POST" action="{{ route('admin.logout') }}">
                    @csrf
                    <button type="submit" class="menu-item w-full text-chili hover:bg-chili/[0.06]"><x-admin.icon name="logout" :size="17" /> Log out</button>
                </form>
            </div>
        </details>
    </div>
</header>
