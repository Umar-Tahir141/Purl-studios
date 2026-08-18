<turbo-frame id="sampling-panel" data-base-url="{{ route('faculty.dashboard.sampling') }}">

    <div class="toolbar">
        <div class="search-bar">
            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="#9ca3af" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
            <input type="text" id="facSamplingSearch" placeholder="Search by product name or ID">
        </div>
    </div>

    @if($products->isEmpty())
        <div class="empty-state">
            <h4>No products in sampling</h4>
        </div>
    @else
        <div class="product-grid" id="facSamplingGrid">
          @foreach($products as $product)
    @include('facultydash-partials.sample-card', ['product' => $product])
@endforeach
        </div>
    @endif

     <style>
#panel-sampling .product-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
    gap: 16px;
    padding: 4px 0;
}
#panel-sampling .product-card {
    background: var(--card);
    border: 1px solid var(--border);
    border-radius: 12px;
    overflow: hidden;
    position: relative;
    transition: box-shadow .18s, transform .15s;
}
#panel-sampling .product-card:hover {
    box-shadow: 0 4px 18px rgba(92,47,212,0.12);
    transform: translateY(-2px);
}
#panel-sampling .product-card-img {
    width: 100%; aspect-ratio: 1;
    background: var(--bg); display: flex; align-items: center; justify-content: center; overflow: hidden;
}
#panel-sampling .product-card-img img { width:100%; height:100%; object-fit:cover; }
#panel-sampling .pdf-thumb, #panel-sampling .techpack-thumb {
    display: flex; flex-direction: column; align-items: center; justify-content: center;
    gap: 6px; color: var(--text-secondary); font-size: 11px; font-weight: 500;
}
#panel-sampling .product-card-body { padding: 12px; }
#panel-sampling .product-card-name { font-size:13px; font-weight:600; margin-bottom:3px; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; }
#panel-sampling .product-card-type { font-size:11px; color:var(--text-secondary); margin-bottom:6px; }
#panel-sampling .product-card-owner { font-size:11px; color:var(--purple-main); font-weight:600; margin-bottom:8px; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; }
#panel-sampling .product-card-badge { display:inline-flex; align-items:center; width: fit-content; gap:4px; font-size:10px; font-weight:600; border-radius:20px; padding:2px 8px; }
#panel-sampling .badge-pending    { background:#f3f4f6; color:#6b7280; }
#panel-sampling .badge-review     { background:#fef3c7; color:#92400e; }
#panel-sampling .badge-quoted     { background:#dbeafe; color:#1d4ed8; }
#panel-sampling .badge-sampling   { background:#fef3c7; color:#92400e; }
#panel-sampling .badge-production { background:#dcfce7; color:#166534; }
#panel-sampling .badge-quoting    { background:#dbeafe; color:#1d4ed8; }

#panel-sampling .product-card-list-meta { display: none; }

#panel-sampling .give-quote-wrapper { border-top:1px solid var(--border); display:flex; justify-content:center; }
#panel-sampling .give-quote-btn {
    padding: 10px 12px; font-size: 12px; font-weight: 600;
    border: none; background: var(--purple-main);
    color: #fff; cursor: pointer; width: 100%;
    text-transform: uppercase; letter-spacing: 0.5px;
    transition: opacity .15s;
}
#panel-sampling .give-quote-btn:hover:not(:disabled) { opacity: 0.9; }
#panel-sampling .give-quote-btn:disabled { opacity: 0.5; cursor: not-allowed; }

#panel-sampling .product-card-actions {
    position: absolute; top: 8px; right: 8px;
    display: flex; gap: 6px;
    opacity: 0; transition: opacity .18s; z-index: 10;
}
#panel-sampling .product-card:hover .product-card-actions { opacity: 1; }
#panel-sampling .product-action-btn {
    width: 30px; height: 30px; border-radius: 8px; border: none;
    cursor: pointer; display: flex; align-items: center; justify-content: center;
    transition: background .15s;
}
#panel-sampling .product-action-btn.edit     { background: #fff; color: var(--purple-main); box-shadow: 0 1px 6px rgba(0,0,0,.12); }
#panel-sampling .product-action-btn.download { background: #fff; color: #2563eb; box-shadow: 0 1px 6px rgba(0,0,0,.12); }

@media (max-width: 600px) {
    #panel-sampling .product-grid { grid-template-columns: repeat(2, 1fr); gap: 10px; }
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

/* MODALS — move to global layout, e.g. resources/views/layouts/faculty.blade.php <head> or a shared modals.css */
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

#modal-quote-builder .modal-box { max-width: 680px; }

@keyframes modalIn { from { transform:translateY(10px); opacity:0; } to { transform:none; opacity:1; } }
.modal-title { font-size:18px; font-weight:700; margin-bottom:16px; }




</style>

</turbo-frame>