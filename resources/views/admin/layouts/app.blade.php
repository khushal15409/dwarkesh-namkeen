@extends('admin.layouts.base')

@section('body')
    <div data-shell class="group/shell min-h-dvh lg:grid lg:grid-cols-[17rem_1fr]">
        {{-- Scrim behind the mobile drawer --}}
        <div data-nav-toggle class="fixed inset-0 z-30 hidden bg-olive-2/50 backdrop-blur-[2px] group-data-[nav-open]/shell:block lg:!hidden"></div>

        @include('admin.partials.sidebar')
        @include('admin.partials.confirm-dialog')

        <div class="min-w-0">
            @include('admin.partials.topbar')
            <main class="min-w-0 px-4 pb-32 pt-6 sm:px-8 sm:pt-8 lg:px-12">
                @yield('content')
            </main>
        </div>
    </div>
@endsection
