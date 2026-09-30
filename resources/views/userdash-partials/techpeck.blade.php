{{-- resources/views/userdash-partials/techpeck.blade.php --}}
{{-- Premium Tech Pack Builder — Pure CSS Shell --}}
{{-- Included inside products.blade.php as SCREEN 4 of the products panel --}}
{{--
    Each of the 6 builder steps now lives in its own partial + JS file:
      views:   resources/views/techpeck-partials/step-1.blade.php ... step-6.blade.php
      scripts: resources/js/step-1.js ... step-6.js   (window.TPStep1 ... window.TPStep6)

    All flow-control logic (intake form, opening/closing the builder,
    tab switching, save) lives in resources/js/techpeck.js — it is
    NOT inline in this file anymore.
--}}

<div id="techpack-screen" style="display:none;">

    {{-- ═══════════════════════════════════════
        SUB-SCREEN A: INTAKE FORM (shown first)
    ═══════════════════════════════════════ --}}
    <div id="tp-intake-screen" class="techpack-page">

        <div class="tp-intake-header">
            <button class="tp-back-btn" id="tp-intake-back-btn">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="15 18 9 12 15 6"/></svg>
            </button>
            <div>
                <h2 class="tp-intake-title" id="tp-intake-title">Build From Scratch</h2>
                <p class="tp-intake-subtitle">Fill in your product details and upload your design file.</p>
            </div>
        </div>

        <form id="tp-intake-form">
            @csrf
            <input type="hidden" name="source_type" id="tpf-source-type" value="scratch">
            <input type="hidden" name="collection_id" id="tpf-collection-id" value="">
            <input type="hidden" name="selected_variant" id="tpf-selected-variant" value="">

            <div style="display:flex;flex-direction:column;gap:20px;max-width:100%;">

                <div>
                    <label class="form-label">Product Name <span style="color:#ef4444;">*</span></label>
                    <input type="text" name="name" id="tpf-name" class="form-input" placeholder="e.g. Classic Tee" required>
                </div>

                <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
                    <div>
                        <label class="form-label">Product Type <span style="color:#ef4444;">*</span></label>
                        <select name="product_type" id="tpf-type" class="form-input" required>
                            <option value="">Select product type…</option>
                            <option value="T-Shirt">Crew Neck Tee</option>
                            <option value="Polo">Polo</option>
                            <option value="V Neck">V Neck</option>
                            <option value="Drop Shoulder">Drop Shoulder</option>
                            <option value="Longsleeve shirt">Longsleeve shirt</option>
                            <option value="Sweatshirt">Sweatshirt</option>
                            <option value="Hoodie">Hoodie</option>
                            <option value="Zip hoodie">Zip hoodie</option>
                            <option value="Tank top">Tank top</option>
                            <option value="Sweat shorts">Sweat shorts</option>
                            <option value="Sweat pants">Sweat pants</option>
                            <option value="Joggers">Joggers</option>
                            <option value="Other">Other</option>
                        </select>
                    </div>

                    <div>
                        <label class="form-label">Quantity <span style="color:#ef4444;">*</span></label>
                        <input
                            type="number"
                            name="quantity"
                            id="tpf-quantity"
                            class="form-input"
                            min="50"
                            value="50"
                            placeholder="Minimum 50"
                            required>
                    </div>
                </div>

                <div>
                    <label class="form-label">Collection</label>
                    <select name="collection_id" id="tpf-collection" class="form-input">
                        <option value="">No collection</option>
                        @foreach($allCollectionsForSelect as $col)
                            <option value="{{ $col->id }}">{{ $col->name }}</option>
                        @endforeach
                    </select>
                </div>

                {{-- ═══════════════════════════════════════
                    PRODUCT VARIANT SELECTOR
                    Shows when a product type is selected
                ═══════════════════════════════════════ --}}
                <div id="tp-variant-selector" style="display:none; margin-top:4px;">
                    <label class="form-label">Select Style <span style="color:#ef4444;">*</span></label>
                    <div class="tp-variant-grid" id="tp-variant-grid">
                        {{-- Variants injected by JS based on product type --}}
                    </div>
                    <input type="hidden" name="product_variant" id="tpf-variant" value="" required>
                    <div class="tp-form-error" id="tp-variant-error" style="display:none;">Please select a style.</div>
                </div>

                <div>
                    <label class="form-label">Description <span style="font-size:11px;color:var(--text-light);">(optional)</span></label>
                    <textarea name="description" id="tpf-description" class="form-input" rows="3" placeholder="Add any notes or description…" style="resize:vertical;"></textarea>
                </div>

            </div>

            <div class="tp-footer-actions">
                <button type="button" class="btn-outline" id="tp-intake-cancel-btn">Cancel</button>
                <button type="submit" class="btn-primary" id="tp-intake-save-btn">Next</button>
            </div>
        </form>
    </div>{{-- /tp-intake-screen --}}


    {{-- ═══════════════════════════════════════
        SUB-SCREEN B: TECH PACK BUILDER (shown after intake)
    ═══════════════════════════════════════ --}}
    <div id="tp-builder-screen" class="techpack-page" style="display:none;">

        {{-- Screen title --}}
        <div class="tp-screen-title-row">
            <h2 class="tp-screen-title">Build From Scratch</h2>
        </div>

        {{-- ═══════════════════════════════════════
            HEADER
        ═══════════════════════════════════════ --}}
        <div class="tp-header">
            <button class="tp-back-btn" id="tp-builder-back-btn">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="15 18 9 12 15 6"/></svg>
            </button>

            <div class="tp-product-card">
                {{-- Hidden original thumb for parent JS compatibility --}}
                <div class="tp-product-thumb" id="tp-product-thumb" style="display:none !important;">
                    <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="#a78bfa" stroke-width="1.5"><path d="M12 20h9"/><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4L16.5 3.5z"/></svg>
                </div>

                {{-- Front & Back images + enhanced info --}}
                <div class="tp-premium-images">
                    <div class="tp-img-front" id="tp-img-front">
                        <img src="" alt="Front" id="tp-product-img-front" onerror="this.style.display='none';this.parentElement.classList.add('tp-img-placeholder')">
                        <div class="tp-img-label">Front</div>
                    </div>
                    <div class="tp-img-back" id="tp-img-back">
                        <img src="" alt="Back" id="tp-product-img-back" onerror="this.style.display='none';this.parentElement.classList.add('tp-img-placeholder')">
                        <div class="tp-img-label">Back</div>
                    </div>
                </div>

                <div class="tp-product-info">
                    <div class="tp-info-top">
                        <div class="tp-info-main">
                            <h2 id="tp-product-name">New Product</h2>
                            <span class="tp-status-badge badge-draft" id="tp-status-badge">✎ Draft</span>
                        </div>
                        <p class="tp-product-desc" id="tp-product-desc">Product description will appear here once details are added.</p>
                    </div>

                    <div class="tp-product-meta">
                        <span id="tp-product-type">—</span>
                        <span class="tp-dot">•</span>
                        <span id="tp-product-variant">—</span>
                        <span class="tp-dot">•</span>
                        <span id="tp-product-collection">No collection</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- ═══════════════════════════════════════
            PROGRESS BAR
        ═══════════════════════════════════════ --}}
        <div class="tp-progress-wrap">
            <div class="tp-progress-track">
                <div class="tp-progress-fill" id="tp-progress-fill"></div>
            </div>
            <div class="tp-progress-pct" id="tp-progress-pct">0%</div>
        </div>

        {{-- ═══════════════════════════════════════
            TABS
        ═══════════════════════════════════════ --}}
        <div class="tp-tabs" id="tp-tabs">
            <button class="tp-tab active" data-tab="bom" data-tab-index="0">
                <span class="tp-tab-num">1</span> Fabric
            </button>
            <button class="tp-tab" data-tab="measurements" data-tab-index="1">
                <span class="tp-tab-num">2</span> Size Chart
            </button>
            <button class="tp-tab" data-tab="washes" data-tab-index="2">
                <span class="tp-tab-num">3</span> Trims and Accessories
            </button>
            <button class="tp-tab" data-tab="garment-construction" data-tab-index="3">
                <span class="tp-tab-num">4</span> Washes & Construction
            </button>
            <button class="tp-tab" data-tab="construction" data-tab-index="4">
                <span class="tp-tab-num">5</span> Embelishtment 
            </button>
            <button class="tp-tab" data-tab="embellishments" data-tab-index="5">
                <span class="tp-tab-num">6</span> Labels
            </button>
            <button class="tp-tab" data-tab="labels" data-tab-index="6">
                <span class="tp-tab-num">7</span> Pack of material
            </button>
        </div>

        {{-- ═══════════════════════════════════════
            PANELS — each step is its own partial file.
        ═══════════════════════════════════════ --}}
        <div class="tp-panels">
            @include('techpeck-partials.step-1')
            @include('techpeck-partials.step-2')
            @include('techpeck-partials.step-3')
            @include('techpeck-partials.step-7')
            @include('techpeck-partials.step-4')
            @include('techpeck-partials.step-5')
            @include('techpeck-partials.step-6')
        </div>

        {{-- Footer actions --}}
        <div class="tp-footer-actions">
            <button class="btn-outline" id="tp-cancel-btn">Cancel</button>

            <div class="tp-footer-stepper">
                <button class="btn-outline" id="tp-prev-btn">← Previous</button>
                <button class="btn-primary" id="tp-next-btn">Next →</button>
            </div>

            <button class="btn-primary" id="tp-save-btn">Save</button>
        </div>

    </div>{{-- /tp-builder-screen --}}

