{{-- resources/views/techpeck-partials/step-7.blade.php --}}
{{-- Tech Pack Builder — STEP 7 (module) / visually shown as Step 4: Construction --}}
{{-- Rendered/controlled entirely by resources/js/step-7.js (window.TPStep7) --}}
{{--
    NOTE ON NUMBERING: this file is named step-7.blade.php to match its
    JS module (window.TPStep7) and keep every existing step-1..step-6
    file/module untouched. Where it actually APPEARS in the builder
    (currently 4th) is controlled purely by include order in
    techpeck.blade.php + state.tabIds in techpeck.js — not by this
    filename. See the comments in those two files for details.

    NOTE ON "WASHES & FINISHES" / "COLLAR STYLE" (X — Collar Style /
    Y — Washes & Finishes): these used to render as rows inside
    #tp-con-list, then later as two cards sitting side by side in one
    combined "Garment Style & Finishing" section. They are now two
    fully separate sections, in this order:
      1. "Washes & Finishes" (Y) — its own standalone, more prominent
         section (#tp-con-wash-section), placed above everything else.
      2. "Construction Details" headline.
      3. "Collar Style" (X) — its own standalone section
         (#tp-con-collar-section), placed right below that headline
         and above the annotation layout.
    Nothing about the underlying data changed: they are still entries
    in state.points / state.assignments (ids 'X' and 'Y'), still
    opened via the exact same openCollarModal() / openWashModal(),
    which reuse the exact same .tp-con-modal-overlay / .tp-con-modal /
    .tp-con-stitch-card classes as before. Only the row markup that
    used to represent them in #tp-con-list is gone — the annotation
    loop still skips any point with isCollar/isWash set.
--}}

<div class="tp-panel" data-panel="garment-construction">

    <div class="tp-panel-head">
        <h3>Construction</h3>
        <p>Tap a point on the garment (or a row on the right) to assign the stitch that should be used there.</p>
    </div>

    {{-- WASHES & FINISHES — standalone, more prominent section (Y).
         Sits above everything else, including "Construction
         Details". Card markup is filled in entirely by step-7.js
         (renderStyleCards); this file only provides the mount point.
         Hidden automatically by JS if there's ever no wash point for
         the current product/variant (in practice this always shows —
         a wash is appended for every topwear AND bottomwear product). --}}
    <div class="tp-con-wash-section" id="tp-con-wash-section">
        <div class="tp-con-wash-section-head">
            <h4>Washes &amp; Finishes</h4>
            <p>Select the wash / finish treatment for this product.</p>
        </div>
        <div class="tp-con-style-card" id="tp-con-style-y"></div>
    </div>

    <div class="tp-con-details-head">
        <h4>Construction Details</h4>
    </div>

    {{-- COLLAR STYLE — standalone section (X). Sits right below the
         "Construction Details" headline and above the annotation
         layout. Hidden by JS when the current product/variant has no
         collar rule (bottomwear, hoodie, zip hoodie, drop shoulder,
         tank top). --}}
    <div class="tp-con-collar-section" id="tp-con-collar-section">
        <div class="tp-con-style-card" id="tp-con-style-x"></div>
    </div>

    <div class="tp-con-layout">

        {{-- LEFT — garment image with clickable annotation pins --}}
        <div class="tp-con-left">
            <div class="tp-con-image-wrap" id="tp-con-image-wrap">
                <img id="tp-con-chart-img" src="" alt="Garment construction diagram" style="display:none;">
                <div class="tp-con-pins" id="tp-con-pins"></div>
                <div class="tp-con-empty" id="tp-con-empty">
                    <div class="tp-empty-icon"></div>
                    <p>Select a product type and style in Step 1 to load its construction points here.</p>
                </div>
            </div>
        </div>

        {{-- RIGHT — annotation list (A, B, C... only — X and Y no
             longer render here, see the two sections above) --}}
        <div class="tp-con-right">
            <h4>Annotation</h4>
            <p class="tp-con-sub">Add the stitch for each point below</p>
            <div class="tp-con-list" id="tp-con-list"></div>
        </div>

    </div>

    {{-- Stitch-picker popup (and the Collar Style / Washes & Finishes
         modals) is injected here by step-7.js --}}
    <div id="tp-con-modal-root"></div>

</div>

<style>
/* ═══════════════════════════════════════════════════════
   CONSTRUCTION STEP — layout
   ═══════════════════════════════════════════════════════ */

.tp-con-layout {
    display: grid;
    grid-template-columns: 1.1fr 0.9fr;
    gap: 24px;
    align-items: start;
}
#tp-con-chart-img{
    width: 100%;
    height: 100%;
    margin: auto;
    object-fit: contain;
}
/* ── Left: garment image + pins ── */
.tp-con-image-wrap {
    position: relative;
    width: 100%;
    aspect-ratio: 3 / 4;
    background: #fff;
    border: 1px solid var(--border);
    border-radius: 16px;
    overflow: hidden;
}
#tp-con-chart-img{
    width: 100%;
    height: 100%;
    margin: auto;
    object-fit: contain;
}
.tp-con-image-wrap img#tp-con-garment-img {
    width: 100%;
    height: 100%;
    object-fit: contain;
    padding: 24px;
    box-sizing: border-box;
}
.tp-con-empty {
    display: none;
    position: absolute;
    inset: 0;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    text-align: center;
    padding: 32px;
    gap: 12px;
}
.tp-con-empty p {
    font-size: 13px;
    color: var(--text-secondary);
    max-width: 260px;
    margin: 0;
}

