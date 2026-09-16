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

    // A 500 / 419 / 502 comes back as an HTML error page, and res.json() then
    // throws a SyntaxError that the callers report as "Network error" - which
    // hides what actually went wrong. Parse defensively and keep the status.
    const raw = await res.text();
    let data;
    try {
        data = raw ? JSON.parse(raw) : {};
    } catch (e) {
        data = {
            success: false,
            message: res.status === 419
                ? 'Your session expired. Please refresh the page and try again.'
                : `The server returned an error (${res.status}). Please try again.`,
        };
    }

    if (typeof data.success === 'undefined') data.success = res.ok;
    data.httpStatus = res.status;
    return data;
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
    if (isReceipt) { renderReceiptModal(data, type); return; }
    renderInvoiceModal(data, type);
}
/* __BILLING_MODAL_IMPL__ */

// Best-effort lookups that reuse data already on the page (no new API calls).
function billBilledToName() {
    return window.currentUserName || window.currentUserFirstName || 'You';
}
function billThumbFor(productId) {
    const img = document.querySelector(`#billing-panel .product-card[data-product-id="${productId}"] .bill-thumb img`);
    return img ? img.getAttribute('src') : '';
}
function billInvoiceNo(id) { return 'PS-' + String(id).padStart(5, '0'); }
function billReceiptNo(id) { return 'PR-' + String(id); }
function billDateOnly(str) {
    // data.quoted_at looks like "Aug 28, 2026 at 03:30 PM" → keep the date part.
    if (!str) return '—';
    return String(str).split(' at ')[0];
}
/* __BILLING_MODAL_IMPL_2__ */

const SHARE_SVG = '<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="18" cy="5" r="3"/><circle cx="6" cy="12" r="3"/><circle cx="18" cy="19" r="3"/><line x1="8.6" y1="13.5" x2="15.4" y2="17.5"/><line x1="15.4" y1="6.5" x2="8.6" y2="10.5"/></svg>';

function renderInvoiceModal(data, type) {
    const body = document.getElementById('invoice-body');
    const rows = data.items.map(item => `
        <tr>
            <td class="ivx-item">
                <div class="ivx-item-label">${escHtmlBill(item.label)}</div>
                <div class="ivx-item-sub">${escHtmlBill(item.asset_name)}</div>
            </td>
            <td class="ivx-num ivx-amount">$${item.price.toFixed(2)}</td>
        </tr>`).join('');

    const estCostHtml = (type === 'sampling' && data.est_prod_cost_per_piece != null)
        ? `<div class="ivx-estcost">Est. production cost / piece: <strong>$${data.est_prod_cost_per_piece.toFixed(2)} × ${data.product.quantity} = $${data.est_prod_cost_total.toFixed(2)}</strong><span>Estimated only — the real production cost is confirmed with the production quote.</span></div>`
        : '';

    const now = new Date().toLocaleString('en-US', { month:'short', day:'numeric', year:'numeric', hour:'2-digit', minute:'2-digit' });
    const invNo = billInvoiceNo(data.product.id);

    let html = `
      <div class="ivx-head">
        <div class="ivx-brand">
          <span class="ivx-logo">Purl Studios.</span>
          <div class="ivx-doc"><span class="ivx-doc-title">INVOICE</span><span class="ivx-doc-no">${invNo}</span></div>
        </div>
        <button type="button" class="ivx-close" onclick="closeInvoice()">✕</button>
      </div>
      <div class="ivx-content">
        <div class="ivx-meta-row">
          <div><div class="ivx-meta-k">Billed To</div><div class="ivx-meta-v">${escHtmlBill(billBilledToName())}</div><div class="ivx-meta-sub">Order #${data.product.id}</div></div>
          <div><div class="ivx-meta-k">Issue Date</div><div class="ivx-meta-v">${escHtmlBill(billDateOnly(data.quoted_at))}</div><div class="ivx-meta-sub">Terms: Net 30</div></div>
          <div class="ivx-meta-right"><div class="ivx-meta-k">Status</div><span class="ivx-status-due">● Due</span></div>
        </div>`;
    /* __IVX_INVOICE_CONT__ */
    html += `
        <table class="ivx-table">
          <thead><tr><th>Product</th><th class="ivx-num">Amount</th></tr></thead>
          <tbody>${rows}</tbody>
        </table>
        <div class="ivx-totals">
          <div class="ivx-total-line"><span>Subtotal (${escHtmlBill(String(data.product.quantity ?? '—'))} units)</span><span>$${data.total.toFixed(2)}</span></div>
          <div class="ivx-total-line"><span>Tax (0%)</span><span>$0.00</span></div>
          <div class="ivx-total-due"><span>Total Due</span><strong>$${data.total.toFixed(2)}</strong></div>
        </div>
        ${estCostHtml}
        
        <button type="button" class="ivx-checkout" id="inv-proceed-btn">
          <span id="inv-proceed-text">🛒 Proceed to Checkout</span>
          <span id="inv-proceed-spinner" class="btn-spinner" style="display:none;"></span>
        </button>
        <div class="ivx-foot">Invoice generated on ${now} · Payment via Stripe</div>
      </div>`;
    body.innerHTML = html;
    const btn = document.getElementById('inv-proceed-btn');
    if (btn) btn.addEventListener('click', () => proceedInvoiceCheckout(data.product.id, data.total));
}
/* __BILLING_MODAL_IMPL_3__ */

