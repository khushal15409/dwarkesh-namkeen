@extends('admin.layouts.app')

@section('title', 'My account')

@section('content')
    <x-admin.page-header eyebrow="Settings" title="My account" description="Your sign-in details for this admin panel." />

    @include('admin.partials.flash')

    <div class="grid items-start gap-5 sm:gap-6 xl:grid-cols-2">
        <form method="POST" action="{{ route('admin.profile.update') }}" novalidate>
            @csrf
            @method('PUT')
            <x-admin.card title="Profile" icon="user" description="The name is shown in the top bar.">
                <x-admin.input name="name" label="Name" :value="$admin->name" required maxlength="80" autocomplete="name" class="sm:col-span-2" />
                <x-admin.input name="email" label="Email" type="email" :value="$admin->email" required maxlength="160" autocomplete="email"
                    hint="You sign in with this address." class="sm:col-span-2" />
                <div class="sm:col-span-2"><button type="submit" class="btn btn-primary"><x-admin.icon name="check" :size="17" /> Save details</button></div>
            </x-admin.card>
        </form>

        <form method="POST" action="{{ route('admin.profile.password') }}" novalidate>
            @csrf
            @method('PUT')
            <x-admin.card title="Password" icon="lock" description="At least 10 characters with letters and numbers.">
                @foreach ([['current_password', 'Current password', 'current-password'], ['password', 'New password', 'new-password'], ['password_confirmation', 'Repeat new password', 'new-password']] as [$field, $label, $auto])
                    <div class="sm:col-span-2">
                        <label for="pw-{{ $field }}" class="field-label">{{ $label }}</label>
                        <input id="pw-{{ $field }}" name="{{ $field }}" type="password" class="control" autocomplete="{{ $auto }}" required
                            @if ($errors->password->has($field)) aria-invalid="true" aria-describedby="pw-{{ $field }}-error" @endif>
                        <x-admin.error id="pw-{{ $field }}-error" :message="$errors->password->first($field)" />
                    </div>
                @endforeach
                <div class="sm:col-span-2"><button type="submit" class="btn btn-primary"><x-admin.icon name="lock" :size="17" /> Change password</button></div>
            </x-admin.card>
        </form>
    </div>
@endsection
