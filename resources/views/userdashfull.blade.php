<!--
  This is your main dashboard view (the one containing the sidebar, topbar,
  and all the `panel-*` turbo-frames). Your actual file is probably named
  something else in your project — this is given in full so you can diff it
  against yours, but the only functional change vs. your original is the
  "billing lock hook" block inside `activateTab()`, marked below.
  Everything else is byte-for-byte what you gave me.
-->
<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="icon" type="image/png" href="{{ asset('images/favicon.png') }}">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PurlStudios – Dashboard</title>
     <meta name="csrf-token" content="{{ csrf_token() }}">
     <link rel="preload" href="{{ Vite::asset('resources/css/t-shirts.css') }}" as="style">
    @vite([
    'resources/css/t-shirts.css',
    'resources/js/app.js',
    'resources/css/userdash.css',
    'resources/css/userdashboard-css/products-panel.css',
    'resources/css/userdashboard-css/sharedstyles.css',
    'resources/js/userdashboard-js/products-panel.js',
    'resources/js/userdashboard-js/billing-panel.js',
    'resources/js/userdashboard-js/sampling-panel.js',
    'resources/js/userdashboard-js/production-panel.js',
    'resources/css/chat.css',
    'resources/js/chat.js',
    'resources/css/userdashboard-css/tour.css',
    'resources/js/userdashboard-js/tour.js',
])
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<style>
    html {
        visibility: hidden;
        opacity: 0;
    }

    html.ready {
        visibility: visible;
        opacity: 1;
        transition: opacity .15s ease;
    }
</style>

<script>
    window.addEventListener('load', function () {
        document.documentElement.classList.add('ready');
    });
</script>

<script>
    window.__initialTab = @json($initialTab ?? 'dashboard');
    window.__initialScreen = @json($initialScreen ?? null);
    window.chatRole = 'customer';
    window.currentUserFirstName = @json($profile->first_name ?? 'Customer');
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
            <img src={{ asset('images/purl-studios-final.png') }} alt="Purl Studios">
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
            <span class="badge" id="userChatBadge" style="display:none;">0</span>
        </button>

        <button class="nav-item" data-tab="settings" onclick="closeSidebar()">
    <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="flex-shrink:0">
        <circle cx="12" cy="12" r="3"/>
        <path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z"/>
    </svg>
    <span class="nav-item-label">Settings</span>
</button>
    </nav>

    <div class="sidebar-user">

   <div class="avatar avatar-preview-target">
    @if($profile && $profile->avatarSrc())
        <img src="{{ $profile->avatarSrc() }}" alt="Profile photo">
    @else
        {{ strtoupper(substr($profile->first_name ?? '', 0, 1) . substr($profile->last_name ?? '', 0, 1)) }}
    @endif
</div>

    <div class="sidebar-user-info">
        <div class="sidebar-user-name" id="sidebarUserName">
           {{$profile->first_name ?? ''}} {{$profile->last_name ?? ''}}
        </div>

        <div class="sidebar-user-email" id="sidebarUserEmail">
           {{$user->email}}
        </div>
    </div>

