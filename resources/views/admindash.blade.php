<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="icon" type="image/png" href="{{ asset('images/favicon.png') }}">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PurlStudios – Super Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <meta name="csrf-token" content="{{ csrf_token() }}">
    @vite([
        'resources/css/userdash.css',
        'resources/css/chat.css',
        'resources/css/admindashboard-css/admin-shell.css',
        'resources/css/admindashboard-css/overview.css',
        'resources/css/admindashboard-css/chats.css',
        'resources/css/admindashboard-css/users.css',
        'resources/css/admindashboard-css/billing.css',
        'resources/js/app.js',
        'resources/js/admindashboard-js/admin-shell.js',
        'resources/js/admindashboard-js/overview.js',
        'resources/js/admindashboard-js/admin-chats.js',
        'resources/js/admindashboard-js/admin-users.js',
        'resources/js/admindashboard-js/admin-billing.js',
    ])

    <script>
        window.__initialTab = @json($initialTab ?? 'overview');
        window.currentUserFirstName = @json($profile->first_name ?? 'Admin');
    </script>
    <script>
window.currentUserId = {{ auth()->id() }};
</script>
</head>
<body data-turbo="false">

<div class="overlay" id="overlay" onclick="closeSidebar()"></div>

<!-- ════════════════════════ SIDEBAR ════════════════════════ -->
<aside class="sidebar" id="sidebar">
    <button class="sidebar-close" onclick="closeSidebar()" aria-label="Close menu">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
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
        <button class="nav-item active" data-tab="overview" onclick="closeSidebar()">
            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="flex-shrink:0"><rect x="3" y="3" width="7" height="9"/><rect x="14" y="3" width="7" height="5"/><rect x="14" y="12" width="7" height="9"/><rect x="3" y="16" width="7" height="5"/></svg>
            <span class="nav-item-label">Overview</span>
        </button>

        <button class="nav-item" data-tab="chats" onclick="closeSidebar()">
            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="flex-shrink:0"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
            <span class="nav-item-label">Chats</span>
            <span class="badge" id="adminChatBadge" style="display:none;">0</span>
        </button>

        <button class="nav-item" data-tab="users" onclick="closeSidebar()">
            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="flex-shrink:0"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
            <span class="nav-item-label">Users</span>
        </button>

        <button class="nav-item" data-tab="billing" onclick="closeSidebar()">
            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="flex-shrink:0"><rect x="2" y="4" width="20" height="16" rx="2"/><line x1="2" y1="9" x2="22" y2="9"/></svg>
            <span class="nav-item-label">Billing</span>
        </button>
    </nav>

    <div class="sidebar-user">
        <div class="avatar">
            @if($profile && $profile->avatarSrc())
                <img src="{{ $profile->avatarSrc() }}" alt="Profile photo">
            @else
                {{ strtoupper(substr($profile->first_name ?? 'A', 0, 1) . substr($profile->last_name ?? '', 0, 1)) }}
            @endif
        </div>
        <div class="sidebar-user-info">
            <div class="sidebar-user-name" id="sidebarUserName">{{ $profile->first_name ?? '' }} {{ $profile->last_name ?? '' }}</div>
            <div class="sidebar-user-email" id="sidebarUserEmail">{{ $user->email }}</div>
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
            <div class="topbar-title" id="page-title">Overview</div>
        </div>
        <div class="topbar-right">
            <div class="admin-range-select" id="overviewRangeWrap" style="display:none;">
                <select id="overviewRange">
                    <option value="7">Last 7 days</option>
                    <option value="30" selected>Last 30 days</option>
                    <option value="90">Last 90 days</option>
                </select>
            </div>
            <form id="admin-logout-form" action="{{ route('logout') }}" method="POST" data-turbo="false" style="display:inline;">
                @csrf
                <button type="submit" class="icon-btn" title="Logout">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
                </button>
            </form>

            <div class="topbar-user">
                <div class="avatar avatar-sm">
                    @if($profile && $profile->avatarSrc())
                        <img src="{{ $profile->avatarSrc() }}" alt="Profile photo">
                    @else
                        {{ strtoupper(substr($profile->first_name ?? 'A', 0, 1) . substr($profile->last_name ?? '', 0, 1)) }}
                    @endif
                </div>
                <div class="topbar-user-info">
                    <div class="topbar-user-name">{{ $profile->first_name ?? '' }} {{ $profile->last_name ?? '' }}</div>
                    <div class="topbar-user-email">{{ $user->email }}</div>
                </div>
            </div>
        </div>
    </header>

    <div class="panels">

        <div class="panel active" id="panel-overview">
            <turbo-frame id="overview-panel" data-base-url="{{ route('admin.overview') }}">
                <div class="products-loader">
                    <div class="loader-ring"><div class="loader-dot"></div></div>
                    <div class="loader-text">Loading overview<span class="dots"><span>.</span><span>.</span><span>.</span></span></div>
                </div>
            </turbo-frame>
        </div>

        <div class="panel" id="panel-chats">
            <turbo-frame id="chats-panel" data-base-url="{{ route('admin.chats') }}">
                <div class="products-loader">
                    <div class="loader-ring"><div class="loader-dot"></div></div>
                    <div class="loader-text">Loading chats<span class="dots"><span>.</span><span>.</span><span>.</span></span></div>
                </div>
            </turbo-frame>
        </div>

        <div class="panel" id="panel-users">
            <turbo-frame id="users-panel" data-base-url="{{ route('admin.users') }}">
                <div class="products-loader">
                    <div class="loader-ring"><div class="loader-dot"></div></div>
                    <div class="loader-text">Loading users<span class="dots"><span>.</span><span>.</span><span>.</span></span></div>
                </div>
            </turbo-frame>
        </div>

        <div class="panel" id="panel-billing">
            <turbo-frame id="billing-panel" data-base-url="{{ route('admin.billing') }}">
                <div class="products-loader">
                    <div class="loader-ring"><div class="loader-dot"></div></div>
                    <div class="loader-text">Loading billing<span class="dots"><span>.</span><span>.</span><span>.</span></span></div>
                </div>
            </turbo-frame>
        </div>

    </div>
</div>

<script>
window.currentUserId = {{ auth()->id() }};
</script>

</body>
</html>