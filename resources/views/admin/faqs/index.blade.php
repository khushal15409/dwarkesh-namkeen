@extends('admin.layouts.app')

@section('title', 'FAQs')

@section('content')
    <x-admin.page-header eyebrow="Website" title="FAQs"
        description="Questions and answers at the bottom of the contact page. Lower numbers show first." />

    @include('admin.partials.flash')

    @if ($faqs->isEmpty())
        <div class="card grid place-items-center px-6 py-16 text-center">
            <span class="grid size-14 place-items-center rounded-2xl bg-saffron/10 text-saffron"><x-admin.icon name="help" :size="26" /></span>
            <h2 class="mt-4 text-lg font-bold">No questions yet</h2>
            <p class="mt-1 max-w-sm text-sm text-ink-soft">Answer what shoppers ask most, such as delivery areas or payment options.</p>
            <a href="{{ route('admin.faqs.create') }}" class="btn btn-primary mt-6"><x-admin.icon name="plus" :size="17" /> New question</a>
        </div>
    @else
        <x-admin.list-toolbar id="faq-filters" placeholder="Search questions" :clear="route('admin.faqs.index')">
            <x-slot:actions>
            <a href="{{ route('contact') }}#dnFaq" target="_blank" rel="noopener" class="btn btn-ghost max-sm:px-3.5" title="Preview"><x-admin.icon name="eye" :size="17" /> <span class="max-sm:sr-only">Preview</span></a>
            <a href="{{ route('admin.faqs.create') }}" class="btn btn-primary max-sm:px-3.5"><x-admin.icon name="plus" :size="17" /> <span class="max-sm:sr-only">New question</span></a>
            </x-slot:actions>
        </x-admin.list-toolbar>
        <x-admin.data-table label="FAQs" filters="faq-filters"
            :columns="[['#', 'order', 3, 'w-16'], ['Question', 'question', 1, ''], ['Status', 'status', 2, ''], ['', null, 1, 'w-28 text-right']]">
            @foreach ($faqs as $faq)
                <tr>
                    <td class="font-bold tabular-nums text-ink-soft" data-order="{{ $faq->sort_order }}">{{ $faq->sort_order }}</td>
                    <td class="max-w-0 min-w-56" data-order="{{ $faq->question_en }}">
                        <a href="{{ route('admin.faqs.edit', $faq) }}" class="block truncate font-bold text-ink hover:text-saffron">{{ $faq->question_gu }}</a>
                        <span class="block truncate text-sm text-ink-soft">{{ $faq->question_en }}</span>
                    </td>
                    <td data-order="{{ (int) $faq->is_active }}">@include('admin.partials.status-pill', ['active' => $faq->is_active])</td>
                    <td>@include('admin.partials.row-actions', ['edit' => route('admin.faqs.edit', $faq), 'delete' => route('admin.faqs.destroy', $faq), 'name' => $faq->question_en])</td>
                </tr>
            @endforeach
        </x-admin.data-table>
    @endif
@endsection
