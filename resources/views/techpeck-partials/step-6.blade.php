{{-- resources/views/techpeck-partials/step-6.blade.php --}}
{{-- Tech Pack Builder — STEP 6: Packaging & Finishing (final step, "Pack of material" tab) --}}
{{-- Rendered/controlled entirely by resources/js/step-6.js (window.TPStep6) --}}

<div class="tp-panel" data-panel="packaging">

    <div class="tp-panel-head">
        <h3>Packaging &amp; Finishing</h3>
        <p>Select the packaging materials, presentation accessories, and packing sets for this product. Uploading artwork is optional — you can select an item with or without a design.</p>
    </div>

    {{-- step-6.js renders everything into this mount point --}}
    <div id="tp-step6-content"></div>

</div>

<style>
/* ═══════════════════════════════════════════════════════
   STEP 6 — Packaging & Finishing
   Scoped to tp-pkg-* classes only. Visual language matches
   .tp-lbl-card / .tp-con-stitch-card from Steps 5 and 7.
   ═══════════════════════════════════════════════════════ */

.tp-pkg-section {
    margin-bottom: 34px;
}
.tp-pkg-section:last-child {
    margin-bottom: 0;
}

.tp-pkg-section-head {
    display: flex;
    align-items: baseline;
    gap: 10px;
    margin-bottom: 14px;
}
.tp-pkg-section-title {
    font-size: 15px;
    font-weight: 800;
    color: var(--text-primary);
    margin: 0;
}
.tp-pkg-section-count {
    font-size: 11px;
    font-weight: 700;
    color: var(--text-light);
    background: var(--bg);
    border: 1px solid var(--border);
    border-radius: 999px;
    padding: 2px 9px;
}

.tp-pkg-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(140px, 1fr));
    gap: 14px;
}

/* ── Card ── */
.tp-pkg-card {
    position: relative;
    border: 1.5px solid var(--border);
    border-radius: 14px;
    background: var(--card, #fff);
    padding: 10px;
    cursor: pointer;
    transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1);
}
.tp-pkg-card:hover {
    border-color: rgba(124, 58, 237, 0.4);
    transform: translateY(-2px);
    box-shadow: 0 10px 22px rgba(0,0,0,0.07);
}
.tp-pkg-card.selected {
    border-color: var(--purple-main);
    background: rgba(124, 58, 237, 0.04);
    box-shadow: 0 0 0 3px rgba(124, 58, 237, 0.12);
}

.tp-pkg-card-img-wrap {
    position: relative;
    width: 100%;
    aspect-ratio: 1 / 1;
    border-radius: 10px;
    overflow: hidden;
    background: var(--bg);
    border: 1px solid var(--border);
    margin-bottom: 8px;
}
.tp-pkg-card-img-wrap img {
    width: 100%;
    height: 100%;
    object-fit: contain;
    display: block;
}
.tp-pkg-card-img-missing {
    display: flex;
    align-items: center;
    justify-content: center;
    height: 100%;
    text-align: center;
    font-size: 10.5px;
    font-weight: 600;
    color: var(--text-light);
    padding: 6px;
}

.tp-pkg-selected-badge {
    position: absolute;
    top: 6px;
    left: 6px;
    width: 20px;
    height: 20px;
    border-radius: 50%;
    background: var(--purple-main);
    color: #fff;
    font-size: 12px;
    font-weight: 800;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 2px 6px rgba(124, 58, 237, 0.4);
    opacity: 0;
    transform: scale(0.7);
    transition: all 0.2s ease;
}
.tp-pkg-card.selected .tp-pkg-selected-badge {
    opacity: 1;
    transform: scale(1);
}

/* Upload control — subtle, top-right, visible on hover */
.tp-pkg-upload-btn {
    position: absolute;
    top: 6px;
    right: 6px;
    width: 24px;
    height: 24px;
    border-radius: 50%;
    background: rgba(255,255,255,0.92);
    border: 1px solid var(--border);
    color: var(--purple-main);
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    opacity: 0;
    transform: translateY(-2px);
    transition: opacity 0.2s ease, transform 0.2s ease, background 0.2s ease;
    z-index: 2;
}
.tp-pkg-card:hover .tp-pkg-upload-btn,
.tp-pkg-card:focus-within .tp-pkg-upload-btn,
.tp-pkg-upload-btn.has-upload {
    opacity: 1;
    transform: translateY(0);
}
.tp-pkg-upload-btn:hover {
    background: var(--purple-main);
    color: #fff;
}
.tp-pkg-upload-btn.has-upload {
    background: var(--purple-main);
    color: #fff;
}
.tp-pkg-upload-input {
    display: none;
}

.tp-pkg-card-name {
    font-size: 12px;
    font-weight: 700;
    color: var(--text-primary);
    line-height: 1.3;
    margin: 0;
}
.tp-pkg-card.selected .tp-pkg-card-name {
    color: var(--purple-main);
}

.tp-pkg-upload-chip {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    margin-top: 5px;
    font-size: 10px;
    font-weight: 700;
    color: var(--purple-main);
    background: rgba(124, 58, 237, 0.08);
    border-radius: 999px;
    padding: 2px 8px;
    max-width: 100%;
}
.tp-pkg-upload-chip span {
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}

/* ── Basic Packing Set ── */
.tp-pkg-basic-section {
    border-top: 1px solid var(--border);
    padding-top: 30px;
    margin-top: 6px;
}

.tp-pkg-product-tabs {
    display: inline-flex;
    background: var(--bg);
    border: 1px solid var(--border);
    border-radius: 999px;
    padding: 4px;
    gap: 4px;
    margin-bottom: 20px;
}
.tp-pkg-product-tab {
    border: none;
    background: transparent;
    padding: 8px 18px;
    border-radius: 999px;
    font-size: 12.5px;
    font-weight: 700;
    color: var(--text-secondary);
    cursor: pointer;
    transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1);
}
.tp-pkg-product-tab.active {
    background: linear-gradient(135deg, var(--purple-main), #8b5cf6);
    color: #fff;
    box-shadow: 0 4px 12px rgba(124, 58, 237, 0.3);
}

.tp-pkg-basic-row {
    display: flex;
    align-items: flex-start;
    flex-wrap: wrap;
    gap: 10px;
}
.tp-pkg-basic-row .tp-pkg-card {
    width: 150px;
    flex-shrink: 0;
}
.tp-pkg-plus {
    display: flex;
    align-items: center;
    height: 150px;
    font-size: 20px;
    font-weight: 800;
    color: var(--text-light);
    flex-shrink: 0;
    padding: 0 2px;
}

.tp-pkg-basic-note {
    margin-top: 16px;
    font-size: 11.5px;
    color: var(--text-light);
    line-height: 1.5;
}

@media (max-width: 640px) {
    .tp-pkg-grid {
        grid-template-columns: repeat(auto-fill, minmax(110px, 1fr));
    }
    .tp-pkg-basic-row .tp-pkg-card {
        width: 110px;
    }
    .tp-pkg-plus {
        height: 110px;
        font-size: 16px;
    }
}
</style>