/**
 * resources/js/step-5.js
 * ─────────────────────────────────────────────────────────
 * Tech Pack Builder — Step 5: Labels
 *
 * Exposes window.TPStep5 with:
 *   - init()      → called by techpeck.js on tab change
 *   - reset()     → wipe state when a new tech pack is opened
 *   - getData()   → what techpeck.js actually reads on save
 *   - getPayload()→ alias, kept for backward compatibility
 *
 * UI flow:
 *   1. Panel shows 3 cards — Brand Label / Care Label / Size Tag —
 *      each with 3 example thumbnails, a "Configure Label" button
 *      (opens the 3-step modal), and a quick "Upload your design"
 *      shortcut that skips the wizard entirely.
 *   2. Modal step 1: Fabric & Color        (same options, all types)
 *   3. Modal step 2: Attachment            (options depend on type —
 *                                            Brand = neck styles,
 *                                            Care  = side-seam only,
 *                                            Size  = both)
 *   4. Modal step 3: Dimensions & Design   (width/height + artwork
 *                                            upload, live preview)
 *
 * Markup lives in: resources/views/techpeck-partials/step-5.blade.php
 * That file only provides the mount point (#tp-step5-content) and
 * the CSS — all HTML here, same pattern as step-2.js / step-3.js.
 * ─────────────────────────────────────────────────────────
 */

