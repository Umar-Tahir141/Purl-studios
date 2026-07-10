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

    // Reset to the "locked" baseline, then selectively re-enable below.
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
            btn.disabled = false;
            btn.classList.remove('disabled');
            btn.onclick = () => viewProdQuote(card.dataset.productId);
            break;
        case 'completed':
            btn.textContent = 'COMPLETED';
            break;
    }

    const rqWrapper = card.querySelector('.rq-wrapper');
    if (rqWrapper) rqWrapper.dataset.procurementStatus = status;
}

// ── VIEW PRODUCTION QUOTE MODAL ──────────────────────────────────────────────
async function viewProdQuote(productId) {
    openModal('modal-prodquote-receipt');
    const body = document.getElementById('prodquote-receipt-body');
    if (!body) return;
    body.innerHTML = `<div class="qr-loading">Loading your production quote…</div>`;

    try {
        const res = await fetch(`/dashboard/products/${productId}/production-quote`, {
            headers: { 'Accept': 'application/json' }
        });
        const data = await res.json();

        if (!data.success) {
            body.innerHTML = `<div class="qr-empty">${escHtml(data.message || 'Production quote not found.')}</div>`;
            return;
        }
        renderProdQuoteReceipt(data);
    } catch (e) {
        body.innerHTML = `<div class="qr-empty">Network error — please try again.</div>`;
    }
}

function renderProdQuoteReceipt(data) {
    const body = document.getElementById('prodquote-receipt-body');
    if (!body) return;

    const rows = data.items.map((item, i) => `
        <tr>
            <td class="qr-idx">${i + 1}</td>
            <td>
                <div class="qr-item-label">${escHtml(item.label)}</div>
                <div class="qr-item-asset">${escHtml(item.asset_name)}</div>
            </td>
            <td class="qr-price">$${item.price.toFixed(2)}</td>
        </tr>
    `).join('');

    body.innerHTML = `
        <div class="qr-header">
            <div class="qr-header-icon">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#7c3aed" stroke-width="2"><path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
            </div>
            <div>
                <h3>${escHtml(data.product.name)}</h3>
                <p>${escHtml(data.product.type ?? '—')} · Qty ${escHtml(String(data.product.quantity ?? '—'))}</p>
            </div>
        </div>

        <table class="qr-table">
            <thead><tr><th>#</th><th>Item</th><th style="text-align:right;">Price</th></tr></thead>
            <tbody>${rows}</tbody>
        </table>

        <div class="qr-total-row">
            <span>Total</span>
            <strong>$${data.total.toFixed(2)}</strong>
        </div>

        <div class="qr-meta">Quoted on ${escHtml(data.quoted_at ?? '—')}</div>
    `;
}

function closeProdQuoteReceipt() {
    closeModal('modal-prodquote-receipt');
}

// Sync all procurement cards on initial turbo-frame load
document.addEventListener('turbo:frame-load', (e) => {
    if (e.target.id !== 'procurement-panel') return;
    initProcurementCardsFromDOM();
});
document.addEventListener('DOMContentLoaded', initProcurementCardsFromDOM);

function initProcurementCardsFromDOM() {
    document.querySelectorAll('#panel-procurement .product-card[data-procurement-status]').forEach(card => {
        const status = card.dataset.procurementStatus;
        const badge  = card.querySelector('.js-procurement-badge');

        syncProcurementUI(card, {
            procurement_status: status,
            label: badge?.textContent?.trim() ?? '',
            class: badge
                ? Array.from(badge.classList)
                    .filter(c => c !== 'product-card-badge' && c !== 'js-procurement-badge')
                    .join(' ')
                : ''
        });
    });
}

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

// ── SEARCH (by name or ID) ───────────────────────────────────────────────────

document.addEventListener('DOMContentLoaded', bindProcurementSearch);
document.addEventListener('turbo:frame-load', (e) => {
    if (e.target.id !== 'procurement-panel') return;
    bindProcurementSearch();
});

function bindProcurementSearch() {
    const searchInput = document.getElementById('procurementSearch');
    if (!searchInput || searchInput.dataset.bound) return;
    searchInput.dataset.bound = '1';
    searchInput.addEventListener('input', () => filterProcurementCards(searchInput.value));
}

function filterProcurementCards(query) {
    const q = query.trim().toLowerCase();

    document.querySelectorAll('#panel-procurement .proc-section').forEach(section => {
        let anyVisible = false;

        section.querySelectorAll('.product-card').forEach(card => {
            const name = (card.dataset.name || '').toLowerCase();
            const id   = String(card.dataset.productId || '');
            const matches = !q || name.includes(q) || id === q || id.includes(q);

            card.style.display = matches ? '' : 'none';
            if (matches) anyVisible = true;
        });

        if (q) {
            section.style.display = anyVisible ? '' : 'none';
            const body = section.querySelector('.proc-body');
            if (anyVisible && body && !body.classList.contains('open')) {
                toggleProc(section.querySelector('.proc-header'));
            }
        } else {
            section.style.display = '';
        }
    });
}

