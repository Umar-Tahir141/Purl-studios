/**
 * production-panel.js
 * resource/js/userdashboard-js/production-panel.js
 */

function syncProductionUI(card, data) {
    const status = data.production_status;
    card.dataset.productionStatus = status;

    const badge = card.querySelector('.js-production-badge');
    if (badge) {
        badge.textContent = data.label;
        badge.className = `product-card-badge js-production-badge ${data.class ?? ''}`.trim();
    }
}

let _productionChannelInitialized = false;
function initProductionStatusChannel() {
    if (_productionChannelInitialized) return;
    if (!window.currentUserId || !window.Echo) return;
    _productionChannelInitialized = true;

    window.Echo.private(`product.${window.currentUserId}`)
        .listen('.production.status.updated', (e) => {
            const card = document.querySelector(`#production-panel .product-card[data-product-id="${e.id}"]`);
            if (card) {
                syncProductionUI(card, e);
                showToast(`"${card.dataset.name}" — ${e.label}`);
            }
        });
}
document.addEventListener('DOMContentLoaded', initProductionStatusChannel);

document.addEventListener('DOMContentLoaded', bindProductionSearch);
document.addEventListener('turbo:frame-load', (e) => {
    if (e.target.id !== 'production-panel') return;
    bindProductionSearch();
});

function bindProductionSearch() {
    const input = document.getElementById('productionSearch');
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

// ── GLOBAL EXPORTS ─── (see products-panel.js for why this is needed) ──────
Object.assign(window, {
    syncProductionUI, initProductionStatusChannel, bindProductionSearch,
});