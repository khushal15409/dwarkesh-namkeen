@extends('admin.layouts.app')

@section('title', 'Messages')

@php($tz = config('admin.timezone'))

@section('content')
    <x-admin.page-header eyebrow="Inbox" title="Messages" description="Everything sent from the website's contact form. Reply by email; opening a message marks it read.">
        @if ($unread > 0)
            <x-slot:actions>
                <form method="POST" action="{{ route('admin.messages.read-all') }}">
                    @csrf
                    <button type="submit" class="btn border border-line bg-white text-ink hover:border-ink-soft/40"><x-admin.icon name="check" :size="17" /> Mark all read</button>
                </form>
            </x-slot:actions>
        @endif
    </x-admin.page-header>

    @include('admin.partials.flash')

    <nav aria-label="Filter messages" class="mb-4 flex flex-wrap gap-2">
        @foreach (['' => ['All', $total], 'unread' => ['Unread', $unread]] as $value => [$label, $count])
            @php($on = ($filters['show'] ?? '') === $value)
            <a href="{{ request()->fullUrlWithQuery(['show' => $value ?: null, 'page' => null]) }}" @if ($on) aria-current="true" @endif
                @class([
                    'inline-flex min-h-11 items-center gap-2 rounded-full border px-4 text-sm font-semibold transition duration-150',
                    'border-olive bg-olive text-white' => $on,
                    'border-line bg-white text-ink-soft hover:border-ink-soft/40 hover:text-ink' => ! $on,
                ])>
                {{ $label }} <span @class(['rounded-full px-1.5 text-xs font-bold tabular-nums', 'bg-white/20' => $on, 'bg-paper-deep text-ink' => ! $on])>{{ $count }}</span>
            </a>
        @endforeach
    </nav>

    <x-admin.list-toolbar id="message-filters" placeholder="Search name, email or message" :clear="route('admin.messages.index')">
        @if ($filters['show'] ?? null)
            <x-slot:hidden><input type="hidden" name="show" value="{{ $filters['show'] }}"></x-slot:hidden>
        @endif
    </x-admin.list-toolbar>

    @if ($messages->isEmpty())
        <div class="card grid place-items-center px-6 py-16 text-center">
            <span class="grid size-14 place-items-center rounded-2xl bg-saffron/10 text-saffron"><x-admin.icon name="mail" :size="26" /></span>
            <h2 class="mt-4 text-lg font-bold">{{ $total === 0 ? 'No messages yet' : 'Nothing matches' }}</h2>
            <p class="mt-1 max-w-sm text-sm text-ink-soft">{{ $total === 0 ? 'Messages from the contact page will arrive here.' : 'Try another search or show all messages.' }}</p>
        </div>
    @else
        <ul class="card divide-y divide-line/70 overflow-hidden">
            @foreach ($messages as $message)
                <li>
                    <a href="{{ route('admin.messages.show', $message) }}" class="group flex items-start gap-3 px-4 py-4 transition hover:bg-paper/50 sm:gap-4 sm:px-5">
                        <span @class(['mt-2 size-2.5 shrink-0 rounded-full', 'bg-saffron' => ! $message->isRead(), 'bg-transparent' => $message->isRead()])>
                            <span class="sr-only">{{ $message->isRead() ? 'Read' : 'Unread' }}</span>
                        </span>
                        <span class="min-w-0 flex-1">
                            <span class="flex flex-wrap items-baseline justify-between gap-x-3">
                                <span @class(['truncate text-ink', 'font-bold' => ! $message->isRead(), 'font-semibold' => $message->isRead()])>{{ $message->name }}</span>
                                <time datetime="{{ $message->created_at->toIso8601String() }}" class="shrink-0 text-xs text-ink-soft tabular-nums">{{ $message->created_at->timezone($tz)->format('j M, g:i a') }}</time>
                            </span>
                            <span class="block truncate text-sm text-ink-soft">{{ $message->email }}</span>
                            <span @class(['mt-1 line-clamp-2 text-sm leading-relaxed', 'text-ink' => ! $message->isRead(), 'text-ink-soft' => $message->isRead()])>{{ $message->message }}</span>
                        </span>
                    </a>
                </li>
            @endforeach
        </ul>
        <div class="mt-4">{{ $messages->links('admin.partials.pagination') }}</div>
    @endif
@endsection
