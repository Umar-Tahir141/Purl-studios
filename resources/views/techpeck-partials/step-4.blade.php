{{-- resources/views/techpeck-partials/step-4.blade.php --}}
{{-- Tech Pack Builder — STEP 4: Embellishment (logo / print placement editor) --}}
{{-- Rendered/controlled entirely by resources/js/step-4.js (window.TPStep4), powered by Konva.js --}}

<div class="tp-panel" data-panel="construction">

    <div class="tp-panel-head">
        <h3>Embellishments</h3>
        <p>Upload your logo or print artwork, then drag, resize and position it on the front or back of the garment.</p>
    </div>

    {{-- step-4.js renders the whole editor into this mount point --}}
    <div id="tp-step4-content"></div>

</div>

{{--
    Konva is loaded from a CDN so this step works as a drop-in without
    touching package.json / the Vite build. If you'd rather bundle it,
    `npm install konva` and swap this for `import Konva from 'konva'`
    at the top of resources/js/step-4.js (it already checks
    `window.Konva` first either way).
--}}
<script src="https://unpkg.com/konva@9.3.14/konva.min.js"></script>

<style>
/* ═══════════════════════════════════════════════════════
   STEP 4 — EMBELLISHMENT EDITOR
   Reuses the existing --purple-main / --border / --card / --bg
   / --text-primary / --text-secondary / --text-light tokens
   already defined for the tech pack builder.
   ═══════════════════════════════════════════════════════ */

.tp-editor {
    display: flex;
    flex-direction: column;
    gap: 16px;
}

/* ── Info banner ── */
.tp-editor-banner {
    display: flex;
    align-items: flex-start;
    gap: 10px;
    background: rgba(124, 58, 237, 0.06);
    border: 1px solid rgba(124, 58, 237, 0.18);
    border-radius: 12px;
    padding: 12px 16px;
    font-size: 13px;
    color: var(--text-primary);
    line-height: 1.5;
}
.tp-editor-banner svg {
    flex-shrink: 0;
    margin-top: 1px;
    color: var(--purple-main);
}
.tp-editor-banner strong {
    color: var(--purple-main);
    font-weight: 700;
}

/* ── Body layout ── */
.tp-editor-body {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 20px;
    align-items: start;
}

/* ── Canvas column ── */
.tp-editor-canvas-col {
    display: flex;
    flex-direction: column;
    gap: 12px;
}

.tp-editor-side-tabs {
    display: flex;
    gap: 8px;
}
.tp-editor-side-tab {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 4px;
    padding: 8px 10px 10px;
    border-radius: 12px;
    border: 1.5px solid var(--border);
    background: var(--card);
    cursor: pointer;
    transition: all 0.2s ease;
    min-width: 76px;
}
.tp-editor-side-tab img {
    width: 44px;
    height: 44px;
    object-fit: contain;
    border-radius: 8px;
    background: var(--bg);
}
.tp-editor-side-tab span {
    font-size: 12px;
    font-weight: 600;
    color: var(--text-secondary);
}
.tp-editor-side-tab:hover:not(:disabled) {
    border-color: rgba(124, 58, 237, 0.4);
}
.tp-editor-side-tab.active {
    border-color: var(--purple-main);
    background: rgba(124, 58, 237, 0.06);
    box-shadow: 0 0 0 3px rgba(124, 58, 237, 0.1);
}
.tp-editor-side-tab.active span {
    color: var(--purple-main);
}
.tp-editor-side-tab:disabled {
    opacity: 0.45;
    cursor: not-allowed;
}

.tp-editor-canvas-wrap {
    position: relative;
    width: 100%;
    max-width: 560px;
    aspect-ratio: 1 / 1;
    background: var(--bg);
    border: 1px solid var(--border);
    border-radius: 16px;
    overflow: hidden;
    display: flex;
    align-items: center;
    justify-content: center;
}
.tp-editor-canvas-wrap.tp-dragover {
    border-color: var(--purple-main);
    box-shadow: 0 0 0 4px rgba(124, 58, 237, 0.12) inset;
}
#tp-editor-stage {
    line-height: 0;
}
.tp-editor-canvas-hint {
    position: absolute;
    bottom: 14px;
    left: 50%;
    transform: translateX(-50%);
    font-size: 12px;
    font-weight: 600;
    color: var(--text-light);
    background: rgba(255,255,255,0.9);
    border: 1px dashed var(--border);
    padding: 6px 14px;
    border-radius: 999px;
    pointer-events: none;
    white-space: nowrap;
}
.tp-editor-canvas-hint.tp-hidden { display: none; }

