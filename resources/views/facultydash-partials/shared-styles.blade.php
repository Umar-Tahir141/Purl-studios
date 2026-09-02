{{-- resources/views/facultydash-partials/shared-styles.blade.php --}}
<style>
/* ═══════════════════════════════════════════════════════════════════
   FACULTY SHARED STYLES — All tabs: Products, Billing, Sampling,
   Production Quoting, Production
   ═══════════════════════════════════════════════════════════════════ */

/* ── Grid System ── */
.product-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
    gap: 16px;
    padding: 16px 0;
}

/* ── Base Card ── */
.product-card {
    background: #fff;
    border: 1px solid var(--border);
    border-radius: 20px;
    overflow: hidden;
    position: relative;
    transition: box-shadow .18s, transform .15s;
    display: flex;
    flex-direction: column;
    cursor: pointer;
    padding: 14px;
}
.product-card:hover {
    box-shadow: 0 10px 26px rgba(92, 47, 212, 0.14);
    transform: translateY(-3px);
}

/* ── Card Image ── */
.product-card-img {
    width: 100%;
    aspect-ratio: 1;
    background: #fff;
    border-radius: 14px;
    padding: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
    flex-shrink: 0;
    margin-bottom: 10px;
}
.product-card-img img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    border-radius: 10px;
}
.pdf-thumb, .techpack-thumb {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 6px;
    color: var(--text-secondary);
    font-size: 11px;
    font-weight: 500;
}

