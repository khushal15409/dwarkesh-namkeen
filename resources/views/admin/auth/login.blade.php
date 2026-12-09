@extends('admin.layouts.base')

@section('title', 'Sign in')

@section('body')
    <div class="grid min-h-dvh lg:grid-cols-[1.1fr_1fr]">
        {{-- Brand panel --}}
        <div class="relative flex flex-col justify-between overflow-hidden bg-olive-2 px-6 py-6 text-white sm:px-10 lg:py-12
                    bg-[radial-gradient(circle_at_1px_1px,rgb(255_255_255/0.07)_1px,transparent_0)] bg-[size:18px_18px]">
            <div class="pointer-events-none absolute -right-24 -bottom-32 hidden size-[28rem] rounded-full bg-saffron/25 blur-3xl lg:block"></div>
            @include('admin.partials.wordmark')
            <div class="relative hidden max-w-md lg:block">
                <p class="text-[2.75rem] font-bold leading-[1.1] tracking-tight">સુરતનો અસલ<br><span class="text-saffron">નમકીન</span> સ્વાદ.</p>
                <p class="mt-4 text-base leading-relaxed text-white/65">Manage the shop behind it: prices, products, delivery and every page of the website, from one place.</p>
            </div>
            <p class="relative hidden text-xs text-white/40 lg:block">© {{ date('Y') }} Dwarkesh Namkeen</p>
        </div>

        {{-- Form --}}
        <div class="flex items-center justify-center px-5 py-12 sm:px-10">
            <form method="POST" action="{{ route('admin.login') }}" class="w-full max-w-sm" novalidate>
                @csrf
                <h1 class="text-2xl font-bold tracking-tight">Sign in</h1>
                <p class="mt-1.5 text-sm text-ink-soft">Admin access to the Dwarkesh Namkeen store.</p>

                <div class="mt-8 grid gap-5">
                    <x-admin.input name="email" label="Email" type="email" autocomplete="username" required autofocus />
                    <div>
                        <label for="f-password" class="field-label">Password</label>
                        <input id="f-password" name="password" type="password" class="control" autocomplete="current-password" required>
                    </div>
                    <label class="flex min-h-11 cursor-pointer items-center gap-3 text-sm text-ink-soft">
                        <input type="checkbox" name="remember" value="1" class="size-5 rounded accent-saffron">
                        Keep me signed in on this device
                    </label>
                </div>

                <button type="submit" class="btn btn-primary mt-6 w-full">
                    <x-admin.icon name="lock" :size="17" /> Sign in
                </button>
            </form>
        </div>
    </div>
@endsection