/* ── Right column ── */
.tp-editor-side-col {
    display: flex;
    flex-direction: column;
    gap: 16px;
    margin-top: 90px;
}

/* Upload dropzone */
.tp-editor-upload {
    border: 1.5px dashed var(--border);
    border-radius: 14px;
    background: var(--card);
    padding: 20px 18px;
    text-align: center;
    transition: all 0.2s ease;
    cursor: pointer;
}
.tp-editor-upload.tp-dragover {
    border-color: var(--purple-main);
    background: rgba(124, 58, 237, 0.05);
}
.tp-editor-upload-icon {
    width: 34px;
    height: 34px;
    margin: 0 auto 10px;
    border-radius: 50%;
    background: rgba(124, 58, 237, 0.1);
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--purple-main);
}
.tp-editor-upload-title {
    font-size: 13px;
    font-weight: 700;
    color: var(--purple-main);
    margin: 0 0 4px;
}
.tp-editor-upload-sub {
    font-size: 11px;
    color: var(--text-light);
    margin: 0 0 14px;
}

/* ── Placement guide card ── */
.tp-editor-guide {
    display: none;
    border: 1px solid var(--border);
    border-radius: 14px;
    background: var(--card);
    padding: 14px 14px 16px;
    max-width: 60%;
    margin:  auto;
    display:none !important;
}
.tp-editor-guide-title {
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    color: var(--text-light);
    margin: 0 0 10px;
}
.tp-editor-guide-img-wrap {
    position: relative;
    width: 100%;
    /* Full image, never cropped — box sizes to fit, image is contained within it */
    background: var(--bg);
    border: 1px solid var(--border);
    border-radius: 12px;
    overflow: hidden;
    cursor: zoom-in;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: border-color 0.2s ease;
}
.tp-editor-guide-img-wrap:hover {
    border-color: rgba(124, 58, 237, 0.4);
}
.tp-editor-guide-img-wrap:focus-visible {
    outline: none;
    border-color: var(--purple-main);
    box-shadow: 0 0 0 3px rgba(124, 58, 237, 0.15);
}
.tp-editor-guide-img-wrap img {
    display: block;
    width: 100%;
    height: auto;
    max-height: 340px;
    object-fit: contain;
}
.tp-editor-guide-zoom {
    position: absolute;
    bottom: 8px;
    right: 8px;
    width: 28px;
    height: 28px;
    border-radius: 50%;
    background: rgba(17, 24, 39, 0.65);
    color: #fff;
    display: flex;
    align-items: center;
    justify-content: center;
    pointer-events: none;
}
.tp-editor-guide-sub {
    font-size: 11px;
    color: var(--text-light);
    margin: 8px 2px 0;
    line-height: 1.5;
}

/* Placement guide — full-size lightbox */
.tp-editor-guide-modal-overlay {
    position: fixed;
    inset: 0;
    background: rgba(15, 15, 20, 0.8);
    display: none;
    align-items: center;
    justify-content: center;
    padding: 32px;
    z-index: 2000;
}
.tp-editor-guide-modal-overlay.tp-open {
    display: flex;
}
.tp-editor-guide-modal {
    position: relative;
    max-width: 90vw;
    max-height: 90vh;
    display: flex;
    align-items: center;
    justify-content: center;
}
.tp-editor-guide-modal img {
    display: block;
    max-width: 90vw;
    max-height: 90vh;
    width: auto;
    height: auto;
    object-fit: contain;
    border-radius: 14px;
    box-shadow: 0 24px 64px rgba(0,0,0,0.45);
    background: #fff;
}
.tp-editor-guide-modal-close {
    position: absolute;
    top: -14px;
    right: -14px;
    width: 34px;
    height: 34px;
    border-radius: 50%;
    border: none;
    background: #fff;
    color: var(--text-primary);
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    box-shadow: 0 6px 18px rgba(0,0,0,0.25);
    transition: all 0.2s ease;
}
.tp-editor-guide-modal-close:hover {
    background: var(--purple-main);
    color: #fff;
}