</div>{{-- /techpack-screen --}}


@vite([
    'resources/js/step-1.js',
    'resources/js/step-2.js',
    'resources/js/step-3.js',
    'resources/js/step-4.js',
    'resources/js/step-5.js',
    'resources/js/step-6.js',
    'resources/js/step-7.js',
    'resources/js/techpeck.js',
    'resources/js/techpack-persistence.js',
])


<style>
/* ═══════════════════════════════════════════════════════
   PREMIUM TECH PACK — Pure CSS Override
   ═══════════════════════════════════════════════════════ */

.techpack-page {
    max-width: 100%;
    margin: 0 auto;
    padding: 20px 0 40px;
    font-family: 'poppins', sans-serif;
}

/* ── Upgraded Modern Form Controls & UI ── */
.form-label {
    font-size: 13px;
    font-weight: 600;
    color: var(--text-primary, #1f2937);
    margin-bottom: 8px;
    display: inline-block;
    letter-spacing: -0.1px;
}

.form-input {
    width: 100%;
    padding: 12px 16px;
    border: 1px solid var(--border, #e5e7eb);
    border-radius: 12px;
    background: #f9fafb;
    font-size: 14px;
    font-family: 'poppins', sans-serif;
    color: var(--text-primary, #111827);
    transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1);
    box-sizing: border-box;
    box-shadow: 0 1px 2px rgba(0, 0, 0, 0.02);
}

.form-input::placeholder {
    color: var(--text-light, #9ca3af);
}

.form-input:hover {
    background: #ffffff;
    border-color: #d1d5db;
}

.form-input:focus {
    outline: none;
    background: #ffffff;
    border-color: var(--purple-main, #7c3aed);
    box-shadow: 0 0 0 4px rgba(124, 58, 237, 0.15);
}

select.form-input {
    appearance: none;
    -webkit-appearance: none;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' viewBox='0 0 24 24' fill='none' stroke='%236b7280' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'/%3E%3C/svg%3E");
    background-repeat: no-repeat;
    background-position: right 14px center;
    padding-right: 40px;
    cursor: pointer;
}

select.form-input:focus {
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' viewBox='0 0 24 24' fill='none' stroke='%237c3aed' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'/%3E%3C/svg%3E");
    background-repeat: no-repeat;
    background-position: right 14px center;
}
/* ── Table (Measurements / Size Chart) ── */
.tp-table-wrap {
    overflow-x: auto;
    border-radius: 12px;
    border: 1px solid var(--border);
}
.tp-table {
    width: 100%;
    border-collapse: collapse;
    font-size: 13px;
}
.tp-table thead {
    background: var(--bg);
}
.tp-table th {
    text-align: left;
    font-size: 10px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 1px;
    color: var(--text-secondary);
    padding: 12px 14px;
    border-bottom: 1px solid var(--border);
    white-space: nowrap;
}
.tp-table td {
    padding: 12px 14px;
    border-bottom: 1px solid var(--border);
    color: var(--text-primary);
    font-weight: 500;
}
.tp-table tbody tr {
    transition: background 0.2s;
}
.tp-table tbody tr:hover {
    background: rgba(124, 58, 237, 0.03);
}
.tp-table tbody tr:last-child td {
    border-bottom: none;
}

/* ── Developer Notes & Empty States ── */
.tp-dev-note {
    margin-top: 14px;
    font-size: 12px;
    color: var(--text-light, #9ca3af);
    background: var(--bg);
    border-radius: 8px;
    padding: 10px 14px;
    display: flex;
    align-items: center;
    gap: 8px;
    border: 1px dashed var(--border);
}
.tp-dev-note::before {
    content: '';
    width: 16px;
    height: 16px;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' viewBox='0 0 24 24' fill='none' stroke='%23a78bfa' stroke-width='2'%3E%3Ccircle cx='12' cy='12' r='10'/%3E%3Cpath d='M12 16v-4'/%3E%3Cpath d='M12 8h.01'/%3E%3C/svg%3E");
    background-repeat: no-repeat;
    background-position: center;
    flex-shrink: 0;
}

.tp-empty-dev {
    text-align: center;
    padding: 50px 20px;
}
.tp-empty-icon {
    width: 64px;
    height: 64px;
    border-radius: 16px;
    background: rgba(124, 58, 237, 0.08);
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 16px;
    position: relative;
    overflow: hidden;
}
.tp-empty-icon::before {
    content: '';
    width: 24px;
    height: 24px;
    border-radius: 50%;
    background: linear-gradient(135deg, var(--purple-main), #a78bfa);
    box-shadow: 0 0 20px rgba(124, 58, 237, 0.3);
    animation: tpPlanetPulse 3s ease-in-out infinite;
}
.tp-empty-icon::after {
    content: '';
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background: #a78bfa;
    position: absolute;
    animation: tpOrbit 4s linear infinite;
    box-shadow: 0 0 8px rgba(167, 139, 250, 0.5);
}
@keyframes tpPlanetPulse {
    0%, 100% { transform: scale(1); }
    50% { transform: scale(1.15); }
}
@keyframes tpOrbit {
    0% { top: 8px; right: 8px; }
    25% { top: 8px; right: 48px; }
    50% { top: 48px; right: 48px; }
    75% { top: 48px; right: 8px; }
    100% { top: 8px; right: 8px; }
}

.tp-empty-dev h4 {
    font-size: 15px;
    font-weight: 700;
    margin-bottom: 6px;
    color: var(--text-primary);
}
.tp-empty-dev p {
    font-size: 13px;
    color: var(--text-secondary);
    margin: 0;
}
/* ── Intake screen ── */
.tp-intake-header {
    display: flex;
    align-items: center;
    gap: 20px;
    margin-bottom: 28px;
}
.tp-intake-title {
    font-size: 26px;
    font-weight: 700;
    margin-bottom: 8px;
}
.tp-intake-subtitle {
    font-size: 13px;
    color: var(--text-secondary);
}

/* ── Screen title (builder screen) ── */
.tp-screen-title-row {
    margin-bottom: 18px;
}
.tp-screen-title {
    font-size: 22px;
    font-weight: 700;
}

/* ── Header ── */
.tp-header {
    display: flex;
    align-items: center;
    gap: 20px;
    margin-bottom: 28px;
}

.tp-back-btn {
    width: 46px;
    height: 46px;
    border-radius: 50%;
    background: var(--card);
    border: 1px solid var(--border);
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--text-secondary);
    cursor: pointer;
    flex-shrink: 0;
    transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
}
.tp-back-btn:hover {
    background: var(--purple-main);
    color: #fff;
    border-color: var(--purple-main);
    transform: translateX(-3px);
    box-shadow: 0 8px 24px rgba(124, 58, 237, 0.35);
}

.tp-product-card {
    flex: 1;
    display: flex;
    align-items: center;
    gap: 20px;
    background: #fff;
    border: 1px solid var(--border);
    border-radius: 16px;
    padding: 20px 24px;
    position: relative;
    overflow: hidden;
    backdrop-filter: blur(20px);
    box-shadow:
        0 1px 0 rgba(255,255,255,0.03) inset,
        0 10px 20px rgba(0,0,0,0.3);
}
.tp-product-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 1px;
    background: linear-gradient(90deg, transparent, var(--purple-main), transparent);
    opacity: 0.4;
}

/* Product Images */
.tp-premium-images {
    display: flex;
    gap: 12px;
    flex-shrink: 0;
}
.tp-img-front,
.tp-img-back {
    width: 270px;
    height: auto;
    border-radius: 12px;
    background: #fff;
    border: 1px solid var(--border);
    overflow: hidden;
    position: relative;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
}
.tp-img-front:hover,
.tp-img-back:hover {
    border-color: rgba(124, 58, 237, 0.3);
    transform: translateY(-2px);
    box-shadow: 0 12px 32px rgba(0,0,0,0.4);
}
.tp-img-front img,
.tp-img-back img {
    width: 100%;
    height: 250px;
    object-fit: contain;
}
.tp-img-placeholder::after {
    content: '';
    width: 28px;
    height: 28px;
    border: 2px dashed var(--text-light);
    border-radius: 6px;
}
.tp-img-label {
    position: absolute;
    bottom: 6px;
    left: 50%;
    transform: translateX(-50%);
    font-size: 9px;
    font-weight: 700;
    color: var(--text-light);
    background: rgba(0,0,0,0.6);
    padding: 2px 8px;
    border-radius: 20px;
    letter-spacing: 0.5px;
    text-transform: uppercase;
}

/* Product Info */
.tp-product-info {
    flex: 1;
    min-width: 0;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
}

.tp-info-top {
    margin-bottom: 14px;
}

.tp-info-main {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 16px;
    margin-bottom: 8px;
}
.tp-info-main h2 {
    font-size: 26px;
    font-weight: 700;
    margin-bottom: 0;
    letter-spacing: -0.2px;
    line-height: 1.2;
}

.tp-status-badge {
    font-size: 11px;
    font-weight: 700;
    padding: 5px 14px;
    border-radius: 20px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    flex-shrink: 0;
    border: 1px solid transparent;
}
.badge-draft {
    background: rgba(251, 191, 36, 0.1);
    color: #fbbf24;
    border-color: rgba(251, 191, 36, 0.2);
}

.tp-product-desc {
    font-size: 13px;
    color: var(--text-secondary);
    line-height: 1.6;
    margin: 0;
    max-width: 480px;
}

.tp-product-meta {
    font-size: 13px;
    color: var(--text-secondary);
    display: flex;
    gap: 8px;
    align-items: center;
    background: var(--bg);
    border: 1px solid var(--border);
    border-radius: 12px;
    padding: 10px 16px;
    width: fit-content;
    margin-top: 0;
}

/* ── Progress Bar ── */
.tp-progress-wrap {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-bottom: 0;
    padding: 0 4px;
}
.tp-progress-track {
    flex: 1;
    height: 4px;
    border-radius: 6px;
    background: var(--bg);
    overflow: hidden;
    position: relative;
}
.tp-progress-fill {
    height: 100%;
    background: linear-gradient(90deg, var(--purple-main), #a78bfa);
    border-radius: 6px;
    width: 0%;
    transition: width 0.6s cubic-bezier(0.16, 1, 0.3, 1);
    box-shadow: 0 0 12px rgba(124, 58, 237, 0.35);
}
.tp-progress-pct {
    font-size: 12px;
    font-weight: 700;
    color: var(--purple-main);
    width: 40px;
    text-align: right;
}

/* ── Tabs (Stepper) ── */
.tp-tabs {
    font-family: 'poppins', sans-serif;
    display: flex;
    flex-wrap: nowrap;
    gap: 0;
    margin-bottom: 22px;
    border-bottom: 1px solid var(--border);
    padding-bottom: 0;
    padding-top: 16px;
    position: relative;
}

.tp-tab {
    font-family: 'poppins', sans-serif;
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 8px;
    padding: 12px 8px 16px;
    border-radius: 0;
    border: none;
    background: transparent;
    cursor: pointer;
    font-size: 15px;
    font-weight: 600;
    color: var(--text-secondary);
    transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
    flex: 1;
    position: relative;
    border-bottom: 2px solid transparent;
    margin-bottom: -1px;
}

.tp-tab-num {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background: var(--bg);
    color: var(--text-secondary);
    font-size: 16px;
    font-weight: 700;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
    border: 2px solid var(--border);
    position: relative;
}

/* Tab States */
.tp-tab.completed .tp-tab-num {
    background: #5B2FD4;
    border-color: #5B2FD4;
    color: #fff;
    box-shadow: 0 0 16px rgba(34, 197, 94, 0.3);
}
.tp-tab.completed .tp-tab-num::after {
    content: '✓';
    position: absolute;
    font-size: 14px;
    font-weight: 800;
}
.tp-tab.completed .tp-tab-num {
    font-size: 0;
}

.tp-tab.active {
    color: var(--purple-main);
    background: transparent;
    border-bottom-color: var(--purple-main);
}
.tp-tab.active .tp-tab-num {
    background: var(--purple-main);
    border-color: var(--purple-main);
    color: #fff;
    box-shadow: 0 0 20px rgba(124, 58, 237, 0.35), 0 0 40px rgba(124, 58, 237, 0.15);
    transform: scale(1.1);
}

.tp-tab:not(.active):not(.completed):hover {
    color: var(--text-primary);
}
.tp-tab:not(.active):not(.completed):hover .tp-tab-num {
    border-color: rgba(124, 58, 237, 0.3);
    background: rgba(124, 58, 237, 0.08);
}

/* ── Panels ── */
.tp-panels {
    position: relative;
}

.tp-panel {
    display: none;
    background: var(--card);
    border: 1px solid var(--border);
    border-radius: 16px;
    padding: 24px;
    position: relative;
    overflow: hidden;
    backdrop-filter: blur(20px);
}
.tp-panel.active {
    display: block;
    animation: tpPanelEnter 0.5s cubic-bezier(0.16, 1, 0.3, 1) forwards;
}

@keyframes tpPanelEnter {
    from { opacity: 0; transform: translateY(16px) scale(0.98); }
    to { opacity: 1; transform: translateY(0) scale(1); }
}

.tp-panel::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 1px;
    background: linear-gradient(90deg, transparent, var(--purple-main), transparent);
    opacity: 0.3;
}

.tp-panel-head {
    margin-bottom: 18px;
    display: flex;
    align-items: center;
    gap: 14px;
}
.tp-panel-head::before {
    content: '';
    width: 40px;
    height: 40px;
    border-radius: 12px;
    background: rgba(124, 58, 237, 0.08);
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='20' height='20' viewBox='0 0 24 24' fill='none' stroke='%23a78bfa' stroke-width='1.8'%3E%3Ccircle cx='13.5' cy='6.5' r='.5'/%3E%3Ccircle cx='17.5' cy='10.5' r='.5'/%3E%3Ccircle cx='8.5' cy='7.5' r='.5'/%3E%3Ccircle cx='6.5' cy='12.5' r='.5'/%3E%3Cpath d='M12 2C6.5 2 2 6.5 2 12s4.5 10 10 10c.926 0 1.648-.746 1.648-1.688 0-.437-.18-.835-.437-1.125-.29-.289-.438-.652-.438-1.125a1.64 1.64 0 0 1 1.668-1.668h1.996c3.051 0 5.555-2.503 5.555-5.554C21.965 6.012 17.461 2 12 2z'/%3E%3C/svg%3E");
    background-repeat: no-repeat;
    background-position: center;
}
.tp-panel[data-panel="measurements"] .tp-panel-head::before {
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='20' height='20' viewBox='0 0 24 24' fill='none' stroke='%23a78bfa' stroke-width='1.8'%3E%3Cpath d='M2 12h20'/%3E%3Cpath d='M2 12l5-5'/%3E%3Cpath d='M2 12l5 5'/%3E%3Cpath d='M22 12l-5-5'/%3E%3Cpath d='M22 12l-5 5'/%3E%3C/svg%3E");
}
.tp-panel[data-panel="washes"] .tp-panel-head::before {
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='20' height='20' viewBox='0 0 24 24' fill='none' stroke='%23a78bfa' stroke-width='1.8'%3E%3Cpath d='M12 2.69l5.66 5.66a8 8 0 1 1-11.31 0z'/%3E%3C/svg%3E");
}
.tp-panel[data-panel="construction"] .tp-panel-head::before {
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='20' height='20' viewBox='0 0 24 24' fill='none' stroke='%23a78bfa' stroke-width='1.8'%3E%3Cpath d='M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z'/%3E%3C/svg%3E");
}
.tp-panel[data-panel="garment-construction"] .tp-panel-head::before {
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='20' height='20' viewBox='0 0 24 24' fill='none' stroke='%23a78bfa' stroke-width='1.8'%3E%3Cpath d='M4 20l4-1 10.5-10.5a2.121 2.121 0 0 0-3-3L5 16l-1 4z'/%3E%3Cpath d='M13.5 6.5l3 3'/%3E%3Ccircle cx='7' cy='17' r='.6' fill='%23a78bfa'/%3E%3C/svg%3E");
}
.tp-panel[data-panel="embellishments"] .tp-panel-head::before {
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='20' height='20' viewBox='0 0 24 24' fill='none' stroke='%23a78bfa' stroke-width='1.8'%3E%3Cpath d='M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z'/%3E%3C/svg%3E");
}
.tp-panel[data-panel="labels"] .tp-panel-head::before {
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='20' height='20' viewBox='0 0 24 24' fill='none' stroke='%23a78bfa' stroke-width='1.8'%3E%3Cpath d='M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z'/%3E%3Cline x1='7' y1='7' x2='7.01' y2='7'/%3E%3C/svg%3E");
}

.tp-panel-head h3 {
    font-size: 17px;
    font-weight: 700;
    margin-bottom: 4px;
}
.tp-panel-head p {
    font-size: 13px;
    color: var(--text-secondary);
    margin: 0;
}

/* ── Step 1: Fabric rows ── */
.tp-fabric-toolbar {
    display: flex;
    justify-content: flex-end;
    margin-bottom: 16px;
}

.tp-fabric-rows {
    display: flex;
    flex-direction: column;
    gap: 16px;
    margin-bottom: 20px;
}

.tp-fabric-row {
    border: 1px solid var(--border);
    border-radius: 14px;
    padding: 18px;
    background: var(--bg);
    position: relative;
}

.tp-fabric-row-grid {
    display: grid;
    grid-template-columns: 1.3fr 1.3fr 0.8fr 1.3fr 1.1fr 36px;
    gap: 14px;
    align-items: end;
}

.tp-fabric-row-actions {
    display: flex;
    justify-content: center;
}

.tp-row-delete {
    width: 36px;
    height: 36px;
    border-radius: 10px;
    border: 1px solid var(--border);
    background: #fff;
    color: var(--text-light);
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1);
    flex-shrink: 0;
}
.tp-row-delete:hover {
    border-color: #ef4444;
    color: #ef4444;
    background: rgba(239, 68, 68, 0.06);
}

/* Color trigger button */
.tp-color-trigger {
    width: 100%;
    display: flex !important;
    align-items: center;
    gap: 8px;
    padding: 9px 12px;
    border-radius: 10px;
    border: 1px solid var(--border);
    background: #fff;
    color: var(--text-secondary);
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1);
}
.tp-color-trigger:hover {
    border-color: var(--purple-main);
}
.tp-color-trigger--filled {
    color: var(--text-primary);
    justify-content: flex-start;
}
.tp-color-trigger-dot {
    width: 18px;
    height: 18px;
    border-radius: 50%;
    border: 1px solid rgba(0,0,0,0.08);
    flex-shrink: 0;
}
.tp-color-trigger-dot--empty {
    border: 1.5px dashed var(--text-light);
    background: transparent;
}
.tp-color-trigger-clear {
    margin-left: auto;
    color: var(--text-light);
    font-weight: 700;
    padding: 0 2px;
    transition: color 0.2s;
}
.tp-color-trigger-clear:hover {
    color: #ef4444;
}

.tp-color-trigger-label {
    flex: 1;
    min-width: 0;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
    text-align: left;
}

/* Color palette panel */
.tp-color-palette {
    margin-top: 16px;
    padding-top: 16px;
    border-top: 1px dashed var(--border);
    animation: tpPanelEnter 0.35s cubic-bezier(0.16, 1, 0.3, 1) forwards;
}
.tp-color-palette-head {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 12px;
}
.tp-color-palette-head h5 {
    font-size: 13px;
    font-weight: 700;
    color: var(--text-primary);
    margin: 0;
}
.tp-palette-close {
    width: 26px;
    height: 26px;
    border-radius: 50%;
    border: 1px solid var(--border);
    background: #fff;
    color: var(--text-light);
    cursor: pointer;
    font-size: 12px;
    line-height: 1;
}
.tp-palette-close:hover {
    color: #ef4444;
    border-color: #ef4444;
}
.tp-color-palette-section {
    margin-bottom: 14px;
}
.tp-color-palette-section:last-child {
    margin-bottom: 0;
}
.tp-palette-label {
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    color: var(--text-light);
    margin: 0 0 10px;
}
.tp-tcx-swatch-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(28px, 1fr));
    gap: 8px;
    max-width: 100%;
}
.tp-tcx-swatch {
    width: 28px;
    height: 28px;
    border-radius: 50%;
    border: 1px solid rgba(0,0,0,0.08);
    cursor: pointer;
    transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1);
    padding: 0;
    position: relative;
}
.tp-tcx-swatch:hover {
    transform: scale(1.18);
    box-shadow: 0 4px 12px rgba(0,0,0,0.2);
    z-index: 2;
}
.tp-tcx-swatch.selected {
    box-shadow: 0 0 0 2px #fff, 0 0 0 4px var(--purple-main);
    transform: scale(1.1);
}
.tp-tcx-swatch:hover::after {
    content: attr(title);
    position: absolute;
    bottom: calc(100% + 6px);
    left: 50%;
    transform: translateX(-50%);
    background: var(--card);
    border: 1px solid var(--border);
    border-radius: 6px;
    padding: 4px 8px;
    font-size: 10px;
    font-weight: 600;
    white-space: nowrap;
    z-index: 10;
    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    pointer-events: none;
}
.tp-color-palette-custom {
    padding-top: 4px;
}

