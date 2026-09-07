{{-- resources/views/userdash-partials/billing-card.blade.php --}}
@php
    $invoiceType  = $product->status === 'quoted' ? 'sampling' : 'production';
    $invoiceLabel = $invoiceType === 'sampling' ? 'Sampling Invoice' : 'Production Invoice';

    // Paid ⇔ the product has moved past billing into production.
    // This is the SAME source of truth the Faculty Dashboard uses
    // (faculty-billing.js: `isPaid = e.procurement_status === 'production'`).
    $isPaid   = $product->procurement_status === 'production';

    // Total amount = the quote total for this product (same value shown in the
    // invoice/receipt modal). Read from the matching quotation without changing
    // any controller/data flow. The helpers use the eager-loaded relation when
    // BillingController provided one, so this no longer costs 2 queries per
    // rendered card.
    $billTotal = $invoiceType === 'production'
        ? optional($product->latestProductionQuotation())->total_price
        : optional($product->latestQuotation())->total_price;
@endphp

<div class="product-card billing-row"
     data-view="list"
     data-product-id="{{ $product->id }}"
     data-name="{{ $product->name }}"
     data-invoice-type="{{ $invoiceType }}"
     data-paid="{{ $isPaid ? '1' : '0' }}">

    <label class="bill-cell bill-cell-check">
        <input type="checkbox" class="bill-check" onclick="event.stopPropagation();">
        <span class="bill-check-box"></span>
    </label>

    <div class="bill-cell bill-cell-product" data-label="Product">
        <div class="bill-thumb">
            @if($product->source_type === 'upload' && $product->isImage())
                <img src="{{ $product->fileUrl() }}" alt="{{ $product->name }}" loading="lazy">
            @elseif($product->source_type === 'upload' && $product->isPdf())
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#9ca3af" stroke-width="1.5"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/></svg>
            @elseif($product->source_type === 'techpack_builder' && $product->techpack_front_image)
                {{-- Same thumbnail as the Products tab: front image of the fit chosen
                     in the Tech Pack Builder. Falls back to the placeholder icon. --}}
                <img src="{{ $product->techpack_front_image }}" alt="{{ $product->name }}" loading="lazy"
                     onerror="this.style.display='none';this.nextElementSibling.style.display='';">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#a78bfa" stroke-width="1.5" style="display:none;"><path d="M12 20h9"/><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"/></svg>
            @else
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#a78bfa" stroke-width="1.5"><path d="M12 20h9"/><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"/></svg>
            @endif
        </div>
        <span class="bill-name" title="{{ $product->name }}">{{ $product->name }}</span>
    </div>

    <div class="bill-cell bill-cell-number" data-label="Product Number">#{{ $product->id }}</div>

    <div class="bill-cell bill-cell-qty" data-label="Qty">{{ $product->quantity ?? '—' }}</div>

    <div class="bill-cell bill-cell-date" data-label="Date">{{ optional($product->updated_at)->format('M, d Y') ?? '—' }}</div>

    <div class="bill-cell bill-cell-amount" data-label="Total Amount">
        {{ $billTotal !== null ? '$' . number_format((float) $billTotal, 2) : '—' }}
    </div>

    <div class="bill-cell bill-cell-invoice rq-wrapper" data-label="Invoice">
        @if($isPaid)
            <button type="button" class="bill-invoice-pill is-paid"
                onclick="viewReceipt({{ $product->id }}, '{{ $invoiceType }}')">Invoice Paid</button>
        @else
            <button type="button" class="bill-invoice-pill is-due"
                onclick="viewInvoice({{ $product->id }}, '{{ $invoiceType }}')">Pay Invoice</button>
        @endif
    </div>
</div>
