<turbo-frame id="billing-panel" data-base-url="{{ route('admin.billing') }}">

    @php
        $paidCount = $invoices->where('paid', true)->count();
        $pendingCount = $invoices->where('paid', false)->count();
        $paidTotal = $invoices->where('paid', true)->sum('total');
        $pendingTotal = $invoices->where('paid', false)->sum('total');
    @endphp

    <div class="ab-summary-grid">
        <div class="ab-summary-card ab-summary-green">
            <div class="ab-summary-label">Paid Total</div>
            <div class="ab-summary-value">${{ number_format($paidTotal, 2) }}</div>
        </div>
        <div class="ab-summary-card ab-summary-amber">
            <div class="ab-summary-label">Pending Total</div>
            <div class="ab-summary-value">${{ number_format($pendingTotal, 2) }}</div>
        </div>
        <div class="ab-summary-card ab-summary-emerald">
            <div class="ab-summary-label">Paid Invoices</div>
            <div class="ab-summary-value">{{ $paidCount }}</div>
        </div>
        <div class="ab-summary-card ab-summary-red">
            <div class="ab-summary-label">Pending Invoices</div>
            <div class="ab-summary-value">{{ $pendingCount }}</div>
        </div>
    </div>

    <div class="toolbar">
        <div class="search-bar">
            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="#9ca3af" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
            <input type="text" id="abBillingSearch" placeholder="Search by product name, ID, or brand">
        </div>
        <button type="button" class="filter-pill active" data-ab-filter="status" data-ab-value="">All</button>
        <button type="button" class="filter-pill" data-ab-filter="status" data-ab-value="1">Paid</button>
        <button type="button" class="filter-pill" data-ab-filter="status" data-ab-value="0">Pending</button>
        <span style="width:1px;height:22px;background:var(--border);margin:0 4px;"></span>
        <button type="button" class="filter-pill active" data-ab-filter="type" data-ab-value="">All Types</button>
        <button type="button" class="filter-pill" data-ab-filter="type" data-ab-value="sampling">Sampling</button>
        <button type="button" class="filter-pill" data-ab-filter="type" data-ab-value="production">Production</button>
    </div>

    @if($invoices->isEmpty())
        <div class="empty-state">
            <h4>No invoices yet</h4>
            <p>Invoices will appear here once a sample or production quote is sent.</p>
        </div>
    @else
        <div class="product-grid" id="abBillingGrid">
            @foreach($invoices as $inv)
                @include('admindash-partials.billing-invoice-card', [
                    'product' => $inv['product'],
                    'type'    => $inv['type'],
                    'total'   => $inv['total'],
                    'paid'    => $inv['paid'],
                ])
            @endforeach
        </div>
        <div class="ac-empty-hint" id="abNoResults" style="display:none;">No invoices match your search/filters.</div>
    @endif

    {{-- Admin Invoice Modal --}}
    <div class="modal-overlay" id="modal-ab-invoice" style="display:none;" onclick="if(event.target===this) closeAdminInvoice()">
        <div class="modal-card qr-modal-box" style="max-width:520px;position:relative;">
            <div class="qr-modal-head">
                <h3 id="ab-invoice-title" style="margin:0;">Invoice</h3>
                <button class="qr-close-btn" onclick="closeAdminInvoice()" aria-label="Close">×</button>
            </div>
            {{-- PAID watermark --}}
            <div id="ab-invoice-watermark" style="display:none;position:absolute;top:50%;left:50%;transform:translate(-50%,-50%) rotate(-25deg);font-size:72px;font-weight:800;color:rgba(34,197,94,.12);pointer-events:none;z-index:10;letter-spacing:4px;text-transform:uppercase;border:4px solid rgba(34,197,94,.12);padding:12px 32px;border-radius:8px;">
                PAID
            </div>
            <div id="ab-invoice-body" style="position:relative;z-index:5;"></div>
        </div>
    </div>

</turbo-frame>