.tp-inline-input-row {
    display: flex;
    gap: 12px;
    align-items: center;
    max-width: 420px;
}
.tp-inline-input-row .form-input {
    flex: 1;
}
.tp-add-btn {
    white-space: nowrap;
    flex-shrink: 0;
}

.tp-custom-material-toggle {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 8px;
    margin: 4px 0 4px;
    text-align: center;
}
.tp-custom-material-note {
    margin: 0;
    font-size: 12px;
    line-height: 1.5;
    color: #6b7280;
}
.btn-custom-request {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 12px 26px;
    border-radius: 999px;
    border: 1.5px dashed var(--purple-main);
    background: rgba(124, 58, 237, 0.05);
    color: var(--purple-main);
    font-weight: 700;
    font-size: 13px;
    cursor: pointer;
    transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
}
.btn-custom-request:disabled,
.btn-custom-request:disabled:hover {
    opacity: .5;
    cursor: not-allowed;
    background: transparent;
    color: var(--purple-main);
    border-style: dashed;
    box-shadow: none;
}
.btn-custom-request:not(:disabled):hover {
    background: var(--purple-main);
    color: #fff;
    border-style: solid;
    box-shadow: 0 8px 24px rgba(124, 58, 237, 0.3);
}

.tp-custom-material-box {
    margin-top: 18px;
    border: 1px solid rgba(124, 58, 237, 0.25);
    border-radius: 16px;
    padding: 22px;
    background: rgba(124, 58, 237, 0.03);
    animation: tpPanelEnter 0.4s cubic-bezier(0.16, 1, 0.3, 1) forwards;
}
.tp-fabric-row--draft {
    border: none;
    background: transparent;
    padding: 0;
}
.tp-form-error {
    font-size: 12px;
    color: #ef4444;
    margin-top: 10px;
    font-weight: 600;
}

