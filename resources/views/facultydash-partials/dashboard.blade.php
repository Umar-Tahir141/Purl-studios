{{-- resources/views/facultydash-partials/dashboard.blade.php --}}
{{--
    Faculty Overview tab.

    UI is a clone of resources/views/userdash-partials/brand-dashboard.blade.php
    (KPI stat cards + order-volume line chart + pipeline donut).

    DATA CONTRACT IS UNCHANGED: FacultyDashboardController::index() still only
    passes $productsCount, $pendingCount, $completeCount and $brandsCount.
    Every extra value below is optional with a safe fallback, exactly like the
    brand dashboard does — so no controller change was needed and nothing can
    break if a value is never sent.
--}}
@php
    // ── Counts already supplied by the controller ──
    $productsCount = $productsCount ?? 0;
    $pendingCount  = $pendingCount  ?? 0;
    $completeCount = $completeCount ?? 0;
    $brandsCount   = $brandsCount   ?? 0;

    // Anything the controller has not been taught to send yet.
    $facBillingCount = $facBillingCount ?? 0;

    // Derived so the three donut slices always add up to $productsCount.
    $facOtherCount = max(0, (int) $productsCount - (int) $pendingCount - (int) $completeCount);

    // ── Trend badges (top-right of each stat card). Optional. ──
    $facProductsTrend = $facProductsTrend ?? 14;
    $facPendingTrend  = $facPendingTrend  ?? -12;
    $facPipelineTrend = $facPipelineTrend ?? 25;
    $facBrandsTrend   = $facBrandsTrend   ?? 14;
    $facBillingTrend  = $facBillingTrend  ?? 25;

    $facProductsDelta = $facProductsDelta ?? 'across all brand accounts';
    $facPendingDelta  = $facPendingDelta  ?? $pendingCount . ' awaiting review';
    $facPipelineDelta = $facPipelineDelta ?? 'quoted · sampling · production';
    $facBrandsDelta   = $facBrandsDelta   ?? 'active brand accounts';
    $facBillingDelta  = $facBillingDelta  ?? 'invoices raised';

    // ── Submission volume line chart. Optional. ──
    $facVolumeWeeks      = $facVolumeWeeks      ?? ['W1', 'W2', 'W3', 'W4', 'W5', 'W6', 'W7', 'W8'];
    $facVolumeData       = $facVolumeData       ?? [10, 18, 14, 22, 20, 30, 26, 36];
    $facVolumeTrendLabel = $facVolumeTrendLabel ?? '+18% vs prev';

    // ── Review pipeline donut ──
    $facPipeline = [
        ['label' => 'Pending Review', 'value' => (int) $pendingCount,  'color' => '#b45309'],
        ['label' => 'In Pipeline',    'value' => (int) $completeCount, 'color' => '#7c3aed'],
        ['label' => 'Other / Draft',  'value' => (int) $facOtherCount, 'color' => '#3b82f6'],
    ];
    $facPipelineTotal = max(1, array_sum(array_column($facPipeline, 'value')));
@endphp
<style>
/* ═══════════════════════════════════════════════════════════════════
   FACULTY OVERVIEW — visual clone of the brand dashboard overview.
   Scoped under #panel-dashboard so nothing here can reach the other
   faculty tabs.
   ═══════════════════════════════════════════════════════════════════ */
#panel-dashboard {
    --cs-radius: 18px;
    --cs-shadow: 0 6px 20px rgba(76, 29, 149, 0.10);
    --cs-border: rgba(20, 16, 40, 0.08);
}

/* ── Section headings ── */
#panel-dashboard .ov-title {
    font-family: "Poppins", sans-serif;
    font-size: 24px;
    font-weight: 700;
    color: var(--text-primary);
    margin-bottom: 16px;
}

/* ── Stat cards ── */
/* ── Stat cards ── */
#panel-dashboard .ov-stat-grid {
    display: grid;
    grid-template-columns: repeat(5, minmax(0, 1fr));
    gap: 14px;
    margin-bottom: 18px;
    width: 100%;
    min-width: 0;
}

#panel-dashboard .ov-stat-card {
    background: var(--card);
    border: 1px solid var(--cs-border);
    border-radius: var(--cs-radius);
    padding: 16px 16px 14px;
    display: flex;
    flex-direction: column;
    gap: 14px;
    box-shadow: var(--cs-shadow);
    min-width: 0;
    overflow: hidden;
}

