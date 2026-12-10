// x-admin.list-toolbar: opens/closes the filter panel, counts active filters, shows Clear when anything is set.
const OPEN = 'data-filters-open';

export function initListToolbars() {
    document.querySelectorAll('form[data-list-toolbar]').forEach((form) => {
        const toggle = form.querySelector('[data-filter-toggle]');
        const panel = form.querySelector('.tb-filters');
        const count = form.querySelector('[data-filter-count]');
        const clear = form.querySelector('[data-filter-clear]');

        const setOpen = (open) => {
            form.toggleAttribute(OPEN, open);
            toggle?.setAttribute('aria-expanded', String(open));
            if (open) panel.querySelector('select, input')?.focus({ preventScroll: true });
        };
        const refresh = () => {
            const set = (el) => el.type !== 'hidden' && el.value !== '';
            const active = panel ? [...panel.querySelectorAll('select, input')].filter(set).length : 0;
            if (count) {
                count.textContent = active;
                count.hidden = !active;
            }
            if (clear) clear.hidden = ![...form.elements].some((el) => el.name && set(el));
            // Links such as Export CSV carry the current filters.
            const query = new URLSearchParams([...new FormData(form)].filter(([, v]) => v !== '')).toString();
            form.querySelectorAll('a[data-keep-query]').forEach((a) => (a.href = a.dataset.keepQuery + (query ? '?' + query : '')));
        };

        toggle?.addEventListener('click', () => setOpen(!form.hasAttribute(OPEN)));
        form.querySelectorAll('[data-filter-close]').forEach((el) => el.addEventListener('click', () => setOpen(false)));
        form.addEventListener('input', refresh);
        form.addEventListener('change', refresh);
        document.addEventListener('keydown', (e) => e.key === 'Escape' && form.hasAttribute(OPEN) && setOpen(false));
        // Outside click closes the desktop dropdown; Select2 lists live on <body>, so clicks in them count as inside.
        document.addEventListener('click', (e) => {
            if (form.hasAttribute(OPEN) && !form.contains(e.target) && !e.target.closest('.select2-container')) setOpen(false);
        });
        refresh();
    });
}
