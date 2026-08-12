{{-- resources/views/admindash-partials/billing-invoice-card.blade.php --}}
@php
    $badgeLabel = $type === 'sampling' ? 'Sampling Invoice' : 'Production Invoice';
    $payLabel   = $paid ? 'Paid' : 'Pending Payment';
    $payClass   = $paid ? 'badge-production' : 'badge-review';

    $procLabel  = $product->procurement_status_label;
    $procClass  = $product->procurement_status_class;

    $trackLabel = $type === 'sampling'
        ? $product->sampling_status_label
        : $product->production_status_label;
    $trackClass = $type === 'sampling'
        ? $product->sampling_status_class
        : $product->production_status_class;
@endphp

<div class="product-card"
     data-product-id="{{ $product->id }}"
     data-invoice-type="{{ $type }}"
     data-name="{{ $product->name }}"
     data-paid="{{ $paid ? '1' : '0' }}"
     data-procurement-status="{{ $product->procurement_status }}">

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
        <div class="product-card-owner">
            {{ trim(($product->user->profile->first_name ?? '') . ' ' . ($product->user->profile->last_name ?? '')) ?: 'Unknown' }}
            <span class="ab-owner-email">{{ $product->user->email ?? '' }}</span>
        </div>

        <div class="ab-badge-row">
            <span class="product-card-badge badge-quoting">{{ $badgeLabel }}</span>
            <span class="product-card-badge {{ $payClass }}">{{ $payLabel }}</span>
        </div>
        <div class="ab-badge-row">
            <span class="product-card-badge {{ $procClass }}" title="Procurement status">{{ $procLabel }}</span>
            <span class="product-card-badge {{ $trackClass }}" title="{{ ucfirst($type) }} tracking stage">{{ $trackLabel }}</span>
        </div>
    </div>

    <div class="rq-wrapper">
        <button class="rq-btn"
                onclick="viewAdminInvoice({{ $product->id }}, '{{ $type }}')">
            VIEW RECEIPT
        </button>
    </div>
</div>