{{-- resources/views/userdash-partials/billing-card.blade.php --}}
@php
    $invoiceType  = $product->status === 'quoted' ? 'sampling' : 'production';
    $invoiceLabel = $invoiceType === 'sampling' ? 'Sampling Invoice' : 'Production Invoice';

    // Paid ⇔ the product has moved past billing into production.
    // This is the SAME source of truth the Faculty Dashboard uses
    // (faculty-billing.js: `isPaid = e.procurement_status === 'production'`).
    $isPaid   = $product->procurement_status === 'production';
    $payLabel = $isPaid ? 'Paid' : 'Pending Payment';
    $payClass = $isPaid ? 'badge-production' : 'badge-review';
@endphp

<div class="product-card"
     data-product-id="{{ $product->id }}"
     data-name="{{ $product->name }}"
     data-invoice-type="{{ $invoiceType }}"
     data-paid="{{ $isPaid ? '1' : '0' }}">

     <div class="product-card-actions">
        <button type="button" class="product-action-btn chat" title="Chat about this product"
                onclick="event.stopPropagation(); ChatApp.startProductChat({{ $product->id }})">
            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
        </button>
    </div>

    <div class="product-card-img">
        @if($product->source_type === 'upload' && $product->isImage())
            <img src="{{ $product->fileUrl() }}" alt="{{ $product->name }}" loading="lazy">
        @elseif($product->source_type === 'upload' && $product->isPdf())
            <div class="pdf-thumb">
                <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="#9ca3af" stroke-width="1.5"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/></svg>
                <span>PDF File</span>
            </div>
        @else
            <div class="techpack-thumb">
                <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="#a78bfa" stroke-width="1.5"><path d="M12 20h9"/><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"/></svg>
                <span>Tech Pack</span>
            </div>
        @endif
    </div>

    <div class="product-card-body">
        <div class="product-card-name" title="{{ $product->name }}">{{ $product->name }}</div>
        <div class="product-card-type-row">
            <span class="product-card-type">{{ $product->product_type ?? '—' }}</span>
            <span class="product-card-id">#{{ $product->id }}</span>
        </div>
        <span class="product-card-badge badge-quoting">{{ $invoiceLabel }}</span>
        <span class="product-card-badge {{ $payClass }}">{{ $payLabel }}</span>
    </div>

    <div class="rq-wrapper" style="padding:15px 0; display:flex; justify-content:center;">
        @if($isPaid)
            {{-- Paid → open the SAME invoice/receipt renderer with the PAID watermark --}}
            <button style="width:100%; border-top-right-radius:8px"
                class="rq-btn pq-btn pq-btn--billing"
                onclick="viewReceipt({{ $product->id }}, '{{ $invoiceType }}')">VIEW RECEIPT</button>
        @else
            {{-- Pending payment → unchanged existing behavior --}}
            <button style="width:100%; border-top-right-radius:8px"
                class="rq-btn pq-btn pq-btn--billing"
                onclick="viewInvoice({{ $product->id }}, '{{ $invoiceType }}')">VIEW INVOICE</button>
        @endif
    </div>
</div>