let _lastReceipt = null;

function renderReceiptModal(data, type) {
    const body = document.getElementById('invoice-body');
    const title = type === 'production' ? 'Production Receipt' : 'Sampling Receipt';
    const recNo = billReceiptNo(data.product.id);
    const dateStr = billDateOnly(data.quoted_at);
    const thumb = billThumbFor(data.product.id);
    const qty = String(data.product.quantity ?? '—');
    _lastReceipt = { data, type, title, recNo, dateStr, thumb, qty };

    const thumbHtml = thumb
        ? `<img src="${thumb}" alt="${escHtmlBill(data.product.name)}">`
        : '<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#a78bfa" stroke-width="1.5"><path d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>';

    const rows = data.items.map(item => `
        <tr>
          <td class="rcpt-item"><div class="rcpt-item-label">${escHtmlBill(item.label)}</div><div class="rcpt-item-sub">${escHtmlBill(item.asset_name)}</div></td>
          <td class="rcpt-num">${escHtmlBill(qty)}</td>
          <td class="rcpt-num rcpt-amount">$${item.price.toFixed(2)}</td>
        </tr>`).join('');

    let html = `
      <div class="rcpt-head">
        <div><h3 class="rcpt-title">${title}</h3><p class="rcpt-sub">Receipt #${recNo}</p></div>
        <button type="button" class="rcpt-close" onclick="closeInvoice()">✕</button>
      </div>
      <div class="rcpt-content">
        <div class="rcpt-product">
          <div class="rcpt-thumb">${thumbHtml}</div>
          <div><div class="rcpt-pname">${escHtmlBill(data.product.name)}</div>
          <div class="rcpt-pmeta">${escHtmlBill(data.product.type ?? '—')} · Qty ${escHtmlBill(qty)} · Order #${data.product.id}</div></div>
        </div>
        <div class="rcpt-meta-grid">
          <div><div class="rcpt-k">Issued</div><div class="rcpt-v">${escHtmlBill(dateStr)}</div></div>
          <div><div class="rcpt-k">Paid On</div><div class="rcpt-v">${escHtmlBill(dateStr)}</div></div>
          <div><div class="rcpt-k">Payment Method</div><div class="rcpt-v">Paid via Stripe</div></div>
          <div><div class="rcpt-k">Billed To</div><div class="rcpt-v">${escHtmlBill(billBilledToName())}</div></div>
        </div>`;
    /* __RCPT_CONT__ */
    html += `
        <table class="rcpt-table">
          <thead><tr><th>Item</th><th class="rcpt-num">Qty</th><th class="rcpt-num">Amount</th></tr></thead>
          <tbody>${rows}</tbody>
        </table>
        <div class="rcpt-totals">
          <div class="rcpt-total-line"><span>Subtotal</span><span>$${data.total.toFixed(2)}</span></div>
          <div class="rcpt-total-line"><span>Tax (0%)</span><span>$0.00</span></div>
        </div>
        <div class="rcpt-total-paid"><span>Total Paid</span><strong>$${data.total.toFixed(2)}</strong></div>
        <div class="rcpt-actions">
          <button type="button" class="rcpt-btn-pdf" onclick="openReceiptPrint(true)">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
            Download PDF
          </button>
          <button type="button" class="rcpt-btn-print" onclick="openReceiptPrint(false)">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 6 2 18 2 18 9"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect x="6" y="14" width="12" height="8"/></svg>
            Print
          </button>
        </div>
        <div class="rcpt-foot">Questions about this receipt? <span class="rcpt-support">Contact support</span></div>
      </div>`;
    body.innerHTML = html;
}
/* __BILLING_MODAL_IMPL_4__ */

