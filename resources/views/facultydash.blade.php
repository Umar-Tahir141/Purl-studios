<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="icon" type="image/png" href="{{ asset('images/favicon.png') }}">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PurlStudios – Faculty Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <meta name="csrf-token" content="{{ csrf_token() }}">
    @vite([
        'resources/css/userdash.css',
        'resources/css/chat.css',
        'resources/js/app.js',
        'resources/js/chat.js',
    ])
    @include('facultydash-partials.status-update-modal')
@include('facultydash-partials.shared-modals')

    <script>
        window.__initialTab = @json($initialTab ?? 'dashboard');
        window.chatRole = 'agent';
        window.currentUserFirstName = @json($profile->first_name ?? 'Agent');
    </script>
</head>
<body data-turbo="false">

<!-- Overlay for mobile sidebar -->
<div class="overlay" id="overlay" onclick="closeSidebar()"></div>

<!-- ════════════════════════ SIDEBAR ════════════════════════ -->
<aside class="sidebar" id="sidebar">
    <button class="sidebar-close" onclick="closeSidebar()" aria-label="Close menu">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
    </button>

    <div class="sidebar-top-row">
        <div class="sidebar-logo">
            <img src="{{ asset('images/purl-studios-final.png') }}" alt="Purl Studios">
        </div>

        <!-- Desktop collapse toggle -->
        <button class="sidebar-toggle" id="sidebarToggle" onclick="toggleSidebar()" aria-label="Toggle sidebar">
            <svg data-testid="DockToRightOutlinedIcon" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24" class="MuiSvgIcon-root MuiSvgIcon-fontSizeInherit css-zysrwz-MuiSvgIcon-root" focusable="false" aria-hidden="true"><path fill="currentColor" d="M5 19h3V5H5zm5 0h9V5h-9zm-7 2V3h18v18z"></path></svg>
        </button>
    </div>

    <nav class="nav-group">
        <button class="nav-item active" data-tab="dashboard" onclick="closeSidebar()">
            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="flex-shrink:0"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/></svg>
            <span class="nav-item-label">Dashboard</span>
        </button>

        <button class="nav-item" data-tab="products" onclick="closeSidebar()">
            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="flex-shrink:0"><path d="M20.38 3.46 16 2a4 4 0 0 1-8 0L3.62 3.46a2 2 0 0 0-1.34 2.23l.58 3.57a1 1 0 0 0 .99.84H6v10c0 1.1.9 2 2 2h8a2 2 0 0 0 2-2V10h2.15a1 1 0 0 0 .99-.84l.58-3.57a2 2 0 0 0-1.34-2.23z"/></svg>
            <span class="nav-item-label">Products</span>
        </button>

       <button class="nav-item" data-tab="billing" onclick="closeSidebar()">
    <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="flex-shrink:0"><rect x="2" y="4" width="20" height="16" rx="2"/><line x1="2" y1="9" x2="22" y2="9"/></svg>
    <span class="nav-item-label">Billing</span>
    <span class="tab-badge" id="badge-billing" style="display:none;"></span>
</button>

        <button class="nav-item" data-tab="sampling" onclick="closeSidebar()">
    <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="flex-shrink:0"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/></svg>
    <span class="nav-item-label">Sampling</span>
    <span class="tab-badge" id="badge-sampling" style="display:none;"></span>
</button>

        <button class="nav-item" data-tab="production" onclick="closeSidebar()">
    <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="flex-shrink:0"><rect x="3" y="3" width="18" height="18" rx="2"/><path d="M3 9h18"/><path d="M9 21V9"/></svg>
    <span class="nav-item-label">Production</span>
    <span class="tab-badge" id="badge-production" style="display:none;"></span>
</button>

        <button class="nav-item" data-tab="chat" onclick="closeSidebar()">
            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="flex-shrink:0"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
            <span class="nav-item-label">Chat</span>
            <span class="badge" id="facultyChatBadge" style="display:none;">0</span>
        </button>
    </nav>

    <div class="sidebar-user">
        <div class="avatar">
            {{ strtoupper(substr($profile->first_name ?? 'F', 0, 1) . substr($profile->last_name ?? '', 0, 1)) }}
        </div>
        <div class="sidebar-user-info">
            <div class="sidebar-user-name" id="sidebarUserName">
                {{ $profile->first_name ?? '' }} {{ $profile->last_name ?? '' }}
            </div>
            <div class="sidebar-user-email" id="sidebarUserEmail">
                {{ $user->email }}
            </div>
        </div>
    </div>
