{{-- resources/views/techpeck-partials/step-2.blade.php --}}
{{-- STEP 2 of 6 — Measurement Pattern (Size Chart) --}}
{{--
    This panel is data-driven entirely by resources/js/step-2.js
    (window.TPStep2). It:
      - Detects the selected variant (Boxy / Regular) from the
        builder header (#tp-product-variant text, with an image
        src fallback) and swaps the measurement diagram + default
        size-chart values accordingly.
      - Renders a size-checkbox row so the user can pick which
        sizes appear as table columns, plus an "Add Size" input
        so custom sizes (e.g. 3XL) can be added on the fly.
      - Renders an editable measurement table, with an inches/cm
        toggle (inches selected by default). All values are stored
        internally in inches and converted for display only, so
        toggling units never loses precision.
      - Renders an "Order Quantity" section below the table where
        the user enters how many pieces they need per selected
        size (e.g. 40 Small, 60 Medium, 30 Large), plus a running
        total piece count.

    Do NOT hardcode table rows here — they are injected by JS so
    the same markup works for any variant/product type added later.
--}}

<div class="tp-panel" data-panel="measurements">

    <div class="tp-panel-head">
        <div>
            <h3>Measurement Pattern</h3>
            <p>Review the size chart for this style, or adjust it to fit your spec.</p>
        </div>
    </div>

    {{-- Big centered measurement diagram (swaps per variant) --}}
    <div class="tp-ms-image-wrap" id="tp-ms-image-wrap">
        <img src="" alt="Measurement diagram" id="tp-ms-image" style="display:none;">
        <div class="tp-ms-image-placeholder" id="tp-ms-image-placeholder">
            <span>Measurement diagram will appear here</span>
        </div>
    </div>

    {{-- Controls: unit toggle + size picker --}}
    <div class="tp-ms-controls">

        <div class="tp-ms-toggle" id="tp-ms-unit-toggle">
            <span class="tp-ms-toggle-slider" id="tp-ms-toggle-slider"></span>
            <button type="button" class="tp-ms-toggle-btn active" data-unit="in">Inches</button>
            <button type="button" class="tp-ms-toggle-btn" data-unit="cm">CM</button>
        </div>

        <div class="tp-ms-sizes-wrap">
            <span class="tp-ms-sizes-label">Sizes</span>
            <div class="tp-ms-sizes" id="tp-ms-sizes">
                {{-- Size checkboxes + Add Size input injected by JS --}}
            </div>
        </div>

    </div>

    {{-- Editable measurement table --}}
    <div class="tp-table-wrap">
        <table class="tp-table tp-ms-table" id="tp-ms-table">
            <thead>
                <tr id="tp-ms-table-head">
                    <th>Measurement</th>
                </tr>
            </thead>
            <tbody id="tp-ms-table-body">
                {{-- Rows injected by JS --}}
            </tbody>
        </table>
    </div>

    <div class="tp-dev-note">
        Values shown in <strong id="tp-ms-unit-label">inches</strong>. Switching units converts every
        number automatically — your edits are kept.
    </div>

    {{-- Order quantity per size --}}
    <div class="tp-ms-qty-wrap" id="tp-ms-qty-wrap">
        <div class="tp-ms-qty-head">
            <h4>Order Quantity</h4>
            <p>Enter how many pieces you need for each selected size from your entered
               <strong id="tp-ms-qty-order-total">0</strong> pieces.</p>
            <p class="tp-ms-qty-note">1 sample will be given for each selected size.</p>
        </div>
        <div class="tp-ms-qty-grid" id="tp-ms-qty-grid">
            {{-- Quantity inputs injected by JS, one per visible/selected size --}}
        </div>
        <div class="tp-ms-qty-total" id="tp-ms-qty-total">
            Total pieces: <strong id="tp-ms-qty-total-value">0</strong>
            <span class="tp-ms-qty-target">of <strong id="tp-ms-qty-order-limit">0</strong></span>
            <span class="tp-ms-qty-remaining" id="tp-ms-qty-remaining"></span>
        </div>
    </div>

</div>{{-- /tp-panel[data-panel=measurements] --}}


<style>
/* ═══════════════════════════════════════════════════════
   STEP 2 — Measurement Pattern
   Scoped to tp-ms-* classes only.
   ═══════════════════════════════════════════════════════ */

