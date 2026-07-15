{{-- resources/views/userdash-partials/techpeck.blade.php --}}
{{-- Premium Tech Pack Builder — Pure CSS Shell --}}
{{-- Included inside products.blade.php as SCREEN 4 of the products panel --}}
{{-- Step 1 (Fabric) now lives in its own partial + JS file:
     views:  resources/views/techpeck-partials/step-1.blade.php
     script: resources/js/step-1.js  (window.TPStep1)
--}}

<div id="techpack-screen" style="display:none;">

    {{-- ═══════════════════════════════════════
       SUB-SCREEN A: INTAKE FORM (shown first)
    ═══════════════════════════════════════ --}}
    <div id="tp-intake-screen" class="techpack-page">

        <div class="tp-intake-header">
            <button class="tp-back-btn" onclick="cancelTechPackIntake()">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="15 18 9 12 15 6"/></svg>
            </button>
            <div>
                <h2 class="tp-intake-title" id="tp-intake-title">Build From Scratch</h2>
                <p class="tp-intake-subtitle">Fill in your product details and upload your design file.</p>
            </div>
        </div>

        <form id="tp-intake-form" onsubmit="submitTechPackIntake(event)">
            @csrf
            <input type="hidden" name="source_type" id="tpf-source-type" value="scratch">
            <input type="hidden" name="collection_id" id="tpf-collection-id" value="">

            <div style="display:flex;flex-direction:column;gap:16px;max-width:100%;">

                <div>
                    <label class="form-label">Product Name <span style="color:#ef4444;">*</span></label>
                    <input type="text" name="name" id="tpf-name" class="form-input" placeholder="e.g. Classic Tee" required>
                </div>

                <div style="display:grid;grid-template-columns:1fr 1fr;gap:14px;">
                    <div>
                        <label class="form-label">Product Category <span style="color:#ef4444;">*</span></label>
                        <select name="product_category" id="tpf-category" class="form-input" required onchange="handleCategoryChange()">
                            <option value="">Select category…</option>
                            <option value="Tops">Tops</option>
                            <option value="Bottoms">Bottoms</option>
                            <option value="Kids" disabled>Kids (Coming Soon)</option>
                        </select>
                    </div>

                    <div>
                        <label class="form-label">Product Type <span style="color:#ef4444;">*</span></label>
                        <select name="product_type" id="tpf-type" class="form-input" required disabled>
                            <option value="">Select category first…</option>
                            <option value="T-Shirt" data-cat="Tops">T-Shirt</option>
                            <option value="Longsleeve shirt" data-cat="Tops">Longsleeve shirt</option>
                            <option value="Hoodie" data-cat="Tops">Hoodie</option>
                            <option value="Polo" data-cat="Tops">Polo</option>
                            <option value="Henly" data-cat="Tops">Henly</option>
                            <option value="Zip hoodie" data-cat="Tops">Zip hoodie</option>
                            <option value="Crew neck" data-cat="Tops">Crew neck</option>
                            <option value="Tank top" data-cat="Tops">Tank top</option>
                            <option value="Tube top" data-cat="Tops">Tube top</option>
                            <option value="Track suit" data-cat="Bottoms">Track suit</option>
                            <option value="Sweat shorts" data-cat="Bottoms">Sweat shorts</option>
                            <option value="Sweat pants" data-cat="Bottoms">Sweat pants</option>
                            <option value="Other" data-cat="Tops">Other</option>
                            <option value="Other" data-cat="Bottoms">Other</option>
                        </select>
                    </div>
                </div>

                <div style="display:grid;grid-template-columns:1fr 1fr;gap:14px;">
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

                    <div>
                        <label class="form-label">Gender <span style="color:#ef4444;">*</span></label>
                        <select name="gender" id="tpf-gender" class="form-input" required>
                            <option value="">Select…</option>
                            <option value="Men">Men</option>
                            <option value="Women">Women</option>
                            <option value="Unisex">Unisex</option>
                            <option value="Kids">Kids</option>
                        </select>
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

                <div>
                    <label class="form-label">Description <span style="font-size:11px;color:var(--text-light);">(optional)</span></label>
                    <textarea name="description" id="tpf-description" class="form-input" rows="3" placeholder="Add any notes or description…" style="resize:vertical;"></textarea>
                </div>

            </div>

            <div class="tp-footer-actions">
                <button type="button" class="btn-outline" onclick="cancelTechPackIntake()">Cancel</button>
                <button type="submit" class="btn-primary">Save</button>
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
           HEADER (Original structure preserved exactly)
        ═══════════════════════════════════════ --}}
        <div class="tp-header">
            <button class="tp-back-btn" onclick="closeTechPack()">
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
                        <span id="tp-product-category">—</span>
                        <span class="tp-dot">•</span>
                        <span id="tp-product-type">—</span>
                        <span class="tp-dot">•</span>
                        <span id="tp-product-gender">—</span>
                        <span class="tp-dot">•</span>
                        <span id="tp-product-collection">No collection</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- ═══════════════════════════════════════
           PROGRESS BAR (Original IDs preserved)
        ═══════════════════════════════════════ --}}
        <div class="tp-progress-wrap">
            <div class="tp-progress-track">
                <div class="tp-progress-fill" id="tp-progress-fill"></div>
            </div>
            <div class="tp-progress-pct" id="tp-progress-pct">0%</div>
        </div>

        {{-- ═══════════════════════════════════════
           TABS (Original structure preserved exactly)
        ═══════════════════════════════════════ --}}
        <div class="tp-tabs" id="tp-tabs">
            <button class="tp-tab active" data-tab="bom" onclick="switchTab('bom')">
                <span class="tp-tab-num">1</span> Fabric
            </button>
            <button class="tp-tab" data-tab="measurements" onclick="switchTab('measurements')">
                <span class="tp-tab-num">2</span> Size Chart
            </button>
            <button class="tp-tab" data-tab="washes" onclick="switchTab('washes')">
                <span class="tp-tab-num">3</span> Trims
            </button>
            <button class="tp-tab" data-tab="construction" onclick="switchTab('construction')">
                <span class="tp-tab-num">4</span> Embelishtment 
            </button>
            <button class="tp-tab" data-tab="embellishments" onclick="switchTab('embellishments')">
                <span class="tp-tab-num">5</span> Labels
            </button>
            <button class="tp-tab" data-tab="labels" onclick="switchTab('labels')">
                <span class="tp-tab-num">6</span> Pack of material
            </button>
        </div>

        {{-- ═══════════════════════════════════════
           PANELS
        ═══════════════════════════════════════ --}}
        <div class="tp-panels">

            {{-- STEP 1 — Fabric (own partial + own JS file) --}}
            @include('techpeck-partials.step-1')

            <div class="tp-panel" data-panel="measurements">
                <div class="tp-panel-head">
                    <h3>Measurements</h3>
                    <p>Point-of-measure spec by size, in centimeters.</p>
                </div>
                <div class="tp-empty-dev">
                    <div class="tp-empty-icon">
                        <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="var(--purple-main)" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M12 8v4l3 3"/></svg>
                    </div>
                    <h4>In development</h4>
                    <p>This section is being built and will be available soon.</p>
                </div>
            </div>

            <div class="tp-panel" data-panel="washes">
                <div class="tp-panel-head">
                    <h3>Washes &amp; Finishes</h3>
                    <p>Define wash type, finish treatment, and hand-feel specs for this product.</p>
                </div>
                <div class="tp-empty-dev">
                    <div class="tp-empty-icon">
                        <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="var(--purple-main)" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M12 8v4l3 3"/></svg>
                    </div>
                    <h4>In development</h4>
                    <p>This section is being built and will be available soon.</p>
                </div>
            </div>

            <div class="tp-panel" data-panel="construction">
                <div class="tp-panel-head">
                    <h3>Construction</h3>
                    <p>Seam types, stitch counts, and construction callouts will live here.</p>
                </div>
                <div class="tp-empty-dev">
                    <div class="tp-empty-icon">
                        <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="var(--purple-main)" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M12 8v4l3 3"/></svg>
                    </div>
                    <h4>In development</h4>
                    <p>This section is being built and will be available soon.</p>
                </div>
            </div>

            <div class="tp-panel" data-panel="embellishments">
                <div class="tp-panel-head">
                    <h3>Embellishments</h3>
                    <p>Print, embroidery, and applique placement details go here.</p>
                </div>
                <div class="tp-empty-dev">
                    <div class="tp-empty-icon">
                        <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="var(--purple-main)" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M12 8v4l3 3"/></svg>
                    </div>
                    <h4>In development</h4>
                    <p>This section is being built and will be available soon.</p>
                </div>
            </div>

            <div class="tp-panel" data-panel="labels">
                <div class="tp-panel-head">
                    <h3>Labels</h3>
                    <p>Main label, care label, and hangtag artwork placement go here.</p>
                </div>
                <div class="tp-empty-dev">
                    <div class="tp-empty-icon">
                        <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="var(--purple-main)" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M12 8v4l3 3"/></svg>
                    </div>
                    <h4>In development</h4>
                    <p>This section is being built and will be available soon.</p>
                </div>
            </div>

        </div>

        {{-- Footer: Cancel / Save (replaces old stepper Back/Next) --}}
        <div class="tp-footer-actions">
            <button class="btn-outline" id="tp-cancel-btn" onclick="cancelTechPack()">Cancel</button>
            <button class="btn-primary" id="tp-save-btn" onclick="saveTechPack()">Save</button>
        </div>

    </div>{{-- /tp-builder-screen --}}

