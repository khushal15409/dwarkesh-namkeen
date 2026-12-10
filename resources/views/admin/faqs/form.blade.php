@extends('admin.layouts.app')

@php($editing = $faq->exists)

@section('title', $editing ? 'Edit question' : 'New question')

@section('content')
    <x-admin.page-header eyebrow="FAQs" :title="$editing ? 'Edit question' : 'New question'" :back="route('admin.faqs.index')"
        description="Gujarati and English are required; empty Hindi fields show the English text." />

    @include('admin.partials.flash')

    <form method="POST" data-dirty-guard="#save-status" novalidate action="{{ $editing ? route('admin.faqs.update', $faq) : route('admin.faqs.store') }}">
        @csrf
        @if ($editing) @method('PUT') @endif

        <div class="grid items-start gap-5 sm:gap-6 xl:grid-cols-[minmax(0,1fr)_20rem]">
            <x-admin.lang-tabs title="Question & answer" icon="help" view="admin.faqs.lang-fields" :with="['faq' => $faq]" />

            <x-admin.card title="Display" icon="eye" class="xl:sticky xl:top-24">
                <x-admin.input name="sort_order" label="Order" type="number" min="0" max="999" :value="$faq->sort_order" required class="sm:col-span-2" />
                <x-admin.toggle name="is_active" label="Live" :checked="$faq->is_active" hint="Hidden questions stay saved." class="sm:col-span-2" />
            </x-admin.card>
        </div>

        <x-admin.save-bar :label="$editing ? 'Save changes' : 'Add question'" :cancel="route('admin.faqs.index')" />
    </form>
@endsection
