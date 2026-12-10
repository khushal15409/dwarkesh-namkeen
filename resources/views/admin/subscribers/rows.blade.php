{{-- Subscriber table rows; also sent to DataTables as JSON. --}}
@php
    $tz = config('admin.timezone');
    $languages = ['gu' => 'Gujarati', 'en' => 'English', 'hi' => 'Hindi'];
@endphp
@foreach ($subscribers as $subscriber)
    <tr>
        <td class="max-w-0 min-w-52">
            <a href="mailto:{{ $subscriber->email }}" class="block truncate font-bold text-ink hover:text-saffron">{{ $subscriber->email }}</a>
            <span class="block truncate text-sm text-ink-soft">{{ $subscriber->name ?: 'No name given' }}</span>
        </td>
        <td class="text-ink-soft">{{ $languages[$subscriber->locale] ?? strtoupper((string) $subscriber->locale) }}</td>
        <td class="text-ink-soft tabular-nums whitespace-nowrap">{{ $subscriber->created_at->timezone($tz)->format('j M Y') }}</td>
        <td class="text-right">
            <form method="POST" action="{{ route('admin.subscribers.destroy', $subscriber) }}" class="inline"
                data-confirm="{{ $subscriber->email }} will be removed from the newsletter list." data-confirm-label="Remove">
                @csrf
                @method('DELETE')
                <button type="submit" class="inline-grid size-11 place-items-center rounded-full text-ink-soft transition hover:bg-chili/10 hover:text-chili"
                    aria-label="Remove {{ $subscriber->email }}" title="Remove">
                    <x-admin.icon name="trash" :size="18" />
                </button>
            </form>
        </td>
    </tr>
@endforeach
