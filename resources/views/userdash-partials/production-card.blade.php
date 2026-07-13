{{-- resources/views/userdash-partials/production-card.blade.php --}}
<div class="product-card"
     data-product-id="{{ $product->id }}"
     data-name="{{ $product->name }}"
     data-production-status="{{ $product->production_status }}">

    <div class="product-card-img">
        @if($product->source_type === 'upload' && $product->isImage())
            <img src="{{ $product->fileUrl() }}" alt="{{ $product->name }}" loading="lazy">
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
        <span class="product-card-badge js-production-badge {{ $product->production_status_class }}">
            {{ $product->production_status_label }}
        </span>
    </div>

    <div class="rq-wrapper" style="padding:15px 0; display:flex; justify-content:center;">
        <button class="rq-btn pq-btn pq-btn--sampling"
    onclick="viewTracking({{ $product->id }}, 'production')">VIEW PROD STATUS</button>
    </div>
</div>