/**
 * billing-panel.js
 * public/js/billing-panel.js
 */

function csrfTokenBill() {
    return document.querySelector('meta[name="csrf-token"]')?.content ?? '';
}

async function billApiRequest(url, method = 'POST', body = null) {
    const opts = { method, headers: { 'X-CSRF-TOKEN': csrfTokenBill(), 'Accept': 'application/json' } };
    if (body) { opts.headers['Content-Type'] = 'application/json'; opts.body = JSON.stringify(body); }
    const res = await fetch(url, opts);
    return res.json();
}

function escHtmlBill(str) {
    return String(str ?? '').replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
}

// ── VIEW INVOICE MODAL ────────────────────────────────────────────────────
async function viewInvoice(productId, type = 'sampling') {
    openModal('modal-invoice');
    const body = document.getElementById('invoice-body');
    if (!body) return;
    body.innerHTML = `<div class="qr-loading">Loading your invoice…</div>`;

    const endpoint = type === 'production'
        ? `/dashboard/products/${productId}/production-quote`
        : `/dashboard/products/${productId}/quote`;

    try {
        const res = await fetch(endpoint, { headers: { 'Accept': 'application/json' } });
        const data = await res.json();

        if (!data.success) {
            body.innerHTML = `<div class="qr-empty">${escHtmlBill(data.message || 'Invoice not found.')}</div>`;
            return;
        }
        renderInvoice(data, type);
    } catch (e) {
        body.innerHTML = `<div class="qr-empty">Network error — please try again.</div>`;
    }
}

function renderInvoice(data, type = 'sampling') {
    const body = document.getElementById('invoice-body');
    if (!body) return;

    const titleEl = document.querySelector('#modal-invoice .modal-title');
    if (titleEl) titleEl.textContent = type === 'production' ? 'Production Invoice' : 'Sampling Invoice';

    const rows = data.items.map((item, i) => `
        <tr>
            <td class="qr-idx">${i + 1}</td>
            <td>
                <div class="qr-item-label">${escHtmlBill(item.label)}</div>
                <div class="qr-item-asset">${escHtmlBill(item.asset_name)}</div>
            </td>
            <td class="qr-price">$${item.price.toFixed(2)}</td>
        </tr>
    `).join('');

    const estCostHtml = (type === 'sampling' && data.est_prod_cost_per_piece !== null && data.est_prod_cost_per_piece !== undefined)
        ? `
        <div class="qr-estcost-row" style="display:flex;justify-content:space-between;align-items:center;padding:12px 4px;border-top:1px dashed var(--border);margin-top:6px;font-size:13px;color:var(--text-secondary);">
            <span>Est. Production Cost / Piece</span>
            <strong style="color:var(--text-primary);">$${data.est_prod_cost_per_piece.toFixed(2)} × ${data.product.quantity} = $${data.est_prod_cost_total.toFixed(2)}</strong>
        </div>
        <div style="font-size:11px;color:var(--text-light);margin:4px 0 10px;font-style:italic;">
            This is an estimated cost only — the real production cost will be provided once the production quote is given.
        </div>`
        : '';

    const dueDate = new Date();
    dueDate.setDate(dueDate.getDate() + 7);
    const dueDateStr = dueDate.toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' });
    const now = new Date().toLocaleString('en-US', { month: 'short', day: 'numeric', year: 'numeric', hour: '2-digit', minute: '2-digit' });

    body.innerHTML = `
        <div class="qr-header">
            <div class="qr-header-icon">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#7c3aed" stroke-width="2"><path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
            </div>
            <div>
                <h3>${escHtmlBill(data.product.name)}</h3>
                <p>${escHtmlBill(data.product.type ?? '—')} · Qty ${escHtmlBill(String(data.product.quantity ?? '—'))}</p>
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
        ${estCostHtml}

        <div class="inv-terms-box">
            <h4>Payment Terms:</h4>
            <p style="margin:0 0 6px;">Payment method: Stripe</p>
            <ul><li>Terms: Net 30</li></ul>
            <div class="inv-instr">
                <span>ⓘ</span>
                <div><strong>Payment Instructions:</strong><br>
                A link to your secure checkout is below. Please complete payment by ${dueDateStr}.</div>
            </div>
        </div>

        <div class="inv-total-due-row">
            <span>Total Due</span>
            <strong>$${data.total.toFixed(2)}</strong>
        </div>

        <button type="button" class="btn-primary" id="inv-proceed-btn" style="width:100%;justify-content:center;display:flex;align-items:center;gap:8px;">
            <span id="inv-proceed-text">🛒 Proceed to Checkout</span>
            <span id="inv-proceed-spinner" class="btn-spinner" style="display:none;"></span>
        </button>

        <div class="qr-meta" style="margin-top:12px;">Invoice generated on ${now}</div>
    `;

    document.getElementById('inv-proceed-btn').addEventListener('click', () => {
        proceedInvoiceCheckout(data.product.id, data.total);
    });
}