</div>
</aside>
<!-- ════════════════════════ MAIN ════════════════════════ -->
<div class="main">

    <!-- Top Bar -->
    <header class="topbar">
        <div class="topbar-left">
            <button class="hamburger" id="hamburger" onclick="openSidebar()" aria-label="Open menu">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
            </button>
            <div class="topbar-title" id="page-title">Brand Dashboard</div>
        </div>
        <div class="topbar-right">
            {{-- Dashboard tutorial (resources/js/userdashboard-js/tour.js). Runs on a
                 user's first visit; this button replays it. data-user keys the
                 "already seen" flag per account. --}}
            <button type="button" class="tour-btn" id="purlTourBtn" data-user="{{ $user->id }}"
                    onclick="window.PurlTour && window.PurlTour.start()" aria-label="Open dashboard tutorial">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M2 5.5A1.5 1.5 0 0 1 3.5 4H9a3 3 0 0 1 3 3v13a2.5 2.5 0 0 0-2.5-2.5h-6A1.5 1.5 0 0 1 2 16z"/>
                    <path d="M22 5.5A1.5 1.5 0 0 0 20.5 4H15a3 3 0 0 0-3 3v13a2.5 2.5 0 0 1 2.5-2.5h6a1.5 1.5 0 0 0 1.5-1.5z"/>
                </svg>
                <span class="tour-btn-label">Tutorial</span>
            </button>
           <div class="notif-wrap" style="position:relative;">
    <button class="icon-btn" id="notifBellBtn" title="Notifications" onclick="toggleNotifDropdown()">
      <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 640"><path fill="#5b2fd4" d="M309.3 65.5c-14.1 3.8-25 14.1-29.9 28-1.3 3.7-1.9 9.7-2.3 22.8l-.6 17.9-8.5 3.3c-19.4 7.4-36 17.8-50.2 31.3-18.5 17.7-31.4 37.8-39.2 61.3-6.8 20.3-6.8 20.4-7.6 76.4-.8 53.5-1.2 58.6-6 76-2.8 9.8-5.3 16.1-10.9 27.3-7.2 14.3-16.1 26.1-29.7 39.7-15.5 15.4-16.9 18-16.9 30.5 0 8 .4 10.2 2.3 13.8 3.5 6.6 8.8 11.9 15 14.9l5.7 2.8 57.7.3 57.8.3.6 2.7c3.2 14.8 9.1 26.4 18.1 36.1 14.2 15.5 30.4 23.4 50.7 24.8 21.9 1.5 41.2-6.1 57.6-22.6 11.2-11.3 16.8-21.8 20.4-38.3l.6-2.7 57.8-.3 57.7-.3 5.7-2.8c6.2-3 11.5-8.3 15-14.9 1.9-3.6 2.3-5.8 2.3-13.8 0-12.6-1.5-15.2-16.9-30.5-20.6-20.5-33.2-41.3-40.7-67.2-4.6-16.1-5.1-22.5-5.9-75.8-.8-55.9-.9-56.1-7.5-76.1-7.8-23.6-20.8-44-39.3-61.6-14.2-13.5-30.8-23.9-50.2-31.3l-8.5-3.3-.6-17.9c-.5-14.4-1-18.9-2.6-23.5-7.8-21.2-29.8-33-51-27.3m21 22.7c2.3 1.3 5.5 4.2 7.2 6.6 3 4.3 3 4.5 3.3 19l.3 14.7H299v-13.3c0-9.7.4-14.3 1.5-17 4.9-11.6 18.6-16.2 29.8-10m12.9 63.4c45.7 8.7 83.7 41.7 98.2 85.4 5.7 17.3 5.8 18.7 6.6 73.5.7 54.7 1.1 59.3 6.7 78.5 8.5 29.3 26.7 58.9 47.8 77.6 9.5 8.5 11.2 12.3 7.9 18.5-3.2 6.3 8.9 5.9-190.4 5.9s-187.2.4-190.4-5.9c-3.3-6.2-1.6-10 7.9-18.5 21.1-18.7 39.3-48.3 47.8-77.6 5.5-19.1 5.9-23.8 6.7-78.5s.9-56.3 6.6-73.5c9.8-29.5 31.5-55.7 59.2-71.4 13.4-7.6 31.8-13.5 48.4-15.6 9.3-1.1 26.4-.4 37 1.6m28.4 363.1c-1.4 6-7.5 17.1-12.2 22.2-10.3 11.4-23.3 17.2-38.9 17.4-15.6.1-29.2-5.8-39.5-17-5-5.5-11.1-16.4-12.6-22.6l-.6-2.7h104.4z"/></svg>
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
           <form id="logout-form" action="{{ route('logout') }}" method="POST" data-turbo="false" style="display:inline;">
    @csrf

    <button type="submit" class="icon-btn" title="Logout">
        <svg width="22" height="22" viewBox="0 0 24 24" fill="none"
             stroke="currentColor" stroke-width="2">
            <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
            <polyline points="16 17 21 12 16 7"/>
            <line x1="21" y1="12" x2="9" y2="12"/>
        </svg>
    </button>
