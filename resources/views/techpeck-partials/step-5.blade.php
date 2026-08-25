{{-- resources/views/techpeck-partials/step-5.blade.php --}}
{{-- Tech Pack Builder — STEP 5: Labels --}}
{{-- Rendered/controlled entirely by resources/js/step-5.js (window.TPStep5) --}}

<div class="tp-panel" data-panel="embellishments">

    <div class="tp-panel-head">
        <h3>Labels</h3>
        <p>Choose the brand, care, and size labels for this product, or upload your own designs.</p>
    </div>

    {{-- step-5.js renders everything into this mount point,
         including the "Configure Label" modal (appended to <body>) --}}
    <div id="tp-step5-content"></div>

</div>

<style>
/* ═══════════════════════════════════════════════════════
   STEP 5 — Labels
   Scoped to tp-lbl-* classes only.
   ═══════════════════════════════════════════════════════ */

.tp-lbl-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
    gap: 18px;
}

.tp-lbl-card {
    border: 1.5px solid var(--border);
    border-radius: 14px;
    background: var(--card, #fff);
    padding: 18px;
    display: flex;
    flex-direction: column;
    gap: 14px;
    transition: border-color .2s ease, box-shadow .2s ease;
}
.tp-lbl-card.configured {
    border-color: var(--purple-main);
    box-shadow: 0 4px 14px rgba(124, 58, 237, 0.12);
}

.tp-lbl-card-head {
    display: flex;
    align-items: flex-start;
    gap: 12px;
}
.tp-lbl-icon {
    flex-shrink: 0;
    width: 42px;
    height: 42px;
    border-radius: 10px;
    background: var(--bg);
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--purple-main);
    border: 1.5px solid var(--border);
}
.tp-lbl-title-wrap {
    flex: 1;
    min-width: 0;
}
.tp-lbl-title {
    font-size: 15px;
    font-weight: 700;
    color: var(--text-primary);
    margin: 0 0 3px;
}
.tp-lbl-desc {
    font-size: 12px;
    color: var(--text-light);
    margin: 0;
    line-height: 1.4;
}

.tp-lbl-status {
    font-size: 10px;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: .4px;
    padding: 4px 9px;
    border-radius: 999px;
    background: var(--bg);
    color: var(--text-light);
    border: 1px solid var(--border);
    white-space: nowrap;
    flex-shrink: 0;
}
.tp-lbl-status.is-done {
    background: rgba(124, 58, 237, 0.1);
    color: var(--purple-main);
    border-color: rgba(124, 58, 237, 0.3);
}

.tp-lbl-examples {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 8px;
}
.tp-lbl-example-thumb {
    aspect-ratio: 1 / 1;
    border-radius: 8px;
    background: var(--bg);
    border: 1px solid var(--border);
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
}
.tp-lbl-example-thumb img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.tp-lbl-summary {
    display: flex;
    flex-wrap: wrap;
    gap: 6px;
}
.tp-lbl-summary-chip {
    font-size: 11px;
    font-weight: 700;
    color: var(--text-secondary);
    background: var(--bg);
    border: 1px solid var(--border);
    border-radius: 999px;
    padding: 4px 10px;
}

