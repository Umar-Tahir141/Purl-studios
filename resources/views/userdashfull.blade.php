<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PurlStudios – Dashboard</title>
     <meta name="csrf-token" content="{{ csrf_token() }}">   {{-- ADD THIS --}}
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

</head>
<body data-turbo="false">

<!-- Overlay for mobile sidebar -->
<div class="overlay" id="overlay" onclick="closeSidebar()"></div>

<!-- ════════════════════════ SIDEBAR ════════════════════════ -->
<aside class="sidebar" id="sidebar">
    <button class="sidebar-close" onclick="closeSidebar()" aria-label="Close menu">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
    </button>

    <!-- Desktop collapse toggle -->
    <button class="sidebar-toggle" id="sidebarToggle" onclick="toggleSidebar()" aria-label="Toggle sidebar">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <line x1="3" y1="6" x2="21" y2="6"/>
            <line x1="3" y1="12" x2="21" y2="12"/>
            <line x1="3" y1="18" x2="21" y2="18"/>
        </svg>
    </button>

    <div class="sidebar-logo">
        <img src={{ asset('images/purl-studios-final.png') }} alt="Purl Studios">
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
    <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="flex-shrink:0">
        <rect x="2" y="4" width="20" height="16" rx="2"/><line x1="2" y1="9" x2="22" y2="9"/>
    </svg>
    <span class="nav-item-label">Billing</span>
    <span class="tab-badge" id="badge-billing" style="display:none;"></span>  <!-- ← NEW -->
</button>

<button class="nav-item" data-tab="sampling" onclick="closeSidebar()">
    <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="flex-shrink:0">
        <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/>
    </svg>
    <span class="nav-item-label">Sampling</span>
    <span class="tab-badge" id="badge-sampling" style="display:none;"></span>  <!-- ← NEW -->
</button>

<button class="nav-item" data-tab="production" onclick="closeSidebar()">
    <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="flex-shrink:0">
        <rect x="3" y="3" width="18" height="18" rx="2"/><path d="M3 9h18"/><path d="M9 21V9"/>
    </svg>
    <span class="nav-item-label">Production</span>
    <span class="tab-badge" id="badge-production" style="display:none;"></span>  <!-- ← NEW -->
</button>


        <button class="nav-item" data-tab="chat" onclick="closeSidebar()">
            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="flex-shrink:0"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
            <span class="nav-item-label">Chat</span>
            <span class="badge">2</span>
        </button>
    </nav>

    <div class="sidebar-user">

   <div class="avatar">
    {{ strtoupper(substr($profile->first_name ?? '', 0, 1) . substr($profile->last_name ?? '', 0, 1)) }}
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
           <form id="logout-form" action="{{ route('logout') }}" method="POST" data-turbo="false" style="display:inline;">
    @csrf

    <button type="submit" class="icon-btn" title="Logout">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none"
             stroke="currentColor" stroke-width="2">
            <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
            <polyline points="16 17 21 12 16 7"/>
            <line x1="21" y1="12" x2="9" y2="12"/>
        </svg>
    </button>
</form>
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
       @include('userdash-partials.chat')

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


       <!-- /main -->

<!-- Floating AI Button -->
<!-- <button class="fab" title="AI Copilot">
    <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2.5"><path d="M12 2L2 7l10 5 10-5-10-5z"/><path d="M2 17l10 5 10-5"/><path d="M2 12l10 5 10-5"/></svg>
</button> -->

<script>
    window.__initialTab = @json($initialTab ?? 'dashboard');
    window.__initialScreen = @json($initialScreen ?? null);
</script>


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
/* ── Tab switching ── */
/* ── Tab switching ── */
const titles = {
    dashboard:   'Brand Dashboard',
    chat:        'Messages',
    products:    'My Products',
    library:     'Asset Library',
    billing:     'Billing',
    sampling:    'Sampling',
    'production-quote': 'Production Quote',
    production:  'Production',
};

const TAB_LOADERS = {
    products:   loadProducts,
    billing:    loadBilling,
    sampling:   loadSampling,
    production: loadProduction,
};

