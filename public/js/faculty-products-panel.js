/**
 * faculty-products-panel.js
 * Products tab only. Shared modal/utility infrastructure (quote-builder
 * modal, view-product modal, toast, generic open/close modal helpers) also
 * lives here since it's the first script loaded and other tab-specific
 * files (faculty-sampling-panel.js, faculty-production-panel.js) depend on it.
 */

/* ═══════════════════════════════════════════════════════════
   FACULTY PRODUCTS PANEL
   Loads products via Turbo Frame with search/filter support
   ═══════════════════════════════════════════════════════════ */

let _facultyProductsLoaded = false;

function loadFacultyProducts() {
    if (_facultyProductsLoaded) return;
    _facultyProductsLoaded = true;

    const frame = document.getElementById('products-panel');
    if (!frame) return;

    // If frame already has content (not just loader), don't reload
    if (frame.querySelector('.products-grid, .products-table, .products-list')) {
        return;
    }

    const baseUrl = frame.dataset.baseUrl || '/faculty/dashboard/products';
    frame.src = baseUrl;
}

function resetFacultyProductsScreenState() {
    _facultyProductsLoaded = false;
}

// Expose for inline onclick handlers
window.loadFacultyProducts = loadFacultyProducts;
window.resetFacultyProductsScreenState = resetFacultyProductsScreenState;



// ── CSRF / API HELPER ────────────────────────────────────────────────────────
function csrfTokenF() {
    return document.querySelector('meta[name="csrf-token"]')?.content ?? '';
}

async function facApiRequest(url, method = 'POST', body = null) {
    const opts = {
        method,
        headers: { 'X-CSRF-TOKEN': csrfTokenF(), 'Accept': 'application/json' },
    };
    if (body) {
        opts.headers['Content-Type'] = 'application/json';
        opts.body = JSON.stringify(body);
    }
    const res = await fetch(url, opts);
    return res.json();
}

// ── LIVE STATUS + LIVE CREATE — PRODUCTS TAB ONLY ────────────────────────────
// Products-tab card's button only ever depends on `status` + `procurement_status`
// (it always just navigates to another tab), so sampling_status/production_status
// broadcasts are irrelevant here and are handled instead by
// faculty-sampling-panel.js / faculty-production-panel.js.
function initFacultyProductStatusChannel() {
    if (!window.Echo) return;

    window.Echo.private('faculty-products')
        .listen('.status.updated', (e) => {
            const card = document.querySelector(`#panel-products .product-card[data-product-id="${e.id}"]`);
            if (!card || card.dataset.status === e.status) return;
            updateFacultyProductCardStatus(card, e);
            showFacultyToast(`"${card.dataset.name}" — ${e.label}`);
        })
        .listen('.product.created', (e) => {
            handleNewFacultyProduct(e);
        })
        .listen('.procurement.status.updated', (e) => {
            const card = document.querySelector(`#panel-products .product-card[data-product-id="${e.id}"]`);
            if (!card) return;

            card.dataset.procurementStatus = e.procurement_status;
            updateFacultyProcurementBadge(card, e);
            renderFacultyActionWrapper(card);

            showFacultyToast(`"${card.dataset.name}" — ${e.label}`);
        })
        .listen('.shipping.address.updated', (e) => {
            const card = document.querySelector(`#panel-products .product-card[data-product-id="${e.id}"]`);

            if (card) {
                card.dataset.shippingAddress = JSON.stringify(e.shipping_address);
                card.dataset.samplingPaymentStatus = e.sampling_payment_status;
            }

            const modalBody = document.getElementById('view-product-body');
            const modal = document.getElementById('modal-view-product');

            if (modal && modal.style.display !== 'none' && modalBody) {
                const currentProductId = modalBody.dataset.currentProductId;
                if (currentProductId === String(e.id)) {
                    refreshFacultyProductView(e.id);
                    showFacultyToast('Shipping address received');
                }
            }
        });
}

document.addEventListener('DOMContentLoaded', initFacultyProductStatusChannel);

// ── PRODUCTS-TAB "GO TO TAB" NAVIGATION ─────────────────────────────────────
const FAC_PROC_TAB_MAP = {
    billing: 'billing',
    sampling: 'sampling',
    production: 'production',
};
const FAC_PROC_LABEL_MAP = {
    billing: 'IN BILLING',
    sampling: 'IN SAMPLING',
    production: 'IN PRODUCTION',
};

