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
 * is controlled entirely by:
 *   - include order in techpeck.blade.php (step-7 is included 4th)
 *   - state.stepModules in techpeck.js (maps tab position → module)
 * This file itself doesn't need to know or care what position it's
 * shown in.
 *
 * Called from techpeck.js:
 *   - TPStep7.init()      → whenever this tab becomes active
 *   - TPStep7.getData()   → when saving the tech pack
 *
 * Markup lives in: resources/views/techpeck-partials/step-7.blade.php
 *
 * This currently holds a small starter field set (seam type, stitch
 * type, notes). Replace/extend `fieldsHtml()` below with whatever
 * real Construction fields are needed — the same select/placement
 * patterns used in step-1.js can be reused here if this step ends up
 * needing repeatable rows too.
 * ─────────────────────────────────────────────────────────
 */

window.TPStep7 = (function () {

    // ── State ───────────────────────────────────────────────
    let data = {
        seamType: '',
        stitchType: '',
        notes: '',
    };

    // ── Public: lifecycle ──────────────────────────────────

    function init() {
        // Re-sync the DOM with current state in case this step is
        // revisited after being filled in earlier.
        syncFieldsFromState();
    }

    /** Call whenever a fresh tech pack is opened so this step starts clean. */
    function reset() {
        data = { seamType: '', stitchType: '', notes: '' };
        syncFieldsFromState();
    }

    /** Data handed to saveTechPack() in techpeck.js */
    function getData() {
        return { ...data };
    }

    // ── Public: field updates ──────────────────────────────

    function updateField(field, value) {
        data[field] = value;
    }

    // ── Rendering helpers ───────────────────────────────────

    function syncFieldsFromState() {
        const seamEl = document.getElementById('tp-con-seam-type');
        const stitchEl = document.getElementById('tp-con-stitch-type');
        const notesEl = document.getElementById('tp-con-notes');

        if (seamEl) seamEl.value = data.seamType || '';
        if (stitchEl) stitchEl.value = data.stitchType || '';
        if (notesEl) notesEl.value = data.notes || '';
    }

    // ── Boot ────────────────────────────────────────────────
    document.addEventListener('DOMContentLoaded', init);

    return {
        init,
        reset,
        getData,
        updateField,
    };
})();