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
 * Render tracking data into the modal body — two-column layout:
 * left = order summary + overall %, right = full 7-step vertical timeline.
 * @param {object} data
 * @param {string} prefix
 */
function renderTracking(data, prefix) {
    if (!prefix) prefix = detectTrackingPrefix();

    const body = document.getElementById(prefix + '-body');
    if (!body) return;

    const currentIndex = TRACKING_STEPS.findIndex(s => s.key === data.status);
    const idx = currentIndex === -1 ? 0 : currentIndex;
    const lastIdx = TRACKING_STEPS.length - 1;
    const pct = Math.round((idx / lastIdx) * 100);
    const isDispatched = idx === lastIdx;
    const kind = (data.type === 'production') ? 'Production' : 'Sample';

    // Estimated completion — projected from real "now" reference: ~5 days per
    // remaining stage. Presentation-only estimate, clearly labelled.
    const remaining = Math.max(0, lastIdx - idx);
    const estDate = new Date(Date.now() + remaining * 5 * 86400000);
    const estStr = isDispatched
        ? 'Completed'
        : estDate.toLocaleDateString('en-US', { month: 'short', day: '2-digit', year: 'numeric' });

    // Vertical timeline (right column)
    const stepsHtml = TRACKING_STEPS.map(function (step, i) {
        const state = i < idx ? 'done' : (i === idx ? 'current' : 'upcoming');
        const dot = state === 'done'
            ? '<div class="trk-dot trk-dot-done"><svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="3"><polyline points="20 6 9 17 4 12"/></svg></div>'
            : (state === 'current'
                ? '<div class="trk-dot trk-dot-current"></div>'
                : '<div class="trk-dot trk-dot-upcoming"></div>');
        const line = i < lastIdx ? '<div class="trk-vline ' + (i < idx ? 'trk-vline-done' : '') + '"></div>' : '';
        const sub = state === 'current'
            ? '<span class="trk-step-status">In progress</span>'
            : (state === 'done' ? '<span class="trk-step-status trk-done-txt">Completed</span>' : '');
        return '' +
            '<div class="trk-step trk-step-' + state + '">' +
                '<div class="trk-rail">' + dot + line + '</div>' +
                '<div class="trk-step-body">' +
                    '<div class="trk-step-label">' + escHtmlTrack(step.label) + '</div>' +
                    sub +
                '</div>' +
            '</div>';
    }).join('');

    body.innerHTML = '' +
        '<div class="trk-grid">' +
            // ── LEFT: order summary ──
            '<div class="trk-left">' +
                '<div class="trk-kicker">' + kind + ' Tracking</div>' +
                '<h3 class="trk-title">' + escHtmlTrack(data.product.name) + '</h3>' +
                '<div class="trk-sub">' + escHtmlTrack(data.product.product_type || data.product.type || '—') +
                    ' · Qty ' + escHtmlTrack(String(data.product.quantity || '—')) + ' · Order #' + escHtmlTrack(String(data.product.id || '')) + '</div>' +

                '<div class="trk-ring-wrap">' +
                    '<div class="trk-ring" style="background:conic-gradient(#5b2fd4 ' + pct + '%, #ede9fe 0);">' +
                        '<div class="trk-ring-hole"><span class="trk-ring-pct">' + pct + '%</span><span class="trk-ring-cap">Complete</span></div>' +
                    '</div>' +
                '</div>' +

                '<div class="trk-info">' +
                    '<div class="trk-info-row"><span class="trk-info-k">Current stage</span><span class="trk-info-v">' + escHtmlTrack(TRACKING_STEPS[idx].label) + '</span></div>' +
                    '<div class="trk-info-row"><span class="trk-info-k">' + (isDispatched ? 'Status' : 'Est. completion') + '</span><span class="trk-info-v">' + estStr + '</span></div>' +
                '</div>' +
            '</div>' +

            // ── RIGHT: full pipeline ──
            '<div class="trk-right">' +
                '<div class="trk-right-head">Manufacturing Timeline</div>' +
                '<div class="trk-timeline">' + stepsHtml + '</div>' +
            '</div>' +
        '</div>';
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