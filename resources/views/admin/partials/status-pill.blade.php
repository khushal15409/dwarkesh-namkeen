<span @class([
    'inline-flex items-center gap-1.5 rounded-full px-2.5 py-0.5 text-xs font-bold',
    'bg-leaf/15 text-olive' => $active,
    'bg-ink-soft/10 text-ink-soft' => ! $active,
])>
    <span @class(['size-1.5 rounded-full', 'bg-leaf' => $active, 'bg-ink-soft/50' => ! $active])></span>
    {{ $active ? 'Live' : 'Hidden' }}
</span>
