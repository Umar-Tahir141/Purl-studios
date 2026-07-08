/**
 * faculty-products-panel.js
 * Place at: public/js/faculty-products-panel.js
 * Included by resources/views/facultydash.blade.php
 *
 * Filtering and pagination are handled server-side by Turbo (the filter
 * <form> and pagination <a> tags live inside the #products-panel turbo-frame,
 * so Turbo reloads just that frame automatically). This file handles the
 * client-side grid/list view toggle, the quote-builder flow, and live status
 * updates pushed over WebSockets (Laravel Reverb + Echo) instead of polling.
 */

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

// ── LIVE STATUS + LIVE CREATE VIA WEBSOCKETS ────────────────────────────────
function initFacultyProductStatusChannel() {
    if (!window.Echo) return;

    window.Echo.private('faculty-products')
        .listen('.status.updated', (e) => {
            const card = document.querySelector(`#panel-products .product-card[data-product-id="${e.id}"]`);
            if (!card || card.dataset.status === e.status) return;
            updateFacultyProductCardStatus(card, e);
        })
        .listen('.product.created', (e) => {
            handleNewFacultyProduct(e);
        })
        .listen('.procurement.status.updated', (e) => {
            const card = document.querySelector(`#panel-products .product-card[data-product-id="${e.id}"]`);
            if (!card) return;

            updateFacultyProcurementBadge(card, e);

            const wrapper = card.querySelector('.js-give-quote-wrapper');
            if (wrapper) {
                if (e.procurement_status === 'dispatched') {
                    // Just dispatched — waiting on the user to request a
                    // production quote. Button stays visible but disabled.
                    wrapper.style.display = 'flex';
                    wrapper.innerHTML = `<button type="button" class="give-quote-btn" disabled style="opacity:0.5;cursor:not-allowed;">
                        GIVE PROD QUOTE
                    </button>`;
                } else if (e.procurement_status === 'under_review') {
                    // User has now requested it — faculty can act
                    wrapper.style.display = 'flex';
                    wrapper.innerHTML = `<button type="button" class="give-quote-btn"
                        onclick="event.stopPropagation(); openGiveProductionQuote(${e.id})">GIVE PROD QUOTE</button>`;
                } else if (e.procurement_status === 'quoted') {
                    wrapper.style.display = 'none';
                }
            }

            showFacultyToast(`"${card.dataset.name}" — ${e.label}`);
        });
}

document.addEventListener('DOMContentLoaded', initFacultyProductStatusChannel);