.tp-con-pins {
    position: absolute;
    inset: 0;
}
.tp-con-pin {
    position: absolute;
    transform: translate(-50%, -50%);
    width: 30px;
    height: 30px;
    border-radius: 50%;
    background: #fff;
    border: 2px solid var(--purple-main);
    color: var(--purple-main);
    font-size: 12px;
    font-weight: 800;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    box-shadow: 0 4px 14px rgba(124, 58, 237, 0.25);
    transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1);
    z-index: 2;
}
.tp-con-pin:hover {
    transform: translate(-50%, -50%) scale(1.15);
    box-shadow: 0 6px 20px rgba(124, 58, 237, 0.4);
}
.tp-con-pin.assigned {
    background: var(--purple-main);
    color: #fff;
    border-color: var(--purple-main);
}

/* ── Right: annotation list ── */
.tp-con-right h4 {
    font-size: 16px;
    font-weight: 700;
    margin-bottom: 4px;
}
.tp-con-sub {
    font-size: 12px;
    color: var(--text-secondary);
    margin: 0 0 14px;
}

.tp-con-list {
    display: flex;
    flex-direction: column;
    gap: 10px;
}

.tp-con-row {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 10px 14px;
    border: 1px solid var(--border);
    border-radius: 14px;
    background: var(--card);
    cursor: pointer;
    transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1);
}
.tp-con-row:hover {
    border-color: rgba(124, 58, 237, 0.4);
    transform: translateY(-1px);
    box-shadow: 0 8px 20px rgba(0,0,0,0.06);
}

.tp-con-row-badge {
    width: 28px;
    height: 28px;
    border-radius: 50%;
    background: #DC524C;
    color: #fff;
    font-size: 12px;
    font-weight: 800;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}

.tp-con-row-thumb {
    width: 70px;
    height: 60px;
    border-radius: 10px;
    border: 1px solid var(--border);
    background: #fff;
    flex-shrink: 0;
    overflow: hidden;
    display: flex;
    align-items: center;
    justify-content: center;
}
.tp-con-row-thumb img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}
.tp-con-row-thumb.empty {
    border-style: dashed;
    background: var(--bg);
}

.tp-con-row-text {
    flex: 1;
    min-width: 0;
}
.tp-con-row-label {
    font-size: 12px;
    color: var(--text-light);
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.4px;
}
.tp-con-row-value {
    font-size: 14px;
    font-weight: 700;
    color: var(--text-primary);
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}
.tp-con-row-value.placeholder {
    color: var(--text-light);
    font-weight: 500;
}

.tp-con-row-arrow {
    color: var(--text-light);
    font-size: 18px;
    flex-shrink: 0;
}

/* ═══════════════════════════════════════════════════════
   STITCH PICKER MODAL
   ═══════════════════════════════════════════════════════ */

