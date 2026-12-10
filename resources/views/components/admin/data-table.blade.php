{{--
    Sortable, searchable admin table (DataTables). The first page of rows comes in the slot as <tr>s.
    columns: [label, sort key or null, responsive priority (1 = always shown), extra th/td class]
    source: URL that answers DataTables' JSON requests; omit to sort/search the rendered rows in the browser.
    filters: id of the filter form whose fields go with every request.
--}}
@props(['columns', 'label', 'source' => null, 'filters' => null, 'total' => 0, 'paginator' => null])
<div class="card dt-card">
    <table data-datatable aria-label="{{ $label }}" class="dt w-full"
        data-length="{{ config('admin.per_page') }}"
        @if ($source) data-source="{{ $source }}" data-total="{{ $total }}" @endif
        @if ($filters) data-filters="#{{ $filters }}" @endif>
        <thead>
            <tr>
                @foreach ($columns as [$heading, $sort, $priority, $class])
                    <th scope="col" class="{{ $class }}" data-priority="{{ $priority }}"
                        @if ($sort) data-sort="{{ $sort }}" @else data-orderable="false" @endif>{{ $heading }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody>{{ $slot }}</tbody>
    </table>
</div>
@if ($paginator)
    <div data-dt-fallback>{{ $paginator->links('admin.partials.pagination') }}</div>
@endif
