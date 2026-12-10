/* Admin panel behaviour: mobile nav, repeatable rows, unsaved-changes guard, pincode counter. */
import { initCharts } from './admin/charts';
import { initDataTables } from './admin/data-tables';
import { initListToolbars } from './admin/list-toolbar';
import { initPlacementForm } from './admin/placement';
import { initSelects } from './admin/select';

function initNav() {
    const shell = document.querySelector('[data-shell]');
    if (!shell) return;
    const setOpen = (open) => {
        shell.toggleAttribute('data-nav-open', open);
        document.querySelectorAll('[data-nav-toggle]').forEach((b) => b.setAttribute('aria-expanded', String(open)));
    };
    document.querySelectorAll('[data-nav-toggle]').forEach((b) =>
        b.addEventListener('click', () => setOpen(!shell.hasAttribute('data-nav-open'))),
    );
    document.addEventListener('keydown', (e) => e.key === 'Escape' && setOpen(false));

    // Dropdown menus (<details data-menu>) close on an outside click or Escape.
    const closeMenus = (except) => document.querySelectorAll('details[data-menu][open]').forEach((d) => d !== except && d.removeAttribute('open'));
    document.addEventListener('click', (e) => closeMenus(e.target.closest('details[data-menu]')));
    document.addEventListener('keydown', (e) => e.key === 'Escape' && closeMenus(null));
}

/* <div data-repeater="name"> with a <template> row; inputs use name="name[__i__][field]" */
function initRepeaters() {
    document.querySelectorAll('[data-repeater]').forEach((box) => {
        const list = box.querySelector('[data-repeater-list]');
        const tpl = box.querySelector('template');
        const empty = box.querySelector('[data-repeater-empty]');

        const reindex = () => {
            const rows = list.querySelectorAll('[data-repeater-row]');
            rows.forEach((row, i) =>
                row.querySelectorAll('[data-name]').forEach((el) => (el.name = el.dataset.name.replace('__i__', i))),
            );
            if (empty) empty.hidden = rows.length > 0;
        };

        box.querySelector('[data-repeater-add]').addEventListener('click', () => {
            list.append(tpl.content.cloneNode(true));
            reindex();
            list.lastElementChild.querySelector('input')?.focus();
            list.closest('form')?.dispatchEvent(new Event('input'));
        });

        list.addEventListener('click', (e) => {
            const btn = e.target.closest('[data-repeater-remove]');
            if (!btn) return;
            btn.closest('[data-repeater-row]').remove();
            reindex();
            list.closest('form')?.dispatchEvent(new Event('input'));
        });

        reindex();
    });
}

function initDirtyGuard() {
    document.querySelectorAll('form[data-dirty-guard]').forEach((form) => {
        const status = document.querySelector(form.dataset.dirtyGuard);
        let dirty = false;
        const mark = () => {
            dirty = true;
            status?.setAttribute('data-dirty', '');
        };
        form.addEventListener('input', mark);
        form.addEventListener('change', mark);
        form.addEventListener('submit', () => {
            dirty = false;
            form.querySelector('[type=submit]')?.setAttribute('disabled', '');
        });
        window.addEventListener('beforeunload', (e) => dirty && e.preventDefault());
    });
}

/* role=tablist inside [data-tabs]. Remembers the tab in the URL hash, also across a save,
   except [data-tabs-local] groups (language tabs inside a form), which only switch panels. */