</aside>

<!-- ════════════════════════ MAIN ════════════════════════ -->
<div class="main">

    <header class="topbar">
        <div class="topbar-left">
            <button class="hamburger" id="hamburger" onclick="openSidebar()" aria-label="Open menu">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
            </button>
            <div class="topbar-title" id="page-title">Faculty Dashboard</div>
        </div>
        <div class="topbar-right">
            <div class="notif-wrap" style="position:relative;">
    <button class="icon-btn" id="notifBellBtn" title="Notifications" onclick="toggleNotifDropdown()">
        <svg id="notifBellIcon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 640">
  <path fill="#5b2fd4" d="M312 65.6c-1.9.8-4.8 2.7-6.3 4.2-5.5 5.2-6.2 7.5-6.7 23.6l-.5 14.9-9.2 1.8c-17.6 3.6-36.7 11.7-53.3 22.7-11.7 7.8-31.8 28-39.9 40.1-10.6 16-18.2 33.8-22.4 52.6-1.7 8-2 14.3-2.7 57-.8 53-1.3 58.5-7.5 77.1-7.6 23-19 40.9-37.8 59.7-16.4 16.2-18.2 19.7-18.2 34.2 0 8.9.3 10.6 2.7 15.6 5.3 10.7 15.8 18.6 27.7 20.9 7.7 1.4 356.7 1.4 364.7-.1 11.4-2.1 21.9-10.1 27.2-20.8 2.4-5 2.7-6.7 2.7-15.6 0-14.4-2-18.2-17.3-33.3-13-12.8-18.8-20.1-25.8-31.9-8.8-14.7-14.7-30.8-17.9-48.3-1.5-7.7-1.9-18.4-2.5-57.5-.6-42.8-.9-49-2.7-57-6.7-29.8-19.4-52.7-41.2-74.6-21.6-21.5-46.3-35.1-74.4-40.8l-9.2-1.8-.5-14.9c-.5-16.1-1.2-18.4-6.7-23.6-5.8-5.6-15.1-7.3-22.3-4.2m-70 447.9c0 3.3 6.2 18.2 10.4 24.9 17.2 27.4 50.6 42.2 81.8 36.2 21.9-4.2 40.2-16.4 52.6-35.1 4.4-6.6 11.1-22 11.2-25.8 0-1.6-4.4-1.7-78-1.7-68 0-78 .2-78 1.5"/>
</svg>
    <span class="notif-dot" id="notifDot" style="display:none;"></span>
    </button>

    <div class="notif-dropdown" id="notifDropdown" style="display:none;">
        <div class="notif-dropdown-head">
            <span>Notifications</span>
            <button type="button" class="notif-mark-all" onclick="markAllNotificationsRead()">Mark all read</button>
        </div>
        <div class="notif-list" id="notifList">
            <div class="notif-empty">Loading…</div>
        </div>
    </div>
</div>
            <form id="faculty-logout-form" action="{{ route('logout') }}" method="POST" data-turbo="false" style="display:inline;">
                @csrf
                <button type="submit" class="icon-btn" title="Logout">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
                </button>
            </form>

            <div class="topbar-user">
                <div class="avatar avatar-sm">
                    {{ strtoupper(substr($profile->first_name ?? 'F', 0, 1) . substr($profile->last_name ?? '', 0, 1)) }}
                </div>
                <div class="topbar-user-info">
                    <div class="topbar-user-name">{{ $profile->first_name ?? '' }} {{ $profile->last_name ?? '' }}</div>
                    <div class="topbar-user-email">{{ $user->email }}</div>
                </div>
            </div>
        </div>
    </header>

    <div class="panels">

        @include('facultydash-partials.dashboard', [
            'productsCount' => $productsCount,
            'pendingCount'  => $pendingCount,
            'completeCount' => $completeCount,
            'brandsCount'   => $brandsCount,
        ])

       <div class="panel" id="panel-products">
    <turbo-frame id="products-panel" data-turbo="true" data-base-url="{{ route('faculty.dashboard.products') }}">
        <div class="products-loader">
            <div class="loader-ring">
                <div class="loader-dot"></div>
            </div>
            <div class="loader-text">
                Loading all products
                <span class="dots"><span>.</span><span>.</span><span>.</span></span>
            </div>
        </div>
    </turbo-frame>
