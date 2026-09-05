@php
    $badgeLabel = $type === 'sampling' ? 'Sampling Invoice' : 'Production Invoice';
    $payLabel   = $paid ? 'Paid' : 'Pending Payment';
    $payClass   = $paid ? 'badge-production' : 'badge-review';
@endphp
<div class="product-card"
     data-product-id="{{ $product->id }}"
     data-invoice-type="{{ $type }}"
     data-name="{{ $product->name }}">

    <div class="product-card-img">
        @if($product->source_type === 'upload' && $product->isImage())
            <img src="{{ $product->fileUrl() }}" alt="{{ $product->name }}" loading="lazy">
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
        <div class="product-card-topid">#{{ $product->id }}</div>
        <div class="product-card-category-row">
            <div class="product-card-name" title="{{ $product->name }}">{{ $product->name }}</div>
            <span class="product-card-badge badge-quoting">{{ $badgeLabel }}</span>
        </div>
        <div class="product-card-subname">
            {{ trim(($product->user->profile->first_name ?? '') . ' ' . ($product->user->profile->last_name ?? '')) ?: 'Unknown' }}
        </div>
        <span class="product-card-badge {{ $payClass }}">{{ $payLabel }}</span>
    </div>

    <div class="give-quote-wrapper">
        @if($paid)
            <button type="button" class="rq-btn rq-btn--production"
                    onclick="event.stopPropagation(); viewFacultyInvoice({{ $product->id }}, '{{ $type }}')">
                VIEW RECEIPT
            </button>
        @else
            <button type="button" class="rq-btn rq-btn--pending disabled">
                PENDING PAYMENT
            </button>
        @endif
    </div>
</div>