window.TPStep5 = (function () {

    /* ═══════════════════════════════════════════════════
       CONFIG
       ═══════════════════════════════════════════════════ */

    const LABEL_TYPES = {
        brand: {
            key: 'brand',
            name: 'Brand Label',
            attachGroup: 'neck',
            description: 'Your logo, stitched onto the neckline or can be stiched at the backside.',
            examples: [
                '/images/brandlabel-size.jpeg',
                '/images/brandlabel-size1.jpeg',
                '/images/brandbacklabel.jpeg'
            ],
            dims: { minW: 0.5, maxW: 20, minH: 0.5, maxH: 30, defaultW: 6, defaultH: 3 },
            icon: `<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="4" y="8" width="16" height="8" rx="2"/><path d="M4 11h16M4 15h16" stroke-opacity=".5"/></svg>`
        },
        care: {
            key: 'care',
            name: 'Care Label',
            attachGroup: 'side',
            description: 'Wash & care instructions, stitched into the side seam.',
            examples: [
                '/images/carelabel-1.jpeg',
                '/images/carelabel-2.jpeg',
                '/images/carelabel-3.jpeg'
            ],
            dims: { minW: 0.5, maxW: 10, minH: 0.5, maxH: 15, defaultW: 4, defaultH: 8 },
            icon: `<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 5h11l5 5v9a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V6a1 1 0 0 1 1-1Z"/><path d="M8 12h8M8 16h5"/></svg>`
        },
        size: {
            key: 'size',
            name: 'Size Tag',
            attachGroup: 'both',
            description: 'Size indicator — attach at the neck or on the side seam.',
            examples: [
                '/images/brandlabel-size2.jpeg',
                '/images/brandlabel-size3.jpeg',
                '/images/brandlabel-size4.jpeg'
            ],
            dims: { minW: 0.5, maxW: 8, minH: 0.5, maxH: 12, defaultW: 3, defaultH: 4 },
            icon: `<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="5" y="5" width="14" height="14" rx="3"/><text x="12" y="15.5" font-size="8" font-weight="800" text-anchor="middle" fill="currentColor" stroke="none">M</text></svg>`
        }
    };

    const FABRICS = [
        { key: 'polyester', name: 'Polyester', moq: '500 pcs' },
        { key: 'cotton_canvas', name: 'Cotton Canvas', moq: '500 pcs' },
        { key: 'woven', name: 'Woven', moq: '500 pcs' }
    ];

    const COLORS = [
        { key: 'black', name: 'Black', hex: '#1a1a1a' },
        { key: 'white', name: 'White', hex: '#ffffff' }
    ];

    // Attachment options grouped by where the label sits.
    // `diagram` is a function returning inline SVG so we don't need
    // real image assets for these.
    const ATTACHMENT_OPTIONS = {
        neck: [
            { key: 'left-right', name: 'Stitched Left Right', diagram: () => necklineSVG(['left', 'right']) },
            { key: 'all-corners', name: 'Stitched All 4 Corners', diagram: () => necklineSVG(['top-left', 'top-right', 'bottom-left', 'bottom-right']) },
            { key: 'top-corners', name: 'Stitched Top 2 Corners', diagram: () => necklineSVG(['top-left', 'top-right']) },
            { key: 'fully-stitched', name: 'Fully Stitched', diagram: () => necklineSVG(['all']) },
            { key: 'folded-loop', name: 'Folded Loop Tag', diagram: () => necklineSVG(['loop']) }
        ],
        side: [
            { key: 'side-seam', name: 'Side-seam', diagram: () => sideSeamSVG(false) }
        ],
        both: [
            { key: 'attached-to-care', name: 'Attached to Care Label', diagram: () => sideSeamSVG(true) },
            { key: 'inseam-neck-side', name: 'Inseam Neck Tape, on the Side', diagram: () => necklineSVG(['side-tag']) }
        ]
    };

    /* ═══════════════════════════════════════════════════
       STATE
       ═══════════════════════════════════════════════════ */

    // configured[typeKey] = { mode:'wizard'|'custom', fabric, color, attachment, width, height, unit, artworkName, artworkDataUrl }
    let configured = {};

    // modal state
    const modal = {
        open: false,
        typeKey: null,
        step: 1, // 1..3
        draft: null,
        pendingFile: null
    };

    /* ═══════════════════════════════════════════════════
       PUBLIC: LIFECYCLE
       ═══════════════════════════════════════════════════ */

    function init() {
        ensureModalMounted();
        render();
    }

    function reset() {
        configured = {};
        closeModal();
        init();
    }

    function getData() {
        return { labels: buildLabelsPayload() };
    }

    // Emits `artworkDataUrl` (base64 copy of the uploaded artwork) right
    // next to `artworkName`, which is what lets loadData() put the image
    // back — see normaliseSavedLabel(). Labels with no artwork, or whose
    // read didn't finish / was skipped, simply carry null.
    function buildLabelsPayload() {
        const labels = {};
        Object.keys(configured).forEach(typeKey => {
            const cfg = configured[typeKey];
            if (!cfg) return;
            labels[typeKey] = { ...cfg, artworkDataUrl: cfg.artworkDataUrl || null };
        });
        return labels;
    }

    function getPayload() {
        return getData();
    }

    /* ═══════════════════════════════════════════════════
       PUBLIC: RESTORE SAVED DATA (Edit / Continue)
       ═══════════════════════════════════════════════════ */

    /**
     * Mirror image of getData() — takes back exactly what it produced,
     *   { labels: { brand: {…}, care: {…}, size: {…} } }
     * puts it into `configured` and re-renders so the cards show up as
     * "Added" again with their saved summary.
     *
     * Deliberately forgiving: also copes with a raw JSON string, a bare
     * labels map, null / undefined / {} / partial or missing label types,
     * and with being called before init() has mounted the panel (render()
     * no-ops in that case and init() paints the restored state later).
     * Idempotent — state is rebuilt from scratch on every call.
     */
    function loadData(payload) {
        try {
            const labels = extractSavedLabels(payload);
            if (!labels) return; // nothing usable — leave current state alone

            const restored = {};
            Object.keys(LABEL_TYPES).forEach(typeKey => {
                const entry = normaliseSavedLabel(typeKey, labels[typeKey]);
                if (entry) restored[typeKey] = entry;
            });

            configured = restored;
            render();
        } catch (err) {
            console.warn('[TPStep5] loadData skipped:', err);
        }
    }

    // Dig the labels map out of whatever we were handed.
    function extractSavedLabels(payload) {
        let data = payload;

        if (typeof data === 'string') {
            const text = data.trim();
            if (!text) return null;
            try { data = JSON.parse(text); } catch (e) { return null; }
        }
        if (!isSavedObject(data)) return null;

        if (isSavedObject(data.labels)) return data.labels;
        // tolerate being given the bare map, e.g. { brand: {…} }
        if (Object.keys(LABEL_TYPES).some(key => key in data)) return data;
        return null;
    }

    // Rebuild a single label, dropping junk and filling any gap with the
    // same default openModal() would have used, so every downstream
    // renderer (card summary + the 3 modal steps) gets valid values.
    function normaliseSavedLabel(typeKey, raw) {
        const type = LABEL_TYPES[typeKey];
        if (!type || !isSavedObject(raw)) return null;

        const artworkName = raw.artworkName == null ? null : String(raw.artworkName);

        if (raw.mode === 'custom') {
            const custom = { mode: 'custom', artworkName };
            if (raw.artworkDataUrl != null) custom.artworkDataUrl = raw.artworkDataUrl;
            return custom;
        }

        const attachOptions = ATTACHMENT_OPTIONS[type.attachGroup] || [];
        const entry = {
            mode: 'wizard',
            fabric: FABRICS.some(f => f.key === raw.fabric) ? raw.fabric : FABRICS[0].key,
            color: COLORS.some(c => c.key === raw.color) ? raw.color : COLORS[0].key,
            attachment: attachOptions.some(o => o.key === raw.attachment)
                ? raw.attachment
                : (attachOptions[0] ? attachOptions[0].key : null),
            width: savedNumber(raw.width, type.dims.defaultW, type.dims.minW, type.dims.maxW),
            height: savedNumber(raw.height, type.dims.defaultH, type.dims.minH, type.dims.maxH),
            unit: raw.unit || 'cm',
            artworkName
        };
        if (raw.artworkDataUrl != null) entry.artworkDataUrl = raw.artworkDataUrl;
        return entry;
    }

    // JSON / DB round-trips can hand numbers back as strings.
    function savedNumber(value, fallback, min, max) {
        const n = parseFloat(value);
        return clamp(isNaN(n) ? fallback : n, min, max);
    }

    function isSavedObject(value) {
        return !!value && typeof value === 'object' && !Array.isArray(value);
    }

    /* ═══════════════════════════════════════════════════
       PANEL RENDER
       ═══════════════════════════════════════════════════ */

    function render() {
        const container = document.getElementById('tp-step5-content');
        if (!container) return;

        container.innerHTML = `
            <div class="tp-lbl-grid">
                ${Object.values(LABEL_TYPES).map(renderCard).join('')}
            </div>
        `;

        bindCardEvents(container);
    }

    function renderCard(type) {
        const cfg = configured[type.key];
        const isDone = !!cfg;

        return `
            <div class="tp-lbl-card ${isDone ? 'configured' : ''}" data-type="${type.key}">
                <div class="tp-lbl-card-head">
                    <div class="tp-lbl-icon">${type.icon}</div>
                    <div class="tp-lbl-title-wrap">
                        <p class="tp-lbl-title">${type.name}</p>
                        <p class="tp-lbl-desc">${type.description}</p>
                    </div>
                    <span class="tp-lbl-status ${isDone ? 'is-done' : ''}">${isDone ? 'Added' : 'Not added'}</span>
                </div>

                <div class="tp-lbl-examples">
                    ${type.examples.map(src => `
                        <div class="tp-lbl-example-thumb">
                            <img src="${src}" alt="${type.name} example" loading="lazy"
                                 onerror="this.style.display='none'">
                        </div>
                    `).join('')}
                </div>

                ${isDone ? renderSummary(cfg) : ''}

                <div class="tp-lbl-actions">
                    ${isDone
                        ? `<button type="button" class="tp-lbl-btn tp-lbl-btn-primary" data-action="configure">Edit</button>
                           <button type="button" class="tp-lbl-remove" data-action="remove">Remove</button>`
                        : `<button type="button" class="tp-lbl-btn tp-lbl-btn-primary" data-action="configure">Configure Label</button>
                           <button type="button" class="tp-lbl-btn tp-lbl-btn-secondary" data-action="upload">Upload Your Design</button>`
                    }
                </div>
                <input type="file" class="tp-lbl-upload-input" data-role="quick-upload"
                       accept=".svg,.ai,.eps,.pdf,.png,.jpg,.jpeg">
            </div>
        `;
    }

    function renderSummary(cfg) {
        if (cfg.mode === 'custom') {
            return `
                <div class="tp-lbl-summary">
                    <span class="tp-lbl-summary-chip">Custom upload</span>
                    <span class="tp-lbl-summary-chip">${escapeHtml(cfg.artworkName || 'file')}</span>
                </div>`;
        }
        const fabric = FABRICS.find(f => f.key === cfg.fabric);
        const color = COLORS.find(c => c.key === cfg.color);
        const attach = findAttachment(cfg.attachment);
        return `
            <div class="tp-lbl-summary">
                ${fabric ? `<span class="tp-lbl-summary-chip">${fabric.name}</span>` : ''}
                ${color ? `<span class="tp-lbl-summary-chip">${color.name}</span>` : ''}
                ${attach ? `<span class="tp-lbl-summary-chip">${attach.name}</span>` : ''}
                <span class="tp-lbl-summary-chip">${cfg.width}×${cfg.height} cm</span>
                ${cfg.artworkName ? `<span class="tp-lbl-summary-chip">${escapeHtml(cfg.artworkName)}</span>` : ''}
            </div>`;
    }

    function findAttachment(key) {
        for (const group of Object.values(ATTACHMENT_OPTIONS)) {
            const found = group.find(o => o.key === key);
            if (found) return found;
        }
        return null;
    }

    /* ═══════════════════════════════════════════════════
       ARTWORK FILE → DATA URL
       A File object cannot be stored in the saved payload, so the
       chosen artwork is also read into a base64 data URL (the same
       approach step-4.js uses for embellishment artwork). That data
       URL is what survives the save / "Continue" round trip and what
       normaliseSavedLabel() reads back as `artworkDataUrl`.
       ═══════════════════════════════════════════════════ */

    // A data URL is ~33% bigger than the file it encodes, so anything
    // above this keeps its filename only and the JSONB row stays sane.
    const MAX_ARTWORK_DATA_URL_BYTES = 4 * 1024 * 1024; // 4 MB
    let oversizeArtworkWarned = false;

    /**
     * Reads `file` into a base64 data URL and hands it to `onDone`.
     * Deliberately fire-and-forget: nothing waits on it, and an
     * oversized / unreadable / corrupt file simply never calls back, so
     * the label is still saved — just with its filename alone, exactly
     * as before. Never throws.
     */
    function readArtworkDataUrl(file, onDone) {
        try {
            if (!file || typeof FileReader === 'undefined') return;

            if (file.size > MAX_ARTWORK_DATA_URL_BYTES) {
                if (!oversizeArtworkWarned) {
                    oversizeArtworkWarned = true;
                    console.warn('[TPStep5] Artwork larger than 4 MB is not embedded in the saved payload — only its filename is kept.');
                }
                return;
            }

            const reader = new FileReader();
            reader.onload = () => {
                try {
                    if (typeof reader.result === 'string' && reader.result) onDone(reader.result);
                } catch (err) {
                    console.warn('[TPStep5] artwork data URL skipped:', err);
                }
            };
            reader.onerror = () => console.warn('[TPStep5] Could not read artwork file:', file.name);
            reader.readAsDataURL(file);
        } catch (err) {
            console.warn('[TPStep5] artwork data URL skipped:', err);
        }
    }

    /**
     * The artwork src to draw in the dimension preview, or null.
     * Only a base64 *image* data URL is renderable and safe to inline in
     * an attribute — .pdf / .ai / .eps artwork (and anything unexpected
     * in an old payload) is ignored, leaving the preview as it was.
     */
    function artworkPreviewSrc(entry) {
        const value = entry && entry.artworkDataUrl;
        return (typeof value === 'string' && /^data:image\/[a-z0-9.+-]+;base64,[a-z0-9+/=\s]*$/i.test(value))
            ? value
            : null;
    }

    function bindCardEvents(container) {
        container.querySelectorAll('.tp-lbl-card').forEach(card => {
            const typeKey = card.dataset.type;

            card.querySelectorAll('[data-action="configure"]').forEach(btn => {
                btn.addEventListener('click', () => openModal(typeKey));
            });

            card.querySelectorAll('[data-action="remove"]').forEach(btn => {
                btn.addEventListener('click', () => {
                    delete configured[typeKey];
                    render();
                });
            });

            const quickInput = card.querySelector('[data-role="quick-upload"]');
            card.querySelectorAll('[data-action="upload"]').forEach(btn => {
                btn.addEventListener('click', () => quickInput && quickInput.click());
            });

            if (quickInput) {
                quickInput.addEventListener('change', (e) => {
                    const file = e.target.files && e.target.files[0];
                    if (!file) return;
                    const entry = {
                        mode: 'custom',
                        artworkName: file.name,
                        artworkDataUrl: null
                    };
                    configured[typeKey] = entry;
                    // Async, but it lands on the very object getData() reads,
                    // so by the time the user saves the data URL is already
                    // there — and if it isn't, the filename still saves.
                    readArtworkDataUrl(file, (dataUrl) => {
                        if (configured[typeKey] !== entry) return; // removed / replaced meanwhile
                        entry.artworkDataUrl = dataUrl;
                    });
                    render();
                });
            }
        });
    }

    /* ═══════════════════════════════════════════════════
       MODAL — MOUNT / OPEN / CLOSE
       ═══════════════════════════════════════════════════ */

    function ensureModalMounted() {
        if (document.getElementById('tp-lbl-overlay')) return;
        const overlay = document.createElement('div');
        overlay.className = 'tp-lbl-overlay';
        overlay.id = 'tp-lbl-overlay';
        overlay.hidden = true;
        overlay.innerHTML = `
            <div class="tp-lbl-modal" role="dialog" aria-modal="true">
                <div class="tp-lbl-modal-head">
                    <div style="flex:1">
                        <h3 id="tp-lbl-modal-title">Configure Label</h3>
                        <div class="tp-lbl-stepper" id="tp-lbl-stepper"></div>
                    </div>
                    <button type="button" class="tp-lbl-modal-close" id="tp-lbl-modal-close" aria-label="Close">✕</button>
                </div>
                <div class="tp-lbl-modal-body" id="tp-lbl-modal-body"></div>
                <div class="tp-lbl-modal-footer">
                    <button type="button" class="tp-lbl-footer-cancel" id="tp-lbl-cancel-btn">Cancel</button>
                    <button type="button" class="tp-lbl-footer-back" id="tp-lbl-back-btn" hidden>Back</button>
                    <button type="button" class="tp-lbl-footer-btn" id="tp-lbl-next-btn">Next</button>
                </div>
            </div>
        `;
        document.body.appendChild(overlay);

        overlay.addEventListener('click', (e) => {
            if (e.target === overlay) closeModal();
        });
        document.getElementById('tp-lbl-modal-close').addEventListener('click', closeModal);
        document.getElementById('tp-lbl-cancel-btn').addEventListener('click', closeModal);
        document.getElementById('tp-lbl-back-btn').addEventListener('click', () => goToStep(modal.step - 1));
        document.getElementById('tp-lbl-next-btn').addEventListener('click', handleNext);
    }

    function openModal(typeKey) {
        const type = LABEL_TYPES[typeKey];
        if (!type) return;

        const existing = configured[typeKey];
        modal.open = true;
        modal.typeKey = typeKey;
        modal.step = 1;
        modal.pendingFile = null;
        modal.draft = (existing && existing.mode !== 'custom') ? { ...existing } : {
            fabric: FABRICS[0].key,
            color: COLORS[0].key,
            attachment: ATTACHMENT_OPTIONS[type.attachGroup][0].key,
            width: type.dims.defaultW,
            height: type.dims.defaultH,
            unit: 'cm',
            artworkName: null,
            artworkDataUrl: null
        };

        document.getElementById('tp-lbl-modal-title').textContent = `Configure ${type.name}`;
        document.getElementById('tp-lbl-overlay').hidden = false;
        goToStep(1);
    }

    function closeModal() {
        modal.open = false;
        const overlay = document.getElementById('tp-lbl-overlay');
        if (overlay) overlay.hidden = true;
    }

    /* ═══════════════════════════════════════════════════
       MODAL — STEP NAVIGATION
       ═══════════════════════════════════════════════════ */

    const STEP_LABELS = ['Fabric & Color', 'Attachment', 'Dimensions & Design'];

    function goToStep(step) {
        modal.step = step;
        renderStepper();
        renderStepBody();
        renderFooter();
    }

    function renderStepper() {
        const el = document.getElementById('tp-lbl-stepper');
        if (!el) return;
        el.innerHTML = STEP_LABELS.map((label, i) => {
            const n = i + 1;
            const cls = n === modal.step ? 'active' : (n < modal.step ? 'done' : '');
            const badge = n < modal.step ? '✓' : n;
            const line = n < STEP_LABELS.length ? '<span class="tp-lbl-step-line"></span>' : '';
            return `<div class="tp-lbl-step ${cls}"><span class="tp-lbl-step-num">${badge}</span>${label}</div>${line}`;
        }).join('');
    }

    function renderFooter() {
        const backBtn = document.getElementById('tp-lbl-back-btn');
        const nextBtn = document.getElementById('tp-lbl-next-btn');
        backBtn.hidden = modal.step === 1;
        nextBtn.textContent = modal.step === 3 ? '✓ Save Label' : 'Next';
    }

    function handleNext() {
        if (modal.step < 3) {
            goToStep(modal.step + 1);
            return;
        }
        // Final step — persist
        saveDraft();
    }

    function saveDraft() {
        const type = LABEL_TYPES[modal.typeKey];
        const d = modal.draft;

        // clamp dimensions to allowed range just in case
        d.width = clamp(d.width, type.dims.minW, type.dims.maxW);
        d.height = clamp(d.height, type.dims.minH, type.dims.maxH);

        configured[modal.typeKey] = { mode: 'wizard', ...d };
        closeModal();
        render();
    }

    function clamp(v, min, max) {
        v = parseFloat(v);
        if (isNaN(v)) return min;
        return Math.min(max, Math.max(min, v));
    }

    /* ═══════════════════════════════════════════════════
       MODAL — STEP BODIES
       ═══════════════════════════════════════════════════ */

    function renderStepBody() {
        const body = document.getElementById('tp-lbl-modal-body');
        if (!body) return;

        if (modal.step === 1) body.innerHTML = fabricColorStepHTML();
        else if (modal.step === 2) body.innerHTML = attachmentStepHTML();
        else body.innerHTML = dimensionsStepHTML();

        bindStepEvents(body);
    }

    /* ---- Step 1: Fabric & Color ---- */
    function fabricColorStepHTML() {
        const d = modal.draft;
        return `
            <p class="tp-lbl-block-title">1. Select Fabric</p>
            <p class="tp-lbl-block-sub">Choose the fabric material for your label.</p>
            <div class="tp-lbl-fabric-grid">
                ${FABRICS.map(f => `
                    <div class="tp-lbl-fabric-card ${d.fabric === f.key ? 'selected' : ''}" data-fabric="${f.key}">
                        <div class="tp-lbl-fabric-swatch fab-${f.key}">
                            <span class="tp-lbl-fabric-sample">SAMPLE</span>
                        </div>
                        <div class="tp-lbl-fabric-info">
                            <p class="tp-lbl-fabric-name">${f.name}</p>
                            <p class="tp-lbl-fabric-moq">MOQ: ${f.moq}</p>
                        </div>
                    </div>
                `).join('')}
            </div>

            <p class="tp-lbl-block-title">2. Select Color</p>
            <div class="tp-lbl-color-row">
                <p class="tp-lbl-block-sub" style="margin:0;">Choose your preferred label color.</p>
                <span class="tp-lbl-color-count">${COLORS.length} available</span>
            </div>
            <div class="tp-lbl-color-swatches">
                ${COLORS.map(c => `
                    <div class="tp-lbl-color-swatch ${d.color === c.key ? 'selected' : ''}" data-color="${c.key}" title="${c.name}">
                        <span class="tp-lbl-color-dot" style="background:${c.hex}"></span>
                    </div>
                `).join('')}
            </div>
        `;
    }

    /* ---- Step 2: Attachment ---- */
    function attachmentStepHTML() {
        const type = LABEL_TYPES[modal.typeKey];
        const options = ATTACHMENT_OPTIONS[type.attachGroup];
        const d = modal.draft;

        return `
            <p class="tp-lbl-block-title">Choose how this label attaches to the garment.</p>
            <div class="tp-lbl-attach-grid">
                ${options.map(opt => `
                    <div class="tp-lbl-attach-card ${d.attachment === opt.key ? 'selected' : ''}" data-attach="${opt.key}">
                        ${opt.diagram()}
                        <p class="tp-lbl-attach-name">${opt.name}</p>
                    </div>
                `).join('')}
            </div>
        `;
    }

    /* ---- Step 3: Dimensions & Design ---- */
    function dimensionsStepHTML() {
        const type = LABEL_TYPES[modal.typeKey];
        const d = modal.draft;
        const fabric = FABRICS.find(f => f.key === d.fabric);
        const color = COLORS.find(c => c.key === d.color);
        const printFixed = fabric && fabric.key !== 'polyester';
        const printColorName = color && color.key === 'black' ? 'White' : 'Black';

        return `
            <div class="tp-lbl-dims-layout">
                <div class="tp-lbl-dims-left">
                    <p class="tp-lbl-block-title" style="margin-top:0">Dimensions</p>
                    <p class="tp-lbl-block-sub">Choose the final size of your label before placing artwork.</p>
                    <div class="tp-lbl-dims-inputs">
                        <div class="tp-lbl-dims-field">
                            <label>Width (cm) <span class="tp-lbl-dims-range">${type.dims.minW} - ${type.dims.maxW} cm</span></label>
                            <input type="number" id="tp-lbl-width" min="${type.dims.minW}" max="${type.dims.maxW}" step="0.1" value="${d.width}">
                        </div>
                        <div class="tp-lbl-dims-field">
                            <label>Height (cm) <span class="tp-lbl-dims-range">${type.dims.minH} - ${type.dims.maxH} cm</span></label>
                            <input type="number" id="tp-lbl-height" min="${type.dims.minH}" max="${type.dims.maxH}" step="0.1" value="${d.height}">
                        </div>
                    </div>

                    <div class="tp-lbl-upload-box ${d.artworkName ? 'has-file' : ''}" id="tp-lbl-upload-box">
                        <div class="tp-lbl-upload-icon">
                            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 16V4M7 9l5-5 5 5"/><path d="M4 16v3a1 1 0 0 0 1 1h14a1 1 0 0 0 1-1v-3"/></svg>
                        </div>
                        <div class="tp-lbl-upload-text">
                            <p class="tp-lbl-upload-title">Upload SVG / vector artwork</p>
                            <p class="tp-lbl-upload-sub">Supported: .SVG, .AI, .EPS, .PDF · Max 25 MB</p>
                            ${d.artworkName ? `<p class="tp-lbl-upload-filename">${escapeHtml(d.artworkName)}</p>` : ''}
                        </div>
                        <button type="button" class="tp-lbl-upload-browse" id="tp-lbl-browse-btn">Browse files</button>
                        <input type="file" id="tp-lbl-artwork-input" class="tp-lbl-upload-input" accept=".svg,.ai,.eps,.pdf">
                    </div>

                    ${printFixed ? `
                        <div class="tp-lbl-note">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M12 16v-5M12 8h.01"/></svg>
                            <span><strong>Print color is fixed.</strong> You selected a ${color.name} ${fabric.name} label, so the artwork can only be printed in ${printColorName}. The print color is set automatically and cannot be changed.</span>
                        </div>
                    ` : ''}
                </div>

                <div class="tp-lbl-dims-right">
                    <div class="tp-lbl-preview-svg-wrap" id="tp-lbl-preview-wrap">
                        ${dimensionPreviewSVG(d.width, d.height, type, artworkPreviewSrc(d))}
                    </div>
                </div>
            </div>
        `;
    }

    function dimensionPreviewSVG(width, height, type, artworkSrc) {
        const maxBox = 160;
        const ratio = width / height;
        let boxW, boxH;
        if (ratio >= 1) {
            boxW = maxBox;
            boxH = maxBox / ratio;
        } else {
            boxH = maxBox;
            boxW = maxBox * ratio;
        }
        const pad = 40;
        const total = maxBox + pad * 2;
        const x = (total - boxW) / 2;
        const y = (total - boxH) / 2;

        // Drawn on top of the (opaque) dimension box, so a restored or
        // just-uploaded artwork is visible inside its true proportions.
        // Empty string when there is nothing renderable — the preview is
        // then byte-for-byte the dimensions-only one.
        const artwork = artworkSrc
            ? `<image href="${artworkSrc}" x="${x}" y="${y}" width="${boxW}" height="${boxH}" preserveAspectRatio="xMidYMid meet"/>`
            : '';

        return `
            <svg width="${total}" height="${total}" viewBox="0 0 ${total} ${total}">
                <line x1="${x}" y1="${y - 14}" x2="${x + boxW}" y2="${y - 14}" stroke="var(--text-light)" stroke-width="1"/>
                <line x1="${x}" y1="${y - 18}" x2="${x}" y2="${y - 10}" stroke="var(--text-light)" stroke-width="1"/>
                <line x1="${x + boxW}" y1="${y - 18}" x2="${x + boxW}" y2="${y - 10}" stroke="var(--text-light)" stroke-width="1"/>
                <text x="${x + boxW / 2}" y="${y - 20}" font-size="11" text-anchor="middle" fill="var(--text-secondary)" font-weight="700">${width} cm</text>

                <line x1="${x - 14}" y1="${y}" x2="${x - 14}" y2="${y + boxH}" stroke="var(--text-light)" stroke-width="1"/>
                <line x1="${x - 18}" y1="${y}" x2="${x - 10}" y2="${y}" stroke="var(--text-light)" stroke-width="1"/>
                <line x1="${x - 18}" y1="${y + boxH}" x2="${x - 10}" y2="${y + boxH}" stroke="var(--text-light)" stroke-width="1"/>
                <text x="${x - 22}" y="${y + boxH / 2}" font-size="11" text-anchor="middle" fill="var(--text-secondary)" font-weight="700" transform="rotate(-90 ${x - 22} ${y + boxH / 2})">${height} cm</text>

                <rect x="${x}" y="${y}" width="${boxW}" height="${boxH}" fill="var(--bg)" stroke="var(--purple-main)" stroke-width="1.5" stroke-dasharray="4,3"/>
                ${artwork}
            </svg>
        `;
    }

    function bindStepEvents(body) {
        if (modal.step === 1) {
            body.querySelectorAll('[data-fabric]').forEach(card => {
                card.addEventListener('click', () => {
                    modal.draft.fabric = card.dataset.fabric;
                    renderStepBody();
                });
            });
            body.querySelectorAll('[data-color]').forEach(sw => {
                sw.addEventListener('click', () => {
                    modal.draft.color = sw.dataset.color;
                    renderStepBody();
                });
            });
        }

        if (modal.step === 2) {
            body.querySelectorAll('[data-attach]').forEach(card => {
                card.addEventListener('click', () => {
                    modal.draft.attachment = card.dataset.attach;
                    renderStepBody();
                });
            });
        }

        if (modal.step === 3) {
            const widthInput = body.querySelector('#tp-lbl-width');
            const heightInput = body.querySelector('#tp-lbl-height');
            const previewWrap = body.querySelector('#tp-lbl-preview-wrap');
            const type = LABEL_TYPES[modal.typeKey];

            const updatePreview = () => {
                const w = clamp(widthInput.value, type.dims.minW, type.dims.maxW);
                const h = clamp(heightInput.value, type.dims.minH, type.dims.maxH);
                modal.draft.width = w;
                modal.draft.height = h;
                if (previewWrap) previewWrap.innerHTML = dimensionPreviewSVG(w, h, type, artworkPreviewSrc(modal.draft));
            };

            if (widthInput) widthInput.addEventListener('input', updatePreview);
            if (heightInput) heightInput.addEventListener('input', updatePreview);

            const browseBtn = body.querySelector('#tp-lbl-browse-btn');
            const fileInput = body.querySelector('#tp-lbl-artwork-input');
            if (browseBtn && fileInput) {
                browseBtn.addEventListener('click', () => fileInput.click());
                fileInput.addEventListener('change', (e) => {
                    const file = e.target.files && e.target.files[0];
                    if (!file) return;
                    const draft = modal.draft;
                    draft.artworkName = file.name;
                    // A freshly picked file invalidates any data URL still
                    // held for the previous one; the read below refills it.
                    draft.artworkDataUrl = null;
                    modal.pendingFile = file;
                    readArtworkDataUrl(file, (dataUrl) => {
                        // Ignore a read that lands after the modal moved on.
                        if (modal.draft !== draft || modal.pendingFile !== file) return;
                        draft.artworkDataUrl = dataUrl;
                        if (modal.open && modal.step === 3) renderStepBody();
                    });
                    renderStepBody();
                });
            }
        }
    }

    /* ═══════════════════════════════════════════════════
       INLINE SVG DIAGRAMS (no image assets required)
       ═══════════════════════════════════════════════════ */

    function necklineSVG(marks) {
        const collar = `
            <path d="M8,22 Q110,150 212,22" fill="none" stroke="var(--text-primary)" stroke-width="2"/>
            <path d="M8,22 Q110,100 212,22" fill="none" stroke="var(--text-light)" stroke-width="1" stroke-dasharray="3,3"/>
            <line x1="0" y1="10" x2="30" y2="10" stroke="var(--text-primary)" stroke-width="2"/>
            <line x1="190" y1="10" x2="220" y2="10" stroke="var(--text-primary)" stroke-width="2"/>
        `;

        if (marks.includes('side-tag')) {
            return `<svg viewBox="0 0 220 150" xmlns="http://www.w3.org/2000/svg">
                ${collar}
                <rect x="150" y="35" width="26" height="12" fill="var(--bg)" stroke="var(--text-light)"/>
            </svg>`;
        }
        if (marks.includes('loop')) {
            return `<svg viewBox="0 0 220 150" xmlns="http://www.w3.org/2000/svg">
                ${collar}
                <rect x="98" y="50" width="24" height="24" rx="4" fill="var(--bg)" stroke="var(--text-light)" stroke-width="1.5"/>
            </svg>`;
        }

        const rectX = 92, rectY = 58, rectW = 36, rectH = 16;
        const fillAll = marks.includes('all');
        const tick = (x1, y1, x2, y2) => `<line x1="${x1}" y1="${y1}" x2="${x2}" y2="${y2}" stroke="#c0233f" stroke-width="2.5"/>`;

        let ticks = '';
        if (fillAll) {
            ticks = `<rect x="${rectX - 1}" y="${rectY - 1}" width="${rectW + 2}" height="${rectH + 2}" fill="none" stroke="#c0233f" stroke-width="2"/>`;
        } else {
            if (marks.includes('left')) ticks += tick(rectX, rectY + 2, rectX, rectY + rectH - 2);
            if (marks.includes('right')) ticks += tick(rectX + rectW, rectY + 2, rectX + rectW, rectY + rectH - 2);
            if (marks.includes('top-left')) ticks += tick(rectX, rectY, rectX + 8, rectY);
            if (marks.includes('top-right')) ticks += tick(rectX + rectW - 8, rectY, rectX + rectW, rectY);
            if (marks.includes('bottom-left')) ticks += tick(rectX, rectY + rectH, rectX + 8, rectY + rectH);
            if (marks.includes('bottom-right')) ticks += tick(rectX + rectW - 8, rectY + rectH, rectX + rectW, rectY + rectH);
        }

        return `<svg viewBox="0 0 220 150" xmlns="http://www.w3.org/2000/svg">
            ${collar}
            <rect x="${rectX}" y="${rectY}" width="${rectW}" height="${rectH}" fill="var(--bg)" stroke="var(--text-light)" stroke-width="1"/>
            ${ticks}
        </svg>`;
    }

    function sideSeamSVG(doubleTag) {
        return `<svg viewBox="0 0 200 170" xmlns="http://www.w3.org/2000/svg">
            <line x1="55" y1="4" x2="55" y2="166" stroke="var(--text-primary)" stroke-width="2"/>
            <line x1="10" y1="4" x2="55" y2="4" stroke="var(--text-primary)" stroke-width="2"/>
            <line x1="10" y1="120" x2="55" y2="120" stroke="var(--text-light)" stroke-width="1" stroke-dasharray="3,3"/>
            <rect x="30" y="30" width="30" height="12" fill="var(--bg)" stroke="var(--text-light)" stroke-width="1"/>
            ${doubleTag ? '<rect x="30" y="46" width="30" height="12" fill="var(--bg)" stroke="#c0233f" stroke-width="1.5"/>' : ''}
            <line x1="72" y1="30" x2="72" y2="120" stroke="#c0233f" stroke-width="1.5" marker-end="url(#arrow)"/>
            <path d="M72,30 l-4,8 l8,0 z M72,120 l-4,-8 l8,0 z" fill="#c0233f"/>
            <text x="82" y="78" font-size="12" fill="#c0233f" font-weight="700">10cm</text>
        </svg>`;
    }

    function escapeHtml(str) {
        const d = document.createElement('div');
        d.textContent = str == null ? '' : String(str);
        return d.innerHTML;
    }

    /* ═══════════════════════════════════════════════════
       BOOT
       ═══════════════════════════════════════════════════ */

    document.addEventListener('DOMContentLoaded', () => {
        ensureModalMounted();
    });

    return {
        init,
        reset,
        getData,
        getPayload,
        loadData
    };
})();