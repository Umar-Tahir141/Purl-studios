/**
 * faculty-sampling-panel.js
 * Sampling tab: live status updates + "Give Production Quote" flow.
 * Depends on shared helpers from faculty-products-panel.js:
 *   facApiRequest, showFacultyToast, openModal/closeModal, showFacultyQuoteScreen,
 *   showFacultyMainScreen, addQuoteItemRow, updateQuoteTotal, closeQuoteBuilder,
 *   _quoteItemIndex.
 * Depends on openFacultyStatusModal from faculty-tracking.js.
 */

/* ═══════════════════════════════════════════════════════════
   FACULTY SAMPLING PANEL
   Loads sampling products via Turbo Frame
   ═══════════════════════════════════════════════════════════ */

let _facultySamplingLoaded = false;

function loadFacultySampling() {
    if (_facultySamplingLoaded) return;
    _facultySamplingLoaded = true;

    const frame = document.getElementById('sampling-panel');
    if (!frame) return;

    if (frame.querySelector('.sampling-grid, .sampling-list, .product-card')) {
        return;
    }

    const baseUrl = frame.dataset.baseUrl || '/faculty/dashboard/sampling';
    frame.src = baseUrl;
}

window.loadFacultySampling = loadFacultySampling;


function renderSamplingCardButton(card) {
    const wrapper = card.querySelector('.js-give-quote-wrapper');
    if (!wrapper) return;

    const productId = card.dataset.productId;
    const samplingStatus = card.dataset.samplingStatus;
    const prodQuoteStatus = card.dataset.productionQuoteStatus;

    if (samplingStatus !== 'dispatched') {
        wrapper.innerHTML = `<button type="button" class="give-quote-btn"
            onclick="event.stopPropagation(); openFacultyStatusModal(${productId}, 'sampling', this.closest('.product-card').dataset.samplingStatus)">
            UPDATE STATUS
        </button>`;
    } else if (prodQuoteStatus === 'under_review') {
        wrapper.innerHTML = `<button type="button" class="give-quote-btn"
            onclick="event.stopPropagation(); openGiveProductionQuote(${productId})">
            GIVE PROD QUOTE
        </button>`;
    } else if (prodQuoteStatus === 'quoted') {
        wrapper.innerHTML = `<button type="button" class="give-quote-btn" disabled>QUOTED</button>`;
    } else {
        wrapper.innerHTML = `<button type="button" class="give-quote-btn" disabled>AWAITING PROD QUOTE</button>`;
    }
}

function initFacultySamplingChannel() {
    if (!window.Echo) return;

    window.Echo.private('faculty-products')
        .listen('.sampling.status.updated', (e) => {
            const card = document.querySelector(`#sampling-panel .product-card[data-product-id="${e.id}"]`);
            if (!card) return;

            card.dataset.samplingStatus = e.sampling_status;
            if (e.production_quote_status) {
                card.dataset.productionQuoteStatus = e.production_quote_status;
            }

            const badge = card.querySelector('.js-sampling-badge');
            if (badge) {
                badge.textContent = e.label;
                badge.className = `product-card-badge js-sampling-badge ${e.class ?? ''}`.trim();
            }

            renderSamplingCardButton(card);
            showFacultyToast(`"${card.dataset.name}" — ${e.label}`);
        })
        .listen('.procurement.status.updated', (e) => {
            // Once procurement_status leaves 'sampling' (moves to billing after
            // the prod quote is submitted), the card no longer belongs on this tab.
            if (e.procurement_status === 'sampling') return;
            const card = document.querySelector(`#sampling-panel .product-card[data-product-id="${e.id}"]`);
            if (card) card.remove();
        });
}
document.addEventListener('DOMContentLoaded', initFacultySamplingChannel);

// ── GIVE PRODUCTION QUOTE FLOW ────────────────────────────────────────────────
async function openGiveProductionQuote(productId) {
    const container = document.getElementById('quote-builder-modal-body');
    if (!container) {
        alert('#quote-builder-modal-body div is missing from the page.');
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
            container.innerHTML = `<p style="padding:40px;text-align:center;color:#ef4444;">Failed to load (HTTP ${res.status}). Check console for details.</p>`;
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
            // Product moves off this tab (procurement_status → billing) —
            // the .procurement.status.updated listener above will also catch
            // this, but removing here avoids a visible flash of the old state.
            const card = document.querySelector(`#sampling-panel .product-card[data-product-id="${productId}"]`);
            if (card) card.remove();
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

// ── SEARCH ────────────────────────────────────────────────────────────────
document.addEventListener('turbo:frame-load', (e) => {
    if (e.target.id !== 'sampling-panel') return;
    bindFacultySamplingSearch();
});
document.addEventListener('DOMContentLoaded', bindFacultySamplingSearch);

function bindFacultySamplingSearch() {
    const input = document.getElementById('facSamplingSearch');
    if (!input || input.dataset.bound) return;
    input.dataset.bound = '1';
    input.addEventListener('input', () => {
        const q = input.value.trim().toLowerCase();
        document.querySelectorAll('#sampling-panel .product-card').forEach(card => {
            const name = (card.dataset.name || '').toLowerCase();
            const id = String(card.dataset.productId || '');
            card.style.display = (!q || name.includes(q) || id === q || id.includes(q)) ? '' : 'none';
        });
    });
}