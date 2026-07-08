<turbo-frame id="procurement-panel">

<div class="proc-toolbar">
    <div class="search-bar" style="min-width:160px;max-width:280px;">
        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="#9ca3af" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
        <input type="text" placeholder="Search by product name or order">
    </div>
    <button class="filter-pill active" onclick="setFilter(this)">All</button>
    <button class="filter-pill" onclick="setFilter(this)">Task pending</button>
    <button class="filter-pill" onclick="setFilter(this)">Chat pending</button>
    <button class="btn-primary" style="margin-left:auto;">+ Request a quote</button>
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

{{-- ── PRODUCTION QUOTING (static for now — wired up later) ── --}}
<div class="proc-section">
    <div class="proc-header" onclick="toggleProc(this)">
        <div class="proc-header-left">
            <div class="proc-name">Production Quoting</div>
            <span class="count-badge">0 orders</span>
        </div>
        <svg class="chevron" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#9ca3af" stroke-width="2"><polyline points="6 9 12 15 18 9"/></svg>
    </div>
    <div class="proc-body">
        <div class="empty-state">
            <h4>No quotes yet!</h4>
            <p>Start your procurement journey by creating your first order.</p>
        </div>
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

<style>
#panel-procurement .product-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(180px, 1fr));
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

.rq-btn {
    position: relative;
    color:white;
    padding:10px 0;
    text-transform: uppercase;
    letter-spacing: .6px;
    font-weight: 700;
    box-shadow: 0 2px 8px rgba(0,0,0,.15), inset 0 1px 0 rgba(255,255,255,.25);
    transition: transform .15s ease, box-shadow .15s ease, filter .15s ease;
    border: none !important;
}
.rq-btn:not(.disabled) { cursor: pointer; }
.rq-btn:not(.disabled):hover {
    transform: translateY(-1px);
    filter: brightness(1.08);
    box-shadow: 0 5px 14px rgba(0,0,0,.22), inset 0 1px 0 rgba(255,255,255,.3);
}
.rq-btn:not(.disabled):active {
    transform: translateY(0);
    box-shadow: 0 1px 4px rgba(0,0,0,.18), inset 0 1px 0 rgba(255,255,255,.2);
}
/* All buttons get the pseudo-element — but collapsed by default */
.rq-btn::after {
    content: '›';
    margin-left: 0;
    font-weight: 900;
    display: inline-block;
    vertical-align: middle;
    max-width: 0;            /* Collapsed = no layout impact */
    opacity: 0;
    overflow: hidden;
    transform: translateX(-4px);
    transition: max-width .18s ease, opacity .18s ease, transform .18s ease, margin-left .18s ease;
    margin-top:-5px;
}

/* Only non-disabled buttons show it on hover */
.rq-btn:not(.disabled):hover::after {
    max-width: 12px;         /* Expand smoothly */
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
    /* Same dimensions but invisible */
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
</style>

</turbo-frame>