.tp-con-modal-overlay {
    position: fixed;
    inset: 0;
    background: rgba(15, 15, 20, 0.55);
    backdrop-filter: blur(4px);
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 1000;
    padding: 20px;
}

.tp-con-modal {
    width: 100%;
    max-width: 780px;
    max-height: 85vh;
    background: var(--card);
    border: 1px solid var(--border);
    border-radius: 20px;
    display: flex;
    flex-direction: column;
    overflow: hidden;
    box-shadow: 0 24px 60px rgba(0,0,0,0.35);
    animation: tpPanelEnter 0.3s cubic-bezier(0.16, 1, 0.3, 1) forwards;
}

.tp-con-modal-head {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 16px;
    padding: 20px 24px;
    border-bottom: 1px solid var(--border);
    flex-shrink: 0;
}
.tp-con-modal-head h4 {
    font-size: 16px;
    font-weight: 700;
    margin: 0 0 4px;
}
.tp-con-modal-head p {
    font-size: 12px;
    color: var(--text-secondary);
    margin: 0;
}
.tp-con-modal-close {
    width: 32px;
    height: 32px;
    border-radius: 50%;
    border: 1px solid var(--border);
    background: #fff;
    color: var(--text-secondary);
    font-size: 18px;
    line-height: 1;
    cursor: pointer;
    flex-shrink: 0;
}
.tp-con-modal-close:hover {
    color: #ef4444;
    border-color: #ef4444;
}

.tp-con-modal-body {
    padding: 20px 24px;
    overflow-y: auto;
}

.tp-con-modal-section {
    margin-bottom: 22px;
}
.tp-con-modal-section:last-child {
    margin-bottom: 0;
}
.tp-con-modal-section h5 {
    font-size: 12px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    color: var(--text-light);
    margin: 0 0 12px;
}

.tp-con-stitch-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(160px, 1fr));
    gap: 14px;
}

.tp-con-stitch-card {
    position: relative;
    border: 2px solid var(--border);
    border-radius: 14px;
    padding: 10px;
    background: var(--bg);
    cursor: pointer;
    transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1);
}
.tp-con-stitch-card:hover {
    border-color: rgba(124, 58, 237, 0.4);
    transform: translateY(-2px);
    box-shadow: 0 10px 22px rgba(0,0,0,0.08);
}
.tp-con-stitch-card.selected {
    border-color: var(--purple-main);
    background: #fff;
    box-shadow: 0 0 0 3px rgba(124, 58, 237, 0.12);
}

.tp-con-stitch-badge {
    position: absolute;
    top: 8px;
    left: 8px;
    background: var(--purple-main);
    color: #fff;
    font-size: 9px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.4px;
    padding: 3px 8px;
    border-radius: 20px;
    z-index: 1;
}

.tp-con-stitch-img {
    width: 100%;
    height: 90px;
    border-radius: 10px;
    overflow: hidden;
    background: #fff;
    border: 1px solid var(--border);
    margin-bottom: 8px;
}
.tp-con-stitch-img img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.tp-con-stitch-name {
    font-size: 12.5px;
    font-weight: 700;
    color: var(--text-primary);
    margin-bottom: 4px;
    line-height: 1.3;
}
.tp-con-stitch-code {
    font-size: 10px;
    font-weight: 700;
    color: var(--purple-main);
    background: rgba(124, 58, 237, 0.08);
    padding: 1px 6px;
    border-radius: 6px;
}
.tp-con-stitch-desc {
    font-size: 11px;
    color: var(--text-secondary);
    line-height: 1.4;
}

.tp-con-modal-foot {
    padding: 14px 24px;
    border-top: 1px solid var(--border);
    display: flex;
    justify-content: flex-end;
    flex-shrink: 0;
}

/* ── Responsive ── */
@media (max-width: 900px) {
    .tp-con-layout {
        grid-template-columns: 1fr;
    }
    .tp-con-image-wrap {
        aspect-ratio: 4 / 3;
    }
}

/* ═══════════════════════════════════════════════════════
   ADDED — multi-tag annotation rows + collar/hood section clear
   ═══════════════════════════════════════════════════════ */

.tp-con-row {
    align-items: flex-start;
}

.tp-con-row-body {
    flex: 1;
    min-width: 0;
    display: flex;
    flex-direction: column;
    gap: 6px;
    padding-top: 2px;
}

