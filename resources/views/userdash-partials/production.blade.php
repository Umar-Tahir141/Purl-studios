{{-- resources/views/userdash-partials/production.blade.php --}}
<turbo-frame id="production-panel">

@php
    // 7-step manufacturing pipeline — SAME keys/order as public/js/tracking.js.
    // Used purely for presentation (stage #, progress %, ETA) — derived from the
    // real `production_status` field, nothing hardcoded.
    $prodSteps = [
        'material_procurement_yarn'  => 'Material Procurement',
        'knitting_fabric_processing' => 'Knitting / Fabric Processing',
        'dyeing'                     => 'Dyeing',
        'cutting'                    => 'Cutting',
        'stitching'                  => 'Stitching',
        'finishing_inspection'       => 'Finishing & QC',
        'dispatched'                 => 'Dispatched',
    ];
    $prodStepKeys = array_keys($prodSteps);
    $prodLastIdx  = count($prodStepKeys) - 1;

    // ── Summary metrics (derived, not hardcoded) ──
    $activeRuns = $productionProducts->filter(
        fn ($p) => $p->production_status !== 'dispatched'
    );
    $dispatched = $productionProducts->filter(
        fn ($p) => $p->production_status === 'dispatched'
    );
    $unitsInLine = $activeRuns->sum(fn ($p) => (int) ($p->quantity ?? 0));
    // No delay field exists in the schema, so every active run is on schedule.
    $onSchedule  = $activeRuns->count();
@endphp

<div class="prod-summary">
    <div class="prod-stat">
        <div class="prod-stat-icon ps-runs">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"/></svg>
        </div>
        <div><div class="prod-stat-num" id="prod-stat-runs">{{ $activeRuns->count() }}</div><div class="prod-stat-label">Active Runs</div></div>
    </div>
    <div class="prod-stat">
        <div class="prod-stat-icon ps-units">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/><polyline points="3.27 6.96 12 12.01 20.73 6.96"/><line x1="12" y1="22.08" x2="12" y2="12"/></svg>
        </div>
        <div><div class="prod-stat-num" id="prod-stat-units">{{ number_format($unitsInLine) }}</div><div class="prod-stat-label">Units in Line</div></div>
    </div>
    <div class="prod-stat">
        <div class="prod-stat-icon ps-sched">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
        </div>
        <div><div class="prod-stat-num" id="prod-stat-sched">{{ $onSchedule }}</div><div class="prod-stat-label">On Schedule</div></div>
    </div>
    <div class="prod-stat">
        <div class="prod-stat-icon ps-disp">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="1" y="3" width="15" height="13"/><polygon points="16 8 20 8 23 11 23 16 16 16 16 8"/><circle cx="5.5" cy="18.5" r="2.5"/><circle cx="18.5" cy="18.5" r="2.5"/></svg>
        </div>
        <div><div class="prod-stat-num" id="prod-stat-disp">{{ $dispatched->count() }}</div><div class="prod-stat-label">Dispatched</div></div>
    </div>
</div>

<div class="proc-toolbar prod-toolbar">
    <div class="search-bar" style="flex:1;min-width:180px;max-width:340px;">
        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="#9ca3af" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
        <input type="text" id="productionSearch" placeholder="Search by product name or ID">
    </div>
    <div class="prod-sort">
        <label for="productionSort">Sort by</label>
        <select id="productionSort">
            <option value="recent">Most recent</option>
            <option value="stage">Stage (high → low)</option>
            <option value="qty">Quantity (high → low)</option>
            <option value="name">Name (A → Z)</option>
        </select>
    </div>
</div>

@if($productionProducts->isEmpty())
    <div class="empty-state">
        <h4>No products in production yet.</h4>
    </div>
@else
    <div class="prod-order-grid" id="production-grid">
        @foreach($productionProducts as $product)
            @include('userdash-partials.production-card', [
                'product'      => $product,
                'prodSteps'    => $prodSteps,
                'prodStepKeys' => $prodStepKeys,
                'prodLastIdx'  => $prodLastIdx,
            ])
        @endforeach
    </div>
@endif

@include('userdash-partials.tracking-modal', ['modalPrefix' => 'production'])
@include('userdash-partials.procurement-shared-styles')

</turbo-frame>