.tp-ms-image-wrap {
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 4px 0 22px;
    min-height: 220px;
    background: var(--bg);
    border: 1px solid var(--border);
    border-radius: 14px;
    padding: 18px;
}
.tp-ms-image-wrap img {
    max-width: 600px;
    width: 100%;
    height: auto;
    object-fit: contain;
}
.tp-ms-image-placeholder {
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--text-light);
    font-size: 13px;
    font-weight: 600;
    text-align: center;
}

.tp-ms-controls {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 16px;
    margin-bottom: 20px;
}

/* Unit toggle — sliding pill switch */
.tp-ms-toggle {
    position: relative;
    display: inline-flex;
    background: var(--bg);
    border: 1px solid var(--border);
    border-radius: 999px;
    padding: 4px;
    width: 200px;
    flex-shrink: 0;
}
.tp-ms-toggle-slider {
    position: absolute;
    top: 4px;
    left: 4px;
    width: calc(50% - 4px);
    height: calc(100% - 8px);
    border-radius: 999px;
    background: linear-gradient(135deg, var(--purple-main), #8b5cf6);
    box-shadow: 0 4px 12px rgba(124, 58, 237, 0.3);
    transition: transform 0.3s cubic-bezier(0.16, 1, 0.3, 1);
}
.tp-ms-toggle-slider.tp-ms-slider-right {
    transform: translateX(100%);
}
.tp-ms-toggle-btn {
    position: relative;
    z-index: 1;
    flex: 1;
    border: none;
    background: transparent;
    padding: 8px 0;
    font-size: 12px;
    font-weight: 700;
    color: var(--text-secondary);
    cursor: pointer;
    border-radius: 999px;
    transition: color 0.3s ease;
}
.tp-ms-toggle-btn.active {
    color: #fff;
}

/* Size picker chips */
.tp-ms-sizes-wrap {
    display: flex;
    align-items: center;
    gap: 12px;
    flex-wrap: wrap;
}
.tp-ms-sizes-label {
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    color: var(--text-light);
    flex-shrink: 0;
}
.tp-ms-sizes {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 8px;
}
.tp-ms-size-chip {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 6px 14px;
    border-radius: 999px;
    border: 1.5px solid var(--border);
    background: var(--card);
    font-size: 12px;
    font-weight: 700;
    color: var(--text-secondary);
    cursor: pointer;
    transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1);
    user-select: none;
}
.tp-ms-size-chip:hover {
    border-color: rgba(124, 58, 237, 0.4);
}
.tp-ms-size-chip.checked {
    border-color: var(--purple-main);
    background: rgba(124, 58, 237, 0.08);
    color: var(--purple-main);
}
.tp-ms-size-chip input[type="checkbox"] {
    accent-color: var(--purple-main);
    width: 14px;
    height: 14px;
    cursor: pointer;
}

/* Remove ("×") button on custom size chips */
.tp-ms-size-remove {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 16px;
    height: 16px;
    margin-left: 2px;
    padding: 0;
    border: none;
    border-radius: 50%;
    background: rgba(124, 58, 237, 0.12);
    color: var(--purple-main);
    font-size: 13px;
    line-height: 1;
    font-weight: 700;
    cursor: pointer;
    flex-shrink: 0;
    transition: background 0.2s ease, color 0.2s ease;
}
.tp-ms-size-remove:hover {
    background: #c0233f;
    color: #fff;
}

/* Add Size control — input + button, styled to sit inline
   with the chips instead of looking like a stray browser form */
.tp-ms-add-size {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    margin-left: 4px;
}
.tp-ms-add-size-input {
    width: 84px;
    padding: 6px 12px;
    border-radius: 999px;
    border: 1.5px dashed var(--border);
    background: var(--bg);
    font-size: 12px;
    font-weight: 600;
    color: var(--text-primary);
    text-align: center;
    transition: border-color 0.2s ease, background 0.2s ease;
}
.tp-ms-add-size-input::placeholder {
    color: var(--text-light);
    font-weight: 500;
}
.tp-ms-add-size-input:focus {
    outline: none;
    border-style: solid;
    border-color: var(--purple-main);
    background: #fff;
    box-shadow: 0 0 0 3px rgba(124, 58, 237, 0.12);
}
.tp-ms-add-size-btn {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    padding: 7px 14px;
    border-radius: 999px;
    border: 1.5px solid var(--purple-main);
    background: transparent;
    color: var(--purple-main);
    font-size: 12px;
    font-weight: 700;
    white-space: nowrap;
    cursor: pointer;
    transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1);
}
.tp-ms-add-size-btn:hover {
    background: var(--purple-main);
    color: #fff;
    box-shadow: 0 4px 12px rgba(124, 58, 237, 0.3);
}

