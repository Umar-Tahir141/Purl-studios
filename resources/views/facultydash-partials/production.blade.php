<turbo-frame id="production-panel" data-base-url="{{ route('faculty.dashboard.production') }}">

    <div class="toolbar">
        <div class="search-bar">
            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="#9ca3af" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
            <input type="text" id="facProductionSearch" placeholder="Search by product name or ID">
        </div>
    </div>

    @if($products->isEmpty())
        <div class="empty-state">
            <h4>No products in production</h4>
        </div>
    @else
        <div class="product-grid" id="facProductionGrid">
           @foreach($products as $product)
    @include('facultydash-partials.production-card', ['product' => $product])
@endforeach
        </div>
    @endif

    <style>
#panel-production .product-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
    gap: 16px;
    padding: 16px 0;
}
#panel-production .product-card {
    background: #fff;
    border: 1px solid var(--border);
    border-radius: 20px;
    overflow: hidden;
    position: relative;
    transition: box-shadow .18s, transform .15s;
    padding: 14px;
    cursor: pointer;
}
#panel-production .product-card:hover {
    box-shadow: 0 10px 26px rgba(92, 47, 212, 0.14);
    transform: translateY(-3px);
}
#panel-production .product-card-img {
    width: 100%;
    aspect-ratio: 1;
    background: #fff;
    border-radius: 14px;
    padding: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
    margin-bottom: 10px;
}
#panel-production .product-card-img img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    border-radius: 10px;
}
#panel-production .pdf-thumb, #panel-production .techpack-thumb {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 6px;
    color: var(--text-secondary);
    font-size: 11px;
    font-weight: 500;
}
#panel-production .product-card-body {
    padding: 14px 2px 0;
}
#panel-production .product-card-name {
    font-size: 14px;
    font-weight: 700;
    margin-bottom: 4px;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}
#panel-production .product-card-topid {
    font-size: 12px;
    font-weight: 600;
    color: var(--text-light, #9ca3af);
    margin-bottom: 10px;
}
#panel-production .product-card-category-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
    flex-wrap: wrap;
    margin-bottom: 4px;
}
#panel-production .product-card-category {
    font-size: 14px;
    font-weight: 800;
    letter-spacing: .3px;
    text-transform: uppercase;
    color: var(--text-primary, #111827);
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}
#panel-production .product-card-subname {
    font-size: 13px;
    color: var(--text-secondary, #6b7280);
    margin-bottom: 14px;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}
/* Product NAME is the headline on faculty cards (not the product type) */
#panel-production .product-card-category-row .product-card-name {
    flex: 1;
    min-width: 0;
    margin-bottom: 0;
    font-weight: 800;
}
#panel-production .product-card-badge {
    display: inline-flex;
    align-items: center;
    gap: 5px;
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
    width: fit-content;
    white-space: nowrap;
}
#panel-production .product-card-badge::before {
    content: '';
    width: 6px;
    height: 6px;
    border-radius: 50%;
    background: currentColor;
    flex-shrink: 0;
}
#panel-production .badge-pending { color: #6b7280; }
#panel-production .badge-review { color: #92400e; }
#panel-production .badge-quoted { color: #1d4ed8; }
#panel-production .badge-sampling { color: #92400e; }
#panel-production .badge-production { color: #166534; }
#panel-production .badge-quoting { color: #1d4ed8; }

#panel-production .product-card-list-meta { display: none; }

#panel-production .give-quote-wrapper {
    border-top: 1px solid var(--border);
    display: flex;
    justify-content: center;
    padding: 10px 12px;
}

#panel-production .rq-btn {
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
#panel-production .rq-btn::before {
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
#panel-production .rq-btn:not(.disabled):hover {
    color: #fff;
    transform: translateY(-1px);
}
#panel-production .rq-btn:not(.disabled):hover::before {
    transform: scale(5);
}
#panel-production .rq-btn.disabled {
    filter: grayscale(.25) brightness(.95);
    opacity: .38;
    cursor: not-allowed;
    pointer-events: none;
}

#panel-production .product-card-actions {
    position: absolute;
    top: 14px;
    right: 14px;
    display: flex;
    flex-direction: column;
    gap: 8px;
    opacity: 0;
    transform: translateX(6px);
    transition: opacity .18s ease, transform .18s ease;
    z-index: 10;
}
#panel-production .product-card:hover .product-card-actions {
    opacity: 1;
    transform: translateX(0);
}
#panel-production .product-action-btn {
    width: 32px;
    height: 32px;
    border-radius: 50%;
    border: none;
    background: #fff;
    color: var(--text-secondary, #6b7280);
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    box-shadow: 0 2px 10px rgba(0, 0, 0, .14);
    transition: background .15s ease, color .15s ease, transform .15s ease;
}
#panel-production .product-action-btn:hover {
    transform: scale(1.08);
}
#panel-production .product-action-btn.edit:hover {
    background: var(--purple-main, #7c3aed);
    color: #fff;
}
#panel-production .product-action-btn.download:hover {
    background: #2563eb;
    color: #fff;
}
#panel-production .product-action-btn.chat:hover {
    background: #16a34a;
    color: #fff;
}

/* MODALS */
.modal-overlay {
    position: fixed; inset: 0;
    background: rgba(0,0,0,0.45);
    z-index: 500;
    display: flex; align-items: start; justify-content: center; padding: 16px;
}
.modal-box {
    background: var(--card); border-radius: 16px; padding: 28px;
    width: 100%; max-width: 440px;
    box-shadow: 0 8px 40px rgba(0,0,0,0.18);
    animation: modalIn .2s ease;
}
@keyframes modalIn { from { transform:translateY(10px); opacity:0; } to { transform:none; opacity:1; } }
.modal-title { font-size:18px; font-weight:700; margin-bottom:16px; }

@media (max-width: 600px) {
    #panel-production .product-grid { grid-template-columns: repeat(2, 1fr); gap: 10px; }
}
</style>

</turbo-frame>