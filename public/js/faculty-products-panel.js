/**
 * faculty-products-panel.js
 * Place at: public/js/faculty-products-panel.js
 * Included by resources/views/facultydash.blade.php
 *
 * Filtering and pagination are handled server-side by Turbo (the filter
 * <form> and pagination <a> tags live inside the #products-panel turbo-frame,
 * so Turbo reloads just that frame automatically). This file only handles
 * the client-side grid/list view toggle, mirroring products-panel.js.
 */

function setFacultyProductView(mode) {
    document.querySelectorAll('#panel-products .product-grid').forEach(grid => {
        grid.classList.toggle('list-view', mode === 'list');
    });
    document.querySelectorAll('#panel-products .view-btn').forEach(btn => {
        btn.classList.toggle('active', btn.dataset.view === mode);
    });
    localStorage.setItem('facultyProductsViewMode', mode);
}

// Re-apply the saved view mode every time Turbo swaps in a fresh copy of
// the products frame (filter submit / pagination / first load).
document.addEventListener('turbo:frame-load', function (event) {
    if (event.target.id !== 'products-panel') return;
    const saved = localStorage.getItem('facultyProductsViewMode') || 'grid';
    setFacultyProductView(saved);
});

// QUOTATION LOGIC ADDED
/**
 * faculty-products-panel.js
 * Place at: public/js/faculty-products-panel.js
 */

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


// ── GIVE QUOTE FLOW ───────────────────────────────────────────────────────────
let _quoteItemIndex = 0;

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

// ── LIVE STATUS UPDATE (mirrors updateProductUI on the user side) ────────────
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

    const giveQuoteWrapper = card.querySelector('.js-give-quote-wrapper');
    if (giveQuoteWrapper) {
        giveQuoteWrapper.style.display = data.status === 'request_quote' ? 'flex' : 'none';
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



