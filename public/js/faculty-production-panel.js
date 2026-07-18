/**
 * faculty-production-panel.js
 * Production tab: live status badge updates + search.
 * The "UPDATE PROD STATUS" button never changes label/state — it always
 * opens the tracking modal pre-selected to the current step — so only the
 * badge and the dataset (read by the modal) need to stay in sync.
 */

/* ═══════════════════════════════════════════════════════════
   FACULTY PRODUCTION PANEL
   Loads production products via Turbo Frame
   ═══════════════════════════════════════════════════════════ */

let _facultyProductionLoaded = false;

function loadFacultyProduction() {
    if (_facultyProductionLoaded) return;
    _facultyProductionLoaded = true;

    const frame = document.getElementById('production-panel');
    if (!frame) return;

    if (frame.querySelector('.production-grid, .production-list, .product-card')) {
        return;
    }

    const baseUrl = frame.dataset.baseUrl || '/faculty/dashboard/production';
    frame.src = baseUrl;
}

window.loadFacultyProduction = loadFacultyProduction;


function initFacultyProductionChannel() {
    if (!window.Echo) return;

    window.Echo.private('faculty-products')
        .listen('.production.status.updated', (e) => {
            const card = document.querySelector(`#production-panel .product-card[data-product-id="${e.id}"]`);
            if (!card) return;

            card.dataset.productionStatus = e.production_status;

            const badge = card.querySelector('.js-production-badge');
            if (badge) {
                badge.textContent = e.label;
                badge.className = `product-card-badge js-production-badge ${e.class ?? ''}`.trim();
            }

            showFacultyToast(`"${card.dataset.name}" — ${e.label}`);
        });
}
document.addEventListener('DOMContentLoaded', initFacultyProductionChannel);

// ── SEARCH ────────────────────────────────────────────────────────────────
document.addEventListener('turbo:frame-load', (e) => {
    if (e.target.id !== 'production-panel') return;
    bindFacultyProductionSearch();
});
document.addEventListener('DOMContentLoaded', bindFacultyProductionSearch);

function bindFacultyProductionSearch() {
    const input = document.getElementById('facProductionSearch');
    if (!input || input.dataset.bound) return;
    input.dataset.bound = '1';
    input.addEventListener('input', () => {
        const q = input.value.trim().toLowerCase();
        document.querySelectorAll('#production-panel .product-card').forEach(card => {
            const name = (card.dataset.name || '').toLowerCase();
            const id = String(card.dataset.productId || '');
            card.style.display = (!q || name.includes(q) || id === q || id.includes(q)) ? '' : 'none';
        });
    });
}