#panel-dashboard .ov-stat-top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    min-width: 0;
}

#panel-dashboard .ov-stat-icon {
    width: 34px;
    height: 34px;
    border-radius: 9px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: var(--accent-soft, var(--purple-pale));
    color: var(--accent, var(--purple-main));
    flex-shrink: 0;
}
#panel-dashboard .ov-trend {
    display: inline-flex;
    align-items: center;
    gap: 3px;
    font-size: 11px;
    font-weight: 700;
    padding: 3px 8px;
    border-radius: 999px;
    white-space: nowrap;
}
#panel-dashboard .ov-trend.up   { color: #1a7d3a; background: rgba(34, 197, 94, 0.14); }
#panel-dashboard .ov-trend.down { color: #c0392b; background: rgba(239, 68, 68, 0.14); }
#panel-dashboard .ov-stat-body {
    display: flex;
    align-items: flex-end;
    justify-content: space-between;
    gap: 8px;
    min-width: 0;
}

#panel-dashboard .ov-stat-body > div {
    min-width: 0;
}

#panel-dashboard .ov-stat-body > svg {
    width: 90px;
    max-width: 38%;
    height: auto;
    flex-shrink: 1;
}
#panel-dashboard .ov-stat-label {
    font-size: 10.5px;
    font-weight: 600;
    letter-spacing: 0.06em;
    text-transform: uppercase;
    color: var(--text-secondary);
    margin-bottom: 4px;
}
#panel-dashboard .ov-stat-value {
    font-family: "Poppins", sans-serif;
    font-size: 26px;
    font-weight: 700;
    color: var(--text-primary);
    line-height: 1;
}
#panel-dashboard .ov-stat-delta {
    font-size: 11px;
    color: var(--text-light);
    margin-top: 4px;
    white-space: nowrap;
}

/* ── Chart row ── */
#panel-dashboard .ov-chart-row {
    display: grid;
    grid-template-columns: 1.6fr 1fr;
    gap: 14px;
    margin-bottom: 24px;
}
#panel-dashboard .ov-chart-card {
    background: var(--card);
    border: 1px solid var(--cs-border);
    border-radius: var(--cs-radius);
    padding: 18px 20px;
    box-shadow: var(--cs-shadow);
}
#panel-dashboard .ov-chart-head {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 10px;
    margin-bottom: 12px;
}
#panel-dashboard .ov-chart-title {
    font-size: 18px;
    font-weight: 700;
    color: var(--text-primary);
}
#panel-dashboard .ov-chart-subtitle {
    font-size: 14px;
    color: var(--text-secondary);
    margin-top: 2px;
}
#panel-dashboard .ov-chart-card--line canvas { max-height: 230px; }
#panel-dashboard .ov-badge-pill {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    font-size: 11.5px;
    font-weight: 600;
    color: #1a7d3a;
    background: rgba(34, 197, 94, 0.12);
    border: 1px solid rgba(34, 197, 94, 0.3);
    padding: 5px 11px;
    border-radius: 999px;
    white-space: nowrap;
}
#panel-dashboard .ov-badge-dot {
    width: 6px;
    height: 6px;
    border-radius: 50%;
    background: var(--green, #16a34a);
}