/* Properties panel */
.tp-editor-props {
    border: 1px solid var(--border);
    border-radius: 14px;
    background: var(--card);
    padding: 16px;
}
.tp-editor-props-head {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 14px;
    padding-bottom: 14px;
    border-bottom: 1px solid var(--border);
}
.tp-editor-props-thumb {
    width: 36px;
    height: 36px;
    border-radius: 8px;
    background: var(--bg);
    border: 1px solid var(--border);
    object-fit: contain;
    flex-shrink: 0;
}
.tp-editor-props-name {
    flex: 1;
    min-width: 0;
    font-size: 12px;
    font-weight: 600;
    color: var(--text-primary);
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}
.tp-editor-props-delete {
    width: 28px;
    height: 28px;
    border-radius: 8px;
    border: 1px solid var(--border);
    background: #fff;
    color: var(--text-light);
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    flex-shrink: 0;
    transition: all 0.2s ease;
}
.tp-editor-props-delete:hover {
    border-color: #ef4444;
    color: #ef4444;
    background: rgba(239, 68, 68, 0.06);
}

.tp-editor-field-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 10px;
    margin-bottom: 10px;
}
.tp-editor-field label {
    display: block;
    font-size: 10px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.4px;
    color: var(--text-light);
    margin-bottom: 6px;
}
.tp-editor-field .tp-editor-input-unit {
    position: relative;
}
.tp-editor-field input[type="number"] {
    width: 100%;
    padding: 8px 30px 8px 10px;
    border: 1px solid var(--border);
    border-radius: 9px;
    background: #fff;
    font-size: 13px;
    font-weight: 600;
    color: var(--text-primary);
    box-sizing: border-box;
}
.tp-editor-field input[type="number"]:focus {
    outline: none;
    border-color: var(--purple-main);
    box-shadow: 0 0 0 3px rgba(124, 58, 237, 0.12);
}
.tp-editor-input-unit::after {
    content: 'cm';
    position: absolute;
    right: 10px;
    top: 50%;
    transform: translateY(-50%);
    font-size: 11px;
    font-weight: 700;
    color: var(--text-light);
    pointer-events: none;
}
.tp-editor-field.tp-editor-field-deg .tp-editor-input-unit::after {
    content: '°';
}

.tp-editor-lock-row {
    display: flex;
    align-items: center;
    gap: 8px;
    margin: 4px 0 4px;
    font-size: 12px;
    font-weight: 600;
    color: var(--text-secondary);
}
.tp-editor-lock-row input {
    accent-color: var(--purple-main);
    width: 15px;
    height: 15px;
}

/* ═══════════════════════════════════════════════════════
   NEW — PRINTING / EMBELLISHMENT TYPE
   Right-side selection card (below Width & Height) + modal
   ═══════════════════════════════════════════════════════ */

.tp-editor-printing-section {
    margin-bottom: 14px;
}
.tp-editor-printing-label {
    display: block;
    font-size: 10px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.4px;
    color: var(--text-light);
    margin-bottom: 6px;
}

