<turbo-frame id="procurement-panel">
    

<div class="proc-toolbar">
    <div class="search-bar" style="min-width:160px;max-width:280px;">
    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="#9ca3af" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
    <input type="text" id="procurementSearch" placeholder="Search by product name or ID">
</div>
    <button class="filter-pill active" onclick="setFilter(this)">All</button>
    <button class="filter-pill" onclick="setFilter(this)">Task pending</button>
    <button class="filter-pill" onclick="setFilter(this)">Chat pending</button>
</div>

{{-- ── SAMPLING ── --}}
<div class="proc-section">
    <div class="proc-header" onclick="toggleProc(this)">
        <div class="proc-header-left">
            <div class="proc-name">Sampling</div>
            <span class="count-badge">{{ $samplingProducts->count() }} {{ Str::plural('order', $samplingProducts->count()) }}</span>
        </div>
        <svg class="chevron open" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#9ca3af" stroke-width="2"><polyline points="6 9 12 15 18 9"/></svg>
    </div>
    <div class="proc-body open">
        @if($samplingProducts->isEmpty())
            <div class="empty-state">
                <h4>No sampling orders yet!</h4>
                <p>Once a sample payment is completed, it will appear here.</p>
            </div>
        @else
            <div class="product-grid" id="procurement-sampling-grid">
                @foreach($samplingProducts as $product)
                    @include('userdash-partials.procurement-card', ['product' => $product])
                @endforeach
            </div>
        @endif
    </div>
</div>

{{-- ── PRODUCTION QUOTING ── --}}
<div class="proc-section">
    <div class="proc-header" onclick="toggleProc(this)">
        <div class="proc-header-left">
            <div class="proc-name">Production Quoting</div>
            <span class="count-badge">{{ $productionQuotingProducts->count() }} {{ Str::plural('order', $productionQuotingProducts->count()) }}</span>
        </div>
        <svg class="chevron" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#9ca3af" stroke-width="2"><polyline points="6 9 12 15 18 9"/></svg>
    </div>
    <div class="proc-body">
        @if($productionQuotingProducts->isEmpty())
            <div class="empty-state">
                <h4>No quotes yet!</h4>
                <p>Start your procurement journey by creating your first order.</p>
            </div>
        @else
            <div class="product-grid" id="procurement-quoting-grid">
                @foreach($productionQuotingProducts as $product)
                    @include('userdash-partials.procurement-card', ['product' => $product])
                @endforeach
            </div>
        @endif
    </div>
</div>

{{-- ── PRODUCTION (static for now — wired up later) ── --}}
<div class="proc-section">
    <div class="proc-header" onclick="toggleProc(this)">
        <div class="proc-header-left">
            <div class="proc-name">Production</div>
            <span class="count-badge">0 orders</span>
        </div>
        <svg class="chevron" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#9ca3af" stroke-width="2"><polyline points="6 9 12 15 18 9"/></svg>
    </div>
    <div class="proc-body">
        <div class="empty-state">
            <h4>No production orders yet!</h4>
            <p>Complete sampling to move into full production.</p>
        </div>
    </div>
</div>

{{-- PRODUCTION QUOTE RECEIPT MODAL --}}
<div class="modal-overlay" id="modal-prodquote-receipt" style="display:none;">
    <div class="modal-box qr-modal-box">
        <div class="qr-modal-head">
            <h3 class="modal-title" style="margin:0;">Production Quote</h3>
            <button class="qr-close-btn" onclick="closeProdQuoteReceipt()">✕</button>
        </div>
        <div id="prodquote-receipt-body"></div>
    </div>
</div>

<style>
#panel-procurement .product-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
    gap: 16px;
    padding: 16px 0;
}
#panel-procurement .product-card {
    background: var(--card);
    border: 1px solid var(--border);
    border-radius: 12px 12px 0;
    overflow: hidden;
    cursor: pointer;
    transition: box-shadow .18s, transform .15s;
    position: relative;
}
#panel-procurement .product-card:hover {
    box-shadow: 0 4px 18px rgba(92,47,212,0.12);
    transform: translateY(-2px);
}
#panel-procurement .product-card-img {
    width: 100%; aspect-ratio: 1;
    background: var(--bg); display: flex; align-items: center; justify-content: center; overflow: hidden;
}
#panel-procurement .product-card-img img { width:100%; height:100%; object-fit:cover; }
#panel-procurement .pdf-thumb, #panel-procurement .techpack-thumb {
    display: flex; flex-direction: column; align-items: center; justify-content: center;
    gap: 6px; color: var(--text-secondary); font-size: 11px; font-weight: 500;
}
#panel-procurement .pdf-thumb svg { opacity: .5; }
#panel-procurement .product-card-body { padding: 12px; }
#panel-procurement .product-card-name { font-size:13px; font-weight:600; margin-bottom:3px; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; }
#panel-procurement .product-card-type-row { display:flex; align-items:center; justify-content:space-between; margin-bottom:8px; }
#panel-procurement .product-card-type { font-size:11px; color:var(--text-secondary); }
#panel-procurement .product-card-id { font-size:11px; color:var(--text-light); }
#panel-procurement .product-card-badge { display:inline-flex; align-items:center; gap:4px; font-size:10px; font-weight:600; border-radius:20px; padding:2px 8px; }

