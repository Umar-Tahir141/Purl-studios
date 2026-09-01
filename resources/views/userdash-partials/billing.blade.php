{{-- resources/views/userdash-partials/billing.blade.php --}}
<turbo-frame id="billing-panel" data-billing-view="grid">

<div class="proc-toolbar">
    <div class="search-bar" style="min-width:160px;max-width:280px;">
        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="#9ca3af" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
        <input type="text" id="billingSearch" placeholder="Search by product name or ID">
    </div>

    {{-- View switcher — grid (cards) ⇄ list (table rows). Both views render the
         same products from the same data; the choice is remembered per device. --}}
    <div class="billing-viewswitch" id="billingViewSwitch" role="group" aria-label="Billing view">
        <button type="button" class="billing-viewbtn is-active" data-view="grid"
                id="billingViewGridBtn" aria-pressed="true" title="Grid view">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/></svg>
            <span>Grid</span>
        </button>
        <button type="button" class="billing-viewbtn" data-view="list"
                id="billingViewListBtn" aria-pressed="false" title="List view">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="8" y1="6" x2="21" y2="6"/><line x1="8" y1="12" x2="21" y2="12"/><line x1="8" y1="18" x2="21" y2="18"/><line x1="3" y1="6" x2="3.01" y2="6"/><line x1="3" y1="12" x2="3.01" y2="12"/><line x1="3" y1="18" x2="3.01" y2="18"/></svg>
            <span>List</span>
        </button>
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
                <div class="billing-view billing-view-grid" data-view="grid">
                    <div class="product-grid billing-cards">
                        @foreach($unpaidProducts as $product)
                            @include('userdash-partials.billing-card-grid', ['product' => $product])
                        @endforeach
                    </div>
                </div>
                <div class="billing-view billing-view-list" data-view="list">
                    @include('userdash-partials.billing-table-head')
                    <div class="product-grid billing-table">
                        @foreach($unpaidProducts as $product)
                            @include('userdash-partials.billing-card', ['product' => $product])
                        @endforeach
                    </div>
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
                <div class="billing-view billing-view-grid" data-view="grid">
                    <div class="product-grid billing-cards">
                        @foreach($paidProducts as $product)
                            @include('userdash-partials.billing-card-grid', ['product' => $product])
                        @endforeach
                    </div>
                </div>
                <div class="billing-view billing-view-list" data-view="list">
                    @include('userdash-partials.billing-table-head')
                    <div class="product-grid billing-table">
                        @foreach($paidProducts as $product)
                            @include('userdash-partials.billing-card', ['product' => $product])
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </div>
@endif

{{-- INVOICE / RECEIPT MODAL — chrome is built entirely by renderInvoice() --}}
<div class="modal-overlay" id="modal-invoice" style="display:none;">
    <div class="modal-box inv-modal-box" style="position:relative;padding:0;">
        <div id="invoice-body"></div>
    </div>
</div>

</turbo-frame>