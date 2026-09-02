@php
    // ── Tech Pack Builder awareness (ADDED) ─────────────────────────
    // Purely additive: the upload-product path renders exactly as before.
    $isTechPack = $product->source_type === 'techpack_builder';
    $techpackComplete = $isTechPack && ($product->techpack_status === 'complete');
@endphp
<div class="product-card"
     data-product-id="{{ $product->id }}"
     data-status="{{ $product->status }}"
     data-procurement-status="{{ $product->procurement_status }}"
     data-name="{{ $product->name }}"
     data-type="{{ $product->product_type }}"
     data-gender="{{ $product->gender }}"
     data-user-id="{{ $product->user_id }}"
     data-source-type="{{ $product->source_type }}"
     data-techpack-status="{{ $isTechPack ? ($product->techpack_status ?? 'incomplete') : '' }}"
     data-quantity="{{ $product->quantity }}">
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
    <div class="product-card-list-meta">
        <div class="lv-col lv-name">
            <div class="product-card-img lv-thumb">
                @if($product->source_type === 'upload' && $product->isImage())
                    <img src="{{ $product->fileUrl() }}" alt="{{ $product->name }}" loading="lazy">
                @elseif($isTechPack && $product->techpack_front_image)
                    {{-- Front image of the fit chosen in the builder intake form --}}
                    <img src="{{ $product->techpack_front_image }}" alt="{{ $product->name }}" loading="lazy"
                         onerror="this.style.display='none';this.nextElementSibling.style.display='';">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#9ca3af" stroke-width="1.5" style="display:none;"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/></svg>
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
            <div style="font-size:11px;color:var(--text-light);">{{ $product->user->email ?? '—' }}</div>
        </div>
        <div class="lv-col">{{ $product->updated_at?->diffForHumans() }}</div>
        <div class="lv-col">
            <span class="product-card-badge js-status-badge js-status-badge--list {{ $product->status_class }}">
                {{ $product->status_label }}
            </span>
            @if(in_array($product->status, ['quoted', 'sampling', 'production']))
        <span class="product-card-badge js-procurement-badge--list {{ $product->procurement_status_class }}" style="margin-left:4px;">
            {{ $product->procurement_status_label }}
        </span>
    @endif
            @if($isTechPack)
                <span class="product-card-badge js-techpack-badge--list {{ $techpackComplete ? 'badge-complete' : 'badge-incomplete' }}" style="margin-left:4px;">
                    {{ $techpackComplete ? 'Complete' : 'Incomplete' }}
                </span>
            @endif
        </div>
    </div>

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
            @if($isTechPack && $product->techpack_front_image)
                {{-- Front image of the fit chosen in the builder intake form --}}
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
        @endif
    </div>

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
        <div class="product-card-badge-row">
            <span class="pcb-left">
                <span class="product-card-badge js-status-badge js-status-badge--card {{ $product->status_class }}">
                    {{ $product->status_label }}
                </span>
                @if(in_array($product->status, ['quoted', 'sampling', 'production']))
                    <span class="product-card-badge js-procurement-badge--card {{ $product->procurement_status_class }}">
                        {{ $product->procurement_status_label }}
                    </span>
                @endif
            </span>
            @if($isTechPack)
                {{-- Tech Pack completion state, pushed to the far right of the row --}}
                <span class="product-card-badge js-techpack-badge--card {{ $techpackComplete ? 'badge-complete' : 'badge-incomplete' }}">
                    {{ $techpackComplete ? 'Complete' : 'Incomplete' }}
                </span>
            @endif
        </div>
    </div>

@php
    $facProcTabMap = [
        'billing'    => 'IN BILLING',
        'sampling'   => 'IN SAMPLING',
        'production' => 'IN PRODUCTION',
    ];
    $showActionBtn = in_array($product->status, ['request_quote', 'quoted', 'sampling', 'production']);
@endphp
<div class="give-quote-wrapper js-give-quote-wrapper" style="{{ $showActionBtn ? '' : 'display:none;' }}">
    @if($product->status === 'request_quote')
        <button type="button" class="rq-btn rq-btn--request_quote"
                onclick="event.stopPropagation(); openGiveQuote({{ $product->id }}, '{{ addslashes($product->name) }}')">
            Give Quote
        </button>
    @elseif(in_array($product->status, ['quoted', 'sampling', 'production']) && isset($facProcTabMap[$product->procurement_status]))
        <button type="button" class="rq-btn rq-btn--sampling"
                onclick="event.stopPropagation(); goToFacultyTab({{ $product->id }}, '{{ $product->procurement_status }}')">
            {{ $facProcTabMap[$product->procurement_status] }}
        </button>
    @endif
</div>
</div>