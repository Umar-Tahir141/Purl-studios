/**
 * tracking.js
 * public/js/tracking.js
 * Shared by Sampling and Production tabs only.
 */

const TRACKING_STEPS = [
    { key: 'material_procurement_yarn', label: 'Material Procurement / Yarn' },
    { key: 'knitting_fabric_processing', label: 'Knitting / Fabric Processing' },
    { key: 'dyeing',                    label: 'Dyeing' },
    { key: 'cutting',                   label: 'Cutting' },
    { key: 'stitching',                 label: 'Stitching' },
    { key: 'finishing_inspection',      label: 'Finishing & QC' },
    { key: 'dispatched',                label: 'Dispatched' },
];

/**
 * Detect which panel is currently active to determine the correct prefix.
 * @returns {string} 'sampling' or 'production'
 */
function detectTrackingPrefix() {
    const activePanel = document.querySelector('.panel.active');
    if (activePanel) {
        if (activePanel.id === 'panel-sampling') return 'sampling';
        if (activePanel.id === 'panel-production') return 'production';
    }
    // Fallback: check which modal exists in DOM
    if (document.getElementById('modal-sampling')) return 'sampling';
    if (document.getElementById('modal-production')) return 'production';
    return 'production'; // ultimate fallback
}

/**
 * Open tracking modal for a product.
 * @param {number} productId
 * @param {string} prefix - 'sampling' or 'production' (auto-detected if omitted)
 */
async function viewTracking(productId, prefix) {
    if (!prefix) prefix = detectTrackingPrefix();

    openModal('modal-' + prefix);
    const body = document.getElementById(prefix + '-body');
    if (!body) {
        console.error('Tracking body not found: #' + prefix + '-body');
        return;
    }
    body.innerHTML = '<div class="qr-loading">Loading status…</div>';

    try {
        const res = await fetch('/dashboard/products/' + productId + '/tracking', {
            headers: { 'Accept': 'application/json' }
        });
        const data = await res.json();
        if (!data.success) {
            body.innerHTML = '<div class="qr-empty">Could not load status.</div>';
            return;
        }
        renderTracking(data, prefix);
    } catch (e) {
        body.innerHTML = '<div class="qr-empty">Network error — please try again.</div>';
    }
}

/**
 * Render tracking data into the modal body.
 * @param {object} data
 * @param {string} prefix
 */
function renderTracking(data, prefix) {
    if (!prefix) prefix = detectTrackingPrefix();

    const body = document.getElementById(prefix + '-body');
    if (!body) return;

    const currentIndex = TRACKING_STEPS.findIndex(s => s.key === data.status);
    const idx = currentIndex === -1 ? 0 : currentIndex;
    const pct = Math.round((idx / (TRACKING_STEPS.length - 1)) * 100);

    const stepsHtml = TRACKING_STEPS.map(function(step, i) {
        const state = i < idx ? 'done' : (i === idx ? 'current' : 'upcoming');
        const circle = state === 'done'
            ? '<div class="tl-circle tl-done">✓</div>'
            : '<div class="tl-circle ' + (state === 'current' ? 'tl-current' : 'tl-upcoming') + '">' + (i + 1) + '</div>';
        const connector = i < TRACKING_STEPS.length - 1
            ? '<div class="tl-line ' + (i < idx ? 'tl-line-done' : '') + '"></div>'
            : '';
        return '' +
            '<div class="tl-step">' +
                circle +
                '<div class="tl-label ' + state + '">' + escHtmlTrack(step.label) + '</div>' +
            '</div>' +
            connector;
    }).join('');

    body.innerHTML = '' +
        '<div class="qr-header">' +
            '<div class="qr-header-icon">' +
                '<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#7c3aed" stroke-width="2"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/></svg>' +
            '</div>' +
            '<div>' +
                '<h3>' + escHtmlTrack(data.product.name) + '</h3>' +
                '<p>' + escHtmlTrack(data.product.type || '—') + ' · Qty ' + escHtmlTrack(String(data.product.quantity || '—')) + '</p>' +
            '</div>' +
        '</div>' +

        '<div class="tl-progress-track"><div class="tl-progress-fill" style="width:' + pct + '%;"></div></div>' +

        '<div class="tl-timeline">' + stepsHtml + '</div>' +

        '<div class="qr-meta" style="margin-top:18px;">Current stage: <strong>' + escHtmlTrack(TRACKING_STEPS[idx].label) + '</strong></div>';
}

/**
 * Close tracking modal.
 * @param {string} prefix - 'sampling' or 'production' (auto-detected if omitted)
 */
function closeTracking(prefix) {
    if (!prefix) prefix = detectTrackingPrefix();
    closeModal('modal-' + prefix);
}

function escHtmlTrack(str) {
    return String(str || '').replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
}