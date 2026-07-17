<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PurlStudios – Faculty Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <meta name="csrf-token" content="{{ csrf_token() }}">
    @vite([
        'resources/css/userdash.css',
        'resources/js/app.js'
    ])
    <style>
/* ── Modal Overlay & Box ── */
.modal-overlay {
    position: fixed; inset: 0;
    background: rgba(0,0,0,0.45);
    z-index: 500;
    display: flex; align-items: center; justify-content: center; padding: 16px;
}
.modal-box {
    background: var(--card); border-radius: 16px; padding: 28px;
    width: 100%; max-width: 440px;
    box-shadow: 0 8px 40px rgba(0,0,0,0.18);
    animation: modalIn .2s ease;
    position: relative;
}
@keyframes modalIn { 
    from { transform: translateY(10px); opacity: 0; } 
    to { transform: none; opacity: 1; } 
}
.modal-title { 
    font-size: 18px; 
    font-weight: 700; 
    margin-bottom: 16px; 
    color: var(--text-primary);
}
.modal-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 16px;
}
.modal-close {
    background: none;
    border: none;
    font-size: 20px;
    color: var(--text-secondary);
    cursor: pointer;
    width: 30px;
    height: 30px;
    border-radius: 8px;
    line-height: 1;
    display: flex;
    align-items: center;
    justify-content: center;
}
.modal-close:hover { 
    background: var(--bg); 
}

/* Large modal variant */
.modal-box-lg { 
    max-width: 560px; 
    width: 95vw; 
    max-height: 90vh;
    overflow-y: auto;
    scrollbar-width: none;
    -ms-overflow-style: none;
}
.modal-box-lg::-webkit-scrollbar { 
    display: none; 
}

/* ── QR Modal Header (invoice/view product) ── */
.qr-modal-head { 
    display: flex; 
    align-items: center; 
    justify-content: space-between; 
    margin-bottom: 18px; 
}
.qr-close-btn { 
    background: none; 
    border: none; 
    font-size: 16px; 
    color: var(--text-secondary); 
    cursor: pointer; 
    width: 30px; 
    height: 30px; 
    border-radius: 8px; 
    display: flex;
    align-items: center;
    justify-content: center;
}
.qr-close-btn:hover { 
    background: var(--bg); 
}

/* ── Loading / Empty States ── */
.qr-loading, .qr-empty { 
    text-align: center; 
    padding: 40px 10px; 
    color: var(--text-secondary); 
    font-size: 13px; 
}

/* ── Invoice / Receipt Styles ── */
.qr-header { 
    display: flex; 
    align-items: center; 
    gap: 14px; 
    margin-bottom: 18px; 
    padding-bottom: 16px; 
    border-bottom: 1px dashed var(--border); 
}
.qr-header-icon { 
    width: 44px; 
    height: 44px; 
    border-radius: 12px; 
    background: var(--purple-pale); 
    display: flex; 
    align-items: center; 
    justify-content: center; 
    flex-shrink: 0; 
}
.qr-header h3 { 
    font-size: 16px; 
    font-weight: 700; 
    margin: 0 0 3px; 
}
.qr-header p { 
    font-size: 12px; 
    color: var(--text-secondary); 
    margin: 0; 
}
.qr-table { 
    width: 100%; 
    border-collapse: collapse; 
    margin-bottom: 14px; 
}
.qr-table thead th { 
    text-align: left; 
    font-size: 10px; 
    text-transform: uppercase; 
    letter-spacing: .5px; 
    color: var(--text-light); 
    padding-bottom: 8px; 
    border-bottom: 1px solid var(--border); 
}
.qr-table td { 
    padding: 10px 0; 
    border-bottom: 1px dashed var(--border); 
    vertical-align: top; 
    font-size: 13px; 
}
.qr-idx { 
    color: var(--text-light); 
    width: 24px; 
}
.qr-item-label { 
    font-weight: 600; 
}
.qr-item-asset { 
    font-size: 11px; 
    color: var(--text-secondary); 
    margin-top: 2px; 
}
.qr-price { 
    text-align: right; 
    font-weight: 600; 
    white-space: nowrap; 
}
.qr-total-row { 
    display: flex; 
    justify-content: space-between; 
    align-items: center; 
    background: var(--purple-pale); 
    border-radius: 10px; 
    padding: 12px 16px; 
    margin-bottom: 10px; 
}
.qr-total-row span { 
    font-size: 13px; 
    color: var(--text-secondary); 
}
.qr-total-row strong { 
    font-size: 18px; 
    color: var(--purple-main); 
}
.qr-meta { 
    text-align: center; 
    font-size: 11px; 
    color: var(--text-light); 
}

