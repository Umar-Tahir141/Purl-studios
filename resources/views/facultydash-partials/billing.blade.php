<turbo-frame id="billing-panel" data-base-url="{{ route('faculty.dashboard.billing') }}">

    <div class="toolbar">
        <div class="search-bar">
            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="#9ca3af" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
            <input type="text" id="facBillingSearch" placeholder="Search by product name or ID">
        </div>
    </div>

    @if($invoices->isEmpty())
        <div class="empty-state">
            <h4>No invoices yet</h4>
            <p>Invoices will appear here once a sample or production quote is sent.</p>
        </div>
    @else
        <div class="product-grid" id="facBillingGrid">
            @foreach($invoices as $inv)
                @include('facultydash-partials.billing-invoice-card', [
                    'product' => $inv['product'],
                    'type'    => $inv['type'],
                    'total'   => $inv['total'],
                    'paid'    => $inv['paid'],
                ])
            @endforeach
        </div>
    @endif

    {{-- Faculty Invoice Modal --}}
    <div class="modal-overlay" id="modal-fac-invoice" style="display:none;" onclick="if(event.target===this) closeFacultyInvoice()">
        <div class="modal-card" style="max-width:520px;position:relative;">
            <button class="modal-close" onclick="closeFacultyInvoice()" aria-label="Close">×</button>
            <div class="modal-header">
                <h3 id="fac-invoice-title">Invoice</h3>
            </div>
            {{-- PAID watermark --}}
            <div id="fac-invoice-watermark" style="display:none;position:absolute;top:50%;left:50%;transform:translate(-50%,-50%) rotate(-25deg);font-size:72px;font-weight:800;color:rgba(34,197,94,.12);pointer-events:none;z-index:10;letter-spacing:4px;text-transform:uppercase;border:4px solid rgba(34,197,94,.12);padding:12px 32px;border-radius:8px;">
                PAID
            </div>
            <div id="fac-invoice-body" style="position:relative;z-index:5;"></div>
        </div>
    </div>

     @include('facultydash-partials.shared-styles')

</turbo-frame>  