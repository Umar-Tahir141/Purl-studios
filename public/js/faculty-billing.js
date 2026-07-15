/**
 * faculty-billing.js
 * public/js/faculty-billing.js
 */

function escHtmlFacBill(str) {
    return String(str ?? '').replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
}

// ── VIEW INVOICE MODAL ────────────────────────────────────────────────────
async function viewFacultyInvoice(productId, type) {
    openModal('modal-fac-invoice');
    const body = document.getElementById('fac-invoice-body');
    const watermark = document.getElementById('fac-invoice-watermark');
    const title = document.getElementById('fac-invoice-title');
    if (!body) return;

    // FIX: Guard watermark before accessing style (element may not exist in DOM)
    if (watermark) watermark.style.display = 'none';
    if (title) title.textContent = 'Loading…';
    body.innerHTML = '<div class="qr-loading">Loading invoice…</div>';

    const endpoint = type === 'production'
        ? `/faculty/dashboard/products/${productId}/production-quote-view`
        : `/faculty/dashboard/products/${productId}/quote-view`;

    try {
        const res = await fetch(endpoint, { headers: { 'Accept': 'application/json' } });
        const data = await res.json();

        if (!data.success) {
            body.innerHTML = `<div class="qr-empty">${escHtmlFacBill(data.message || 'Invoice not found.')}</div>`;
            return;
        }

        title.textContent = type === 'production' ? 'Production Invoice' : 'Sampling Invoice';
        renderFacultyInvoice(data);
        
        // FIX: Guard watermark before toggling visibility
        if (watermark) {
            watermark.style.display = data.paid ? 'block' : 'none';
        }
    } catch (e) {
        body.innerHTML = '<div class="qr-empty">Network error — please try again.</div>';
    }
}

function renderFacultyInvoice(data) {
    const body = document.getElementById('fac-invoice-body');
    if (!body) return;

    const rows = data.items.map((item, i) => `
        <tr>
            <td class="qr-idx">${i + 1}</td>
            <td>
                <div class="qr-item-label">${escHtmlFacBill(item.label)}</div>
                <div class="qr-item-asset">${escHtmlFacBill(item.asset_name)}</div>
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
                <h3>${escHtmlFacBill(data.product.name)}</h3>
                <p>${escHtmlFacBill(data.product.type ?? '—')} · Qty ${escHtmlFacBill(String(data.product.quantity ?? '—'))}</p>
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

        <div class="qr-meta" style="margin-top:12px;">Quoted on ${escHtmlFacBill(data.quoted_at ?? '—')}</div>
    `;
}

function closeFacultyInvoice() {
    closeModal('modal-fac-invoice');
}

// ── SEARCH (generic binder reused across all 4 new tabs) ────────────────────
function bindFacSearch(inputId, containerSelector) {
    const input = document.getElementById(inputId);
    if (!input || input.dataset.bound) return;
    input.dataset.bound = '1';
    input.addEventListener('input', () => {
        const q = input.value.trim().toLowerCase();
        document.querySelectorAll(`${containerSelector} .product-card`).forEach(card => {
            const name = (card.dataset.name || '').toLowerCase();
            const id = String(card.dataset.productId || '');
            card.style.display = (!q || name.includes(q) || id === q || id.includes(q)) ? '' : 'none';
        });
    });
}

document.addEventListener('turbo:frame-load', (e) => {
    if (e.target.id === 'billing-panel') bindFacSearch('facBillingSearch', '#billing-panel');
    if (e.target.id === 'sampling-panel') bindFacSearch('facSamplingSearch', '#sampling-panel');
    if (e.target.id === 'production-quote-panel') bindFacSearch('facProdQuoteSearch', '#production-quote-panel');
    if (e.target.id === 'production-panel') bindFacSearch('facProductionSearch', '#production-panel');
});