/**
 * sampling-panel.js
 * resources/js/userdashboard-js/sampling-panel.js
 */

function syncSamplingUI(card, data) {
    const status = data.sampling_status;
    card.dataset.samplingStatus = status;

    if (data.production_quote_status !== undefined) {
        card.dataset.productionQuoteStatus = data.production_quote_status;
    }

    const badge = card.querySelector('.js-sampling-badge');
    if (badge) {
        badge.textContent = data.label;
        badge.className = `product-card-badge js-sampling-badge ${data.class ?? ''}`.trim();
    }

    const wrapper = card.querySelector('.rq-wrapper');
    const prodQuotePending = (data.production_quote_status ?? card.dataset.productionQuoteStatus ?? '') === 'pending';

    if (wrapper) {
        if (status === 'dispatched' || prodQuotePending) {
            wrapper.innerHTML = `<button style="width:100%; border-top-right-radius:8px" class="rq-btn disabled" disabled>AWAITING PROD QUOTE</button>`;
        } else {
            wrapper.innerHTML = `<button style="width:100%; border-top-right-radius:8px" class="rq-btn pq-btn pq-btn--sampling" onclick="viewTracking(${card.dataset.productId})">VIEW STATUS</button>`;
        }
    }
}

// ── Live updates ─────────────────────────────────────────────────────────
let _samplingChannelInitialized = false;
function initSamplingStatusChannel() {
    if (_samplingChannelInitialized) return;
    if (!window.currentUserId || !window.Echo) return;
    _samplingChannelInitialized = true;

    window.Echo.private(`product.${window.currentUserId}`)
        .listen('.sampling.status.updated', (e) => {
            const card = document.querySelector(`#sampling-panel .product-card[data-product-id="${e.id}"]`);
            if (card) {
                syncSamplingUI(card, e);
                showToast(`"${card.dataset.name}" — ${e.label}`);
            }
        });

    // Once dispatched, product moves to Production Quote tab — remove from view.
   window.Echo.private(`product.${window.currentUserId}`)
    .listen('.procurement.status.updated', (e) => {
        if (e.procurement_status === 'sampling') return;

        const card = document.querySelector(
            `#sampling-panel .product-card[data-product-id="${e.id}"]`
        );
        if (!card) return;

        // NEW: keep the card in Sampling if awaiting production quote
        if (card.dataset.productionQuoteStatus === 'pending') {
            // Update the button to "AWAITING PROD QUOTE" if needed
            const wrapper = card.querySelector('.rq-wrapper');
            if (wrapper) {
                wrapper.innerHTML = `<button style="width:100%; border-top-right-radius:8px" class="rq-btn disabled" disabled>AWAITING PROD QUOTE</button>`;
            }
            return;
        }

        card.remove();
    });
}
document.addEventListener('DOMContentLoaded', initSamplingStatusChannel);

// ── SEARCH ────────────────────────────────────────────────────────────────
document.addEventListener('DOMContentLoaded', bindSamplingSearch);
document.addEventListener('turbo:frame-load', (e) => {
    if (e.target.id !== 'sampling-panel') return;
    bindSamplingSearch();
});

function bindSamplingSearch() {
    const input = document.getElementById('samplingSearch');
    if (!input || input.dataset.bound) return;
    input.dataset.bound = '1';
    input.addEventListener('input', () => {
        const q = input.value.trim().toLowerCase();
        document.querySelectorAll('#sampling-panel .product-card').forEach(card => {
            const name = (card.dataset.name || '').toLowerCase();
            const id = String(card.dataset.productId || '');
            const match = !q || name.includes(q) || id === q || id.includes(q);
            card.style.display = match ? '' : 'none';
        });
    });
}

// ── GLOBAL EXPORTS ─── (see products-panel.js for why this is needed) ──────
Object.assign(window, {
    syncSamplingUI, initSamplingStatusChannel, bindSamplingSearch,
});