</div>

        <div class="panel" id="panel-billing">
            <turbo-frame id="billing-panel" data-base-url="{{ route('faculty.dashboard.billing') }}">
                <div class="products-loader">
                    <div class="loader-ring"><div class="loader-dot"></div></div>
                    <div class="loader-text">Loading billing<span class="dots"><span>.</span><span>.</span><span>.</span></span></div>
                </div>
            </turbo-frame>
        </div>

        <div class="panel" id="panel-sampling">
            <turbo-frame id="sampling-panel" data-base-url="{{ route('faculty.dashboard.sampling') }}">
                <div class="products-loader">
                    <div class="loader-ring"><div class="loader-dot"></div></div>
                    <div class="loader-text">Loading sampling<span class="dots"><span>.</span><span>.</span><span>.</span></span></div>
                </div>
            </turbo-frame>
        </div>

        <div class="panel" id="panel-production">
            <turbo-frame id="production-panel" data-base-url="{{ route('faculty.dashboard.production') }}">
                <div class="products-loader">
                    <div class="loader-ring"><div class="loader-dot"></div></div>
                    <div class="loader-text">Loading production<span class="dots"><span>.</span><span>.</span><span>.</span></span></div>
                </div>
            </turbo-frame>
        </div>

        <div class="panel" id="panel-chat">
            <turbo-frame id="chat-panel">
                <div class="products-loader">
                    <div class="loader-ring"><div class="loader-dot"></div></div>
                    <div class="loader-text">Loading chat<span class="dots"><span>.</span><span>.</span><span>.</span></span></div>
                </div>
            </turbo-frame>
        </div>

    </div>
</div>

@include('facultydash-partials.status-update-modal')



<script>
/* ── Tab switching with URL sync ── */
const facultyTitles = {
    dashboard:  'Faculty Dashboard',
    products:   'All Products',
    billing:    'Billing',
    sampling:   'Sampling',
    production: 'Production',
    chat:       'Messages',
};

let _facultyProductsLoaded = false;
let _facultyBillingLoaded = false;
let _facultySamplingLoaded = false;
let _facultyProductionLoaded = false;
let _facultyChatLoaded = false;

function loadFacultyProducts() {
    const frame = document.getElementById('products-panel');
    if (!frame) return;
    if (_facultyProductsLoaded && frame.innerHTML.trim().length > 0) return;
    frame.src = frame.dataset.baseUrl;
    _facultyProductsLoaded = true;
}

function loadFacultyBilling() {
    const frame = document.getElementById('billing-panel');
    if (!frame) return;
    if (_facultyBillingLoaded && frame.innerHTML.trim().length > 0) return;
    frame.src = frame.dataset.baseUrl;
    _facultyBillingLoaded = true;
}

function loadFacultySampling() {
    const frame = document.getElementById('sampling-panel');
    if (!frame) return;
    if (_facultySamplingLoaded && frame.innerHTML.trim().length > 0) return;
    frame.src = frame.dataset.baseUrl;
    _facultySamplingLoaded = true;
}

function loadFacultyProduction() {
    const frame = document.getElementById('production-panel');
    if (!frame) return;
    if (_facultyProductionLoaded && frame.innerHTML.trim().length > 0) return;
    frame.src = frame.dataset.baseUrl;
    _facultyProductionLoaded = true;
}

function loadFacultyChat() {
    const frame = document.getElementById('chat-panel');
    if (!frame) return;
    if (!_facultyChatLoaded) {
        frame.src = "{{ route('faculty.dashboard.chat') }}";
        _facultyChatLoaded = true;
    } else if (window.ChatApp) {
        window.ChatApp.refreshList();
    }
}

const FACULTY_TAB_LOADERS = {
    products:   loadFacultyProducts,
    billing:    loadFacultyBilling,
    sampling:   loadFacultySampling,
    production: loadFacultyProduction,
    chat:       loadFacultyChat,
};