/* ── Donut + legend ── */
#panel-dashboard .ov-donut-wrap {
    display: flex;
    align-items: center;
    gap: 18px;
    width: 160px;
    height: 160px;
    margin-top: 2.5rem;
}
#panel-dashboard .ov-donut-wrap canvas {
    flex-shrink: 0;
    width: 160px !important;
    height: 160px !important;
}
#panel-dashboard .ov-legend {
    list-style: none;
    flex: 1;
    display: flex;
    flex-direction: column;
    gap: 10px;
    min-width: 0;
}
#panel-dashboard .ov-legend li {
    display: grid;
    grid-template-columns: 10px 1fr auto auto;
    align-items: center;
    gap: 8px;
}
#panel-dashboard .ov-legend-row2 {
    display: block;
    grid-column: 2 / -1;
    width: 196.12px;
    height: 4px;
    border-radius: 4px;
    background: var(--bg);
    overflow: hidden;
    margin-top: 4px;
}
#panel-dashboard .ov-legend-bar {
    display: block;
    height: 100%;
    border-radius: 4px;
}
#panel-dashboard .ov-legend-dot {
    width: 8px;
    height: 8px;
    border-radius: 50%;
}
#panel-dashboard .ov-legend-label {
    font-size: 12.5px;
    color: var(--text-primary);
    font-weight: 500;
}
#panel-dashboard .ov-legend-value {
    font-size: 13px;
    font-weight: 700;
    color: var(--text-primary);
}
#panel-dashboard .ov-legend-pct {
    font-size: 11px;
    color: var(--text-light);
    min-width: 30px;
    text-align: right;
}
/* ── Responsive ── */
@media (max-width: 1200px) {
    #panel-dashboard .ov-stat-grid { grid-template-columns: repeat(3, 1fr); }
}
@media (max-width: 1024px) {
    #panel-dashboard .ov-chart-row { grid-template-columns: 1fr; }
}
@media (max-width: 768px) {
    #panel-dashboard .ov-stat-grid { grid-template-columns: repeat(2, 1fr); }
}
@media (max-width: 640px) {
    #panel-dashboard .ov-donut-wrap {
        align-items: flex-start;
        gap: 12px;
        width: 70%;
    }
    #panel-dashboard .ov-donut-wrap canvas {
        width: 50% !important;
        height: auto !important;
        max-width: 140px;
        aspect-ratio: 1 / 1;
    }
    #panel-dashboard .ov-legend { flex: 1; min-width: 0; }
    #panel-dashboard .ov-legend-row2 { max-width: none; }
}
@media (max-width: 480px) {
    #panel-dashboard .ov-stat-grid { grid-template-columns: 1fr; }
    #panel-dashboard .ov-title { font-size: 19px; }
}
</style>
<div class="panel active" id="panel-dashboard">

    <h2 class="ov-title">Overview</h2>

    {{-- ═══ STAT CARDS ═══ --}}
    <div class="ov-stat-grid">

        <div class="ov-stat-card" style="--accent:#5b2fd4; --accent-soft:#ede9fe;">
            <div class="ov-stat-top">
                <div class="ov-stat-icon">
                    <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20.38 3.46 16 2a4 4 0 0 1-8 0L3.62 3.46a2 2 0 0 0-1.34 2.23l.58 3.57a1 1 0 0 0 .99.84H6v10c0 1.1.9 2 2 2h8a2 2 0 0 0 2-2V10h2.15a1 1 0 0 0 .99-.84l.58-3.57a2 2 0 0 0-1.34-2.23z"/></svg>
                </div>
                <span class="ov-trend {{ $facProductsTrend >= 0 ? 'up' : 'down' }}">
                    <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                        @if($facProductsTrend >= 0)<polyline points="3 17 10 10 15 15 21 7"/><polyline points="14 7 21 7 21 14"/>@else<polyline points="3 7 10 14 15 9 21 17"/><polyline points="14 17 21 17 21 10"/>@endif
                    </svg>
                    {{ abs($facProductsTrend) }}%
                </span>
            </div>
            <div class="ov-stat-body">
                <div>
                    <p class="ov-stat-label">Products</p>
                    <h3 class="ov-stat-value">{{ $productsCount }}</h3>
                    <p class="ov-stat-delta">{{ $facProductsDelta }}</p>
                </div>
                <svg xmlns="http://www.w3.org/2000/svg" width="112" height="40" viewBox="0 0 112 40" fill="none">