/* ── Per-field validation (Step 1) ──────────────────────────────────────
   The banner at the top of the step says how many fields are missing; this
   is what says WHICH one. Rendered by step-1.js under each control. */
.tp-field-error {
    font-size: 11.5px;
    line-height: 1.4;
    color: #ef4444;
    font-weight: 600;
    margin: 6px 0 0;
}

.tp-field-invalid .form-input,
.tp-field-invalid .tp-color-trigger {
    border-color: #ef4444;
    background: #fef2f2;
}

.tp-field-invalid .form-input:focus,
.tp-field-invalid .tp-color-trigger:focus {
    border-color: #ef4444;
    box-shadow: 0 0 0 3px rgba(239, 68, 68, .12);
}

.tp-fabric-row-grid select.form-input {
    appearance: auto;
    -webkit-appearance: menulist;
    background-image: none;
    padding-right: 8px;
}

/* Footer */
.tp-footer-actions {
    display: flex;
    justify-content: space-between;
    margin-top: 22px;
    gap:20px;
}
.tp-footer-actions button:disabled {
    opacity: 0.4;
    cursor: not-allowed;
}

.tp-footer-stepper {
    display: flex;
    align-items: center;
    gap: 12px;
}

#tp-builder-screen #tp-cancel-btn,
#tp-builder-screen #tp-save-btn {
    display: none;
}
#tp-builder-screen .tp-footer-actions {
    justify-content: center;
}

