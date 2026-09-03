{{-- resources/views/dashboard/partials/product-card.blade.php --}}
@php
    // ── Tech Pack Builder awareness (ADDED) ─────────────────────────
    // Everything below is additive — the upload-product path renders
    // exactly as before.
    $isTechPack = $product->source_type === 'techpack_builder';
    $techpackComplete = $isTechPack && ($product->techpack_status === 'complete');

    // Tech pack editing is frozen once a quote has been requested — the
    // product leaves 'pending' as soon as it enters the quote pipeline.
    // Mirrors the server-side guard in TechPackController::saveStep().
    $techpackEditable = $isTechPack && $product->status === 'pending';
    $techpackLockedTitle = 'Editing is locked — a quote has already been requested';
@endphp
<div class="product-card"
     data-product-id="{{ $product->id }}"
     data-name="{{ $product->name }}"
     data-type="{{ $product->product_type }}"
     data-status="{{ $product->status }}"   {{-- ADD THIS --}}
     data-gender="{{ $product->gender }}"
     data-season="{{ $product->season }}"
     data-colorway="{{ $product->colorway }}"
     data-description="{{ $product->description }}"
     data-collection="{{ $product->collection_id ?? '' }}"
     data-production-quote-status="{{ $product->production_quote_status }}"
     data-procurement-status="{{ $product->procurement_status ?? '' }}"
     data-source-type="{{ $product->source_type }}"
     data-techpack-status="{{ $isTechPack ? ($product->techpack_status ?? 'incomplete') : '' }}">

     {{-- List-view only columns (hidden in grid view via CSS) --}}
<div class="product-card-list-meta">
    <div class="lv-col lv-name">
        <div class="product-card-img lv-thumb">
            @if($product->source_type === 'upload' && $product->isImage())
                <img src="{{ $product->fileUrl() }}" alt="{{ $product->name }}" loading="lazy">
            @elseif($isTechPack && $product->techpack_front_image)
                <img src="{{ $product->techpack_front_image }}" alt="{{ $product->name }}" loading="lazy"
                     onerror="this.style.display='none';this.nextElementSibling.style.display='';">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#9ca3af" stroke-width="1.5" style="display:none;"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/></svg>
            @else
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#9ca3af" stroke-width="1.5"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/></svg>
            @endif
        </div>
        <div>
            <div class="lv-name-text">{{ $product->name }}</div>
            <div class="lv-sku">{{ $product->sku ?? ('NOR-'.str_pad($product->id,3,'0',STR_PAD_LEFT)) }}</div>
        </div>
    </div>
    <div class="lv-col">{{ $product->product_type ?? '—' }}</div>
    <div class="lv-col">{{ auth()->user()->name }}</div>
    <div class="lv-col">{{ $product->updated_at?->diffForHumans() }}</div>
    <div class="lv-col">
    @if($isTechPack && !$techpackComplete)
        <span class="product-card-badge js-status-badge js-status-badge--list badge-incomplete">Incomplete</span>
    @elseif($isTechPack)
        <span class="product-card-badge js-status-badge js-status-badge--list badge-complete">Complete</span>
    @else
    <span class="product-card-badge js-status-badge js-status-badge--list {{ $product->status_class }}">
    {{ $product->status_label }}
</span>
    @endif
</div>
    <div class="lv-col lv-actions" onclick="event.stopPropagation()">
        {{-- Edit: for a tech pack product this opens the builder
             (Edit if complete, Continue if incomplete), and is disabled
             once a quote has been requested. --}}
        @if($isTechPack)
            <button class="product-action-btn edit" title="{{ $techpackEditable ? ($techpackComplete ? 'Edit' : 'Continue') : $techpackLockedTitle }}"
                    @if($techpackEditable) onclick="TechPeck.openForEdit({{ $product->id }})" @else disabled style="opacity:0.4; cursor:not-allowed;" @endif>
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
            </button>
        @else
        <button class="product-action-btn edit" title="Edit" onclick="openEditProduct(this.closest('.product-card'))"  @if($product->status !== 'pending') disabled style="opacity:0.4; cursor:not-allowed;" @endif>
            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
        </button>
        @endif
        <button class="product-action-btn delete" title="Delete" onclick="confirmDeleteProduct({{ $product->id }}, '{{ addslashes($product->name) }}')">
            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14H6L5 6"/><path d="M10 11v6"/><path d="M14 11v6"/><path d="M9 6V4h6v2"/></svg>
        </button>
    </div>