</div>{{-- /techpack-screen --}}


{{-- Step 1 logic. resources/js/step-1.js is a Vite entry point (see
     vite.config.js note below) — it must load BEFORE the inline
     script that follows, since submitTechPackIntake() and
     saveTechPack() call into window.TPStep1. --}}
@vite(['resources/js/step-1.js'])

<script>
// ═══════════════════════════════════════════════════════
// TECH PACK FLOW CONTROL
// intake form  →  builder screen
// ═══════════════════════════════════════════════════════

// Holds whatever data the intake form collected, so the builder
// screen (and eventual save) has access to it.
window._tpIntakeData = null;

/**
 * Called whenever the Product Category select changes.
 * Filters the Product Type <option>s so only the ones belonging
 * to the selected category (data-cat attribute) are visible/selectable,
 * resets the current type selection, and enables/disables the field.
 */
function handleCategoryChange() {
    const categorySelect = document.getElementById('tpf-category');
    const typeSelect      = document.getElementById('tpf-type');
    const category         = categorySelect.value;

    // reset the type select back to its placeholder first
    typeSelect.value = '';

    const options = typeSelect.querySelectorAll('option');

    if (!category) {
        // no category chosen yet — hide everything except the placeholder
        options.forEach(opt => {
            if (opt.hasAttribute('data-cat')) {
                opt.hidden = true;
                opt.disabled = true;
            }
        });
        typeSelect.querySelector('option[value=""]').textContent = 'Select category first…';
        typeSelect.disabled = true;
        return;
    }

    typeSelect.disabled = false;
    typeSelect.querySelector('option[value=""]').textContent = 'Select type…';

    options.forEach(opt => {
        if (!opt.hasAttribute('data-cat')) return; // leave the placeholder alone
        const matches = opt.getAttribute('data-cat') === category;
        opt.hidden = !matches;
        opt.disabled = !matches;
    });
}