function handleNewFacultyProduct(e) {
    // Avoid double-inserting if this tab somehow already has it
    if (document.querySelector(`#panel-products .product-card[data-product-id="${e.id}"]`)) return;

    const mainScreen = document.getElementById('faculty-products-main-screen');
    if (!mainScreen) return;

    // Clear "No products found" empty state if present
    const emptyState = mainScreen.querySelector('.empty-state');
    if (emptyState) emptyState.remove();

    // Grid may not exist yet if the list was empty
    let grid = document.getElementById('facultyProductGrid');
    if (!grid) {
        grid = document.createElement('div');
        grid.className = 'product-grid';
        grid.id = 'facultyProductGrid';
        mainScreen.appendChild(grid);
    }

    grid.insertAdjacentHTML('afterbegin', e.html);

    // Respect the faculty member's saved grid/list preference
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

// Re-apply the saved view mode every time Turbo swaps in a fresh copy of
// the products frame (filter submit / pagination / first load).
document.addEventListener('turbo:frame-load', function (event) {
    if (event.target.id !== 'products-panel') return;
    const saved = localStorage.getItem('facultyProductsViewMode') || 'grid';
    setFacultyProductView(saved);
});

// ── SCREEN SWITCHING ─────────────────────────────────────────────────────────
function showFacultyMainScreen() {
    const main = document.getElementById('faculty-products-main-screen');
    const quote = document.getElementById('quote-builder-screen');
    if (!main || !quote) {
        console.error('Missing screen wrapper divs. main:', !!main, 'quote:', !!quote);
        return;
    }
    main.style.display = 'block';
    quote.style.display = 'none';
}

function showFacultyQuoteScreen() {
    const main = document.getElementById('faculty-products-main-screen');
    const quote = document.getElementById('quote-builder-screen');
    if (!main || !quote) {
        console.error('Missing screen wrapper divs. main:', !!main, 'quote:', !!quote);
        alert('Quote builder container not found in the page — check that #quote-builder-screen exists in products.blade.php');
        return;
    }
    main.style.display = 'none';
    quote.style.display = 'block';
}

// ── GIVE QUOTE FLOW (SAMPLING QUOTE) ─────────────────────────────────────────
let _quoteItemIndex = 0;

async function openGiveQuote(productId) {
    const container = document.getElementById('quote-builder-screen');
    if (!container) {
        alert('#quote-builder-screen div is missing from the page.');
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
            container.innerHTML = `<p style="padding:40px;text-align:center;color:#ef4444;">
                Failed to load (HTTP ${res.status}). Check console for details.
            </p>`;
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
    document.getElementById('quote-builder-screen').innerHTML = '';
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
    if (container.children.length <= 1) return; // keep at least one row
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

    submitBtn.disabled = true;
    submitBtn.textContent = 'Sending…';

    try {
        const data = await facApiRequest(`/faculty/dashboard/products/${productId}/quote`, 'POST', { items });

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

// ── GIVE PRODUCTION QUOTE FLOW ────────────────────────────────────────────────
// Same screen-swap pattern as openGiveQuote() / submitQuoteForm() above,
// just pointed at the production-quote endpoints and screen partial.
async function openGiveProductionQuote(productId) {
    const container = document.getElementById('quote-builder-screen');
    if (!container) {
        alert('#quote-builder-screen div is missing from the page.');
        return;
    }

    container.innerHTML = '<p style="padding:40px;text-align:center;color:var(--text-secondary);">Loading…</p>';
    showFacultyQuoteScreen();

    try {
        const url = `/faculty/dashboard/products/${productId}/production-quote`;
        const res = await fetch(url, { headers: { 'Accept': 'text/html' } });

        if (!res.ok) {
            const text = await res.text();
            console.error(`Production quote builder fetch failed (${res.status}) for ${url}`, text);
            container.innerHTML = `<p style="padding:40px;text-align:center;color:#ef4444;">
                Failed to load (HTTP ${res.status}). Check console for details.
            </p>`;
            return;
        }

        container.innerHTML = await res.text();
        _quoteItemIndex = 0;
        addQuoteItemRow();
    } catch (err) {
        console.error('Production quote builder fetch threw:', err);
        container.innerHTML = '<p style="padding:40px;text-align:center;color:#ef4444;">Network error — check console.</p>';
    }
}

async function submitProductionQuoteForm(event) {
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

    submitBtn.disabled = true;
    submitBtn.textContent = 'Sending…';

    try {
        const data = await facApiRequest(`/faculty/dashboard/products/${productId}/production-quote`, 'POST', { items });

        if (data.success) {
            const card = document.querySelector(`#panel-products .product-card[data-product-id="${productId}"]`);
            if (card) {
                updateFacultyProcurementBadge(card, data);
                const wrapper = card.querySelector('.js-give-quote-wrapper');
                if (wrapper) wrapper.style.display = 'none';
            }
            showFacultyToast('Production quote sent!');
            closeQuoteBuilder();
        } else {
            const errors = data.errors ? Object.values(data.errors).flat().join('\n') : 'Something went wrong.';
            alert(errors);
        }
    } catch (err) {
        alert('Network error. Please try again.');
    } finally {
        submitBtn.disabled = false;
        submitBtn.textContent = 'Send Production Quote';
    }
}

// ── DISPATCH SAMPLE ──────────────────────────────────────────────────────────
async function dispatchSample(productId, btn) {
    const card = btn.closest('.product-card');

    btn.disabled = true;
    btn.textContent = 'Dispatching...';

    try {
        const data = await facApiRequest(`/faculty/dashboard/products/${productId}/dispatch`, 'PATCH');

        if (!data.success) {
            alert(data.message || 'Could not dispatch sample.');
            btn.disabled = false;
            btn.textContent = 'DISPATCH SAMPLE';
            return;
        }

        updateFacultyProcurementBadge(card, data);

        const wrapper = card.querySelector('.js-give-quote-wrapper');
        if (wrapper) {
            // Dispatched — waiting on the user to request a production quote.
            // Button stays visible but disabled until procurement_status
            // becomes 'under_review'.
            wrapper.innerHTML = `<button type="button" class="give-quote-btn" disabled style="opacity:0.5;cursor:not-allowed;">
                GIVE PROD QUOTE
            </button>`;
        }

        showFacultyToast('Sample dispatched');
    } catch (e) {
        alert('Network error — please try again.');
        btn.disabled = false;
        btn.textContent = 'DISPATCH SAMPLE';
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

// ── LIVE STATUS UPDATE (mirrors updateProductUI on the user side) ────────────
// Rebuilds badges AND swaps the action button based on the new status.
// Called both from our own AJAX responses and from the WebSocket listener
// above, so every faculty tab stays in sync.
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

    const wrapper = card.querySelector('.js-give-quote-wrapper');
    if (!wrapper) return;

    const productId = card.dataset.productId;
    const productName = (card.dataset.name || '').replace(/'/g, "\\'");

    if (data.status === 'request_quote') {
        wrapper.style.display = 'flex';
        wrapper.innerHTML = `<button type="button" class="give-quote-btn"
            onclick="event.stopPropagation(); openGiveQuote(${productId}, '${productName}')">Give Quote</button>`;
    } else if (data.status === 'sampling') {
        // 'quoted' no longer shows a button here — payment now drives the
        // sampling transition. Once in sampling, procurement_status decides
        // what faculty sees (dispatch sample, wait, or give production quote).
        const procStatus = card.dataset.procurementStatus;
        if (procStatus === 'in_process') {
            wrapper.style.display = 'flex';
            wrapper.innerHTML = `<button type="button" class="give-quote-btn"
                onclick="event.stopPropagation(); dispatchSample(${productId}, this)">DISPATCH SAMPLE</button>`;
        } else if (procStatus === 'dispatched') {
            wrapper.style.display = 'flex';
            wrapper.innerHTML = `<button type="button" class="give-quote-btn" disabled style="opacity:0.5;cursor:not-allowed;">
                GIVE PROD QUOTE
            </button>`;
        } else if (procStatus === 'under_review') {
            wrapper.style.display = 'flex';
            wrapper.innerHTML = `<button type="button" class="give-quote-btn"
                onclick="event.stopPropagation(); openGiveProductionQuote(${productId})">GIVE PROD QUOTE</button>`;
        } else {
            wrapper.style.display = 'none';
        }
    } else {
        wrapper.style.display = 'none';
    }
}

/**
 * Optional: a manual status dropdown per card, if you want faculty to be
 * able to bump status forward (e.g. quotation -> sampling -> production)
 * without going through the quote flow. Call this from a <select> onchange
 * if you add one to the card markup:
 *   <select onchange="changeFacultyProductStatus(this, PRODUCT_ID)">...</select>
 */
async function changeFacultyProductStatus(selectEl, productId) {
    const card = selectEl.closest('.product-card');
    const newStatus = selectEl.value;

    const data = await facApiRequest(`/faculty/dashboard/products/${productId}/status`, 'PATCH', { status: newStatus });

    if (data.success) {
        updateFacultyProductCardStatus(card, data);
        showFacultyToast('Status updated');
    } else {
        alert('Could not update status.');
    }
}

async function moveFacultyProductToSampling(productId) {
    const card = document.querySelector(`#panel-products .product-card[data-product-id="${productId}"]`);
    const data = await facApiRequest(`/faculty/dashboard/products/${productId}/status`, 'PATCH', { status: 'sampling' });

    if (data.success) {
        updateFacultyProductCardStatus(card, data);
        showFacultyToast('Moved to Sampling');
    } else {
        alert('Could not update status.');
    }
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

/**
 * Force the products panel back to its default (grid) state.
 * Called whenever the user navigates away from the Products tab,
 * so returning to it never shows a stale quote-builder screen.
 */
function resetFacultyProductsScreenState() {
    const main = document.getElementById('faculty-products-main-screen');
    const quote = document.getElementById('quote-builder-screen');
    if (main) main.style.display = 'block';
    if (quote) {
        quote.style.display = 'none';
        quote.innerHTML = '';
    }
}

// ── MODALS ─────────────────────────────────────────────────────────────────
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

// ── VIEW PRODUCT (read-only) ─────────────────────────────────────────────────
async function openFacultyViewProduct(productId) {
    openModal('modal-view-product');
    const body = document.getElementById('view-product-body');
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
    closeModal('modal-view-product');
}

// small local escape helper (faculty JS doesn't share products-panel.js's escHtml)
function escHtmlF(str) {
    return String(str ?? '').replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
}