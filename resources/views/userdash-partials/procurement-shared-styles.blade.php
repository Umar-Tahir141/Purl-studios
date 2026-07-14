{{-- resources/views/userdash-partials/procurement-shared-styles.blade.php --}}
<style>
.proc-toolbar { display:flex; align-items:center; gap:12px; flex-wrap:wrap; margin-bottom:18px; }

.product-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
    gap: 16px;
    padding: 16px 0;
}
.product-card {
    background: var(--card);
    border: 1px solid var(--border);
    border-radius: 12px 12px 0;
    overflow: hidden;
    cursor: pointer;
    transition: box-shadow .18s, transform .15s;
    position: relative;
}
.product-card:hover {
    box-shadow: 0 4px 18px rgba(92,47,212,0.12);
    transform: translateY(-2px);
}
.product-card-img {
    width: 100%; aspect-ratio: 1;
    background: var(--bg); display: flex; align-items: center; justify-content: center; overflow: hidden;
}
.product-card-img img { width:100%; height:100%; object-fit:cover; }
.pdf-thumb, .techpack-thumb {
    display: flex; flex-direction: column; align-items: center; justify-content: center;
    gap: 6px; color: var(--text-secondary); font-size: 11px; font-weight: 500;
}
.pdf-thumb svg { opacity: .5; }
.product-card-body { padding: 12px; }
.product-card-name { font-size:13px; font-weight:600; margin-bottom:3px; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; }
.product-card-type-row { display:flex; align-items:center; justify-content:space-between; margin-bottom:8px; }
.product-card-type { font-size:11px; color:var(--text-secondary); }
.product-card-id { font-size:11px; color:var(--text-light); }
.product-card-badge { display:inline-flex; align-items:center; gap:4px; font-size:10px; font-weight:600; border-radius:20px; padding:2px 8px; }

@media (max-width:600px) {
    .product-grid { grid-template-columns: repeat(2,1fr); gap:10px; }
}

