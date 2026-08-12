/**
 * admin-billing.js
 * resources/js/admindashboard-js/admin-billing.js
 *
 * Same shape as faculty-billing.js — cards are server-rendered by
 * AdminBillingController::index(), this file only handles the invoice
 * modal, client-side search/filtering, and live updates over Echo.
 */

/* ═══════════════════════════════════════════════════════════
   ADMIN BILLING PANEL
   ═══════════════════════════════════════════════════════════ */

function loadAdminBilling() {
    if (window._adminBillingLoaded) return;
    window._adminBillingLoaded = true;

    const frame = document.getElementById('billing-panel');
    if (!frame) return;

    if (frame.querySelector('.product-grid, .billing-grid, .invoice-card')) {
        return;
    }

    const baseUrl = frame.dataset.baseUrl || '/admin/billing';
    frame.src = baseUrl;
}
window.loadAdminBilling = loadAdminBilling;

function escHtmlAdBill(str) {
    return String(str ?? '').replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
}

// ── VIEW INVOICE MODAL ────────────────────────────────────────────────────
async function viewAdminInvoice(productId, type) {
    openModal('modal-ab-invoice');
    const body = document.getElementById('ab-invoice-body');
    const watermark = document.getElementById('ab-invoice-watermark');
    const title = document.getElementById('ab-invoice-title');
    if (!body) return;

    if (watermark) watermark.style.display = 'none';
    if (title) title.textContent = 'Loading…';
    body.innerHTML = '<div class="qr-loading">Loading invoice…</div>';

    try {
        const res = await fetch(`/admin/billing/invoice/${productId}?type=${type}`, { headers: { 'Accept': 'application/json' } });
        const data = await res.json();

        if (!data.success) {
            body.innerHTML = `<div class="qr-empty">${escHtmlAdBill(data.message || 'Invoice not found.')}</div>`;
            return;
        }

        title.textContent = type === 'production' ? 'Production Invoice' : 'Sampling Invoice';
        renderAdminInvoice(data);

        if (watermark) {
            watermark.style.display = data.paid ? 'block' : 'none';
        }
    } catch (e) {
        body.innerHTML = '<div class="qr-empty">Network error — please try again.</div>';
    }
}