</form>

    <div class="topbar-user">
        <div class="avatar avatar-sm avatar-preview-target">
            @if($profile && $profile->avatarSrc())
                <img src="{{ $profile->avatarSrc() }}" alt="Profile photo">
            @else
                {{ strtoupper(substr($profile->first_name ?? '', 0, 1) . substr($profile->last_name ?? '', 0, 1)) }}
            @endif
        </div>
        <div class="topbar-user-info">
            <div class="topbar-user-name">{{$profile->first_name ?? ''}} {{$profile->last_name ?? ''}}</div>
            <div class="topbar-user-email">{{$user->email}}</div>
        </div>
    </div>
        </div>
    </header>

    <!-- Panels -->
    <div class="panels">

      @include('userdash-partials.brand-dashboard', [
    'productsCount' => $productsCount,
    'quotationsCount' => $quotationsCount,
    'samplesCount' => $samplesCount,
    'productionCount' => $productionCount
])

     <div id="panel-products" class="panel">

    <turbo-frame id="products-panel">

        <div class="products-loader">
            <div class="loader-ring">
                <div class="loader-dot"></div>
            </div>

            <div class="loader-text">
                Loading your products
                <span class="dots">
                    <span>.</span>
                    <span>.</span>
                    <span>.</span>
                </span>
            </div>
        </div>

    </turbo-frame>

</div>

    

<div id="panel-billing" class="panel">

    <turbo-frame id="billing-panel">

        <div class="products-loader">
            <div class="loader-ring">
                <div class="loader-dot"></div>
            </div>

            <div class="loader-text">
                Loading billing
                <span class="dots">
                    <span>.</span>
                    <span>.</span>
                    <span>.</span>
                </span>
            </div>
        </div>

    </turbo-frame>

</div>

<div id="panel-sampling" class="panel">

    <turbo-frame id="sampling-panel">

        <div class="products-loader">
            <div class="loader-ring">
                <div class="loader-dot"></div>
            </div>

            <div class="loader-text">
                Loading sampling
                <span class="dots">
                    <span>.</span>
                    <span>.</span>
                    <span>.</span>
                </span>
            </div>
        </div>

    </turbo-frame>

</div>

<div id="panel-production" class="panel">

    <turbo-frame id="production-panel">

        <div class="products-loader">
            <div class="loader-ring">
                <div class="loader-dot"></div>
            </div>

            <div class="loader-text">
                Loading production
                <span class="dots">
                    <span>.</span>
                    <span>.</span>
                    <span>.</span>
                </span>
            </div>
        </div>

    </turbo-frame>

</div>

<div id="panel-chat" class="panel">

    <turbo-frame id="chat-panel">

        <div class="products-loader">
            <div class="loader-ring">
                <div class="loader-dot"></div>
            </div>

            <div class="loader-text">
                Loading chat
                <span class="dots">
                    <span>.</span>
                    <span>.</span>
                    <span>.</span>
                </span>
            </div>
        </div>

    </turbo-frame>

</div>

<div id="panel-settings" class="panel">

    <turbo-frame id="settings-panel">

        <div class="products-loader">
            <div class="loader-ring">
                <div class="loader-dot"></div>
            </div>

            <div class="loader-text">
                Loading settings
                <span class="dots">
                    <span>.</span>
                    <span>.</span>
                    <span>.</span>
                </span>
            </div>
        </div>

    </turbo-frame>

</div>

       <!-- /main -->

<!-- Floating AI Button -->
<!-- <button class="fab" title="AI Copilot">
    <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2.5"><path d="M12 2L2 7l10 5 10-5-10-5z"/><path d="M2 17l10 5 10-5"/><path d="M2 12l10 5 10-5"/></svg>
</button> -->


<script>
    /* ── Quick Start: go to Products tab ── */
function goToProducts() {
    const productsBtn = document.querySelector('.nav-item[data-tab="products"]');
    if (productsBtn) productsBtn.click();
}