/* ── View Product Modal Content ── */
.vp-media {
    width: 100%; 
    max-width: 260px; 
    aspect-ratio: 1/1; 
    margin: 0 auto 20px;
    border-radius: 12px; 
    border: 1px solid var(--border); 
    background: var(--bg);
    display: flex; 
    align-items: center; 
    justify-content: center; 
    overflow: hidden;
}
.vp-media img { 
    width: 100%; 
    height: 100%; 
    object-fit: contain; 
}
.vp-pdf { 
    display: flex; 
    flex-direction: column; 
    align-items: center; 
    gap: 8px; 
    color: var(--text-secondary); 
    font-size: 12px; 
}
.vp-grid { 
    display: grid; 
    grid-template-columns: 1fr 1fr; 
    gap: 14px; 
    margin-bottom: 16px; 
}
.vp-grid label, 
.vp-desc label, 
.vp-owner label {
    display: block; 
    font-size: 11px; 
    font-weight: 700; 
    text-transform: uppercase; 
    letter-spacing: .4px; 
    color: var(--text-secondary); 
    margin-bottom: 4px;
}
.vp-value { 
    font-size: 13px; 
    color: var(--text-primary); 
}
.vp-desc, 
.vp-owner { 
    margin-bottom: 14px; 
    padding-top: 14px; 
    border-top: 1px dashed var(--border); 
}
.vp-shipping {
    animation: fadeIn .3s ease;
    margin-bottom: 14px; 
    padding-top: 14px; 
    border-top: 1px dashed var(--border);
}
.vp-shipping label {
    display: flex;
    align-items: center;
    gap: 6px;
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: .4px;
    color: var(--text-secondary);
    margin-bottom: 4px;
}
.vp-shipping .vp-value {
    font-size: 13px;
    color: var(--text-primary);
    line-height: 1.6;
}

@keyframes fadeIn {
    from { opacity: 0; transform: translateY(-4px); }
    to { opacity: 1; transform: none; }
}

/* ── Status Update Modal ── */
#modal-faculty-status .modal-box {
    max-width: 480px;
    padding: 32px;
}
#fs-modal-title {
    font-size: 20px;
    font-weight: 700;
    margin-bottom: 20px;
    color: var(--text-primary);
}
#fs-status-options {
    display: flex;
    flex-direction: column;
    gap: 10px;
    margin-bottom: 24px;
}
#fs-status-options label {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 14px 16px;
    border: 1.5px solid var(--border);
    border-radius: 12px;
    cursor: pointer;
    transition: border-color .15s, background .15s;
    background: var(--card);
}
#fs-status-options label:hover {
    border-color: var(--purple-main);
    background: var(--purple-pale);
}
#fs-status-options input[type="radio"] {
    width: 18px;
    height: 18px;
    accent-color: var(--purple-main);
    flex-shrink: 0;
    cursor: pointer;
}
#fs-status-options span {
    font-size: 14px;
    font-weight: 500;
    color: var(--text-primary);
}
#fs-status-form .modal-actions {
    display: flex;
    justify-content: flex-end;
    gap: 12px;
}
#fs-status-form .btn-outline,
.modal-actions .btn-outline {
    padding: 10px 20px;
    border: 1.5px solid var(--border);
    border-radius: 10px;
    background: transparent;
    color: var(--text-secondary);
    font-size: 14px;
    font-weight: 600;
    cursor: pointer;
    transition: background .15s, color .15s;
}
#fs-status-form .btn-outline:hover,
.modal-actions .btn-outline:hover {
    background: var(--bg);
    color: var(--text-primary);
}
#fs-status-form .btn-primary,
.modal-actions .btn-primary {
    padding: 10px 24px;
    border: none;
    border-radius: 10px;
    background: var(--purple-main);
    color: #fff;
    font-size: 14px;
    font-weight: 600;
    cursor: pointer;
    transition: opacity .15s;
}
#fs-status-form .btn-primary:hover,
.modal-actions .btn-primary:hover {
    opacity: 0.9;
}