.tp-con-row-tags {
    display: flex;
    flex-wrap: wrap;
    gap: 6px;
}

.tp-con-tag {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 4px 6px 4px 4px;
    border-radius: 999px;
    border: 1px solid var(--border);
    background: var(--bg);
    font-size: 11.5px;
    font-weight: 700;
    color: var(--text-primary);
}

.tp-con-tag-thumb {
    width: 20px;
    height: 20px;
    border-radius: 50%;
    object-fit: cover;
    flex-shrink: 0;
    background: #fff;
    border: 1px solid var(--border);
}

.tp-con-tag-name {
    max-width: 150px;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}

.tp-con-tag-remove {
    border: none;
    background: none;
    color: var(--text-light);
    font-size: 13px;
    line-height: 1;
    cursor: pointer;
    padding: 0 2px;
    flex-shrink: 0;
}
.tp-con-tag-remove:hover {
    color: #c0233f;
}

.tp-con-modal-section h5 {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
}

.tp-con-modal-section-clear {
    display: inline-flex;
    align-items: center;
    gap: 3px;
    margin-left: 10px;
    border: none;
    background: none;
    color: #c0233f;
    font-size: 11px;
    font-weight: 700;
    text-transform: none;
    letter-spacing: normal;
    cursor: pointer;
    padding: 2px 8px;
    border-radius: 999px;
}
.tp-con-modal-section-clear:hover {
    background: rgba(192, 35, 63, 0.08);
}

/* ═══════════════════════════════════════════════════════
   ADDED — wash modal specifics (unchanged from before)
   ═══════════════════════════════════════════════════════ */

.tp-con-wash-modal {
    max-width: 900px;
}

.tp-con-wash-recommend {
    border: 1px solid var(--border);
    background: rgba(124, 58, 237, 0.05);
    border-radius: 14px;
    padding: 14px 16px;
    margin-bottom: 20px;
}
.tp-con-wash-recommend-title {
    font-size: 12.5px;
    font-weight: 800;
    color: var(--purple-main);
    margin: 0 0 8px;
}
.tp-con-wash-recommend-list {
    margin: 0;
    padding-left: 18px;
    display: flex;
    flex-direction: column;
    gap: 4px;
}
.tp-con-wash-recommend-list li {
    font-size: 12px;
    color: var(--text-secondary);
    line-height: 1.4;
}
.tp-con-wash-recommend-neutral {
    background: var(--bg);
}
.tp-con-wash-recommend-neutral .tp-con-wash-recommend-title {
    color: var(--text-light);
    margin: 0;
}

.tp-con-wash-grid {
    grid-template-columns: repeat(auto-fill, minmax(190px, 1fr));
}

.tp-con-wash-card {
    padding-bottom: 12px;
}

.tp-con-stitch-img-broken {
    background: var(--bg);
}

.tp-con-wash-detail-label {
    font-size: 9.5px;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    color: var(--text-light);
    margin: 2px 0 4px;
}

.tp-con-wash-detail-list {
    margin: 0;
    padding-left: 16px;
    display: flex;
    flex-direction: column;
    gap: 2px;
}
.tp-con-wash-detail-list li {
    font-size: 10.5px;
    color: var(--text-secondary);
    line-height: 1.35;
}

@media (max-width: 640px) {
    .tp-con-wash-grid {
        grid-template-columns: repeat(auto-fill, minmax(140px, 1fr));
    }
}

/* ═══════════════════════════════════════════════════════
   WASHES & FINISHES — standalone, more prominent section (Y).
   Sits above everything else, including "Construction Details".
   Card inner HTML is generated by step-7.js (renderStyleCards) —
   these rules only style the wrapper + the shared card shell.
   ═══════════════════════════════════════════════════════ */