/* ── Quick Start: toggle upload zone ── */
function toggleUpload() {
    const wrapper = document.getElementById('uploadZoneWrapper');
    wrapper.classList.toggle('open');
}

/* ── Drag & drop ── */
function handleDragOver(e) {
    e.preventDefault();
    document.getElementById('uploadZone').classList.add('drag-over');
}
function handleDragLeave(e) {
    document.getElementById('uploadZone').classList.remove('drag-over');
}
function handleDrop(e) {
    e.preventDefault();
    document.getElementById('uploadZone').classList.remove('drag-over');
    const file = e.dataTransfer.files[0];
    if (file) processFile(file);
}

/* ── File input ── */
function handleFileSelect(e) {
    const file = e.target.files[0];
    if (file) processFile(file);
}

function processFile(file) {
    if (file.type !== 'application/pdf') {
        alert('Only PDF files are accepted. Please upload a valid tech pack.');
        return;
    }
    document.getElementById('uploadFileName').textContent = file.name;
    document.getElementById('uploadProgress').classList.add('show');
}

function clearUpload(e) {
    e.stopPropagation();
    document.getElementById('uploadProgress').classList.remove('show');
    document.getElementById('techpackInput').value = '';
}
</script>



<script>
    function toggleSidebar() {
    // Desktop only
    if (window.innerWidth <= 768) return;
    const sidebar = document.getElementById('sidebar');
    sidebar.classList.toggle('collapsed');
    // Persist preference
    localStorage.setItem('sidebarCollapsed', sidebar.classList.contains('collapsed'));
}

// Restore preference on load
document.addEventListener('DOMContentLoaded', () => {
    if (window.innerWidth > 768) {
        const collapsed = localStorage.getItem('sidebarCollapsed') === 'true';
        if (collapsed) document.getElementById('sidebar').classList.add('collapsed');
    }
});
</script>

<script>
/* ── Tab switching ──
   NOTE: the three top-level bindings in this block are intentionally `var`,
   not `const`/`let`. Turbo Drive re-executes inline body scripts in the
   SAME JS realm on a body swap, and a re-declared const/let throws
   "Identifier has already been declared" at compile time — which killed the
   [data-tab] click binding further down and left the tabs dead. */
var titles = {
    dashboard:   'Brand Dashboard',
    chat:        'Messages',
    products:    'My Products',
    library:     'Asset Library',
    billing:     'Billing',
    sampling:    'Sampling',
    production:  'Production',
    settings: 'Settings',
};

var _chatLoaded = false;
function loadChat() {
    const frame = document.getElementById('chat-panel');
    if (!frame) return;
    window.beginFrameLoad('chat-panel');
    if (!_chatLoaded) {
        frame.src = "{{ route('dashboard.chat') }}";
        _chatLoaded = true;
    } else if (window.ChatApp) {
        window.ChatApp.refreshList();
    }
}

var TAB_LOADERS = {
    products: loadProducts,
    billing: loadBilling,
    sampling: loadSampling,
    production: loadProduction,
    chat: loadChat,
    settings: loadSettings,
};

