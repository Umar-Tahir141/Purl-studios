{{-- resources/views/userdash-partials/techpeck.blade.php --}}
{{-- Premium Tech Pack Builder — Pure CSS Redesign (Zero JS conflicts) --}}
{{-- Included inside products.blade.php as SCREEN 4 of the products panel --}}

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
                        <label class="form-label">Product Type <span style="color:#ef4444;">*</span></label>
                        <select name="product_type" id="tpf-type" class="form-input" required>
                            <option value="">Select type…</option>
                            <option value="T-Shirt">T-Shirt</option>
                            <option value="Longsleeve shirt">Longsleeve shirt</option>
                            <option value="Hoodie">Hoodie</option>
                            <option value="Polo">Polo</option>
                            <option value="Henly">Henly</option>
                            <option value="Zip hoodie">Zip hoodie</option>
                            <option value="Crew neck">Crew neck</option>
                            <option value="Tank top">Tank top</option>
                            <option value="Tube top">Tube top</option>
                            <option value="Track suit">Track suit</option>
                            <option value="Sweat shorts">Sweat shorts</option>
                            <option value="Sweat pants">Sweat pants</option>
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

                <div style="display:grid;grid-template-columns:1fr 1fr;gap:14px;">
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
                    <div>
                        <label class="form-label">Collection</label>
                        <select name="collection_id" id="tpf-collection" class="form-input">
                            <option value="">No collection</option>
                            @foreach($allCollectionsForSelect as $col)
                                <option value="{{ $col->id }}">{{ $col->name }}</option>
                            @endforeach
                        </select>
                    </div>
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
           PANELS (Original structure preserved exactly)
        ═══════════════════════════════════════ --}}
        <div class="tp-panels">

            {{-- ═══════════════════════════════════════
               PANEL 1 — COLOR SELECTION (fully rebuilt)
            ═══════════════════════════════════════ --}}
            <div class="tp-panel active" data-panel="bom">
                <div class="tp-panel-head">
                    <h3>Color Selection</h3>
                    <p>Choose the colors for this product. Pick from our standard palette, enter a TCX code, or use the color picker — you can combine all three.</p>
                </div>

                {{-- Method 1: Standard palette --}}
                <div class="tp-color-section">
                    <div class="tp-color-section-head">
                        <h4><span class="tp-step-chip">1</span> Standard Color Palette</h4>
                        <p>Hover a swatch for a closer look, click it to add it to your selection.</p>
                    </div>
                    <div class="tp-color-pills" id="tp-color-pills"></div>
                </div>

                {{-- Method 2: TCX code --}}
                <div class="tp-color-section">
                    <div class="tp-color-section-head">
                        <h4><span class="tp-step-chip">2</span> Custom TCX Color Code</h4>
                        <p class="tp-hint-line">If you want, you can give us a custom TCX color code for better accuracy and transparency.</p>
                    </div>
                    <div class="tp-inline-input-row">
                        <input type="text" id="tp-tcx-input" class="form-input" placeholder="e.g. TCX 19-4052">
                        <button type="button" class="btn-outline tp-add-btn" onclick="addTcxColor()">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                            Add Color
                        </button>
                    </div>
                </div>

                {{-- Method 3: Color picker --}}
                <div class="tp-color-section">
                    <div class="tp-color-section-head">
                        <h4><span class="tp-step-chip">3</span> Pick a Custom Color</h4>
                        <p>Not seeing the exact shade you need? Pick any color directly and we'll match it to the closest reference.</p>
                    </div>
                    <div class="tp-inline-input-row">
                        <input type="color" id="tp-color-picker" class="tp-color-picker-input" value="#7c3aed">
                        <button type="button" class="btn-outline tp-add-btn" onclick="addPickerColor()">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                            Add Selected Color
                        </button>
                    </div>
                </div>

                {{-- Selected colors summary --}}
                <div class="tp-color-section" id="tp-selected-colors-wrap" style="display:none;">
                    <div class="tp-color-section-head">
                        <h4>Selected Colors</h4>
                        <p>These will be saved with this tech pack. Click the ✕ on a chip to remove it.</p>
                    </div>
                    <div class="tp-selected-colors" id="tp-selected-colors"></div>
                </div>

                {{-- Comments --}}
                <div class="tp-color-section">
                    <div class="tp-color-section-head">
                        <h4>Comments</h4>
                        <p>Add any extra notes about your color choices — matching references, priority colors, etc.</p>
                    </div>
                    <textarea id="tp-color-comments" class="form-input" rows="3" placeholder="Add any additional notes about colors, placement, or special requirements…"></textarea>
                </div>

                {{-- Custom Material Request trigger --}}
                <div class="tp-custom-request-toggle">
                    <button type="button" class="btn-custom-request" id="tp-custom-request-btn" onclick="toggleCustomMaterialRequest()">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                        New Custom Material Request
                    </button>
                </div>

                {{-- Custom Material Request box (hidden until toggled) --}}
                <div class="tp-custom-request-box" id="tp-custom-request-box" style="display:none;">
                    <div class="tp-panel-head" style="margin-bottom:16px;">
                        <h3 style="font-size:15px;">Custom Material Request</h3>
                        <p>Need a color or material outside our standard palette? Describe exactly what you're after and our team will source it.</p>
                    </div>

                    <div>
                        <label class="form-label">Details <span style="color:#ef4444;">*</span></label>
                        <textarea id="tp-custom-details" class="form-input" rows="3" placeholder="Show us more details about the thing you want…"></textarea>
                    </div>

                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:14px;margin-top:14px;">
                        <div>
                            <label class="form-label">TCX Color Code <span style="font-size:11px;color:var(--text-light);">(optional)</span></label>
                            <input type="text" id="tp-custom-tcx" class="form-input" placeholder="e.g. TCX 19-4052">
                        </div>
                        <div>
                            <label class="form-label">Placement <span style="color:#ef4444;">*</span></label>
                            <select id="tp-custom-placement" class="form-input">
                                <option value="">Select where this applies…</option>
                                <option value="Body / Main Fabric">Body / Main Fabric</option>
                                <option value="Sleeves">Sleeves</option>
                                <option value="Collar">Collar</option>
                                <option value="Cuffs">Cuffs</option>
                                <option value="Collar & Cuffs">Collar &amp; Cuffs</option>
                                <option value="Lining">Lining</option>
                                <option value="Binding">Binding</option>
                                <option value="Others">Others</option>
                            </select>
                        </div>
                    </div>

                    <p class="tp-form-error" id="tp-custom-request-error" style="display:none;">Please add the details and choose a placement before submitting.</p>

                    <div class="tp-footer-actions" style="margin-top:18px;">
                        <button type="button" class="btn-outline" onclick="cancelCustomMaterialRequest()">Cancel</button>
                        <button type="button" class="btn-primary" onclick="submitCustomMaterialRequest()">Submit Request</button>
                    </div>
                </div>

                {{-- Submitted custom requests list --}}
                <div class="tp-color-section" id="tp-custom-requests-wrap" style="display:none;">
                    <div class="tp-color-section-head">
                        <h4>Custom Material Requests</h4>
                        <p>Requests you've submitted for this product.</p>
                    </div>
                    <div class="tp-custom-requests-list" id="tp-custom-requests-list"></div>
                </div>
            </div>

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


