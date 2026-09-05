{{-- resources/views/facultydash-partials/sample-card.blade.php --}}
<div class="product-card"
     data-product-id="{{ $product->id }}"
     data-name="{{ $product->name }}"
     data-sampling-status="{{ $product->sampling_status ?? 'material_procurement' }}"
     data-production-quote-status="{{ $product->production_quote_status ?? '' }}">

    <div class="product-card-actions">
        {{-- NEW: Chat button --}}
    <button type="button" class="product-action-btn chat" title="Chat with customer"
            onclick="event.stopPropagation(); ChatApp.facultyStartProductChat({{ $product->id }})">
        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>
        </svg>
    </button>
        <button class="product-action-btn edit" title="View" onclick="event.stopPropagation(); openFacultyViewProduct({{ $product->id }})">
            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
        </button>
        <button class="product-action-btn download" title="Download" onclick="event.stopPropagation(); downloadFacultyProduct({{ $product->id }})">
            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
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
        <div class="product-card-topid">#{{ $product->id }}</div>
        <div class="product-card-category-row">
            <div class="product-card-name" title="{{ $product->name }}">{{ $product->name }}</div>
            <span class="product-card-badge js-sampling-badge {{ $product->sampling_status_class }}">
                {{ $product->sampling_status_label }}
            </span>
        </div>
        <div class="product-card-subname">
            {{ trim(($product->user->profile->first_name ?? '') . ' ' . ($product->user->profile->last_name ?? '')) ?: 'Unknown' }}
        </div>
        <div class="rq-wrapper js-give-quote-wrapper" data-status="{{ $product->sampling_status ?? 'material_procurement' }}">
            @if($product->sampling_status !== 'dispatched')
                <button type="button" class="rq-btn"
                        onclick="event.stopPropagation(); openFacultyStatusModal({{ $product->id }}, 'sampling', this.closest('.product-card').dataset.samplingStatus)">
                    UPDATE STATUS
                </button>
            @elseif($product->production_quote_status === 'under_review')
                <button type="button" class="rq-btn"
                        onclick="event.stopPropagation(); openGiveProductionQuote({{ $product->id }})">
                    GIVE PROD QUOTE
                </button>
            @elseif($product->production_quote_status === 'quoted')
                <button type="button" class="rq-btn" disabled>QUOTED</button>
            @else
                <button type="button" class="rq-btn" disabled>AWAITING PROD QUOTE</button>
            @endif
        </div>
    </div>
</div>