.btn-outline {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 10px 20px;
    border-radius: 999px;
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
    border: 1.5px solid var(--purple-main);
    background: var(--card);
    color: var(--purple-main);
}
.btn-outline:hover:not(:disabled) {
    background: var(--purple-pale, rgba(124,58,237,0.08));
    transform: translateX(-2px);
}

.btn-primary {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 10px 24px;
    border-radius: 999px;
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
    border: none;
    background: linear-gradient(135deg, var(--purple-main), #8b5cf6);
    color: #fff;
    box-shadow: 0 4px 16px rgba(124, 58, 237, 0.3);
}
.btn-primary:hover:not(:disabled) {
    transform: translateX(2px);
    box-shadow: 0 8px 28px rgba(124, 58, 237, 0.35);
}

/* ═══════════════════════════════════════════════════════
   PRODUCT VARIANT SELECTOR STYLES — V2
   ═══════════════════════════════════════════════════════ */

.tp-variant-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
    gap: 16px;
    margin-top: 8px;
}

.tp-variant-card {
    position: relative;
    border: 2px solid var(--border);
    border-radius: 16px;
    padding: 10px 0px;
    background: var(--card);
    cursor: pointer;
    transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
    text-align: center;
}

.tp-variant-card:hover {
    border-color: rgba(124, 58, 237, 0.4);
    transform: translateY(-3px);
    box-shadow: 0 12px 28px rgba(0,0,0,0.1);
}

