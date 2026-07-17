/**
 * resources/js/step-6.js
 * ─────────────────────────────────────────────────────────
 * Tech Pack Builder — Step 6: Pack of material
 *
 * Exposes a single global module: window.TPStep6
 * Loaded via @vite([...]) in techpeck.blade.php. Called from
 * resources/js/techpeck.js:
 *   - TPStep6.init()       → on first page load
 *   - TPStep6.reset()      → every time a new tech pack is opened
 *   - TPStep6.getPayload() → when saving the tech pack
 *
 * Markup lives in: resources/views/techpeck-partials/step-6.blade.php
 * That file only provides an empty mount point (#tp-step6-content) —
 * all HTML for this step is generated here, same pattern as
 * resources/js/step-1.js.
 * ─────────────────────────────────────────────────────────
 */

window.TPStep6 = (function () {

    // ── State ───────────────────────────────────────────────
    let rows = []; // TODO: shape this once the Pack of Material UI is designed
                   // e.g. { labelType: 'Main Label', material: '', placement: '' }

    // ── Public: lifecycle ──────────────────────────────────

    function init() {
        rows = [];
        render();
    }

    /** Call whenever a fresh tech pack is opened so Step 6 starts clean */
    function reset() {
        init();
    }

    /** Data handed to saveTechPack() in techpeck.js */
    function getPayload() {
        return rows;
    }

    // ── Rendering ───────────────────────────────────────────

    function render() {
        const container = document.getElementById('tp-step6-content');
        if (!container) return; // Step 6 markup not mounted yet

        // Placeholder "in development" state — replace with the real
        // labels/pack-of-material UI when this step is built out.
        container.innerHTML = `
            <div class="tp-empty-dev">
                <div class="tp-empty-icon">
                    <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="var(--purple-main)" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M12 8v4l3 3"/></svg>
                </div>
                <h4>In development</h4>
                <p>This section is being built and will be available soon.</p>
            </div>`;
    }

    // ── Boot ────────────────────────────────────────────────
    document.addEventListener('DOMContentLoaded', init);

    return {
        init,
        reset,
        getPayload,
    };
})();