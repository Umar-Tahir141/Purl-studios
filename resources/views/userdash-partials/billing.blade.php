{{-- resources/views/userdash-partials/billing.blade.php --}}
<turbo-frame id="billing-panel">

    {{-- @vite([
    'resources/css/userdashboard-css/sharedstyles.css',
    // 'resources/js/userdashboard-js/billing-panel.js',
]) --}}

<div class="proc-toolbar">
    <div class="search-bar" style="min-width:160px;max-width:280px;">
        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="#9ca3af" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
        <input type="text" id="billingSearch" placeholder="Search by product name or ID">
    </div>
</div>

@if($billingProducts->isEmpty())
    <div class="empty-state">
        <h4>No invoices yet!</h4>
        <p>Once faculty sends a sampling quote, the invoice will appear here.</p>
    </div>
@else
    <div class="product-grid" id="billing-grid">
        @foreach($billingProducts as $product)
            @include('userdash-partials.billing-card', ['product' => $product])
        @endforeach
    </div>
@endif

{{-- INVOICE / RECEIPT MODAL --}}
<div class="modal-overlay" id="modal-invoice" style="display:none;">
    <div class="modal-box qr-modal-box" style="position:relative;">
        <div class="qr-modal-head">
            <h3 class="modal-title" style="margin:0;">Production Invoice</h3>
            <button class="qr-close-btn" onclick="closeInvoice()">✕</button>
        </div>

        {{-- PAID watermark — reuses the exact treatment from the Faculty Dashboard.
             Hidden by default; shown only when a paid receipt is rendered. --}}
        <div id="invoice-watermark" style="display:none;position:absolute;top:50%;left:50%;transform:translate(-50%,-50%) rotate(-25deg);font-size:72px;font-weight:800;color:rgba(34,197,94,.12);pointer-events:none;z-index:10;letter-spacing:4px;text-transform:uppercase;border:4px solid rgba(34,197,94,.12);padding:12px 32px;border-radius:8px;">
            PAID
        </div>

        <div id="invoice-body" style="position:relative;z-index:5;"></div>
    </div>
</div>


</turbo-frame>