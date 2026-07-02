{{-- resources/views/facultydash-partials/product-card.blade.php --}}
<div class="product-card"
     data-product-id="{{ $product->id }}"
     data-name="{{ $product->name }}"
     data-type="{{ $product->product_type }}"
     data-gender="{{ $product->gender }}"
     data-user-id="{{ $product->user_id }}">

    {{-- List-view only columns (hidden in grid view via CSS) --}}
    <div class="product-card-list-meta">
        <div class="lv-col lv-name">
            <div class="product-card-img lv-thumb">
                @if($product->source_type === 'upload' && $product->isImage())
                    <img src="{{ $product->fileUrl() }}" alt="{{ $product->name }}" loading="lazy">
                @else
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#9ca3af" stroke-width="1.5"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/></svg>
                @endif
            </div>
            <div>
                <div class="lv-name-text">{{ $product->name }}</div>
                <div class="lv-sku">ID #{{ $product->id }}</div>
            </div>
        </div>
        <div class="lv-col">{{ $product->product_type ?? '—' }}</div>
        <div class="lv-col">
    <div style="font-size:13px;font-weight:500;color:var(--text-primary);">
        {{ trim(($product->user->profile->first_name ?? '') . ' ' . ($product->user->profile->last_name ?? '')) ?: 'Unknown' }}
    </div>
    <div style="font-size:11px;color:var(--text-light);">
        {{ $product->user->email ?? '—' }}
    </div>
</div>
        <div class="lv-col">{{ $product->updated_at?->diffForHumans() }}</div>
        <div class="lv-col">
            @if($product->status === 'complete')
                <span class="product-card-badge badge-complete">
                    <svg width="9" height="9" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><polyline points="20 6 9 17 4 12"/></svg>
                    Complete
                </span>
            @else
                <span class="product-card-badge badge-draft">
                    <svg width="9" height="9" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 0 0-2 2v14"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4L18.5 2.5z"/></svg>
                    Pending
                </span>
            @endif
        </div>
    </div>

    {{-- Image area --}}
    <div class="product-card-img">
        @if($product->source_type === 'upload')
            @if($product->isImage())
                <img src="{{ $product->fileUrl() }}" alt="{{ $product->name }}" loading="lazy">
            @elseif($product->isPdf())
                <div class="pdf-thumb">
                    <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="#9ca3af" stroke-width="1.5"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
                    <span>PDF File</span>
                </div>
            @else
                <div class="pdf-thumb">
                    <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="#9ca3af" stroke-width="1.5"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
                    <span>File</span>
                </div>
            @endif
        @else
            <div class="techpack-thumb">
                <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="#a78bfa" stroke-width="1.5"><path d="M12 20h9"/><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"/></svg>
                <span>Tech Pack</span>
            </div>
        @endif
    </div>

    {{-- Card body --}}
    <div class="product-card-body">
        <div class="product-card-name" title="{{ $product->name }}">{{ $product->name }}</div>
        <div class="product-card-type">{{ $product->product_type ?? '—' }} · #{{ $product->id }}</div>
        <div class="product-card-owner">
    <div style="font-size:12px;font-weight:600;color:var(--text-primary);white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">
        {{ trim(($product->user->profile->first_name ?? '') . ' ' . ($product->user->profile->last_name ?? '')) ?: 'Unknown' }}
    </div>
    <div style="font-size:11px;color:var(--text-light);white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">
        {{ $product->user->email ?? '—' }}
    </div>
</div>
        @if($product->status === 'complete')
            <span class="product-card-badge badge-complete">
                <svg width="9" height="9" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><polyline points="20 6 9 17 4 12"/></svg>
                Complete
            </span>
        @else
            <span class="product-card-badge badge-draft">
                <svg width="9" height="9" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 0 0-2 2v14"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4L18.5 2.5z"/></svg>
                Pending
            </span>
        @endif
    </div>
</div>