<g clip-path="url(#fac_clip_6167)">
<path d="M18.1604 37.483L31.5314 33.2104L44.9806 34.6346L58.3516 26.0894L71.8008 23.241L85.1718 17.5442L98.621 14.6958L111.992 8.99902V39.9962H18.1604V37.483Z" fill="url(#fac_paint_6167)"/>
<path d="M18.1604 37.483L31.5314 33.2104L44.9806 34.6346L58.3516 26.0894L71.8008 23.241L85.1718 17.5442L98.621 14.6958L111.992 8.99902" stroke="#6D4AFF" stroke-width="1.61873" stroke-linecap="round" stroke-linejoin="round"/>
</g>
<defs>
<linearGradient id="fac_paint_6167" x1="18.1604" y1="8.99902" x2="18.1604" y2="39.9962" gradientUnits="userSpaceOnUse">
<stop stop-color="#5A44E6" stop-opacity="0.22"/>
<stop offset="1" stop-color="#5A44E6" stop-opacity="0"/>
</linearGradient>
<clipPath id="fac_clip_6167">
<rect width="111.992" height="39.9962" fill="white"/>
</clipPath>
</defs>
</svg>
            </div>
        </div>

        <div class="ov-stat-card" style="--accent:#c2540a; --accent-soft:#fdead9;">
            <div class="ov-stat-top">
                <div class="ov-stat-icon">
                    <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 2h6a1 1 0 0 1 1 1v2H8V3a1 1 0 0 1 1-1z"/><rect x="5" y="4" width="14" height="18" rx="2"/><line x1="9" y1="12" x2="15" y2="12"/><line x1="9" y1="16" x2="15" y2="16"/></svg>
                </div>
                <span class="ov-trend {{ $facPendingTrend >= 0 ? 'up' : 'down' }}">
                    <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                        @if($facPendingTrend >= 0)<polyline points="3 17 10 10 15 15 21 7"/><polyline points="14 7 21 7 21 14"/>@else<polyline points="3 7 10 14 15 9 21 17"/><polyline points="14 17 21 17 21 10"/>@endif
                    </svg>
                    {{ abs($facPendingTrend) }}%
                </span>
            </div>
            <div class="ov-stat-body">
                <div>
                    <p class="ov-stat-label">Pending Review</p>
                    <h3 class="ov-stat-value">{{ $pendingCount }}</h3>
                    <p class="ov-stat-delta">{{ $facPendingDelta }}</p>
                </div>
                <svg xmlns="http://www.w3.org/2000/svg" width="112" height="40" viewBox="0 0 112 40" fill="none">
<g clip-path="url(#fac_clip_6178)">
<path d="M18.1604 37.483L31.5314 28.0162L44.9806 32.7077L58.3516 20.8953L71.8008 23.241L85.1718 13.7743L98.621 18.4657L111.992 8.99902V39.9962H18.1604V37.483Z" fill="url(#fac_paint_6178)"/>
<path d="M18.1604 37.483L31.5314 28.0162L44.9806 32.7077L58.3516 20.8953L71.8008 23.241L85.1718 13.7743L98.621 18.4657L111.992 8.99902" stroke="#B45309" stroke-width="1.61873" stroke-linecap="round" stroke-linejoin="round"/>
</g>
<defs>
<linearGradient id="fac_paint_6178" x1="18.1604" y1="8.99902" x2="18.1604" y2="39.9962" gradientUnits="userSpaceOnUse">
<stop stop-color="#B45309" stop-opacity="0.22"/>
<stop offset="1" stop-color="#B45309" stop-opacity="0"/>
</linearGradient>
<clipPath id="fac_clip_6178">
<rect width="111.992" height="39.9962" fill="white"/>
</clipPath>
</defs>
</svg>
            </div>
        </div>

        <div class="ov-stat-card" style="--accent:#2563eb; --accent-soft:#dbeafe;">
            <div class="ov-stat-top">
                <div class="ov-stat-icon">
                    <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2l8 4.5v9L12 20l-8-4.5v-9z"/><path d="M4 6.5 12 11l8-4.5"/><line x1="12" y1="11" x2="12" y2="20"/></svg>
                </div>
                <span class="ov-trend {{ $facPipelineTrend >= 0 ? 'up' : 'down' }}">
                    <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                        @if($facPipelineTrend >= 0)<polyline points="3 17 10 10 15 15 21 7"/><polyline points="14 7 21 7 21 14"/>@else<polyline points="3 7 10 14 15 9 21 17"/><polyline points="14 17 21 17 21 10"/>@endif
                    </svg>
                    {{ abs($facPipelineTrend) }}%
                </span>
            </div>
            <div class="ov-stat-body">
                <div>
                    <p class="ov-stat-label">In Pipeline</p>
                    <h3 class="ov-stat-value">{{ $completeCount }}</h3>
                    <p class="ov-stat-delta">{{ $facPipelineDelta }}</p>
                </div>
                <svg xmlns="http://www.w3.org/2000/svg" width="112" height="40" viewBox="0 0 112 40" fill="none">
