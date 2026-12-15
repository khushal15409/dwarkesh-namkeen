@extends('admin.layouts.app')

@section('title', 'Message from '.$message->name)

@php($subject = 'Re: your message to '.app(\App\Services\StoreSettings::class)->get('brand'))

@section('content')
    <x-admin.page-header eyebrow="Message" :title="$message->name" :back="route('admin.messages.index')"
        description="Received {{ $message->created_at->timezone(config('admin.timezone'))->format('j M Y, g:i a') }}">
        <x-slot:actions>
            <a href="mailto:{{ $message->email }}?subject={{ rawurlencode($subject) }}" class="btn btn-primary"><x-admin.icon name="mail" :size="17" /> Reply by email</a>
        </x-slot:actions>
    </x-admin.page-header>

    @include('admin.partials.flash')

    <div class="grid items-start gap-5 lg:grid-cols-[minmax(0,1fr)_20rem] lg:gap-6">
        <article class="card p-5 sm:p-7">
            <p class="whitespace-pre-line break-words text-[0.9375rem] leading-relaxed text-ink">{{ $message->message }}</p>
        </article>

        <aside class="grid gap-5 lg:sticky lg:top-6">
            <section aria-labelledby="from-title" class="card p-4 sm:p-6">
                <h2 id="from-title" class="text-[0.9375rem] font-bold">From</h2>
                <dl class="mt-4 grid gap-4 text-sm">
                    <div><dt class="text-xs font-bold uppercase tracking-wider text-ink-soft">Name</dt><dd class="mt-1 break-words font-semibold text-ink">{{ $message->name }}</dd></div>
                    <div><dt class="text-xs font-bold uppercase tracking-wider text-ink-soft">Email</dt><dd class="mt-1 break-all"><a href="mailto:{{ $message->email }}" class="text-ink hover:text-saffron">{{ $message->email }}</a></dd></div>
                    <div><dt class="text-xs font-bold uppercase tracking-wider text-ink-soft">Website language</dt><dd class="mt-1 text-ink">{{ ['gu' => 'Gujarati', 'en' => 'English', 'hi' => 'Hindi'][$message->locale] ?? $message->locale }}</dd></div>
                </dl>
                <form method="POST" action="{{ route('admin.messages.update', $message) }}" class="mt-5">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="read" value="0">
                    <button type="submit" class="btn w-full border border-line bg-white text-ink hover:border-ink-soft/40"><x-admin.icon name="eye" :size="17" /> Mark as unread</button>
                </form>
                <form method="POST" action="{{ route('admin.messages.destroy', $message) }}" class="mt-2"
                    data-confirm="This message from {{ $message->name }} will be deleted. This cannot be undone.">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn w-full text-chili hover:bg-chili/10"><x-admin.icon name="trash" :size="17" /> Delete</button>
                </form>
            </section>
        </aside>
    </div>
@endsection
