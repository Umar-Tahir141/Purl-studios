{{--
    resources/views/faculty/techpack-sheet.blade.php
    ────────────────────────────────────────────────────────────────
    Standalone, print-ready Tech Pack sheet for a Tech Pack Builder
    product. Reached from the faculty products grid's Download button:
        GET /faculty/dashboard/products/{product}/download

    Renders every one of the 7 builder steps as a manufacturing
    reference. "Download PDF" opens the browser's print dialog with
    print styles applied (A4, page breaks between sections) and returns
    the faculty member to the products list once the dialog closes.

    Self-contained by design — it loads no dashboard CSS/JS, so nothing
    here can affect the dashboard UI.
--}}
@php
    /* ── Small formatting helpers, local to this sheet ───────────── */
    $arr = function ($v): array {
        if (is_array($v)) return $v;
        if (is_string($v) && $v !== '') { $d = json_decode($v, true); return is_array($d) ? $d : []; }
        return [];
    };
    $txt = function ($v, $dash = '—') {
        if (is_array($v)) $v = implode(', ', array_filter($v, 'is_scalar'));
        $v = is_scalar($v) ? trim((string) $v) : '';
        return $v === '' ? $dash : $v;
    };
    /* Colour object from Step 1: { type:'predefined', code, name, hex } | { type:'custom', code } */
    $colorHex = function ($c) {
        $c = is_array($c) ? $c : [];
        $hex = $c['hex'] ?? null;
        return (is_string($hex) && preg_match('/^#[0-9a-fA-F]{3,8}$/', $hex)) ? $hex : null;
    };
    $colorText = function ($c) {
        $c = is_array($c) ? $c : [];
        $parts = array_filter([$c['name'] ?? null, $c['code'] ?? null], fn ($p) => is_string($p) && trim($p) !== '');
        return $parts ? implode(' · ', $parts) : '—';
    };
    /* Only render <img> for values that a browser can actually load. */
    $src = function ($v) {
        if (!is_string($v) || $v === '') return null;
        if (str_starts_with($v, 'data:image/')) return $v;
        if (str_starts_with($v, 'http://') || str_starts_with($v, 'https://')) return $v;
        if (str_starts_with($v, '/')) return $v;
        return null;
    };
    $num = function ($v, $dp = 1) {
        if (!is_numeric($v)) return null;
        return rtrim(rtrim(number_format((float) $v, $dp, '.', ''), '0'), '.') ?: '0';
    };
    $humanKey = function ($k) {
        // Guard added: some saved payloads (e.g. an Embellishment design's
        // printingType) can be an array like {value, label} instead of a
        // plain string. The old version — fn ($k) => ucwords(str_replace(
        // ['_','-'], ' ', (string) $k)) — did (string) $k directly, and
        // (string) on an array throws "Array to string conversion" instead
        // of a warning once Laravel's debug handler is on, which crashed
        // the whole sheet. Every call site keeps its exact previous output
        // for the normal (string) case; only the array case is new.
        if (is_array($k)) {
            $k = $k['label'] ?? $k['name'] ?? $k['value'] ?? $k['key'] ?? implode(', ', array_filter($k, 'is_scalar'));
        }
        return ucwords(str_replace(['_', '-'], ' ', (string) $k));
    };

    $done = fn (int $step) => in_array($step, $completedSteps, true);

    $styleRef = 'PS-' . str_pad((string) $product->id, 5, '0', STR_PAD_LEFT);
    $frontImg = $src($variant['frontImg'] ?? null) ?: $src($product->techpack_front_image);
    $backImg  = $src($variant['backImg'] ?? null);

    /* ── Static annotated-diagram lookups ─────────────────────────
       Mirrors MEASUREMENT_SETS[key].image in resources/js/step-2.js and
       CONSTRUCTION_DATA[key].chart in resources/js/step-7.js, keyed by the
       exact variant string both modules save into getData().variant
       (techpack_step_2_data.variant / techpack_step_4_data.variant).
       Now shared with FacultyDashboardController::downloadFolder() via
       config/techpack.php so the sheet and the ZIP export can never drift
       apart. A missing/unrecognised key just resolves to null and the
       diagram block below is skipped — no error either way. */
    $measurementImageMap  = config('techpack.measurement_images', []);
    $constructionImageMap = config('techpack.construction_images', []);
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Tech Pack · {{ $product->name }} · {{ $styleRef }}</title>
<style>
    :root{
        --ink:#111827; --ink-2:#374151; --ink-3:#6b7280;
        --line:#d1d5db; --line-2:#e5e7eb;
        --band:#f9fafb; --accent:#5c2fd4; --accent-soft:#f5f3ff;
        --ok:#16a34a; --warn:#b45309;
    }
    *{box-sizing:border-box;}
    html,body{margin:0;padding:0;}
    body{
        background:#eef0f4; color:var(--ink);
        font-family:-apple-system,BlinkMacSystemFont,"Segoe UI",Roboto,Helvetica,Arial,sans-serif;
        font-size:11px; line-height:1.45; -webkit-print-color-adjust:exact; print-color-adjust:exact;
    }
    .sheet{max-width:820px;margin:0 auto;padding:0 0 60px;}

    /* ── Toolbar (screen only) ─────────────────────────────── */
    .tp-bar{
        position:sticky; top:0; z-index:10; display:flex; align-items:center; gap:10px;
        background:#fff; border-bottom:1px solid var(--line); padding:10px 16px;
        box-shadow:0 1px 6px rgba(17,24,39,.06);
    }
    .tp-bar h1{font-size:13px;font-weight:700;margin:0;flex:1;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;}
    .tp-bar small{color:var(--ink-3);font-weight:500;}
    .tp-btn{
        display:inline-flex;align-items:center;gap:6px;cursor:pointer;
        font:inherit;font-size:12px;font-weight:600;border-radius:7px;padding:7px 13px;
        border:1px solid var(--line); background:#fff; color:var(--ink-2);
        text-decoration:none;
    }
    .tp-btn:hover{background:var(--band);}
    .tp-btn--primary{background:var(--accent);border-color:var(--accent);color:#fff;}
    .tp-btn--primary:hover{background:#4b23b3;}

    /* ── Page & section chrome ─────────────────────────────── */
    .page{background:#fff;margin:16px 0;padding:22px 24px;border:1px solid var(--line);border-radius:4px;}
    .masthead{display:flex;gap:14px;align-items:flex-start;border-bottom:2px solid var(--ink);padding-bottom:10px;}
    .masthead .brand{font-size:16px;font-weight:800;letter-spacing:.06em;text-transform:uppercase;}
    .masthead .brand span{display:block;font-size:9px;font-weight:600;letter-spacing:.14em;color:var(--ink-3);margin-top:2px;}
    .masthead .doc{margin-left:auto;text-align:right;}
    .masthead .doc b{display:block;font-size:13px;font-weight:800;letter-spacing:.04em;}
    .masthead .doc small{color:var(--ink-3);}

    .refgrid{display:grid;grid-template-columns:repeat(4,1fr);border:1px solid var(--line);border-top:none;}
    .refgrid > div{padding:6px 8px;border-right:1px solid var(--line);border-bottom:1px solid var(--line);min-width:0;}
    .refgrid > div:nth-child(4n){border-right:none;}
    .refgrid dt{font-size:8px;font-weight:700;letter-spacing:.09em;text-transform:uppercase;color:var(--ink-3);margin:0 0 2px;}
    .refgrid dd{margin:0;font-size:11px;font-weight:600;word-break:break-word;}

    .sec{margin-top:18px;}
    .sec-head{
        display:flex;align-items:center;gap:8px;background:var(--ink);color:#fff;
        padding:5px 10px;border-radius:3px 3px 0 0;
    }
    .sec-head .n{
        flex:none;width:18px;height:18px;border-radius:50%;background:#fff;color:var(--ink);
        font-size:10px;font-weight:800;display:flex;align-items:center;justify-content:center;
    }
    .sec-head h2{font-size:11px;font-weight:700;letter-spacing:.1em;text-transform:uppercase;margin:0;flex:1;}
    .sec-head .st{font-size:8px;font-weight:700;letter-spacing:.08em;text-transform:uppercase;padding:2px 7px;border-radius:20px;background:rgba(255,255,255,.16);}
    .sec-head .st.is-done{background:#dcfce7;color:#166534;}
    .sec-body{border:1px solid var(--line);border-top:none;padding:12px;}

    table{width:100%;border-collapse:collapse;}
    th,td{border:1px solid var(--line-2);padding:5px 7px;text-align:left;vertical-align:top;font-size:10.5px;}
    thead th{background:var(--band);font-size:8.5px;font-weight:700;letter-spacing:.07em;text-transform:uppercase;color:var(--ink-2);}
    tbody tr:nth-child(even) td{background:#fcfcfd;}
    td.num,th.num{text-align:right;font-variant-numeric:tabular-nums;}
    tfoot td{background:var(--accent-soft);font-weight:700;}

    .swatch{display:inline-block;width:11px;height:11px;border-radius:3px;border:1px solid var(--line);vertical-align:-1px;margin-right:5px;}
    .chip{display:inline-block;font-size:9px;font-weight:700;padding:1.5px 7px;border-radius:20px;background:var(--accent-soft);color:var(--accent);}
    .chip.grey{background:var(--band);color:var(--ink-3);}
    .muted{color:var(--ink-3);}
    .empty{padding:9px 2px;color:var(--ink-3);font-style:italic;font-size:10.5px;}
    .subhead{font-size:9px;font-weight:800;letter-spacing:.1em;text-transform:uppercase;color:var(--accent);margin:14px 0 6px;padding-bottom:3px;border-bottom:1px solid var(--line-2);}
    .subhead:first-child{margin-top:0;}

    .thumbs{display:grid;grid-template-columns:repeat(auto-fill,minmax(112px,1fr));gap:9px;}
    .thumb{border:1px solid var(--line-2);border-radius:4px;overflow:hidden;background:var(--band);}
    .thumb img{display:block;width:100%;height:92px;object-fit:contain;background:#fff;}
    .thumb .cap{padding:4px 6px;font-size:9px;line-height:1.35;border-top:1px solid var(--line-2);}
    .thumb .cap b{display:block;font-size:9.5px;font-weight:700;word-break:break-word;}

    .figs{display:flex;gap:14px;flex-wrap:wrap;}
    .fig{flex:1 1 200px;min-width:170px;border:1px solid var(--line-2);border-radius:4px;overflow:hidden;}
    .fig img{display:block;width:100%;height:230px;object-fit:contain;background:#fff;}
    .fig .cap{background:var(--band);border-top:1px solid var(--line-2);padding:4px 8px;font-size:8.5px;font-weight:700;letter-spacing:.09em;text-transform:uppercase;color:var(--ink-3);text-align:center;}

    /* Embellishment garment placement preview — mirrors step-4.js's own
       canvas: garment photo via object-fit:contain inside a square box,
       artwork positioned as a percentage of that same square. */
    .emb-mockup{margin-bottom:14px;}
    .emb-mockup-box{
        position:relative; width:220px; max-width:100%; aspect-ratio:1/1;
        border:1px solid var(--line-2); border-radius:4px; background:#fff; overflow:hidden;
    }
    .emb-mockup-garment{position:absolute; inset:0; width:100%; height:100%; object-fit:contain; background:#fff;}
    .emb-mockup-art{position:absolute; object-fit:contain; transform-origin:top left; pointer-events:none;}
    .emb-mockup-cap{margin:5px 0 0; font-size:8.5px; color:var(--ink-3); max-width:420px;}

    .mini{width:34px;height:34px;object-fit:contain;background:#fff;border:1px solid var(--line-2);border-radius:3px;display:block;}
    .cellstack{display:flex;align-items:center;gap:6px;}

    .note{margin-top:10px;padding:7px 9px;background:var(--band);border-left:3px solid var(--accent);font-size:10px;color:var(--ink-2);}
    .footer{margin-top:16px;padding-top:8px;border-top:1px solid var(--line);display:flex;gap:10px;font-size:8.5px;color:var(--ink-3);}
    .footer span:last-child{margin-left:auto;}

    /* ── Print ─────────────────────────────────────────────── */
    @media print{
        @page{size:A4 portrait;margin:11mm 10mm;}
        body{background:#fff;font-size:9.5px;}
        .tp-bar,.no-print{display:none !important;}
        .sheet{max-width:none;padding:0;}
        .page{margin:0;padding:0;border:none;border-radius:0;}
        .sec{page-break-inside:avoid;break-inside:avoid;margin-top:12px;}
        .sec.break{page-break-before:always;break-before:page;}
        .sec-head{-webkit-print-color-adjust:exact;print-color-adjust:exact;}
        table{page-break-inside:auto;}
        tr,.thumb,.fig,.emb-mockup-box{page-break-inside:avoid;break-inside:avoid;}
        thead{display:table-header-group;}
        .fig img{height:170px;}
        .thumb img{height:74px;}
    }
</style>
@if($pdf ?? false)
{{-- ═══════════════════════════════════════════════════════════════════
     DomPDF-only overrides. Emitted after the main stylesheet so it wins on
     equal specificity, and only when the sheet is rendered for the PDF —
     the browser preview never receives a byte of this block.

     DomPDF 3.1.6 supports NONE of: flexbox, CSS grid, aspect-ratio,
     object-fit, inset, position:sticky, box-sizing. Every rule below is a
     like-for-like restatement of the screen layout using only the display
     modes DomPDF does implement (block / inline-block / table / table-cell,
     float, percentage widths, page-break-*). Dimensions are the ones the
     browser print stylesheet already uses.
     Content box on A4 portrait at 11mm/10mm margins, 96 dpi = 718px wide.
     ═══════════════════════════════════════════════════════════════════ --}}
<style>
    @page{size:A4 portrait;margin:11mm 10mm;}

    /* DejaVu ships with DomPDF; the screen stack (-apple-system, Segoe UI,
       Roboto…) resolves to nothing and falls back to the serif default. */
    body{
        background:#fff; font-size:9.5px; line-height:1.4;
        font-family:"DejaVu Sans",Helvetica,Arial,sans-serif;
    }
    .sheet{max-width:none;margin:0;padding:0;}
    .page{margin:0;padding:0;border:none;border-radius:0;}

    /* ── Masthead: 2 flex children → one table row ──────────── */
    .masthead{display:table;width:100%;padding-bottom:8px;}
    .masthead .brand{display:table-cell;vertical-align:bottom;font-size:15px;}
    .masthead .doc{display:table-cell;vertical-align:bottom;text-align:right;}

    /* ── Reference grid: 4-up. Percentages are content-box here (no
          box-sizing), so cell padding moves onto the dt/dd blocks and
          font-size:0 on the wrapper kills inline whitespace gaps. ── */
    .refgrid{display:block;font-size:0;border:none;}
    .refgrid > div{
        display:inline-block; vertical-align:top; width:24.5%;
        padding:0; border:none;
        border-left:1px solid var(--line); border-bottom:1px solid var(--line);
        font-size:9px;
    }
    .refgrid dt{padding:5px 7px 0 7px;}
    .refgrid dd{padding:0 7px 5px 7px;font-size:9.5px;}

    /* ── Section header: 3 flex children → one table row. The row is
          ~18px tall, so border-radius keeps the number a circle and the
          status a pill, exactly as on screen. ── */
    .sec{margin-top:12px;}
    .sec-head{display:table;width:100%;padding:3px 9px;border-radius:0;}
    .sec-head .n{
        display:table-cell; width:18px; height:18px; vertical-align:middle;
        text-align:center; font-size:10px; border-radius:9px;
    }
    .sec-head h2{display:table-cell;vertical-align:middle;padding-left:8px;font-size:10px;}
    .sec-head .st{
        display:table-cell; width:1%; vertical-align:middle; text-align:center;
        white-space:nowrap; padding:0 8px; border-radius:9px;
        /* Solid, not the screen's rgba() white — an ignored alpha channel
           would paint white text onto a white pill. */
        background:#374151; color:#fff;
    }
    .sec-body{padding:10px;}

    /* ── Thumbnail grid → 4-up inline-block. object-fit has no DomPDF
          equivalent, so images keep their aspect ratio via height:auto
          instead of being stretched into a fixed box. ── */
    .thumbs{display:block;font-size:0;}
    .thumb{
        display:inline-block; vertical-align:top; width:23%;
        margin:0 1% 8px 0; font-size:9px;
    }
    .thumb img{width:100%;height:auto;border-bottom:1px solid var(--line-2);}

    /* ── Garment views → 2-up inline-block ─────────────────── */
    .figs{display:block;font-size:0;}
    .fig{display:inline-block;vertical-align:top;width:48%;min-width:0;margin:0 1% 0 0;font-size:9px;}
    .fig img{width:100%;height:auto;}

    /* ── Placement preview: composited to one flat PNG server-side ── */
    .emb-flat{
        display:block; width:230px; border:1px solid var(--line-2);
        border-radius:4px; background:#fff;
    }

    .mini{display:inline-block;width:26px;height:auto;vertical-align:middle;}
    .cellstack{display:block;}
    .cellstack .mini{margin-right:5px;}

    .footer{display:block;}
    .footer span{display:inline-block;margin-right:14px;}
    .footer span:last-child{float:right;margin-right:0;}

    /* ── Pagination. Sections are taller than a page, so the screen
          stylesheet's blanket .sec{page-break-inside:avoid} must be undone
          or DomPDF pushes whole sections and leaves half-empty pages. ── */
    .sec{page-break-inside:auto;}
    .sec.break{page-break-before:always;}
    table{page-break-inside:auto;}
    thead{display:table-header-group;}
    tr,.thumb,.fig,.emb-flat{page-break-inside:avoid;}
</style>
@endif
</head>
<body>

{{-- Screen-only toolbar. Removed from the markup entirely when the sheet is
     rendered for DomPDF ($pdf === true) so no button can ever reach the PDF,
     even if a CSS rule fails to apply. The browser path leaves $pdf unset. --}}
@if(!($pdf ?? false))
<div class="tp-bar no-print">
    <button type="button" class="tp-btn" onclick="tpGoBack()">&larr; Back</button>
    <h1>{{ $product->name }} <small>· {{ $styleRef }}</small></h1>
    <button type="button" class="tp-btn tp-btn--primary" onclick="tpDownloadPdf()">
        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
        Download PDF
    </button>
    {{-- Additive: the whole pack (sheet + generated charts + customer
         uploads) as one ZIP. Plain link so the browser handles the
         download; the Download PDF button above is unchanged. --}}
    <a class="tp-btn" href="{{ $folderUrl }}" title="Download the complete tech pack folder as a ZIP">
        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z"/></svg>
        Download Folder
    </a>
</div>
@endif

<div class="sheet">
<div class="page">

    {{-- ══════════ MASTHEAD ══════════ --}}
    <div class="masthead">
        <div class="brand">Purl Studios<span>Technical Specification Sheet</span></div>
        <div class="doc">
            <b>TECH PACK</b>
            <small>{{ now()->format('d/m/Y') }}</small>
        </div>
    </div>

    <dl class="refgrid">
        <div><dt>Style Ref</dt><dd>{{ $styleRef }}</dd></div>
        <div><dt>Style Name</dt><dd>{{ $txt($product->name) }}</dd></div>
        <div><dt>Customer</dt><dd>{{ $txt($ownerName) }}</dd></div>
        <div><dt>Contact</dt><dd style="font-weight:500;">{{ $txt($ownerEmail) }}</dd></div>

        <div><dt>Garment Type</dt><dd>{{ $txt($product->product_type) }}</dd></div>
        <div><dt>Fit / Variant</dt><dd>{{ $txt($variant['name'] ?? null) }}</dd></div>
        <div><dt>Category</dt><dd>{{ $txt($intake['product_category'] ?? null) }}</dd></div>
        <div><dt>Gender</dt><dd>{{ $txt(ucfirst((string) $product->gender)) }}</dd></div>

        <div><dt>Order Quantity</dt><dd>{{ $txt($product->quantity) }}</dd></div>
        <div><dt>Collection</dt><dd>{{ $txt($product->collection->name ?? ($intake['collection_name'] ?? null), 'Pre Developed Fits') }}</dd></div>
        <div><dt>Base Fit</dt><dd>{{ $txt($fitName ?? null) }}</dd></div>
        <div>
            <dt>Tech Pack Status</dt>
            <dd>
                @if($product->techpack_status === 'complete')
                    <span class="chip" style="background:#dcfce7;color:#166534;">Complete · {{ $totalSteps }}/{{ $totalSteps }}</span>
                @else
                    <span class="chip" style="background:#fef3c7;color:var(--warn);">Incomplete · {{ count($completedSteps) }}/{{ $totalSteps }}</span>
                @endif
            </dd>
        </div>
    </dl>

    @if($txt($product->description, '') !== '')
        <div class="note"><b>Description:</b> {{ $product->description }}</div>
    @endif

    @if(count($completedSteps) < $totalSteps)
        <div class="note" style="border-left-color:var(--warn);background:#fffbeb;">
            <b>Incomplete tech pack.</b> The customer has finished
            {{ count($completedSteps) }} of {{ $totalSteps }} steps. Sections marked
            <em>Not completed</em> below were never submitted and must be
            confirmed with the customer before sampling.
        </div>
    @endif

    {{-- ══════════ GARMENT VIEWS ══════════ --}}
    @if($frontImg || $backImg)
    <div class="sec">
        <div class="sec-head"><span class="n">&#9788;</span><h2>Garment Views</h2><span class="st">Reference</span></div>
        <div class="sec-body">
            <div class="figs">
                @if($frontImg)
                    <div class="fig"><img src="{{ $frontImg }}" alt="Front view"><div class="cap">Front as worn</div></div>
                @endif
                @if($backImg)
                    <div class="fig"><img src="{{ $backImg }}" alt="Back view"><div class="cap">Back as worn</div></div>
                @endif
            </div>
        </div>
    </div>
    @endif

    {{-- ══════════ 1 · FABRICS & MATERIALS ══════════ --}}
    @php $fabRows = array_values(array_filter($sheet['fabrics'], 'is_array')); @endphp
    <div class="sec">
        <div class="sec-head">
            <span class="n">1</span><h2>Fabric &amp; Materials</h2>
            <span class="st {{ $done(1) ? 'is-done' : '' }}">{{ $done(1) ? 'Completed' : 'Not completed' }}</span>
        </div>
        <div class="sec-body">
            @if(!$fabRows)
                <div class="empty">No fabric or material rows were saved for this style.</div>
            @else
                <table>
                    <thead><tr>
                        <th style="width:10%;">Type</th>
                        <th style="width:22%;">Material / Fabric</th>
                        <th style="width:20%;">Composition</th>
                        <th style="width:10%;" class="num">Weight (GSM)</th>
                        <th style="width:18%;">Placement</th>
                        <th style="width:20%;">Colour (Pantone TCX)</th>
                    </tr></thead>
                    <tbody>
                    @foreach($fabRows as $r)
                        @php $kind = strtolower($txt($r['kind'] ?? '', '')); @endphp
                        <tr>
                            <td><span class="chip {{ $kind === 'rib' ? '' : 'grey' }}">{{ $kind === '' ? '—' : ($kind === 'rib' ? 'Rib' : ($kind === 'custom' ? 'Custom' : 'Fabric')) }}</span></td>
                            <td><b>{{ $txt($r['name'] ?? null) }}</b></td>
                            <td>{{ $txt($r['composition'] ?? null) }}</td>
                            <td class="num">{{ $txt($r['gsm'] ?? null) }}</td>
                            <td>{{ $txt($r['placement'] ?? null) }}</td>
                            <td>
                                @php $hex = $colorHex($r['color'] ?? null); @endphp
                                @if($hex)<span class="swatch" style="background:{{ $hex }};"></span>@endif
                                {{ $colorText($r['color'] ?? null) }}
                                @if(($r['color']['type'] ?? null) === 'custom')<span class="muted"> (custom)</span>@endif
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            @endif
        </div>
    </div>

    {{-- ══════════ 2 · SIZE SET, MEASUREMENTS & QUANTITY ══════════ --}}
    @php
        $sz        = $sheet['sizing'];
        $szSizes   = array_values(array_filter((array) ($sz['selectedSizes'] ?? []), 'is_scalar'));
        $szMeas    = array_values(array_filter((array) ($sz['measurements'] ?? []), 'is_array'));
        $szQty     = is_array($sz['quantities'] ?? null) ? $sz['quantities'] : [];
        $szUnit    = strtolower($txt($sz['unit'] ?? 'in', 'in'));
        $inToCm    = 2.54;
        $szTotal   = $sz['totalQuantity'] ?? array_sum(array_map('intval', $szQty));
        // Variant string saved by TPStep2.getData() (falls back to the
        // Step 1 intake variant key if this step's own value is missing),
        // used only to look up the annotated measurement diagram below.
        $szVariant  = $txt($sz['variant'] ?? ($variant['key'] ?? null), '');
        $szChartSrc = $szVariant !== '' ? ($measurementImageMap[$szVariant] ?? null) : null;
        // Only keep measurement rows that actually carry a value for a selected size.
        $szMeasRows = array_values(array_filter($szMeas, function ($m) use ($szSizes) {
            $v = is_array($m['values_in'] ?? null) ? $m['values_in'] : [];
            foreach ($szSizes as $s) { if (isset($v[$s]) && is_numeric($v[$s]) && (float) $v[$s] > 0) return true; }
            return false;
        }));
    @endphp
    <div class="sec break">
        <div class="sec-head">
            <span class="n">2</span><h2>Size Set, Measurements &amp; Quantity</h2>
            <span class="st {{ $done(2) ? 'is-done' : '' }}">{{ $done(2) ? 'Completed' : 'Not completed' }}</span>
        </div>
        <div class="sec-body">
            @if(!$szSizes && !$szMeasRows)
                <div class="empty">No size set, measurement chart or quantity breakdown was saved for this style.</div>
            @else
                <div class="subhead">Order Breakdown — {{ count($szSizes) }} size{{ count($szSizes) === 1 ? '' : 's' }}</div>
                <table>
                    <thead><tr>
                        <th>Size</th>
                        @foreach($szSizes as $s)<th class="num">{{ $s }}</th>@endforeach
                        <th class="num">Total</th>
                    </tr></thead>
                    <tbody><tr>
                        <td><b>Quantity (pcs)</b></td>
                        @foreach($szSizes as $s)<td class="num">{{ (int) ($szQty[$s] ?? 0) }}</td>@endforeach
                        <td class="num"><b>{{ (int) $szTotal }}</b></td>
                    </tr></tbody>
                </table>

                @if($szMeasRows)
                    @if($szChartSrc)
                        <div class="subhead">Measurement Diagram</div>
                        <div class="figs">
                            <div class="fig">
                                <img src="{{ $szChartSrc }}" alt="Measurement diagram">
                                <div class="cap">Labelled measurement points — {{ $txt($fitName ?? ($variant['name'] ?? null), 'Reference chart') }}</div>
                            </div>
                        </div>
                    @endif

                    <div class="subhead">
                        Measurement Chart — values in {{ $szUnit === 'cm' ? 'centimetres (cm)' : 'inches (in)' }}
                        @if($szUnit === 'cm')<span class="muted" style="text-transform:none;letter-spacing:0;font-weight:500;"> · converted from the stored inch spec</span>@endif
                    </div>
                    <table>
                        <thead><tr>
                            <th style="width:32%;">Point of Measure</th>
                            @foreach($szSizes as $s)<th class="num">{{ $s }}</th>@endforeach
                        </tr></thead>
                        <tbody>
                        @foreach($szMeasRows as $m)
                            @php $vals = is_array($m['values_in'] ?? null) ? $m['values_in'] : []; @endphp
                            <tr>
                                <td>{{ $txt($m['label'] ?? ($m['key'] ?? null)) }}</td>
                                @foreach($szSizes as $s)
                                    @php
                                        $raw = $vals[$s] ?? null;
                                        $val = is_numeric($raw) ? ($szUnit === 'cm' ? (float) $raw * $inToCm : (float) $raw) : null;
                                    @endphp
                                    <td class="num">{{ $val === null || $val <= 0 ? '—' : $num($val, 2) }}</td>
                                @endforeach
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                    <div class="note">Tolerance to be agreed at sample approval. Measurements are taken flat unless stated otherwise.</div>
                @endif
            @endif
        </div>
    </div>

    {{-- ══════════ 3 · TRIMS & ACCESSORIES ══════════ --}}
    @php
        $trims   = array_values(array_filter((array) ($sheet['trims']['selectedTrims'] ?? []), 'is_array'));
        $trimRef = array_values(array_filter((array) ($sheet['trims']['referenceUploads'] ?? []), 'is_array'));
    @endphp
    <div class="sec">
        <div class="sec-head">
            <span class="n">3</span><h2>Trims &amp; Accessories</h2>
            <span class="st {{ $done(3) ? 'is-done' : '' }}">{{ $done(3) ? 'Completed' : 'Not completed' }}</span>
        </div>
        <div class="sec-body">
            @if(!$trims && !$trimRef)
                <div class="empty">No trims or accessories were selected for this style.</div>
            @else
                @if($trims)
                    <table>
                        <thead><tr><th style="width:38%;">Trim Category</th><th>Selected Option</th></tr></thead>
                        <tbody>
                        @foreach($trims as $t)
                            <tr>
                                <td><b>{{ $txt($t['categoryLabel'] ?? ($t['category'] ?? null)) }}</b></td>
                                <td>{{ $txt($t['optionLabel'] ?? ($t['option'] ?? null)) }}</td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                @endif
                @php $trimImgs = array_values(array_filter($trimRef, fn ($u) => $src($u['uploadedImage'] ?? null))); @endphp
                @if($trimImgs)
                    <div class="subhead">Customer Reference Uploads</div>
                    <div class="thumbs">
                        @foreach($trimImgs as $u)
                            <div class="thumb">
                                <img src="{{ $src($u['uploadedImage']) }}" alt="{{ $txt($u['uploadedFileName'] ?? 'Reference') }}">
                                <div class="cap">
                                    <b>{{ $humanKey($u['category'] ?? 'Reference') }}</b>
                                    <span class="muted">{{ $txt($u['uploadedFileName'] ?? null, '') }}</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            @endif
        </div>
    </div>

    {{-- ══════════ 4 · CONSTRUCTION, SEAMS, COLLAR & WASH ══════════ --}}
    @php
        $cxPoints = array_values(array_filter((array) ($sheet['construction']['points'] ?? []), 'is_array'));
        $cxCats   = ['stitch' => 'Stitch / Seam', 'special' => 'Special Operation', 'collar' => 'Collar / Neckline', 'hood' => 'Hood Attachment', 'wash' => 'Wash / Finish'];
        // Older payloads stored the stitch as flat stitchName/stitchImg keys
        // instead of a nested object — normalise so nothing is dropped.
        $cxPoints = array_map(function ($p) {
            $nested = is_array($p['stitch'] ?? null) ? $p['stitch'] : [];
            if (($nested['name'] ?? '') === '' && ($p['stitchName'] ?? '') !== '') {
                $p['stitch'] = [
                    'key'  => $p['stitchKey'] ?? null,
                    'name' => $p['stitchName'],
                    'img'  => $p['stitchImg'] ?? null,
                ];
            }
            return $p;
        }, $cxPoints);
        // The builder's Construction step keeps TWO pseudo-points in the same
        // points[] array as the real diagram annotations (see step-7.js
        // buildForVariant): 'X' / "COLLAR STYLE" and 'Y' / "WASHES AND
        // FINISHES". In the builder these are standalone selection cards, not
        // points on the garment diagram, so rendering them as table rows put
        // the customer's collar choice in a row of dashes. They are detected
        // here, harvested into their own blocks below, and kept out of the
        // annotation table.
        $cxIsCollarPt = function ($p) {
            return !empty($p['isCollar'])
                || strtoupper(trim((string) ($p['id'] ?? ''))) === 'X'
                || strtoupper(trim((string) ($p['label'] ?? ''))) === 'COLLAR STYLE';
        };
        $cxIsWashPt = function ($p) {
            return !empty($p['isWash'])
                || strtoupper(trim((string) ($p['id'] ?? ''))) === 'Y'
                || strtoupper(trim((string) ($p['label'] ?? ''))) === 'WASHES AND FINISHES';
        };
        // Collar / hood / wash selections, harvested from EVERY saved point so
        // they surface whether they came from the standalone card (X / Y) or
        // from a per-point annotation (hoodie neck points can carry a hood).
        $cxCollars = [];
        $cxHoods   = [];
        $cxWashes  = [];
        foreach ($cxPoints as $p) {
            if (is_array($p['collar'] ?? null) && ($p['collar']['name'] ?? '') !== '') {
                $cxCollars[$p['collar']['key'] ?? $p['collar']['name']] = $p['collar'];
            }
            if (is_array($p['hood'] ?? null) && ($p['hood']['name'] ?? '') !== '') {
                $cxHoods[$p['hood']['key'] ?? $p['hood']['name']] = $p['hood'];
            }
            if (is_array($p['wash'] ?? null) && ($p['wash']['name'] ?? '') !== '') {
                $cxWashes[$p['wash']['key'] ?? $p['wash']['name']] = $p['wash'];
            }
        }
        // Keep only real annotation points the customer assigned something to.
        $cxRows = array_values(array_filter($cxPoints, function ($p) use ($cxCats, $cxIsCollarPt, $cxIsWashPt) {
            if ($cxIsCollarPt($p) || $cxIsWashPt($p)) return false;
            foreach (array_keys($cxCats) as $c) { if (is_array($p[$c] ?? null) && ($p[$c]['name'] ?? '') !== '') return true; }
            return false;
        }));
        // Variant string saved by TPStep7.getData() (falls back to the
        // Step 1 intake variant key), used only to look up the annotated
        // construction / stitch-point diagram below.
        $cxVariant  = $txt($sheet['construction']['variant'] ?? ($variant['key'] ?? null), '');
        $cxChartSrc = $cxVariant !== '' ? ($constructionImageMap[$cxVariant] ?? null) : null;
    @endphp
    <div class="sec break">
        <div class="sec-head">
            <span class="n">4</span><h2>Construction, Collar &amp; Wash</h2>
            <span class="st {{ $done(4) ? 'is-done' : '' }}">{{ $done(4) ? 'Completed' : 'Not completed' }}</span>
        </div>
        <div class="sec-body">
            @if(!$cxRows && !$cxCollars && !$cxHoods && !$cxWashes)
                <div class="empty">No construction annotations were saved for this style.</div>
            @else
                @if($cxCollars || $cxHoods)
                    <div class="subhead">Collar / Neckline Style</div>
                    <div class="thumbs">
                        @foreach($cxCollars as $c)
                            <div class="thumb">
                                @if($src($c['img'] ?? null))<img src="{{ $src($c['img']) }}" alt="{{ $txt($c['name']) }}">@endif
                                <div class="cap">
                                    <b>{{ $txt($c['name']) }}</b>
                                    <span class="muted">Collar style</span>
                                </div>
                            </div>
                        @endforeach
                        @foreach($cxHoods as $h)
                            <div class="thumb">
                                @if($src($h['img'] ?? null))<img src="{{ $src($h['img']) }}" alt="{{ $txt($h['name']) }}">@endif
                                <div class="cap">
                                    <b>{{ $txt($h['name']) }}</b>
                                    <span class="muted">Hood attachment</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif

                @if($cxChartSrc)
                    <div class="subhead">Construction / Stitch Annotation Diagram</div>
                    <div class="figs">
                        <div class="fig">
                            <img src="{{ $cxChartSrc }}" alt="Construction annotation diagram">
                            <div class="cap">Reference points — see table below for what's assigned at each</div>
                        </div>
                    </div>
                @endif

                @if($cxRows)
                <table>
                    <thead><tr>
                        <th style="width:24%;">Construction Point</th>
                        <th style="width:19%;">Stitch / Seam</th>
                        <th style="width:19%;">Special Operation</th>
                        <th style="width:19%;">Collar / Hood</th>
                        <th style="width:19%;">Wash / Finish</th>
                    </tr></thead>
                    <tbody>
                    @foreach($cxRows as $p)
                        <tr>
                            <td><b>{{ $txt($p['label'] ?? ($p['id'] ?? null)) }}</b></td>
                            @foreach(['stitch', 'special'] as $c)
                                @php $o = is_array($p[$c] ?? null) ? $p[$c] : []; $oi = $src($o['img'] ?? null); @endphp
                                <td>
                                    @if(($o['name'] ?? '') !== '')
                                        <div class="cellstack">
                                            @if($oi)<img class="mini" src="{{ $oi }}" alt="">@endif
                                            <span>{{ $txt($o['name']) }}</span>
                                        </div>
                                    @else <span class="muted">—</span> @endif
                                </td>
                            @endforeach
                            <td>
                                @php
                                    $col = is_array($p['collar'] ?? null) ? $p['collar'] : [];
                                    $hd  = is_array($p['hood'] ?? null) ? $p['hood'] : [];
                                    $ci  = $src($col['img'] ?? null) ?: $src($hd['img'] ?? null);
                                    $cn  = array_filter([$col['name'] ?? null, $hd['name'] ?? null], fn ($x) => is_string($x) && $x !== '');
                                @endphp
                                @if($cn)
                                    <div class="cellstack">
                                        @if($ci)<img class="mini" src="{{ $ci }}" alt="">@endif
                                        <span>{{ implode(' · ', $cn) }}</span>
                                    </div>
                                @else <span class="muted">—</span> @endif
                            </td>
                            <td>
                                @php $w = is_array($p['wash'] ?? null) ? $p['wash'] : []; $wi = $src($w['img'] ?? null); @endphp
                                @if(($w['name'] ?? '') !== '')
                                    <div class="cellstack">
                                        @if($wi)<img class="mini" src="{{ $wi }}" alt="">@endif
                                        <span>{{ $txt($w['name']) }}</span>
                                    </div>
                                @else <span class="muted">—</span> @endif
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
                @endif
                @if($cxWashes)
                    <div class="subhead">Washes &amp; Finishes Applied</div>
                    <div class="thumbs">
                        @foreach($cxWashes as $w)
                            <div class="thumb">
                                @if($src($w['img'] ?? null))<img src="{{ $src($w['img']) }}" alt="{{ $txt($w['name']) }}">@endif
                                <div class="cap"><b>{{ $txt($w['name']) }}</b></div>
                            </div>
                        @endforeach
                    </div>
                @endif
            @endif
        </div>
    </div>

    {{-- ══════════ 5 · EMBELLISHMENT / ARTWORK PLACEMENT ══════════ --}}
    @php
        $emb      = $sheet['embellishment'];
        $embSides = ['front' => 'Front', 'back' => 'Back', 'sleeveRight' => 'Right Sleeve', 'sleeveLeft' => 'Left Sleeve'];
        $embRefs  = is_array($emb['referenceOnlyFiles'] ?? null) ? $emb['referenceOnlyFiles'] : [];
        $embAny   = false;
        foreach (array_keys($embSides) as $k) { if (array_filter((array) ($emb[$k] ?? []), 'is_array')) { $embAny = true; break; } }

        // Matches GARMENT_WIDTH_CM in resources/js/step-4.js. Step 4's
        // canvas treats its whole square stage as a nominal 55cm-wide
        // reference box, no matter the garment's real size — every saved
        // horizontalCm/verticalCm/widthCm/heightCm is relative to that
        // same square, measured from its top-left corner. Reproducing
        // that square here (garment photo via object-fit:contain,
        // centered) and placing each artwork as a percentage of it
        // (cm ÷ 55 × 100) reproduces the exact placement the customer
        // saw on screen, without needing the garment's real dimensions.
        // If GARMENT_WIDTH_CM ever changes in step-4.js, update this too.
        $embCanvasCm = (int) config('techpack.placement_canvas_cm', 55);
        $embPct = fn ($cm) => is_numeric($cm) ? ((float) $cm / $embCanvasCm * 100) : 0;
        // Only Front/Back have a garment photo available on this sheet
        // ($frontImg/$backImg, computed above from the saved variant).
        // Sleeve Right/Left backgrounds are resolved in step-4.js from
        // SLEEVE_IMAGE_RULES (garment type + variant) — data this sheet
        // doesn't have — so those two sides keep the table-only view
        // exactly as before rather than guessing at the wrong image.
        $embMockupSrc = ['front' => $frontImg, 'back' => $backImg];
    @endphp
    <div class="sec break">
        <div class="sec-head">
            <span class="n">5</span><h2>Embellishment &amp; Artwork Placement</h2>
            <span class="st {{ $done(5) ? 'is-done' : '' }}">{{ $done(5) ? 'Completed' : 'Not completed' }}</span>
        </div>
        <div class="sec-body">
            @if(!$embAny)
                <div class="empty">No artwork or embellishment was placed on this style.</div>
            @else
                @foreach($embSides as $sideKey => $sideName)
                    @php
                        $designs = array_values(array_filter((array) ($emb[$sideKey] ?? []), 'is_array'));
                        $mockupSrc = $embMockupSrc[$sideKey] ?? null;
                    @endphp
                    @if($designs)
                        <div class="subhead">{{ $sideName }} — {{ count($designs) }} placement{{ count($designs) === 1 ? '' : 's' }}</div>

                        @if(($pdf ?? false))
                            {{-- PDF: DomPDF has no absolute positioning inside a
                                 sized box, so the identical overlay is composited
                                 to a single flat PNG server-side (GD) and dropped
                                 in as one image. Same canvas, same maths. --}}
                            @if($embPreviews[$sideKey] ?? null)
                                <div class="emb-mockup">
                                    <img src="{{ $embPreviews[$sideKey] }}" alt="{{ $sideName }} placement" class="emb-flat">
                                    <p class="emb-mockup-cap">{{ $sideName }} placement preview &middot; garment shown within a {{ $embCanvasCm }}cm reference square, matching the builder canvas — not a literal render of the physical garment.</p>
                                </div>
                            @endif
                        @elseif($mockupSrc)
                            <div class="emb-mockup">
                                <div class="emb-mockup-box">
                                    <img src="{{ $mockupSrc }}" alt="{{ $sideName }} garment" class="emb-mockup-garment">
                                    @foreach($designs as $d)
                                        @php $mi = $src($d['image'] ?? null); @endphp
                                        @if($mi)
                                            <img src="{{ $mi }}" alt="{{ $txt($d['name'] ?? null, 'Artwork') }}" class="emb-mockup-art"
                                                 style="left:{{ $embPct($d['horizontalCm'] ?? null) }}%; top:{{ $embPct($d['verticalCm'] ?? null) }}%; width:{{ $embPct($d['widthCm'] ?? null) }}%; height:{{ $embPct($d['heightCm'] ?? null) }}%; transform: rotate({{ $num($d['rotation'] ?? 0, 0) ?? 0 }}deg);">
                                        @endif
                                    @endforeach
                                </div>
                                <p class="emb-mockup-cap">{{ $sideName }} placement preview &middot; garment shown within a {{ $embCanvasCm }}cm reference square, matching the builder canvas — not a literal render of the physical garment.</p>
                            </div>
                        @endif

                        <table>
                            <thead><tr>
                                <th style="width:62px;">Artwork</th>
                                <th>Design Name</th>
                                <th style="width:19%;">Application Method</th>
                                <th class="num" style="width:13%;">Size W&times;H (cm)</th>
                                <th class="num" style="width:16%;">Position from top-left (cm)</th>
                                <th class="num" style="width:8%;">Rotation</th>
                            </tr></thead>
                            <tbody>
                            @foreach($designs as $d)
                                @php $di = $src($d['image'] ?? null); @endphp
                                <tr>
                                    <td>@if($di)<img class="mini" style="width:48px;height:48px;" src="{{ $di }}" alt="">@else<span class="muted">—</span>@endif</td>
                                    <td><b>{{ $txt($d['name'] ?? null, 'Artwork') }}</b>
                                        @if(!$di && $txt($d['image'] ?? null, '') !== '')
                                            <div class="muted" style="font-size:9px;">file: {{ $txt($d['image']) }}</div>
                                        @endif
                                    </td>
                                    <td>{{ $txt($humanKey($d['printingType'] ?? ''), 'Not specified') }}</td>
                                    <td class="num">{{ $num($d['widthCm'] ?? null) ?? '—' }} &times; {{ $num($d['heightCm'] ?? null) ?? '—' }}</td>
                                    <td class="num">H {{ $num($d['horizontalCm'] ?? null) ?? '—' }} / V {{ $num($d['verticalCm'] ?? null) ?? '—' }}</td>
                                    <td class="num">{{ $num($d['rotation'] ?? 0, 0) ?? '0' }}&deg;</td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    @endif
                @endforeach

                @php
                    $refNames = [];
                    foreach ($embSides as $k => $n) {
                        foreach (array_filter((array) ($embRefs[$k] ?? []), 'is_scalar') as $fn) { $refNames[] = $n . ': ' . $fn; }
                    }
                @endphp
                @if($refNames)
                    <div class="note"><b>Reference-only files supplied by the customer (not placed on the garment):</b> {{ implode(' · ', $refNames) }}</div>
                @endif
                <div class="note">Positions are measured from the top-left corner of the print area on the garment view shown above. Confirm final placement against the approved strike-off.</div>
            @endif
        </div>
    </div>

    {{-- ══════════ 6 · LABELS ══════════ --}}
    @php
        $lblMap   = is_array($sheet['labels']['labels'] ?? null) ? $sheet['labels']['labels'] : (is_array($sheet['labels']) ? $sheet['labels'] : []);
        $lblNames = ['brand' => 'Brand Label', 'care' => 'Care Label', 'size' => 'Size Tag'];
        $lblRows  = [];
        foreach ($lblNames as $k => $n) { if (is_array($lblMap[$k] ?? null) && $lblMap[$k]) $lblRows[$k] = $lblMap[$k]; }
    @endphp
    <div class="sec">
        <div class="sec-head">
            <span class="n">6</span><h2>Labels &amp; Tags</h2>
            <span class="st {{ $done(6) ? 'is-done' : '' }}">{{ $done(6) ? 'Completed' : 'Not completed' }}</span>
        </div>
        <div class="sec-body">
            @if(!$lblRows)
                <div class="empty">No labels were configured for this style.</div>
            @else
                <table>
                    <thead><tr>
                        <th style="width:56px;">Artwork</th>
                        <th style="width:16%;">Label</th>
                        <th style="width:14%;">Base Fabric</th>
                        <th style="width:12%;">Colour</th>
                        <th>Attachment Method</th>
                        <th class="num" style="width:14%;">Size W&times;H</th>
                    </tr></thead>
                    <tbody>
                    @foreach($lblRows as $k => $l)
                        @php $li = $src($l['artworkDataUrl'] ?? null); $custom = ($l['mode'] ?? '') === 'custom'; @endphp
                        <tr>
                            <td>@if($li)<img class="mini" style="width:44px;height:44px;" src="{{ $li }}" alt="">@else<span class="muted">—</span>@endif</td>
                            <td><b>{{ $lblNames[$k] }}</b>
                                @if($custom)<div><span class="chip">Customer artwork</span></div>@endif
                                @if($txt($l['artworkName'] ?? null, '') !== '')
                                    <div class="muted" style="font-size:9px;word-break:break-word;">{{ $l['artworkName'] }}</div>
                                @endif
                            </td>
                            <td>{{ $custom ? '—' : $txt($humanKey($l['fabric'] ?? '')) }}</td>
                            <td>{{ $custom ? '—' : $txt($humanKey($l['color'] ?? '')) }}</td>
                            <td>{{ $custom ? 'As per supplied artwork' : $txt($humanKey($l['attachment'] ?? '')) }}</td>
                            <td class="num">
                                @if($custom || !is_numeric($l['width'] ?? null))
                                    —
                                @else
                                    {{ $num($l['width']) }} &times; {{ $num($l['height'] ?? null) ?? '—' }} {{ $txt($l['unit'] ?? 'cm', 'cm') }}
                                @endif
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
                @php $missing = array_diff(array_keys($lblNames), array_keys($lblRows)); @endphp
                @if($missing)
                    <div class="note" style="border-left-color:var(--warn);background:#fffbeb;">
                        <b>Not configured:</b> {{ implode(', ', array_map(fn ($m) => $lblNames[$m], $missing)) }} — confirm with the customer before bulk.
                    </div>
                @endif
            @endif
        </div>
    </div>

    {{-- ══════════ 7 · PACKAGING & FINISHING ══════════ --}}
    @php
        $pkTitles = [
            'individual_garment_packing'        => 'Individual Garment Packing',
            'garment_presentation_accessories'  => 'Garment Presentation Accessories',
            'folding_shape_protection'          => 'Folding &amp; Shape Protection',
            'carton_packing'                    => 'Carton Packing',
            'carton_identification'             => 'Carton Identification',
            'special_packing'                   => 'Special Packing',
        ];
        $pkSections = is_array($sheet['packaging']['sections'] ?? null) ? $sheet['packaging']['sections'] : [];
        $pkBasic    = is_array($sheet['packaging']['basicPackingSet'] ?? null) ? $sheet['packaging']['basicPackingSet'] : [];
        $pkActive   = $txt($pkBasic['activeProduct'] ?? null, '');

        /* Flatten a section's item map into rows that were actually chosen. */
        $pkPick = function ($items) {
            $out = [];
            foreach ((array) $items as $key => $v) {
                if (is_bool($v)) { if ($v) $out[$key] = ['selected' => true, 'uploadName' => null, 'uploadDataUrl' => null]; continue; }
                if (!is_array($v)) continue;
                if (!empty($v['selected']) || !empty($v['uploadName']) || !empty($v['uploadDataUrl'])) $out[$key] = $v;
            }
            return $out;
        };
        $pkRendered = [];
        foreach ($pkSections as $secKey => $items) {
            $picked = $pkPick($items);
            if ($picked) $pkRendered[$secKey] = $picked;
        }
        $pkBasicRendered = [];
        foreach ($pkBasic as $prod => $items) {
            if ($prod === 'activeProduct' || !is_array($items)) continue;
            $picked = $pkPick($items);
            if ($picked) $pkBasicRendered[$prod] = $picked;
        }
    @endphp
    <div class="sec break">
        <div class="sec-head">
            <span class="n">7</span><h2>Packaging &amp; Finishing</h2>
            <span class="st {{ $done(7) ? 'is-done' : '' }}">{{ $done(7) ? 'Completed' : 'Not completed' }}</span>
        </div>
        <div class="sec-body">
            @if(!$pkRendered && !$pkBasicRendered)
                <div class="empty">No packaging or finishing materials were selected for this style.</div>
            @else
                @foreach($pkRendered as $secKey => $items)
                    <div class="subhead">{!! $pkTitles[$secKey] ?? e($humanKey($secKey)) !!}</div>
                    <table>
                        <thead><tr>
                            <th style="width:52px;">Ref</th>
                            <th style="width:40%;">Material</th>
                            <th>Customer Upload</th>
                        </tr></thead>
                        <tbody>
                        @foreach($items as $itemKey => $it)
                            @php $ii = $src($it['uploadDataUrl'] ?? null); @endphp
                            <tr>
                                <td>@if($ii)<img class="mini" src="{{ $ii }}" alt="">@else<span class="muted">—</span>@endif</td>
                                <td><b>{{ $humanKey($itemKey) }}</b></td>
                                <td>{{ $txt($it['uploadName'] ?? null, 'Standard — catalogue item') }}</td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                @endforeach

                @if($pkBasicRendered)
                    <div class="subhead">
                        Basic Packing Set
                        @if($pkActive !== '')<span class="chip" style="text-transform:none;letter-spacing:0;">Set shown to customer: {{ $humanKey($pkActive) }}</span>@endif
                    </div>
                    <table>
                        <thead><tr>
                            <th style="width:52px;">Ref</th>
                            <th style="width:22%;">Garment Set</th>
                            <th style="width:34%;">Material</th>
                            <th>Customer Upload</th>
                        </tr></thead>
                        <tbody>
                        @foreach($pkBasicRendered as $prod => $items)
                            @foreach($items as $itemKey => $it)
                                @php $ii = $src($it['uploadDataUrl'] ?? null); @endphp
                                <tr>
                                    <td>@if($ii)<img class="mini" src="{{ $ii }}" alt="">@else<span class="muted">—</span>@endif</td>
                                    <td>{{ $humanKey($prod) }}</td>
                                    <td><b>{{ $humanKey($itemKey) }}</b></td>
                                    <td>{{ $txt($it['uploadName'] ?? null, 'Standard — catalogue item') }}</td>
                                </tr>
                            @endforeach
                        @endforeach
                        </tbody>
                    </table>
                @endif
            @endif
        </div>
    </div>

    <div class="footer">
        <span>Purl Studios · Technical Specification Sheet</span>
        <span>{{ $styleRef }} · {{ $txt($product->name) }}</span>
        <span>Generated {{ now()->format('d M Y H:i') }}</span>
    </div>

</div>
</div>

@if(!($pdf ?? false))
<script>
(function () {
    var PRODUCTS_URL = @json($backUrl);
    var returning = false;

    function returnToProducts() {
        if (returning) return;
        returning = true;
        window.location.href = PRODUCTS_URL;
    }

    /* Download = print to PDF. Once the browser's print/save dialog
       closes, send the faculty member back to the products list, as
       requested. `afterprint` fires on both save and cancel; the
       matchMedia listener is a fallback for browsers that don't. */
    window.tpDownloadPdf = function () {
        window.addEventListener('afterprint', function () {
            setTimeout(returnToProducts, 400);
        }, { once: true });

        if (window.matchMedia) {
            var mql = window.matchMedia('print');
            var onChange = function (e) {
                if (!e.matches) {
                    if (mql.removeEventListener) { mql.removeEventListener('change', onChange); }
                    setTimeout(returnToProducts, 400);
                }
            };
            if (mql.addEventListener) { mql.addEventListener('change', onChange); }
        }

        window.print();
    };

    /* Explicit Back button — history if we came from the dashboard,
       otherwise straight to the products list. Browser Back keeps
       working untouched either way. */
    window.tpGoBack = function () {
        if (window.history.length > 1) { window.history.back(); }
        else { returnToProducts(); }
    };

    /* Ctrl/Cmd+P should behave the same as the button. */
    document.addEventListener('keydown', function (e) {
        if ((e.ctrlKey || e.metaKey) && (e.key === 'p' || e.key === 'P')) {
            e.preventDefault();
            window.tpDownloadPdf();
        }
    });
})();
</script>
@endif
</body>
</html>