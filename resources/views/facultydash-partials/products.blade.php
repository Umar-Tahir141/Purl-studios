{{-- resources/views/facultydash-partials/products.blade.php --}}
<turbo-frame id="products-panel" data-base-url="{{ route('faculty.dashboard.products') }}">

    <form class="toolbar" method="GET" action="{{ route('faculty.dashboard.products') }}" data-turbo-frame="products-panel" data-turbo="true">

        <div class="search-bar">
            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="#9ca3af" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
            <input type="text" name="name" value="{{ request('name') }}" placeholder="Search by product name">
        </div>

        <div class="search-bar" style="max-width:120px;">
            <input type="text" name="id" value="{{ request('id') }}" placeholder="Product ID">
        </div>

        <select name="status" class="select-pill" style="padding:8px 12px;">
            <option value="">All statuses</option>
            <option value="pending" @selected(request('status') === 'pending')>Pending</option>
            <option value="request_quote" @selected(request('status') === 'request_quote')>Under Review</option>
            <option value="quotation" @selected(request('status') === 'quoted')>Quotation Done</option>
            <option value="sampling" @selected(request('status') === 'sampling')>Sampling</option>
            <option value="production" @selected(request('status') === 'production')>Production</option>
        </select>

        <select name="product_type" class="select-pill" style="padding:8px 12px;">
            <option value="">All types</option>
            @foreach(['T-Shirt','Hoodie','Jacket','Pants','Shorts','Dress','Skirt','Outerwear','Activewear','Accessories','Other'] as $type)
                <option value="{{ $type }}" @selected(request('product_type') === $type)>{{ $type }}</option>
            @endforeach
        </select>

        <div class="view-toggle">
            <button type="button" class="view-btn" data-view="list" onclick="setFacultyProductView('list')">
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="8" y1="6" x2="21" y2="6"/><line x1="8" y1="12" x2="21" y2="12"/><line x1="8" y1="18" x2="21" y2="18"/><line x1="3" y1="6" x2="3.01" y2="6"/><line x1="3" y1="12" x2="3.01" y2="12"/><line x1="3" y1="18" x2="3.01" y2="18"/></svg>
            </button>
            <button type="button" class="view-btn active" data-view="grid" onclick="setFacultyProductView('grid')">
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/></svg>
            </button>
        </div>

        <button type="submit" class="btn-primary">Filter</button>

        @if(request()->hasAny(['name', 'id', 'status', 'product_type']))
            <a href="{{ route('faculty.dashboard.products') }}" class="btn-outline">Reset</a>
        @endif
    </form>

    <div id="faculty-products-main-screen">

        <div class="fac-results-meta">
            Showing {{ $products->firstItem() ?? 0 }}–{{ $products->lastItem() ?? 0 }} of {{ $products->total() }} products
        </div>

        @if($products->isEmpty())
            <div class="empty-state">
                <h4>No products found</h4>
                <p>Try adjusting or clearing your filters.</p>
            </div>
        @else
            <div class="product-grid" id="facultyProductGrid">
                @foreach($products as $product)
                    @include('facultydash-partials.product-card', ['product' => $product])
                @endforeach
            </div>
        @endif

        @if($products->hasPages())
            <div class="fac-pagination">
                @if($products->onFirstPage())
                    <span class="fac-page-btn disabled">‹ Prev</span>
                @else
                    <a class="fac-page-btn"
                       href="{{ $products->previousPageUrl() }}"
                       data-turbo-frame="products-panel"
                       data-turbo="true">‹ Prev</a>
                @endif

                @foreach($products->getUrlRange(max(1, $products->currentPage() - 2), min($products->lastPage(), $products->currentPage() + 2)) as $page => $url)
                    @if($page == $products->currentPage())
                        <span class="fac-page-btn active">{{ $page }}</span>
                    @else
                        <a class="fac-page-btn"
                           href="{{ $url }}"
                           data-turbo-frame="products-panel"
                           data-turbo="true">{{ $page }}</a>
                    @endif
                @endforeach

                @if($products->hasMorePages())
                    <a class="fac-page-btn"
                       href="{{ $products->nextPageUrl() }}"
                       data-turbo-frame="products-panel"
                       data-turbo="true">Next ›</a>
                @else
                    <span class="fac-page-btn disabled">Next ›</span>
                @endif
            </div>
        @endif

    </div>{{-- /faculty-products-main-screen --}}

    
    {{-- <div class="modal-overlay" id="modal-quote-builder" style="display:none;">
    <div class="modal-box modal-box-lg">
        <div id="quote-builder-modal-body"></div>
    </div>
</div>

    <div class="modal-overlay" id="modal-view-product" style="display:none;">
    <div class="modal-box modal-box-lg">
        <div class="qr-modal-head">
            <h3 class="modal-title" style="margin:0;">Product Details</h3>
            <button class="qr-close-btn" onclick="closeFacultyViewProduct()">✕</button>
        </div>
        <div id="view-product-body"></div>
    </div>
</div> --}}

     <style>
    #panel-products .fac-results-meta {
        font-size: 12px;
        color: var(--text-secondary);
        margin: -8px 0 14px;
    }
    #panel-products .product-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
        gap: 16px;
        padding: 4px 0;
    }
    #panel-products .product-card {
        background: var(--card);
        border: 1px solid var(--border);
        border-radius: 12px;
        overflow: hidden;
        cursor: pointer;
        transition: box-shadow .18s, transform .15s;
        position: relative;
    }
    #panel-products .product-card:hover {
        box-shadow: 0 4px 18px rgba(92,47,212,0.12);
        transform: translateY(-2px);
    }
    #panel-products .product-card-img {
        width: 100%; aspect-ratio: 1;
        background: var(--bg); display: flex; align-items: center; justify-content: center; overflow: hidden;
    }
    #panel-products .product-card-img img { width:100%; height:100%; object-fit:cover; }
    #panel-products .pdf-thumb, #panel-products .techpack-thumb {
        display: flex; flex-direction: column; align-items: center; justify-content: center;
        gap: 6px; color: var(--text-secondary); font-size: 11px; font-weight: 500;
    }
    #panel-products .product-card-body { padding: 12px; }
    #panel-products .product-card-name { font-size:13px; font-weight:600; margin-bottom:3px; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; }
    #panel-products .product-card-type { font-size:11px; color:var(--text-secondary); margin-bottom:6px; }
    #panel-products .product-card-owner { font-size:11px; color:var(--purple-main); font-weight:600; margin-bottom:8px; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; }
    #panel-products .product-card-badge { display:inline-flex; align-items:center; width: fit-content; gap:4px; font-size:10px; font-weight:600; border-radius:20px; padding:2px 8px; }
    /* Status pill on the left, Tech Pack completion pill pushed to the right */
    #panel-products .product-card-badge-row {
        display: flex; align-items: center; justify-content: space-between;
        gap: 6px; flex-wrap: wrap;
    }
    #panel-products .product-card-badge-row .pcb-left {
        display: inline-flex; align-items: center; gap: 0; min-width: 0;
    }
    #panel-products .badge-incomplete { background:#fef3c7; color:#92400e; }
    #panel-products .badge-complete   { background:#dcfce7; color:#16a34a; }
    #panel-products .badge-pending    { background:#f3f4f6; color:#6b7280; }
    #panel-products .badge-review     { background:#fef3c7; color:#92400e; }
    #panel-products .badge-quotation  { background:#dbeafe; color:#1d4ed8; }
    #panel-products .badge-sampling   { background:#fef3c7; color:#92400e; }
    #panel-products .badge-production { background:#dcfce7; color:#166534; }
    .badge-quoted {
        background: #dbeafe;
        color: #1d4ed8;
    }

    #panel-products .product-card-list-meta { display: none; }
    #panel-products .product-grid.list-view { display: block; }
    #panel-products .product-grid.list-view .product-card {
        display: flex; align-items: center; border-radius: 0;
        border-left: none; border-right: none; border-top: none; padding: 0;
    }
    #panel-products .product-grid.list-view .product-card:first-child { border-top: 1px solid var(--border); }
    #panel-products .product-grid.list-view .product-card > .product-card-img:not(.lv-thumb),
    #panel-products .product-grid.list-view .product-card > .product-card-body { display: none; }
    #panel-products .product-grid.list-view .product-card-list-meta {
        display: grid;
        grid-template-columns: 2.2fr 1fr 1.4fr 1.2fr 1fr;
        align-items: center; gap: 10px; width: 100%; padding: 14px 18px;
    }
    #panel-products .product-grid.list-view .lv-name { display: flex; align-items: center; gap: 12px; min-width: 0; }
    #panel-products .product-grid.list-view .lv-thumb { width: 48px; height: 48px; flex-shrink: 0; border-radius: 8px; border: 1px solid var(--border); }
    #panel-products .product-grid.list-view .lv-name-text { font-size: 13px; font-weight: 600; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
    #panel-products .product-grid.list-view .lv-sku { font-size: 11px; color: var(--text-light); }
    #panel-products .product-grid.list-view .lv-col { font-size: 13px; color: var(--text-secondary); }

    @media (max-width: 768px) {
        #panel-products .product-grid.list-view .product-card-list-meta { grid-template-columns: 1fr auto; }
        #panel-products .product-grid.list-view .lv-col:not(.lv-name) { display: none; }
    }

    .fac-pagination {
        display: flex; align-items: center; justify-content: center; gap: 6px;
        margin-top: 22px; flex-wrap: wrap;
    }
    .fac-page-btn {
        display: inline-flex; align-items: center; justify-content: center;
        min-width: 34px; height: 34px; padding: 0 10px;
        border-radius: 8px; border: 1px solid var(--border);
        background: var(--card); color: var(--text-secondary);
        font-size: 13px; font-weight: 500; text-decoration: none;
        transition: background .15s, color .15s;
    }
    .fac-page-btn:hover:not(.disabled):not(.active) { background: var(--purple-pale); color: var(--purple-main); }
    .fac-page-btn.active { background: var(--purple-main); color: #fff; border-color: var(--purple-main); }
    .fac-page-btn.disabled { opacity: .4; cursor: default; }

    .give-quote-wrapper {
        border-top: 1px solid var(--border);
        display: flex;
        justify-content: center;
        padding: 10px 12px;
    }

    /* ═══════════════════════════════════════════════════════
       RQ BUTTONS  (identical to user dashboard)
       ═══════════════════════════════════════════════════════ */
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

    /* ── Hover action buttons (mirrors user dashboard) ── */
    .product-card-actions {
        position: absolute; top: 8px; right: 8px;
        display: flex; gap: 6px;
        opacity: 0; transition: opacity .18s; z-index: 10;
    }
    #panel-products .product-card:hover .product-card-actions { opacity: 1; }
    .product-action-btn {
        width: 30px; height: 30px; border-radius: 8px; border: none;
        cursor: pointer; display: flex; align-items: center; justify-content: center;
        transition: background .15s;
    }
    .product-action-btn.edit     { background: #fff; color: var(--purple-main); box-shadow: 0 1px 6px rgba(0,0,0,.12); }
    .product-action-btn.download { background: #fff; color: #2563eb;            box-shadow: 0 1px 6px rgba(0,0,0,.12); }

    /* ── Modal base (mirrors user dashboard) ── */
    .modal-overlay {
        position: fixed; inset: 0;
        background: rgba(0,0,0,0.45);
        z-index: 500;
        display: flex; align-items: center; justify-content: center; padding: 16px;
    }
    
    #modal-quote-builder .modal-box { max-width: 680px; }

    .modal-box {
        background: var(--card); border-radius: 16px; padding: 28px;
        width: 100%; max-width: 440px;
        box-shadow: 0 8px 40px rgba(0,0,0,0.18);
        animation: modalIn .2s ease;
    }
    @keyframes modalIn { from { transform:translateY(10px); opacity:0; } to { transform:none; opacity:1; } }
    .modal-title { font-size:18px; font-weight:700; margin-bottom:16px; }
    .modal-box-lg { max-width: 560px; width: 95vw; height:100%;  overflow-y: auto;

        /* hide scrollbar (cross-browser) */
        scrollbar-width: none;       /* Firefox */
        -ms-overflow-style: none;    /* IE/Edge legacy */
    }

    /* Chrome, Safari, Edge (WebKit) */
    .modal-box-lg::-webkit-scrollbar {
        display: none;
    }

    .qr-modal-head { display:flex; align-items:center; justify-content:space-between; margin-bottom:18px; }
    .qr-close-btn { background:none; border:none; font-size:16px; color:var(--text-secondary); cursor:pointer; width:30px; height:30px; border-radius:8px; }
    .qr-close-btn:hover { background:var(--bg); }
    .qr-loading, .qr-empty { text-align:center; padding:40px 10px; color:var(--text-secondary); font-size:13px; }

    /* ── View Product modal content ── */
    .vp-media {
        width: 100%; max-width: 260px; aspect-ratio: 1/1; margin: 0 auto 20px;
        border-radius: 12px; border: 1px solid var(--border); background: var(--bg);
        display: flex; align-items: center; justify-content: center; overflow: hidden;
    }
    .vp-media img { width:100%; height:100%; object-fit:contain; }
    .vp-pdf { display:flex; flex-direction:column; align-items:center; gap:8px; color:var(--text-secondary); font-size:12px; }
    .vp-grid { display:grid; grid-template-columns:1fr 1fr; gap:14px; margin-bottom:16px; }
    .vp-grid label, .vp-desc label, .vp-owner label {
        display:block; font-size:11px; font-weight:700; text-transform:uppercase; letter-spacing:.4px; color:var(--text-secondary); margin-bottom:4px;
    }
    .vp-value { font-size:13px; color:var(--text-primary); }
    .vp-desc, .vp-owner { margin-bottom:14px; padding-top:14px; border-top:1px dashed var(--border); }
    #panel-products .js-procurement-badge--card { margin-left: 4px; }
    .vp-shipping {
        animation: fadeIn .3s ease;
    }
    .vp-shipping label {
        display: flex;
        align-items: center;
        gap: 6px;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .4px;
        color: var(--text-secondary);
        margin-bottom: 4px;
    }
    .vp-shipping .vp-value {
        font-size: 13px;
        color: var(--text-primary);
        line-height: 1.6;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(-4px); }
        to { opacity: 1; transform: none; }
    }

    .product-card:hover .product-card-actions { opacity: 1; transform: translateY(0); }

.product-action-btn.chat {
    width: 28px; height: 28px; border-radius: 8px;
    display: flex; align-items: center; justify-content: center;
    background: rgba(255,255,255,0.95);
    border: 1px solid var(--border, #e5e7eb);
    color: var(--purple-main, #7c3aed);
    cursor: pointer;
    box-shadow: 0 2px 8px rgba(0,0,0,0.08);
    transition: background .15s, transform .12s;
}
.product-action-btn.chat:hover { background: var(--purple-main, #7c3aed); color: #fff; transform: scale(1.06); }

    </style>

</turbo-frame>