<g clip-path="url(#fac_clip_6187)">
<path d="M15.1333 37.4019L28.9356 27.6298L42.8187 32.4726L56.6211 20.279L70.5042 22.7004L84.3065 12.9283L98.1896 17.7711L111.992 7.99902V39.9962H15.1333V37.4019Z" fill="url(#fac_paint_6187)"/>
<path d="M15.1333 37.4019L28.9356 27.6297L42.8187 32.4726L56.6211 20.279L70.5042 22.7004L84.3065 12.9283L98.1896 17.7711L111.992 7.99902" stroke="#2563EB" stroke-width="1.67095" stroke-linecap="round" stroke-linejoin="round"/>
</g>
<defs>
<linearGradient id="fac_paint_6187" x1="15.1333" y1="7.99902" x2="15.1333" y2="39.9962" gradientUnits="userSpaceOnUse">
<stop stop-color="#2563EB" stop-opacity="0.6"/>
<stop offset="1" stop-color="#C4D5FB" stop-opacity="0"/>
</linearGradient>
<clipPath id="fac_clip_6187">
<rect width="111.992" height="39.9962" fill="white"/>
</clipPath>
</defs>
</svg>
            </div>
        </div>

        <div class="ov-stat-card" style="--accent:#7c3aed; --accent-soft:#ede9fe;">
            <div class="ov-stat-top">
                <div class="ov-stat-icon">
                    <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></svg>
                </div>
                <span class="ov-trend {{ $facBrandsTrend >= 0 ? 'up' : 'down' }}">
                    <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                        @if($facBrandsTrend >= 0)<polyline points="3 17 10 10 15 15 21 7"/><polyline points="14 7 21 7 21 14"/>@else<polyline points="3 7 10 14 15 9 21 17"/><polyline points="14 17 21 17 21 10"/>@endif
                    </svg>
                    {{ abs($facBrandsTrend) }}%
                </span>
            </div>
            <div class="ov-stat-body">
                <div>
                    <p class="ov-stat-label">Brand Accounts</p>
                    <h3 class="ov-stat-value">{{ $brandsCount }}</h3>
                    <p class="ov-stat-delta">{{ $facBrandsDelta }}</p>
                </div>
                <svg xmlns="http://www.w3.org/2000/svg" width="112" height="40" viewBox="0 0 112 40" fill="none">
<g clip-path="url(#fac_clip_6194)">
<path d="M15.9917 34.7834H29.6717L43.4318 20.2123H57.1118L70.8719 5.64118L84.5519 20.2123L98.312 5.64118H111.992V37.3548H15.9917V34.7834Z" fill="url(#fac_paint_6194)"/>
<path d="M15.9917 34.7834H29.6717L43.4318 20.2123H57.1118L70.8719 5.64118L84.5519 20.2123L98.312 5.64118H111.992" stroke="#AF52DE" stroke-width="1.65614" stroke-linecap="round" stroke-linejoin="round"/>
</g>
<defs>
<linearGradient id="fac_paint_6194" x1="15.9917" y1="5.64118" x2="15.9917" y2="37.3548" gradientUnits="userSpaceOnUse">
<stop stop-color="#AF52DE" stop-opacity="0.22"/>
<stop offset="1" stop-color="#AF52DE" stop-opacity="0"/>
</linearGradient>
<clipPath id="fac_clip_6194">
<rect width="111.992" height="39.9962" fill="white"/>
</clipPath>
</defs>
</svg>
            </div>
        </div>

        <div class="ov-stat-card" style="--accent:#16a34a; --accent-soft:#dcfce7;">
            <div class="ov-stat-top">
                <div class="ov-stat-icon">
                    <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M12 7v10M9.5 9.5c0-1.4 1.1-2 2.5-2s2.5.7 2.5 2-1.1 1.7-2.5 2-2.5.7-2.5 2 1.1 2 2.5 2 2.5-.6 2.5-2"/></svg>
                </div>
                <span class="ov-trend {{ $facBillingTrend >= 0 ? 'up' : 'down' }}">
                    <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                        @if($facBillingTrend >= 0)<polyline points="3 17 10 10 15 15 21 7"/><polyline points="14 7 21 7 21 14"/>@else<polyline points="3 7 10 14 15 9 21 17"/><polyline points="14 17 21 17 21 10"/>@endif
                    </svg>
                    {{ abs($facBillingTrend) }}%
                </span>
            </div>
            <div class="ov-stat-body">
                <div>
                    <p class="ov-stat-label">Billing</p>
                    <h3 class="ov-stat-value">{{ $facBillingCount }}</h3>
                    <p class="ov-stat-delta">{{ $facBillingDelta }}</p>
                </div>
                <svg xmlns="http://www.w3.org/2000/svg" width="112" height="40" viewBox="0 0 112 40" fill="none">