.tp-variant-card.selected {
    border-color: var(--purple-main);
    background: #fff;
    box-shadow: 0 0 0 3px rgba(124, 58, 237, 0.12), 0 8px 24px rgba(124, 58, 237, 0.1);
}

.tp-variant-card.selected::after {
    content: '';
    position: absolute;
    top: 10px;
    right: 10px;
    width: 22px;
    height: 22px;
    border-radius: 50%;
    background: var(--purple-main);
    color: #fff;
    font-size: 11px;
    font-weight: 800;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 2px 8px rgba(124, 58, 237, 0.3);
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%23ffffff' stroke-width='3' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='20 6 9 17 4 12'/%3E%3C/svg%3E");
    background-repeat: no-repeat;
    background-position: center;
    background-size: 12px;
}

.tp-variant-img-wrap {
    width: 100%;
    border-radius: 12px;
    overflow: hidden;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 12px;
    transition: all 0.3s ease;
}

.tp-variant-card:hover .tp-variant-img-wrap {
    border-color: rgba(124, 58, 237, 0.2);
}

.tp-variant-card.selected .tp-variant-img-wrap {
    border-color: rgba(124, 58, 237, 0.3);
}

.tp-variant-img-wrap img {
    width: 100%;
    height: 250px;
    object-fit: contain;
    padding: 8px;
}

