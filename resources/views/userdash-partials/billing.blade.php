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

{{-- INVOICE MODAL --}}
<div class="modal-overlay" id="modal-invoice" style="display:none;">
    <div class="modal-box qr-modal-box">
        <div class="qr-modal-head">
            <h3 class="modal-title" style="margin:0;">Production Invoice</h3>
            <button class="qr-close-btn" onclick="closeInvoice()">✕</button>
        </div>
        <div id="invoice-body"></div>
    </div>
</div>


</turbo-frame>