function activateTab(tab, { persist = true, updateUrl = true } = {}) {
    const btn = document.querySelector(`.nav-item[data-tab="${tab}"]`);
    if (!btn) return;

    const previousActive = document.querySelector('.panel.active');

    document.querySelectorAll('.nav-item')
        .forEach(b => b.classList.remove('active'));
    btn.classList.add('active');

    if (previousActive && previousActive.id === 'panel-chat' && tab !== 'chat') {
        if (window.ChatApp && typeof window.ChatApp.leaveChatTab === 'function') {
            window.ChatApp.leaveChatTab();
        }
    }

    /* ── BILLING PIN LOCK HOOK (new) ──────────────────────────────────────
       The instant the user navigates away from the Billing tab, tell the
       server to forget that this session was unlocked. That's what makes
       "leave Billing and come back" always re-prompt for the PIN — the
       actual gate lives server-side in CheckBillingPinUnlock, this is just
       what triggers it to re-lock. Fire-and-forget; failure here just means
       the lock didn't reset, so it fails safe (will still ask for the PIN
       again on logout/session expiry). */
    if (previousActive && previousActive.id === 'panel-billing' && tab !== 'billing') {
        fetch("{{ route('dashboard.billing.lock') }}", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            },
        }).catch(() => {});
    }
    /* ── end billing pin lock hook ── */

    document.querySelectorAll('.panel')
        .forEach(p => p.classList.remove('active'));

    const panel = document.getElementById('panel-' + tab);
    if (panel) {
        panel.classList.add('active');
    }

    if (TAB_LOADERS[tab]) {
        TAB_LOADERS[tab]();
    }

    document.getElementById('page-title').textContent = titles[tab] || tab;

    if (persist) {
        localStorage.setItem('activeDashboardTab', tab);
    }

    if (updateUrl) {
        const url = tab === 'dashboard' ? '/user/dashboard' : `/dashboard/tab/${tab}`;
        history.pushState({ tab }, '', url);
    }
}

/* Delegated on `document` (bound once) instead of one listener per button, so
   tab clicks keep working even if the nav buttons are replaced by a Turbo
   body swap — the previous per-element binding died with the old nodes. */
if (!window.__tabNavBound) {
    window.__tabNavBound = true;
    document.addEventListener('click', (e) => {
        const btn = e.target.closest('.nav-item[data-tab]');
        if (btn) activateTab(btn.dataset.tab);
    });
}

window.addEventListener('popstate', (e) => {
    const state = e.state || { tab: 'dashboard' };
    activateTab(state.tab, { persist: false, updateUrl: false });

    if (state.tab === 'products') {
        if (state.screen === 'choice') openNewProductScreen();
        else if (state.screen === 'upload') showProductForm('upload');
        else if (state.screen === 'scratch') showProductForm('scratch');
        else showScreen(PANEL_PRODUCTS);
    }
});

/* ── Restore state from URL first, localStorage as fallback ── */
document.addEventListener('DOMContentLoaded', () => {
    const urlTab = window.__initialTab;
    const savedTab = localStorage.getItem('activeDashboardTab');
    const tabToActivate = (urlTab && urlTab !== 'dashboard') ? urlTab : savedTab;

    if (tabToActivate && tabToActivate !== 'dashboard' && document.getElementById('panel-' + tabToActivate)) {
        activateTab(tabToActivate, { persist: false });
    }

    // If products tab + a sub-screen was requested via URL, open it once the frame loads.
    if (urlTab === 'products' && window.__initialScreen) {
        const openWhenReady = () => {
            if (window.__initialScreen === 'choice') openNewProductScreen();
            if (window.__initialScreen === 'upload') showProductForm('upload');
            if (window.__initialScreen === 'scratch') showProductForm('scratch');
        };
        const frame = document.getElementById('products-panel');
        if (frame && frame.innerHTML.includes('products-main-screen')) {
            openWhenReady();
        } else if (frame) {
            frame.addEventListener('turbo:frame-load', openWhenReady, { once: true });
        }
    }
});

/* ── Mobile sidebar ── */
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

/* ── Accordions ── */
function toggleCollection(header) {
    const body = header.nextElementSibling;
    const chevron = header.querySelector('.chevron');
    const isOpen = body.classList.toggle('open');
    chevron.classList.toggle('open', isOpen);
}
function toggleProc(header) {
    const body = header.nextElementSibling;
    const chevron = header.querySelector('.chevron');
    const isOpen = body.classList.toggle('open');
    chevron.classList.toggle('open', isOpen);
}

/* ── Library sub-tabs ── */
function switchLibTab(el) {
    document.querySelectorAll('.lib-tab').forEach(t => t.classList.remove('active'));
    el.classList.add('active');
}

/* ── Asset toggle ── */
function switchAsset(el) {
    document.querySelectorAll('.asset-btn').forEach(b => b.classList.remove('active'));
    el.classList.add('active');
}

