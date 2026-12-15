@extends('admin.layouts.app')

@php($editing = $customer->exists)

@section('title', $editing ? 'Edit '.$customer->name : 'Add customer')

@section('content')
    <x-admin.page-header eyebrow="Customers" :title="$editing ? 'Edit customer' : 'Add customer'"
        :back="$editing ? route('admin.customers.show', $customer) : route('admin.customers.index')"
        :description="$editing ? 'Changes show on their account page and fill in at their next checkout.' : 'For shoppers who order by phone or in the shop. They can sign in once they set a password.'" />

    @include('admin.partials.flash')

    <form method="POST" data-dirty-guard="#save-status" novalidate action="{{ $editing ? route('admin.customers.update', $customer) : route('admin.customers.store') }}">
        @csrf
        @if ($editing) @method('PUT') @endif

        <div class="grid items-start gap-5 sm:gap-6 xl:grid-cols-[minmax(0,1fr)_20rem]">
            <div class="grid min-w-0 gap-5 sm:gap-6">
                <x-admin.card title="Contact" icon="user">
                    <x-admin.input name="name" label="Full name" :value="$customer->name" required maxlength="120" autocomplete="off" class="sm:col-span-2" />
                    <x-admin.input name="email" label="Email" type="email" :value="$customer->email" required maxlength="150" autocomplete="off" hint="Used to sign in and for order emails." />
                    <x-admin.input name="phone" label="Mobile" type="tel" inputmode="numeric" maxlength="10" prefix="+91" :value="$customer->phone" hint="Customers can also sign in with this number." />
                </x-admin.card>

                <x-admin.card title="Saved address" icon="pin" description="Filled in for them at checkout.">
                    <x-admin.textarea name="address" label="Address" :value="$customer->address" rows="3" maxlength="500" class="sm:col-span-2" />
                    <x-admin.input name="pincode" label="Pincode" inputmode="numeric" maxlength="6" :value="$customer->pincode" />
                </x-admin.card>
            </div>

            @unless ($editing)
                <x-admin.card title="Sign-in" icon="lock" class="xl:sticky xl:top-24">
                    <x-admin.toggle name="send_invite" label="Email a set-password link" :checked="true" class="sm:col-span-2"
                        hint="They choose their own password from the link. You can also set one on the next page." />
                </x-admin.card>
            @endunless
        </div>

        <x-admin.save-bar :label="$editing ? 'Save changes' : 'Add customer'" :cancel="$editing ? route('admin.customers.show', $customer) : route('admin.customers.index')" />
    </form>
@endsection
