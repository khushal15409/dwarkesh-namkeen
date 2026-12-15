{{-- Sign-in and account actions on the customer page. --}}
<section aria-labelledby="access-title" class="card p-4 sm:p-6">
    <h2 id="access-title" class="text-[0.9375rem] font-bold">Sign-in & password</h2>
    <p class="mt-1 text-sm text-ink-soft">Send a link so they choose a password, or set one for them.</p>

    <form method="POST" action="{{ route('admin.customers.reset-link', $customer) }}" class="mt-4">
        @csrf
        <button type="submit" class="btn w-full border border-line bg-white text-ink hover:border-ink-soft/40">
            <x-admin.icon name="mail" :size="17" /> Email a password reset link
        </button>
    </form>

    <details class="group mt-3 rounded-field border border-line" @if ($errors->has('password')) open @endif>
        <summary class="flex min-h-11 cursor-pointer list-none items-center justify-between gap-3 px-4 text-sm font-semibold text-ink">
            <span class="flex items-center gap-2"><x-admin.icon name="lock" :size="17" /> Set a new password</span>
            <x-admin.icon name="chevron" :size="16" class="text-ink-soft transition group-open:rotate-180" />
        </summary>
        <form method="POST" action="{{ route('admin.customers.password', $customer) }}" class="grid gap-3 border-t border-line/70 p-4" novalidate>
            @csrf
            @method('PUT')
            <x-admin.input name="password" label="New password" type="password" minlength="8" autocomplete="new-password" required />
            <x-admin.input name="password_confirmation" label="Type it again" type="password" minlength="8" autocomplete="new-password" required />
            <button type="submit" class="btn btn-primary w-full">Save password</button>
        </form>
    </details>
</section>

<section aria-labelledby="danger-title" class="card p-4 sm:p-6">
    <h2 id="danger-title" class="text-[0.9375rem] font-bold">Delete customer</h2>
    <p class="mt-1 text-sm text-ink-soft">Removes their name, email, mobile and address and signs them out. Their {{ $customer->orders_count }} {{ \Illuminate\Support\Str::plural('order', $customer->orders_count) }} stay in Orders.</p>
    <form method="POST" action="{{ route('admin.customers.destroy', $customer) }}" class="mt-4"
        data-confirm="{{ $customer->name }}'s account will be deleted and their personal details removed. Orders are kept. This cannot be undone."
        data-confirm-label="Delete customer">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn w-full text-chili hover:bg-chili/10"><x-admin.icon name="trash" :size="17" /> Delete customer</button>
    </form>
</section>