async function proceedInvoiceCheckout(productId, amount) {
    const btn = document.getElementById('inv-proceed-btn');
    const text = document.getElementById('inv-proceed-text');
    const spinner = document.getElementById('inv-proceed-spinner');

    btn.disabled = true;
    text.textContent = 'Redirecting to checkout…';
    spinner.style.display = 'inline-block';

    try {
        const res = await billApiRequest(`/dashboard/products/${productId}/checkout`, 'POST', {});
        if (res.success && res.checkout_url) {
            window.location.href = res.checkout_url;
        } else {
            alert(res.message || 'Could not start checkout.');
            btn.disabled = false;
            text.textContent = '🛒 Proceed to Checkout';
            spinner.style.display = 'none';
        }
    } catch (e) {
        alert('Network error — please try again.');
        btn.disabled = false;
        text.textContent = '🛒 Proceed to Checkout';
        spinner.style.display = 'none';
    }
}

function closeInvoice() {
    closeModal('modal-invoice');
}

// ── SEARCH ────────────────────────────────────────────────────────────────
document.addEventListener('DOMContentLoaded', bindBillingSearch);
document.addEventListener('turbo:frame-load', (e) => {
    if (e.target.id !== 'billing-panel') return;
    bindBillingSearch();
});

function bindBillingSearch() {
    const input = document.getElementById('billingSearch');
    if (!input || input.dataset.bound) return;
    input.dataset.bound = '1';
    input.addEventListener('input', () => {
        const q = input.value.trim().toLowerCase();
        document.querySelectorAll('#billing-panel .product-card').forEach(card => {
            const name = (card.dataset.name || '').toLowerCase();
            const id = String(card.dataset.productId || '');
            const match = !q || name.includes(q) || id === q || id.includes(q);
            card.style.display = match ? '' : 'none';
        });
    });
}

// ── Live: remove card once it leaves Billing (paid) ─────────────────────────
let _billingChannelInitialized = false;
function initBillingChannel() {
    if (_billingChannelInitialized) return;
    if (!window.currentUserId || !window.Echo) return;
    _billingChannelInitialized = true;

    window.Echo.private(`product.${window.currentUserId}`)
        .listen('.procurement.status.updated', (e) => {
            if (e.procurement_status === 'billing') return;
            const card = document.querySelector(`#billing-panel .product-card[data-product-id="${e.id}"]`);
            if (card) card.remove();
        });
}
document.addEventListener('DOMContentLoaded', initBillingChannel);

// ── GLOBAL EXPORTS ─── (see products-panel.js for why this is needed) ──────
Object.assign(window, {
    csrfTokenBill, billApiRequest, escHtmlBill, viewInvoice, renderInvoice,
    proceedInvoiceCheckout, closeInvoice, bindBillingSearch, initBillingChannel,
});