async function shareInvoice(productId, total, invNo) {
    const summary = `Purl Studios Invoice ${invNo} — Total Due $${Number(total).toFixed(2)}`;
    const shareUrl = window.location.origin + '/dashboard/billing';
    try {
        if (navigator.share) {
            await navigator.share({ title: 'Purl Studios Invoice ' + invNo, text: summary, url: shareUrl });
            return;
        }
    } catch (e) { /* user cancelled — fall through */ if (e && e.name === 'AbortError') return; }
    try {
        await navigator.clipboard.writeText(summary + ' — ' + shareUrl);
        if (typeof showToast === 'function') showToast('Invoice details copied to clipboard');
    } catch (e) {
        if (typeof showToast === 'function') showToast('Could not share invoice');
    }
}

function openReceiptPrint(asPdf) {
    const r = _lastReceipt;
    if (!r) return;
    const d = r.data;
    const rows = d.items.map(item => `
        <tr><td class="i">${escHtmlBill(item.label)}<span>${escHtmlBill(item.asset_name)}</span></td>
        <td class="n">${escHtmlBill(r.qty)}</td><td class="n">$${item.price.toFixed(2)}</td></tr>`).join('');
    const win = window.open('', '_blank', 'width=760,height=900');
    if (!win) { if (typeof showToast === 'function') showToast('Please allow pop-ups to download the receipt'); return; }
    win.document.write(receiptPrintHtml(r, d, rows));
    win.document.close();
    win.focus();
    // Give the window a tick to lay out, then invoke the print/save dialog.
    setTimeout(() => { win.print(); }, 350);
}

