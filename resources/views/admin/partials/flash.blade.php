@if (session('status'))
    <div role="status" class="mb-6 flex items-start gap-3 rounded-card border border-leaf/40 bg-leaf/10 px-4 py-3.5 text-sm font-semibold text-olive">
        <span class="grid size-6 shrink-0 place-items-center rounded-full bg-leaf text-white"><x-admin.icon name="check" :size="14" /></span>
        <span class="pt-0.5">{{ session('status') }}</span>
    </div>
@endif

@if (session('error'))
    <div role="alert" class="mb-6 flex items-start gap-3 rounded-card border border-chili/30 bg-chili/5 px-4 py-3.5 text-sm font-semibold text-chili">
        <x-admin.icon name="alert" :size="20" />
        <span class="pt-px">{{ session('error') }}</span>
    </div>
@endif

@if ($errors->any())
    <div role="alert" class="mb-6 flex items-start gap-3 rounded-card border border-chili/30 bg-chili/5 px-4 py-3.5 text-sm font-semibold text-chili">
        <x-admin.icon name="alert" :size="20" />
        <span class="pt-px">Nothing was saved. Fix the {{ $errors->count() === 1 ? 'field' : $errors->count().' fields' }} marked below.</span>
    </div>
@endif
