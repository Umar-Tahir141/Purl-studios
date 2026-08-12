<turbo-frame id="overview-panel" data-base-url="{{ route('admin.overview') }}">

    <div class="ov-kpi-grid">
        <div class="ov-kpi-card ov-kpi-purple">
            <div class="ov-kpi-icon"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg></div>
            <div class="ov-kpi-label">Total Users</div>
            <div class="ov-kpi-value" data-kpi="total_users">{{ number_format($kpis['total_users']) }}</div>
        </div>

        <div class="ov-kpi-card ov-kpi-blue">
            <div class="ov-kpi-icon"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 10v6M2 10l10-5 10 5-10 5z"/><path d="M6 12v5c0 2 3 3 6 3s6-1 6-3v-5"/></svg></div>
            <div class="ov-kpi-label">Faculty</div>
            <div class="ov-kpi-value" data-kpi="total_faculty">{{ number_format($kpis['total_faculty']) }}</div>
        </div>

        <div class="ov-kpi-card ov-kpi-teal">
            <div class="ov-kpi-icon"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20.38 3.46 16 2a4 4 0 0 1-8 0L3.62 3.46a2 2 0 0 0-1.34 2.23l.58 3.57a1 1 0 0 0 .99.84H6v10c0 1.1.9 2 2 2h8a2 2 0 0 0 2-2V10h2.15a1 1 0 0 0 .99-.84l.58-3.57a2 2 0 0 0-1.34-2.23z"/></svg></div>
            <div class="ov-kpi-label">Products</div>
            <div class="ov-kpi-value" data-kpi="products">{{ number_format($kpis['products']) }}</div>
        </div>

        <div class="ov-kpi-card ov-kpi-amber">
            <div class="ov-kpi-icon"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="2"/><path d="M3 9h18"/><path d="M9 21V9"/></svg></div>
            <div class="ov-kpi-label">Orders</div>
            <div class="ov-kpi-value" data-kpi="orders">{{ number_format($kpis['orders']) }}</div>
        </div>

        <div class="ov-kpi-card ov-kpi-green">
            <div class="ov-kpi-icon"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg></div>
            <div class="ov-kpi-label">Revenue</div>
            <div class="ov-kpi-value" data-kpi="revenue">${{ number_format($kpis['revenue'], 2) }}</div>
        </div>

        <div class="ov-kpi-card ov-kpi-red">
            <div class="ov-kpi-icon"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg></div>
            <div class="ov-kpi-label">Pending Payments</div>
            <div class="ov-kpi-value" data-kpi="pending_payments">{{ number_format($kpis['pending_payments']) }}</div>
        </div>

        <div class="ov-kpi-card ov-kpi-emerald">
            <div class="ov-kpi-icon"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg></div>
            <div class="ov-kpi-label">Completed Payments</div>
            <div class="ov-kpi-value" data-kpi="completed_payments">{{ number_format($kpis['completed_payments']) }}</div>
        </div>

        <div class="ov-kpi-card ov-kpi-pink">
            <div class="ov-kpi-icon"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg></div>
            <div class="ov-kpi-label">Active Chats</div>
            <div class="ov-kpi-value" data-kpi="active_chats">{{ number_format($kpis['active_chats']) }}</div>
        </div>
    </div>

    <div class="ov-chart-grid">
        <div class="ov-chart-card ov-chart-wide">
            <div class="ov-chart-head">
                <div>
                    <h3>Revenue</h3>
                    <p>Paid sampling + production invoices over time</p>
                </div>
            </div>
            <div class="ov-chart-canvas-wrap"><canvas id="chartRevenue"></canvas></div>
        </div>

        <div class="ov-chart-card">
            <div class="ov-chart-head">
                <div><h3>Payments</h3><p>Paid vs pending</p></div>
            </div>
            <div class="ov-chart-canvas-wrap ov-chart-canvas-wrap--sm"><canvas id="chartPayments"></canvas></div>
        </div>

        <div class="ov-chart-card">
            <div class="ov-chart-head">
                <div><h3>New Users</h3><p>Brand sign-ups</p></div>
            </div>
            <div class="ov-chart-canvas-wrap"><canvas id="chartNewUsers"></canvas></div>
        </div>

        <div class="ov-chart-card">
            <div class="ov-chart-head">
                <div><h3>Orders</h3><p>Products submitted</p></div>
            </div>
            <div class="ov-chart-canvas-wrap"><canvas id="chartOrders"></canvas></div>
        </div>

        <div class="ov-chart-card">
            <div class="ov-chart-head">
                <div><h3>Product Status</h3><p>Distribution across pipeline</p></div>
            </div>
            <div class="ov-chart-canvas-wrap ov-chart-canvas-wrap--sm"><canvas id="chartProductStatus"></canvas></div>
        </div>
    </div>

    <div class="ov-activity-card">
        <div class="ov-chart-head">
            <div><h3>Recent Activity</h3><p>Latest events across the platform</p></div>
        </div>
        <div id="ovActivityList" class="ov-activity-list">
            <div class="ov-activity-empty">Loading…</div>
        </div>
    </div>

</turbo-frame>