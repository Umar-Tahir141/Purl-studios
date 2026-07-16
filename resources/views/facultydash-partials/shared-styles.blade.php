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
    padding: 4px 0;
}

/* ── Base Card ── */
.product-card {
    background: var(--card);
    border: 1px solid var(--border);
    border-radius: 12px;
    overflow: hidden;
    position: relative;
    transition: box-shadow .18s, transform .15s;
    display: flex;
    flex-direction: column;
    cursor: pointer;
}
.product-card:hover {
    box-shadow: 0 4px 18px rgba(92,47,212,0.12);
    transform: translateY(-2px);
}

/* ── Card Image ── */
.product-card-img {
    width: 100%;
    aspect-ratio: 1;
    background: var(--bg);
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
    flex-shrink: 0;
}
.product-card-img img {
    width: 100%;
    height: 100%;
    object-fit: cover;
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
    padding: 12px;
    flex: 1;
    display: flex;
    flex-direction: column;
}
.product-card-name {
    font-size: 14px;
    font-weight: 600;
    margin-bottom: 3px;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    color: var(--text-primary);
}
.product-card-type {
    font-size: 11px;
    color: var(--text-secondary);
    margin-bottom: 4px;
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
    gap: 4px;
    width: fit-content;
    font-size: 10px;
    font-weight: 600;
    border-radius: 20px;
    padding: 2px 8px;
    margin-right: 4px;
    margin-bottom: 4px;
}
.badge-pending    { background: #f3f4f6; color: #6b7280; }
.badge-review     { background: #fef3c7; color: #92400e; }
.badge-quoted     { background: #dbeafe; color: #1d4ed8; }
.badge-sampling   { background: #fef3c7; color: #92400e; }
.badge-production { background: #dcfce7; color: #166534; }
.badge-quoting    { background: #dbeafe; color: #1d4ed8; }

/* ── RQ Buttons (matches user dashboard) ── */
.give-quote-wrapper,
.js-give-quote-wrapper {
    border-top: 1px solid var(--border);
    display: flex;
    justify-content: center;
    padding: 10px 12px;
    margin-top: auto;
}

.rq-btn {
    align-items: center;
    appearance: none;
    background-image: radial-gradient(100% 100% at 100% 0, #5adaff 0, #5468ff 100%);
    border: 0;
    border-radius: 6px;
    box-shadow: rgba(45, 35, 66, .4) 0 2px 4px, rgba(45, 35, 66, .3) 0 7px 13px -3px, rgba(58, 65, 111, .5) 0 -3px 0 inset !important;
    box-sizing: border-box;
    color: #fff;
    cursor: pointer;
    display: inline-flex;
    font-family: "poppins", sans-serif;
    height: 48px;
    width: 100% !important;
    justify-content: center;
    line-height: 1;
    letter-spacing: 1px;
    list-style: none;
    overflow: hidden;
    padding-left: 16px;
    padding-right: 16px;
    position: relative;
    text-align: left;
    text-decoration: none;
    transition: box-shadow .15s, transform .15s;
    user-select: none;
    -webkit-user-select: none;
    touch-action: manipulation;
    white-space: nowrap;
    will-change: box-shadow, transform;
    font-size: 15px;
    font-weight: 600;
}
.rq-btn:not(.disabled) { cursor: pointer; }
.rq-btn:not(.disabled):hover {
    box-shadow: rgba(45, 35, 66, .4) 0 4px 8px, rgba(45, 35, 66, .3) 0 7px 13px -3px, #3c4fe0 0 -3px 0 inset;
    transform: translateY(-2px);
}
.rq-btn:not(.disabled):active {
    box-shadow: #3c4fe0 0 3px 7px inset;
    transform: translateY(2px);
}
.rq-btn::after {
    content: '›';
    margin-left: 0;
    font-weight: 900;
    display: inline-block;
    vertical-align: middle;
    max-width: 0;
    opacity: 0;
    overflow: hidden;
    transform: translateX(-2px);
    transition: max-width .18s ease, opacity .18s ease, transform .18s ease, margin-left .18s ease;
    margin-top: -3px;
}
.rq-btn:not(.disabled):hover::after {
    max-width: 12px;
    margin-left: 6px;
    opacity: 1;
    transform: translateX(0);
}
.rq-btn.disabled::after {
    content: '›';
    margin-left: 6px;
    font-weight: 900;
    opacity: 0;
    display: inline-block;
}
.rq-btn.disabled {
    filter: grayscale(.35) brightness(.9);
    opacity: .35;
    cursor: not-allowed;
    pointer-events: none;
    box-shadow: none !important;
    transform: none !important;
}

/* Status variants */
.rq-btn--pending {
    background-image: radial-gradient(100% 100% at 100% 0, #5adaff 0, #5468ff 100%);
    box-shadow: rgba(45, 35, 66, .4) 0 2px 4px, rgba(45, 35, 66, .3) 0 7px 13px -3px, rgba(92, 47, 212, .5) 0 -3px 0 inset;
}
.rq-btn--pending:not(.disabled):hover {
    box-shadow: rgba(45, 35, 66, .4) 0 4px 8px, rgba(45, 35, 66, .3) 0 7px 13px -3px, rgba(92, 47, 212, .5) 0 -3px 0 inset;
}
.rq-btn--pending:not(.disabled):active {
    box-shadow: rgba(92, 47, 212, .5) 0 3px 7px inset;
}
.rq-btn--request_quote {
    background: #f59e0b;
    box-shadow: rgba(45, 35, 66, .4) 0 2px 4px, rgba(45, 35, 66, .3) 0 7px 13px -3px, rgba(245, 158, 11, .5) 0 -3px 0 inset;
}
.rq-btn--request_quote:not(.disabled):hover {
    box-shadow: rgba(45, 35, 66, .4) 0 4px 8px, rgba(45, 35, 66, .3) 0 7px 13px -3px, rgba(245, 158, 11, .5) 0 -3px 0 inset;
}
.rq-btn--request_quote:not(.disabled):active {
    box-shadow: rgba(245, 158, 11, .5) 0 3px 7px inset;
}
.rq-btn--quoted {
    background: #2563eb;
    box-shadow: rgba(45, 35, 66, .4) 0 2px 4px, rgba(45, 35, 66, .3) 0 7px 13px -3px, rgba(37, 99, 235, .5) 0 -3px 0 inset;
}
.rq-btn--quoted:not(.disabled):hover {
    box-shadow: rgba(45, 35, 66, .4) 0 4px 8px, rgba(45, 35, 66, .3) 0 7px 13px -3px, rgba(37, 99, 235, .5) 0 -3px 0 inset;
}
.rq-btn--quoted:not(.disabled):active {
    box-shadow: rgba(37, 99, 235, .5) 0 3px 7px inset;
}
.rq-btn--sampling {
    background: #16a34a;
    box-shadow: rgba(45, 35, 66, .4) 0 2px 4px, rgba(45, 35, 66, .3) 0 7px 13px -3px, rgba(22, 163, 74, .5) 0 -3px 0 inset;
}
.rq-btn--sampling:not(.disabled):hover {
    box-shadow: rgba(45, 35, 66, .4) 0 4px 8px, rgba(45, 35, 66, .3) 0 7px 13px -3px, rgba(22, 163, 74, .5) 0 -3px 0 inset;
}
.rq-btn--sampling:not(.disabled):active {
    box-shadow: rgba(22, 163, 74, .5) 0 3px 7px inset;
}
.rq-btn--production {
    background: #0f766e;
    box-shadow: rgba(45, 35, 66, .4) 0 2px 4px, rgba(45, 35, 66, .3) 0 7px 13px -3px, rgba(15, 118, 110, .5) 0 -3px 0 inset;
}
.rq-btn--production:not(.disabled):hover {
    box-shadow: rgba(45, 35, 66, .4) 0 4px 8px, rgba(45, 35, 66, .3) 0 7px 13px -3px, rgba(15, 118, 110, .5) 0 -3px 0 inset;
}
.rq-btn--production:not(.disabled):active {
    box-shadow: rgba(15, 118, 110, .5) 0 3px 7px inset;
}

/* All procurement stages = green (same override as user dashboard) */
.rq-btn--request_quote,
.rq-btn--quoted,
.rq-btn--sampling,
.rq-btn--production {
    background: #16a34a !important;
    background-image: none !important;
    box-shadow: rgba(45, 35, 66, .4) 0 2px 4px, rgba(45, 35, 66, .3) 0 7px 13px -3px, rgba(22, 163, 74, .5) 0 -3px 0 inset !important;
}

/* ── Toolbar / Search ── */
.toolbar {
    display: flex;
    align-items: center;
    gap: 12px;
    flex-wrap: wrap;
    margin-bottom: 18px;
}
.search-bar {
    display: flex;
    align-items: center;
    gap: 8px;
    border: 1px solid var(--border);
    border-radius: 10px;
    padding: 8px 12px;
    background: var(--card);
    flex: 1;
    min-width: 200px;
}
.search-bar input {
    border: none;
    outline: none;
    background: none;
    font-size: 13px;
    width: 100%;
    color: var(--text-primary);
}

/* ── Modals ── */
.modal-overlay {
    position: fixed;
    inset: 0;
    background: rgba(0,0,0,0.45);
    z-index: 500;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 16px;
}
.modal-card {
    background: var(--card);
    border-radius: 16px;
    padding: 28px;
    width: 100%;
    max-width: 520px;
    box-shadow: 0 8px 40px rgba(0,0,0,0.18);
    animation: modalIn .2s ease;
    position: relative;
}
@keyframes modalIn {
    from { transform: translateY(10px); opacity: 0; }
    to { transform: none; opacity: 1; }
}
.modal-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 16px;
}
.modal-close {
    background: none;
    border: none;
    font-size: 20px;
    color: var(--text-secondary);
    cursor: pointer;
    width: 30px;
    height: 30px;
    border-radius: 8px;
    line-height: 1;
}
.modal-close:hover {
    background: var(--bg);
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