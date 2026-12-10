@extends('admin.layouts.app')

@section('title', 'Website text')

@section('content')
    <x-admin.page-header eyebrow="Website" title="Website text"
        description="Change the wording shoppers see. Leave a box empty to keep the original text, shown faintly inside it." />

    @include('admin.partials.flash')

    @if ($errors->any())
        <div role="alert" class="mb-6 rounded-card border border-chili/30 bg-chili/5 px-4 py-3.5 text-sm font-semibold text-chili">Some texts are too long. Keep each one under 500 characters.</div>
    @endif

    <form method="POST" action="{{ route('admin.site-texts.update') }}" data-dirty-guard="#save-status" novalidate>
        @csrf
        @method('PUT')

        <div class="grid items-start gap-5 sm:gap-6 2xl:grid-cols-2">
            @foreach ($groups as $id => [$title, $description, $fields])
                <x-admin.lang-tabs :title="$title" :description="$description" icon="type" :optional="[]"
                    view="admin.site-texts.fields" :with="compact('fields', 'defaults', 'saved')" />
            @endforeach
        </div>

        <x-admin.save-bar label="Save text" />
    </form>
@endsection