.tp-editor-printing-card {
    width: 100%;
    display: flex;
    align-items: center;
    gap: 10px;
    text-align: left;
    padding: 12px 14px;
    border: 1.5px solid var(--border);
    border-radius: 12px;
    background: #fff;
    cursor: pointer;
    transition: all 0.2s ease;
    font: inherit;
    color: inherit;
}
.tp-editor-printing-card:hover {
    border-color: rgba(124, 58, 237, 0.45);
    background: rgba(124, 58, 237, 0.03);
}
.tp-editor-printing-card:focus-visible {
    outline: none;
    border-color: var(--purple-main);
    box-shadow: 0 0 0 3px rgba(124, 58, 237, 0.15);
}
.tp-editor-printing-card.has-selection {
    border-color: rgba(124, 58, 237, 0.35);
    padding: 10px 14px;
}
.tp-editor-printing-card-content {
    flex: 1;
    min-width: 0;
    display: flex;
    align-items: center;
    gap: 12px;
}
.tp-editor-printing-placeholder {
    font-size: 13px;
    font-weight: 600;
    color: var(--text-secondary);
}
.tp-editor-printing-arrow {
    flex-shrink: 0;
    color: var(--text-light);
    transition: transform 0.2s ease, color 0.2s ease;
}
.tp-editor-printing-card:hover .tp-editor-printing-arrow {
    color: var(--purple-main);
    transform: translateX(2px);
}

.tp-editor-printing-card-text {
    flex: 1;
    min-width: 0;
    display: flex;
    flex-direction: column;
    gap: 2px;
}
.tp-editor-printing-card-name {
    font-size: 13px;
    font-weight: 700;
    color: var(--text-primary);
}
.tp-editor-printing-card-desc {
    font-size: 11px;
    color: var(--text-light);
    line-height: 1.4;
    overflow: hidden;
    text-overflow: ellipsis;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
}
.tp-editor-printing-card-change {
    font-size: 11px;
    font-weight: 700;
    color: var(--purple-main);
    margin-top: 2px;
}

/* Shared thumbnail styles — used in the right-side card AND modal cards */
.tp-editor-printing-thumb {
    flex-shrink: 0;
    width: 40px;
    height: 40px;
    border-radius: 9px;
    background: var(--bg);
    border: 1px solid var(--border);
    overflow: hidden;
    display: flex;
    align-items: center;
    justify-content: center;
}
.tp-editor-printing-thumb img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}
.tp-editor-printing-thumb-fallback {
    position: relative;
    background: linear-gradient(135deg, rgba(124, 58, 237, 0.14), rgba(124, 58, 237, 0.05));
}
.tp-editor-printing-thumb-fallback::before {
    content: attr(data-fallback);
    font-size: 12px;
    font-weight: 700;
    color: var(--purple-main);
    letter-spacing: 0.3px;
}

/* Modal */
.tp-editor-printing-modal-overlay {
    position: fixed;
    inset: 0;
    background: rgba(15, 15, 20, 0.8);
    display: none;
    align-items: center;
    justify-content: center;
    padding: 24px;
    z-index: 2100;
}
.tp-editor-printing-modal-overlay.tp-open {
    display: flex;
}
.tp-editor-printing-modal {
    width: 100%;
    max-width: 640px;
    max-height: 85vh;
    background: #fff;
    border-radius: 18px;
    box-shadow: 0 24px 64px rgba(0,0,0,0.35);
    display: flex;
    flex-direction: column;
    overflow: hidden;
}

.tp-editor-printing-modal-head {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 12px;
    padding: 20px 22px 16px;
    border-bottom: 1px solid var(--border);
    flex-shrink: 0;
}
.tp-editor-printing-modal-head h4 {
    margin: 0 0 4px;
    font-size: 16px;
    font-weight: 800;
    color: var(--text-primary);
}
.tp-editor-printing-modal-head p {
    margin: 0;
    font-size: 12.5px;
    color: var(--text-light);
}
.tp-editor-printing-modal-close {
    width: 30px;
    height: 30px;
    border-radius: 50%;
    border: 1px solid var(--border);
    background: var(--bg);
    color: var(--text-secondary);
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    flex-shrink: 0;
    transition: all 0.2s ease;
}
.tp-editor-printing-modal-close:hover {
    background: var(--purple-main);
    border-color: var(--purple-main);
    color: #fff;
}

.tp-editor-printing-modal-body {
    padding: 18px 22px 22px;
    overflow-y: auto;
    flex: 1;
}

.tp-editor-printing-group-label {
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    color: var(--text-light);
    margin: 18px 0 10px;
}
.tp-editor-printing-group-label:first-child {
    margin-top: 0;
}

