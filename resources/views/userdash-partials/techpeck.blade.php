{{-- resources/views/userdash-partials/techpeck.blade.php --}}
{{-- Premium Tech Pack Builder — Pure CSS Redesign (Zero JS conflicts) --}}
{{-- Included inside products.blade.php as SCREEN 4 of the products panel --}}

<div id="techpack-screen" style="display:none;">
    <div class="techpack-page">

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

                {{-- New: Front & Back images + enhanced info --}}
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
                <span class="tp-tab-num">1</span> Bill of Material
            </button>
            <button class="tp-tab" data-tab="measurements" onclick="switchTab('measurements')">
                <span class="tp-tab-num">2</span> Measurements
            </button>
            <button class="tp-tab" data-tab="washes" onclick="switchTab('washes')">
                <span class="tp-tab-num">3</span> Washes &amp; Finishes
            </button>
            <button class="tp-tab" data-tab="construction" onclick="switchTab('construction')">
                <span class="tp-tab-num">4</span> Construction
            </button>
            <button class="tp-tab" data-tab="embellishments" onclick="switchTab('embellishments')">
                <span class="tp-tab-num">5</span> Embellishments
            </button>
            <button class="tp-tab" data-tab="labels" onclick="switchTab('labels')">
                <span class="tp-tab-num">6</span> Labels
            </button>
        </div>

        {{-- ═══════════════════════════════════════
           PANELS (Original structure preserved exactly)
        ═══════════════════════════════════════ --}}
        <div class="tp-panels">

            <div class="tp-panel active" data-panel="bom">
                <div class="tp-panel-head">
                    <h3>Bill of Material</h3>
                    <p>List every fabric, trim, and component that goes into this product.</p>
                </div>
                <div class="tp-table-wrap">
                    <table class="tp-table">
                        <thead>
                            <tr><th>Component</th><th>Material</th><th>Placement</th><th>Supplier</th><th>Qty</th></tr>
                        </thead>
                        <tbody>
                            <tr><td>Main Fabric</td><td>100% Cotton Jersey, 220gsm</td><td>Body</td><td>—</td><td>1.2m</td></tr>
                            <tr><td>Ribbing</td><td>1x1 Cotton Rib</td><td>Neck / Cuffs</td><td>—</td><td>0.3m</td></tr>
                            <tr><td>Thread</td><td>Polyester Spun</td><td>All seams</td><td>—</td><td>—</td></tr>
                        </tbody>
                    </table>
                    <div class="tp-dev-note">Sample data shown — supplier & cost fields coming soon.</div>
                </div>
            </div>

            <div class="tp-panel" data-panel="measurements">
                <div class="tp-panel-head">
                    <h3>Measurements</h3>
                    <p>Point-of-measure spec by size, in centimeters.</p>
                </div>
                <div class="tp-table-wrap">
                    <table class="tp-table">
                        <thead>
                            <tr><th>POM</th><th>S</th><th>M</th><th>L</th><th>XL</th></tr>
                        </thead>
                        <tbody>
                            <tr><td>Chest width</td><td>48</td><td>51</td><td>54</td><td>57</td></tr>
                            <tr><td>Body length</td><td>68</td><td>70</td><td>72</td><td>74</td></tr>
                            <tr><td>Sleeve length</td><td>20</td><td>21</td><td>22</td><td>23</td></tr>
                        </tbody>
                    </table>
                    <div class="tp-dev-note">Sample data shown — tolerance & grading rules coming soon.</div>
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

        <div class="tp-footer-actions">
            <button class="btn-outline" id="tp-prev-btn" onclick="stepTab(-1)">← Back</button>
            <button class="btn-primary" id="tp-next-btn" onclick="stepTab(1)">Next →</button>
        </div>

    </div>
</div>{{-- /techpack-screen --}}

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
    /* background: linear-gradient(145deg, var(--card) 0%, rgba(30,30,50,0.8) 100%); */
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
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='20' height='20' viewBox='0 0 24 24' fill='none' stroke='%23a78bfa' stroke-width='1.8'%3E%3Cpath d='M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z'/%3E%3Cpolyline points='3.27 6.96 12 12.01 20.73 6.96'/%3E%3Cline x1='12' y1='22.08' x2='12' y2='12'/%3E%3C/svg%3E");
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

/* Table */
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
    border-radius: 10px;
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
    border: 1px solid var(--border);
    background: var(--card);
    color: var(--text-secondary);
}
.btn-outline:hover:not(:disabled) {
    background: var(--bg);
    color: var(--text-primary);
    border-color: var(--purple-main);
    transform: translateX(-2px);
}

.btn-primary {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 10px 20px;
    border-radius: 10px;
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
}
</style>