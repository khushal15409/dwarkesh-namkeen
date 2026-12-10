<a href="{{ route('admin.home') }}" class="flex items-center gap-2.5 rounded-lg">
    <span class="grid size-9 place-items-center rounded-xl bg-saffron text-lg font-bold leading-none text-white shadow-[inset_0_-3px_0_rgb(0_0_0/0.15)]">દ</span>
    <span class="leading-tight">
        <span class="block text-[0.9375rem] font-bold">દ્વારકેશ નમકીન</span>
        <span @class(['block text-[0.6875rem] font-semibold uppercase tracking-[0.18em]', 'text-ink-soft' => $dark ?? false, 'text-white/55' => ! ($dark ?? false)])>Admin</span>
    </span>
</a>
