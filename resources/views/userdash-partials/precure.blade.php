 @vite(['resources/css/userdash.css'])
 <!-- ── PROCUREMENT ── -->
        <div class="panel" id="panel-procurement">
            <div class="proc-toolbar">
                <div class="search-bar" style="min-width:160px;max-width:280px;">
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="#9ca3af" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                    <input type="text" placeholder="Search by product name or order">
                </div>
                <button class="filter-pill active" onclick="setFilter(this)">All</button>
                <button class="filter-pill" onclick="setFilter(this)">Task pending</button>
                <button class="filter-pill" onclick="setFilter(this)">Chat pending</button>
                <button class="btn-primary" style="margin-left:auto;">+ Request a quote</button>
            </div>

            <div class="proc-section">
                <div class="proc-header" onclick="toggleProc(this)">
                    <div class="proc-header-left">
                        <div class="proc-name">Sampling</div>
                        <span class="count-badge">0 orders</span>
                    </div>
                    <svg class="chevron" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#9ca3af" stroke-width="2"><polyline points="6 9 12 15 18 9"/></svg>
                </div>
                <div class="proc-body">
                    <div class="empty-state">
                        <h4>No sampling orders yet!</h4>
                        <p>Request a quote first, then move to sampling.</p>
                    </div>
                </div>
            </div>

            <div class="proc-section">
                <div class="proc-header" onclick="toggleProc(this)">
                    <div class="proc-header-left">
                        <div class="proc-name">Production Quoting</div>
                        <span class="count-badge">0 orders</span>
                    </div>
                    <svg class="chevron open" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#9ca3af" stroke-width="2"><polyline points="6 9 12 15 18 9"/></svg>
                </div>
                <div class="proc-body open">
                    <div class="empty-state">
                        <h4>No quotes yet!</h4>
                        <p>Start your procurement journey by creating your first order.</p>
                    </div>
                </div>
            </div>

            

            <div class="proc-section">
                <div class="proc-header" onclick="toggleProc(this)">
                    <div class="proc-header-left">
                        <div class="proc-name">Production</div>
                        <span class="count-badge">0 orders</span>
                    </div>
                    <svg class="chevron" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#9ca3af" stroke-width="2"><polyline points="6 9 12 15 18 9"/></svg>
                </div>
                <div class="proc-body">
                    <div class="empty-state">
                        <h4>No production orders yet!</h4>
                        <p>Complete sampling to move into full production.</p>
                    </div>
                </div>
            </div>
        </div>

    </div><!-- /panels -->
</div>