/**
 * resources/js/step-7.js
 * ─────────────────────────────────────────────────────────
 * Tech Pack Builder — Construction step
 *
 * Exposes a single global module: window.TPStep7
 * Loaded via @vite(['resources/js/step-7.js']) in techpeck.blade.php.
 *
 * NOTE ON NUMBERING: this module is called TPStep7 to avoid renaming
 * any of the existing TPStep1..TPStep6 modules. WHERE this step
 * visually appears in the builder (currently 4th, right after Trims)
 * is controlled entirely by include order in techpeck.blade.php and
 * state.tabIds/tabNames in techpeck.js.
 *
 * WHAT THIS STEP DOES
 * ────────────────────
 * Left side  → the selected product's front photo with numbered/lettered
 *              pins placed on top of the construction points relevant to
 *              that product (neckline, shoulder, side seam, hem, pockets…)
 * Right side → the same points listed as an "Annotation" list — each row
 *              shows the label + whichever stitch the user has assigned,
 *              or a "Tap to select" placeholder if nothing is picked yet.
 * Click either a pin or a right-side row → opens a popup with the full
 * stitch catalog (image + name) for that product's category (Topwear /
 * Bottomwear). Clicking a stitch card assigns it to that point and closes
 * the popup.
 *
 * Called from techpeck.js:
 *   - TPStep7.init()             → whenever this tab becomes active
 *   - TPStep7.setProductType()   → right after the intake form is submitted
 *   - TPStep7.setProductImage()  → right after the intake form is submitted
 *   - TPStep7.getData()          → when saving the tech pack
 *
 * Markup lives in: resources/views/techpeck-partials/step-7.blade.php
 * ─────────────────────────────────────────────────────────
 */