@media (max-width:600px) {
    #panel-procurement .product-grid { grid-template-columns: repeat(2,1fr); gap:10px; }
}

/* ── LIST VIEW (mirrors products panel) ── */
#panel-procurement .product-card-list-meta { display: none; }

#panel-procurement .product-grid.list-view {
    display: block;
}
#panel-procurement .product-grid.list-view .product-card {
    display: flex;
    align-items: center;
    border-radius: 0;
    border-left: none;
    border-right: none;
    border-top: none;
    box-shadow: none !important;
    transform: none !important;
    padding: 0;
}
#panel-procurement .product-grid.list-view .product-card:first-child { border-top: 1px solid var(--border); }

#panel-procurement .product-grid.list-view .product-card > .product-card-img:not(.lv-thumb),
#panel-procurement .product-grid.list-view .product-card > .product-card-body {
    display: none;
}
#panel-procurement .product-grid.list-view .product-card-list-meta {
    display: grid;
    grid-template-columns: 2.2fr 1fr 1.4fr 1fr 70px;
    align-items: center;
    gap: 10px;
    width: 100%;
    padding: 14px 18px;
}
#panel-procurement .product-grid.list-view .lv-name {
    display: flex;
    align-items: center;
    gap: 12px;
    min-width: 0;
}
#panel-procurement .product-grid.list-view .lv-thumb {
    width: 48px;
    height: 48px;
    flex-shrink: 0;
    border-radius: 8px;
    border: 1px solid var(--border);
}
#panel-procurement .product-grid.list-view .lv-name-text {
    font-size: 13px;
    font-weight: 600;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}
#panel-procurement .product-grid.list-view .lv-col {
    font-size: 13px;
    color: var(--text-secondary);
}
#panel-procurement .product-grid.list-view .lv-actions {
    display: flex;
    justify-content: flex-end;
    gap: 6px;
}

@media (max-width: 768px) {
    #panel-procurement .product-grid.list-view .product-card-list-meta {
        grid-template-columns: 1fr auto;
    }
    #panel-procurement .product-grid.list-view .lv-col:not(.lv-name):not(.lv-actions) { display: none; }
}

/* ALL RQBUTTON CSS */

/* ALL RQBUTTON CSS */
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
  list-style: none;
  overflow: hidden;
  padding-left: 16px;
  padding-right: 16px;
  position: relative;
  text-align: left;
  text-decoration: none;
  transition: box-shadow .15s,transform .15s;
  user-select: none;
  -webkit-user-select: none;
  touch-action: manipulation;
  white-space: nowrap;
  will-change: box-shadow,transform;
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

/* All buttons get the pseudo-element — but collapsed by default */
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

/* Only non-disabled buttons show it on hover */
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

