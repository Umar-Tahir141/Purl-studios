/**
 * overview.js
 * Chart.js visuals + KPI/activity refresh for the Super Admin Overview tab.
 */
(function () {
    // ── FIX: Use global Chart instead of ES module import ──
    const Chart = window.Chart;
    if (!Chart) {
        console.error('Chart.js not loaded. Make sure chart.js is included in your Vite bundle.');
        return;
    }

    const PURPLE = '#7c3aed';
    const PURPLE_SOFT = 'rgba(124,58,237,0.14)';
    const PALETTE = ['#7c3aed', '#22c55e', '#f59e0b', '#ef4444', '#0ea5e9', '#a78bfa'];

    let charts = {};
    let initialized = false;

    function csrfToken() {
        return document.querySelector('meta[name="csrf-token"]')?.content ?? '';
    }

    async function api(url) {
        const res = await fetch(url, { headers: { Accept: 'application/json', 'X-CSRF-TOKEN': csrfToken() } });
        return res.json();
    }

    function destroyCharts() {
        Object.values(charts).forEach(c => c?.destroy?.());
        charts = {};
    }

    function baseLineOptions() {
        return {
            responsive: true,
            maintainAspectRatio: false,
            interaction: { intersect: false, mode: 'index' },
            plugins: { legend: { display: false } },
            scales: {
                x: { grid: { display: false }, ticks: { color: '#9ca3af', font: { size: 10.5 } } },
                y: { grid: { color: 'rgba(0,0,0,0.05)' }, ticks: { color: '#9ca3af', font: { size: 10.5 } } },
            },
        };
    }

    function renderRevenue(labels, data) {
        const ctx = document.getElementById('chartRevenue');
        if (!ctx) return;
        const gradient = ctx.getContext('2d').createLinearGradient(0, 0, 0, 260);
        gradient.addColorStop(0, PURPLE_SOFT);
        gradient.addColorStop(1, 'rgba(124,58,237,0)');

        charts.revenue = new Chart(ctx, {
            type: 'line',
            data: {
                labels,
                datasets: [{
                    label: 'Revenue',
                    data,
                    borderColor: PURPLE,
                    backgroundColor: gradient,
                    fill: true,
                    tension: 0.35,
                    pointRadius: 0,
                    pointHoverRadius: 5,
                    borderWidth: 2.5,
                }],
            },
            options: {
                ...baseLineOptions(),
                plugins: {
                    ...baseLineOptions().plugins,
                    tooltip: { callbacks: { label: (c) => `$${c.raw.toLocaleString()}` } },
                },
                scales: {
                    ...baseLineOptions().scales,
                    y: { ...baseLineOptions().scales.y, ticks: { ...baseLineOptions().scales.y.ticks, callback: (v) => `$${v}` } },
                },
            },
        });
    }

    // ── FIX: Store chart reference properly ──────────────────────────────
    function renderBarSeries(canvasId, labels, data, color) {
        const ctx = document.getElementById(canvasId);
        if (!ctx) return null;
        charts[canvasId] = new Chart(ctx, {
            type: 'bar',
            data: { labels, datasets: [{ data, backgroundColor: color, borderRadius: 6, maxBarThickness: 22 }] },
            options: baseLineOptions(),
        });
        return charts[canvasId];
    }

    function renderPayments(paid, pending) {
        const ctx = document.getElementById('chartPayments');
        if (!ctx) return;
        charts.payments = new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: ['Paid', 'Pending'],
                datasets: [{ data: [paid, pending], backgroundColor: ['#22c55e', '#f59e0b'], borderWidth: 0 }],
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '68%',
                plugins: { legend: { position: 'bottom', labels: { boxWidth: 10, font: { size: 11 }, color: '#6b7280' } } },
            },
        });
    }

    function renderProductStatus(labels, data) {
        const ctx = document.getElementById('chartProductStatus');
        if (!ctx) return;
        charts.productStatus = new Chart(ctx, {
            type: 'doughnut',
            data: { labels, datasets: [{ data, backgroundColor: PALETTE, borderWidth: 0 }] },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '55%',
                plugins: { legend: { position: 'bottom', labels: { boxWidth: 10, font: { size: 10.5 }, color: '#6b7280' } } },
            },
        });
    }

    async function loadChartData(range = 30) {
        const data = await api(`/admin/overview/chart-data?range=${range}`);
        destroyCharts();
        renderRevenue(data.labels, data.revenue);
        renderBarSeries('chartNewUsers', data.labels, data.new_users, '#0ea5e9');
        renderBarSeries('chartOrders', data.labels, data.orders, '#f59e0b');
        renderPayments(data.payments.paid, data.payments.pending);
        renderProductStatus(data.product_status.labels, data.product_status.data);
    }

    async function loadActivity() {
        const list = document.getElementById('ovActivityList');
        if (!list) return;
        try {
            const data = await api('/admin/overview/activity');
            if (!data.activity || !data.activity.length) {
                list.innerHTML = '<div class="ov-activity-empty">No recent activity.</div>';
                return;
            }
            list.innerHTML = data.activity.map(a => `
                <div class="ov-activity-row">
                    <div class="ov-activity-icon ov-activity-icon--${a.icon}">${iconFor(a.icon)}</div>
                    <div class="ov-activity-body">
                        <div class="ov-activity-title">${escHtml(a.title)}</div>
                        <div class="ov-activity-meta">${escHtml(a.meta)}</div>
                    </div>
                    <div class="ov-activity-time">${escHtml(a.time)}</div>
                </div>
            `).join('');
        } catch (e) {
            list.innerHTML = '<div class="ov-activity-empty">Could not load activity.</div>';
        }
    }

    function iconFor(kind) {
        const icons = { product: '📦', chat: '💬', payment: '💳' };
        return icons[kind] || '•';
    }

    function escHtml(str) {
        return String(str ?? '').replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;');
    }

    function bindRangeSelector() {
        const sel = document.getElementById('overviewRange');
        if (!sel || sel.dataset.bound) return;
        sel.dataset.bound = '1';
        sel.addEventListener('change', () => loadChartData(Number(sel.value)));
    }

    function init() {
        if (!document.getElementById('chartRevenue')) return;
        if (initialized) {
            // Already initialized, just reload data
            const range = Number(document.getElementById('overviewRange')?.value || 30);
            loadChartData(range);
            loadActivity();
            return;
        }
        bindRangeSelector();
        const range = Number(document.getElementById('overviewRange')?.value || 30);
        loadChartData(range);
        loadActivity();
        initialized = true;
    }

    document.addEventListener('turbo:frame-load', (e) => {
        if (e.target.id === 'overview-panel') init();
    });

    document.addEventListener('DOMContentLoaded', () => {
        if (document.getElementById('chartRevenue')) init();
    });

    window.AdminOverview = { init, refresh: () => loadChartData() };
})();