.tp-con-wash-section {
    margin-bottom: 28px;
    padding: 22px 26px;
    border-radius: 24px;
    border: 2px solid #bfdbfe;
    background: linear-gradient(135deg, #eff6ff 0%, #ffffff 70%);
}

.tp-con-wash-section-head h4 {
    font-size: 18px;
    font-weight: 800;
    margin: 0 0 4px;
    color: #1d4ed8;
    letter-spacing: 0.2px;
}
.tp-con-wash-section-head p {
    font-size: 12.5px;
    color: var(--text-secondary);
    margin: 0 0 16px;
}

/* ═══════════════════════════════════════════════════════
   COLLAR STYLE — standalone section (X). Sits right below the
   "Construction Details" headline and above the annotation layout.
   ═══════════════════════════════════════════════════════ */

.tp-con-collar-section {
    margin: 0 0 22px;
    max-width: 460px;
}

/* ── Shared style-card shell (used by both X and Y mounts) ── */

.tp-con-style-card:empty {
    display: none;
}

.tp-con-style-card-inner {
    position: relative;
    display: flex;
    flex-direction: column;
    gap: 14px;
    padding: 18px 20px;
    border: 2px solid var(--border);
    border-radius: 20px;
    background: #fff;
    cursor: pointer;
    transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1);
}
.tp-con-style-card-inner:hover {
    border-color: #93c5fd;
    transform: translateY(-2px);
    box-shadow: 0 14px 32px rgba(0,0,0,0.08);
}
.tp-con-style-card-inner.has-selection {
    border-color: #2563eb;
    box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.14);
}

/* "Washes & Finishes" card — bigger / more prominent, laid out
   horizontally so it reads as the standout section on the page. */
.tp-con-style-card-inner--wash {
    flex-direction: row;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    padding: 22px 26px;
    border-radius: 22px;
    background: #fff;
}
.tp-con-style-card-inner--wash .tp-con-style-card-top {
    flex: 1;
    min-width: 220px;
}
.tp-con-style-card-inner--wash .tp-con-style-badge {
    width: 52px;
    height: 52px;
    font-size: 22px;
}
.tp-con-style-card-inner--wash .tp-con-style-title {
    font-size: 15px;
}
.tp-con-style-card-inner--wash .tp-con-style-body {
    flex: 1.4;
    min-width: 220px;
}
.tp-con-style-card-inner--wash .tp-con-style-btn {
    align-self: center;
}

.tp-con-style-card-top {
    display: flex;
    align-items: center;
    gap: 12px;
}

/* Round badge — blue, holds an icon instead of a plain letter. */
.tp-con-style-badge {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background: #2563eb;
    color: #fff;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    box-shadow: 0 6px 16px rgba(37, 99, 235, 0.3);
}
.tp-con-style-badge svg {
    width: 55%;
    height: 55%;
}

.tp-con-style-title {
    font-size: 13px;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: 0.6px;
    color: var(--text-primary);
}

.tp-con-style-body {
    display: flex;
    align-items: center;
    gap: 14px;
    min-height: 56px;
}

.tp-con-style-thumb {
    width: 56px;
    height: 56px;
    border-radius: 14px;
    object-fit: cover;
    border: 1px solid var(--border);
    background: #fff;
    flex-shrink: 0;
}

.tp-con-style-selected-label {
    font-size: 10px;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    color: var(--text-light);
    margin-bottom: 2px;
}
.tp-con-style-selected-name {
    font-size: 14.5px;
    font-weight: 700;
    color: var(--text-primary);
}

.tp-con-style-empty {
    font-size: 12.5px;
    color: var(--text-light);
}

.tp-con-style-btn {
    align-self: flex-start;
    border: 1px solid #2563eb;
    background: #fff;
    color: #2563eb;
    font-size: 12px;
    font-weight: 700;
    padding: 7px 18px;
    border-radius: 999px;
    cursor: pointer;
    transition: all 0.2s;
    flex-shrink: 0;
}
.tp-con-style-card-inner:hover .tp-con-style-btn,
.tp-con-style-card-inner.has-selection .tp-con-style-btn {
    background: #2563eb;
    color: #fff;
}

.tp-con-details-head {
    margin: 4px 0 14px;
}
.tp-con-details-head h4 {
    font-size: 15px;
    font-weight: 800;
    margin: 0;
    color: var(--text-primary);
}

@media (max-width: 640px) {
    .tp-con-style-card-inner--wash {
        flex-direction: column;
        align-items: stretch;
    }
    .tp-con-collar-section {
        max-width: none;
    }
    .tp-con-wash-section {
        padding: 18px 18px;
    }
}
</style>