/* product statuses — your current colors with the new inset shadow style */
.rq-btn--pending {
    background-image: radial-gradient(100% 100% at 100% 0, #5adaff 0, #5468ff 100%);
    box-shadow: rgba(45, 35, 66, .4) 0 2px 4px,
                rgba(45, 35, 66, .3) 0 7px 13px -3px,
                rgba(92, 47, 212, .5) 0 -3px 0 inset;
}

.rq-btn--pending:not(.disabled):hover {
    box-shadow: rgba(45, 35, 66, .4) 0 4px 8px,
                rgba(45, 35, 66, .3) 0 7px 13px -3px,
                rgba(92, 47, 212, .5) 0 -3px 0 inset;
}

.rq-btn--pending:not(.disabled):active {
    box-shadow: rgba(92, 47, 212, .5) 0 3px 7px inset;
}

.rq-btn--request_quote {
    background: #f59e0b;
    box-shadow: rgba(45, 35, 66, .4) 0 2px 4px,
                rgba(45, 35, 66, .3) 0 7px 13px -3px,
                rgba(245, 158, 11, .5) 0 -3px 0 inset;
}

.rq-btn--request_quote:not(.disabled):hover {
    box-shadow: rgba(45, 35, 66, .4) 0 4px 8px,
                rgba(45, 35, 66, .3) 0 7px 13px -3px,
                rgba(245, 158, 11, .5) 0 -3px 0 inset;
}

.rq-btn--request_quote:not(.disabled):active {
    box-shadow: rgba(245, 158, 11, .5) 0 3px 7px inset;
}

.rq-btn--quoted {
    background: #2563eb;
    box-shadow: rgba(45, 35, 66, .4) 0 2px 4px,
                rgba(45, 35, 66, .3) 0 7px 13px -3px,
                rgba(37, 99, 235, .5) 0 -3px 0 inset;
}

.rq-btn--quoted:not(.disabled):hover {
    box-shadow: rgba(45, 35, 66, .4) 0 4px 8px,
                rgba(45, 35, 66, .3) 0 7px 13px -3px,
                rgba(37, 99, 235, .5) 0 -3px 0 inset;
}

.rq-btn--quoted:not(.disabled):active {
    box-shadow: rgba(37, 99, 235, .5) 0 3px 7px inset;
}

.rq-btn--sampling {
    background: #16a34a;
    box-shadow: rgba(45, 35, 66, .4) 0 2px 4px,
                rgba(45, 35, 66, .3) 0 7px 13px -3px,
                rgba(22, 163, 74, .5) 0 -3px 0 inset;
}

.rq-btn--sampling:not(.disabled):hover {
    box-shadow: rgba(45, 35, 66, .4) 0 4px 8px,
                rgba(45, 35, 66, .3) 0 7px 13px -3px,
                rgba(22, 163, 74, .5) 0 -3px 0 inset;
}

.rq-btn--sampling:not(.disabled):active {
    box-shadow: rgba(22, 163, 74, .5) 0 3px 7px inset;
}

.rq-btn--production {
    background: #0f766e;
    box-shadow: rgba(45, 35, 66, .4) 0 2px 4px,
                rgba(45, 35, 66, .3) 0 7px 13px -3px,
                rgba(15, 118, 110, .5) 0 -3px 0 inset;
}

.rq-btn--production:not(.disabled):hover {
    box-shadow: rgba(45, 35, 66, .4) 0 4px 8px,
                rgba(45, 35, 66, .3) 0 7px 13px -3px,
                rgba(15, 118, 110, .5) 0 -3px 0 inset;
}

.rq-btn--production:not(.disabled):active {
    box-shadow: rgba(15, 118, 110, .5) 0 3px 7px inset;
}

.rq-btn.disabled {
    filter: grayscale(.35) brightness(.9);
    opacity: .35;
    cursor: not-allowed;
    pointer-events: none;
    box-shadow: none !important;
    transform: none !important;
}
/* status-change pulse */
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

/* status-change pulse (triggered by JS) */
.status-pulse {
    animation: statusPulseRing 1.4s ease-out, statusPulseFlash 1.4s ease-out;
}
@keyframes statusPulseRing {
    0%   { box-shadow: 0 0 0 0 rgba(0,0,0,.35), 0 2px 6px rgba(0,0,0,.12); }
    70%  { box-shadow: 0 0 0 10px rgba(0,0,0,0), 0 2px 6px rgba(0,0,0,.12); }
    100% { box-shadow: 0 0 0 0 rgba(0,0,0,0), 0 2px 6px rgba(0,0,0,.12); }
}
@keyframes statusPulseFlash {
    0%, 100% { filter: brightness(1); }
    30%      { filter: brightness(1.35); }
}

.pq-btn--in_process   { background:#f59e0b; border-color:#f59e0b; } /* amber */
.pq-btn--dispatched     { background:#2563eb; border-color:#2563eb; } /* blue */
.pq-btn--under_review   { background:#7c3aed; border-color:#7c3aed; } /* purple */
.pq-btn--quoted         { background:#4f46e5; border-color:#4f46e5; } /* indigo */
.pq-btn--completed      { background:#334155; border-color:#334155; } /* slate */

.rq-btn.disabled {
    filter: grayscale(.35) brightness(.9);
    opacity: .55;
    cursor: not-allowed;
    pointer-events: none;
}

/* prod quote modal */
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

.qr-modal-box {
    max-width: 480px;
    padding: 24px;
    height: 100%;
    overflow-y: auto;
    scrollbar-width: none;
    -ms-overflow-style: none;
}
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
</style>

</turbo-frame>