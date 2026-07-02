{{-- resources/views/facultydash-partials/dashboard.blade.php --}}
<div class="panel active" id="panel-dashboard">

    <div class="stat-grid">
        <div class="stat-card">
            <div class="stat-label">Total Products</div>
            <div class="stat-value">{{ $productsCount }}</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Pending / Draft</div>
            <div class="stat-value">{{ $pendingCount }}</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Complete</div>
            <div class="stat-value">{{ $completeCount }}</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Brands</div>
            <div class="stat-value">{{ $brandsCount }}</div>
        </div>
    </div>

    <div class="dash-grid">
        <div class="copilot-card">
            <div class="copilot-header">
                <div class="copilot-title">
                    <div class="copilot-icon">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2"><path d="M12 2L2 7l10 5 10-5-10-5z"/><path d="M2 17l10 5 10-5"/><path d="M2 12l10 5 10-5"/></svg>
                    </div>
                    Overview
                </div>
            </div>
            <div class="copilot-body">
                <div class="copilot-hint">
                    Head to the <strong>Products</strong> tab to review every product submitted across all brand
                    accounts. You can filter by status, name, ID, or product type, and results are paginated
                    30 per page.
                </div>
                <div class="copilot-hint">
                    The <strong>Chat</strong> tab is a placeholder for now — the live chat system will be wired
                    in here so you can message brands directly about their submissions.
                </div>
            </div>
        </div>

        <div class="premium-card">
            <h3>Faculty review queue</h3>
            <ul>
                <li>{{ $pendingCount }} products awaiting review</li>
                <li>{{ $completeCount }} products marked complete</li>
                <li>{{ $brandsCount }} active brand accounts</li>
            </ul>
        </div>
    </div>
</div>
