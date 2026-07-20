/**
 * step-2.js — Step 2: Measurement Pattern (Size Chart)
 * Location: C:\Purl-studios\resources\js\step-2.js
 *
 * Exposes window.TPStep2 = { init(), getData() } — called by
 * techpeck.js on every tab switch to this step (init) and on
 * Save (getData). Do not rename these two methods; techpeck.js
 * depends on that exact contract for every step module.
 *
 * Responsibilities:
 *   - Detect the selected product variant (Boxy / Regular) from
 *     the builder header, and load the matching default size
 *     chart + measurement diagram.
 *   - Let the user pick which sizes are shown as table columns.
 *   - Let the user edit every cell.
 *   - Toggle between inches / cm for display, WITHOUT losing
 *     precision — all values are stored internally in inches;
 *     cm is a display+edit conversion layer only.
 */

(function () {
    'use strict';

    /* ═══════════════════════════════════════════════════════
       CONFIGURATION — Default size charts per variant
       All values are inches (matches the source spec sheets).
       ═══════════════════════════════════════════════════════ */

    const SIZES = ['XS', 'S', 'M', 'L', 'XL', 'XXL'];

    const MEASUREMENT_SETS = {
        boxyfit: {
            label: 'Boxy Fit',
            image: '/images/boxyfit-shirt-measurements.PNG',
            rows: [
                { key: 'total_length', label: 'Total Length', values: { XS: 25.50, S: 26.50, M: 27.25, L: 28.00, XL: 28.75, XXL: 29.50 } },
                { key: 'chest_width', label: 'Chest Width', values: { XS: 23.25, S: 23.50, M: 24.00, L: 24.50, XL: 24.75, XXL: 25.25 } },
                { key: 'bottom_width', label: 'Bottom Width', values: { XS: 23.25, S: 23.50, M: 24.00, L: 24.50, XL: 24.75, XXL: 25.25 } },
                { key: 'sleeve_length', label: 'Sleeve Length', values: { XS: 8.25, S: 8.75, M: 9.00, L: 9.50, XL: 9.75, XXL: 10.25 } },
                { key: 'armhole', label: 'Armhole', values: { XS: 9.50, S: 9.75, M: 9.75, L: 10.00, XL: 10.25, XXL: 10.50 } },
                { key: 'sleeve_opening', label: 'Sleeve Opening', values: { XS: 8.25, S: 8.50, M: 8.75, L: 8.75, XL: 9.00, XXL: 9.25 } },
                { key: 'neck_rib_length', label: 'Neck Rib Length', values: { XS: 0.75, S: 0.75, M: 0.75, L: 0.75, XL: 0.75, XXL: 0.75 } },
                { key: 'neck_opening', label: 'Neck Opening', values: { XS: 7.00, S: 7.00, M: 7.00, L: 7.00, XL: 7.00, XXL: 7.00 } },
                { key: 'shoulder_to_shoulder', label: 'Shoulder-to-Shoulder', values: { XS: 22.75, S: 23.25, M: 23.50, L: 24.00, XL: 24.50, XXL: 24.75 } }
            ]
        },
        regularfit: {
            label: 'Regular Fit',
            image: '/images/regularfit-shirt-measurements.png',
            rows: [
                { key: 'total_length', label: 'Total Length', values: { XS: 25.50, S: 26.50, M: 27.25, L: 28.00, XL: 28.75, XXL: 29.50 } },
                { key: 'chest_width', label: 'Chest Width', values: { XS: 17.75, S: 19.00, M: 20.00, L: 21.25, XL: 22.50, XXL: 23.50 } },
                { key: 'bottom_width', label: 'Bottom Width', values: { XS: 17.75, S: 19.00, M: 20.00, L: 21.25, XL: 22.50, XXL: 23.50 } },
                { key: 'sleeve_length', label: 'Sleeve Length', values: { XS: 7.00, S: 7.50, M: 7.75, L: 8.25, XL: 8.75, XXL: 9.00 } },
                { key: 'armhole', label: 'Armhole', values: { XS: 8.75, S: 9.00, M: 9.50, L: 9.75, XL: 10.25, XXL: 10.75 } },
                { key: 'sleeve_opening', label: 'Sleeve Opening', values: { XS: 6.25, S: 6.50, M: 6.75, L: 7.00, XL: 7.00, XXL: 7.25 } },
                { key: 'neck_rib_length', label: 'Neck Rib Length', values: { XS: 0.75, S: 0.75, M: 0.75, L: 0.75, XL: 0.75, XXL: 0.75 } },
                { key: 'neck_opening', label: 'Neck Opening', values: { XS: 7.00, S: 7.00, M: 7.00, L: 7.00, XL: 7.00, XXL: 7.00 } },
                { key: 'shoulder_to_shoulder', label: 'Shoulder-to-Shoulder', values: { XS: 14.50, S: 15.75, M: 17.00, L: 18.00, XL: 19.25, XXL: 20.50 } }
            ]
        },
        raglonfit: {
            label: 'Raglon Fit',
            image: '/images/raglonfit-shirt-measurement.png',
            rows: [
                { key: 'total_length', label: 'Total Length', values: { XS: 25.59, S: 26.38, M: 27.17, L: 27.95, XL: 28.74, XXL: 29.53 } },
                { key: 'chest_width', label: 'Chest Width', values: { XS: 17.72, S: 18.90, M: 20.08, L: 21.26, XL: 22.44, XXL: 23.62 } },
                { key: 'bottom_width', label: 'Bottom Width', values: { XS: 17.72, S: 18.90, M: 20.08, L: 21.26, XL: 22.44, XXL: 23.62 } },
                { key: 'sleeve_length', label: 'Sleeve Length', values: { XS: 11.81, S: 12.60, M: 13.39, L: 14.17, XL: 14.96, XXL: 15.75 } },
                { key: 'armhole', label: 'Armhole', values: { XS: 11.81, S: 12.40, M: 12.99, L: 13.58, XL: 14.17, XXL: 14.76 } },
                { key: 'sleeve_opening', label: 'Sleeve Opening', values: { XS: 7.09, S: 7.28, M: 7.48, L: 7.68, XL: 7.87, XXL: 8.07 } },
                { key: 'neck_rib_length', label: 'Neck Rib Length', values: { XS: 0.79, S: 0.79, M: 0.79, L: 0.79, XL: 0.79, XXL: 0.79 } },
                { key: 'neck_opening', label: 'Neck Opening', values: { XS: 7.09, S: 7.09, M: 7.09, L: 7.09, XL: 7.09, XXL: 7.09 } },
                { key: 'front_panel_width_top', label: 'Front Panel Width Top', values: { XS: 5.51, S: 5.71, M: 5.91, L: 6.10, XL: 6.30, XXL: 6.50 } }
            ]
        },
        polofit: {
            label: 'Polo Fit',
            image: '/images/polo-shirt-measurements.png',
            rows: [
                { key: 'total_length', label: 'Total Length', values: { XS: 25.59, S: 26.38, M: 27.17, L: 27.95, XL: 28.74, XXL: 29.53 } },
                { key: 'chest_width', label: 'Chest Width', values: { XS: 17.72, S: 18.90, M: 20.08, L: 21.26, XL: 22.44, XXL: 23.62 } },
                { key: 'bottom_width', label: 'Bottom Width', values: { XS: 17.72, S: 18.90, M: 20.08, L: 21.26, XL: 22.44, XXL: 23.62 } },
                { key: 'sleeve_length', label: 'Sleeve Length', values: { XS: 11.81, S: 12.60, M: 13.39, L: 14.17, XL: 14.96, XXL: 15.75 } },
                { key: 'armhole', label: 'Armhole', values: { XS: 11.81, S: 12.40, M: 12.99, L: 13.58, XL: 14.17, XXL: 14.76 } },
                { key: 'sleeve_opening', label: 'Sleeve Opening', values: { XS: 7.09, S: 7.28, M: 7.48, L: 7.68, XL: 7.87, XXL: 8.07 } },
                { key: 'neck_rib_length', label: 'Neck Rib Length', values: { XS: 0.79, S: 0.79, M: 0.79, L: 0.79, XL: 0.79, XXL: 0.79 } },
                { key: 'neck_opening', label: 'Neck Opening', values: { XS: 7.09, S: 7.09, M: 7.09, L: 7.09, XL: 7.09, XXL: 7.09 } },
                { key: 'front_panel_width_top', label: 'Front Panel Width Top', values: { XS: 5.51, S: 5.71, M: 5.91, L: 6.10, XL: 6.30, XXL: 6.50 } }
            ]
        }
    };

    const DEFAULT_VARIANT_KEY = 'regularfit';
    const IN_TO_CM = 2.54;

    /* ═══════════════════════════════════════════════════════
       STATE
       ═══════════════════════════════════════════════════════ */

    const state = {
        variantKey: null,
        unit: 'in', // 'in' | 'cm' — inches is the default per spec
        selectedSizes: new Set(SIZES),
        rows: [],   // working copy of the active variant's rows (canonical inches)
        eventsBound: false
    };

    let els = {};

    /* ═══════════════════════════════════════════════════════
       DOM REFERENCES
       ═══════════════════════════════════════════════════════ */

    function cacheElements() {
        els.panel = document.querySelector('.tp-panel[data-panel="measurements"]');
        if (!els.panel) return false;

        els.image = document.getElementById('tp-ms-image');
        els.imagePlaceholder = document.getElementById('tp-ms-image-placeholder');

        els.unitToggle = document.getElementById('tp-ms-unit-toggle');
        els.unitButtons = els.unitToggle ? els.unitToggle.querySelectorAll('.tp-ms-toggle-btn') : [];
        els.slider = document.getElementById('tp-ms-toggle-slider');
        els.unitLabel = document.getElementById('tp-ms-unit-label');

        els.sizesWrap = document.getElementById('tp-ms-sizes');

        els.tableHead = document.getElementById('tp-ms-table-head');
        els.tableBody = document.getElementById('tp-ms-table-body');

        return true;
    }

    /* ═══════════════════════════════════════════════════════
       UTILITIES
       ═══════════════════════════════════════════════════════ */

    function roundTo(num, decimals) {
        const factor = Math.pow(10, decimals);
        return Math.round((num + Number.EPSILON) * factor) / factor;
    }

    function inToCm(v) {
        return roundTo(v * IN_TO_CM, 2);
    }

    function cmToIn(v) {
        return roundTo(v / IN_TO_CM, 2);
    }

    function cloneRows(rows) {
        return rows.map(r => ({ key: r.key, label: r.label, values: { ...r.values } }));
    }

    /**
     * Converts a 0-based row index into a spreadsheet-style letter
     * label: 0→A, 1→B, ... 25→Z, 26→AA, 27→AB, etc. Rows only go up
     * to 9 today, but this stays correct if more are added later.
     */
    function letterForIndex(index) {
        let n = index + 1;
        let out = '';
        while (n > 0) {
            const rem = (n - 1) % 26;
            out = String.fromCharCode(65 + rem) + out;
            n = Math.floor((n - 1) / 26);
        }
        return out;
    }

    /**
     * Reads the variant off the builder header populated by
     * techpeck.js (populateBuilderHeader). Falls back to the
     * front image filename, since images are named after the
     * variant (e.g. boxyfit-front-techpeck.png).
     */
    function detectVariantKey() {
        const variantEl = document.getElementById('tp-product-variant');
        const text = variantEl ? variantEl.textContent.trim().toLowerCase() : '';
        if (text.includes('boxy')) return 'boxyfit';
        if (text.includes('raglan') || text.includes('raglon')) return 'raglonfit';
        if (text.includes('polo')) return 'polofit';
        if (text.includes('regular')) return 'regularfit';

        const imgEl = document.getElementById('tp-product-img-front');
        const src = imgEl ? (imgEl.getAttribute('src') || '').toLowerCase() : '';
        if (src.includes('boxy')) return 'boxyfit';
        if (src.includes('raglan') || src.includes('raglon')) return 'raglonfit';
        if (src.includes('polo')) return 'polofit';
        if (src.includes('regular')) return 'regularfit';

        return DEFAULT_VARIANT_KEY;
    }

    /* ═══════════════════════════════════════════════════════
       IMAGE
       ═══════════════════════════════════════════════════════ */

    function updateImage(src, label) {
        if (!els.image) return;

        if (!src) {
            els.image.style.display = 'none';
            if (els.imagePlaceholder) els.imagePlaceholder.style.display = 'flex';
            return;
        }

        els.image.onerror = function () {
            this.style.display = 'none';
            if (els.imagePlaceholder) els.imagePlaceholder.style.display = 'flex';
        };
        els.image.src = src;
        els.image.alt = label ? label + ' measurement diagram' : 'Measurement diagram';
        els.image.style.display = '';
        if (els.imagePlaceholder) els.imagePlaceholder.style.display = 'none';
    }

    /* ═══════════════════════════════════════════════════════
       SIZE PICKER
       ═══════════════════════════════════════════════════════ */

    function renderSizeCheckboxes() {
        if (!els.sizesWrap) return;

        els.sizesWrap.innerHTML = SIZES.map(size => {
            const id = 'tp-ms-size-' + size.toLowerCase();
            const checked = state.selectedSizes.has(size);
            return `
                <label class="tp-ms-size-chip${checked ? ' checked' : ''}" for="${id}">
                    <input type="checkbox" id="${id}" value="${size}" ${checked ? 'checked' : ''}>
                    <span>${size}</span>
                </label>
            `;
        }).join('');

        els.sizesWrap.querySelectorAll('input[type="checkbox"]').forEach(cb => {
            cb.addEventListener('change', function () {
                const size = this.value;
                if (this.checked) {
                    state.selectedSizes.add(size);
                } else {
                    state.selectedSizes.delete(size);
                }
                this.closest('.tp-ms-size-chip').classList.toggle('checked', this.checked);
                renderTable();
            });
        });
    }

    function visibleSizes() {
        return SIZES.filter(s => state.selectedSizes.has(s));
    }

    /* ═══════════════════════════════════════════════════════
       TABLE
       ═══════════════════════════════════════════════════════ */

    function renderTable() {
        if (!els.tableHead || !els.tableBody) return;

        const sizes = visibleSizes();

        els.tableHead.innerHTML = '<th>Measurement</th>' +
            sizes.map(s => `<th>${s}</th>`).join('');

        if (sizes.length === 0) {
            els.tableBody.innerHTML =
                `<tr><td style="text-align:center;color:var(--text-light);padding:24px;">Select at least one size above to edit measurements.</td></tr>`;
            return;
        }

        els.tableBody.innerHTML = state.rows.map((row, index) => {
            const cells = sizes.map(size => {
                const inchVal = row.values[size] ?? 0;
                const displayVal = state.unit === 'cm' ? inToCm(inchVal) : roundTo(inchVal, 2);
                return `<td><input type="number" step="0.01" class="tp-ms-cell-input" data-row="${row.key}" data-size="${size}" value="${displayVal.toFixed(2)}"></td>`;
            }).join('');
            return `<tr><td class="tp-ms-row-label"><span class="tp-ms-row-badge">${letterForIndex(index)}</span>${row.label}</td>${cells}</tr>`;
        }).join('');

        els.tableBody.querySelectorAll('.tp-ms-cell-input').forEach(input => {
            input.addEventListener('change', handleCellChange);
        });
    }

    function handleCellChange(e) {
        const input = e.target;
        const rowKey = input.dataset.row;
        const size = input.dataset.size;

        let val = parseFloat(input.value);
        if (isNaN(val)) val = 0;
        val = roundTo(val, 2);

        // Whatever unit is currently shown, convert back to the
        // canonical inches value before storing.
        const inchVal = state.unit === 'cm' ? cmToIn(val) : val;

        const row = state.rows.find(r => r.key === rowKey);
        if (row) row.values[size] = inchVal;

        // Re-format so the field always shows a clean 2-decimal value.
        input.value = val.toFixed(2);
    }

    /* ═══════════════════════════════════════════════════════
       UNIT TOGGLE
       ═══════════════════════════════════════════════════════ */

    function setUnit(unit) {
        if (unit !== 'in' && unit !== 'cm') return;
        state.unit = unit;

        els.unitButtons.forEach(btn => {
            btn.classList.toggle('active', btn.dataset.unit === unit);
        });
        if (els.slider) {
            els.slider.classList.toggle('tp-ms-slider-right', unit === 'cm');
        }
        if (els.unitLabel) {
            els.unitLabel.textContent = unit === 'cm' ? 'centimeters' : 'inches';
        }

        // Re-render so every cell converts to the newly selected unit.
        renderTable();
    }

    /* ═══════════════════════════════════════════════════════
       VARIANT LOADING
       ═══════════════════════════════════════════════════════ */

    function buildForVariant(variantKey) {
        const set = MEASUREMENT_SETS[variantKey] || MEASUREMENT_SETS[DEFAULT_VARIANT_KEY];
        state.variantKey = MEASUREMENT_SETS[variantKey] ? variantKey : DEFAULT_VARIANT_KEY;
        state.rows = cloneRows(set.rows);
        state.selectedSizes = new Set(SIZES);

        updateImage(set.image, set.label);
        renderSizeCheckboxes();
        setUnit('in'); // inches is always the default when a variant (re)loads
    }

    /* ═══════════════════════════════════════════════════════
       EVENTS
       ═══════════════════════════════════════════════════════ */

    function bindEvents() {
        if (state.eventsBound) return;

        if (els.unitButtons && els.unitButtons.length) {
            els.unitButtons.forEach(btn => {
                btn.addEventListener('click', () => setUnit(btn.dataset.unit));
            });
        }

        state.eventsBound = true;
    }

    /* ═══════════════════════════════════════════════════════
       PUBLIC API — called by techpeck.js
       ═══════════════════════════════════════════════════════ */

    function init() {
        const ready = cacheElements();
        if (!ready) return; // panel not in the DOM (shouldn't happen, but stay safe)

        bindEvents();

        const detected = detectVariantKey();

        if (detected !== state.variantKey) {
            // Variant changed (or first load) — rebuild from defaults.
            buildForVariant(detected);
        } else if (!els.tableBody.children.length) {
            // Safety net: table hasn't been rendered yet for some reason.
            buildForVariant(detected);
        } else {
            // Same variant, same data — just make sure the diagram is in sync.
            const set = MEASUREMENT_SETS[state.variantKey];
            if (set) updateImage(set.image, set.label);
        }
    }

    function getData() {
        return {
            variant: state.variantKey,
            unit: state.unit,
            selectedSizes: Array.from(state.selectedSizes),
            measurements: state.rows.map(r => ({
                key: r.key,
                label: r.label,
                values_in: { ...r.values }
            }))
        };
    }

    window.TPStep2 = { init, getData };

})();