<script>
// ═══════════════════════════════════════════════════════
// TECH PACK FLOW CONTROL
// intake form  →  builder screen
// ═══════════════════════════════════════════════════════

// Holds whatever data the intake form collected, so the builder
// screen (and eventual save) has access to it.
window._tpIntakeData = null;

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
    const type         = document.getElementById('tpf-type').value;
    const quantity     = document.getElementById('tpf-quantity').value;
    const gender       = document.getElementById('tpf-gender').value;
    const collectionId = document.getElementById('tpf-collection').value;
    const collectionText = collectionId
        ? document.getElementById('tpf-collection').selectedOptions[0].text
        : 'No collection';
    const description  = document.getElementById('tpf-description').value.trim();

    // stash for later save
    window._tpIntakeData = { name, type, quantity, gender, collection_id: collectionId, description };

    // populate the builder header
    document.getElementById('tp-product-name').textContent = name || 'New Product';
    document.getElementById('tp-product-type').textContent = type || '—';
    document.getElementById('tp-product-gender').textContent = gender || '—';
    document.getElementById('tp-product-collection').textContent = collectionText;
    document.getElementById('tp-product-desc').textContent =
        description || 'Product description will appear here once details are added.';

    // switch sub-screens
    document.getElementById('tp-intake-screen').style.display = 'none';
    document.getElementById('tp-builder-screen').style.display = 'block';

    // fresh state for the color step every time we enter the builder
    resetTechPackColorState();
}

