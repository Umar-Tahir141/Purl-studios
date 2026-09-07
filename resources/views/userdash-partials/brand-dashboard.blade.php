@vite(['resources/css/userdash.css'])

@php
    // ── Existing required counts (unchanged data contract) ──
    $productsCount    = $productsCount ?? 0;
    $quotationsCount  = $quotationsCount ?? 0;
    $samplesCount     = $samplesCount ?? 0;
    $productionCount  = $productionCount ?? 0;

    // ── New optional counts. Pass these from the controller when ready;
    //    they safely fall back so nothing breaks if they're not sent. ──
    $billingCount = $billingCount ?? 0;

    // ── Trend badges (% up/down shown top-right of each stat card).
    //    Optional — wire real analytics later, these are safe fallbacks. ──
    $productsTrend   = $productsTrend   ?? 14;
    $reviewTrend     = $reviewTrend     ?? 14;
    $samplingTrend   = $samplingTrend   ?? -12;
    $productionTrend = $productionTrend ?? 25;
    $billingTrend    = $billingTrend    ?? 25;

    $productsDelta   = $productsDelta   ?? '+' . max(0, (int) round($productsCount * 0.12)) . ' this month';
    $reviewDelta     = $reviewDelta     ?? $quotationsCount . ' awaiting';
    $samplingDelta   = $samplingDelta   ?? $samplesCount . ' awaiting';
    $productionDelta = $productionDelta ?? '1 dispatched';
    $billingDelta    = $billingDelta    ?? '1 ready to pay';

    // ── Per-card sparkline series (8 points). Optional. ──
    $productsSparkline   = $productsSparkline   ?? [4, 6, 5, 7, 6, 8, 7, 9];
    $reviewSparkline     = $reviewSparkline     ?? [10, 9, 11, 8, 10, 7, 9, 8];
    $samplingSparkline   = $samplingSparkline   ?? [2, 3, 2, 4, 3, 5, 4, 4];
    $productionSparkline = $productionSparkline ?? [1, 2, 2, 3, 2, 3, 3, 3];
    $billingSparkline    = $billingSparkline    ?? [1, 1, 2, 1, 2, 1, 2, 1];

    // ── Order volume line chart. Optional. ──
    $orderVolumeWeeks      = $orderVolumeWeeks      ?? ['W1', 'W2', 'W3', 'W4', 'W5', 'W6', 'W7', 'W8'];
    $orderVolumeData       = $orderVolumeData       ?? [10, 18, 14, 22, 20, 30, 26, 36];
    $orderVolumeTrendLabel = $orderVolumeTrendLabel ?? '+18% vs prev';

    // ── Pipeline breakdown donut. Under Review / Sampling / In Production
    //    use the real counts you already pass in; Billing is optional until
    //    a controller value exists for it. "Quoted" removed per design —
    //    not tracked as its own pipeline stage. ──
    $pipeline = [
        ['label' => 'Under Review',  'value' => (int) $quotationsCount, 'color' => '#b45309'],
        ['label' => 'Sampling',      'value' => (int) $samplesCount,    'color' => '#7c3aed'],
        ['label' => 'In Production', 'value' => (int) $productionCount, 'color' => '#3b82f6'],
        ['label' => 'Billing',       'value' => (int) $billingCount,    'color' => '#f59e0b'],
    ];
    $pipelineTotal = max(1, array_sum(array_column($pipeline, 'value')));
@endphp

<style>
:root {
    --cs-gold: #c9a15a;
    --cs-gold-light: #f1dfb2;
    --cs-ink: #2a1f06;
    --cs-radius: 18px;
    --cs-shadow: 0 6px 20px rgba(76, 29, 149, 0.10);
    --cs-shadow-hover: 0 20px 44px rgba(76, 29, 149, 0.22);
    --cs-ease: cubic-bezier(0.4, 0, 0.2, 1);
    --cs-border: rgba(20, 16, 40, 0.08);
    --cs-subtitle: #767089;
}

/* ═══════════════════ GLOBAL OVERFLOW GUARD ═══════════════════
   Nothing in this panel should be able to push the viewport wider
   than it is — grids/flex children get min-width:0 throughout so
   they can shrink instead of forcing horizontal scroll. */
#panel-dashboard {
    max-width: 100%;
    overflow-x: hidden;
}
#panel-dashboard * {
    box-sizing: border-box;
}

/* ═══════════════════ OVERVIEW HEADER ═══════════════════ */
.ov-title {
    font-family: "Poppins", sans-serif;
    font-size: 24px;
    font-weight: 700;
    color: var(--text-primary);
    margin-bottom: 16px;
}