function initTabs() {
    document.querySelectorAll('[data-tabs]').forEach((root) => {
        const tabs = [...root.querySelectorAll('[role=tab]')].filter((t) => t.closest('[data-tabs]') === root);

        const local = root.hasAttribute('data-tabs-local');
        const show = (tab, { focus = false, scroll = !local } = {}) => {
            tabs.forEach((t) => {
                const on = t === tab;
                t.setAttribute('aria-selected', String(on));
                t.tabIndex = on ? 0 : -1;
                document.getElementById(t.getAttribute('aria-controls')).hidden = !on;
            });
            if (focus) tab.focus();
            if (scroll) tab.scrollIntoView({ block: 'nearest', inline: 'nearest', behavior: 'smooth' });
            if (!local) history.replaceState(null, '', '#' + tab.dataset.tab);
        };

        tabs.forEach((tab, i) => {
            tab.addEventListener('click', () => show(tab));
            tab.addEventListener('keydown', (e) => {
                const step = { ArrowRight: 1, ArrowLeft: -1 }[e.key];
                if (!step) return;
                e.preventDefault();
                show(tabs[(i + step + tabs.length) % tabs.length], { focus: true });
            });
        });

        if (local) return;

        // After a failed save the server opens the tab with errors; otherwise restore the last tab.
        const fromHash = tabs.find((t) => '#' + t.dataset.tab === location.hash);
        if (fromHash && !root.hasAttribute('data-tabs-locked')) show(fromHash, { scroll: false });

        // Keep the hash on the form URL so the redirect after saving lands on the same tab.
        if (root.tagName === 'FORM') {
            root.addEventListener('submit', () => (root.action = root.action.split('#')[0] + location.hash));
        }
    });
}

function initPincodeCounters() {
    document.querySelectorAll('[data-pincode-count]').forEach((out) => {
        const input = document.getElementById(out.dataset.pincodeCount);
        const update = () => {
            const pins = input.value.split(/[\s,]+/).filter(Boolean);
            const bad = pins.filter((p) => !/^\d{6}$/.test(p)).length;
            const unique = new Set(pins).size;
            out.textContent = `${unique} pincode${unique === 1 ? '' : 's'}` + (bad ? ` · ${bad} not 6 digits` : '');
            out.toggleAttribute('data-bad', bad > 0);
        };
        input.addEventListener('input', update);
        update();
    });
}

/* <form data-confirm="..."> asks in the shared <dialog id="confirm-dialog"> before submitting.
   Optional data-confirm-label renames the confirm button (default "Delete"). */
function initConfirm() {
    const dialog = document.getElementById('confirm-dialog');
    if (!dialog) return;
    document.addEventListener('submit', (e) => {
        const form = e.target;
        if (!form.dataset.confirm || form.dataset.confirmed) return;
        e.preventDefault();
        dialog.querySelector('[data-confirm-message]').textContent = form.dataset.confirm;
        dialog.querySelector('button[value=ok]').textContent = form.dataset.confirmLabel || 'Delete';
        dialog.returnValue = '';
        dialog.showModal();
        dialog.addEventListener('close', () => {
            if (dialog.returnValue !== 'ok') return;
            form.dataset.confirmed = '1';
            form.requestSubmit();
        }, { once: true });
    });
}

function initImageUploads() {
    document.querySelectorAll('[data-image-upload]').forEach((box) => {
        const input = box.querySelector('input[type=file]');
        const img = box.querySelector('[data-preview]');
        const name = box.querySelector('[data-file-name]');
        input.addEventListener('change', () => {
            const file = input.files[0];
            if (!file) return;
            img.src = URL.createObjectURL(file);
            img.hidden = false;
            name.textContent = `${file.name} · ${(file.size / 1024 / 1024).toFixed(1)} MB`;
        });
    });
}

/* Fill [data-slug-target] from [data-slug-source] until the slug is edited by hand. */
function initSlugs() {
    const source = document.querySelector('[data-slug-source]');
    const target = document.querySelector('[data-slug-target]');
    if (!source || !target) return;
    let manual = target.value !== '';
    target.addEventListener('input', () => (manual = target.value !== ''));
    source.addEventListener('input', () => {
        if (manual) return;
        target.value = source.value.toLowerCase().normalize('NFKD').replace(/[^a-z0-9]+/g, '-').replace(/^-|-$/g, '').slice(0, 60);
    });
}