/** Cancel from the builder screen — go back to products list */
function cancelTechPack() {
    document.getElementById('techpack-screen').style.display = 'none';
    document.getElementById('products-main-screen').style.display = 'block';
}

/**
 * Save the full tech pack (intake data + whatever BOM / measurements /
 * etc. fields you collect from the panels). Wire this to your real
 * endpoint — placeholder below just logs and returns to the list.
 */
function saveTechPack() {
    const payload = {
        ...window._tpIntakeData,
        colors: window._tpSelectedColors,
        color_comments: document.getElementById('tp-color-comments')
            ? document.getElementById('tp-color-comments').value.trim()
            : '',
        custom_material_requests: window._tpCustomRequests,
        // TODO: gather measurements / washes / construction /
        // embellishments / labels data from the panels here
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


// ═══════════════════════════════════════════════════════
// STEP 1 — COLOR SELECTION
// Standard palette + TCX code + color picker + comments
// + "New Custom Material Request" mini-flow
// ═══════════════════════════════════════════════════════

/**
 * Standard swatch palette. `hex` values here are visual placeholders —
 * swap them for your real TCX → hex mapping (or load this array from
 * the backend) once that reference table exists.
 */
const TP_BASIC_COLORS = [
    { id: 'white', label: 'White', hex: '#FFFFFF' },
    { id: '107', label: '107', hex: '#FDF6E3' },
    { id: '53',  label: '53',  hex: '#F0E0D6' },
    { id: '32',  label: '32',  hex: '#E8C4A0' },
    { id: '42',  label: '42',  hex: '#D4C9A8' },
    { id: '43',  label: '43',  hex: '#B5A876' },
    { id: '59',  label: '59',  hex: '#8B8C5A' },
    { id: '97',  label: '97',  hex: '#A69C8C' },
    { id: '34',  label: '34',  hex: '#B08D57' },

    { id: '118', label: '118', hex: '#7A5C3E' },
    { id: '95',  label: '95',  hex: '#5C3D28' },
    { id: '105', label: '105', hex: '#8C7B6B' },
    { id: '82',  label: '82',  hex: '#9B9B9B' },
    { id: '83',  label: '83',  hex: '#5A5A5A' },
    { id: '62',  label: '62',  hex: '#333333' },
    { id: '40',  label: '40',  hex: '#1A1A1A' },
    { id: '54',  label: '54',  hex: '#F5F0C8' },
    { id: '23',  label: '23',  hex: '#F7F3B8' },

    { id: '91',  label: '91',  hex: '#EAEFA8' },
    { id: '77',  label: '77',  hex: '#F0DE3C' },
    { id: '115', label: '115', hex: '#D6E23C' },
    { id: '103', label: '103', hex: '#BFC155' },
    { id: '21',  label: '21',  hex: '#C8DFAE' },
    { id: '58',  label: '58',  hex: '#C3DBB0' },
    { id: '92',  label: '92',  hex: '#C9E0C0' },
    { id: '84',  label: '84',  hex: '#B9D9AF' },
    { id: '93',  label: '93',  hex: '#4F8F5C' },

    { id: '50',  label: '50',  hex: '#3B6B4A' },
    { id: '104', label: '104', hex: '#1F5A44' },
    { id: '16',  label: '16',  hex: '#1FA05A' },
    { id: '49',  label: '49',  hex: '#1D9E76' },
    { id: '12',  label: '12',  hex: '#C7E8DE' },
    { id: '14',  label: '14',  hex: '#3FADA0' },
    { id: '67',  label: '67',  hex: '#2E8E8A' },
    { id: '13',  label: '13',  hex: '#1B5C61' },
    { id: '51',  label: '51',  hex: '#1A2A22' },

    { id: '63',  label: '63',  hex: '#14161A' },
    { id: '113', label: '113', hex: '#1B2A4A' },
    { id: '36',  label: '36',  hex: '#16213E' },
    { id: '45',  label: '45',  hex: '#E0B054' },
    { id: '101', label: '101', hex: '#F6D93D' },
    { id: '80',  label: '80',  hex: '#E58C2E' },
    { id: '96',  label: '96',  hex: '#F5E6A8' },
    { id: '31',  label: '31',  hex: '#F3B584' },
    { id: '72',  label: '72',  hex: '#E0511F' },

    { id: '46',  label: '46',  hex: '#E97B5C' },
    { id: '44',  label: '44',  hex: '#C99B8E' },
    { id: '78',  label: '78',  hex: '#F2D3C8' },
    { id: '111', label: '111', hex: '#F5DAD3' },
    { id: '74',  label: '74',  hex: '#B5504A' },
    { id: '112', label: '112', hex: '#942D2C' },
    { id: '75',  label: '75',  hex: '#DA3E63' },
    { id: '56',  label: '56',  hex: '#E13F6C' },
    { id: '60',  label: '60',  hex: '#D91E1E' },

    { id: '47',  label: '47',  hex: '#7A3B33' },
    { id: '99',  label: '99',  hex: '#7E1F1F' },
    { id: '85',  label: '85',  hex: '#5A1E24' },
    { id: '48',  label: '48',  hex: '#3C2620' },
    { id: '81',  label: '81',  hex: '#8A5A38' },
    { id: '33',  label: '33',  hex: '#6B4A2E' },
    { id: '94',  label: '94',  hex: '#6E4423' },
    { id: '100', label: '100', hex: '#241612' },
    { id: '3',   label: '3',   hex: '#F7D9DE' },

    { id: '52',  label: '52',  hex: '#E9A9BC' },
    { id: '88',  label: '88',  hex: '#E38CAA' },
    { id: '114', label: '114', hex: '#D6597F' },
    { id: '87',  label: '87',  hex: '#E2D6EC' },
    { id: '57',  label: '57',  hex: '#C8AEDD' },
    { id: '89',  label: '89',  hex: '#9A6FB0' },
    { id: '71',  label: '71',  hex: '#7E5A9E' },
    { id: '6',   label: '6',   hex: '#9FA0D6' },
    { id: '90',  label: '90',  hex: '#6E6784' },

    { id: '64',  label: '64',  hex: '#4C6FB8' },
    { id: '119', label: '119', hex: '#1E4FA0' },
    { id: '68',  label: '68',  hex: '#C4E8DE' },
    { id: '8',   label: '8',   hex: '#C7D3ED' },
    { id: '66',  label: '66',  hex: '#5AABE8' },
    { id: '65',  label: '65',  hex: '#6BB8EC' },
    { id: '55',  label: '55',  hex: '#7C93A0' },
    { id: '86',  label: '86',  hex: '#6C8F92' },
    { id: '102', label: '102', hex: '#2C4A6E' },

    { id: '9',   label: '9',   hex: '#1A2FE0' },
    { id: '35',  label: '35',  hex: '#14192E' },
    { id: '121', label: '121', hex: '#F2D9DA' },
    { id: '122', label: '122', hex: '#111111' },
    { id: '123', label: '123', hex: '#3A3A3A' },
    { id: '124', label: '124', hex: '#D8D8DC' },
    { id: '125', label: '125', hex: '#A79FA6' },
    { id: 'black', label: 'Black', hex: '#000000' },
];

// Live state for the currently open tech pack
window._tpSelectedColors = [];   // [{ key, type, label, hex }]
window._tpCustomRequests = [];   // [{ details, tcx, placement }]

/** Reset color-step state (call whenever a fresh tech pack is opened) */
function resetTechPackColorState() {
    window._tpSelectedColors = [];
    window._tpCustomRequests = [];

    const comments = document.getElementById('tp-color-comments');
    if (comments) comments.value = '';

    const tcxInput = document.getElementById('tp-tcx-input');
    if (tcxInput) tcxInput.value = '';

    const picker = document.getElementById('tp-color-picker');
    if (picker) picker.value = '#7c3aed';

    const box = document.getElementById('tp-custom-request-box');
    if (box) box.style.display = 'none';

    renderColorPills();
    renderSelectedColors();
    renderCustomRequests();
}

/** Render the standard palette as hoverable / clickable pills */
function renderColorPills() {
    const wrap = document.getElementById('tp-color-pills');
    if (!wrap) return;

    wrap.innerHTML = TP_BASIC_COLORS.map(c => {
        const isWhite = c.hex.toUpperCase() === '#FFFFFF';
        return `
            <button type="button"
                class="tp-color-pill"
                data-color-id="${c.id}"
                onclick="toggleBasicColor('${c.id}')"
                title="${c.label}">
                <span class="tp-color-zoom" style="background:${c.hex};${isWhite ? 'border-color:var(--border);' : ''}"></span>
                <span class="tp-color-swatch" style="background:${c.hex};${isWhite ? 'border-color:var(--border);' : ''}"></span>
                ${c.label}
            </button>
        `;
    }).join('');
}

/** Toggle a standard palette color on/off */
function toggleBasicColor(id) {
    const swatch = TP_BASIC_COLORS.find(c => c.id === id);
    if (!swatch) return;

    const key = 'basic:' + id;
    const existingIndex = window._tpSelectedColors.findIndex(c => c.key === key);

    if (existingIndex > -1) {
        window._tpSelectedColors.splice(existingIndex, 1);
    } else {
        window._tpSelectedColors.push({
            key,
            type: 'basic',
            label: swatch.label,
            hex: swatch.hex,
        });
    }

    renderColorPills();
    syncPillSelectedState();
    renderSelectedColors();
}

/** Keep the pill `.selected` styling in sync with state after a re-render */
function syncPillSelectedState() {
    document.querySelectorAll('.tp-color-pill').forEach(pill => {
        const id = pill.getAttribute('data-color-id');
        const key = 'basic:' + id;
        const isSelected = window._tpSelectedColors.some(c => c.key === key);
        pill.classList.toggle('selected', isSelected);
    });
}

/** Add a color from the TCX code input */
function addTcxColor() {
    const input = document.getElementById('tp-tcx-input');
    const value = input.value.trim();

    if (!value) {
        input.focus();
        return;
    }

    window._tpSelectedColors.push({
        key: 'tcx:' + Date.now(),
        type: 'tcx',
        label: 'TCX ' + value.replace(/^TCX\s*/i, ''),
        hex: null, // no visual swatch available for a raw TCX code yet
    });

    input.value = '';
    renderSelectedColors();
}

/** Add the color currently selected in the native color picker */
function addPickerColor() {
    const picker = document.getElementById('tp-color-picker');
    const hex = picker.value;

    window._tpSelectedColors.push({
        key: 'picker:' + Date.now(),
        type: 'picker',
        label: hex.toUpperCase(),
        hex,
    });

    renderSelectedColors();
}

/** Remove a selected color chip by its key */
function removeSelectedColor(key) {
    window._tpSelectedColors = window._tpSelectedColors.filter(c => c.key !== key);
    renderColorPills();
    syncPillSelectedState();
    renderSelectedColors();
}

/** Render the "Selected Colors" chip list */
function renderSelectedColors() {
    const section = document.getElementById('tp-selected-colors-wrap');
    const list = document.getElementById('tp-selected-colors');
    if (!section || !list) return;

    if (window._tpSelectedColors.length === 0) {
        section.style.display = 'none';
        list.innerHTML = '';
        return;
    }

    section.style.display = 'block';
    list.innerHTML = window._tpSelectedColors.map(c => `
        <span class="tp-selected-chip">
            <span class="tp-color-swatch" style="background:${c.hex || 'var(--bg)'};${!c.hex ? 'border:1px dashed var(--text-light);' : ''}"></span>
            ${c.label}
            <span class="tp-chip-remove" onclick="removeSelectedColor('${c.key}')" title="Remove">✕</span>
        </span>
    `).join('');
}


// ── Custom Material Request mini-flow ──────────────────

function toggleCustomMaterialRequest() {
    const box = document.getElementById('tp-custom-request-box');
    const isOpen = box.style.display !== 'none';
    box.style.display = isOpen ? 'none' : 'block';
    if (!isOpen) {
        document.getElementById('tp-custom-details').focus();
    }
}

function cancelCustomMaterialRequest() {
    document.getElementById('tp-custom-details').value = '';
    document.getElementById('tp-custom-tcx').value = '';
    document.getElementById('tp-custom-placement').value = '';
    document.getElementById('tp-custom-request-error').style.display = 'none';
    document.getElementById('tp-custom-request-box').style.display = 'none';
}

function submitCustomMaterialRequest() {
    const details   = document.getElementById('tp-custom-details').value.trim();
    const tcx       = document.getElementById('tp-custom-tcx').value.trim();
    const placement = document.getElementById('tp-custom-placement').value;
    const errorEl   = document.getElementById('tp-custom-request-error');

    if (!details || !placement) {
        errorEl.style.display = 'block';
        return;
    }
    errorEl.style.display = 'none';

    window._tpCustomRequests.push({ details, tcx, placement });

    // TODO: fire an AJAX request here to persist the custom material
    // request on the backend as soon as that endpoint exists, e.g.
    // fetch('/tech-pack/custom-material-request', { method:'POST', body: JSON.stringify({details, tcx, placement}) })

    document.getElementById('tp-custom-details').value = '';
    document.getElementById('tp-custom-tcx').value = '';
    document.getElementById('tp-custom-placement').value = '';
    document.getElementById('tp-custom-request-box').style.display = 'none';

    renderCustomRequests();
}

function renderCustomRequests() {
    const wrap = document.getElementById('tp-custom-requests-wrap');
    const list = document.getElementById('tp-custom-requests-list');
    if (!wrap || !list) return;

    if (window._tpCustomRequests.length === 0) {
        wrap.style.display = 'none';
        list.innerHTML = '';
        return;
    }

    wrap.style.display = 'block';
    list.innerHTML = window._tpCustomRequests.map((r, i) => `
        <div class="tp-custom-request-item">
            <div class="tp-custom-request-item-top">
                <span class="tp-placement-badge">${r.placement}</span>
                ${r.tcx ? `<span class="tp-tcx-badge">TCX ${r.tcx.replace(/^TCX\s*/i, '')}</span>` : ''}
                <span class="tp-chip-remove" onclick="removeCustomRequest(${i})" title="Remove">✕</span>
            </div>
            <p>${r.details}</p>
        </div>
    `).join('');
}

function removeCustomRequest(index) {
    window._tpCustomRequests.splice(index, 1);
    renderCustomRequests();
}

// Build the palette as soon as the script loads so it's ready
// whenever the tech pack screen is first shown.
document.addEventListener('DOMContentLoaded', renderColorPills);
</script>


<style>
/* ═══════════════════════════════════════════════════════
   PREMIUM TECH PACK — Pure CSS Override
   All original classes preserved. No JavaScript added.
   Parent products.blade.php JS controls everything.
   ═══════════════════════════════════════════════════════ */

.techpack-page {
    max-width: 1200px;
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
    align-items: flex-start;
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

/* ── Color Selection (Step 1) ── */
.tp-color-section {
    margin-bottom: 26px;
    padding-bottom: 26px;
    border-bottom: 1px solid var(--border);
}
.tp-color-section:last-of-type {
    border-bottom: none;
    margin-bottom: 0;
    padding-bottom: 0;
}
.tp-color-section-head {
    margin-bottom: 14px;
}
.tp-color-section-head h4 {
    display: flex;
    align-items: center;
    gap: 10px;
    font-size: 14px;
    font-weight: 700;
    color: var(--text-primary);
    margin-bottom: 4px;
}
.tp-color-section-head p {
    font-size: 12.5px;
    color: var(--text-secondary);
    margin: 0;
    line-height: 1.5;
}
.tp-hint-line {
    font-style: italic;
}
.tp-step-chip {
    width: 22px;
    height: 22px;
    border-radius: 50%;
    background: rgba(124, 58, 237, 0.1);
    color: var(--purple-main);
    font-size: 11px;
    font-weight: 800;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}

.tp-inline-input-row {
    display: flex;
    gap: 12px;
    align-items: center;
    max-width: 460px;
}
.tp-inline-input-row .form-input {
    flex: 1;
}
.tp-add-btn {
    white-space: nowrap;
    flex-shrink: 0;
}

/* Standard palette pills */
.tp-color-pills {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
}
.tp-color-pill {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 6px 14px 6px 6px;
    border-radius: 999px;
    border: 1px solid var(--border);
    background: #fff;
    cursor: pointer;
    position: relative;
    transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1);
    font-size: 12.5px;
    font-weight: 600;
    color: var(--text-secondary);
}
.tp-color-pill:hover {
    border-color: var(--purple-main);
    transform: translateY(-2px);
    box-shadow: 0 6px 16px rgba(124, 58, 237, 0.15);
    z-index: 2;
}
.tp-color-pill.selected {
    border-color: var(--purple-main);
    background: rgba(124, 58, 237, 0.07);
    color: var(--purple-main);
}
.tp-color-swatch {
    width: 22px;
    height: 22px;
    border-radius: 50%;
    border: 1px solid rgba(0,0,0,0.08);
    flex-shrink: 0;
}

/* Hover zoom preview */
.tp-color-zoom {
    position: absolute;
    bottom: calc(100% + 10px);
    left: 50%;
    transform: translate(-50%, 6px) scale(0.7);
    opacity: 0;
    pointer-events: none;
    width: 60px;
    height: 60px;
    border-radius: 50%;
    border: 3px solid #fff;
    box-shadow: 0 10px 28px rgba(0,0,0,0.28);
    transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1);
    z-index: 3;
}
.tp-color-pill:hover .tp-color-zoom {
    opacity: 1;
    transform: translate(-50%, 0) scale(1);
}

/* Native color picker */
.tp-color-picker-input {
    width: 56px;
    height: 44px;
    padding: 3px;
    border-radius: 10px;
    border: 1px solid var(--border);
    background: #fff;
    cursor: pointer;
}

/* Selected colors */
.tp-selected-colors {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
}
.tp-selected-chip {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 6px 10px 6px 6px;
    border-radius: 999px;
    background: var(--bg);
    border: 1px solid var(--border);
    font-size: 12px;
    font-weight: 600;
    color: var(--text-primary);
}
.tp-selected-chip .tp-color-swatch {
    width: 18px;
    height: 18px;
}
.tp-chip-remove {
    cursor: pointer;
    color: var(--text-light);
    font-weight: 700;
    padding: 0 2px;
    line-height: 1;
    transition: color 0.2s;
}
.tp-chip-remove:hover {
    color: #ef4444;
}

/* Custom Material Request trigger */
.tp-custom-request-toggle {
    display: flex;
    justify-content: center;
    margin: 4px 0 24px;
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

/* Custom Material Request box */
.tp-custom-request-box {
    border: 1px solid rgba(124, 58, 237, 0.25);
    border-radius: 16px;
    padding: 22px;
    background: rgba(124, 58, 237, 0.03);
    margin-bottom: 24px;
    animation: tpPanelEnter 0.4s cubic-bezier(0.16, 1, 0.3, 1) forwards;
}
.tp-form-error {
    font-size: 12px;
    color: #ef4444;
    margin-top: 10px;
    font-weight: 600;
}

/* Submitted custom requests list */
.tp-custom-requests-list {
    display: flex;
    flex-direction: column;
    gap: 10px;
}
.tp-custom-request-item {
    border: 1px solid var(--border);
    border-radius: 12px;
    padding: 12px 14px;
    background: var(--bg);
}
.tp-custom-request-item-top {
    display: flex;
    align-items: center;
    gap: 8px;
    margin-bottom: 6px;
}
.tp-placement-badge {
    font-size: 10px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.4px;
    padding: 3px 10px;
    border-radius: 999px;
    background: rgba(124, 58, 237, 0.1);
    color: var(--purple-main);
}
.tp-tcx-badge {
    font-size: 10px;
    font-weight: 700;
    padding: 3px 10px;
    border-radius: 999px;
    background: var(--card);
    border: 1px solid var(--border);
    color: var(--text-secondary);
}
.tp-custom-request-item-top .tp-chip-remove {
    margin-left: auto;
}
.tp-custom-request-item p {
    font-size: 12.5px;
    color: var(--text-secondary);
    margin: 0;
    line-height: 1.5;
}

/* Table (still used by future sections if needed) */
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
    .tp-inline-input-row {
        max-width: 100%;
        flex-wrap: wrap;
    }
}
</style>