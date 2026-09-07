{{-- resources/views/userdash-partials/production-card.blade.php --}}
@php
    $statusKey = $product->production_status ?? 'material_procurement_yarn';
    $stageIdx  = array_search($statusKey, $prodStepKeys, true);
    if ($stageIdx === false) { $stageIdx = 0; }
    $stageNo   = $stageIdx + 1;
    $stageTotal = count($prodStepKeys);
    $stageLabel = $prodSteps[$statusKey] ?? reset($prodSteps);
    $pct        = $prodLastIdx > 0 ? (int) round(($stageIdx / $prodLastIdx) * 100) : 0;
    $isDispatched = $statusKey === 'dispatched';

    // Estimated completion — a projection from the real `updated_at` timestamp:
    // ~5 days per remaining stage. Clearly labelled as an estimate in the UI.
    $remaining = max(0, $prodLastIdx - $stageIdx);
    $estDate = optional($product->updated_at)
        ? \Carbon\Carbon::parse($product->updated_at)->addDays($remaining * 5)
        : null;
@endphp

<div class="prod-order-card"
     data-product-id="{{ $product->id }}"
     data-name="{{ $product->name }}"
     data-production-status="{{ $statusKey }}"
     data-stage="{{ $stageNo }}"
     data-qty="{{ (int) ($product->quantity ?? 0) }}"
     data-updated="{{ optional($product->updated_at)->timestamp ?? 0 }}">

    <button type="button" class="poc-chat" title="Chat about this product"
            onclick="event.stopPropagation(); ChatApp.startProductChat({{ $product->id }})">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
    </button>

    <div class="poc-top">
        <div class="poc-thumb">
            @if($product->source_type === 'upload' && $product->isImage())
                <img src="{{ $product->fileUrl() }}" alt="{{ $product->name }}" loading="lazy">
            @elseif($product->source_type === 'techpack_builder' && $product->techpack_front_image)
                {{-- Same thumbnail as the Products tab: front image of the fit chosen
                     in the Tech Pack Builder. Falls back to the placeholder icon. --}}
                <img src="{{ $product->techpack_front_image }}" alt="{{ $product->name }}" loading="lazy"
                     onerror="this.style.display='none';this.nextElementSibling.style.display='';">
                <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="#a78bfa" stroke-width="1.5" style="display:none;"><path d="M12 20h9"/><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"/></svg>
            @else
                <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="#a78bfa" stroke-width="1.5"><path d="M12 20h9"/><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"/></svg>
            @endif
        </div>
        <div class="poc-head">
            <div class="poc-name" title="{{ $product->name }}">{{ $product->name }}</div>
            <div class="poc-sub">{{ $product->product_type ?? '—' }} · Order #{{ $product->id }}</div>
            <div class="poc-qty">Qty <strong>{{ number_format((int) ($product->quantity ?? 0)) }}</strong></div>
        </div>
    </div>

    <div class="poc-stage-row">
        <span class="poc-stage-txt js-poc-stagetxt">Stage {{ $stageNo }} of {{ $stageTotal }}</span>
        <span class="poc-badge js-production-badge {{ $isDispatched ? 'poc-badge-done' : 'poc-badge-active' }}">
            {{ $stageLabel }}
        </span>
    </div>

    <div class="poc-progress-track"><div class="poc-progress-fill js-poc-fill" style="width:{{ $pct }}%;"></div></div>

    <div class="poc-foot">
        <div class="poc-est">
            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
            <span class="js-poc-est">
                {{ $isDispatched ? 'Dispatched' : ('Est. ' . ($estDate ? $estDate->format('M d, Y') : '—')) }}
            </span>
        </div>
        <button type="button" class="poc-track-btn" onclick="viewTracking({{ $product->id }}, 'production')">
            Track Order
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
        </button>
    </div>
</div>
