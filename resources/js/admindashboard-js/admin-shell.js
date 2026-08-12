/**
 * admin-shell.js
 * Tab switching + turbo-frame lazy loading for the Super Admin dashboard.
 */

const adminTitles = {
    overview: 'Overview',
    chats:    'Chats',
    users:    'Users',
    billing:  'Billing',
};

let _adminOverviewLoaded = false;
let _adminChatsLoaded = false;
let _adminUsersLoaded = false;
let _adminBillingLoaded = false;

function loadAdminOverview() {
    const frame = document.getElementById('overview-panel');
    if (!frame) return;
    if (_adminOverviewLoaded && frame.innerHTML.trim().length > 0) return;
    frame.src = frame.dataset.baseUrl;
    _adminOverviewLoaded = true;
}

function loadAdminChats() {
    const frame = document.getElementById('chats-panel');
    if (!frame) return;
    if (!_adminChatsLoaded) {
        frame.src = frame.dataset.baseUrl;
        _adminChatsLoaded = true;
    } else if (window.AdminChat) {
        window.AdminChat.refreshList();
    }
}

function loadAdminUsers() {
    const frame = document.getElementById('users-panel');
    if (!frame) return;
    if (_adminUsersLoaded && frame.innerHTML.trim().length > 0) return;
    frame.src = frame.dataset.baseUrl;
    _adminUsersLoaded = true;
}

function loadAdminBilling() {
    const frame = document.getElementById('billing-panel');
    if (!frame) return;
    if (_adminBillingLoaded && frame.innerHTML.trim().length > 0) return;
    frame.src = frame.dataset.baseUrl;
    _adminBillingLoaded = true;
}

const ADMIN_TAB_LOADERS = {
    overview: loadAdminOverview,
    chats:    loadAdminChats,
    users:    loadAdminUsers,
    billing:  loadAdminBilling,
};

function activateAdminTab(tab, { persist = true, updateUrl = true } = {}) {
    const btn = document.querySelector(`.nav-item[data-tab="${tab}"]`);
    if (!btn) return;

    // Remove active from ALL nav items and panels first
    document.querySelectorAll('.nav-item').forEach(b => b.classList.remove('active'));
    document.querySelectorAll('.panel').forEach(p => p.classList.remove('active'));

    // Add active to the target nav item and panel
    btn.classList.add('active');
    const panel = document.getElementById('panel-' + tab);
    if (panel) panel.classList.add('active');

    if (ADMIN_TAB_LOADERS[tab]) ADMIN_TAB_LOADERS[tab]();

    document.getElementById('page-title').textContent = adminTitles[tab] || tab;

    const rangeWrap = document.getElementById('overviewRangeWrap');
    if (rangeWrap) rangeWrap.style.display = tab === 'overview' ? 'block' : 'none';

    if (persist) localStorage.setItem('adminActiveDashboardTab', tab);

    if (updateUrl) {
        const url = tab === 'overview' ? "/admin/dashboard" : `/admin/dashboard/tab/${tab}`;
        history.pushState({ tab }, '', url);
    }
}

document.querySelectorAll('.nav-item[data-tab]').forEach(btn => {
    btn.addEventListener('click', () => activateAdminTab(btn.dataset.tab));
});

window.addEventListener('popstate', (e) => {
    const tab = (e.state && e.state.tab) || 'overview';
    activateAdminTab(tab, { persist: false, updateUrl: false });
});

document.addEventListener('DOMContentLoaded', () => {
    const urlTab = window.__initialTab;
    const savedTab = localStorage.getItem('adminActiveDashboardTab');
    const tabToActivate = (urlTab && urlTab !== 'overview') ? urlTab : savedTab;

    // Overview always needs its first load regardless of which tab wins.
    loadAdminOverview();

    if (tabToActivate && tabToActivate !== 'overview' && document.getElementById('panel-' + tabToActivate)) {
        activateAdminTab(tabToActivate, { persist: false });
    } else {
        // Ensure only overview is active on initial load
        document.querySelectorAll('.nav-item').forEach(b => b.classList.remove('active'));
        document.querySelectorAll('.panel').forEach(p => p.classList.remove('active'));
        const overviewBtn = document.querySelector('.nav-item[data-tab="overview"]');
        const overviewPanel = document.getElementById('panel-overview');
        if (overviewBtn) overviewBtn.classList.add('active');
        if (overviewPanel) overviewPanel.classList.add('active');
        
        const rangeWrap = document.getElementById('overviewRangeWrap');
        if (rangeWrap) rangeWrap.style.display = 'block';
    }
});

/* ── Sidebar (mobile + collapse) — identical to faculty/user dashboards ── */
function toggleSidebar() {
    if (window.innerWidth <= 768) return;
    const sidebar = document.getElementById('sidebar');
    sidebar.classList.toggle('collapsed');
    localStorage.setItem('adminSidebarCollapsed', sidebar.classList.contains('collapsed'));
}
document.addEventListener('DOMContentLoaded', () => {
    if (window.innerWidth > 768) {
        const collapsed = localStorage.getItem('adminSidebarCollapsed') === 'true';
        if (collapsed) document.getElementById('sidebar').classList.add('collapsed');
    }
});
function openSidebar() {
    document.getElementById('sidebar').classList.add('open');
    document.getElementById('overlay').classList.add('show');
    document.body.style.overflow = 'hidden';
}
function closeSidebar() {
    document.getElementById('sidebar').classList.remove('open');
    document.getElementById('overlay').classList.remove('show');
    document.body.style.overflow = '';
}
document.addEventListener('keydown', e => { if (e.key === 'Escape') closeSidebar(); });

window.toggleSidebar = toggleSidebar;
window.openSidebar = openSidebar;
window.closeSidebar = closeSidebar;

document.getElementById('admin-logout-form')?.addEventListener('submit', function () {
    localStorage.removeItem('adminActiveDashboardTab');
});

/* Keep the panel wrapper's active state in sync whenever Turbo swaps a frame. */
document.addEventListener('turbo:frame-load', function (event) {
    const flagMap = {
        'overview-panel': () => { _adminOverviewLoaded = true; },
        'chats-panel':    () => { _adminChatsLoaded = true; },
        'users-panel':    () => { _adminUsersLoaded = true; },
        'billing-panel':  () => { _adminBillingLoaded = true; },
    };
    
    if (flagMap[event.target.id]) {
        flagMap[event.target.id]();
    }

    // DON'T add active class here — let activateAdminTab handle it
    // Only activate the panel that matches the currently active nav item
    const activeNav = document.querySelector('.nav-item.active');
    if (activeNav) {
        const activeTab = activeNav.dataset.tab;
        const panelMap = {
            'overview-panel': 'panel-overview',
            'chats-panel':    'panel-chats',
            'users-panel':    'panel-users',
            'billing-panel':  'panel-billing',
        };
        // Only activate this panel if it matches the current tab
        if (panelMap[event.target.id] === 'panel-' + activeTab) {
            const panel = document.getElementById(panelMap[event.target.id]);
            if (panel) {
                // Remove active from all other panels first
                document.querySelectorAll('.panel').forEach(p => {
                    if (p.id !== panelMap[event.target.id]) p.classList.remove('active');
                });
                panel.classList.add('active');
            }
        }
    }

    if (event.target.id === 'overview-panel' && window.AdminOverview) {
        window.AdminOverview.init();
    }
});

window.activateAdminTab = activateAdminTab;