/**
 * Call this to OPEN the tech pack flow from products.blade.php,
 * e.g. instead of directly calling showProductForm('scratch').
 * Optionally pass a collectionId to preselect it.
 */
function openTechPackFlow(collectionId) {
    document.getElementById('new-product-screen').style.display = 'none';
    document.getElementById('product-form-screen').style.display = 'none';
    document.getElementById('products-main-screen').style.display = 'none';

    document.getElementById('techpack-screen').style.display = 'block';
    document.getElementById('tp-intake-screen').style.display = 'block';
    document.getElementById('tp-builder-screen').style.display = 'none';

    // reset intake form
    document.getElementById('tp-intake-form').reset();
    if (collectionId) {
        document.getElementById('tpf-collection').value = collectionId;
    }

    // reset category → product type filter state
    handleCategoryChange();
}

/** Cancel from the intake form — go back to products list */
function cancelTechPackIntake() {
    document.getElementById('techpack-screen').style.display = 'none';
    document.getElementById('products-main-screen').style.display = 'block';
}

/** Submit intake form → populate builder header → show builder screen */
function submitTechPackIntake(event) {
    event.preventDefault();

    const name        = document.getElementById('tpf-name').value.trim();
    const category     = document.getElementById('tpf-category').value;
    const type         = document.getElementById('tpf-type').value;
    const quantity     = document.getElementById('tpf-quantity').value;
    const gender       = document.getElementById('tpf-gender').value;
    const collectionId = document.getElementById('tpf-collection').value;
    const collectionText = collectionId
        ? document.getElementById('tpf-collection').selectedOptions[0].text
        : 'No collection';
    const description  = document.getElementById('tpf-description').value.trim();

    // stash for later save
    window._tpIntakeData = { name, category, type, quantity, gender, collection_id: collectionId, description };

    // populate the builder header
    document.getElementById('tp-product-name').textContent = name || 'New Product';
    document.getElementById('tp-product-category').textContent = category || '—';
    document.getElementById('tp-product-type').textContent = type || '—';
    document.getElementById('tp-product-gender').textContent = gender || '—';
    document.getElementById('tp-product-collection').textContent = collectionText;
    document.getElementById('tp-product-desc').textContent =
        description || 'Product description will appear here once details are added.';

    // switch sub-screens
    document.getElementById('tp-intake-screen').style.display = 'none';
    document.getElementById('tp-builder-screen').style.display = 'block';

    // fresh state for Step 1 every time we enter the builder
    if (window.TPStep1) window.TPStep1.reset();
}

