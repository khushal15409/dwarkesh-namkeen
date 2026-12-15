<x-admin.card title="Customer accounts" icon="users" description="Who can sign up and who can order.">
    <x-admin.toggle name="registration_open" label="Allow new registrations" hint="When off, the Register tab is hidden. You can still add customers from the admin." :checked="$s['registration_open']" class="sm:col-span-2" />
    <x-admin.toggle name="guest_checkout" label="Allow guest checkout" hint="When off, shoppers must log in before checkout and come back to it afterwards." :checked="$s['guest_checkout']" class="sm:col-span-2" />
</x-admin.card>