/* ── Procurement filter ── */
function setFilter(el) {
    document.querySelectorAll('.filter-pill').forEach(p => p.classList.remove('active'));
    el.classList.add('active');
}

/* ── View toggle ── */
document.querySelectorAll('.view-toggle').forEach(wrap => {
    wrap.querySelectorAll('.view-btn').forEach(btn => {
        btn.addEventListener('click', () => {
            wrap.querySelectorAll('.view-btn').forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
        });
    });
});

/* ── Close sidebar on Escape ── */
document.addEventListener('keydown', e => {
    if (e.key === 'Escape') closeSidebar();
});

window._framePending = {};

window.beginFrameLoad = function (frameId) {
    const frame = document.getElementById(frameId);
    if (!frame) return;

    window._framePending[frameId] = new Promise(resolve => {
        const handler = (e) => {
            if (e.target.id !== frameId) return;
            frame.removeEventListener('turbo:frame-load', handler);
            resolve();
        };
        frame.addEventListener('turbo:frame-load', handler);

        setTimeout(() => {
            frame.removeEventListener('turbo:frame-load', handler);
            resolve();
        }, 4000);
    });
};

function loadProducts() {
    const frame = document.getElementById('products-panel');
    const url = "{{ route('dashboard.products') }}";

    window.beginFrameLoad('products-panel');

    if (frame.getAttribute('src') !== url) {
        frame.src = url;
    } else if (typeof frame.reload === 'function') {
        frame.reload();
    } else {
        frame.removeAttribute('src');
        frame.src = url;
    }
}

function loadBilling() {
    const frame = document.getElementById('billing-panel');
    const url = "{{ route('dashboard.billing') }}";

    window.beginFrameLoad('billing-panel');

    if (frame.getAttribute('src') !== url) {
        frame.src = url;
    } else if (typeof frame.reload === 'function') {
        frame.reload();
    } else {
        frame.removeAttribute('src');
        frame.src = url;
    }
}

function loadSampling() {
    const frame = document.getElementById('sampling-panel');
    const url = "{{ route('dashboard.sampling') }}";

    window.beginFrameLoad('sampling-panel');

    if (frame.getAttribute('src') !== url) {
        frame.src = url;
    } else if (typeof frame.reload === 'function') {
        frame.reload();
    } else {
        frame.removeAttribute('src');
        frame.src = url;
    }
}

function loadProduction() {
    const frame = document.getElementById('production-panel');
    const url = "{{ route('dashboard.production') }}";

    window.beginFrameLoad('production-panel');

    if (frame.getAttribute('src') !== url) {
        frame.src = url;
    } else if (typeof frame.reload === 'function') {
        frame.reload();
    } else {
        frame.removeAttribute('src');
        frame.src = url;
    }
}
function loadSettings() {
    const frame = document.getElementById('settings-panel');
    const url = "{{ route('dashboard.settings') }}";

    window.beginFrameLoad('settings-panel');

    if (frame.getAttribute('src') !== url) {
        frame.src = url;
    } else if (typeof frame.reload === 'function') {
        frame.reload();
    } else {
        frame.removeAttribute('src');
        frame.src = url;
    }
}
</script>
<script>
  document.getElementById('logout-form')?.addEventListener('submit', function (e) {
    const btn = this.querySelector('button[type="submit"]');
    if (btn && btn.dataset.submitting === 'true') {
        e.preventDefault();
        return;
    }
    if (btn) {
        btn.dataset.submitting = 'true';
        btn.disabled = true;
    }
    localStorage.removeItem('activeDashboardTab'); // ← the actual fix
});

</script>

 {{-- <script src="{{ asset('js/products-panel.js') }}"></script>
 <script src="{{ asset('js/billing-panel.js') }}"></script>
 <script src="{{ asset('js/sampling-panel.js') }}"></script>
 <script src="{{ asset('js/production-panel.js') }}"></script> --}}
 <script src="{{ asset('js/tracking.js') }}"></script>
 <script>window.currentUserId = {{ auth()->id() }};</script>
<script src="{{ asset('js/notifications.js') }}"></script>



</body>
</html>