.tp-lbl-actions {
    display: flex;
    gap: 8px;
    margin-top: auto;
}
.tp-lbl-btn {
    flex: 1;
    padding: 9px 10px;
    border-radius: 10px;
    font-size: 12.5px;
    font-weight: 700;
    cursor: pointer;
    text-align: center;
    transition: all .2s ease;
    border: 1.5px solid transparent;
}
.tp-lbl-btn-primary {
    background: linear-gradient(135deg, var(--purple-main), #8b5cf6);
    color: #fff;
    box-shadow: 0 4px 12px rgba(124, 58, 237, 0.25);
}
.tp-lbl-btn-primary:hover { filter: brightness(1.05); }
.tp-lbl-btn-secondary {
    background: transparent;
    border-color: var(--border);
    color: var(--text-secondary);
}
.tp-lbl-btn-secondary:hover {
    border-color: var(--purple-main);
    color: var(--purple-main);
}
.tp-lbl-upload-input { display: none; }

.tp-lbl-remove {
    background: none;
    border: none;
    color: #c0233f;
    font-size: 11px;
    font-weight: 700;
    cursor: pointer;
    padding: 2px 4px;
}

/* ─── Modal ─────────────────────────────────────────── */
.tp-lbl-overlay {
    position: fixed;
    inset: 0;
    background: rgba(15, 15, 20, 0.45);
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 1000;
    padding: 24px;
}
.tp-lbl-overlay[hidden] { display: none; }

.tp-lbl-modal {
    background: var(--bg);
    border-radius: 18px;
    width: 100%;
    max-width: 760px;
    max-height: 88vh;
    display: flex;
    flex-direction: column;
    overflow: hidden;
    box-shadow: 0 20px 60px rgba(0,0,0,0.25);
}

.tp-lbl-modal-head {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    padding: 22px 26px 14px;
}
.tp-lbl-modal-head h3 {
    margin: 0 0 14px;
    font-size: 20px;
    font-weight: 800;
    color: var(--text-primary);
}
.tp-lbl-modal-close {
    background: none;
    border: none;
    cursor: pointer;
    color: var(--text-light);
    font-size: 18px;
    line-height: 1;
    padding: 4px;
}
.tp-lbl-modal-close:hover { color: var(--text-primary); }

.tp-lbl-stepper {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 0 26px 18px;
}
.tp-lbl-step {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 13px;
    font-weight: 700;
    color: var(--text-light);
}
.tp-lbl-step-num {
    width: 26px;
    height: 26px;
    border-radius: 50%;
    background: var(--card, #fff);
    border: 1.5px solid var(--border);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 12px;
    color: var(--text-light);
    flex-shrink: 0;
}
.tp-lbl-step.active .tp-lbl-step-num {
    background: var(--purple-main);
    border-color: var(--purple-main);
    color: #fff;
}
.tp-lbl-step.active { color: var(--text-primary); }
.tp-lbl-step.done .tp-lbl-step-num {
    background: transparent;
    border-color: var(--purple-main);
    color: var(--purple-main);
}
.tp-lbl-step-line {
    flex: 1;
    height: 1.5px;
    background: var(--border);
    min-width: 20px;
}

.tp-lbl-modal-body {
    flex: 1;
    overflow-y: auto;
    padding: 4px 26px 22px;
}

.tp-lbl-modal-footer {
    display: flex;
    align-items: center;
    justify-content: flex-end;
    gap: 14px;
    padding: 16px 26px;
    border-top: 1px solid var(--border);
    background: var(--card, #fff);
}
.tp-lbl-footer-cancel {
    background: none;
    border: none;
    color: var(--text-secondary);
    font-weight: 700;
    font-size: 13px;
    cursor: pointer;
}
.tp-lbl-footer-btn {
    padding: 10px 22px;
    border-radius: 10px;
    background: linear-gradient(135deg, var(--purple-main), #8b5cf6);
    color: #fff;
    font-weight: 700;
    font-size: 13px;
    border: none;
    cursor: pointer;
    box-shadow: 0 4px 12px rgba(124, 58, 237, 0.3);
}
.tp-lbl-footer-btn:disabled {
    opacity: .5;
    cursor: not-allowed;
    box-shadow: none;
}
.tp-lbl-footer-back {
    padding: 10px 18px;
    border-radius: 10px;
    background: transparent;
    border: 1.5px solid var(--border);
    color: var(--text-secondary);
    font-weight: 700;
    font-size: 13px;
    cursor: pointer;
}

/* Step 1: Fabric & Color */
.tp-lbl-block-title {
    font-size: 14px;
    font-weight: 800;
    color: var(--text-primary);
    margin: 18px 0 3px;
}
.tp-lbl-block-title:first-child { margin-top: 4px; }
.tp-lbl-block-sub {
    font-size: 12px;
    color: var(--text-light);
    margin: 0 0 12px;
}

.tp-lbl-fabric-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
    gap: 14px;
}
.tp-lbl-fabric-card {
    border: 2px solid var(--border);
    border-radius: 12px;
    overflow: hidden;
    cursor: pointer;
    background: var(--card, #fff);
    transition: border-color .2s ease;
}
.tp-lbl-fabric-card.selected { border-color: var(--purple-main); }
.tp-lbl-fabric-swatch {
    height: 90px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: var(--bg);
}
.tp-lbl-fabric-sample {
    font-size: 9px;
    font-weight: 800;
    letter-spacing: .5px;
    color: var(--text-light);
    padding: 4px 10px;
    border: 1px solid var(--border);
    border-radius: 3px;
    background: #fff;
}
.tp-lbl-fabric-swatch.fab-cotton_canvas { background: repeating-linear-gradient(45deg, #e8ddc7, #e8ddc7 3px, #ddd0b3 3px, #ddd0b3 6px); }
.tp-lbl-fabric-swatch.fab-woven { background: repeating-linear-gradient(90deg, #1c3f8f, #1c3f8f 2px, #16336f 2px, #16336f 4px); }
.tp-lbl-fabric-swatch.fab-woven .tp-lbl-fabric-sample { background: #1c3f8f; color: #fff; border-color: #1c3f8f; }
.tp-lbl-fabric-info { padding: 10px 12px 12px; }
.tp-lbl-fabric-name { font-size: 13.5px; font-weight: 700; color: var(--purple-main); margin: 0 0 2px; }
.tp-lbl-fabric-card:not(.selected) .tp-lbl-fabric-name { color: var(--text-primary); }
.tp-lbl-fabric-moq { font-size: 11px; color: var(--text-light); margin: 0; }

.tp-lbl-color-row { display: flex; align-items: center; gap: 6px; margin-bottom: 12px; }
.tp-lbl-color-count {
    font-size: 11px;
    font-weight: 700;
    color: var(--text-light);
    background: var(--bg);
    border: 1px solid var(--border);
    border-radius: 999px;
    padding: 2px 9px;
}
.tp-lbl-color-swatches { display: flex; gap: 14px; }
.tp-lbl-color-swatch {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    cursor: pointer;
    border: 2.5px solid transparent;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: border-color .2s ease;
}
.tp-lbl-color-swatch.selected { border-color: var(--purple-main); }
.tp-lbl-color-dot { width: 26px; height: 26px; border-radius: 50%; border: 1px solid var(--border); }

/* Step 2: Attachment */
.tp-lbl-attach-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
    gap: 16px;
}
.tp-lbl-attach-card {
    border: 2px solid var(--border);
    border-radius: 12px;
    padding: 12px;
    cursor: pointer;
    background: var(--card, #fff);
    transition: border-color .2s ease;
}
.tp-lbl-attach-card.selected { border-color: var(--purple-main); }
.tp-lbl-attach-card svg { width: 100%; height: auto; display: block; }
.tp-lbl-attach-name {
    margin: 10px 0 0;
    font-size: 12.5px;
    font-weight: 700;
    color: var(--text-primary);
}
.tp-lbl-attach-card.selected .tp-lbl-attach-name { color: var(--purple-main); }

/* Step 3: Dimensions & Design */
.tp-lbl-dims-layout {
    display: flex;
    gap: 24px;
    align-items: flex-start;
    flex-wrap: wrap;
}
.tp-lbl-dims-left { flex: 1; min-width: 260px; }
.tp-lbl-dims-right {
    flex: 1;
    min-width: 220px;
    display: flex;
    align-items: center;
    justify-content: center;
    min-height: 220px;
}
.tp-lbl-dims-box {
    border: 1.5px solid var(--border);
    border-radius: 12px;
    padding: 16px;
}
.tp-lbl-dims-inputs { display: flex; gap: 14px; margin-top: 10px; }
.tp-lbl-dims-field { flex: 1; }
.tp-lbl-dims-field label {
    display: flex;
    justify-content: space-between;
    font-size: 12px;
    font-weight: 700;
    color: var(--text-secondary);
    margin-bottom: 6px;
}
.tp-lbl-dims-range { font-weight: 500; color: var(--text-light); }
.tp-lbl-dims-field input[type="number"] {
    width: 100%;
    padding: 9px 12px;
    border-radius: 9px;
    border: 1px solid var(--border);
    font-size: 15px;
    font-weight: 700;
    color: var(--text-primary);
}
.tp-lbl-dims-field input:focus {
    outline: none;
    border-color: var(--purple-main);
    box-shadow: 0 0 0 3px rgba(124, 58, 237, 0.12);
}

.tp-lbl-upload-box {
    margin-top: 16px;
    border: 1.5px dashed var(--border);
    border-radius: 12px;
    padding: 14px 16px;
    display: flex;
    align-items: center;
    gap: 12px;
}
.tp-lbl-upload-box.has-file { border-color: var(--purple-main); background: rgba(124,58,237,0.04); }
.tp-lbl-upload-icon { color: var(--purple-main); flex-shrink: 0; }
.tp-lbl-upload-text { flex: 1; min-width: 0; }
.tp-lbl-upload-title { font-size: 13px; font-weight: 700; color: var(--text-primary); margin: 0; }
.tp-lbl-upload-sub { font-size: 11px; color: var(--text-light); margin: 2px 0 0; }
.tp-lbl-upload-filename {
    font-size: 11.5px;
    color: var(--purple-main);
    font-weight: 700;
    margin-top: 2px;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
    max-width: 260px;
}
.tp-lbl-upload-browse {
    padding: 8px 16px;
    border-radius: 9px;
    background: var(--purple-main);
    color: #fff;
    font-size: 12px;
    font-weight: 700;
    cursor: pointer;
    white-space: nowrap;
    border: none;
}

.tp-lbl-note {
    margin-top: 14px;
    display: flex;
    gap: 10px;
    padding: 12px 14px;
    border-radius: 10px;
    background: rgba(124, 58, 237, 0.06);
    border: 1px solid rgba(124, 58, 237, 0.2);
    font-size: 12.5px;
    color: var(--text-secondary);
    line-height: 1.5;
}
.tp-lbl-note svg { flex-shrink: 0; color: var(--purple-main); margin-top: 1px; }
.tp-lbl-note strong { color: var(--text-primary); }

.tp-lbl-preview-svg-wrap {
    position: relative;
    display: inline-block;
}
.tp-lbl-preview-dim-label {
    position: absolute;
    font-size: 11px;
    font-weight: 700;
    color: var(--text-secondary);
    background: var(--bg);
    padding: 1px 6px;
    border-radius: 6px;
}

@media (max-width: 640px) {
    .tp-lbl-modal { max-height: 94vh; }
    .tp-lbl-dims-layout { flex-direction: column; }
}
</style>