/* Product form: pack prices from the per-KG prices, and stock inputs that follow the weight checkboxes. */
function initPackPricing() {
    const root = document.querySelector('[data-pack-pricing]');
    if (!root) return;
    const price = root.querySelector('[name=price_per_kg]');
    const mrp = root.querySelector('[name=mrp_per_kg]');
    const money = (n) => '₹' + n.toLocaleString('en-IN');

    const update = () => {
        const kg = Number(price.value) || 0;
        const mrpKg = Number(mrp.value) || 0;
        root.querySelectorAll('[data-pack]').forEach((row) => {
            const w = Number(row.dataset.pack);
            const on = row.querySelector('[data-pack-toggle]').checked;
            const sell = Math.round((kg * w) / 1000);
            const full = Math.round((mrpKg * w) / 1000);
            const off = full > sell ? Math.round(((full - sell) * 100) / full) : 0;
            row.querySelector('[data-pack-price]').textContent = kg ? money(sell) : '—';
            row.querySelector('[data-pack-mrp]').textContent = full > sell ? money(full) : '';
            row.querySelector('[data-pack-off]').textContent = off ? `${off}% off` : '';
            row.querySelector('[data-pack-stock]').disabled = !on;
            row.toggleAttribute('data-off', !on);
        });
    };
    root.addEventListener('input', update);
    root.addEventListener('change', update);
    update();
}

/* Filter bars submit themselves when a select changes. */
function initAutoSubmit() {
    document.querySelectorAll('[data-auto-submit]:not([data-dt-bound])').forEach((form) =>
        form.querySelectorAll('select').forEach((s) => s.addEventListener('change', () => form.requestSubmit())),
    );
}

/* Home sections: [data-picker] keeps an ordered list of products (add from a select, move, remove). */
function initPickers() {
    document.querySelectorAll('[data-picker]').forEach((box) => {
        const list = box.querySelector('[data-picker-list]');
        const select = box.querySelector('[data-picker-select]');
        const tpl = box.querySelector('template');
        const max = Number(box.dataset.max);
        const tabCount = document.querySelector(`[data-tab-count="${box.dataset.picker}"]`);
        const changed = () => box.closest('form')?.dispatchEvent(new Event('input'));

        const refresh = () => {
            const rows = [...list.querySelectorAll('[data-picker-row]')];
            const ids = rows.map((r) => r.querySelector('[data-field=id]').value);
            rows.forEach((row, i) => {
                row.querySelector('[data-picker-pos]').textContent = i + 1;
                row.querySelector('[data-picker-move="-1"]').disabled = i === 0;
                row.querySelector('[data-picker-move="1"]').disabled = i === rows.length - 1;
            });
            [...select.options].forEach((o) => o.value && (o.disabled = ids.includes(o.value)));
            box.querySelector('[data-picker-count]').textContent = rows.length;
            if (tabCount) tabCount.textContent = rows.length;
            box.querySelector('[data-picker-empty]').hidden = rows.length > 0;
            box.querySelector('[data-picker-full]').hidden = rows.length < max;
            box.querySelector('[data-picker-add]').disabled = rows.length >= max;
        };

        box.querySelector('[data-picker-add]').addEventListener('click', () => {
            const opt = select.selectedOptions[0];
            if (!opt || !opt.value || opt.disabled || list.children.length >= max) return select.focus();
            const row = tpl.content.firstElementChild.cloneNode(true);
            const set = (f, v) => (row.querySelector(`[data-field=${f}]`).textContent = v);
            row.querySelector('[data-field=id]').value = opt.value;
            row.querySelector('[data-field=img]').src = opt.dataset.img;
            set('gu', opt.dataset.gu);
            set('en', opt.dataset.en);
            set('cat', opt.dataset.cat);
            row.querySelector('[data-field=hidden]').hidden = opt.dataset.live === '1';
            list.append(row);
            select.value = '';
            select.dispatchEvent(new Event('change')); // let the Select2 box show the reset
            refresh();
            changed();
        });

        list.addEventListener('click', (e) => {
            const row = e.target.closest('[data-picker-row]');
            const move = e.target.closest('[data-picker-move]');
            if (!row) return;
            if (e.target.closest('[data-picker-remove]')) row.remove();
            else if (move) {
                const sibling = move.dataset.pickerMove === '-1' ? row.previousElementSibling : row.nextElementSibling;
                if (!sibling) return;
                move.dataset.pickerMove === '-1' ? sibling.before(row) : sibling.after(row);
                move.focus();
            } else return;
            refresh();
            changed();
        });

        refresh();
    });
}

initNav();
initRepeaters();
initDirtyGuard();
initTabs();
initPincodeCounters();
initConfirm();
initImageUploads();
initSlugs();
initPackPricing();
initSelects();
initDataTables();
initCharts();
initListToolbars();
initPlacementForm();
initAutoSubmit();
initPickers();