/* ── Faculty Invoice Modal Watermark ── */
#fac-invoice-watermark {
    position: absolute; 
    top: 45%; 
    left: 50%; 
    transform: translate(-50%, -50%) rotate(-25deg);
    font-size: 56px; 
    font-weight: 900; 
    color: rgba(22, 163, 74, 0.18);
    pointer-events: none; 
    z-index: 10; 
    letter-spacing: 4px; 
    user-select: none;
    border: 4px solid rgba(22, 163, 74, 0.12);
    padding: 12px 32px;
    border-radius: 8px;
}


/* ═══════════════════════════════════════════════════════
   SHARED CARD BUTTON STYLES (Products / Sampling / Production)
   ═══════════════════════════════════════════════════════ */
.give-quote-wrapper {
    border-top: 1px solid var(--border);
    display: flex;
    justify-content: center;
    padding: 10px 12px;
}

/* ── Sampling tab button ── */
.give-quote-btn {
    padding: 10px 12px;
    font-size: 12px;
    font-weight: 600;
    border: none;
    background: var(--purple-main);
    color: #fff;
    cursor: pointer;
    width: 100%;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    transition: opacity .15s;
}
.give-quote-btn:hover:not(:disabled) { opacity: 0.9; }
.give-quote-btn:disabled { opacity: 0.5; cursor: not-allowed; }

