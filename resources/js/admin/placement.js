// Banner form: show only the fields and colours the chosen placement uses.
export function initPlacementForm() {
    const form = document.querySelector('[data-placement-form]');
    if (!form) return;
    const select = form.querySelector('[data-placement]');

    const apply = () => {
        const placement = select.value;
        form.querySelectorAll('[data-for-placement]').forEach((field) => {
            field.closest('.grid > *').hidden = field.dataset.forPlacement !== placement;
        });
        const swatches = [...form.querySelectorAll('[data-tone-for]')];
        swatches.forEach((s) => (s.hidden = !s.dataset.toneFor.split(' ').includes(placement)));
        const checked = form.querySelector('[name="tone"]:checked');
        if (!checked || checked.closest('[data-tone-for]').hidden) swatches.find((s) => !s.hidden).querySelector('input').checked = true;
    };
    select.addEventListener('change', apply);
    apply();
}