.tp-variant-name {
    font-size: 14px;
    font-weight: 700;
    color: var(--text-primary);
    margin: 0;
    letter-spacing: -0.2px;
}

/* ── Responsive ── */
@media (max-width: 900px) {
    .tp-product-card {
        flex-direction: column;
        align-items: flex-start;
    }
    .tp-premium-images {
        justify-content: flex-start;
    }
    .tp-tabs {
        overflow-x: auto;
        flex-wrap: nowrap;
    }
    .tp-tab {
        flex-shrink: 0;
        min-width: 100px;
    }
    .tp-fabric-row-grid {
        grid-template-columns: 1fr 1fr;
    }
    .tp-fabric-row-actions {
        grid-column: 1 / -1;
        justify-content: flex-end;
    }
    .tp-variant-grid {
        grid-template-columns: repeat(3, 1fr);
    }
}

@media (max-width: 640px) {
    .tp-tab {
        min-width: 60px;
        padding: 10px 4px 12px;
        font-size: 8px;
    }

    .tp-editor-upload {
        width: 100%;
        max-width: fit-content;
        margin: 0;
        box-sizing: border-box;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        text-align: center;
    }

    #tp-editor-stage {
    line-height: 0;
    position: relative;
    right: 7rem;
}

.tp-panel-head {
    margin-bottom: 18px;
    display: flex;
    align-items: flex-start;
    flex-direction: column;
}