function goToFacultyTab(productId, procStatus) {
    const tabKey = FAC_PROC_TAB_MAP[procStatus] || 'sampling';
    const tabBtn = document.querySelector(`.nav-item[data-tab="${tabKey}"]`);
    if (!tabBtn) return;

    tabBtn.click();

    const frameMap = {
        billing: 'billing-panel',
        sampling: 'sampling-panel',
        production: 'production-panel',
    };
    const frameId = frameMap[tabKey];
    const frame = document.getElementById(frameId);

    let attempts = 0;
    const maxAttempts = 50;

    const tryHighlight = () => {
        attempts++;

        const activePanel = document.querySelector('.panel.active');
        if (!activePanel || activePanel.id !== 'panel-' + tabKey) {
            if (attempts < maxAttempts) setTimeout(tryHighlight, 100);
            return;
        }

        const card = activePanel.querySelector(`.product-card[data-product-id="${productId}"]`);
        if (card) {
            card.scrollIntoView({ behavior: 'smooth', block: 'center' });
            card.style.boxShadow = '0 0 0 3px var(--purple-main)';
            setTimeout(() => { card.style.boxShadow = ''; }, 1600);
            return;
        }

        if (attempts < maxAttempts) setTimeout(tryHighlight, 100);
    };

    tryHighlight();

    if (frame) {
        const onLoad = (e) => {
            if (e.target.id !== frameId) return;
            frame.removeEventListener('turbo:frame-load', onLoad);
            tryHighlight();
        };
        frame.addEventListener('turbo:frame-load', onLoad);
    }
}