/* ═══════════════════ STAT CARDS ═══════════════════ */
.ov-stat-grid {
    display: grid;
    grid-template-columns: repeat(5, 1fr);
    gap: 14px;
    margin-bottom: 18px;
}
.ov-stat-card {
    background: var(--card);
    border: 1px solid var(--cs-border);
    border-radius: var(--cs-radius);
    padding: 16px 16px 14px;
    display: flex;
    flex-direction: column;
    gap: 14px;
    box-shadow: var(--cs-shadow);
    min-width: 0;
}
.ov-stat-top {
    display: flex;
    align-items: center;
    justify-content: space-between;
}
.ov-stat-icon {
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
.ov-trend {
    display: inline-flex;
    align-items: center;
    gap: 3px;
    font-size: 11px;
    font-weight: 700;
    padding: 3px 8px;
    border-radius: 999px;
    white-space: nowrap;
}
.ov-trend.up {
    color: #1a7d3a;
    background: rgba(34, 197, 94, 0.14);
}
.ov-trend.down {
    color: #c0392b;
    background: rgba(239, 68, 68, 0.14);
}
.ov-stat-body {
    display: flex;
    align-items: flex-end;
    justify-content: space-between;
    gap: 8px;
    min-width: 0;
}
.ov-stat-label {
    font-size: 10.5px;
    font-weight: 600;
    letter-spacing: 0.06em;
    text-transform: uppercase;
    color: var(--text-secondary);
    margin-bottom: 4px;
}
.ov-stat-value {
    font-family: "Poppins", sans-serif;
    font-size: 26px;
    font-weight: 700;
    color: var(--text-primary);
    line-height: 1;
}
.ov-stat-delta {
    font-size: 11px;
    color: var(--text-light);
    margin-top: 4px;
    white-space: nowrap;
}
.ov-spark {
    flex-shrink: 0;
    width: 84px !important;
    height: 38px !important;
}

/* ═══════════════════ CHART ROW ═══════════════════ */
.ov-chart-row {
    display: grid;
    grid-template-columns: 1.6fr 1fr;
    gap: 14px;
    margin-bottom: 24px;
    min-width: 0;
}
.ov-chart-card {
    background: var(--card);
    border: 1px solid var(--cs-border);
    border-radius: var(--cs-radius);
    padding: 18px 20px;
    box-shadow: var(--cs-shadow);
    min-width: 0;
    overflow: hidden;
}
.ov-chart-head {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 10px;
    margin-bottom: 12px;
    flex-wrap: wrap;
}
.ov-chart-title {
    font-size: 18px;
    font-weight: 700;
    color: var(--text-primary);
}
.ov-chart-subtitle {
    font-size: 14px;
    color: var(--text-secondary);
    margin-top: 2px;
}
.ov-badge-pill {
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
.ov-badge-dot {
    width: 6px;
    height: 6px;
    border-radius: 50%;
    background: var(--green);
}

/* Line chart: a fixed-height, fluid-width box. Chart.js's `responsive:true`
   resizes the canvas to match its *parent* — if the parent's own height
   comes from the canvas (the old markup), that's a circular reference and
   Chart.js can't resolve it without a hardcoded canvas size. This wrapper
   gives it a concrete box to resize into at every viewport width. */
.ov-line-chart-wrap {
    position: relative;
    width: 100%;
    height: 230px;
}
.ov-line-chart-wrap canvas {
    width: 100% !important;
    height: 100% !important;
}

.ov-donut-wrap {
    display: flex;
    align-items: center;
    gap: 18px;
    width: 100%;
    min-width: 0;
    margin-top: 2.5rem;
}
/* Canvas gets its own fixed square box, kept separate from the legend so
   the legend always has real space to shrink into instead of overflowing. */
.ov-donut-canvas-wrap {
    position: relative;
    width: 160px;
    height: 160px;
    flex-shrink: 0;
}
.ov-donut-canvas-wrap canvas {
    width: 100% !important;
    height: 100% !important;
}
.ov-legend {
    list-style: none;
    flex: 1;
    display: flex;
    flex-direction: column;
    gap: 10px;
    min-width: 0;
}
.ov-legend li {
    display: grid;
    grid-template-columns: 10px 1fr auto auto;
    align-items: center;
    gap: 8px;
    min-width: 0;
}
.ov-legend-row2 {
    display: block; /* was inline (default for <span>) — width/height were being ignored */
    grid-column: 2 / -1;
    width: 100%;    /* was a hardcoded 196.12px — now scales with the legend column */
    height: 4px;
    border-radius: 4px;
    background: var(--bg);
    overflow: hidden;
    margin-top: 4px;
}
.ov-legend-bar {
    display: block; /* was inline (default for <span>) — width % and height were being ignored */
    height: 100%;
    border-radius: 4px;
}
.ov-legend-dot {
    width: 8px;
    height: 8px;
    border-radius: 50%;
}
.ov-legend-label {
    font-size: 12.5px;
    color: var(--text-primary);
    font-weight: 500;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}
.ov-legend-value {
    font-size: 13px;
    font-weight: 700;
    color: var(--text-primary);
}
.ov-legend-pct {
    font-size: 11px;
    color: var(--text-light);
    min-width: 30px;
    text-align: right;
}

/* ═══════════════════ CATEGORY SHOWCASE HEADER ═══════════════════ */
.cat-showcase {
    margin-bottom: 24px;
}
.cat-showcase-head-row {
    display: flex;
    align-items: flex-end;
    justify-content: space-between;
    gap: 10px;
    margin-bottom: 14px;
    flex-wrap: wrap;
}
.cat-showcase-title {
    font-family: "Poppins", sans-serif;
    font-size: 24px;
    font-weight: 700;
    color: var(--text-primary);
}
.cat-showcase-sub {
    font-size: 13px;
    color: var(--text-secondary);
    display: inline;
    margin-left: 6px;
    font-weight: 400;
}
.cat-viewall {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    font-size: 13px;
    font-weight: 600;
    color: var(--purple-main);
    text-decoration: none;
    white-space: nowrap;
}
.cat-viewall:hover {
    text-decoration: underline;
}

/* ── FEATURED (active) CARD ── */
.cat-card--featured {
    display: grid;
    grid-template-columns: 1fr 1.15fr;
    gap: 0;
    background: #fff;
    border-radius: var(--cs-radius);
    overflow: hidden;
    border: 1px solid var(--cs-border);
    box-shadow: var(--cs-shadow);
    transition: transform 0.35s var(--cs-ease), box-shadow 0.35s var(--cs-ease);
    cursor: pointer;
    margin-bottom: 16px;
    min-width: 0;
}
.cat-card--featured:hover,
.cat-card--featured:focus-visible {
    transform: translateY(-4px);
    box-shadow: var(--cs-shadow-hover);
}
.cat-card--featured:focus-visible {
    outline: 3px solid var(--purple-light);
    outline-offset: 3px;
}
.cat-featured-left {
    padding: 34px 30px;
    display: flex;
    flex-direction: column;
    gap: 14px;
    min-width: 0;
}
.cat-featured-title {
    font-family: "Poppins", sans-serif;
    font-size: 34px;
    font-weight: 700;
    color: var(--text-primary);
    letter-spacing: -0.01em;
}
.cat-featured-sub {
    font-size: 14px;
    color: var(--cs-subtitle);
    margin-top: -8px;
}
.cat-tag-row {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
    margin-top: 4px;
}
.cat-tag {
    font-size: 12px;
    font-weight: 500;
    color: var(--text-secondary);
    background: var(--bg);
    border: 1px solid var(--border);
    border-radius: 999px;
    padding: 6px 13px;
}
.cat-featured-cta {
    display: flex;
    align-items: center;
    gap: 14px;
    margin-top: auto;
    padding-top: 18px;
    flex-wrap: wrap;
}
.cat-featured-note {
    font-size: 12.5px;
    color: var(--text-secondary);
}
.cat-featured-grid {
    display: block;
    min-height: 320px;
    height: 100%;
}
.cat-featured-grid img {
    width: 100%;
    height: 100%;
    min-height: 320px;
    object-fit: cover;
    display: block;
    border-radius: 18px;
}

/* ── PILLS (shared) ── */
.cat-pill {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 5px 12px;
    border-radius: 999px;
    font-size: 10.5px;
    font-weight: 700;
    letter-spacing: 0.06em;
    text-transform: uppercase;
    white-space: nowrap;
    width: fit-content;
}
.cat-pill--live {
    color: #1a7d3a;
    background: rgba(34, 197, 94, 0.12);
    border: 1px solid rgba(34, 197, 94, 0.3);
}
.cat-pill-dot {
    width: 6px;
    height: 6px;
    border-radius: 50%;
    background: var(--green);
    animation: csPulseDot 1.8s ease-in-out infinite;
}
.cat-pill--soon {
    color: #8a6d1d;
    background: rgba(201, 161, 90, 0.14);
    border: 1px solid rgba(201, 161, 90, 0.35);
}

.cat-explore-btn {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 11px 20px;
    border-radius: 999px;
    font-size: 13.5px;
    font-weight: 600;
    color: #fff;
    background: var(--purple-main);
    border: none;
    cursor: pointer;
    transition: background 0.2s ease, transform 0.2s ease;
}
.cat-explore-btn svg {
    transition: transform 0.2s ease;
}
.cat-card--featured:hover .cat-explore-btn {
    background: var(--purple-dark, #3b1479);
}
.cat-card--featured:hover .cat-explore-btn svg {
    transform: translateX(2px);
}

/* ── MINI (disabled/locked) CARDS ── */
.cat-mini-grid {
    display: none !important;
    grid-template-columns: repeat(3, 1fr);
    gap: 16px;
}
.cat-card--disabled {
    background: #fff;
    border-radius: var(--cs-radius);
    overflow: hidden;
    border: 1px solid var(--cs-border);
    box-shadow: var(--cs-shadow);
    cursor: not-allowed;
    min-width: 0;
}
.cat-mini-imgs {
    position: relative;
    height: 96px;
}
.cat-mini-imgs img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
    filter: grayscale(0.4) brightness(0.82);
}
.cat-mini-lock {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    width: 34px;
    height: 34px;
    border-radius: 50%;
    background: #fff;
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--text-secondary);
    box-shadow: 0 4px 14px rgba(0, 0, 0, 0.18);
}
.cat-mini-foot {
    padding: 14px 16px;
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 10px;
}
.cat-mini-foot h4 {
    font-family: "Poppins", sans-serif;
    font-size: 14.5px;
    font-weight: 700;
    color: var(--text-primary);
    margin-bottom: 2px;
}
.cat-mini-foot p {
    font-size: 11.5px;
    color: var(--cs-subtitle);
}

@keyframes csPulseDot {
    0%, 100% { box-shadow: 0 0 0 0 rgba(34, 197, 94, 0.55); }
    50% { box-shadow: 0 0 0 5px rgba(34, 197, 94, 0); }
}

@media (prefers-reduced-motion: reduce) {
    .cat-card--featured, .cat-pill-dot {
        animation: none !important;
        transition-duration: 0.01ms !important;
    }
}

/* ── RESPONSIVE ── */
@media (max-width: 1200px) {
    .ov-stat-grid { grid-template-columns: repeat(2, 1fr); }
}
@media (max-width: 1024px) {
    .ov-chart-row { grid-template-columns: 1fr; }
    .cat-card--featured { grid-template-columns: 1fr; }
    .cat-featured-grid { min-height: 240px; }
}
@media (max-width: 768px) {
    .ov-stat-grid { grid-template-columns: repeat(2, 1fr); }
    .cat-mini-grid { grid-template-columns: 1fr; }
    .cat-featured-title { font-size: 26px; }
}
@media (max-width: 640px) {
    /* Shrink the donut's own box only — the legend already flexes to
       whatever width remains, so nothing here can force overflow. */
    .ov-donut-wrap {
        gap: 12px;
    }
    .ov-donut-canvas-wrap {
        width: 110px;
        height: 110px;
    }
    .ov-line-chart-wrap {
        height: 200px;
    }
}
@media (max-width: 480px) {
    .ov-stat-grid { grid-template-columns: 1fr; }
    .ov-title { font-size: 19px; }
    .cat-featured-left { padding: 22px 18px; }
    .ov-chart-card { padding: 16px; }
    .ov-donut-canvas-wrap {
        width: 92px;
        height: 92px;
    }
    .ov-legend-label { max-width: 90px; }
}
</style>

<!-- ── DASHBOARD ── -->
<div class="panel active" id="panel-dashboard" data-turbo="false">

    <h2 class="ov-title">Overview</h2>

    <!-- ═══ STAT CARDS ═══ -->
    <div class="ov-stat-grid">

        <div class="ov-stat-card" style="--accent:#5b2fd4; --accent-soft:#ede9fe;">
            <div class="ov-stat-top">
                <div class="ov-stat-icon">
                    <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20.38 3.46 16 2a4 4 0 0 1-8 0L3.62 3.46a2 2 0 0 0-1.34 2.23l.58 3.57a1 1 0 0 0 .99.84H6v10c0 1.1.9 2 2 2h8a2 2 0 0 0 2-2V10h2.15a1 1 0 0 0 .99-.84l.58-3.57a2 2 0 0 0-1.34-2.23z"/></svg>
                </div>
                <span class="ov-trend {{ $productsTrend >= 0 ? 'up' : 'down' }}">
                    <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                        @if($productsTrend >= 0)<polyline points="3 17 10 10 15 15 21 7"/><polyline points="14 7 21 7 21 14"/>@else<polyline points="3 7 10 14 15 9 21 17"/><polyline points="14 17 21 17 21 10"/>@endif
                    </svg>
                    {{ abs($productsTrend) }}%
                </span>
            </div>
            <div class="ov-stat-body">
                <div>
                    <p class="ov-stat-label">Products</p>
                    <h3 class="ov-stat-value" id="productsCount">{{ $productsCount }}</h3>
                    <p class="ov-stat-delta">{{ $productsDelta }}</p>
                </div>
                <svg xmlns="http://www.w3.org/2000/svg" width="112" height="40" viewBox="0 0 112 40" fill="none">
<g clip-path="url(#clip0_2035_6167)">
<path d="M18.1604 37.483L31.5314 33.2104L44.9806 34.6346L58.3516 26.0894L71.8008 23.241L85.1718 17.5442L98.621 14.6958L111.992 8.99902V39.9962H18.1604V37.483Z" fill="url(#paint0_linear_2035_6167)"/>
<path d="M18.1604 37.483L31.5314 33.2104L44.9806 34.6346L58.3516 26.0894L71.8008 23.241L85.1718 17.5442L98.621 14.6958L111.992 8.99902" stroke="#6D4AFF" stroke-width="1.61873" stroke-linecap="round" stroke-linejoin="round"/>
</g>
<defs>
<linearGradient id="paint0_linear_2035_6167" x1="18.1604" y1="8.99902" x2="18.1604" y2="39.9962" gradientUnits="userSpaceOnUse">
<stop stop-color="#5A44E6" stop-opacity="0.22"/>
<stop offset="1" stop-color="#5A44E6" stop-opacity="0"/>
</linearGradient>
<clipPath id="clip0_2035_6167">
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
                <span class="ov-trend {{ $reviewTrend >= 0 ? 'up' : 'down' }}">
                    <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                        @if($reviewTrend >= 0)<polyline points="3 17 10 10 15 15 21 7"/><polyline points="14 7 21 7 21 14"/>@else<polyline points="3 7 10 14 15 9 21 17"/><polyline points="14 17 21 17 21 10"/>@endif
                    </svg>
                    {{ abs($reviewTrend) }}%
                </span>
            </div>
            <div class="ov-stat-body">
                <div>
                    <p class="ov-stat-label">Under Review</p>
                    <h3 class="ov-stat-value" id="quotationsCount">{{ $quotationsCount }}</h3>
                    <p class="ov-stat-delta">{{ $reviewDelta }}</p>
                </div>
                <svg xmlns="http://www.w3.org/2000/svg" width="112" height="40" viewBox="0 0 112 40" fill="none">
<g clip-path="url(#clip0_2035_6178)">
<path d="M18.1604 37.483L31.5314 28.0162L44.9806 32.7077L58.3516 20.8953L71.8008 23.241L85.1718 13.7743L98.621 18.4657L111.992 8.99902V39.9962H18.1604V37.483Z" fill="url(#paint0_linear_2035_6178)"/>
<path d="M18.1604 37.483L31.5314 28.0162L44.9806 32.7077L58.3516 20.8953L71.8008 23.241L85.1718 13.7743L98.621 18.4657L111.992 8.99902" stroke="#B45309" stroke-width="1.61873" stroke-linecap="round" stroke-linejoin="round"/>
</g>
<defs>
<linearGradient id="paint0_linear_2035_6178" x1="18.1604" y1="8.99902" x2="18.1604" y2="39.9962" gradientUnits="userSpaceOnUse">
<stop stop-color="#B45309" stop-opacity="0.22"/>
<stop offset="1" stop-color="#B45309" stop-opacity="0"/>
</linearGradient>
<clipPath id="clip0_2035_6178">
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
                <span class="ov-trend {{ $samplingTrend >= 0 ? 'up' : 'down' }}">
                    <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                        @if($samplingTrend >= 0)<polyline points="3 17 10 10 15 15 21 7"/><polyline points="14 7 21 7 21 14"/>@else<polyline points="3 7 10 14 15 9 21 17"/><polyline points="14 17 21 17 21 10"/>@endif
                    </svg>
                    {{ abs($samplingTrend) }}%
                </span>
            </div>
            <div class="ov-stat-body">
                <div>
                    <p class="ov-stat-label">Sampling</p>
                    <h3 class="ov-stat-value" id="samplesCount">{{ $samplesCount }}</h3>
                    <p class="ov-stat-delta">{{ $samplingDelta }}</p>
                </div>
               <svg xmlns="http://www.w3.org/2000/svg" width="112" height="40" viewBox="0 0 112 40" fill="none">
<g clip-path="url(#clip0_2035_6187)">
<path d="M15.1333 37.4019L28.9356 27.6298L42.8187 32.4726L56.6211 20.279L70.5042 22.7004L84.3065 12.9283L98.1896 17.7711L111.992 7.99902V39.9962H15.1333V37.4019Z" fill="url(#paint0_linear_2035_6187)"/>
<path d="M15.1333 37.4019L28.9356 27.6297L42.8187 32.4726L56.6211 20.279L70.5042 22.7004L84.3065 12.9283L98.1896 17.7711L111.992 7.99902" stroke="#2563EB" stroke-width="1.67095" stroke-linecap="round" stroke-linejoin="round"/>
</g>
<defs>
<linearGradient id="paint0_linear_2035_6187" x1="15.1333" y1="7.99902" x2="15.1333" y2="39.9962" gradientUnits="userSpaceOnUse">
<stop stop-color="#2563EB" stop-opacity="0.6"/>
<stop offset="1" stop-color="#C4D5FB" stop-opacity="0"/>
</linearGradient>
<clipPath id="clip0_2035_6187">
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
                <span class="ov-trend {{ $productionTrend >= 0 ? 'up' : 'down' }}">
                    <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                        @if($productionTrend >= 0)<polyline points="3 17 10 10 15 15 21 7"/><polyline points="14 7 21 7 21 14"/>@else<polyline points="3 7 10 14 15 9 21 17"/><polyline points="14 17 21 17 21 10"/>@endif
                    </svg>
                    {{ abs($productionTrend) }}%
                </span>
            </div>
            <div class="ov-stat-body">
                <div>
                    <p class="ov-stat-label">Production</p>
                    <h3 class="ov-stat-value" id="productionCount">{{ $productionCount }}</h3>
                    <p class="ov-stat-delta">{{ $productionDelta }}</p>
                </div>
               <svg xmlns="http://www.w3.org/2000/svg" width="112" height="40" viewBox="0 0 112 40" fill="none">
<g clip-path="url(#clip0_2035_6194)">
<path d="M15.9917 34.7834H29.6717L43.4318 20.2123H57.1118L70.8719 5.64118L84.5519 20.2123L98.312 5.64118H111.992V37.3548H15.9917V34.7834Z" fill="url(#paint0_linear_2035_6194)"/>
<path d="M15.9917 34.7834H29.6717L43.4318 20.2123H57.1118L70.8719 5.64118L84.5519 20.2123L98.312 5.64118H111.992" stroke="#AF52DE" stroke-width="1.65614" stroke-linecap="round" stroke-linejoin="round"/>
</g>
<defs>
<linearGradient id="paint0_linear_2035_6194" x1="15.9917" y1="5.64118" x2="15.9917" y2="37.3548" gradientUnits="userSpaceOnUse">
<stop stop-color="#AF52DE" stop-opacity="0.22"/>
<stop offset="1" stop-color="#AF52DE" stop-opacity="0"/>
</linearGradient>
<clipPath id="clip0_2035_6194">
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
                <span class="ov-trend {{ $billingTrend >= 0 ? 'up' : 'down' }}">
                    <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                        @if($billingTrend >= 0)<polyline points="3 17 10 10 15 15 21 7"/><polyline points="14 7 21 7 21 14"/>@else<polyline points="3 7 10 14 15 9 21 17"/><polyline points="14 17 21 17 21 10"/>@endif
                    </svg>
                    {{ abs($billingTrend) }}%
                </span>
            </div>
            <div class="ov-stat-body">
                <div>
                    <p class="ov-stat-label">Billing</p>
                    <h3 class="ov-stat-value" id="billingCount">{{ $billingCount }}</h3>
                    <p class="ov-stat-delta">{{ $billingDelta }}</p>
                </div>
                <svg xmlns="http://www.w3.org/2000/svg" width="112" height="40" viewBox="0 0 112 40" fill="none">
<g clip-path="url(#clip0_2035_6203)">
<path d="M21.1875 37.564H34.1271L47.1424 23.7815H60.0821L73.0974 9.99902L86.037 23.7815L99.0524 9.99902H111.992V39.9962H21.1875V37.564Z" fill="url(#paint0_linear_2035_6203)"/>
<path d="M21.1875 37.564H34.1271L47.1424 23.7815H60.0821L73.0974 9.99902L86.037 23.7815L99.0524 9.99902H111.992" stroke="#16A34A" stroke-width="1.56651" stroke-linecap="round" stroke-linejoin="round"/>
</g>
<defs>
<linearGradient id="paint0_linear_2035_6203" x1="21.1875" y1="9.99902" x2="21.1875" y2="39.9962" gradientUnits="userSpaceOnUse">
<stop stop-color="#16A34A" stop-opacity="0.22"/>
<stop offset="1" stop-color="#16A34A" stop-opacity="0"/>
</linearGradient>
<clipPath id="clip0_2035_6203">
<rect width="111.992" height="39.9962" fill="white"/>
</clipPath>
</defs>
</svg>
            </div>
        </div>

    </div>

    <!-- ═══ CHART ROW ═══ -->
    <div class="ov-chart-row">

        <div class="ov-chart-card ov-chart-card--line">
            <div class="ov-chart-head">
                <div>
                    <p class="ov-chart-title">Order volume</p>
                    <p class="ov-chart-subtitle">Units ordered · last 8 weeks</p>
                </div>
                <span class="ov-badge-pill"><span class="ov-badge-dot"></span>{{ $orderVolumeTrendLabel }}</span>
            </div>
            <div class="ov-line-chart-wrap">
                <canvas id="orderVolumeChart"></canvas>
            </div>
        </div>

        <div class="ov-chart-card ov-chart-card--donut">
            <div class="ov-chart-head">
                <div>
                    <p class="ov-chart-title">Pipeline breakdown</p>
                    <p class="ov-chart-subtitle">{{ $productsCount }} active products</p>
                </div>
            </div>
            <div class="ov-donut-wrap">
                <div class="ov-donut-canvas-wrap">
                    <canvas id="pipelineDonutChart"></canvas>
                </div>
                <ul class="ov-legend">
                    @foreach($pipeline as $slice)
                        @php $pct = round(($slice['value'] / $pipelineTotal) * 100); @endphp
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

    <!-- ═══ CATEGORY SHOWCASE ═══ -->
    <section class="cat-showcase" aria-label="Product categories">
        <div class="cat-showcase-head-row">
            <div>
                <span class="cat-showcase-title">Want to Start a New Product?</span>
                <span class="cat-showcase-sub">(Explore Categories)</span>
            </div>
            <!-- <a href="{{ route('dashboard.products') }}" class="cat-viewall">
                View all
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
            </a> -->
        </div>

        <!-- Featured / active card -->
        <!-- Featured / active card -->
<article class="cat-card cat-card--active cat-card--featured" data-category="knitwear" data-active="true"
    data-href="/dashboard/products/new" role="button" tabindex="0"
    aria-label="Knitwear — start building a new product">
    <div class="cat-featured-left">
        <span class="cat-pill cat-pill--live"><span class="cat-pill-dot"></span> Available now</span>
        <h3 class="cat-featured-title">Knitwear</h3>
        <p class="cat-featured-sub">Premium apparel collection</p>
        <div class="cat-tag-row">
            <span class="cat-tag">Tees</span>
            <span class="cat-tag">Hoodies</span>
            <span class="cat-tag">Polos</span>
            <span class="cat-tag">Trousers</span>
            <span class="cat-tag">and more</span>
        </div>
        <div class="cat-featured-cta">
            <button type="button" class="cat-explore-btn" tabindex="-1">
                Explore collection
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
            </button>
            <span class="cat-featured-note">10+ styles ready</span>
        </div>
    </div>
    <div class="cat-featured-grid">
        <img src="/images/knitwear-category.png" alt="Knitwear collection" loading="lazy">
    </div>
</article>

        <!-- Locked / coming soon cards -->
        <div class="cat-mini-grid">

            <article class="cat-card cat-card--disabled" data-category="denim" aria-disabled="true" aria-label="Denim — coming soon">
                <div class="cat-mini-imgs">
                    <img src="/images/denim-gallery.png" alt="" loading="lazy">
                    <div class="cat-mini-lock">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                    </div>
                </div>
                <div class="cat-mini-foot">
                    <div>
                        <h4>Denim</h4>
                        <p>Rugged textile craftsmanship</p>
                    </div>
                    <span class="cat-pill cat-pill--soon">Coming soon</span>
                </div>
            </article>

            <article class="cat-card cat-card--disabled" data-category="home-textile" aria-disabled="true" aria-label="Home Textile — coming soon">
                <div class="cat-mini-imgs">
                    <img src="/images/home-textile.png" alt="" loading="lazy">
                    <div class="cat-mini-lock">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                    </div>
                </div>
                <div class="cat-mini-foot">
                    <div>
                        <h4>Home Textile</h4>
                        <p>Interior fabric essentials</p>
                    </div>
                    <span class="cat-pill cat-pill--soon">Coming soon</span>
                </div>
            </article>

            <article class="cat-card cat-card--disabled" data-category="hidelab" aria-disabled="true" aria-label="Hidelab — coming soon">
                <div class="cat-mini-imgs">
                    <img src="/images/hide-lab.png" alt="" loading="lazy">
                    <div class="cat-mini-lock">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                    </div>
                </div>
                <div class="cat-mini-foot">
                    <div>
                        <h4>Hidelab</h4>
                        <p>Leather material innovation</p>
                    </div>
                    <span class="cat-pill cat-pill--soon">Coming soon</span>
                </div>
            </article>

        </div>
    </section>

    <!-- Upload Drop Zone (unchanged — still used by the Quick Start flow) -->
    <div class="upload-zone-wrapper" id="uploadZoneWrapper">
        <div class="upload-zone" id="uploadZone" onclick="document.getElementById('techpackInput').click()"
            ondragover="handleDragOver(event)" ondragleave="handleDragLeave(event)" ondrop="handleDrop(event)">
            <div class="upload-zone-icon">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2"
                    stroke-linecap="round" stroke-linejoin="round">
                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                    <polyline points="14 2 14 8 20 8" />
                    <line x1="12" y1="18" x2="12" y2="12" />
                    <line x1="9" y1="15" x2="12" y2="12" />
                    <line x1="15" y1="15" x2="12" y2="12" />
                </svg>
            </div>
            <h4>Drop your tech pack here</h4>
            <p>or click to browse your files</p>
            <span class="pdf-badge">
                <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                    <polyline points="14 2 14 8 20 8" />
                </svg>
                PDF only
            </span>
        </div>
        <div class="upload-progress" id="uploadProgress">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="var(--purple-main)" stroke-width="2">
                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                <polyline points="14 2 14 8 20 8" />
            </svg>
            <span class="upload-progress-name" id="uploadFileName">techpack.pdf</span>
            <span style="font-size:11px;color:var(--green);font-weight:600;">✓ Ready</span>
            <button class="upload-remove" onclick="clearUpload(event)" title="Remove">✕</button>
        </div>
        <input type="file" id="techpackInput" class="upload-file-input" accept=".pdf"
            onchange="handleFileSelect(event)">
    </div>

</div>




<script>
(function() {
    'use strict';

    // Delegated click/keyboard handler for the active card — navigates to the
    // category's start-product page. Unchanged from before.
    if (!window.__catShowcaseRedirectBound) {
        window.__catShowcaseRedirectBound = true;

        document.addEventListener('click', function(e) {
            const card = e.target.closest('.cat-card--active[data-active="true"]');
            if (!card) return;

            const href = card.dataset.href;
            if (!href) {
                console.error('[cat-showcase] active card has no data-href', card);
                return;
            }
            window.location.assign(href);
        });

        document.addEventListener('keydown', function(e) {
            if (e.key !== 'Enter' && e.key !== ' ') return;
            const card = e.target.closest('.cat-card--active[data-active="true"]');
            if (!card) return;
            e.preventDefault();
            const href = card.dataset.href;
            if (href) window.location.assign(href);
        });
    }
})();
</script>

<script>
(function() {
    'use strict';

    // Chart payload rendered from Blade (safe fallbacks already applied above).
    window.__ovChartData = {
        sparklines: {
            products:   @json($productsSparkline),
            review:     @json($reviewSparkline),
            sampling:   @json($samplingSparkline),
            production: @json($productionSparkline),
            billing:    @json($billingSparkline),
        },
        orderVolume: {
            labels: @json($orderVolumeWeeks),
            data:   @json($orderVolumeData),
        },
        pipeline: @json($pipeline),
    };

    // Chart.js v2 used `cutoutPercentage` (0-100 number), v3+ uses `cutout`
    // (string percentage or px). Detecting the major version lets this same
    // script produce a real donut hole either way, instead of silently
    // rendering a solid pie on older versions.
    function getChartMajorVersion() {
        const v = window.Chart && window.Chart.version;
        if (!v) return null;
        return parseInt(String(v).split('.')[0], 10);
    }

    function makeSparkline(ctx, data, color) {
        return new Chart(ctx, {
            type: 'line',
            data: {
                labels: data.map((_, i) => i),
                datasets: [{
                    data: data,
                    borderColor: color,
                    borderWidth: 2,
                    pointRadius: 0,
                    tension: 0.4,
                    fill: false,
                }],
            },
            options: {
                responsive: false,
                maintainAspectRatio: false,
                animation: false,
                plugins: { legend: { display: false }, tooltip: { enabled: false } },
                scales: {
                    x: { display: false },
                    y: { display: false },
                },
                elements: { line: { borderJoinStyle: 'round' } },
            },
        });
    }

    // Debounce helper for resize-driven chart reflows.
    function debounce(fn, wait) {
        let t;
        return function(...args) {
            clearTimeout(t);
            t = setTimeout(() => fn.apply(this, args), wait);
        };
    }

    function initCharts() {
        if (window.__ovChartsInitialized) return;
        window.__ovChartsInitialized = true;

        const d = window.__ovChartData;

        const sparkMap = [
            ['sparkProducts',   d.sparklines.products,   '#5b2fd4'],
            ['sparkReview',     d.sparklines.review,     '#c2540a'],
            ['sparkSampling',   d.sparklines.sampling,   '#2563eb'],
            ['sparkProduction', d.sparklines.production, '#7c3aed'],
            ['sparkBilling',    d.sparklines.billing,    '#16a34a'],
        ];
        sparkMap.forEach(([id, data, color]) => {
            const el = document.getElementById(id);
            if (el && !el.__chartInstance) {
                el.__chartInstance = makeSparkline(el.getContext('2d'), data, color);
            }
        });

        const lineCtx = document.getElementById('orderVolumeChart');
        if (lineCtx && !lineCtx.__chartInstance) {
            const gradient = lineCtx.getContext('2d').createLinearGradient(0, 0, 0, 220);
            gradient.addColorStop(0, 'rgba(91,47,212,0.28)');
            gradient.addColorStop(1, 'rgba(91,47,212,0)');

            lineCtx.__chartInstance = new Chart(lineCtx.getContext('2d'), {
                type: 'line',
                data: {
                    labels: d.orderVolume.labels,
                    datasets: [{
                        data: d.orderVolume.data,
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
                    resizeDelay: 100,
                    plugins: { legend: { display: false } },
                    scales: {
                        x: { grid: { display: false }, ticks: { color: '#9ca3af', font: { size: 11 } } },
                        y: {
                            beginAtZero: true,
                            grid: { color: '#f0eefb' },
                            ticks: { color: '#9ca3af', font: { size: 11 }, stepSize: 18 },
                        },
                    },
                },
            });
        }

        const donutCtx = document.getElementById('pipelineDonutChart');
        if (donutCtx && !donutCtx.__chartInstance) {
            const majorVersion = getChartMajorVersion();

            const donutOptions = {
                responsive: true,
                maintainAspectRatio: false,
                resizeDelay: 100,
                plugins: { legend: { display: false } },
            };

            if (majorVersion !== null && majorVersion < 3) {
                // Chart.js v2 API
                donutOptions.cutoutPercentage = 58;
            } else {
                // Chart.js v3+ API
                donutOptions.cutout = '58%';
            }

            donutCtx.__chartInstance = new Chart(donutCtx.getContext('2d'), {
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

        // Chart.js's own ResizeObserver handles most reflows, but some hosts
        // (this panel included) toggle layout via JS class changes rather
        // than a plain viewport resize, which doesn't always fire a resize
        // event Chart.js catches. Force both chart instances to re-check
        // their container size on window resize as a safety net.
        window.addEventListener('resize', debounce(function() {
            if (lineCtx && lineCtx.__chartInstance) lineCtx.__chartInstance.resize();
            if (donutCtx && donutCtx.__chartInstance) donutCtx.__chartInstance.resize();
        }, 150));
    }

    // Chart.js is already loaded on this page elsewhere — no dynamic script
    // injection needed. Just wait for it to exist, then init once. The poll
    // gives up after ~10s (matching facultydash-partials/dashboard.blade.php)
    // instead of spinning a 50ms timer forever when Chart.js never arrives.
    if (window.Chart) {
        initCharts();
    } else {
        document.addEventListener('DOMContentLoaded', function poll() {
            let tries = 0;
            const wait = setInterval(() => {
                if (window.Chart) { clearInterval(wait); initCharts(); }
                else if (++tries > 200) { clearInterval(wait); }
            }, 50);
        });
    }
})();
</script>