function renderAdminInvoice(data) {
    const body = document.getElementById('ab-invoice-body');
    if (!body) return;

    const rows = data.items.map((item, i) => `
        <tr>
            <td class="qr-idx">${i + 1}</td>
            <td>
                <div class="qr-item-label">${escHtmlAdBill(item.label)}</div>
                <div class="qr-item-asset">${escHtmlAdBill(item.asset_name)}</div>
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
                <h3>${escHtmlAdBill(data.product.name)}</h3>
                <p>${escHtmlAdBill(data.product.type ?? '—')} · Qty ${escHtmlAdBill(String(data.product.quantity ?? '—'))}</p>
                <p style="margin-top:2px;">${escHtmlAdBill(data.product.owner)} · ${escHtmlAdBill(data.product.owner_email)}</p>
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

        <div class="qr-meta" style="margin-top:12px;">Quoted on ${escHtmlAdBill(data.quoted_at ?? '—')}</div>
    `;
}

function closeAdminInvoice() {
    closeModal('modal-ab-invoice');
}
window.viewAdminInvoice = viewAdminInvoice;
window.closeAdminInvoice = closeAdminInvoice;

// ── SEARCH + FILTER PILLS (client-side over rendered cards) ────────────────
let _abActiveStatus = '';
let _abActiveType = '';

function applyAdminBillingFilters() {
    const search = document.getElementById('abBillingSearch');
    const q = (search?.value || '').trim().toLowerCase();
    const grid = document.getElementById('abBillingGrid');
    const noResults = document.getElementById('abNoResults');
    if (!grid) return;

    let visibleCount = 0;

    grid.querySelectorAll('.product-card').forEach(card => {
        const name = (card.dataset.name || '').toLowerCase();
        const id = String(card.dataset.productId || '');
        const type = card.dataset.invoiceType || '';
        const paid = card.dataset.paid || '0';
        const owner = (card.querySelector('.product-card-owner')?.textContent || '').toLowerCase();

        const matchesSearch = !q || name.includes(q) || id === q || id.includes(q) || owner.includes(q);
        const matchesStatus = !_abActiveStatus || paid === _abActiveStatus;
        const matchesType = !_abActiveType || type === _abActiveType;

        const visible = matchesSearch && matchesStatus && matchesType;
        card.style.display = visible ? '' : 'none';
        if (visible) visibleCount++;
    });

    if (noResults) noResults.style.display = visibleCount === 0 ? 'block' : 'none';
}

function bindAdminBillingSearch() {
    const input = document.getElementById('abBillingSearch');
    if (input && !input.dataset.bound) {
        input.dataset.bound = '1';
        input.addEventListener('input', applyAdminBillingFilters);
    }

    document.querySelectorAll('#billing-panel [data-ab-filter]').forEach(btn => {
        if (btn.dataset.bound) return;
        btn.dataset.bound = '1';
        btn.addEventListener('click', () => {
            const filterKey = btn.dataset.abFilter;
            document.querySelectorAll(`#billing-panel [data-ab-filter="${filterKey}"]`).forEach(b => b.classList.remove('active'));
            btn.classList.add('active');

            if (filterKey === 'status') _abActiveStatus = btn.dataset.abValue;
            if (filterKey === 'type') _abActiveType = btn.dataset.abValue;

            applyAdminBillingFilters();
        });
    });
}

document.addEventListener('turbo:frame-load', (e) => {
    if (e.target.id === 'billing-panel') {
        _abActiveStatus = '';
        _abActiveType = '';
        bindAdminBillingSearch();
    }
});

// ── LIVE: new production quote / procurement status changes ────────────────
function initAdminBillingLiveUpdates() {
    if (!window.Echo) return;

    window.Echo.private('faculty-products')
        .listen('.production.quote.created', (e) => {
            const grid = document.getElementById('abBillingGrid');
            const emptyState = document.querySelector('#billing-panel .empty-state');
            if (emptyState) emptyState.remove();

            if (!grid) {
                const panel = document.getElementById('billing-panel');
                if (!panel) return;
                const newGrid = document.createElement('div');
                newGrid.className = 'product-grid';
                newGrid.id = 'abBillingGrid';
                panel.appendChild(newGrid);
            }

            fetch(`/admin/billing/card/${e.id}?type=production`, {
                headers: { 'Accept': 'text/html', 'X-Requested-With': 'XMLHttpRequest' }
            })
            .then(res => res.text())
            .then(html => {
                const targetGrid = document.getElementById('abBillingGrid');
                if (!targetGrid) return;
                const existing = targetGrid.querySelector(`.product-card[data-product-id="${e.id}"]`);
                if (existing) existing.outerHTML = html;
                else targetGrid.insertAdjacentHTML('afterbegin', html);
                applyAdminBillingFilters();
            })
            .catch(err => console.error('Failed to load admin billing card:', err));
        })
        .listen('.procurement.status.updated', (e) => {
            const card = document.querySelector(`#billing-panel .product-card[data-product-id="${e.id}"]`);
            if (!card) return;

            const isPaid = e.procurement_status === 'production';
            card.dataset.paid = isPaid ? '1' : '0';
            card.dataset.procurementStatus = e.procurement_status;

            card.querySelectorAll('.product-card-badge').forEach(badge => {
                if (badge.title === 'Procurement status') {
                    badge.textContent = e.label;
                    badge.className = `product-card-badge ${e.class}`;
                }
            });

            const ribbon = card.querySelector('.ab-pay-ribbon');
            if (ribbon) {
                ribbon.textContent = isPaid ? 'Paid' : 'Pending Payment';
                ribbon.className = `ab-pay-ribbon ${isPaid ? 'ab-pay-ribbon--paid' : 'ab-pay-ribbon--pending'}`;
            }

            applyAdminBillingFilters();
        })
        .listen('.production.status.updated', (e) => {
            const card = document.querySelector(`#billing-panel .product-card[data-product-id="${e.id}"][data-invoice-type="production"]`);
            if (!card) return;
            card.querySelectorAll('.product-card-badge').forEach(badge => {
                if (badge.title && badge.title.includes('tracking stage')) {
                    badge.textContent = e.label;
                    badge.className = `product-card-badge ${e.class}`;
                }
            });
        });

    // NOTE: a matching listener for sampling-track updates (the sampling
    // counterpart of ProductProductionStatusUpdated) can be added the same
    // way once its broadcastAs()/channel are confirmed — it isn't among the
    // event classes shared so far. Until then, the sampling track badge
    // refreshes on the invoice's next full card re-render (e.g. after a
    // production quote is created, or on tab reload).
}
document.addEventListener('DOMContentLoaded', initAdminBillingLiveUpdates);