function renderFacultyActionWrapper(card) {
    const wrapper = card.querySelector('.js-give-quote-wrapper');
    if (!wrapper) return;

    const status = card.dataset.status;
    const procStatus = card.dataset.procurementStatus;
    const productId = card.dataset.productId;
    const productName = (card.dataset.name || '').replace(/'/g, "\\'");

    if (status === 'request_quote') {
        wrapper.style.display = 'flex';
        wrapper.innerHTML = `<button type="button" class="rq-btn rq-btn--request_quote" onclick="event.stopPropagation(); openGiveQuote(${productId}, '${productName}')">Give Quote</button>`;
        return;
    }

    if (['quoted', 'sampling', 'production'].includes(status) && FAC_PROC_LABEL_MAP[procStatus]) {
        wrapper.style.display = 'flex';
        wrapper.innerHTML = `<button type="button" class="rq-btn rq-btn--sampling"
            onclick="event.stopPropagation(); goToFacultyTab(${productId}, '${procStatus}')">
            ${FAC_PROC_LABEL_MAP[procStatus]}
        </button>`;
        return;
    }

    wrapper.style.display = 'none';
}

function handleNewFacultyProduct(e) {
    if (document.querySelector(`#panel-products .product-card[data-product-id="${e.id}"]`)) return;

    const mainScreen = document.getElementById('faculty-products-main-screen');
    if (!mainScreen) return;

    const emptyState = mainScreen.querySelector('.empty-state');
    if (emptyState) emptyState.remove();

    let grid = document.getElementById('facultyProductGrid');
    if (!grid) {
        grid = document.createElement('div');
        grid.className = 'product-grid';
        grid.id = 'facultyProductGrid';
        mainScreen.appendChild(grid);
    }

    grid.insertAdjacentHTML('afterbegin', e.html);

    const saved = localStorage.getItem('facultyProductsViewMode') || 'grid';
    grid.classList.toggle('list-view', saved === 'list');

    showFacultyToast('New product submitted');
}

// ── GRID / LIST VIEW ─────────────────────────────────────────────────────────
function setFacultyProductView(mode) {
    document.querySelectorAll('#panel-products .product-grid').forEach(grid => {
        grid.classList.toggle('list-view', mode === 'list');
    });
    document.querySelectorAll('#panel-products .view-btn').forEach(btn => {
        btn.classList.toggle('active', btn.dataset.view === mode);
    });
    localStorage.setItem('facultyProductsViewMode', mode);
}

document.addEventListener('DOMContentLoaded', () => {
    const saved = localStorage.getItem('facultyProductsViewMode') || 'grid';
    setFacultyProductView(saved);
});

document.addEventListener('turbo:frame-load', function (event) {
    if (event.target.id !== 'products-panel') return;
    const saved = localStorage.getItem('facultyProductsViewMode') || 'grid';
    setFacultyProductView(saved);
});

// ── QUOTE BUILDER MODAL (shared infra — used by Products tab's "Give Quote"
//   and, via faculty-sampling-panel.js, Sampling tab's "Give Prod Quote") ────
function showFacultyMainScreen() {
    closeModal('modal-quote-builder');
}

function showFacultyQuoteScreen() {
    openModal('modal-quote-builder');
}

let _quoteItemIndex = 0;

async function openGiveQuote(productId) {
    const container = document.getElementById('quote-builder-modal-body');
    if (!container) {
        alert('#quote-builder-modal-body div is missing from the page.');
        return;
    }

    container.innerHTML = '<p style="padding:40px;text-align:center;color:var(--text-secondary);">Loading…</p>';
    showFacultyQuoteScreen();

    try {
        const url = `/faculty/dashboard/products/${productId}/quote`;
        const res = await fetch(url, { headers: { 'Accept': 'text/html' } });

        if (!res.ok) {
            const text = await res.text();
            console.error(`Quote builder fetch failed (${res.status}) for ${url}`, text);
            container.innerHTML = `<p style="padding:40px;text-align:center;color:#ef4444;">Failed to load (HTTP ${res.status}). Check console for details.</p>`;
            return;
        }

        container.innerHTML = await res.text();
        _quoteItemIndex = 0;
        addQuoteItemRow();
    } catch (err) {
        console.error('Quote builder fetch threw:', err);
        container.innerHTML = '<p style="padding:40px;text-align:center;color:#ef4444;">Network error — check console.</p>';
    }
}

function closeQuoteBuilder() {
    showFacultyMainScreen();
    const container = document.getElementById('quote-builder-modal-body');
    if (container) container.innerHTML = '';
}

function addQuoteItemRow() {
    const container = document.getElementById('quote-items-container');
    if (!container) return;

    const idx = _quoteItemIndex++;
    const rowNumber = container.children.length + 1;

    const row = document.createElement('div');
    row.className = 'quote-item-row';
    row.dataset.rowIndex = idx;
    row.innerHTML = `
        <div class="quote-item-index">${rowNumber}</div>
        <div class="quote-item-field">
            <label>Quote Label</label>
            <input type="text" class="qi-label" placeholder="e.g. Fabric &amp; Trims" required>
        </div>
        <div class="quote-item-field">
            <label>Asset Name</label>
            <input type="text" class="qi-asset" placeholder="e.g. Cotton Jersey 220gsm" required>
        </div>
        <div class="quote-item-field price-field">
            <label>Price</label>
            <input type="number" class="qi-price" min="0" step="0.01" placeholder="0.00" required>
        </div>
        <button type="button" class="quote-item-remove" onclick="removeQuoteItemRow(this)" title="Remove">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
        </button>
    `;
    container.appendChild(row);

    row.querySelector('.qi-price').addEventListener('input', updateQuoteTotal);
    updateQuoteTotal();
}

function removeQuoteItemRow(btn) {
    const container = document.getElementById('quote-items-container');
    if (container.children.length <= 1) return;
    btn.closest('.quote-item-row').remove();
    renumberQuoteItemRows();
    updateQuoteTotal();
}

function renumberQuoteItemRows() {
    document.querySelectorAll('#quote-items-container .quote-item-row').forEach((row, i) => {
        const badge = row.querySelector('.quote-item-index');
        if (badge) badge.textContent = i + 1;
    });
}

function updateQuoteTotal() {
    const prices = document.querySelectorAll('#quote-items-container .qi-price');
    let total = 0;
    prices.forEach(input => total += parseFloat(input.value) || 0);

    const display = document.getElementById('quote-total-display');
    if (display) display.textContent = `$${total.toFixed(2)}`;
}

async function submitQuoteForm(event) {
    event.preventDefault();

    const form = document.getElementById('quote-form');
    const productId = form.dataset.productId;
    const submitBtn = document.getElementById('quote-submit-btn');

    const rows = document.querySelectorAll('#quote-items-container .quote-item-row');
    const items = [];
    let valid = true;

    rows.forEach(row => {
        const label = row.querySelector('.qi-label').value.trim();
        const asset = row.querySelector('.qi-asset').value.trim();
        const price = row.querySelector('.qi-price').value;

        if (!label || !asset || price === '') {
            valid = false;
            return;
        }
        items.push({ label, asset_name: asset, price: parseFloat(price) });
    });

    if (!valid || items.length === 0) {
        alert('Please fill in all quote item fields.');
        return;
    }

    const estCostInput = document.getElementById('quote-est-cost');
    const estCostVal = estCostInput && estCostInput.value !== '' ? parseFloat(estCostInput.value) : null;

    submitBtn.disabled = true;
    submitBtn.textContent = 'Sending…';

    try {
        const data = await facApiRequest(`/faculty/dashboard/products/${productId}/quote`, 'POST', {
            items,
            est_prod_cost_per_piece: estCostVal,
        });

        if (data.success) {
            const card = document.querySelector(`#panel-products .product-card[data-product-id="${productId}"]`);
            if (card) updateFacultyProductCardStatus(card, data);
            showFacultyToast('Quote sent!');
            closeQuoteBuilder();
        } else {
            const errors = data.errors ? Object.values(data.errors).flat().join('\n') : 'Something went wrong.';
            alert(errors);
        }
    } catch (err) {
        alert('Network error. Please try again.');
    } finally {
        submitBtn.disabled = false;
        submitBtn.textContent = 'Send Quote';
    }
}

// ── PROCUREMENT BADGE SYNC ────────────────────────────────────────────────────
function updateFacultyProcurementBadge(card, data) {
    card.dataset.procurementStatus = data.procurement_status;

    ['.js-procurement-badge--card', '.js-procurement-badge--list'].forEach(sel => {
        const badge = card.querySelector(sel);
        if (badge) {
            badge.textContent = data.label;
            badge.className = `product-card-badge ${sel.slice(1)} ${data.class ?? ''}`.trim();
        }
    });
}

// ── LIVE STATUS UPDATE ───────────────────────────────────────────────────────
function updateFacultyProductCardStatus(card, data) {
    card.dataset.status = data.status;

    const listBadge = card.querySelector('.js-status-badge--list');
    if (listBadge) {
        listBadge.textContent = data.label;
        listBadge.className = `product-card-badge js-status-badge js-status-badge--list ${data.class}`;
    }

    const cardBadge = card.querySelector('.js-status-badge--card');
    if (cardBadge) {
        cardBadge.textContent = data.label;
        cardBadge.className = `product-card-badge js-status-badge js-status-badge--card ${data.class}`;
    }

    renderFacultyActionWrapper(card);
}

// ── TOAST ──────────────────────────────────────────────────────────────────
function showFacultyToast(msg) {
    let t = document.getElementById('fac-toast');
    if (!t) {
        t = document.createElement('div');
        t.id = 'fac-toast';
        t.style.cssText = 'position:fixed;bottom:28px;left:50%;transform:translateX(-50%);background:#1e1b4b;color:#fff;padding:10px 22px;border-radius:24px;font-size:13px;font-weight:500;z-index:9999;transition:opacity .3s;pointer-events:none;';
        document.body.appendChild(t);
    }
    t.textContent = msg;
    t.style.opacity = '1';
    clearTimeout(t._timer);
    t._timer = setTimeout(() => { t.style.opacity = '0'; }, 2800);
}

function resetFacultyProductsScreenState() {
    closeModal('modal-quote-builder');
}

// ── MODALS (global helpers, used by every tab) ───────────────────────────────
function openModal(id) {
    const el = document.getElementById(id);
    if (el) el.style.display = 'flex';
}
function closeModal(id) {
    const el = document.getElementById(id);
    if (el) el.style.display = 'none';
}

document.addEventListener('click', e => {
    if (e.target.classList.contains('modal-overlay')) {
        e.target.style.display = 'none';
    }
});

// ── DOWNLOAD ───────────────────────────────────────────────────────────────
function downloadFacultyProduct(productId) {
    window.location.href = `/faculty/dashboard/products/${productId}/download`;
}

// ── VIEW PRODUCT (read-only, used by every tab's card actions) ──────────────
async function openFacultyViewProduct(productId) {
    openModal('modal-view-product');
    const body = document.getElementById('view-product-body');

    body.dataset.currentProductId = productId;

    body.innerHTML = `<div class="qr-loading">Loading product details…</div>`;

    try {
        const res = await fetch(`/faculty/dashboard/products/${productId}/view`, {
            headers: { 'Accept': 'application/json' }
        });
        const data = await res.json();

        if (!data.success) {
            body.innerHTML = `<div class="qr-empty">Could not load product.</div>`;
            return;
        }
        renderFacultyProductView(data.product);
    } catch (e) {
        body.innerHTML = `<div class="qr-empty">Network error — please try again.</div>`;
    }
}

async function refreshFacultyProductView(productId) {
    const body = document.getElementById('view-product-body');
    body.innerHTML = `<div class="qr-loading">Updating shipping details…</div>`;

    try {
        const res = await fetch(`/faculty/dashboard/products/${productId}/view`, {
            headers: { 'Accept': 'application/json' }
        });
        const data = await res.json();

        if (data.success) {
            renderFacultyProductView(data.product);
        }
    } catch (e) {
        console.error('Failed to refresh product view:', e);
    }
}

function renderFacultyProductView(p) {
    const body = document.getElementById('view-product-body');

    let mediaHtml;
    if (p.source_type === 'upload' && p.is_image && p.file_url) {
        mediaHtml = `<img src="${p.file_url}" alt="${escHtmlF(p.name)}">`;
    } else if (p.source_type === 'upload' && p.is_pdf) {
        mediaHtml = `<div class="vp-pdf">
            <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="#9ca3af" stroke-width="1.5"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/></svg>
            <span>${escHtmlF(p.file_name || 'PDF File')}</span></div>`;
    } else {
        mediaHtml = `<div class="vp-pdf">
            <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="#a78bfa" stroke-width="1.5"><path d="M12 20h9"/><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"/></svg>
            <span>Tech Pack</span></div>`;
    }

    let shippingHtml = '';

    if (p.sampling_payment_status === 'paid' && p.shipping_address && Object.keys(p.shipping_address).length > 0) {
        const addr = p.shipping_address;
        const addressLines = [
            addr.name,
            addr.line1,
            addr.line2,
            [addr.city, addr.state, addr.postal_code].filter(Boolean).join(', '),
            addr.country,
        ].filter(Boolean);

        shippingHtml = `
            <div class="vp-shipping" style="margin-bottom:14px; padding-top:14px; border-top:1px dashed var(--border); animation: fadeIn .3s ease;">
                <label style="display:flex; align-items:center; gap:6px; font-size:11px; font-weight:700; text-transform:uppercase; letter-spacing:.4px; color:var(--text-secondary); margin-bottom:4px;">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#7c3aed" stroke-width="2">
                        <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/>
                        <circle cx="12" cy="10" r="3"/>
                    </svg>
                    Shipping Address
                    <span class="product-card-badge badge-production" style="margin-left:4px; font-size:9px;">PAID</span>
                </label>
                <div class="vp-value" style="margin-top:6px; line-height:1.6; font-size:13px; color:var(--text-primary);">
                    ${addressLines.map(line => `<div>${escHtmlF(line)}</div>`).join('')}
                </div>
            </div>`;
    } else if (p.sampling_payment_status === 'paid') {
        shippingHtml = `
            <div class="vp-shipping" style="margin-bottom:14px; padding-top:14px; border-top:1px dashed var(--border);">
                <label style="display:flex; align-items:center; gap:6px; font-size:11px; font-weight:700; text-transform:uppercase; letter-spacing:.4px; color:var(--text-secondary); margin-bottom:4px;">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#7c3aed" stroke-width="2">
                        <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/>
                        <circle cx="12" cy="10" r="3"/>
                    </svg>
                    Shipping Address
                </label>
                <div class="vp-value" style="margin-top:6px; color:var(--text-secondary); font-style:italic; font-size:13px;">
                    Processing payment details…
                </div>
            </div>`;
    }

    body.innerHTML = `
        <div class="vp-media">${mediaHtml}</div>
        <div class="vp-grid">
            <div><label>Product Name</label><div class="vp-value">${escHtmlF(p.name)}</div></div>
            <div><label>Type</label><div class="vp-value">${escHtmlF(p.product_type ?? '—')}</div></div>
            <div><label>Gender</label><div class="vp-value">${escHtmlF(p.gender ?? '—')}</div></div>
            <div><label>Quantity</label><div class="vp-value">${escHtmlF(String(p.quantity ?? '—'))}</div></div>
            <div><label>Status</label><div class="vp-value"><span class="product-card-badge ${p.status_class}">${escHtmlF(p.status_label)}</span></div></div>
            <div><label>Submitted</label><div class="vp-value">${escHtmlF(p.created_at ?? '—')}</div></div>
        </div>
        <div class="vp-desc">
            <label>Description</label>
            <div class="vp-value">${p.description ? escHtmlF(p.description) : '<em>No description provided.</em>'}</div>
        </div>
        ${shippingHtml}
        <div class="vp-owner">
            <label>Submitted by</label>
            <div class="vp-value">${escHtmlF(p.owner_name)} · ${escHtmlF(p.owner_email)}</div>
        </div>
        ${p.file_url ? `<div style="margin-top:16px;text-align:right;">
            <button type="button" class="btn-primary" onclick="downloadFacultyProduct(${p.id})">Download File</button>
        </div>` : ''}
    `;
}

function closeFacultyViewProduct() {
    const body = document.getElementById('view-product-body');
    if (body) {
        delete body.dataset.currentProductId;
    }
    closeModal('modal-view-product');
}

function escHtmlF(str) {
    return String(str ?? '').replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
}