<g clip-path="url(#fac_clip_6203)">
<path d="M21.1875 37.564H34.1271L47.1424 23.7815H60.0821L73.0974 9.99902L86.037 23.7815L99.0524 9.99902H111.992V39.9962H21.1875V37.564Z" fill="url(#fac_paint_6203)"/>
<path d="M21.1875 37.564H34.1271L47.1424 23.7815H60.0821L73.0974 9.99902L86.037 23.7815L99.0524 9.99902H111.992" stroke="#16A34A" stroke-width="1.56651" stroke-linecap="round" stroke-linejoin="round"/>
</g>
<defs>
<linearGradient id="fac_paint_6203" x1="21.1875" y1="9.99902" x2="21.1875" y2="39.9962" gradientUnits="userSpaceOnUse">
<stop stop-color="#16A34A" stop-opacity="0.22"/>
<stop offset="1" stop-color="#16A34A" stop-opacity="0"/>
</linearGradient>
<clipPath id="fac_clip_6203">
<rect width="111.992" height="39.9962" fill="white"/>
</clipPath>
</defs>
</svg>
            </div>
        </div>

    </div>

    {{-- ═══ CHART ROW ═══ --}}
    <div class="ov-chart-row">

        <div class="ov-chart-card ov-chart-card--line">
            <div class="ov-chart-head">
                <div>
                    <p class="ov-chart-title">Submission volume</p>
                    <p class="ov-chart-subtitle">Products submitted · last 8 weeks</p>
                </div>
                <span class="ov-badge-pill"><span class="ov-badge-dot"></span>{{ $facVolumeTrendLabel }}</span>
            </div>
            <canvas id="facVolumeChart"></canvas>
        </div>

        <div class="ov-chart-card ov-chart-card--donut">
            <div class="ov-chart-head">
                <div>
                    <p class="ov-chart-title">Review pipeline</p>
                    <p class="ov-chart-subtitle">{{ $productsCount }} total products</p>
                </div>
            </div>
            <div class="ov-donut-wrap">
                <canvas id="facPipelineDonut"></canvas>
                <ul class="ov-legend">
                    @foreach($facPipeline as $slice)
                        @php $pct = round(($slice['value'] / $facPipelineTotal) * 100); @endphp
                        <li>
                            <span class="ov-legend-dot" style="background:{{ $slice['color'] }};"></span>
                            <span class="ov-legend-label">{{ $slice['label'] }}</span>
                            <span class="ov-legend-value">{{ $slice['value'] }}</span>
                            <span class="ov-legend-pct">{{ $pct }}%</span>
                            <span class="ov-legend-row2"><span class="ov-legend-bar" style="width:{{ $pct }}%; background:{{ $slice['color'] }};"></span></span>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>

    </div>

    {{-- ═══ RETAINED FROM THE ORIGINAL FACULTY OVERVIEW ═══ --}}
    <div class="dash-grid">
        <div class="copilot-card">
            <div class="copilot-header">
                <div class="copilot-title">
                    <div class="copilot-icon">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2"><path d="M12 2L2 7l10 5 10-5-10-5z"/><path d="M2 17l10 5 10-5"/><path d="M2 12l10 5 10-5"/></svg>
                    </div>
                    Overview
                </div>
            </div>
            <div class="copilot-body">
                <div class="copilot-hint">
                    Head to the <strong>Products</strong> tab to review every product submitted across all brand
                    accounts. You can filter by status, name, ID, or product type, and results are paginated
                    30 per page.
                </div>
                <div class="copilot-hint">
                    The <strong>Chat</strong> tab is a placeholder for now — the live chat system will be wired
                    in here so you can message brands directly about their submissions.
                </div>
            </div>
        </div>

        <div class="premium-card">
            <h3>Faculty review queue</h3>
            <ul>
                <li>{{ $pendingCount }} products awaiting review</li>
                <li>{{ $completeCount }} products marked complete</li>
                <li>{{ $brandsCount }} active brand accounts</li>
            </ul>
        </div>
    </div>
</div>

