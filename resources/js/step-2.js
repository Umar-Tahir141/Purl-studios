/**
 * resources/js/step-2.js
 * ─────────────────────────────────────────────────────────
 * Tech Pack Builder — Step 2: Size Chart
 *
 * Exposes a single global module: window.TPStep2
 * Loaded via @vite([...]) in techpeck.blade.php. Called from
 * resources/js/techpeck.js:
 *   - TPStep2.init()       → on first page load
 *   - TPStep2.reset()      → every time a new tech pack is opened
 *   - TPStep2.getPayload() → when saving the tech pack
 *
 * Markup lives in: resources/views/techpeck-partials/step-2.blade.php
 * That file only provides an empty mount point (#tp-step2-content) —
 * all HTML for this step is generated here, same pattern as
 * resources/js/step-1.js.
 * ─────────────────────────────────────────────────────────
 */

window.TPStep2 = (function () {

    // ── State ───────────────────────────────────────────────
    let rows = []; // TODO: shape this once the Size Chart UI is designed
                   // e.g. { size: 'S', chest: '', length: '', sleeve: '' }

    // ── Public: lifecycle ──────────────────────────────────

    function init() {
        rows = [];
        render();
    }

    /** Call whenever a fresh tech pack is opened so Step 2 starts clean */
    function reset() {
        init();
    }

    /** Data handed to saveTechPack() in techpeck.js */
    function getPayload() {
        return rows;
    }

    // ── Rendering ───────────────────────────────────────────

    function render() {
        const container = document.getElementById('tp-step2-content');
        if (!container) return; // Step 2 markup not mounted yet

        // Placeholder "in development" state — replace with the real
        // size-chart grid/table UI when this step is built out.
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