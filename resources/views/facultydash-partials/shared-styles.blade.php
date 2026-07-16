{{-- resources/views/facultydash-partials/shared-styles.blade.php --}}
<style>
/* ═══════════════════════════════════════════════════════════════════
   FACULTY SHARED STYLES — All tabs: Products, Billing, Sampling, 
   Production Quoting, Production
   ═══════════════════════════════════════════════════════════════════ */

/* ── Grid System ── */
.product-grid { 
    display: grid; 
    grid-template-columns: repeat(auto-fill, minmax(180px, 1fr)); 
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

/* ── Action Buttons (both class names for compatibility) ── */
.give-quote-wrapper,
.js-give-quote-wrapper { 
    border-top: 1px solid var(--border); 
    display: flex; 
    justify-content: center;
    margin-top: auto;
}
.give-quote-wrapper .give-quote-btn,
.js-give-quote-wrapper .give-quote-btn { 
    padding: 10px 12px; 
    font-size: 12px; 
    font-weight: 600; 
    border: none; 
    background: var(--purple-main); 
    color: #fff; 
    cursor: pointer; 
    width: 100%; 
    text-transform: uppercase;
    letter-spacing: 0.5px;
    transition: opacity .15s;
}
.give-quote-wrapper .give-quote-btn:hover:not(:disabled),
.js-give-quote-wrapper .give-quote-btn:hover:not(:disabled) { 
    opacity: 0.9; 
}
.give-quote-wrapper .give-quote-btn:disabled,
.js-give-quote-wrapper .give-quote-btn:disabled { 
    opacity: 0.5; 
    cursor: not-allowed; 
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