{{-- Initials badge for a customer. --}}
<span aria-hidden="true" @class([
    'grid shrink-0 place-items-center rounded-full font-bold uppercase',
    $class ?? 'size-10 text-sm',
    'bg-chili/10 text-chili' => $customer->isBlocked(),
    'bg-saffron/12 text-saffron-deep' => ! $customer->isBlocked(),
])>{{ \Illuminate\Support\Str::of($customer->name)->explode(' ')->filter()->take(2)->map(fn ($w) => mb_substr($w, 0, 1))->join('') }}</span>
