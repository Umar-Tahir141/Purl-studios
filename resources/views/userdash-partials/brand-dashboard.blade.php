 @vite(['resources/css/userdash.css'])
 <!-- ── DASHBOARD ── -->
        <div class="panel active" id="panel-dashboard" data-turbo="false">
            <div class="stat-grid">
                <div class="stat-card">
                    <div class="stat-label">Products</div>
                    <div class="stat-value" id="productsCount">{{$productsCount}}</div>
                </div>
                <div class="stat-card">
                    <div class="stat-label">Under Review</div>
                    <div class="stat-value" id="quotationsCount">{{$quotationsCount}}</div>
                </div>
                <div class="stat-card">
                    <div class="stat-label">Sampling</div>
                    <div class="stat-value" id="samplesCount">{{$samplesCount}}</div>
                </div>
                <div class="stat-card">
                    <div class="stat-label">Production</div>
                    <div class="stat-value" id="productionCount">{{$productionCount}}</div>
                </div>
            </div>

            <!-- ── Quick Start Buttons ── -->
<div class="quick-start">
    <button class="qs-btn primary-qs" onclick="goToProducts()">
        <div class="qs-icon">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
        </div>
        <div class="qs-label">Build from scratch</div>
        <div class="qs-desc">Start with a blank product and configure every detail</div>
    </button>
    <button class="qs-btn" onclick="goToProducts()">
        <div class="qs-icon">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="var(--purple-main)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>
        </div>
        <div class="qs-label">Upload tech pack</div>
        <div class="qs-desc">Import your existing tech pack PDF</div>
    </button>
</div>

<!-- ── Upload Drop Zone (hidden by default) ── -->
<div class="upload-zone-wrapper" id="uploadZoneWrapper">
    <div class="upload-zone" id="uploadZone"
         onclick="document.getElementById('techpackInput').click()"
         ondragover="handleDragOver(event)"
         ondragleave="handleDragLeave(event)"
         ondrop="handleDrop(event)">
        <div class="upload-zone-icon">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="12" y1="18" x2="12" y2="12"/><line x1="9" y1="15" x2="12" y2="12"/><line x1="15" y1="15" x2="12" y2="12"/></svg>
        </div>
        <h4>Drop your tech pack here</h4>
        <p>or click to browse your files</p>
        <span class="pdf-badge">
            <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
            PDF only
        </span>
    </div>
    <div class="upload-progress" id="uploadProgress">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="var(--purple-main)" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
        <span class="upload-progress-name" id="uploadFileName">techpack.pdf</span>
        <span style="font-size:11px;color:var(--green);font-weight:600;">✓ Ready</span>
        <button class="upload-remove" onclick="clearUpload(event)" title="Remove">✕</button>
    </div>
    <input type="file" id="techpackInput" class="upload-file-input" accept=".pdf" onchange="handleFileSelect(event)">
</div>

           

                <div class="premium-card">
                    <h3>Individual Success<br>Premium Subscription</h3>
                    <ul>
                        <li>1 month Premium free</li>
                        <li>2 months free for students</li>
                        <li>Cancel anytime</li>
                        <li>Best deals &amp; offers monthly</li>
                    </ul>
                    <button class="subscribe-btn">Subscribe</button>
                </div>
            </div>