// Hover tooltip for x-admin.area-chart: snaps to the nearest day under the pointer.
export function initCharts() {
    document.querySelectorAll('[data-chart]').forEach((chart) => {
        const points = JSON.parse(chart.dataset.chart);
        if (!points.length) return;
        const [guide, dot, tip] = ['guide', 'dot', 'tip'].map((p) => chart.querySelector(`[data-chart-${p}]`));
        const show = (on) => [guide, dot, tip].forEach((el) => el.classList.toggle('hidden', !on));

        const move = (e) => {
            const box = chart.getBoundingClientRect();
            const ratio = ((e.clientX - box.left) / box.width) * 100;
            const p = points.reduce((a, b) => (Math.abs(b.x - ratio) < Math.abs(a.x - ratio) ? b : a));
            guide.style.left = dot.style.left = tip.style.left = `${p.x}%`;
            dot.style.top = tip.style.top = `${p.y}%`;
            // Keep the tooltip inside the card near either edge.
            tip.style.transform = `translate(${p.x < 15 ? '0' : p.x > 85 ? '-100%' : '-50%'}, calc(-100% - 14px))`;
            tip.querySelector('[data-tip-label]').textContent = p.label;
            tip.querySelector('[data-tip-value]').textContent = p.value;
            tip.querySelector('[data-tip-detail]').textContent = p.detail;
            show(true);
        };
        chart.addEventListener('pointermove', move);
        chart.addEventListener('pointerdown', move);
        chart.addEventListener('pointerleave', () => show(false));
    });
}
