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

// ── VIEW INVOICE MODAL (pending payment — unchanged behavior) ───────────────
async function viewInvoice(productId, type = 'sampling') {
    openModal('modal-invoice');
    const body = document.getElementById('invoice-body');
    const watermark = document.getElementById('invoice-watermark');
    if (!body) return;

    // Guard: make sure the PAID watermark is hidden for a (pending) invoice,
    // in case a receipt was viewed just before this.
    if (watermark) watermark.style.display = 'none';

    body.innerHTML = `<div class="qr-loading">Loading your invoice...</div>`;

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

// ── VIEW RECEIPT MODAL (paid) ───────────────────────────────────────────────
// Reuses the SAME invoice endpoints + renderer as the pending flow. The only
// difference is receipt mode: the PAID watermark is shown and the checkout /
// payment-terms block is omitted (a paid order has nothing left to pay).
async function viewReceipt(productId, type = 'production') {
    openModal('modal-invoice');
    const body = document.getElementById('invoice-body');
    const watermark = document.getElementById('invoice-watermark');
    if (!body) return;

    if (watermark) watermark.style.display = 'none';
    body.innerHTML = `<div class="qr-loading">Loading your receipt...</div>`;

    const endpoint = type === 'production'
        ? `/dashboard/products/${productId}/production-quote`
        : `/dashboard/products/${productId}/quote`;

    try {
        const res = await fetch(endpoint, { headers: { 'Accept': 'application/json' } });
        const data = await res.json();

        if (!data.success) {
            body.innerHTML = `<div class="qr-empty">${escHtmlBill(data.message || 'Receipt not found.')}</div>`;
            return;
        }

        renderInvoice(data, type, true); // isReceipt = true
        if (watermark) watermark.style.display = 'block';
    } catch (e) {
        body.innerHTML = `<div class="qr-empty">Network error — please try again.</div>`;
    }
}

function renderInvoice(data, type = 'sampling', isReceipt = false) {
    const body = document.getElementById('invoice-body');
    if (!body) return;

    const titleEl = document.querySelector('#modal-invoice .modal-title');
    if (titleEl) {
        titleEl.textContent = isReceipt
            ? (type === 'production' ? 'Production Receipt' : 'Sampling Receipt')
            : (type === 'production' ? 'Production Invoice' : 'Sampling Invoice');
    }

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

    // ── RECEIPT (paid): same layout, no checkout / no payment terms ──────────
    if (isReceipt) {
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
                <span>Total Paid</span>
                <strong>$${data.total.toFixed(2)}</strong>
            </div>

            <div class="qr-meta" style="margin-top:12px;">
                ${data.quoted_at ? 'Quoted on ' + escHtmlBill(data.quoted_at) : 'Payment complete'}
            </div>
        `;
        return;
    }

    // ── PENDING INVOICE (unchanged) ──────────────────────────────────────────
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
                <span>i</span>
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
    text.textContent = 'Redirecting to checkout...';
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

// // ── Live: convert card to "Paid / VIEW RECEIPT" once payment completes ──────
// // (Previously this simply removed the card when it left billing, which is why a
// //  freshly-paid order vanished. It now stays as a paid receipt card, matching
// //  the Faculty Dashboard behavior.)
// let _billingChannelInitialized = false;
// function initBillingChannel() {
//     if (_billingChannelInitialized) return;
//     if (!window.currentUserId || !window.Echo) return;
//     _billingChannelInitialized = true;

//     window.Echo.private(`product.${window.currentUserId}`)
//         .listen('.procurement.status.updated', (e) => {
//             const card = document.querySelector(`#billing-panel .product-card[data-product-id="${e.id}"]`);
//             if (!card) return;

//             // Paid → convert the pending card into a paid receipt card in place.
//             if (e.procurement_status === 'production') {
//                 const type = card.dataset.invoiceType || 'production';
//                 card.dataset.paid = '1';

//                 // update (or create) the payment-status badge
//                 const bodyEl = card.querySelector('.product-card-body');
//                 let payBadge = card.querySelector('.product-card-badge.badge-production, .product-card-badge.badge-review');
//                 if (!payBadge && bodyEl) {
//                     payBadge = document.createElement('span');
//                     bodyEl.appendChild(payBadge);
//                 }
//                 if (payBadge) {
//                     payBadge.className = 'product-card-badge badge-production';
//                     payBadge.textContent = 'Paid';
//                 }

//                 // swap the action button to VIEW RECEIPT
//                 const wrapper = card.querySelector('.rq-wrapper');
//                 if (wrapper) {
//                     wrapper.innerHTML =
//                         `<button style="width:100%; border-top-right-radius:8px" class="rq-btn pq-btn pq-btn--billing" onclick="viewReceipt(${e.id}, '${type}')">VIEW RECEIPT</button>`;
//                 }
//                 return;
//             }

//             // Still pending payment → leave the existing card untouched.
//             if (e.procurement_status === 'billing') return;

//             // Any other status → drop it from the Billing tab (original behavior).
//             card.remove();
//         });
// }
// document.addEventListener('DOMContentLoaded', initBillingChannel);

// // ── GLOBAL EXPORTS ─── (see products-panel.js for why this is needed) ──────
// Object.assign(window, {
//     csrfTokenBill, billApiRequest, escHtmlBill, viewInvoice, viewReceipt, renderInvoice,
//     proceedInvoiceCheckout, closeInvoice, bindBillingSearch, initBillingChannel,
// });




// ── SECTION COLLAPSE / EXPAND ────────────────────────────────────────────
function toggleBillingSection(key) {
    const body = document.getElementById(`billing-grid-${key}`);
    const btn = document.getElementById(`billing-toggle-${key}`);
    if (!body || !btn) return;
    const collapsed = body.classList.toggle('collapsed');
    btn.setAttribute('aria-expanded', String(!collapsed));
    btn.classList.toggle('is-open', !collapsed);
}

function ensureBillingGrid(key) {
    const container = document.getElementById(`billing-grid-${key}`);
    if (!container) return null;
    let grid = container.querySelector('.product-grid');
    if (!grid) {
        container.innerHTML = '';
        grid = document.createElement('div');
        grid.className = 'product-grid';
        container.appendChild(grid);
    }
    return grid;
}

function refreshBillingCounts() {
    ['unpaid', 'paid'].forEach(key => {
        const container = document.getElementById(`billing-grid-${key}`);
        const countEl = document.getElementById(`billing-count-${key}`);
        if (!container || !countEl) return;

        const cards = container.querySelectorAll('.product-card').length;
        countEl.textContent = `${cards} ${cards === 1 ? 'invoice' : 'invoices'}`;

        if (cards === 0) {
            const grid = container.querySelector('.product-grid');
            if (grid) grid.remove();
            if (!container.querySelector('.billing-section-empty')) {
                const empty = document.createElement('div');
                empty.className = 'billing-section-empty';
                empty.textContent = key === 'paid'
                    ? 'No paid invoices yet.'
                    : "No unpaid invoices — you're all caught up!";
                container.appendChild(empty);
            }
        } else {
            const empty = container.querySelector('.billing-section-empty');
            if (empty) empty.remove();
        }
    });
}

function moveBillingCard(card, destKey) {
    const grid = ensureBillingGrid(destKey);
    if (grid) grid.prepend(card);
    refreshBillingCounts();
}

// ── Live: move card between Unpaid / Paid sections on status change ─────
let _billingChannelInitialized = false;
function initBillingChannel() {
    if (_billingChannelInitialized) return;
    if (!window.currentUserId || !window.Echo) return;
    _billingChannelInitialized = true;

    window.Echo.private(`product.${window.currentUserId}`)
        .listen('.procurement.status.updated', (e) => {
            const card = document.querySelector(`#billing-panel .product-card[data-product-id="${e.id}"]`);
            if (!card) return;

            if (e.procurement_status === 'production') {
                const type = card.dataset.invoiceType || 'production';
                card.dataset.paid = '1';

                const wrapper = card.querySelector('.rq-wrapper');
                if (wrapper) {
                    wrapper.innerHTML =
                        `<button style="width:100%;" class="rq-btn pq-btn pq-btn--billing" onclick="viewReceipt(${e.id}, '${type}')">VIEW RECEIPT</button>`;
                }

                moveBillingCard(card, 'paid');
                return;
            }

            if (e.procurement_status === 'billing') {
                moveBillingCard(card, 'unpaid');
                return;
            }

            card.remove();
            refreshBillingCounts();
        });
}
document.addEventListener('DOMContentLoaded', initBillingChannel);

// ── GLOBAL EXPORTS ────────────────────────────────────────────────────
Object.assign(window, {
    csrfTokenBill, billApiRequest, escHtmlBill, viewInvoice, viewReceipt, renderInvoice,
    proceedInvoiceCheckout, closeInvoice, bindBillingSearch, initBillingChannel,
    toggleBillingSection, refreshBillingCounts, moveBillingCard, ensureBillingGrid,
});