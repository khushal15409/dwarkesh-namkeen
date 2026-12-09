@extends('admin.layouts.base')

@section('body')
    <div data-shell class="group/shell min-h-dvh lg:grid lg:grid-cols-[17rem_1fr]">
        {{-- Mobile top bar --}}
        <div class="sticky top-0 z-50 flex h-16 items-center justify-between border-b border-white/10 bg-olive-2 px-4 text-white lg:hidden">
            @include('admin.partials.wordmark')
            <button type="button" data-nav-toggle aria-controls="admin-nav" aria-expanded="false"
                class="grid size-11 place-items-center rounded-full transition hover:bg-white/10">
                <x-admin.icon name="menu" :size="22" class="group-data-[nav-open]/shell:hidden" />
                <x-admin.icon name="x" :size="22" class="hidden group-data-[nav-open]/shell:block" />
                <span class="sr-only">Menu</span>
            </button>
        </div>

        {{-- Scrim behind the mobile drawer --}}
        <div data-nav-toggle class="fixed inset-0 z-30 hidden bg-olive-2/50 backdrop-blur-[2px] group-data-[nav-open]/shell:block lg:!hidden"></div>

        @include('admin.partials.sidebar')
        @include('admin.partials.confirm-dialog')

        <main class="min-w-0 px-4 pb-32 pt-6 sm:px-8 sm:pt-10 lg:px-12">
            <div class="w-full">
                @yield('content')
            </div>
        </main>
    </div>
@endsection