<script>
(function () {
    'use strict';

    // Payload rendered from Blade. Every value already has a safe fallback in
    // the PHP block at the top of this file, so this can never be undefined.
    window.__facOvChartData = {
        volume: {
            labels: @json($facVolumeWeeks),
            data:   @json($facVolumeData),
        },
        pipeline: @json($facPipeline),
    };

    // Chart.js v2 used `cutoutPercentage` (0-100 number); v3+ uses `cutout`
    // (percentage string). Detecting the major version keeps the donut hole
    // working on either, instead of silently rendering a solid pie.
    function getChartMajorVersion() {
        const v = window.Chart && window.Chart.version;
        if (!v) return null;
        return parseInt(String(v).split('.')[0], 10);
    }

    function initFacCharts() {
        if (window.__facOvChartsInitialized) return;
        const d = window.__facOvChartData;

        const lineEl = document.getElementById('facVolumeChart');
        const donutEl = document.getElementById('facPipelineDonut');
        if (!lineEl && !donutEl) return;   // dashboard tab not on the page

        window.__facOvChartsInitialized = true;

        if (lineEl && !lineEl.__chartInstance) {
            const ctx = lineEl.getContext('2d');
            const gradient = ctx.createLinearGradient(0, 0, 0, 220);
            gradient.addColorStop(0, 'rgba(91,47,212,0.28)');
            gradient.addColorStop(1, 'rgba(91,47,212,0)');

            lineEl.__chartInstance = new Chart(ctx, {
                type: 'line',
                data: {
                    labels: d.volume.labels,
                    datasets: [{
                        data: d.volume.data,
                        borderColor: '#5b2fd4',
                        backgroundColor: gradient,
                        borderWidth: 2.5,
                        pointRadius: 4,
                        pointBackgroundColor: '#fff',
                        pointBorderColor: '#5b2fd4',
                        pointBorderWidth: 2,
                        tension: 0.35,
                        fill: true,
                    }],
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: {
                        x: { grid: { display: false }, ticks: { color: '#9ca3af', font: { size: 11 } } },
                        y: {
                            beginAtZero: true,
                            grid: { color: '#f0eefb' },
                            ticks: { color: '#9ca3af', font: { size: 11 } },
                        },
                    },
                },
            });
        }

        if (donutEl && !donutEl.__chartInstance) {
            const majorVersion = getChartMajorVersion();

            const donutOptions = {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
            };

            if (majorVersion !== null && majorVersion < 3) {
                donutOptions.cutoutPercentage = 58;   // Chart.js v2 API
            } else {
                donutOptions.cutout = '58%';          // Chart.js v3+ API
            }

            donutEl.__chartInstance = new Chart(donutEl.getContext('2d'), {
                type: 'doughnut',
                data: {
                    labels: d.pipeline.map(p => p.label),
                    datasets: [{
                        data: d.pipeline.map(p => p.value),
                        backgroundColor: d.pipeline.map(p => p.color),
                        borderWidth: 2,
                        borderColor: '#ffffff',
                    }],
                },
                options: donutOptions,
            });
        }
    }

    // Chart.js is already bundled and exposed as window.Chart by app.js, which
    // facultydash.blade.php loads through the Vite bundle - so nothing is
    // injected here. Just wait until it exists, then initialise once.
    function bootFacCharts() {
        if (window.Chart) { initFacCharts(); return; }
        let tries = 0;
        const wait = setInterval(function () {
            if (window.Chart) { clearInterval(wait); initFacCharts(); }
            else if (++tries > 200) { clearInterval(wait); }   // give up after ~10s
        }, 50);
    }

    // The faculty shell hides inactive tabs with .panel { display:none }. A
    // canvas sized while hidden comes back as a sliver, so nudge both charts
    // whenever this panel is re-activated. Purely cosmetic - it never touches
    // the shell's own tab logic.
    function watchPanelVisibility() {
        const panel = document.getElementById('panel-dashboard');
        if (!panel || typeof MutationObserver === 'undefined') return;
        new MutationObserver(function () {
            if (!panel.classList.contains('active')) return;
            ['facVolumeChart', 'facPipelineDonut'].forEach(function (id) {
                const el = document.getElementById(id);
                if (el && el.__chartInstance) el.__chartInstance.resize();
            });
        }).observe(panel, { attributes: true, attributeFilter: ['class'] });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', function () {
            bootFacCharts();
            watchPanelVisibility();
        });
    } else {
        bootFacCharts();
        watchPanelVisibility();
    }
})();
</script>