function receiptPrintHtml(r, d, rows) {
    const thumb = r.thumb ? `<img src="${r.thumb}" alt="">` : '';
    return `<!DOCTYPE html><html><head><meta charset="utf-8"><title>${r.title} ${r.recNo}</title>
    <style>
      *{box-sizing:border-box;margin:0;padding:0;font-family:-apple-system,'Segoe UI',Inter,Arial,sans-serif;}
      body{padding:40px;color:#1f2430;background:#fff;}
      .wrap{max-width:600px;margin:0 auto;}
      .brand{font-size:22px;font-weight:800;color:#5b2fd4;letter-spacing:-.5px;margin-bottom:2px;}
      h1{font-size:22px;font-weight:800;margin-top:14px;}
      .sub{color:#9ca3af;font-size:13px;margin-bottom:20px;}
      .prod{display:flex;gap:14px;align-items:center;background:#f7f6fb;border-radius:12px;padding:14px;margin-bottom:22px;}
      .prod img{width:52px;height:52px;border-radius:10px;object-fit:cover;}
      .prod b{font-size:15px;} .prod span{display:block;color:#6b7280;font-size:12px;margin-top:3px;}
      .grid{display:grid;grid-template-columns:1fr 1fr;gap:16px 24px;margin-bottom:22px;}
      .k{font-size:10px;letter-spacing:.06em;text-transform:uppercase;color:#9ca3af;margin-bottom:3px;}
      .v{font-size:14px;font-weight:600;}
      table{width:100%;border-collapse:collapse;margin-bottom:16px;}
      th{text-align:left;font-size:10px;letter-spacing:.06em;text-transform:uppercase;color:#9ca3af;border-bottom:1px solid #eee;padding:0 0 8px;}
      th.n,td.n{text-align:right;} td{padding:12px 0;border-bottom:1px solid #f2f2f4;font-size:14px;vertical-align:top;}
      td.i span{display:block;color:#9ca3af;font-size:12px;margin-top:2px;}
      .tl{display:flex;justify-content:space-between;font-size:14px;color:#6b7280;padding:6px 0;}
      .paid{display:flex;justify-content:space-between;align-items:center;background:#ede9fe;border-radius:12px;padding:16px 18px;margin-top:10px;}
      .paid strong{color:#5b2fd4;font-size:24px;} .paid span{font-weight:600;}
      .foot{text-align:center;color:#9ca3af;font-size:12px;margin-top:26px;}
    </style></head><body><div class="wrap">
      <div class="brand">Purl Studios.</div>
      <h1>${r.title}</h1><div class="sub">Receipt #${r.recNo}</div>
      <div class="prod">${thumb}<div><b>${escHtmlBill(d.product.name)}</b><span>${escHtmlBill(d.product.type ?? '—')} · Qty ${escHtmlBill(r.qty)} · Order #${d.product.id}</span></div></div>
      <div class="grid">
        <div><div class="k">Issued</div><div class="v">${escHtmlBill(r.dateStr)}</div></div>
        <div><div class="k">Paid On</div><div class="v">${escHtmlBill(r.dateStr)}</div></div>
        <div><div class="k">Payment Method</div><div class="v">Paid via Stripe</div></div>
        <div><div class="k">Billed To</div><div class="v">${escHtmlBill(billBilledToName())}</div></div>
      </div>
      <table><thead><tr><th>Item</th><th class="n">Qty</th><th class="n">Amount</th></tr></thead><tbody>${rows}</tbody></table>
      <div class="tl"><span>Subtotal</span><span>$${d.total.toFixed(2)}</span></div>
      <div class="tl"><span>Tax (0%)</span><span>$0.00</span></div>
      <div class="paid"><span>Total Paid</span><strong>$${d.total.toFixed(2)}</strong></div>
      <div class="foot">Purl Studios · Thank you for your business.</div>
    </div></body></html>`;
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




/* ══════════════════════════════════════════════════════════════════════════
   VIEW SWITCHER — grid (cards) ⇄ list (table rows)
   ─────────────────────────────────────────────────────────────────────────
   Both views are rendered server-side from the same products; the switch
   only changes which one is visible. The choice is remembered per device.
   ══════════════════════════════════════════════════════════════════════════ */
const BILLING_VIEW_KEY = 'purl.billing.view';

function billingStoredView() {
    try {
        const v = localStorage.getItem(BILLING_VIEW_KEY);
        return (v === 'list' || v === 'grid') ? v : 'grid';
    } catch (e) { return 'grid'; }
}

function setBillingView(view, persist = true) {
    const mode = view === 'list' ? 'list' : 'grid';
    const panel = document.getElementById('billing-panel');
    if (panel) panel.setAttribute('data-billing-view', mode);

    document.querySelectorAll('#billingViewSwitch .billing-viewbtn').forEach(btn => {
        const on = btn.dataset.view === mode;
        btn.classList.toggle('is-active', on);
        btn.setAttribute('aria-pressed', on ? 'true' : 'false');
    });

    if (persist) {
        try { localStorage.setItem(BILLING_VIEW_KEY, mode); } catch (e) { /* storage blocked */ }
    }
}

function bindBillingViewSwitch() {
    const wrap = document.getElementById('billingViewSwitch');
    if (!wrap || wrap.dataset.bound) {
        // Still re-apply the stored view — a turbo re-render resets the markup
        // back to the server default.
        setBillingView(billingStoredView(), false);
        return;
    }
    wrap.dataset.bound = '1';
    wrap.querySelectorAll('.billing-viewbtn').forEach(btn => {
        btn.addEventListener('click', () => setBillingView(btn.dataset.view));
    });
    setBillingView(billingStoredView(), false);
}

document.addEventListener('DOMContentLoaded', bindBillingViewSwitch);
document.addEventListener('turbo:frame-load', (e) => {
    if (e.target.id !== 'billing-panel') return;
    bindBillingViewSwitch();
});

// ── SECTION COLLAPSE / EXPAND ────────────────────────────────────────────
function toggleBillingSection(key) {
    const body = document.getElementById(`billing-grid-${key}`);
    const btn = document.getElementById(`billing-toggle-${key}`);
    if (!body || !btn) return;
    const collapsed = body.classList.toggle('collapsed');
    btn.setAttribute('aria-expanded', String(!collapsed));
    btn.classList.toggle('is-open', !collapsed);
}

/**
 * Return (creating if needed) the card container for one section + one view.
 * @param {string} key  'unpaid' | 'paid'
 * @param {string} view 'grid' | 'list'
 * @returns {HTMLElement|null}
 */
function ensureBillingGrid(key, view = 'list') {
    const container = document.getElementById(`billing-grid-${key}`);
    if (!container) return null;
    const mode = view === 'grid' ? 'grid' : 'list';

    let viewEl = container.querySelector(`.billing-view[data-view="${mode}"]`);
    if (!viewEl) {
        viewEl = document.createElement('div');
        viewEl.className = `billing-view billing-view-${mode}`;
        viewEl.dataset.view = mode;

        if (mode === 'list') {
            // Recreate the table header so a section that was empty still aligns.
            const head = document.createElement('div');
            head.className = 'billing-table-head';
            head.setAttribute('aria-hidden', 'true');
            head.innerHTML =
                '<span class="bill-cell bill-cell-check"></span>' +
                '<span class="bill-cell bill-cell-product">Product</span>' +
                '<span class="bill-cell bill-cell-number">Product Number</span>' +
                '<span class="bill-cell bill-cell-qty">Qty</span>' +
                '<span class="bill-cell bill-cell-date">Date</span>' +
                '<span class="bill-cell bill-cell-amount">Total Amount</span>' +
                '<span class="bill-cell bill-cell-invoice">Invoice</span>';
            viewEl.appendChild(head);
        }

        const grid = document.createElement('div');
        grid.className = mode === 'grid' ? 'product-grid billing-cards' : 'product-grid billing-table';
        viewEl.appendChild(grid);

        // Grid view first so the DOM order matches the Blade template.
        if (mode === 'grid') container.prepend(viewEl);
        else container.appendChild(viewEl);
    }

    let grid = viewEl.querySelector('.product-grid');
    if (!grid) {
        grid = document.createElement('div');
        grid.className = mode === 'grid' ? 'product-grid billing-cards' : 'product-grid billing-table';
        viewEl.appendChild(grid);
    }
    return grid;
}

function refreshBillingCounts() {
    ['unpaid', 'paid'].forEach(key => {
        const container = document.getElementById(`billing-grid-${key}`);
        const countEl = document.getElementById(`billing-count-${key}`);
        if (!container || !countEl) return;

        // Count ONE view only — every product is rendered in both the grid and
        // the list, so counting all `.product-card` would double it.
        const listView = container.querySelector('.billing-view[data-view="list"]');
        const gridView = container.querySelector('.billing-view[data-view="grid"]');
        const cards = (listView || gridView || container).querySelectorAll('.product-card').length;
        countEl.textContent = `${cards} ${cards === 1 ? 'invoice' : 'invoices'}`;

        if (cards === 0) {
            container.querySelectorAll('.billing-view').forEach(v => v.remove());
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

/**
 * Move a card into a destination section, keeping it in its own view.
 * @param {HTMLElement} card
 * @param {string} destKey 'unpaid' | 'paid'
 */
function moveBillingCard(card, destKey) {
    const view = card.dataset.view === 'grid' ? 'grid' : 'list';
    const grid = ensureBillingGrid(destKey, view);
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
            // A product exists twice in the DOM — once as a grid card, once as
            // a list row — so every copy has to be updated.
            const cards = document.querySelectorAll(`#billing-panel .product-card[data-product-id="${e.id}"]`);
            if (!cards.length) return;

            cards.forEach(card => {
                const isGrid = card.dataset.view === 'grid';

                if (e.procurement_status === 'production') {
                    const type = card.dataset.invoiceType || 'production';
                    card.dataset.paid = '1';

                    const wrapper = card.querySelector('.rq-wrapper');
                    if (wrapper) {
                        wrapper.innerHTML = isGrid
                            ? `<button style="width:100%;" class="rq-btn pq-btn pq-btn--billing" onclick="viewReceipt(${e.id}, '${type}')">VIEW RECEIPT</button>`
                            : `<button type="button" class="bill-invoice-pill is-paid" onclick="viewReceipt(${e.id}, '${type}')">Invoice Paid</button>`;
                    }

                    moveBillingCard(card, 'paid');
                    return;
                }

                if (e.procurement_status === 'billing') {
                    moveBillingCard(card, 'unpaid');
                    return;
                }

                card.remove();
            });

            refreshBillingCounts();
        });
}
document.addEventListener('DOMContentLoaded', initBillingChannel);

// ── GLOBAL EXPORTS ────────────────────────────────────────────────────
Object.assign(window, {
    csrfTokenBill, billApiRequest, escHtmlBill, viewInvoice, viewReceipt, renderInvoice,
    renderInvoiceModal, renderReceiptModal, shareInvoice, openReceiptPrint,
    proceedInvoiceCheckout, closeInvoice, bindBillingSearch, initBillingChannel,
    toggleBillingSection, refreshBillingCounts, moveBillingCard, ensureBillingGrid,
    setBillingView, bindBillingViewSwitch, billingStoredView,
});