/* Table specifics */
.tp-ms-row-label {
    white-space: nowrap;
    font-weight: 700;
    display: flex;
    align-items: center;
    gap: 10px;
}
.tp-ms-row-badge {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 26px;
    height: 26px;
    border-radius: 50%;
    background: #c0233f;
    color: #fff;
    font-size: 12px;
    font-weight: 800;
    flex-shrink: 0;
    box-shadow: 0 2px 6px rgba(192, 35, 63, 0.35);
}
.tp-ms-cell-input {
    width: 72px;
    padding: 6px 8px;
    border-radius: 8px;
    border: 1px solid var(--border);
    background: #fff;
    font-size: 13px;
    font-weight: 600;
    color: var(--text-primary);
    text-align: center;
    transition: border-color 0.2s ease;
}
.tp-ms-cell-input:focus {
    outline: none;
    border-color: var(--purple-main);
    box-shadow: 0 0 0 3px rgba(124, 58, 237, 0.12);
}

/* Order Quantity section */
.tp-ms-qty-wrap {
    margin-top: 24px;
    padding-top: 20px;
    border-top: 1px solid var(--border);
}
.tp-ms-qty-head h4 {
    margin: 0 0 2px;
    font-size: 14px;
    font-weight: 800;
    color: var(--text-primary);
}
.tp-ms-qty-head p {
    margin: 0 0 4px;
    font-size: 12px;
    color: var(--text-light);
}
.tp-ms-qty-head p strong {
    color: var(--purple-main);
    font-weight: 800;
}
.tp-ms-qty-head p.tp-ms-qty-note {
    margin: 0 0 14px;
    font-style: italic;
    opacity: .9;
}
.tp-ms-qty-grid {
    display: flex;
    flex-wrap: wrap;
    gap: 12px;
}
.tp-ms-qty-item {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 6px;
    padding: 10px 12px;
    border-radius: 12px;
    border: 1.5px solid var(--border);
    background: var(--card);
    min-width: 64px;
    transition: border-color 0.2s ease;
}
.tp-ms-qty-item:focus-within {
    border-color: var(--purple-main);
}
.tp-ms-qty-item label {
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    color: var(--text-secondary);
}
.tp-ms-qty-input {
    width: 60px;
    padding: 6px 4px;
    border-radius: 8px;
    border: 1px solid var(--border);
    background: #fff;
    font-size: 13px;
    font-weight: 700;
    color: var(--text-primary);
    text-align: center;
    transition: border-color 0.2s ease;
}
.tp-ms-qty-input:focus {
    outline: none;
    border-color: var(--purple-main);
    box-shadow: 0 0 0 3px rgba(124, 58, 237, 0.12);
}
.tp-ms-qty-empty {
    font-size: 12px;
    color: var(--text-light);
    padding: 8px 0;
}
.tp-ms-qty-total {
    margin-top: 14px;
    font-size: 13px;
    font-weight: 700;
    color: var(--text-primary);
}
.tp-ms-qty-total strong {
    color: var(--purple-main);
}
.tp-ms-qty-target {
    font-weight: 700;
    color: var(--text-light);
    margin-left: 2px;
}
.tp-ms-qty-remaining {
    display: inline-block;
    margin-left: 10px;
    font-size: 12px;
    font-weight: 700;
}
.tp-ms-qty-total.is-over .tp-ms-qty-remaining {
    color: #dc2626;
}
.tp-ms-qty-total.is-exact .tp-ms-qty-remaining {
    color: #16a34a;
}
.tp-ms-qty-total.is-over strong,
.tp-ms-qty-total.is-over #tp-ms-qty-total-value {
    color: #dc2626;
}
.tp-ms-qty-input.is-over {
    border-color: #dc2626 !important;
    background: #fef2f2;
}

@media (max-width: 640px) {
    .tp-ms-controls {
        flex-direction: column;
        align-items: flex-start;
    }
    .tp-ms-image-wrap img {
        max-width: 100%;
    }
    .tp-ms-cell-input {
        width: 60px;
    }
    .tp-ms-add-size-input {
        width: 70px;
    }
    .tp-ms-qty-item {
        min-width: 56px;
        padding: 8px 10px;
    }
    .tp-ms-qty-input {
        width: 50px;
    }
}
</style>