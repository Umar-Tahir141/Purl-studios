 @vite(['resources/css/userdash.css'])
 <!-- ── LIBRARY ── -->
        <div class="panel" id="panel-library">
            <div class="lib-tabs">
                <div class="lib-tab active"  onclick="switchLibTab(this)">Fits</div>
                <div class="lib-tab" onclick="switchLibTab(this)">Fabrics</div>
                <div class="lib-tab" onclick="switchLibTab(this)">Trims</div>
                <div class="lib-tab" onclick="switchLibTab(this)">Labels</div>
                <div class="lib-tab" onclick="switchLibTab(this)">Packaging</div>
                <div class="lib-tab" onclick="switchLibTab(this)">Embellishments</div>
                <div class="lib-tab" onclick="switchLibTab(this)">Construction</div>
            </div>

            <div class="toolbar" style="margin-bottom:14px;">
                <div class="search-bar">
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="#9ca3af" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                    <input type="text" placeholder="Search by product name or ID">
                </div>
                <div class="view-toggle">
                    <button class="view-btn">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="8" y1="6" x2="21" y2="6"/><line x1="8" y1="12" x2="21" y2="12"/><line x1="8" y1="18" x2="21" y2="18"/><line x1="3" y1="6" x2="3.01" y2="6"/><line x1="3" y1="12" x2="3.01" y2="12"/><line x1="3" y1="18" x2="3.01" y2="18"/></svg>
                    </button>
                    <button class="view-btn active">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/></svg>
                    </button>
                </div>
            </div>

            <div class="asset-toggle">
                <button class="asset-btn" onclick="switchAsset(this)">My Assets</button>
                <button class="asset-btn active" onclick="switchAsset(this)">LWS Templates</button>
            </div>

            <div class="asset-group">
                <div class="asset-group-header" onclick="toggleCollection(this)">
                    <div class="asset-group-left">
                        <div class="asset-name">Cap</div>
                        <span class="count-badge">3 assets</span>
                    </div>
                    <svg class="chevron" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#9ca3af" stroke-width="2"><polyline points="6 9 12 15 18 9"/></svg>
                </div>
                <div class="collection-body" style="padding:0 16px 14px;">
                    <p style="font-size:13px;color:var(--text-secondary);">3 cap fits available in templates</p>
                </div>
            </div>

            <div class="asset-group">
                <div class="asset-group-header" onclick="toggleCollection(this)">
                    <div class="asset-group-left">
                        <div class="asset-name">Activewear</div>
                        <span class="count-badge">11 assets</span>
                    </div>
                    <svg class="chevron" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#9ca3af" stroke-width="2"><polyline points="6 9 12 15 18 9"/></svg>
                </div>
                <div class="collection-body" style="padding:0 16px 14px;">
                    <p style="font-size:13px;color:var(--text-secondary);">11 activewear fits available in templates</p>
                </div>
            </div>

            <div class="asset-group">
                <div class="asset-group-header" onclick="toggleCollection(this)">
                    <div class="asset-group-left">
                        <div class="asset-name">Track Jacket</div>
                        <span class="count-badge">2 assets</span>
                    </div>
                    <svg class="chevron" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#9ca3af" stroke-width="2"><polyline points="6 9 12 15 18 9"/></svg>
                </div>
                <div class="collection-body" style="padding:0 16px 14px;">
                    <p style="font-size:13px;color:var(--text-secondary);">2 track jacket fits available</p>
                </div>
            </div>

            <div class="asset-group">
                <div class="asset-group-header" onclick="toggleCollection(this)">
                    <div class="asset-group-left">
                        <div class="asset-name">Jackets</div>
                        <span class="count-badge">4 assets</span>
                    </div>
                    <svg class="chevron" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#9ca3af" stroke-width="2"><polyline points="6 9 12 15 18 9"/></svg>
                </div>
                <div class="collection-body" style="padding:0 16px 14px;">
                    <p style="font-size:13px;color:var(--text-secondary);">4 jacket fits available</p>
                </div>
            </div>
        </div>