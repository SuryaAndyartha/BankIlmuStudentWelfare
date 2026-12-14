import {
    Chart, BarController, BarElement, LineController, LineElement, PointElement,
    DoughnutController, ArcElement, CategoryScale, LinearScale, Tooltip, Legend, Filler,
} from 'chart.js';

Chart.register(
    BarController, BarElement, LineController, LineElement, PointElement,
    DoughnutController, ArcElement, CategoryScale, LinearScale, Tooltip, Legend, Filler,
);

const css = (name) => getComputedStyle(document.documentElement).getPropertyValue(name).trim();

export function initCharts() {
    const navy = css('--bi-navy');
    const gold = css('--bi-gold');
    const line = css('--bi-line');
    const muted = css('--bi-muted');

    Chart.defaults.font.family = css('--bs-body-font-family');
    Chart.defaults.font.size = 12;
    Chart.defaults.color = muted;
    Chart.defaults.plugins.tooltip.backgroundColor = css('--bi-navy-deep');
    Chart.defaults.plugins.tooltip.padding = 10;
    Chart.defaults.plugins.tooltip.titleFont = { family: css('--bi-font-serif') || undefined, weight: '600' };

    const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    document.querySelectorAll('[data-chart]').forEach((canvas) => {
        const { type, labels, data, label } = JSON.parse(canvas.dataset.chart);
        const base = {
            responsive: true,
            maintainAspectRatio: false,
            animation: reduceMotion ? false : { duration: 500 },
            plugins: { legend: { display: type === 'doughnut', position: 'bottom', labels: { boxWidth: 10, boxHeight: 10 } } },
        };

        if (type === 'doughnut') {
            const palette = [css('--bs-warning'), css('--bs-success'), css('--bs-danger'), css('--bs-secondary')];
            new Chart(canvas, {
                type: 'doughnut',
                data: { labels, datasets: [{ data, backgroundColor: palette, borderWidth: 2, borderColor: css('--bi-surface') || '#fff' }] },
                options: { ...base, cutout: '62%' },
            });
            return;
        }

        const isLine = type === 'line';
        new Chart(canvas, {
            type,
            data: {
                labels,
                datasets: [{
                    label,
                    data,
                    borderColor: isLine ? navy : undefined,
                    backgroundColor: isLine ? 'rgba(20, 43, 76, .08)' : data.map((_, i) => (i === data.indexOf(Math.max(...data)) ? gold : navy)),
                    fill: isLine,
                    tension: 0.3,
                    pointBackgroundColor: gold,
                    pointRadius: isLine ? 3 : 0,
                    borderRadius: isLine ? 0 : 4,
                    maxBarThickness: 36,
                }],
            },
            options: {
                ...base,
                scales: {
                    x: { grid: { display: false }, border: { color: line } },
                    y: { beginAtZero: true, grid: { color: line }, border: { display: false }, ticks: { precision: 0 } },
                },
            },
        });
    });
}
