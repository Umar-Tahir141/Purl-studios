/**
 * production-panel.js
 * resource/js/userdashboard-js/production-panel.js
 */

// 7-step manufacturing pipeline — SAME keys/order as public/js/tracking.js and
// the production.blade.php $prodSteps map. Used to derive stage #/progress in JS
// when a live status update arrives (no hardcoded data).
const PROD_STEPS = [
    { key: 'material_procurement_yarn',  label: 'Material Procurement' },
    { key: 'knitting_fabric_processing', label: 'Knitting / Fabric Processing' },
    { key: 'dyeing',                     label: 'Dyeing' },
    { key: 'cutting',                    label: 'Cutting' },
    { key: 'stitching',                  label: 'Stitching' },
    { key: 'finishing_inspection',       label: 'Finishing & QC' },
    { key: 'dispatched',                 label: 'Dispatched' },
];
const PROD_LAST_IDX = PROD_STEPS.length - 1;

function prodStageIndex(statusKey) {
    const i = PROD_STEPS.findIndex(s => s.key === statusKey);
    return i === -1 ? 0 : i;
}

function prodEstLabel(statusKey, updatedTs) {
    if (statusKey === 'dispatched') return 'Dispatched';
    const idx = prodStageIndex(statusKey);
    const remaining = Math.max(0, PROD_LAST_IDX - idx);
    const base = updatedTs ? new Date(updatedTs * 1000) : new Date();
    const est = new Date(base.getTime() + remaining * 5 * 86400000);
    return 'Est. ' + est.toLocaleDateString('en-US', { month: 'short', day: '2-digit', year: 'numeric' });
}

function syncProductionUI(card, data) {
    const statusKey = data.production_status;
    card.dataset.productionStatus = statusKey;

    const idx = prodStageIndex(statusKey);
    const stageNo = idx + 1;
    const pct = PROD_LAST_IDX > 0 ? Math.round((idx / PROD_LAST_IDX) * 100) : 0;
    const isDispatched = statusKey === 'dispatched';
    card.dataset.stage = String(stageNo);

    const stageTxt = card.querySelector('.js-poc-stagetxt');
    if (stageTxt) stageTxt.textContent = `Stage ${stageNo} of ${PROD_STEPS.length}`;

    const fill = card.querySelector('.js-poc-fill');
    if (fill) fill.style.width = pct + '%';

    const badge = card.querySelector('.js-production-badge');
    if (badge) {
        // Prefer the label from the broadcast; fall back to our pipeline label.
        badge.textContent = data.label || PROD_STEPS[idx].label;
        badge.className = 'poc-badge js-production-badge ' + (isDispatched ? 'poc-badge-done' : 'poc-badge-active');
    }

    const est = card.querySelector('.js-poc-est');
    if (est) est.textContent = prodEstLabel(statusKey, Number(card.dataset.updated) || 0);

    refreshProductionSummary();
}

// ── Recompute the four summary stats from the cards currently in the grid ──
function refreshProductionSummary() {
    const cards = Array.from(document.querySelectorAll('#production-panel .prod-order-card'));
    let active = 0, units = 0, dispatched = 0;
    cards.forEach(c => {
        const isDisp = c.dataset.productionStatus === 'dispatched';
        const qty = parseInt(c.dataset.qty || '0', 10) || 0;
        if (isDisp) { dispatched++; }
        else { active++; units += qty; }
    });
    const set = (id, val) => { const el = document.getElementById(id); if (el) el.textContent = val; };
    set('prod-stat-runs', active);
    set('prod-stat-units', units.toLocaleString());
    set('prod-stat-sched', active); // no delay field → every active run is on schedule
    set('prod-stat-disp', dispatched);
}

let _productionChannelInitialized = false;
function initProductionStatusChannel() {
    if (_productionChannelInitialized) return;
    if (!window.currentUserId || !window.Echo) return;
    _productionChannelInitialized = true;

    window.Echo.private(`product.${window.currentUserId}`)
        .listen('.production.status.updated', (e) => {
            const card = document.querySelector(`#production-panel .prod-order-card[data-product-id="${e.id}"]`);
            if (card) {
                syncProductionUI(card, e);
                if (typeof showToast === 'function') showToast(`"${card.dataset.name}" — ${e.label}`);
            }
        });
}
document.addEventListener('DOMContentLoaded', initProductionStatusChannel);

document.addEventListener('DOMContentLoaded', bindProductionControls);
document.addEventListener('turbo:frame-load', (e) => {
    if (e.target.id !== 'production-panel') return;
    bindProductionControls();
});

function bindProductionControls() {
    bindProductionSearch();
    bindProductionSort();
}

function bindProductionSearch() {
    const input = document.getElementById('productionSearch');
    if (!input || input.dataset.bound) return;
    input.dataset.bound = '1';
    input.addEventListener('input', () => {
        const q = input.value.trim().toLowerCase();
        document.querySelectorAll('#production-panel .prod-order-card').forEach(card => {
            const name = (card.dataset.name || '').toLowerCase();
            const id = String(card.dataset.productId || '');
            card.style.display = (!q || name.includes(q) || id === q || id.includes(q)) ? '' : 'none';
        });
    });
}

function bindProductionSort() {
    const sel = document.getElementById('productionSort');
    if (!sel || sel.dataset.bound) return;
    sel.dataset.bound = '1';
    sel.addEventListener('change', () => applyProductionSort(sel.value));
}

function applyProductionSort(mode) {
    const grid = document.getElementById('production-grid');
    if (!grid) return;
    const cards = Array.from(grid.querySelectorAll('.prod-order-card'));
    cards.sort((a, b) => {
        switch (mode) {
            case 'stage': return (parseInt(b.dataset.stage) || 0) - (parseInt(a.dataset.stage) || 0);
            case 'qty':   return (parseInt(b.dataset.qty) || 0) - (parseInt(a.dataset.qty) || 0);
            case 'name':  return (a.dataset.name || '').localeCompare(b.dataset.name || '');
            case 'recent':
            default:      return (parseInt(b.dataset.updated) || 0) - (parseInt(a.dataset.updated) || 0);
        }
    });
    cards.forEach(c => grid.appendChild(c));
}

// ── GLOBAL EXPORTS ─── (see products-panel.js for why this is needed) ──────
Object.assign(window, {
    syncProductionUI, refreshProductionSummary, initProductionStatusChannel,
    bindProductionControls, bindProductionSearch, bindProductionSort, applyProductionSort,
});