function activateTab(tab, { persist = true, updateUrl = true, resetScreen = false } = {}) {
    const btn = document.querySelector(`.nav-item[data-tab="${tab}"]`);
    if (!btn) return;

    document.querySelectorAll('.nav-item').forEach(b => b.classList.remove('active'));
    btn.classList.add('active');

    document.querySelectorAll('.panel').forEach(p => p.classList.remove('active'));

    const panel = document.getElementById('panel-' + tab);
    if (panel) panel.classList.add('active');

       // Reset products sub-screen when user explicitly clicks nav (not back/forward)
    if (tab === 'products' && resetScreen && typeof showScreen === 'function') {
        showScreen('products-main-screen');
    }

    if (TAB_LOADERS[tab]) TAB_LOADERS[tab]();

    document.getElementById('page-title').textContent = titles[tab] || tab;

    if (persist) localStorage.setItem('activeDashboardTab', tab);

    if (updateUrl) {
        const url = tab === 'dashboard' ? '/user/dashboard' : `/dashboard/${tab}`;
        history.pushState({ tab }, '', url);
    }
}

window.addEventListener('popstate', (e) => {
    const state = e.state || { tab: 'dashboard' };
    activateTab(state.tab, { persist: false, updateUrl: false });

    if (state.tab === 'products') {
        if (state.screen === 'choice') {
            showScreen(SCREEN_CHOICE);
        } else if (state.screen === 'upload') {
            showProductForm('upload');
        } else if (state.screen === 'scratch') {
            showProductForm('scratch');
        } else {
            showScreen(PANEL_PRODUCTS);
        }
    }
});

document.querySelectorAll('.nav-item[data-tab]').forEach(btn => {
    btn.addEventListener('click', () => activateTab(btn.dataset.tab, { resetScreen: true }));
});

/* ── SINGLE DOMContentLoaded: restore state from URL first, localStorage fallback ── */
document.addEventListener('DOMContentLoaded', () => {
    const urlTab     = window.__initialTab;
    const urlScreen  = window.__initialScreen;
    const savedTab   = localStorage.getItem('activeDashboardTab');
    const tabToActivate = (urlTab && urlTab !== 'dashboard') ? urlTab : savedTab;

    // Activate the correct tab
    if (tabToActivate && tabToActivate !== 'dashboard' && document.getElementById('panel-' + tabToActivate)) {
        activateTab(tabToActivate, { persist: false });
    }

    // If products tab + a sub-screen was requested via URL, open it
    if (urlTab === 'products' && urlScreen) {
        const openWhenReady = () => {
            if (urlScreen === 'choice')  openNewProductScreen();
            if (urlScreen === 'upload')  showProductForm('upload');
            if (urlScreen === 'scratch') showProductForm('scratch');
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

/* ── Chat list ── */
document.querySelectorAll('.chat-item').forEach(item => {
    item.addEventListener('click', () => {
        document.querySelectorAll('.chat-item').forEach(i => i.classList.remove('active'));
        item.classList.add('active');
    });
});

/* ── Close sidebar on Escape ── */
document.addEventListener('keydown', e => {
    if (e.key === 'Escape') closeSidebar();
});

window._framePending = {};

/** Registers a promise that resolves once `frameId`'s next load finishes. Must be called *before* setting .src / calling .reload(), so the listener is attached before the fetch fires. */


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

        setTimeout(() => { // safety fallback if the event never fires
            frame.removeEventListener('turbo:frame-load', handler);
            resolve();
        }, 4000);
    });
};

function loadProducts() {
    const frame = document.getElementById('products-panel');
    const url = "{{ route('dashboard.products') }}";
    
    // Prevent reload if already loaded — preserves collection open/close state
    if (frame.getAttribute('src') === url && frame.innerHTML.includes('collection-group')) {
        return;
    }
    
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
    
    // Don't reload if already loaded with content
    if (frame.getAttribute('src') === url && frame.querySelector('.product-grid')) {
        return;
    }
    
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
</script>
<script>
  document.getElementById('logout-form')?.addEventListener('submit', function (e) {
    const btn = document.getElementById('logout-btn');
    if (btn.dataset.submitting === 'true') {
        e.preventDefault();
        return;
    }
    btn.dataset.submitting = 'true';
    btn.disabled = true;
});

</script>



 {{-- <script src="{{ asset('js/products-panel.js') }}"></script>   --}}
 {{-- <script src="{{ asset('js/billing-panel.js') }}"></script> --}}
 {{-- <script src="{{ asset('js/sampling-panel.js') }}"></script> --}}
 {{-- <script src="{{ asset('js/production-panel.js') }}"></script> --}}
 <script>window.currentUserId = {{ auth()->id() }};</script>  {{-- WS --}}
<script src="{{ asset('js/notifications.js') }}"></script>
<script src="{{ asset('js/status-animations.js') }}"></script>  {{-- StatusAnimations --}}
<script src="{{ asset('js/tracking.js') }}"></script>
 
 



</body>
</html>