.tp-editor-printing-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 10px;
}

.tp-editor-printing-method-card {
    position: relative;
    display: flex;
    align-items: flex-start;
    gap: 10px;
    text-align: left;
    padding: 12px;
    border: 1.5px solid var(--border);
    border-radius: 12px;
    background: #fff;
    cursor: pointer;
    transition: all 0.2s ease;
    font: inherit;
    color: inherit;
}
.tp-editor-printing-method-card:hover {
    border-color: rgba(124, 58, 237, 0.4);
    background: rgba(124, 58, 237, 0.03);
    transform: translateY(-1px);
}
.tp-editor-printing-method-card:focus-visible {
    outline: none;
    border-color: var(--purple-main);
    box-shadow: 0 0 0 3px rgba(124, 58, 237, 0.15);
}
.tp-editor-printing-method-card.selected {
    border-color: var(--purple-main);
    background: rgba(124, 58, 237, 0.06);
    box-shadow: 0 0 0 3px rgba(124, 58, 237, 0.1);
}
.tp-editor-printing-method-thumb {
    width: 44px;
    height: 44px;
    border-radius: 10px;
}
.tp-editor-printing-method-info {
    flex: 1;
    min-width: 0;
    display: flex;
    flex-direction: column;
    gap: 3px;
    padding-right: 14px;
}
.tp-editor-printing-method-name {
    font-size: 12.5px;
    font-weight: 700;
    color: var(--text-primary);
}
.tp-editor-printing-method-desc {
    font-size: 11px;
    line-height: 1.4;
    color: var(--text-light);
}
.tp-editor-printing-method-check {
    position: absolute;
    top: 10px;
    right: 10px;
    width: 18px;
    height: 18px;
    border-radius: 50%;
    background: var(--purple-main);
    color: #fff;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}

/* Layers list */
.tp-editor-layers-title {
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    color: var(--text-light);
    margin: 0 0 10px;
}
.tp-editor-layers-list {
    display: flex;
    flex-direction: column;
    gap: 8px;
}
.tp-editor-layer-row {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 8px 10px;
    border-radius: 10px;
    border: 1px solid var(--border);
    background: var(--card);
    cursor: pointer;
    transition: all 0.2s ease;
}
.tp-editor-layer-row:hover {
    border-color: rgba(124, 58, 237, 0.35);
}
.tp-editor-layer-row.active {
    border-color: var(--purple-main);
    background: rgba(124, 58, 237, 0.05);
}
.tp-editor-layer-thumb {
    width: 28px;
    height: 28px;
    border-radius: 6px;
    object-fit: contain;
    background: var(--bg);
    border: 1px solid var(--border);
    flex-shrink: 0;
}
.tp-editor-layer-name {
    flex: 1;
    min-width: 0;
    font-size: 12px;
    font-weight: 600;
    color: var(--text-primary);
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}
.tp-editor-layer-remove {
    width: 22px;
    height: 22px;
    border-radius: 6px;
    border: none;
    background: transparent;
    color: var(--text-light);
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    flex-shrink: 0;
}
.tp-editor-layer-remove:hover {
    color: #ef4444;
}
.tp-editor-layers-empty {
    font-size: 12px;
    color: var(--text-light);
    padding: 10px 2px;
}
.tp-editor-layer-badge {
    font-size: 9px;
    font-weight: 700;
    text-transform: uppercase;
    color: var(--text-light);
    background: var(--bg);
    border: 1px solid var(--border);
    padding: 2px 6px;
    border-radius: 6px;
    flex-shrink: 0;
}

@media (max-width: 900px) {
    .tp-editor-body {
        grid-template-columns: 1fr;
    }
    .tp-editor-side-col {
        margin-top: 0;
    }
}

@media (max-width: 640px) {
    .tp-editor-printing-grid {
        grid-template-columns: 1fr;
    }
    .tp-editor-printing-modal {
        max-height: 90vh;
    }
    .tp-editor-printing-modal-head {
        padding: 16px 16px 14px;
    }
    .tp-editor-printing-modal-body {
        padding: 14px 16px 18px;
    }
}
</style>