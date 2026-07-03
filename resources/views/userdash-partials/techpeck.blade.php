{{-- resources/views/userdash-partials/techpeck.blade.php --}}
{{-- Included inside products.blade.php as SCREEN 4 of the products panel --}}

<div id="techpack-screen" style="display:none;">
    <div class="techpack-page">

        {{-- Header --}}
        <div class="tp-header">
            <button class="tp-back-btn" onclick="closeTechPack()">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="15 18 9 12 15 6"/></svg>
            </button>

            <div class="tp-product-card">
                <div class="tp-product-thumb" id="tp-product-thumb">
                    <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="#a78bfa" stroke-width="1.5"><path d="M12 20h9"/><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4L16.5 3.5z"/></svg>
                </div>
                <div class="tp-product-info">
                    <h2 id="tp-product-name">New Product</h2>
                    <div class="tp-product-meta">
                        <span id="tp-product-type">—</span>
                        <span class="tp-dot">•</span>
                        <span id="tp-product-gender">—</span>
                        <span class="tp-dot">•</span>
                        <span id="tp-product-collection">No collection</span>
                    </div>
                </div>
                <span class="tp-status-badge badge-draft" id="tp-status-badge">✎ Draft</span>
            </div>
        </div>

        {{-- Progress bar --}}
        <div class="tp-progress-wrap">
            <div class="tp-progress-track">
                <div class="tp-progress-fill" id="tp-progress-fill"></div>
            </div>
            <div class="tp-progress-pct" id="tp-progress-pct">0%</div>
        </div>

        {{-- Tabs --}}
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

        {{-- Panels --}}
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
/* ── TECH PACK BUILDER (scoped to this include) ── */
.techpack-page { max-width: 1100px; margin: 0 auto; padding: 20px 0 40px; }

.tp-header { display: flex; align-items: center; gap: 20px; margin-bottom: 28px; }
.tp-back-btn {
    width: 46px; height: 46px; border-radius: 50%;
    background: var(--card); border: 1px solid var(--border);
    display: flex; align-items: center; justify-content: center;
    color: var(--text-secondary); cursor: pointer; flex-shrink: 0;
}
.tp-product-card {
    flex: 1; display: flex; align-items: center; gap: 14px;
    background: var(--card); border: 1px solid var(--border); border-radius: 14px;
    padding: 14px 18px;
}
.tp-product-thumb {
    width: 52px; height: 52px; border-radius: 10px; background: var(--purple-pale);
    display: flex; align-items: center; justify-content: center; flex-shrink: 0;
    overflow: hidden;
}
.tp-product-thumb img { width: 100%; height: 100%; object-fit: contain; }
.tp-product-info { flex: 1; min-width: 0; }
.tp-product-info h2 { font-size: 18px; font-weight: 700; margin-bottom: 4px; }
.tp-product-meta { font-size: 13px; color: var(--text-secondary); display: flex; gap: 8px; }
.tp-dot { color: var(--border); }
.tp-status-badge { font-size: 11px; font-weight: 600; padding: 4px 10px; border-radius: 20px; flex-shrink: 0; }

.tp-progress-wrap { display: flex; align-items: center; gap: 12px; margin-bottom: 22px; }
.tp-progress-track { flex: 1; height: 8px; border-radius: 6px; background: var(--bg); overflow: hidden; }
.tp-progress-fill { height: 100%; background: var(--purple-main); border-radius: 6px; width: 0%; transition: width .3s ease; }
.tp-progress-pct { font-size: 12px; font-weight: 700; color: var(--purple-main); width: 40px; text-align: right; }

.tp-tabs {
    display: flex; flex-wrap: wrap; gap: 8px; margin-bottom: 22px;
    border-bottom: 1px solid var(--border); padding-bottom: 4px;
}
.tp-tab {
    display: flex; align-items: center; gap: 8px;
    padding: 9px 14px; border-radius: 10px 10px 0 0;
    border: none; background: transparent; cursor: pointer;
    font-size: 13px; font-weight: 600; color: var(--text-secondary);
    transition: background .15s, color .15s;
}
.tp-tab-num {
    width: 20px; height: 20px; border-radius: 50%;
    background: var(--bg); color: var(--text-secondary);
    font-size: 11px; display: flex; align-items: center; justify-content: center;
    flex-shrink: 0; transition: background .15s, color .15s;
}
.tp-tab.completed .tp-tab-num { background: #dcfce7; color: #16a34a; }
.tp-tab.active { color: var(--purple-main); background: var(--purple-pale); }
.tp-tab.active .tp-tab-num { background: var(--purple-main); color: #fff; }

.tp-panel { display: none; background: var(--card); border: 1px solid var(--border); border-radius: 14px; padding: 24px; }
.tp-panel.active { display: block; }
.tp-panel-head { margin-bottom: 18px; }
.tp-panel-head h3 { font-size: 17px; font-weight: 700; margin-bottom: 4px; }
.tp-panel-head p { font-size: 13px; color: var(--text-secondary); }

.tp-table-wrap { overflow-x: auto; }
.tp-table { width: 100%; border-collapse: collapse; font-size: 13px; }
.tp-table th {
    text-align: left; font-size: 11px; text-transform: uppercase; letter-spacing: .4px;
    color: var(--text-secondary); padding: 10px 12px; border-bottom: 1px solid var(--border);
}
.tp-table td { padding: 10px 12px; border-bottom: 1px solid var(--border); color: var(--text-primary); }
.tp-dev-note {
    margin-top: 14px; font-size: 12px; color: var(--text-light, #9ca3af);
    background: var(--bg); border-radius: 8px; padding: 8px 12px;
}

.tp-empty-dev { text-align: center; padding: 50px 20px; }
.tp-empty-icon {
    width: 56px; height: 56px; border-radius: 14px; background: var(--purple-pale);
    display: flex; align-items: center; justify-content: center; margin: 0 auto 14px;
}
.tp-empty-dev h4 { font-size: 15px; font-weight: 700; margin-bottom: 6px; }
.tp-empty-dev p { font-size: 13px; color: var(--text-secondary); }

.tp-footer-actions { display: flex; justify-content: space-between; margin-top: 22px; }
.tp-footer-actions button:disabled { opacity: .4; cursor: not-allowed; }

@media (max-width: 640px) {
    .tp-tabs { overflow-x: auto; flex-wrap: nowrap; }
    .tp-tab { flex-shrink: 0; }
}
</style>