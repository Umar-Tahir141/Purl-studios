/**
 * production-quote-panel.js
 * public/js/production-quote-panel.js
 * Stub — logic to be filled in once sub-status flow is defined.
 */
document.addEventListener('DOMContentLoaded', bindProductionQuoteSearch);
document.addEventListener('turbo:frame-load', (e) => {
    if (e.target.id !== 'production-quote-panel') return;
    bindProductionQuoteSearch();
});

function bindProductionQuoteSearch() {
    const input = document.getElementById('productionQuoteSearch');
    if (!input || input.dataset.bound) return;
    input.dataset.bound = '1';
    input.addEventListener('input', () => {
        const q = input.value.trim().toLowerCase();
        document.querySelectorAll('#production-quote-panel .product-card').forEach(card => {
            const name = (card.dataset.name || '').toLowerCase();
            const id = String(card.dataset.productId || '');
            card.style.display = (!q || name.includes(q) || id === q || id.includes(q)) ? '' : 'none';
        });
    });
}

let _prodQuoteChannelInitialized = false;
function initProductionQuoteChannel() {
    if (_prodQuoteChannelInitialized) return;
    if (!window.currentUserId || !window.Echo) return;
    _prodQuoteChannelInitialized = true;

    window.Echo.private(`product.${window.currentUserId}`)
        .listen('.procurement.status.updated', (e) => {
            if (e.procurement_status === 'production_quote') return;
            const card = document.querySelector(`#production-quote-panel .product-card[data-product-id="${e.id}"]`);
            if (card) card.remove();
        });
}
document.addEventListener('DOMContentLoaded', initProductionQuoteChannel);