</div>

    {{-- Product ID label — sits above the image, top-left (grid view only) --}}
    <div class="product-card-topid">#{{ $product->id }}</div>

    {{-- Hover action buttons — vertical stack, top-right, over the image.
         For a tech pack product: Edit/Delete/Chat are always enabled;
         only Download stays disabled (per spec — download isn't
         supported for tech pack products yet). --}}
    <div class="product-card-actions">
        @if($isTechPack)
            <button class="product-action-btn edit" title="{{ $techpackEditable ? ($techpackComplete ? 'Edit' : 'Continue') : $techpackLockedTitle }}"
                    @if($techpackEditable) onclick="event.stopPropagation(); TechPeck.openForEdit({{ $product->id }})" @else disabled @endif>
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
            </button>
        @else
        <button class="product-action-btn edit" title="Edit"
                onclick="event.stopPropagation(); openEditProduct(this.closest('.product-card'))"
                 @if($product->status !== 'pending') disabled @endif>
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
        </button>
        @endif
        <button class="product-action-btn delete" title="Delete"
                onclick="event.stopPropagation(); confirmDeleteProduct({{ $product->id }}, '{{ addslashes($product->name) }}')">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14H6L5 6"/><path d="M10 11v6"/><path d="M14 11v6"/><path d="M9 6V4h6v2"/></svg>
        </button>
        <button class="product-action-btn download" title="Download"
                onclick="event.stopPropagation(); downloadProduct({{ $product->id }})"
                @if($isTechPack) disabled style="opacity:0.4; cursor:not-allowed;" @endif>
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
        </button>
        <button type="button" class="product-action-btn chat" title="Chat about this product"
                onclick="event.stopPropagation(); ChatApp.startProductChat({{ $product->id }})">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
        </button>
    </div>

    {{-- Image area (unchanged — techpack-thumb already renders for
         any non-'upload' source_type, so this needs no edit) --}}
    <div class="product-card-img">
        @if($product->source_type === 'upload')
            @if($product->isImage())
                <img src="{{ $product->fileUrl() }}" alt="{{ $product->name }}" loading="lazy">
            @elseif($product->isPdf())
                <div class="pdf-thumb">
                    <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="#9ca3af" stroke-width="1.5"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><polyline points="10 9 9 9 8 9"/></svg>
                    <span>PDF File</span>
                </div>
            @else
                <div class="pdf-thumb">
                    <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="#9ca3af" stroke-width="1.5"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
                    <span>File</span>
                </div>
            @endif
        @else
            {{-- Techpack / build from scratch --}}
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

    {{-- Card body --}}
    <div class="product-card-body">

        @if($isTechPack && !$techpackComplete)
            {{-- ── Tech Pack, still in progress ── --}}
            <div class="product-card-category-row">
                <span class="product-card-category" title="{{ $product->product_type }}">{{ $product->product_type ?? '—' }}</span>
                <span class="product-card-badge js-status-badge js-status-badge--card badge-incomplete">Incomplete</span>
            </div>

            <div class="product-card-subname" title="{{ $product->name }}">{{ $product->name }}</div>

            <div class="rq-wrapper" data-status="incomplete">
                <button class="rq-btn rq-btn--pending"
                        @if($techpackEditable) onclick="TechPeck.openForEdit({{ $product->id }})"
                        @else disabled title="{{ $techpackLockedTitle }}" style="opacity:0.5; cursor:not-allowed;" @endif>
                    <span class="rq-btn-label">CONTINUE</span>
                    <svg class="rq-btn-arrow" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="7" y1="17" x2="17" y2="7"/><polyline points="7 7 17 7 17 17"/></svg>
                </button>
            </div>
        @else
        {{-- ── Everything below is UNCHANGED: upload products, and
             tech pack products that have reached techpack_status =
             'complete' — those behave exactly like a normal product
             from here on (SINGLE BADGE + Request Quote / procurement
             CTA logic). ── --}}
        @php
            $displayLabel = $product->status_label;
            $displayClass = $product->status_class;

            // When in sampling, check procurement_status
            if ($product->status === 'sampling') {
                if ($product->production_quote_status === 'quoted') {
                    $displayLabel = 'Prod Quoted';
                    $displayClass = 'badge-quoted';
                } else {
                    $displayLabel = $product->procurement_status_label;
                    $displayClass = $product->procurement_status_class;
                }
            }
        @endphp

        <div class="product-card-category-row">
            <span class="product-card-category" title="{{ $product->product_type }}">{{ $product->product_type ?? '—' }}</span>
            <span class="product-card-badge js-status-badge js-status-badge--card {{ $displayClass }}">
                {{ $displayLabel }}
            </span>
        </div>

        <div class="product-card-subname" title="{{ $product->name }}">{{ $product->name }}</div>

        @php
            $procTabMap = [
                'billing'           => 'IN BILLING',
                'sampling'          => 'IN SAMPLING',
                'production_quote'  => 'IN PRODUCTION QUOTE',
                'production'        => 'IN PRODUCTION',
            ];

            $rqMap = [
                'pending'       => ['REQUEST QUOTE',   false],
                'request_quote' => ['UNDER REVIEW',    true],
                'quoted'        => [$procTabMap['billing'], false],
                'sampling'      => [$procTabMap[$product->procurement_status] ?? 'IN SAMPLING', false],
                'production'    => ['IN PRODUCTION',   false],  // ← FIXED: disabled = false, label = 'IN PRODUCTION'
            ];
            [$rqLabel, $rqDisabled] = $rqMap[$product->status] ?? ['REQUEST QUOTE', false];
        @endphp
        <div class="rq-wrapper" data-status="{{ $product->status }}">
            <button class="rq-btn rq-btn--{{ $product->status }} {{ $rqDisabled ? 'disabled' : '' }}"
                {{ $rqDisabled ? 'disabled' : '' }}
                @if($product->status === 'pending')
                    onclick="requestQuote({{ $product->id }}, this)"
                @elseif($product->status === 'quoted')
                    onclick="goToProcurementTab({{ $product->id }}, 'billing')"
                @elseif($product->status === 'sampling')
                    onclick="goToProcurementTab({{ $product->id }}, '{{ $product->procurement_status ?? 'sampling' }}')"
                @elseif($product->status === 'production')
                    onclick="goToProcurementTab({{ $product->id }}, 'production')"
                @endif
            >
                <span class="rq-btn-label">{{ $rqLabel }}</span>
                <svg class="rq-btn-arrow" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="7" y1="17" x2="17" y2="7"/><polyline points="7 7 17 7 17 17"/></svg>
            </button>
        </div>
        @endif

    </div>
</div>