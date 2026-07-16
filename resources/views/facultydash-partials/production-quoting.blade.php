<turbo-frame id="production-quote-panel" data-base-url="{{ route('faculty.dashboard.production-quoting') }}">

    <div class="toolbar">
        <div class="search-bar">
            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="#9ca3af" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
            <input type="text" id="facProdQuoteSearch" placeholder="Search by product name or ID">
        </div>
    </div>

   <div id="faculty-products-main-screen">
        @if($products->isEmpty())
            <div class="empty-state">
                <h4>No products awaiting a production quote</h4>
            </div>
        @else
            <div class="product-grid" id="facProdQuoteGrid">
                @foreach($products as $product)
                    @include('facultydash-partials.product-card', ['product' => $product])
                @endforeach
            </div>
        @endif
    </div>

    <div id="quote-builder-screen" style="display:none;"></div>

     <style>
    #panel-production-quoting .product-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(180px, 1fr));
        gap: 16px;
        padding: 4px 0;
    }
    #panel-production-quoting .product-card {
        background: var(--card);
        border: 1px solid var(--border);
        border-radius: 12px;
        overflow: hidden;
        position: relative;
        transition: box-shadow .18s, transform .15s;
    }
    #panel-production-quoting .product-card:hover {
        box-shadow: 0 4px 18px rgba(92,47,212,0.12);
        transform: translateY(-2px);
    }
    #panel-production-quoting .product-card-img {
        width: 100%; aspect-ratio: 1;
        background: var(--bg); display: flex; align-items: center; justify-content: center; overflow: hidden;
    }
    #panel-production-quoting .product-card-img img { width:100%; height:100%; object-fit:contain; }
    #panel-production-quoting .pdf-thumb, #panel-production-quoting .techpack-thumb {
        display: flex; flex-direction: column; align-items: center; justify-content: center;
        gap: 6px; color: var(--text-secondary); font-size: 11px; font-weight: 500;
    }
    #panel-production-quoting .product-card-body { padding: 12px; }
    #panel-production-quoting .product-card-name { font-size:13px; font-weight:600; margin-bottom:3px; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; }
    #panel-production-quoting .product-card-type { font-size:11px; color:var(--text-secondary); margin-bottom:6px; }
    #panel-production-quoting .product-card-owner { font-size:11px; color:var(--purple-main); font-weight:600; margin-bottom:8px; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; }
    #panel-production-quoting .product-card-badge { display:inline-flex; align-items:center; width: fit-content; gap:4px; font-size:10px; font-weight:600; border-radius:20px; padding:2px 8px; }
    #panel-production-quoting .badge-pending    { background:#f3f4f6; color:#6b7280; }
    #panel-production-quoting .badge-review     { background:#fef3c7; color:#92400e; }
    #panel-production-quoting .badge-quoted     { background:#dbeafe; color:#1d4ed8; }
    #panel-production-quoting .badge-sampling   { background:#fef3c7; color:#92400e; }
    #panel-production-quoting .badge-production { background:#dcfce7; color:#166534; }
    #panel-production-quoting .badge-quoting    { background:#dbeafe; color:#1d4ed8; }

    #panel-production-quoting .product-card-list-meta { display: none; }

    #panel-production-quoting .give-quote-wrapper { border-top:1px solid var(--border); display:flex; justify-content:center; }
    #panel-production-quoting .give-quote-btn {
        padding: 10px 12px; font-size: 12px; font-weight: 600;
        border: none; background: var(--purple-main);
        color: #fff; cursor: pointer; width: 100%;
        text-transform: uppercase; letter-spacing: 0.5px;
        transition: opacity .15s;
    }
    #panel-production-quoting .give-quote-btn:hover:not(:disabled) { opacity: 0.9; }
    #panel-production-quoting .give-quote-btn:disabled { opacity: 0.5; cursor: not-allowed; }

    #panel-production-quoting .product-card-actions {
        position: absolute; top: 8px; right: 8px;
        display: flex; gap: 6px;
        opacity: 0; transition: opacity .18s; z-index: 10;
    }
    #panel-production-quoting .product-card:hover .product-card-actions { opacity: 1; }
    #panel-production-quoting .product-action-btn {
        width: 30px; height: 30px; border-radius: 8px; border: none;
        cursor: pointer; display: flex; align-items: center; justify-content: center;
        transition: background .15s;
    }
    #panel-production-quoting .product-action-btn.edit     { background: #fff; color: var(--purple-main); box-shadow: 0 1px 6px rgba(0,0,0,.12); }
    #panel-production-quoting .product-action-btn.download { background: #fff; color: #2563eb; box-shadow: 0 1px 6px rgba(0,0,0,.12); }

    @media (max-width: 600px) {
        #panel-production-quoting .product-grid { grid-template-columns: repeat(2, 1fr); gap: 10px; }
    }
    </style>

</turbo-frame>