/** Cancel from the builder screen — go back to products list */
function cancelTechPack() {
    document.getElementById('techpack-screen').style.display = 'none';
    document.getElementById('products-main-screen').style.display = 'block';
}

/**
 * Save the full tech pack (intake data + whatever each step's panel
 * collected). Wire this to your real endpoint — placeholder below
 * just logs and returns to the list.
 */
function saveTechPack() {
    const payload = {
        ...window._tpIntakeData,
        fabrics: window.TPStep1 ? window.TPStep1.getPayload() : [],
        // TODO: gather measurements / washes / construction /
        // embellishments / labels data from their panels here, the
        // same way Step 1 exposes TPStep1.getPayload().
    };

    console.log('Saving tech pack:', payload);

    // Example AJAX call — adjust the URL/CSRF token handling to match
    // your existing submitProductForm()/submitEditProduct() pattern.
    /*
    fetch('/products/store-scratch', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value
        },
        body: JSON.stringify(payload)
    })
    .then(res => res.json())
    .then(data => {
        document.getElementById('techpack-screen').style.display = 'none';
        document.getElementById('products-main-screen').style.display = 'block';
        // TODO: refresh collections-container / product-grid with new product
    })
    .catch(err => console.error('Save failed', err));
    */

    document.getElementById('techpack-screen').style.display = 'none';
    document.getElementById('products-main-screen').style.display = 'block';
}

/** Kept for backward compatibility if closeTechPack() is called elsewhere */
function closeTechPack() {
    cancelTechPack();
}

/** Tab switching for the stepper (unchanged from the original file) */
function switchTab(tabName) {
    document.querySelectorAll('.tp-tab').forEach(tab => {
        tab.classList.toggle('active', tab.getAttribute('data-tab') === tabName);
    });
    document.querySelectorAll('.tp-panel').forEach(panel => {
        panel.classList.toggle('active', panel.getAttribute('data-panel') === tabName);
    });
}

// Initialize the type-select filtered/disabled state on first load
document.addEventListener('DOMContentLoaded', handleCategoryChange);
</script>


<style>
/* ═══════════════════════════════════════════════════════
   PREMIUM TECH PACK — Pure CSS Override
   All original classes preserved.
   ═══════════════════════════════════════════════════════ */

.techpack-page {
    max-width: 100%;
    margin: 0 auto;
    padding: 20px 0 40px;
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
    width: 140px;
    height: 180px;
    border-radius: 12px;
    background: var(--bg);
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
    height: 100%;
    object-fit: cover;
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

/* Color trigger button (replaces old select) */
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

/* Color trigger button label truncation */
.tp-color-trigger-label {
    flex: 1;
    min-width: 0;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
    text-align: left;
}

/* Color palette panel (opens below the row) */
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

/* Custom Material trigger + box (reuses the request-pill pattern) */
.tp-custom-material-toggle {
    display: flex;
    justify-content: center;
    margin: 4px 0 4px;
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
.btn-custom-request:hover {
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

/* GSM & Composition select styling (same as other selects) */
.tp-fabric-row-grid select.form-input {
    appearance: auto;
    -webkit-appearance: menulist;
    background-image: none;
    padding-right: 8px;
}

/* Table (kept for any future panels that need it) */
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

/* Empty State */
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
}

@media (max-width: 640px) {
    .tp-tab {
        min-width: 60px;
        padding: 10px 4px 12px;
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
}
</style>