/* RQ / PQ BUTTON FAMILY */
.rq-btn {
    align-items: center;
    appearance: none;
    background-image: radial-gradient(100% 100% at 100% 0, #5adaff 0, #5468ff 100%);
    border: 0;
    border-radius: 6px;
    box-shadow: rgba(45, 35, 66, .4) 0 2px 4px,rgba(45, 35, 66, .3) 0 7px 13px -3px,rgba(58, 65, 111, .5) 0 -3px 0 inset !important;
    box-sizing: border-box;
    color: #fff;
    cursor: pointer;
    display: inline-flex;
    font-family: "poppins",sans-serif;
    height: 48px;
    width: 95% !important;
    justify-content: center;
    line-height: 1;
    letter-spacing: 1px;
    overflow: hidden;
    padding-left: 16px;
    padding-right: 16px;
    position: relative;
    text-align: left;
    transition: box-shadow .15s,transform .15s;
    user-select: none;
    white-space: nowrap;
    font-size: 15px;
    font-weight: 600;
}
.rq-btn:not(.disabled) { cursor: pointer; }
.rq-btn:not(.disabled):hover { transform: translateY(-2px); }
.rq-btn:not(.disabled):active { transform: translateY(2px); }
.rq-btn.disabled {
    filter: grayscale(.35) brightness(.9);
    opacity: .5;
    cursor: not-allowed;
    pointer-events: none;
    box-shadow: none !important;
}

.pq-btn--in_process   { background:#f59e0b; }
.pq-btn--dispatched   { background:#2563eb; }
.pq-btn--under_review { background:#7c3aed; }
.pq-btn--quoted       { background:#4f46e5; }
.pq-btn--billing      { background:#5b2fd4; }
.pq-btn--paid         { background:#16a34a; }
.pq-btn--pending      { background:#f59e0b; }

/* MODALS */
.modal-overlay {
    position: fixed; inset: 0;
    background: rgba(0,0,0,0.45);
    z-index: 500;
    display: flex; align-items: center; justify-content: center; padding: 16px;
}
.modal-box {
    background: var(--card); border-radius: 16px; padding: 28px;
    width: 100%; max-width: 440px;
    box-shadow: 0 8px 40px rgba(0,0,0,0.18);
    animation: modalIn .2s ease;
}
@keyframes modalIn { from { transform:translateY(10px); opacity:0; } to { transform:none; opacity:1; } }
.modal-title { font-size:18px; font-weight:700; margin-bottom:16px; }

.qr-modal-box { max-width: 480px; padding: 24px; height: 100%; overflow-y: auto; scrollbar-width: none; }
.qr-modal-box::-webkit-scrollbar { display: none; }
.qr-modal-head { display:flex; align-items:center; justify-content:space-between; margin-bottom:18px; }
.qr-close-btn { background:none; border:none; font-size:16px; color:var(--text-secondary); cursor:pointer; width:30px; height:30px; border-radius:8px; }
.qr-close-btn:hover { background:var(--bg); }
.qr-loading, .qr-empty { text-align:center; padding:40px 10px; color:var(--text-secondary); font-size:13px; }
.qr-header { display:flex; align-items:center; gap:14px; margin-bottom:18px; padding-bottom:16px; border-bottom:1px dashed var(--border); }
.qr-header-icon { width:44px; height:44px; border-radius:12px; background:var(--purple-pale); display:flex; align-items:center; justify-content:center; flex-shrink:0; }
.qr-header h3 { font-size:16px; font-weight:700; margin:0 0 3px; }
.qr-header p { font-size:12px; color:var(--text-secondary); margin:0; }
.qr-table { width:100%; border-collapse:collapse; margin-bottom:14px; }
.qr-table thead th { text-align:left; font-size:10px; text-transform:uppercase; letter-spacing:.5px; color:var(--text-light); padding-bottom:8px; border-bottom:1px solid var(--border); }
.qr-table td { padding:10px 0; border-bottom:1px dashed var(--border); vertical-align:top; font-size:13px; }
.qr-idx { color:var(--text-light); width:24px; }
.qr-item-label { font-weight:600; }
.qr-item-asset { font-size:11px; color:var(--text-secondary); margin-top:2px; }
.qr-price { text-align:right; font-weight:600; white-space:nowrap; }
.qr-total-row { display:flex; justify-content:space-between; align-items:center; background:var(--purple-pale); border-radius:10px; padding:12px 16px; margin-bottom:10px; }
.qr-total-row span { font-size:13px; color:var(--text-secondary); }
.qr-total-row strong { font-size:18px; color:var(--purple-main); }
.qr-meta { text-align:center; font-size:11px; color:var(--text-light); }

/* INVOICE-SPECIFIC (Billing modal) */
.inv-terms-box {
    border: 1px solid var(--border);
    border-radius: 10px;
    padding: 16px 18px;
    margin-bottom: 14px;
    font-size: 13px;
    color: var(--text-primary);
}
.inv-terms-box h4 { font-size:13px; font-weight:700; margin:0 0 8px; }
.inv-terms-box ul { margin:6px 0 12px 18px; padding:0; }
.inv-terms-box .inv-instr { display:flex; align-items:flex-start; gap:8px; color:var(--text-secondary); line-height:1.5; margin-top:4px; }
.inv-total-due-row {
    display:flex; justify-content:space-between; align-items:center;
    background: var(--purple-pale); border-radius:10px; padding:14px 16px; margin-bottom:14px;
}
.inv-total-due-row span { font-size:14px; color:var(--text-secondary); }
.inv-total-due-row strong { font-size:19px; color:var(--purple-main); }

.status-pulse { animation: statusPulseRing 1.4s ease-out, statusPulseFlash 1.4s ease-out; }
@keyframes statusPulseRing {
    0%   { box-shadow: 0 0 0 0 rgba(0,0,0,.35), 0 2px 6px rgba(0,0,0,.12); }
    70%  { box-shadow: 0 0 0 10px rgba(0,0,0,0), 0 2px 6px rgba(0,0,0,.12); }
    100% { box-shadow: 0 0 0 0 rgba(0,0,0,0), 0 2px 6px rgba(0,0,0,.12); }
}
@keyframes statusPulseFlash {
    0%, 100% { filter: brightness(1); }
    30%      { filter: brightness(1.35); }
}

.tl-progress-track { height:8px; background:var(--bg); border-radius:6px; margin-bottom:24px; overflow:hidden; }
.tl-progress-fill { height:100%; background:var(--purple-main); border-radius:6px; transition:width .3s; }
.tl-timeline { display:flex; align-items:flex-start; margin-bottom:10px; }
.tl-step { display:flex; flex-direction:column; align-items:center; flex:0 0 auto; width:44px; }
.tl-circle { width:32px; height:32px; border-radius:50%; display:flex; align-items:center; justify-content:center; font-size:13px; font-weight:700; flex-shrink:0; }
.tl-done { background:var(--purple-main); color:#fff; }
.tl-current { border:2px solid var(--purple-main); color:var(--purple-main); background:#fff; }
.tl-upcoming { border:2px solid var(--border); color:var(--text-light); background:#fff; }
.tl-line { flex:1; height:2px; background:var(--border); margin-top:15px; min-width:10px; }
.tl-line-done { background:var(--purple-main); }
.tl-label { font-size:10px; text-align:center; margin-top:6px; color:var(--text-secondary); max-width:72px; line-height:1.3; }
.tl-label.current { color:var(--purple-main); font-weight:700; }
</style>