function activateFacultyTab(tab, { persist = true, updateUrl = true } = {}) {
    const btn = document.querySelector(`.nav-item[data-tab="${tab}"]`);
    if (!btn) return;

    const previousActive = document.querySelector('.panel.active');

    document.querySelectorAll('.nav-item').forEach(b => b.classList.remove('active'));
    btn.classList.add('active');

    if (previousActive && previousActive.id === 'panel-products' && tab !== 'products') {
        if (typeof resetFacultyProductsScreenState === 'function') {
            resetFacultyProductsScreenState();
        }
    }

    if (previousActive && previousActive.id === 'panel-chat' && tab !== 'chat') {
        if (window.ChatApp && typeof window.ChatApp.leaveChatTab === 'function') {
            window.ChatApp.leaveChatTab();
        }
    }

    document.querySelectorAll('.panel').forEach(p => p.classList.remove('active'));
    const panel = document.getElementById('panel-' + tab);
    if (panel) panel.classList.add('active');

    if (FACULTY_TAB_LOADERS[tab]) FACULTY_TAB_LOADERS[tab]();

    document.getElementById('page-title').textContent = facultyTitles[tab] || tab;

    if (persist) localStorage.setItem('facultyActiveDashboardTab', tab);

    if (updateUrl) {
        const url = tab === 'dashboard' ? "{{ route('faculty.dashboard') }}" : `/faculty/dashboard/tab/${tab}`;
        history.pushState({ tab }, '', url);
    }

    if (['billing', 'sampling', 'production'].includes(tab) && typeof markTabSeen === 'function') {
        markTabSeen(tab);
    }
}

document.querySelectorAll('.nav-item[data-tab]').forEach(btn => {
    btn.addEventListener('click', () => activateFacultyTab(btn.dataset.tab));
});

window.addEventListener('popstate', (e) => {
    const tab = (e.state && e.state.tab) || 'dashboard';
    activateFacultyTab(tab, { persist: false, updateUrl: false });
});

document.addEventListener('DOMContentLoaded', () => {
    const urlTab = window.__initialTab;
    const savedTab = localStorage.getItem('facultyActiveDashboardTab');
    const tabToActivate = (urlTab && urlTab !== 'dashboard') ? urlTab : savedTab;

    if (tabToActivate && tabToActivate !== 'dashboard' && document.getElementById('panel-' + tabToActivate)) {
        activateFacultyTab(tabToActivate, { persist: false });
    }
});

/* ── Sidebar (mobile + collapse) ── */
function toggleSidebar() {
    if (window.innerWidth <= 768) return;
    const sidebar = document.getElementById('sidebar');
    sidebar.classList.toggle('collapsed');
    localStorage.setItem('facultySidebarCollapsed', sidebar.classList.contains('collapsed'));
}
document.addEventListener('DOMContentLoaded', () => {
    if (window.innerWidth > 768) {
        const collapsed = localStorage.getItem('facultySidebarCollapsed') === 'true';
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

/* Re-activate the corresponding panel wrapper whenever Turbo replaces a frame. */
document.addEventListener('turbo:frame-load', function (event) {
    const frameToFlag = {
        'products-panel': () => { _facultyProductsLoaded = true; },
        'billing-panel': () => { _facultyBillingLoaded = true; },
        'sampling-panel': () => { _facultySamplingLoaded = true; },
        'production-panel': () => { _facultyProductionLoaded = true; },
        'chat-panel': () => { _facultyChatLoaded = true; },
    };
    const panelForFrame = {
        'products-panel': 'panel-products',
        'billing-panel': 'panel-billing',
        'sampling-panel': 'panel-sampling',
        'production-panel': 'panel-production',
        'chat-panel': 'panel-chat',
    };
    if (frameToFlag[event.target.id]) {
        frameToFlag[event.target.id]();
        const panel = document.getElementById(panelForFrame[event.target.id]);
        if (panel) panel.classList.add('active');
    }
});
</script>
<script>
    document.getElementById('faculty-logout-form')?.addEventListener('submit', function () {
    localStorage.removeItem('facultyActiveDashboardTab');
});
</script>

<script src="{{ asset('js/faculty-products-panel.js') }}"></script>
<script src="{{ asset('js/faculty-sampling-panel.js') }}"></script>
<script src="{{ asset('js/faculty-production-panel.js') }}"></script>
<script>window.currentUserId = {{ auth()->id() }};</script>
<script src="{{ asset('js/notifications.js') }}"></script>
<script src="{{ asset('js/faculty-tracking.js') }}"></script>
<script src="{{ asset('js/faculty-billing.js') }}"></script>

</body>
</html>