{{-- What the website is using right now (saved values, not unsaved edits). --}}
@php
    $contactFilled = collect([$s['phone'], $s['whatsapp'], $s['email'], $s['address']])->filter()->count();
    $socialFilled = collect($s['social'])->filter()->count();
    $rows = [
        ['store', 'Store name', $s['brand']],
        ['phone', 'Contact details', "$contactFilled of 4 added"],
        ['share', 'Social links', "$socialFilled of 4 linked"],
        ['rupee', 'Minimum order', '₹'.number_format($s['min_order'])],
        ['truck', 'Delivery charge', '₹'.number_format($s['delivery_charge']).(count($s['area_charges']) ? ' · '.count($s['area_charges']).' area rates' : '')],
        ['pin', 'Delivers to', $s['service_city'].' · '.count($s['service_pincodes']).' pincodes'],
        ['wallet', 'Payments', implode(' + ', array_filter([$s['cod_enabled'] ? 'Cash' : null, $s['online_enabled'] && $razorpayReady ? 'Online' : null])) ?: 'Cash'],
        ['users', 'Sign-ups · guests', ($s['registration_open'] ? 'Open' : 'Closed').' · '.($s['guest_checkout'] ? 'Can order' : 'Must log in')],
        ['eye', 'Demo prices note', $s['demo_prices'] ? 'Shown' : 'Hidden'],
    ];
@endphp
<aside aria-labelledby="summary-title" class="card overflow-hidden xl:sticky xl:top-6">
    <div class="relative bg-olive-2 px-5 py-4 text-white bg-[radial-gradient(circle_at_1px_1px,rgb(255_255_255/0.07)_1px,transparent_0)] bg-[size:14px_14px]">
        <h2 id="summary-title" class="text-[0.9375rem] font-bold">Saved setup</h2>
        <p class="mt-0.5 flex items-center gap-1.5 text-xs text-white/60">
            <span class="relative flex size-2"><span class="absolute inset-0 animate-ping rounded-full bg-leaf/60 motion-reduce:animate-none"></span><span class="relative size-2 rounded-full bg-leaf"></span></span>
            Live on the website
        </p>
    </div>
    <dl class="divide-y divide-line/70">
        @foreach ($rows as [$icon, $label, $value])
            <div class="flex items-center gap-3 px-5 py-3">
                <x-admin.icon :name="$icon" :size="17" class="text-ink-soft/70" />
                <dt class="text-[0.8125rem] text-ink-soft">{{ $label }}</dt>
                <dd class="ml-auto min-w-0 truncate pl-2 text-right text-[0.8125rem] font-semibold text-ink">{{ $value }}</dd>
            </div>
        @endforeach
    </dl>
</aside>
