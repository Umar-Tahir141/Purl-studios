/**
 * techpeck.js
 * Place at: public/js/techpeck.js
 */

const TP_STEPS = ['bom', 'measurements', 'washes', 'construction', 'embellishments', 'labels'];
let tpCurrentIndex = 0;

// ── PRODUCT HEADER ───────────────────────────────────────────────────────────
document.addEventListener('DOMContentLoaded', () => {
    hydrateProductHeader();
    updateProgress();
    updateFooterButtons();
});

function hydrateProductHeader() {
    // Prefer server-rendered product (window.TP_PRODUCT), fall back to query string
    const product = window.TP_PRODUCT;
    if (product) return; // blade already rendered these values server-side

    const params = new URLSearchParams(window.location.search);
    const name = params.get('name');
    const type = params.get('product_type');
    const gender = params.get('gender');
    const collection = params.get('collection_name');

    if (name) document.getElementById('tp-product-name').textContent = name;
    if (type) document.getElementById('tp-product-type').textContent = type;
    if (gender) document.getElementById('tp-product-gender').textContent = gender;
    if (collection) document.getElementById('tp-product-collection').textContent = collection;
}

// ── TAB SWITCHING ─────────────────────────────────────────────────────────────
function switchTab(tabId) {
    const idx = TP_STEPS.indexOf(tabId);
    if (idx === -1) return;
    tpCurrentIndex = idx;
    renderActiveTab();
}

function stepTab(direction) {
    const next = tpCurrentIndex + direction;
    if (next < 0 || next >= TP_STEPS.length) return;
    tpCurrentIndex = next;
    renderActiveTab();
}

function renderActiveTab() {
    const activeId = TP_STEPS[tpCurrentIndex];

    document.querySelectorAll('.tp-tab').forEach(btn => {
        btn.classList.toggle('active', btn.dataset.tab === activeId);
        btn.classList.toggle('completed', TP_STEPS.indexOf(btn.dataset.tab) < tpCurrentIndex);
    });

    document.querySelectorAll('.tp-panel').forEach(panel => {
        panel.classList.toggle('active', panel.dataset.panel === activeId);
    });

    updateProgress();
    updateFooterButtons();

    document.querySelector('.tp-panels')?.scrollIntoView({ behavior: 'smooth', block: 'start' });
}

// ── PROGRESS BAR ──────────────────────────────────────────────────────────────
function updateProgress() {
    const pct = Math.round((tpCurrentIndex / (TP_STEPS.length - 1)) * 100);
    const fill = document.getElementById('tp-progress-fill');
    const label = document.getElementById('tp-progress-pct');
    if (fill) fill.style.width = `${pct}%`;
    if (label) label.textContent = `${pct}%`;
}

function updateFooterButtons() {
    const prevBtn = document.getElementById('tp-prev-btn');
    const nextBtn = document.getElementById('tp-next-btn');
    if (prevBtn) prevBtn.disabled = tpCurrentIndex === 0;
    if (nextBtn) {
        const isLast = tpCurrentIndex === TP_STEPS.length - 1;
        nextBtn.textContent = isLast ? 'Finish' : 'Next →';
    }
}