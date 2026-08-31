{{-- resources/views/userdash-partials/billing.blade.php --}}
<turbo-frame id="billing-panel">

<div class="proc-toolbar">
    <div class="search-bar" style="min-width:160px;max-width:280px;">
        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="#9ca3af" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
        <input type="text" id="billingSearch" placeholder="Search by product name or ID">
    </div>
</div>

@php
    // Same source of truth as before: paid ⇔ procurement_status === 'production'
    [$paidProducts, $unpaidProducts] = $billingProducts->partition(
        fn ($p) => $p->procurement_status === 'production'
    );
@endphp

@if($billingProducts->isEmpty())
    <div class="empty-state">
        <h4>No invoices yet!</h4>
        <p>Once faculty sends a sampling quote, the invoice will appear here.</p>
    </div>
@else

    {{-- ── UNPAID ──────────────────────────────────────────────────── --}}
    <div class="billing-section" id="billing-section-unpaid">
        <div class="billing-section-header" onclick="toggleBillingSection('unpaid')">
            <div>
                <h3 class="billing-section-title">Unpaid Invoices</h3>
                <p class="billing-section-count" id="billing-count-unpaid">
                    {{ $unpaidProducts->count() }} {{ Str::plural('invoice', $unpaidProducts->count()) }}
                </p>
            </div>
            <button type="button" class="billing-section-toggle is-open" id="billing-toggle-unpaid" aria-expanded="true">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 12 15 18 9"/></svg>
            </button>
        </div>
        <div class="billing-section-divider"></div>
        <div class="billing-section-body" id="billing-grid-unpaid">
            @if($unpaidProducts->isEmpty())
                <div class="billing-section-empty">No unpaid invoices — you're all caught up!</div>
            @else
                <div class="product-grid">
                    @foreach($unpaidProducts as $product)
                        @include('userdash-partials.billing-card', ['product' => $product])
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    {{-- ── PAID ────────────────────────────────────────────────────── --}}
    <div class="billing-section" id="billing-section-paid">
        <div class="billing-section-header" onclick="toggleBillingSection('paid')">
            <div>
                <h3 class="billing-section-title">Paid Invoices</h3>
                <p class="billing-section-count" id="billing-count-paid">
                    {{ $paidProducts->count() }} {{ Str::plural('invoice', $paidProducts->count()) }}
                </p>
            </div>
            <button type="button" class="billing-section-toggle" id="billing-toggle-paid" aria-expanded="false">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 12 15 18 9"/></svg>
            </button>
        </div>
        <div class="billing-section-divider"></div>
        <div class="billing-section-body collapsed" id="billing-grid-paid">
            @if($paidProducts->isEmpty())
                <div class="billing-section-empty">No paid invoices yet.</div>
            @else
                <div class="product-grid">
                    @foreach($paidProducts as $product)
                        @include('userdash-partials.billing-card', ['product' => $product])
                    @endforeach
                </div>
            @endif
        </div>
    </div>
@endif

{{-- INVOICE / RECEIPT MODAL (unchanged) --}}
<div class="modal-overlay" id="modal-invoice" style="display:none;">
    <div class="modal-box qr-modal-box" style="position:relative;">
        <div class="qr-modal-head">
            <h3 class="modal-title" style="margin:0;">Production Invoice</h3>
            <button class="qr-close-btn" onclick="closeInvoice()">✕</button>
        </div>
        <div id="invoice-watermark" style="display:none;position:absolute;top:50%;left:50%;transform:translate(-50%,-50%) rotate(-25deg);font-size:72px;font-weight:800;color:rgba(34,197,94,.12);pointer-events:none;z-index:10;letter-spacing:4px;text-transform:uppercase;border:4px solid rgba(34,197,94,.12);padding:12px 32px;border-radius:8px;">
            PAID
        </div>
        <div id="invoice-body" style="position:relative;z-index:5;"></div>
    </div>
</div>

</turbo-frame>