/* ── RQ Buttons (Products & Production tabs) ── */
.rq-btn {
    align-items: center;
    appearance: none;
    background-image: radial-gradient(100% 100% at 100% 0, #5adaff 0, #5468ff 100%);
    border: 0;
    border-radius: 6px;
    box-shadow: rgba(45, 35, 66, .4) 0 2px 4px, rgba(45, 35, 66, .3) 0 7px 13px -3px, rgba(58, 65, 111, .5) 0 -3px 0 inset !important;
    box-sizing: border-box;
    color: #fff;
    cursor: pointer;
    display: inline-flex;
    font-family: "poppins", sans-serif;
    height: 48px;
    width: 100% !important;
    justify-content: center;
    line-height: 1;
    letter-spacing: 1px;
    list-style: none;
    overflow: hidden;
    padding-left: 16px;
    padding-right: 16px;
    position: relative;
    text-align: left;
    text-decoration: none;
    transition: box-shadow .15s, transform .15s;
    user-select: none;
    -webkit-user-select: none;
    touch-action: manipulation;
    white-space: nowrap;
    will-change: box-shadow, transform;
    font-size: 15px;
    font-weight: 600;
}
.rq-btn:not(.disabled) { cursor: pointer; }
.rq-btn:not(.disabled):hover {
    box-shadow: rgba(45, 35, 66, .4) 0 4px 8px, rgba(45, 35, 66, .3) 0 7px 13px -3px, #3c4fe0 0 -3px 0 inset;
    transform: translateY(-2px);
}
.rq-btn:not(.disabled):active {
    box-shadow: #3c4fe0 0 3px 7px inset;
    transform: translateY(2px);
}
.rq-btn::after {
    content: '›';
    margin-left: 0;
    font-weight: 900;
    display: inline-block;
    vertical-align: middle;
    max-width: 0;
    opacity: 0;
    overflow: hidden;
    transform: translateX(-2px);
    transition: max-width .18s ease, opacity .18s ease, transform .18s ease, margin-left .18s ease;
    margin-top: -3px;
}
.rq-btn:not(.disabled):hover::after {
    max-width: 12px;
    margin-left: 6px;
    opacity: 1;
    transform: translateX(0);
}
.rq-btn.disabled::after {
    content: '›';
    margin-left: 6px;
    font-weight: 900;
    opacity: 0;
    display: inline-block;
}
.rq-btn.disabled {
    filter: grayscale(.35) brightness(.9);
    opacity: .35;
    cursor: not-allowed;
    pointer-events: none;
    box-shadow: none !important;
    transform: none !important;
}

/* RQ variants (all overridden to green below) */
.rq-btn--pending {
    background-image: radial-gradient(100% 100% at 100% 0, #5adaff 0, #5468ff 100%);
    box-shadow: rgba(45, 35, 66, .4) 0 2px 4px, rgba(45, 35, 66, .3) 0 7px 13px -3px, rgba(92, 47, 212, .5) 0 -3px 0 inset;
}
.rq-btn--request_quote {
    background: #f59e0b;
    box-shadow: rgba(45, 35, 66, .4) 0 2px 4px, rgba(45, 35, 66, .3) 0 7px 13px -3px, rgba(245, 158, 11, .5) 0 -3px 0 inset;
}
.rq-btn--quoted {
    background: #2563eb;
    box-shadow: rgba(45, 35, 66, .4) 0 2px 4px, rgba(45, 35, 66, .3) 0 7px 13px -3px, rgba(37, 99, 235, .5) 0 -3px 0 inset;
}
.rq-btn--sampling {
    background: #16a34a;
    box-shadow: rgba(45, 35, 66, .4) 0 2px 4px, rgba(45, 35, 66, .3) 0 7px 13px -3px, rgba(22, 163, 74, .5) 0 -3px 0 inset;
}
.rq-btn--production {
    background: #0f766e;
    box-shadow: rgba(45, 35, 66, .4) 0 2px 4px, rgba(45, 35, 66, .3) 0 7px 13px -3px, rgba(15, 118, 110, .5) 0 -3px 0 inset;
}

/* All procurement stages = green */
.rq-btn--request_quote,
.rq-btn--quoted,
.rq-btn--sampling,
.rq-btn--production {
    background: #16a34a !important;
    background-image: none !important;
    box-shadow: rgba(45, 35, 66, .4) 0 2px 4px, rgba(45, 35, 66, .3) 0 7px 13px -3px, rgba(22, 163, 74, .5) 0 -3px 0 inset !important;
}

/* ── Card hover action buttons ── */
.product-card-actions {
    position: absolute; top: 8px; right: 8px;
    display: flex; gap: 6px;
    opacity: 0; transition: opacity .18s; z-index: 10;
}
.product-card:hover .product-card-actions { opacity: 1; }
.product-action-btn {
    width: 30px; height: 30px; border-radius: 8px; border: none;
    cursor: pointer; display: flex; align-items: center; justify-content: center;
    transition: background .15s;
}
.product-action-btn.edit     { background: #fff; color: var(--purple-main); box-shadow: 0 1px 6px rgba(0,0,0,.12); }
.product-action-btn.download { background: #fff; color: #2563eb; box-shadow: 0 1px 6px rgba(0,0,0,.12); }
</style>
</head>
<body data-turbo="false">

<!-- Overlay for mobile sidebar -->
<div class="overlay" id="overlay" onclick="closeSidebar()"></div>

<!-- ════════════════════════ SIDEBAR ════════════════════════ -->
<aside class="sidebar" id="sidebar">
    <button class="sidebar-close" onclick="closeSidebar()" aria-label="Close menu">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
    </button>

    <button class="sidebar-toggle" id="sidebarToggle" onclick="toggleSidebar()" aria-label="Toggle sidebar">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/>
        </svg>
    </button>

    <div class="sidebar-logo">
        <img src="{{ asset('images/purl-studios-final.png') }}" alt="Purl Studios">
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
        </button>

        <button class="nav-item" data-tab="sampling" onclick="closeSidebar()">
            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="flex-shrink:0"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/></svg>
            <span class="nav-item-label">Sampling</span>
        </button>

        <button class="nav-item" data-tab="production" onclick="closeSidebar()">
            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="flex-shrink:0"><rect x="3" y="3" width="18" height="18" rx="2"/><path d="M3 9h18"/><path d="M9 21V9"/></svg>
            <span class="nav-item-label">Production</span>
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
            <form action="{{ route('logout') }}" method="POST" data-turbo="false" style="display:inline;">
                @csrf
                <button type="submit" class="icon-btn" title="Logout">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
                </button>
            </form>
        </div>
    </header>

    <div class="panels">

        @include('facultydash-partials.dashboard', [
            'productsCount' => $productsCount,
            'pendingCount'  => $pendingCount,
            'completeCount' => $completeCount,
            'brandsCount'   => $brandsCount,
        ])

        @include('facultydash-partials.chat')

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

    </div>
</div>

@include('facultydash-partials.status-update-modal')
<div class="modal-overlay" id="modal-quote-builder" style="display:none;">
    <div class="modal-box modal-box-lg">
        <div id="quote-builder-modal-body"></div>
    </div>
</div>


<script>
/* ── Tab switching ── */
const facultyTitles = {
    dashboard: 'Faculty Dashboard',
    products:  'All Products',
    billing:   'Billing',
    sampling:  'Sampling',
    'production-quoting': 'Production Quoting',
    production: 'Production',
    chat:      'Messages',
};

const FACULTY_TAB_LOADERS = {
    products: loadFacultyProducts,
    billing: loadFacultyBilling,
    sampling: loadFacultySampling,
    'production-quoting': loadFacultyProductionQuoting,
    production: loadFacultyProduction,
};

document.querySelectorAll('.nav-item[data-tab]').forEach(btn => {
    btn.addEventListener('click', () => {
        const tab = btn.dataset.tab;
        const previousActive = document.querySelector('.panel.active');

        document.querySelectorAll('.nav-item').forEach(b => b.classList.remove('active'));
        btn.classList.add('active');

        // Reset any leftover quote-builder state before leaving Products tab
        if (previousActive && previousActive.id === 'panel-products' && tab !== 'products') {
            if (typeof resetFacultyProductsScreenState === 'function') {
                resetFacultyProductsScreenState();
            }
        }

        document.querySelectorAll('.panel').forEach(p => p.classList.remove('active'));
        const panel = document.getElementById('panel-' + tab);
        if (panel) panel.classList.add('active');

        if (FACULTY_TAB_LOADERS[tab]) {
            FACULTY_TAB_LOADERS[tab]();
        }

        document.getElementById('page-title').textContent = facultyTitles[tab] || tab;
    });
});

/* Lazy-load each turbo-frame the first time (and only the first time) its
   tab is opened. */
let _facultyProductsLoaded = false;
let _facultyBillingLoaded = false;
let _facultySamplingLoaded = false;
let _facultyProductionQuotingLoaded = false;
let _facultyProductionLoaded = false;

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

function loadFacultyProductionQuoting() {
    const frame = document.getElementById('production-quote-panel');
    if (!frame) return;
    if (_facultyProductionQuotingLoaded && frame.innerHTML.trim().length > 0) return;
    frame.src = frame.dataset.baseUrl;
    _facultyProductionQuotingLoaded = true;
}

function loadFacultyProduction() {
    const frame = document.getElementById('production-panel');
    if (!frame) return;
    if (_facultyProductionLoaded && frame.innerHTML.trim().length > 0) return;
    frame.src = frame.dataset.baseUrl;
    _facultyProductionLoaded = true;
}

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
        'production-quote-panel': () => { _facultyProductionQuotingLoaded = true; },
        'production-panel': () => { _facultyProductionLoaded = true; },
    };
    const panelForFrame = {
        'products-panel': 'panel-products',
        'billing-panel': 'panel-billing',
        'sampling-panel': 'panel-sampling',
        'production-quote-panel': 'panel-production-quoting',
        'production-panel': 'panel-production',
    };
    if (frameToFlag[event.target.id]) {
        frameToFlag[event.target.id]();
        const panel = document.getElementById(panelForFrame[event.target.id]);
        if (panel) panel.classList.add('active');
    }
});
</script>

<script src="{{ asset('js/faculty-products-panel.js') }}"></script>
<script>window.currentUserId = {{ auth()->id() }};</script>
<script src="{{ asset('js/notifications.js') }}"></script>
<script src="{{ asset('js/faculty-tracking.js') }}"></script>
<script src="{{ asset('js/faculty-billing.js') }}"></script>

</body>
</html>