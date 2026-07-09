/**
 * procurement-panel.js
 * Place at: public/js/procurement-panel.js
 * Include in dashboard blade: <script src="{{ asset('js/procurement-panel.js') }}"></script>
 */

function csrfTokenProc() {
    return document.querySelector('meta[name="csrf-token"]')?.content ?? '';
}

// ── GET PROD QUOTE ──────────────────────────────────────────────────────────
async function getProdQuote(productId, btn) {
    const card = btn.closest('.product-card');

    btn.disabled = true;
    btn.textContent = 'Processing...';

    try {
        const res = await fetch(`/dashboard/products/${productId}/request-production-quote`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': csrfTokenProc(),
                'Accept': 'application/json',
            },
        });
        const data = await res.json();

        if (!data.success) {
            alert(data.message || 'Could not request production quote.');
            btn.disabled = false;
            btn.textContent = 'GET PROD QUOTE';
            return;
        }

        syncProcurementUI(card, data);
        showToast('Production quote requested — now under review.');

    } catch (e) {
        alert('Network error — please try again.');
        btn.disabled = false;
        btn.textContent = 'GET PROD QUOTE';
    }
}

// ── UI SYNC for a procurement card ──────────────────────────────────────────
function syncProcurementUI(card, data) {
    const status = data.procurement_status;
    card.dataset.procurementStatus = status;

    const badge = card.querySelector('.js-procurement-badge');
    if (badge) {
        badge.textContent = data.label;
        badge.className = `product-card-badge js-procurement-badge ${data.class ?? ''}`.trim();
    }

    const btn = card.querySelector('.pq-btn');
    if (!btn) return;

    btn.disabled = true;
    btn.classList.add('disabled');
    btn.onclick = null;

    switch (status) {
        case 'in_process':
            btn.textContent = 'AWAITING DISPATCH';
            break;
        case 'dispatched':
            btn.textContent = 'GET PROD QUOTE';
            btn.disabled = false;
            btn.classList.remove('disabled');
            btn.onclick = () => getProdQuote(card.dataset.productId, btn);
            break;
        case 'under_review':
            btn.textContent = 'AWAITING PROD QUOTE';
            break;
        case 'quoted':
            btn.textContent = 'VIEW PROD QUOTE';
            break;
        case 'completed':
            btn.textContent = 'COMPLETED';
            break;
    }

    const rqWrapper = card.querySelector('.rq-wrapper');
    if (rqWrapper) rqWrapper.dataset.procurementStatus = status;
}

// Sync all procurement cards on initial turbo-frame load
document.addEventListener('turbo:frame-load', (e) => {
    if (e.target.id !== 'procurement-panel') return;
    document.querySelectorAll('#panel-procurement .product-card[data-procurement-status]').forEach(card => {
        // markup already reflects correct state server-side; nothing to do on load
    });
});

// ── Live updates via existing product.{userId} channel ──────────────────────
let _procurementChannelInitialized = false;
function initProcurementStatusChannel() {
    if (_procurementChannelInitialized) return;
    if (!window.currentUserId || !window.Echo) return;
    _procurementChannelInitialized = true;

    window.Echo.private(`product.${window.currentUserId}`)
        .listen('.procurement.status.updated', (e) => {
            const card = document.querySelector(`#panel-procurement .product-card[data-product-id="${e.id}"]`);
            if (card) {
                syncProcurementUI(card, e);
                showToast(`"${card.dataset.name}" — ${e.label}`);
            }
        });
}

document.addEventListener('DOMContentLoaded', initProcurementStatusChannel);