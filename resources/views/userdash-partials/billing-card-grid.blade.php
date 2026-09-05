{{-- resources/views/userdash-partials/billing-card-grid.blade.php --}}
{{-- GRID (card) view of a billing invoice. Same data + same handlers as the
     list row in billing-card.blade.php — only the presentation differs. --}}
@php
    $invoiceType  = $product->status === 'quoted' ? 'sampling' : 'production';
    $invoiceLabel = $invoiceType === 'sampling' ? 'Sampling Invoice' : 'Production Invoice';

    // Paid ⇔ the product has moved past billing into production.
    // SAME source of truth the Faculty Dashboard uses.
    $isPaid = $product->procurement_status === 'production';
@endphp

<div class="product-card billing-gridcard"
     data-view="grid"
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
        @elseif($product->source_type === 'techpack_builder' && $product->techpack_front_image)
            {{-- Same thumbnail as the Products tab: the front image of the fit
                 chosen in the Tech Pack Builder intake form. Falls back to the
                 "Tech Pack" placeholder if the image fails to load. --}}
            <img src="{{ $product->techpack_front_image }}" alt="{{ $product->name }}" loading="lazy"
                 onerror="this.style.display='none';this.nextElementSibling.style.display='flex';">
            <div class="techpack-thumb" style="display:none;">
                <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="#a78bfa" stroke-width="1.5"><path d="M12 20h9"/><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"/></svg>
                <span>Tech Pack</span>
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
    </div>

    <div class="rq-wrapper" style="padding:15px 0; display:flex; justify-content:center;">
        @if($isPaid)
            <button style="width:100%;" class="rq-btn pq-btn pq-btn--billing"
                onclick="viewReceipt({{ $product->id }}, '{{ $invoiceType }}')">VIEW RECEIPT</button>
        @else
            <button style="width:100%;" class="rq-btn pq-btn pq-btn--billing"
                onclick="viewInvoice({{ $product->id }}, '{{ $invoiceType }}')">VIEW INVOICE</button>
        @endif
    </div>
</div>
