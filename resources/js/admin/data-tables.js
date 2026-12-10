/* table[data-datatable] → DataTables. See resources/views/components/admin/data-table.blade.php. */
import DataTable from 'datatables.net';
import 'datatables.net-responsive';

const language = {
    info: '_START_–_END_ of _TOTAL_',
    infoEmpty: 'Nothing to show',
    infoFiltered: '',
    lengthMenu: '_MENU_ per page',
    zeroRecords: 'Nothing matches. Try another search or clear the filters.',
    emptyTable: 'Nothing here yet.',
    search: '',
    searchPlaceholder: 'Search this list',
    processing: '<span class="dt-spinner" aria-hidden="true"></span><span class="sr-only">Loading</span>',
    paginate: { first: '«', last: '»', next: '›', previous: '‹' },
    aria: { orderable: 'Sort by this column', orderableReverse: 'Reverse the order' },
};

const formParams = (form) => (form ? Object.fromEntries([...new FormData(form)].filter(([, v]) => v !== '')) : {});

/* Rows come back as the same <tr> markup the page was rendered with. */
function toCells(html) {
    const body = document.createElement('tbody');
    body.innerHTML = html;
    return [...body.rows].map((tr) => [...tr.cells].map((td) => td.innerHTML));
}

function serverSource(table, headers, form) {
    return (d, callback) => {
        const params = new URLSearchParams({ ...formParams(form), draw: d.draw, start: d.start, length: d.length });
        const order = d.order[0];
        if (order) {
            params.set('sort', headers[order.column].dataset.sort);
            params.set('dir', order.dir);
        }
        fetch(table.dataset.source + '?' + params, { headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' } })
            .then((r) => (r.ok ? r.json() : Promise.reject(r)))
            .then((j) => callback({ draw: j.draw, recordsTotal: j.total, recordsFiltered: j.filtered, data: toCells(j.rows) }))
            .catch(() => {
                callback({ draw: d.draw, recordsTotal: 0, recordsFiltered: 0, data: [] });
                table.closest('.dt-card')?.setAttribute('data-dt-error', '');
            });
    };
}

/* Client-side tables (no source): the toolbar search box filters the rendered rows. */
function bindClientSearch(form, dt) {
    form.dataset.dtBound = '';
    const input = form.querySelector('input[type=search]');
    form.addEventListener('submit', (e) => e.preventDefault());
    input?.addEventListener('input', () => dt.search(input.value).draw());
    if (input?.value) dt.search(input.value).draw();
}

/* The filter form above a table reloads the table instead of the page, and keeps the URL in step. */
function bindFilters(form, dt) {
    form.dataset.dtBound = '';
    let timer;
    const reload = () => {
        const query = new URLSearchParams(formParams(form)).toString();
        history.replaceState(null, '', location.pathname + (query ? '?' + query : ''));
        dt.ajax.reload();
    };
    form.addEventListener('submit', (e) => {
        e.preventDefault();
        reload();
    });
    form.addEventListener('input', (e) => {
        if (e.target.type !== 'search') return;
        clearTimeout(timer);
        timer = setTimeout(reload, 300);
    });
    form.addEventListener('change', (e) => e.target.type !== 'search' && reload());
}

export function initDataTables() {
    document.querySelectorAll('table[data-datatable]').forEach((table) => {
        const headers = [...table.tHead.rows[0].cells];
        const form = document.querySelector(table.dataset.filters || null);
        const server = Boolean(table.dataset.source);

        const dt = new DataTable(table, {
            language,
            responsive: { details: { type: 'column', target: 'tr' } },
            autoWidth: false,
            order: [],
            pageLength: Number(table.dataset.length) || 20,
            lengthMenu: [10, 20, 50, 100],
            searching: !(form && server),
            columns: headers.map((th) => ({ orderable: th.dataset.orderable !== 'false', className: th.className, responsivePriority: Number(th.dataset.priority) || 10 })),
            layout: {
                topStart: null,
                topEnd: form ? null : 'search',
                bottomStart: ['info', 'pageLength'],
                bottomEnd: 'paging',
            },
            ...(server && {
                serverSide: true,
                processing: true,
                deferLoading: Number(table.dataset.total),
                ajax: serverSource(table, headers, form),
            }),
        });

        document.querySelectorAll('[data-dt-fallback]').forEach((el) => el.remove());
        if (form) server ? bindFilters(form, dt) : bindClientSearch(form, dt);
    });
}
