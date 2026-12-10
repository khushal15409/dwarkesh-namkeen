/* Every select.control becomes a Select2 box (search appears when there are many options). */
import $ from 'jquery';
import select2 from 'select2';

select2(window, $);

/* Options may carry data-img (a thumbnail shown next to the label). */
function withImage(option) {
    const img = option.element?.dataset.img;
    if (!img) return option.text;
    const row = $('<span class="s2-option"></span>');
    $('<img alt="" loading="lazy">').attr('src', img).appendTo(row);
    $('<span></span>').text(option.text).appendTo(row);
    return row;
}

export function initSelects(root = document) {
    root.querySelectorAll('select.control:not([data-native])').forEach((el) => {
        if (el.classList.contains('select2-hidden-accessible')) return;
        const $el = $(el);
        $el.select2({
            width: '100%',
            minimumResultsForSearch: 8,
            placeholder: el.querySelector('option[value=""]')?.textContent.trim() || undefined,
            allowClear: false,
            templateResult: withImage,
            dropdownParent: $el.closest('dialog').length ? $el.closest('dialog') : $(document.body),
        });
        if (el.getAttribute('aria-invalid') === 'true') $el.next('.select2').addClass('is-invalid');
        // Select2 announces changes through jQuery only; pass them on to plain listeners (filters, dirty guard).
        $el.on('select2:select select2:clear', () => el.dispatchEvent(new Event('change', { bubbles: true })));
    });
}