window.TPStep7 = (function () {

    /* ═══════════════════════════════════════════════════════
       STITCH CATALOG
       Every image below lives in /images/<name>.png — filenames
       match exactly what design provided.
       ═══════════════════════════════════════════════════════ */

    const TOPWEAR_STITCHES = [
        // ── General stitching (relevant everywhere on a topwear garment) ──
        {
            key: 'single_needle_topstitch',
            name: 'Single-Needle Top Stitch',
            img: '/images/single-needle-stitch.png',
            group: 'general',
            code: '301',
            desc: 'Used for general stitching and decorative top stitching.'
        },
        {
            key: 'double_needle_topstitch',
            name: 'Double-Needle Top Stitch',
            img: '/images/double-needle-topstitch.png',
            group: 'general',
            code: '602',
            desc: 'Used on hems, cuffs and waistbands for durability and a clean look.'
        },
        {
            key: 'cover_stitch_flatlock',
            name: 'Cover Stitch (Flatlock)',
            img: '/images/flat-lock.png',
            group: 'general',
            code: '605/607',
            desc: 'Used for hemming and seaming — provides stretch and durability.'
        },
        {
            key: 'overlock_3thread',
            name: 'Overlock (3 Thread)',
            img: '/images/3-thread.png',
            group: 'general',
            code: '504',
            desc: 'Used to finish raw edges and prevent fraying — neat inside finish.'
        },
        {
            key: 'flatlock_seam',
            name: 'FlatLock Seam',
            img: '/images/flatlock-seam.png',
            group: 'general',
            code: '514',
            desc: 'Strong, flat seam used in activewear to prevent chafing.'
        },
        {
            key: 'chain_stitch_hem',
            name: 'Chain Stitch (Hem Stitch)',
            img: '/images/Hem-stich.png',
            group: 'general',
            code: '401',
            desc: 'Used for hemming T-shirts and lightweight knits — allows better stretch.'
        },

        // ── Special / product-specific stitching ──
        {
            key: 'raglan_seam',
            name: 'Raglan Seam',
            img: '/images/raglan-seam.png',
            group: 'special',
            usedFor: ['T-Shirt', 'Longsleeve shirt', 'Sweatshirt'],
            desc: 'Seam runs from neckline to underarm in one piece — ease and style.'
        },
        {
            key: 'binding_tape',
            name: 'Binding Tape',
            img: '/images/binding-tape.png',
            group: 'special',
            usedFor: ['T-Shirt', 'V Neck', 'Tank top'],
            desc: 'Used to finish the neckline for durability and a clean appearance.'
        },
        {
            key: 'shoulder_taping',
            name: 'Shoulder Taping',
            img: '/images/shoulder-taping.png',
            group: 'special',
            usedFor: ['T-Shirt', 'Hoodie', 'Sweatshirt', 'Zip hoodie'],
            desc: 'Taping on the shoulder seam prevents stretching and keeps shape.'
        },
        {
            key: 'rib_waistband_attachment',
            name: 'Waistband / Rib Attachment',
            img: '/images/rib-binding.png',
            group: 'special',
            usedFor: ['Hoodie', 'Sweatshirt', 'Zip hoodie'],
            desc: 'Rib binding attached at the hem — used as a hoodie waistband for elasticity.'
        },
        {
            key: 'cuff_attachment',
            name: 'Cuff Attachment',
            img: '/images/cuff-attachment.png',
            group: 'special',
            usedFor: ['Hoodie', 'Sweatshirt', 'Zip hoodie'],
            desc: 'Elastic rib cuff attached to the sleeve opening for a snug, comfortable fit.'
        },
        {
            key: 'kangaroo_pocket',
            name: 'Kangaroo Pocket Stitch',
            img: '/images/kangroo-pocket-stitch.png',
            group: 'special',
            usedFor: ['Hoodie', 'Zip hoodie'],
            desc: 'Pocket edges are top stitched and bartacked for strength and durability.'
        },
        {
            key: 'hood_attachment',
            name: 'Hood Attachment',
            img: '/images/hood-attachment.png',
            group: 'special',
            usedFor: ['Hoodie', 'Zip hoodie'],
            desc: 'Hood joined with cover stitch for strength.'
        },
        {
            key: 'crew_neck_finish',
            name: 'Crew Neck Finish',
            img: '/images/crew-neck.png',
            group: 'special',
            usedFor: ['T-Shirt', 'Sweatshirt'],
            desc: 'Rib crew neck with clean cover stitching.'
        },
        {
            key: 'v_neck_finish',
            name: 'V-Neck Finish',
            img: '/images/v-neck.png',
            group: 'special',
            usedFor: ['V Neck'],
            desc: 'V neck with a clean rib edge finish.'
        },
        {
            key: 'wristband_rib',
            name: 'Wristband Rib',
            img: '/images/wristband-rib.png',
            group: 'special',
            usedFor: ['Hoodie', 'Sweatshirt', 'Zip hoodie'],
            desc: 'Rib attached at the sleeve end with stretch for comfort and fit.'
        }
    ];

    const BOTTOMWEAR_STITCHES = [
        // ── General stitching ──
        {
            key: 'plain_seam',
            name: 'Plain Seam',
            img: '/images/plain-seam.png',
            group: 'general',
            code: '301',
            desc: 'Standard seam for general construction.'
        },
        {
            key: 'overlock_seam',
            name: 'Overlock Seam',
            img: '/images/overlockseam.png',
            group: 'general',
            code: '504/514',
            desc: 'Overlock for durability and a clean finish.'
        },
        {
            key: 'flatlock_seam_b',
            name: 'Flatlock Seam',
            img: '/images/flatlock-seam.png',
            group: 'general',
            code: '514',
            desc: 'Flat, strong and comfortable seam.'
        },
        {
            key: 'french_seam',
            name: 'French Seam',
            img: '/images/french-seam.png',
            group: 'general',
            desc: 'Enclosed seam for a premium finish.'
        },
        {
            key: 'bound_seam',
            name: 'Bound Seam',
            img: '/images/bound-seam.png',
            group: 'general',
            desc: 'Bound edge for a clean and durable inside finish.'
        },
        {
            key: 'felled_seam',
            name: 'Felled Seam',
            img: '/images/felled-seam.png',
            group: 'general',
            desc: 'Strong seam with an enclosed raw edge.'
        },
        {
            key: 'single_needle_hem',
            name: 'Single Needle Hem',
            img: '/images/single-needle-hem.png',
            group: 'general',
            desc: 'Clean hem with single needle stitching.'
        },
        {
            key: 'double_needle_hem',
            name: 'Double Needle Hem',
            img: '/images/double-needle-hem.png',
            group: 'general',
            code: '602',
            desc: 'Durable hem with double needle stitching.'
        },
        {
            key: 'cover_stitch_hem',
            name: 'Cover Stitch Hem',
            img: '/images/cover-stich-hem.png',
            group: 'general',
            code: '605',
            desc: 'Professional finish with cover stitching.'
        },
        {
            key: 'rib_hem',
            name: 'Rib Hem',
            img: '/images/rib-hem.png',
            group: 'general',
            desc: 'Rib attached at the hem for a better fit — used as a jogger/sweatpant waistband or ankle cuff.'
        },

        // ── Pockets / special ──
        {
            key: 'side_pocket',
            name: 'Side Pocket',
            img: '/images/side-pocket.png',
            group: 'special',
            usedFor: ['Sweat pants', 'Joggers', 'Sweat shorts'],
            desc: 'Regular side pocket with clean finish.'
        },
        {
            key: 'back_pocket',
            name: 'Back Pocket',
            img: '/images/back-pocket.png',
            group: 'special',
            usedFor: ['Sweat pants', 'Joggers'],
            desc: 'Patch pocket on the back with top stitch.'
        },
        {
            key: 'zipper_pocket',
            name: 'Zipper Pocket',
            img: '/images/zipper-pocket.png',
            group: 'special',
            usedFor: ['Sweat pants', 'Joggers'],
            desc: 'Zipper pocket for secure storage.'
        },
        {
            key: 'cargo_pocket',
            name: 'Cargo Pocket',
            img: '/images/cargo-pocket.png',
            group: 'special',
            usedFor: ['Sweat pants', 'Joggers'],
            desc: 'Cargo pocket with flap and stitch.'
        }
    ];

    const STITCH_CATALOG = {
        topwear: TOPWEAR_STITCHES,
        bottomwear: BOTTOMWEAR_STITCHES
    };

    /* ═══════════════════════════════════════════════════════
       PRODUCT TYPE → CATEGORY
       Keys match PRODUCT_VARIANTS in techpeck.js exactly.
       ═══════════════════════════════════════════════════════ */

    const PRODUCT_TYPE_CATEGORY = {
        'T-Shirt': 'topwear',
        'Longsleeve shirt': 'topwear',
        'Hoodie': 'topwear',
        'Polo': 'topwear',
        'Zip hoodie': 'topwear',
        'V Neck': 'topwear',
        'Tank top': 'topwear',
        'Drop Shoulder': 'topwear',
        'Sweatshirt': 'topwear',
        'Other': 'topwear',
        'Sweat shorts': 'bottomwear',
        'Sweat pants': 'bottomwear',
        'Joggers': 'bottomwear'
    };

    /* ═══════════════════════════════════════════════════════
       CONSTRUCTION POINTS
       x / y are percentages positioned over the product's front
       photo (the same image shown in the builder header / step 1).
       Tweak these per product once real photos are final — they're
       intentionally generic so every product type "just works".
       ═══════════════════════════════════════════════════════ */

    const GENERIC_TOP_POINTS = [
        { id: 'A', label: 'Neckline finish', x: 50, y: 8 },
        { id: 'B', label: 'Shoulder seam', x: 30, y: 15 },
        { id: 'C', label: 'Armhole seam', x: 21, y: 26 },
        { id: 'D', label: 'Sleeve hem', x: 12, y: 40 },
        { id: 'E', label: 'Side seam', x: 20, y: 62 },
        { id: 'F', label: 'Sleeve hem (opposite)', x: 88, y: 40 },
        { id: 'G', label: 'Bottom hem', x: 50, y: 93 }
    ];

    const HOODIE_POINTS = [
        { id: 'A', label: 'Hood attachment', x: 50, y: 6 },
        { id: 'B', label: 'Shoulder seam', x: 30, y: 16 },
        { id: 'C', label: 'Armhole seam', x: 21, y: 27 },
        { id: 'D', label: 'Cuff attachment', x: 12, y: 46 },
        { id: 'E', label: 'Side seam', x: 20, y: 62 },
        { id: 'F', label: 'Kangaroo pocket', x: 50, y: 66 },
        { id: 'G', label: 'Waistband / rib hem', x: 50, y: 93 },
        { id: 'H', label: 'Sleeve seam', x: 84, y: 30 }
    ];

    const SWEATSHIRT_POINTS = [
        { id: 'A', label: 'Neck rib finish', x: 50, y: 8 },
        { id: 'B', label: 'Shoulder seam', x: 30, y: 15 },
        { id: 'C', label: 'Armhole seam', x: 21, y: 26 },
        { id: 'D', label: 'Cuff attachment', x: 12, y: 42 },
        { id: 'E', label: 'Side seam', x: 20, y: 62 },
        { id: 'F', label: 'Sleeve seam', x: 86, y: 30 },
        { id: 'G', label: 'Waistband / rib hem', x: 50, y: 93 }
    ];

    const POLO_POINTS = [
        { id: 'A', label: 'Collar attachment', x: 50, y: 8 },
        { id: 'B', label: 'Placket & button', x: 50, y: 22 },
        { id: 'C', label: 'Shoulder seam', x: 30, y: 15 },
        { id: 'D', label: 'Armhole seam', x: 21, y: 26 },
        { id: 'E', label: 'Sleeve hem', x: 12, y: 40 },
        { id: 'F', label: 'Side seam', x: 20, y: 62 },
        { id: 'G', label: 'Bottom hem', x: 50, y: 93 }
    ];

    const GENERIC_BOTTOM_POINTS = [
        { id: 'A', label: 'Waistband', x: 50, y: 8 },
        { id: 'B', label: 'Side pocket', x: 24, y: 26 },
        { id: 'C', label: 'Side seam', x: 20, y: 45 },
        { id: 'D', label: 'Back pocket', x: 72, y: 30 },
        { id: 'E', label: 'Inseam', x: 50, y: 55 },
        { id: 'F', label: 'Leg hem', x: 50, y: 93 }
    ];

    const JOGGERS_POINTS = [
        { id: 'A', label: 'Waistband', x: 50, y: 8 },
        { id: 'B', label: 'Side pocket', x: 24, y: 26 },
        { id: 'C', label: 'Side seam', x: 20, y: 45 },
        { id: 'D', label: 'Back pocket', x: 72, y: 30 },
        { id: 'E', label: 'Inseam', x: 50, y: 55 },
        { id: 'F', label: 'Ankle cuff / rib hem', x: 50, y: 93 }
    ];

    const POINTS_BY_TYPE = {
        'Hoodie': HOODIE_POINTS,
        'Zip hoodie': HOODIE_POINTS,
        'Sweatshirt': SWEATSHIRT_POINTS,
        'Polo': POLO_POINTS,
        'Joggers': JOGGERS_POINTS
    };

    function getPointsForType(productType) {
        const category = PRODUCT_TYPE_CATEGORY[productType] || 'topwear';
        const preset = POINTS_BY_TYPE[productType];
        if (preset) return preset.map(p => ({ ...p }));
        return (category === 'bottomwear' ? GENERIC_BOTTOM_POINTS : GENERIC_TOP_POINTS).map(p => ({ ...p }));
    }

    /* ═══════════════════════════════════════════════════════
       STATE
       ═══════════════════════════════════════════════════════ */

    let state = {
        productType: null,
        category: 'topwear',
        productImg: null,
        points: [],          // [{id,label,x,y}]
        assignments: {}       // { pointId: stitchKey }
    };

    let els = {};
    let activePointId = null;

    /* ═══════════════════════════════════════════════════════
       DOM CACHING
       ═══════════════════════════════════════════════════════ */

    function cacheElements() {
        els.imageWrap = document.getElementById('tp-con-image-wrap');
        els.garmentImg = document.getElementById('tp-con-garment-img');
        els.pinsLayer = document.getElementById('tp-con-pins');
        els.list = document.getElementById('tp-con-list');
        els.modalRoot = document.getElementById('tp-con-modal-root');
        els.emptyState = document.getElementById('tp-con-empty');
    }

    function findStitch(key) {
        if (!key) return null;
        const list = STITCH_CATALOG[state.category] || [];
        return list.find(s => s.key === key) || null;
    }

    /* ═══════════════════════════════════════════════════════
       PUBLIC: PRODUCT SYNC (called from techpeck.js)
       ═══════════════════════════════════════════════════════ */

    function setProductType(productType) {
        if (!productType) {
            state.productType = null;
            state.category = 'topwear';
            state.points = [];
            state.assignments = {};
            render();
            return;
        }

        const sameType = state.productType === productType;
        state.productType = productType;
        state.category = PRODUCT_TYPE_CATEGORY[productType] || 'topwear';
        state.points = getPointsForType(productType);

        // Reset assignments when the product type actually changes so a
        // stale stitch from a different garment can't linger.
        if (!sameType) {
            state.assignments = {};
        }

        render();
    }

    function setProductImage(imgSrc) {
        state.productImg = imgSrc || null;
        render();
    }

    /* ═══════════════════════════════════════════════════════
       PUBLIC: LIFECYCLE
       ═══════════════════════════════════════════════════════ */

    function init() {
        cacheElements();
        render();
    }

    function reset() {
        state.assignments = {};
        render();
    }

    function getData() {
        return {
            productType: state.productType,
            category: state.category,
            points: state.points.map(p => {
                const stitch = findStitch(state.assignments[p.id]);
                return {
                    id: p.id,
                    label: p.label,
                    stitchKey: stitch ? stitch.key : null,
                    stitchName: stitch ? stitch.name : null,
                    stitchImg: stitch ? stitch.img : null
                };
            })
        };
    }

    /* ═══════════════════════════════════════════════════════
       RENDER — image pins + right-hand annotation list
       ═══════════════════════════════════════════════════════ */

    function render() {
        if (!els.pinsLayer || !els.list) return;

        // Garment image
        if (els.garmentImg) {
            if (state.productImg) {
                els.garmentImg.src = state.productImg;
                els.garmentImg.style.display = '';
                if (els.imageWrap) els.imageWrap.classList.remove('tp-con-img-placeholder');
            } else {
                els.garmentImg.removeAttribute('src');
                els.garmentImg.style.display = 'none';
                if (els.imageWrap) els.imageWrap.classList.add('tp-con-img-placeholder');
            }
        }

        // Empty state (no product selected yet)
        if (els.emptyState) {
            els.emptyState.style.display = state.points.length ? 'none' : 'flex';
        }

        // Pins
        els.pinsLayer.innerHTML = '';
        state.points.forEach(point => {
            const stitch = findStitch(state.assignments[point.id]);
            const pin = document.createElement('button');
            pin.type = 'button';
            pin.className = 'tp-con-pin' + (stitch ? ' assigned' : '');
            pin.style.left = point.x + '%';
            pin.style.top = point.y + '%';
            pin.setAttribute('aria-label', point.label);
            pin.title = point.label + (stitch ? ' — ' + stitch.name : '');
            pin.textContent = point.id;
            pin.addEventListener('click', () => openStitchModal(point.id));
            els.pinsLayer.appendChild(pin);
        });

        // Right-hand annotation list
        els.list.innerHTML = '';
        state.points.forEach(point => {
            const stitch = findStitch(state.assignments[point.id]);

            const row = document.createElement('div');
            row.className = 'tp-con-row';
            row.dataset.pointId = point.id;

            row.innerHTML = `
                <div class="tp-con-row-badge">${point.id}</div>
                <div class="tp-con-row-thumb${stitch ? '' : ' empty'}">
                    ${stitch
                        ? `<img src="${stitch.img}" alt="${stitch.name}" onerror="this.style.display='none'">`
                        : ''}
                </div>
                <div class="tp-con-row-text">
                    <div class="tp-con-row-label">${point.label}</div>
                    <div class="tp-con-row-value${stitch ? '' : ' placeholder'}">
                        ${stitch ? stitch.name : 'Tap to select a stitch'}
                    </div>
                </div>
                <div class="tp-con-row-arrow">›</div>
            `;

            row.addEventListener('click', () => openStitchModal(point.id));
            els.list.appendChild(row);
        });
    }

    /* ═══════════════════════════════════════════════════════
       STITCH PICKER MODAL
       ═══════════════════════════════════════════════════════ */

    function closeModal() {
        if (els.modalRoot) els.modalRoot.innerHTML = '';
        activePointId = null;
        document.removeEventListener('keydown', handleModalKeydown);
    }

    function handleModalKeydown(e) {
        if (e.key === 'Escape') closeModal();
    }

    function openStitchModal(pointId) {
        if (!els.modalRoot) return;
        activePointId = pointId;

        const point = state.points.find(p => p.id === pointId);
        if (!point) return;

        const catalog = STITCH_CATALOG[state.category] || [];
        const generalStitches = catalog.filter(s => s.group === 'general');
        const specialStitches = catalog.filter(s => s.group === 'special')
            .sort((a, b) => {
                const aRec = a.usedFor && a.usedFor.includes(state.productType) ? 0 : 1;
                const bRec = b.usedFor && b.usedFor.includes(state.productType) ? 0 : 1;
                return aRec - bRec;
            });

        const currentKey = state.assignments[point.id] || null;

        const overlay = document.createElement('div');
        overlay.className = 'tp-con-modal-overlay';
        overlay.addEventListener('click', (e) => {
            if (e.target === overlay) closeModal();
        });

        overlay.innerHTML = `
            <div class="tp-con-modal" role="dialog" aria-modal="true">
                <div class="tp-con-modal-head">
                    <div>
                        <h4>Select stitch — ${point.id}. ${point.label}</h4>
                        <p>Choose the stitch type to use at this point.</p>
                    </div>
                    <button type="button" class="tp-con-modal-close" aria-label="Close">&times;</button>
                </div>
                <div class="tp-con-modal-body">
                    ${sectionHtml('General Stitching', generalStitches, currentKey)}
                    ${specialStitches.length ? sectionHtml('Special Construction', specialStitches, currentKey, state.productType) : ''}
                </div>
                ${currentKey ? `<div class="tp-con-modal-foot"><button type="button" class="btn-outline" id="tp-con-clear-btn">Clear selection</button></div>` : ''}
            </div>
        `;

        els.modalRoot.innerHTML = '';
        els.modalRoot.appendChild(overlay);

        overlay.querySelector('.tp-con-modal-close').addEventListener('click', closeModal);

        const clearBtn = overlay.querySelector('#tp-con-clear-btn');
        if (clearBtn) {
            clearBtn.addEventListener('click', () => {
                delete state.assignments[point.id];
                closeModal();
                render();
            });
        }

        overlay.querySelectorAll('.tp-con-stitch-card').forEach(card => {
            card.addEventListener('click', () => {
                const key = card.dataset.stitchKey;
                state.assignments[point.id] = key;
                closeModal();
                render();
            });
        });

        document.addEventListener('keydown', handleModalKeydown);
    }

    function sectionHtml(title, stitches, currentKey, productType) {
        const cards = stitches.map(s => {
            const recommended = productType && s.usedFor && s.usedFor.includes(productType);
            return `
                <div class="tp-con-stitch-card${s.key === currentKey ? ' selected' : ''}" data-stitch-key="${s.key}" role="button" tabindex="0">
                    ${recommended ? '<div class="tp-con-stitch-badge">Recommended</div>' : ''}
                    <div class="tp-con-stitch-img">
                        <img src="${s.img}" alt="${s.name}" loading="lazy" onerror="this.style.display='none'">
                    </div>
                    <div class="tp-con-stitch-name">${s.name}${s.code ? ` <span class="tp-con-stitch-code">${s.code}</span>` : ''}</div>
                    <div class="tp-con-stitch-desc">${s.desc}</div>
                </div>
            `;
        }).join('');

        return `
            <div class="tp-con-modal-section">
                <h5>${title}</h5>
                <div class="tp-con-stitch-grid">${cards}</div>
            </div>
        `;
    }

    /* ═══════════════════════════════════════════════════════
       BOOT
       ═══════════════════════════════════════════════════════ */

    document.addEventListener('DOMContentLoaded', init);

    return {
        init,
        reset,
        getData,
        setProductType,
        setProductImage
    };
})();