.tp-lbl-step {
    font-size: 8px !important;
}

.tp-lbl-stepper {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 0 0px 18px;
}

    .tp-tab-num {
        width: 28px;
        height: 28px;
        font-size: 11px;
    }
    .tp-info-main {
        flex-direction: column;
        gap: 8px;
    }
    .tp-info-main h2 {
        font-size: 18px;
    }
    .tp-img-front,
    .tp-img-back {
        width: 80px;
        height: 100px;
    }
    .tp-fabric-row-grid {
        grid-template-columns: 1fr;
    }
    .tp-inline-input-row {
        max-width: 100%;
        flex-wrap: wrap;
    }
    .tp-variant-grid {
        grid-template-columns: repeat(2, 1fr);
        gap: 12px;
    }
    .tp-variant-card {
        padding: 12px 12px 10px;
    }
}

.tp-tab.tp-locked {
    opacity: 0.45;
    cursor: not-allowed;
    pointer-events: none;
}
 
.tp-unsaved-overlay {
    display: none;
    position: fixed;
    inset: 0;
    background: rgba(15, 15, 20, 0.5);
    align-items: center;
    justify-content: center;
    z-index: 3000;
    padding: 20px;
}
.tp-unsaved-modal {
    background: #fff;
    border-radius: 16px;
    max-width: 420px;
    width: 100%;
    padding: 24px;
    box-shadow: 0 20px 60px rgba(0,0,0,0.3);
}
.tp-unsaved-text {
    margin: 0 0 20px;
    font-size: 14px;
    color: var(--text-primary, #1a1a1a);
    line-height: 1.5;
}
.tp-unsaved-actions {
    display: flex;
    justify-content: flex-end;
    gap: 10px;
}

.form-input:disabled {
    opacity: 0.65;
    cursor: not-allowed;
    background: #f3f4f6;
}

.tp-variant-card.tp-locked {
    opacity: 0.55;
    cursor: not-allowed;
    pointer-events: none;
}
.tp-variant-card.tp-locked:hover {
    transform: none;
    box-shadow: none;
}
</style>