/* ── Card Body ── */
.product-card-body {
    padding: 14px 2px 0;
    flex: 1;
    display: flex;
    flex-direction: column;
}
.product-card-topid {
    font-size: 12px;
    font-weight: 600;
    color: var(--text-light, #9ca3af);
    margin-bottom: 10px;
}
.product-card-name {
    font-size: 14px;
    font-weight: 700;
    margin-bottom: 4px;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    color: var(--text-primary);
}
.product-card-category-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
    flex-wrap: wrap;
    margin-bottom: 4px;
}
.product-card-category {
    font-size: 14px;
    font-weight: 800;
    letter-spacing: .3px;
    text-transform: uppercase;
    color: var(--text-primary, #111827);
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}
.product-card-subname {
    font-size: 13px;
    color: var(--text-secondary, #6b7280);
    margin-bottom: 14px;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}
/* Product NAME is the headline on faculty cards (not the product type) */
.product-card-category-row .product-card-name {
    flex: 1;
    min-width: 0;
    margin-bottom: 0;
    font-weight: 800;
}
.product-card-type {
    font-size: 11px;
    color: var(--text-secondary);
    margin-bottom: 4px;
}
.product-card-id {
    font-size: 11px;
    color: var(--text-light);
}
.product-card-owner {
    font-size: 11px;
    color: var(--purple-main);
    font-weight: 600;
    margin-bottom: 8px;
}

/* ── Badges ── */
.product-card-badge {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    width: fit-content;
    font-size: 10.5px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: .4px;
    background: none !important;
    border: none !important;
    padding: 0 !important;
    border-radius: 0 !important;
    margin-right: 10px;
    margin-bottom: 4px;
    white-space: nowrap;
}
.product-card-badge::before {
    content: '';
    width: 6px;
    height: 6px;
    border-radius: 50%;
    background: currentColor;
    flex-shrink: 0;
}
.badge-pending { color: #6b7280; }
.badge-review { color: #92400e; }
.badge-quoted { color: #1d4ed8; }
.badge-sampling { color: #92400e; }
.badge-production { color: #166534; }
.badge-quoting { color: #1d4ed8; }

/* ── RQ Buttons (new outline-pill design) ── */
.give-quote-wrapper,
.js-give-quote-wrapper {
    border-top: 1px solid var(--border);
    display: flex;
    justify-content: center;
    padding: 10px 12px;
    margin-top: auto;
}

.rq-btn {
    position: relative !important;
    overflow: hidden !important;
    isolation: isolate !important;
    border: 1.5px solid var(--rq-color, var(--purple-main, #7c3aed)) !important;
    border-radius: 999px !important;
    background: transparent !important;
    background-image: none !important;
    box-shadow: none !important;
    color: var(--rq-color, var(--purple-main, #7c3aed));
    height: 48px;
    width: 100% !important;
    justify-content: center;
    letter-spacing: .6px;
    text-transform: uppercase;
    font-size: 13px;
    font-weight: 700;
    transition: color .4s ease, transform .15s ease;
}

.rq-btn::before {
    content: '';
    position: absolute;
    left: 50%;
    bottom: -60px;
    width: 200px;
    height: 100px;
    margin-left: -100px;
    background: var(--rq-color, var(--purple-main, #7c3aed));
    border-radius: 50%;
    transform: scale(0.35);
    transition: transform .5s cubic-bezier(0.65, 0, 0.35, 1);
    z-index: -1;
}

.rq-btn:not(.disabled):hover {
    color: #fff;
    transform: translateY(-1px);
}

.rq-btn:not(.disabled):hover::before {
    transform: scale(5);
}

.rq-btn.disabled {
    filter: grayscale(.25) brightness(.95);
    opacity: .38;
    cursor: not-allowed;
    pointer-events: none;
}

/* Status color variants */
.rq-btn--pending { --rq-color: #f59e0b; }
.rq-btn--request_quote { --rq-color: #f59e0b; }
.rq-btn--quoted { --rq-color: #4f46e5; }
.rq-btn--sampling { --rq-color: #16a34a; }
.rq-btn--production { --rq-color: #0f766e; }

/* ── Toolbar ── */
.toolbar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 12px;
    margin-bottom: 16px;
    flex-wrap: wrap;
}

.search-bar {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 8px 12px;
    border: 1px solid var(--border);
    border-radius: 8px;
    background: #fff;
    flex: 1;
    min-width: 200px;
}

.search-bar input {
    flex: 1;
    border: none;
    outline: none;
    font-size: 13px;
    color: var(--text-primary);
}

.search-bar input::placeholder {
    color: var(--text-light);
}

/* ── Empty State ── */
.empty-state {
    text-align: center;
    padding: 48px 24px;
}

.empty-state h4 {
    font-size: 16px;
    font-weight: 600;
    color: var(--text-secondary);
    margin: 0;
}

/* ── Pagination ── */
.fac-pagination {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    margin-top: 22px;
    flex-wrap: wrap;
}

.fac-page-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 34px;
    height: 34px;
    padding: 0 10px;
    border-radius: 8px;
    border: 1px solid var(--border);
    background: var(--card);
    color: var(--text-secondary);
    font-size: 13px;
    font-weight: 500;
    text-decoration: none;
    transition: background .15s, color .15s;
}

.fac-page-btn:hover:not(.disabled):not(.active) {
    background: var(--purple-pale);
    color: var(--purple-main);
}

.fac-page-btn.active {
    background: var(--purple-main);
    color: #fff;
    border-color: var(--purple-main);
}

.fac-page-btn.disabled {
    opacity: .4;
    cursor: default;
}

/* ── Modal Styles ── */
.modal-overlay {
    position: fixed;
    inset: 0;
    background: rgba(0, 0, 0, 0.45);
    z-index: 500;
    display: flex;
    align-items: start;
    justify-content: center;
    padding: 16px;
}

.modal-card {
    background: var(--card);
    border-radius: 16px;
    padding: 28px;
    width: 100%;
    max-width: 440px;
    box-shadow: 0 8px 40px rgba(0, 0, 0, 0.18);
    animation: modalIn .2s ease;
}

.modal-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    margin-bottom: 20px;
}

.modal-close {
    background: none;
    border: none;
    font-size: 24px;
    color: var(--text-secondary);
    cursor: pointer;
    padding: 0;
    width: 24px;
    height: 24px;
}

.modal-close:hover {
    color: var(--text-primary);
}

@keyframes modalIn {
    from {
        transform: translateY(10px);
        opacity: 0;
    }
    to {
        transform: none;
        opacity: 1;
    }
}

/* ── View Product Modal ── */
.vp-modal-title {
    font-size: 18px;
    font-weight: 700;
    margin-bottom: 16px;
}

.vp-modal-body {
    max-height: 60vh;
    overflow-y: auto;
}

.vp-field {
    margin-bottom: 16px;
}

.vp-field-label {
    font-size: 12px;
    font-weight: 600;
    color: var(--text-light);
    text-transform: uppercase;
    margin-bottom: 6px;
}

.vp-field-value {
    font-size: 14px;
    color: var(--text-primary);
}

/* ── Restored originals (were previously stranded outside the style tag) ── */
.toolbar { align-items: center; margin-bottom: 18px; }
.search-bar { border-radius: 10px; background: var(--card); }
.search-bar input { background: none; width: 100%; }

.modal-overlay { align-items: center; }
.modal-card { max-width: 520px; position: relative; }
.modal-close {
    font-size: 20px;
    width: 30px;
    height: 30px;
    border-radius: 8px;
    line-height: 1;
}
.modal-close:hover { background: var(--bg); }
.modal-box {
    background: var(--card);
    border-radius: 16px;
    padding: 28px;
    width: 100%;
    max-width: 440px;
    box-shadow: 0 8px 40px rgba(0,0,0,0.18);
    animation: modalIn .2s ease;
}
#modal-quote-builder .modal-box { max-width: 680px; }
.modal-title { font-size: 18px; font-weight: 700; margin-bottom: 16px; }

@media print {
    #fac-invoice-watermark { display: block; }
}

/* ── Invoice / Quote Styles ── */
.qr-loading, .qr-empty {
    text-align: center;
    padding: 40px 10px;
    color: var(--text-secondary);
    font-size: 13px;
}
.qr-header {
    display: flex;
    align-items: center;
    gap: 14px;
    margin-bottom: 18px;
    padding-bottom: 16px;
    border-bottom: 1px dashed var(--border);
}
.qr-header-icon {
    width: 44px;
    height: 44px;
    border-radius: 12px;
    background: var(--purple-pale);
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}
.qr-header h3 {
    font-size: 16px;
    font-weight: 700;
    margin: 0 0 3px;
}
.qr-header p {
    font-size: 12px;
    color: var(--text-secondary);
    margin: 0;
}
.qr-table {
    width: 100%;
    border-collapse: collapse;
    margin-bottom: 14px;
}
.qr-table thead th {
    text-align: left;
    font-size: 10px;
    text-transform: uppercase;
    letter-spacing: .5px;
    color: var(--text-light);
    padding-bottom: 8px;
    border-bottom: 1px solid var(--border);
}
.qr-table td {
    padding: 10px 0;
    border-bottom: 1px dashed var(--border);
    vertical-align: top;
    font-size: 13px;
}
.qr-idx {
    color: var(--text-light);
    width: 24px;
}
.qr-item-label {
    font-weight: 600;
}
.qr-item-asset {
    font-size: 11px;
    color: var(--text-secondary);
    margin-top: 2px;
}
.qr-price {
    text-align: right;
    font-weight: 600;
    white-space: nowrap;
}
.qr-total-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    background: var(--purple-pale);
    border-radius: 10px;
    padding: 12px 16px;
    margin-bottom: 10px;
}
.qr-total-row span {
    font-size: 13px;
    color: var(--text-secondary);
}
.qr-total-row strong {
    font-size: 18px;
    color: var(--purple-main);
}
.qr-meta {
    text-align: center;
    font-size: 11px;
    color: var(--text-light);
}

/* ── PAID Watermark ── */
#fac-invoice-watermark {
    position: absolute;
    top: 45%;
    left: 50%;
    transform: translate(-50%, -50%) rotate(-25deg);
    font-size: 56px;
    font-weight: 900;
    color: rgba(22, 163, 74, 0.18);
    pointer-events: none;
    z-index: 5;
    letter-spacing: 4px;
    user-select: none;
    border: 4px solid rgba(22, 163, 74, 0.12);
    padding: 12px 32px;
    border-radius: 8px;
}

/* ── Empty State ── */
.empty-state {
    text-align: center;
    padding: 60px 20px;
    color: var(--text-secondary);
}
.empty-state h4 {
    font-size: 16px;
    font-weight: 600;
    margin-bottom: 8px;
    color: var(--text-primary);
}
.empty-state p {
    font-size: 13px;
    color: var(--text-light);
}

/* ── Responsive ── */
@media (max-width: 600px) {
    .product-grid {
        grid-template-columns: repeat(2, 1fr);
        gap: 10px;
    }
    .modal-card {
        padding: 20px;
        margin: 8px;
    }
}

</style>