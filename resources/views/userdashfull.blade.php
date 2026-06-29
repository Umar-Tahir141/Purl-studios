<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PurlStudios – Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --purple-dark:   #3a1a8a;
            --purple-main:   #5b2fd4;
            --purple-mid:    #7c4dff;
            --purple-light:  #a78bfa;
            --purple-pale:   #ede9fe;
            --green:         #22c55e;
            --bg:            #f5f3ff;
            --card:          #ffffff;
            --text-primary:  #1e1b4b;
            --text-secondary:#6b7280;
            --text-light:    #9ca3af;
            --border:        #e5e7eb;
            --radius:        14px;
            --sidebar-w:     240px;
            --topbar-h:      64px;
            --sidebar-w-collapsed: 68px;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--bg);
            color: var(--text-primary);
            display: flex;
            height: 100vh;
            overflow: hidden;
        }

        /* ═══════════════════ OVERLAY (mobile) ═══════════════════ */
        .overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,0.45);
            z-index: 90;
        }
        .overlay.show { display: block; }

        /* ═══════════════════ SIDEBAR ═══════════════════ */
        .sidebar {
            width: var(--sidebar-w);
            background: linear-gradient(160deg, #4c1d95 0%, #3730a3 60%, #312e81 100%);
            display: flex;
            flex-direction: column;
            padding: 28px 0 24px;
            flex-shrink: 0;
            position: relative;
            z-index: 100;
            transition: transform 0.28s cubic-bezier(.4,0,.2,1);
        }

        .sidebar-logo {
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 24px;
        }
        .sidebar-logo img { width:100%; object-fit: cover; max-width:70px;
            height: auto;}

            .sidebar-logo {
    opacity: 1;
    transition: opacity 0.2s ease;
}

.sidebar.collapsed .sidebar-logo {
    display: none;
}

        /* close btn (mobile only) */
        .sidebar-close {
            display: none;
            position: absolute;
            top: 18px; right: 16px;
            width: 30px; height: 30px;
            border-radius: 50%;
            border: none;
            background: rgba(255,255,255,0.15);
            color: #fff;
            cursor: pointer;
            align-items: center;
            justify-content: center;
        }

        /* Toggle button - desktop only */
.sidebar-toggle {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 36px;
    height: 36px;
    border-radius: 8px;
    border: none;
    background: rgba(255,255,255,0.12);
    color: #fff;
    cursor: pointer;
    margin: 0 0 24px 16px;
    flex-shrink: 0;
    transition: background 0.18s;
}
.sidebar-toggle:hover { background: rgba(255,255,255,0.2); }

/* Collapsed state */
.sidebar.collapsed {
    width: var(--sidebar-w-collapsed);
}

/* Hide text labels when collapsed */
.sidebar.collapsed .sidebar-logo-text,
.sidebar.collapsed .nav-item-label,
.sidebar.collapsed .badge,
.sidebar.collapsed .sidebar-user-info {
    display: none;
}

/* Center nav items when collapsed */
.sidebar.collapsed .nav-item {
    justify-content: center;
    padding: 11px;
}

/* Center avatar when collapsed */
.sidebar.collapsed .sidebar-user {
    justify-content: center;
    padding: 16px 0 0;
}

/* Hide logo text, keep icon centered */
.sidebar.collapsed .sidebar-logo {
    justify-content: center;
    padding: 0 0 32px;
}

/* Smooth width transition */
.sidebar {
    transition: width 0.28s cubic-bezier(.4,0,.2,1), transform 0.28s cubic-bezier(.4,0,.2,1);
    overflow: hidden;
}

/* Keep label text from wrapping during animation */
.nav-item-label, .sidebar-logo-text {
    white-space: nowrap;
    overflow: hidden;
}

/* Only show toggle on desktop */
@media (max-width: 768px) {
    .sidebar-toggle { display: none; }
}

        .nav-group { flex: 1; display: flex; flex-direction: column; gap: 4px; padding: 0 12px; }

        .nav-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 11px 14px;
            border-radius: 10px;
            color: rgba(255,255,255,0.65);
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            transition: background 0.18s, color 0.18s;
            border: none;
            background: none;
            width: 100%;
            text-align: left;
        }
        .nav-item:hover  { background: rgba(255,255,255,0.1);  color: #fff; }
        .nav-item.active { background: rgba(255,255,255,0.18); color: #fff; }
        .nav-item .badge {
            margin-left: auto;
            background: var(--purple-mid);
            color: #fff;
            font-size: 11px;
            font-weight: 600;
            border-radius: 20px;
            padding: 1px 7px;
            min-width: 20px;
            text-align: center;
        }
        .nav-divider { height: 1px; background: rgba(255,255,255,0.12); margin: 8px 0; }

        .sidebar-user {
            padding: 16px 16px 0;
            border-top: 1px solid rgba(255,255,255,0.12);
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .avatar {
            width: 38px; height: 38px;
            border-radius: 50%;
            background: linear-gradient(135deg, #a78bfa, #7c3aed);
            color: #fff;
            font-weight: 700;
            font-size: 14px;
            display: flex; align-items: center; justify-content: center;
            flex-shrink: 0;
        }
        .sidebar-user-info { overflow: hidden; }
        .sidebar-user-name  { font-size: 13px; font-weight: 600; color: #fff; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .sidebar-user-email { font-size: 11px; color: rgba(255,255,255,0.5); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }

        /* ═══════════════════ MAIN ═══════════════════ */
        .main {
            flex: 1;
            display: flex;
            flex-direction: column;
            overflow: hidden;
            min-width: 0;
        }

        /* ── TOP BAR ── */
        .topbar {
            height: var(--topbar-h);
            background: var(--card);
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 24px;
            flex-shrink: 0;
            gap: 12px;
        }
        .topbar-left { display: flex; align-items: center; gap: 12px; min-width: 0; }
        .hamburger {
            display: none;
            width: 36px; height: 36px;
            border-radius: 8px;
            border: 1px solid var(--border);
            background: none;
            cursor: pointer;
            align-items: center;
            justify-content: center;
            color: var(--text-secondary);
            flex-shrink: 0;
        }
        .topbar-title { font-size: 20px; font-weight: 700; color: var(--text-primary); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .topbar-right { display: flex; align-items: center; gap: 10px; flex-shrink: 0; }
        .search-wrap {
            display: flex;
            align-items: center;
            background: var(--bg);
            border: 1px solid var(--border);
            border-radius: 24px;
            padding: 7px 14px;
            gap: 8px;
            width: 200px;
            transition: width 0.2s;
        }
        .search-wrap input { border: none; background: none; outline: none; font-size: 13px; color: var(--text-primary); width: 100%; }
        .search-wrap input::placeholder { color: var(--text-light); }
        .icon-btn {
            width: 36px; height: 36px;
            border-radius: 50%;
            border: 1px solid var(--border);
            background: var(--card);
            display: flex; align-items: center; justify-content: center;
            cursor: pointer;
            color: var(--text-secondary);
            flex-shrink: 0;
            transition: background 0.15s;
        }
        .icon-btn:hover { background: var(--purple-pale); color: var(--purple-main); }

        /* ── PANELS ── */
        .panels { flex: 1; overflow-y: auto; padding: 24px; }
        .panel { display: none; }
        .panel.active { display: block; }

        /* ═══════════════════ DASHBOARD ═══════════════════ */
        .stat-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 14px;
            margin-bottom: 20px;
        }
        .stat-card {
            background: var(--card);
            border-radius: var(--radius);
            padding: 18px 20px;
            border: 1px solid var(--border);
        }
        .stat-label { font-size: 11px; font-weight: 500; color: var(--text-secondary); text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 6px; }
        .stat-value { font-size: 26px; font-weight: 700; color: var(--text-primary); }

        .dash-grid { display: grid; grid-template-columns: 1fr 300px; gap: 18px; }

        .copilot-card {
            background: var(--card);
            border-radius: var(--radius);
            border: 1px solid var(--border);
            display: flex;
            flex-direction: column;
            min-height: 320px;
        }
        .copilot-header {
            display: flex; align-items: center; justify-content: space-between;
            padding: 16px 18px;
            border-bottom: 1px solid var(--border);
        }
        .copilot-title { display: flex; align-items: center; gap: 10px; font-weight: 600; font-size: 15px; }
        .copilot-icon {
            width: 30px; height: 30px; border-radius: 8px;
            background: linear-gradient(135deg, var(--purple-mid), var(--purple-main));
            display: flex; align-items: center; justify-content: center;
            flex-shrink: 0;
        }
        .copilot-body { flex: 1; padding: 18px; display: flex; flex-direction: column; gap: 12px; }
        .copilot-hint {
            background: var(--bg);
            border-radius: 10px;
            padding: 14px 16px;
            font-size: 13px;
            color: var(--text-secondary);
            line-height: 1.55;
        }
        .copilot-input-wrap {
            display: flex; align-items: center; gap: 8px;
            border: 1px solid var(--border);
            border-radius: 24px;
            padding: 9px 14px;
            margin-top: auto;
        }
        .copilot-input-wrap input { flex: 1; border: none; outline: none; font-size: 13px; color: var(--text-primary); font-family: inherit; min-width: 0; }
        .copilot-input-wrap input::placeholder { color: var(--text-light); }
        .send-btn {
            width: 28px; height: 28px;
            border-radius: 50%;
            background: var(--purple-main);
            border: none;
            color: #fff;
            cursor: pointer;
            display: flex; align-items: center; justify-content: center;
            flex-shrink: 0;
            transition: background 0.15s;
        }
        .send-btn:hover { background: var(--purple-dark); }
        .copilot-note { font-size: 10px; color: var(--text-light); text-align: center; padding: 6px 16px 12px; }

        /* BUILD FROM SCRATCH CSS */

        /* ── Quick Start Section ── */
.quick-start {
    display: flex;
    gap: 12px;
    margin-bottom: 20px;
    flex-wrap: wrap;
}
.qs-btn {
    flex: 1;
    min-width: 140px;
    display: flex;
    flex-direction: column;
    align-items: flex-start;
    gap: 6px;
    padding: 16px 18px;
    border-radius: var(--radius);
    border: 1.5px solid var(--border);
    background: var(--card);
    cursor: pointer;
    font-family: inherit;
    text-align: left;
    transition: border-color 0.18s, background 0.18s, transform 0.15s;
    position: relative;
    overflow: hidden;
}
.qs-btn:hover {
    border-color: var(--purple-light);
    background: var(--purple-pale);
    transform: translateY(-1px);
}
.qs-btn.primary-qs {
    border-color: var(--purple-main);
    background: linear-gradient(135deg, var(--purple-pale) 0%, #fff 100%);
}
.qs-btn.primary-qs:hover {
    background: linear-gradient(135deg, #ddd6fe 0%, var(--purple-pale) 100%);
}
.qs-icon {
    width: 32px; height: 32px;
    border-radius: 8px;
    display: flex; align-items: center; justify-content: center;
    flex-shrink: 0;
}
.qs-btn.primary-qs .qs-icon { background: var(--purple-main); }
.qs-btn:not(.primary-qs) .qs-icon { background: var(--bg); border: 1px solid var(--border); }
.qs-label {
    font-size: 13px;
    font-weight: 600;
    color: var(--text-primary);
}
.qs-desc {
    font-size: 11px;
    color: var(--text-secondary);
    line-height: 1.4;
}

/* ── Upload Drop Zone ── */
.upload-zone-wrapper {
    overflow: hidden;
    max-height: 0;
    opacity: 0;
    transition: max-height 0.38s cubic-bezier(.4,0,.2,1), opacity 0.28s ease, margin 0.28s ease;
    margin-bottom: 0;
}
.upload-zone-wrapper.open {
    max-height: 260px;
    opacity: 1;
    margin-bottom: 20px;
}
.upload-zone {
    border: 2px dashed var(--purple-light);
    border-radius: var(--radius);
    background: var(--purple-pale);
    padding: 28px 20px;
    text-align: center;
    cursor: pointer;
    transition: border-color 0.18s, background 0.18s;
    position: relative;
}
.upload-zone:hover, .upload-zone.drag-over {
    border-color: var(--purple-main);
    background: #ede9fe;
}
.upload-zone-icon {
    width: 44px; height: 44px;
    border-radius: 12px;
    background: var(--purple-main);
    display: flex; align-items: center; justify-content: center;
    margin: 0 auto 12px;
}
.upload-zone h4 {
    font-size: 14px;
    font-weight: 600;
    color: var(--text-primary);
    margin-bottom: 4px;
}
.upload-zone p {
    font-size: 12px;
    color: var(--text-secondary);
    margin-bottom: 14px;
}
.upload-zone .pdf-badge {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    background: #fff;
    border: 1px solid var(--border);
    border-radius: 20px;
    padding: 4px 12px;
    font-size: 11px;
    font-weight: 600;
    color: var(--purple-main);
}
.upload-file-input { display: none; }

.upload-progress {
    display: none;
    align-items: center;
    gap: 10px;
    background: var(--card);
    border: 1px solid var(--border);
    border-radius: 10px;
    padding: 10px 14px;
    margin-top: 10px;
    font-size: 12px;
    color: var(--text-secondary);
}
.upload-progress.show { display: flex; }
.upload-progress-name { flex: 1; font-weight: 500; color: var(--text-primary); overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
.upload-remove {
    width: 20px; height: 20px;
    border-radius: 50%;
    border: none;
    background: var(--bg);
    color: var(--text-secondary);
    cursor: pointer;
    display: flex; align-items: center; justify-content: center;
    flex-shrink: 0;
    font-size: 11px;
}
.upload-remove:hover { background: #fee2e2; color: #ef4444; }



        .premium-card {
            background: linear-gradient(140deg, #4c1d95 0%, #3730a3 100%);
            border-radius: var(--radius);
            padding: 22px;
            color: #fff;
            display: flex;
            flex-direction: column;
            gap: 14px;
        }
        .premium-card h3 { font-size: 16px; font-weight: 700; line-height: 1.3; }
        .premium-card ul { list-style: none; display: flex; flex-direction: column; gap: 8px; }
        .premium-card ul li { font-size: 13px; color: rgba(255,255,255,0.8); display: flex; align-items: center; gap: 8px; }
        .premium-card ul li::before { content: ''; width: 6px; height: 6px; border-radius: 50%; background: var(--purple-light); flex-shrink: 0; }
        .subscribe-btn {
            background: #fff;
            color: var(--purple-main);
            font-weight: 600;
            font-size: 14px;
            border: none;
            border-radius: 10px;
            padding: 12px;
            cursor: pointer;
            text-align: center;
            transition: opacity 0.15s;
            font-family: inherit;
        }
        .subscribe-btn:hover { opacity: 0.9; }

        /* ═══════════════════ SHARED TOOLBAR ═══════════════════ */
        .toolbar {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 20px;
            flex-wrap: wrap;
        }
        .search-bar {
            display: flex; align-items: center; gap: 8px;
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 24px;
            padding: 9px 14px;
            flex: 1;
            min-width: 160px;
            max-width: 340px;
        }
        .search-bar input { border: none; background: none; outline: none; font-size: 13px; color: var(--text-primary); width: 100%; font-family: inherit; min-width: 0; }
        .view-toggle { display: flex; border: 1px solid var(--border); border-radius: 8px; overflow: hidden; background: var(--card); flex-shrink: 0; }
        .view-btn { padding: 8px 11px; border: none; background: none; cursor: pointer; color: var(--text-secondary); transition: background 0.15s; }
        .view-btn.active { background: var(--purple-pale); color: var(--purple-main); }
        .select-pill {
            display: flex; align-items: center; gap: 6px;
            border: 1px solid var(--border);
            border-radius: 24px;
            padding: 8px 14px;
            font-size: 13px;
            background: var(--card);
            cursor: pointer;
            color: var(--text-secondary);
            white-space: nowrap;
        }
        .btn-outline {
            display: flex; align-items: center; gap: 5px;
            border: 2px solid var(--purple-main);
            border-radius: 24px;
            padding: 8px 14px;
            font-size: 13px;
            font-weight: 600;
            background: none;
            color: var(--purple-main);
            cursor: pointer;
            transition: background 0.15s;
            white-space: nowrap;
            font-family: inherit;
        }
        .btn-outline:hover { background: var(--purple-pale); }
        .btn-primary {
            display: flex; align-items: center; gap: 5px;
            border: none;
            border-radius: 24px;
            padding: 9px 16px;
            font-size: 13px;
            font-weight: 600;
            background: var(--purple-main);
            color: #fff;
            cursor: pointer;
            transition: background 0.15s;
            white-space: nowrap;
            font-family: inherit;
        }
        .btn-primary:hover { background: var(--purple-dark); }

        /* ═══════════════════ PRODUCTS ═══════════════════ */
        .collection-group { margin-bottom: 14px; }
        .collection-header {
            display: flex; align-items: center; justify-content: space-between;
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 14px 18px;
            cursor: pointer;
        }
        .collection-header-left { display: flex; align-items: center; gap: 10px; min-width: 0; }
        .collection-name { font-weight: 600; font-size: 14px; }
        .count-badge {
            background: var(--bg);
            border: 1px solid var(--border);
            border-radius: 20px;
            padding: 2px 10px;
            font-size: 12px;
            color: var(--text-secondary);
            white-space: nowrap;
        }
        .chevron { color: var(--text-secondary); transition: transform 0.2s; flex-shrink: 0; }
        .chevron.open { transform: rotate(180deg); }
        .collection-body { display: none; }
        .collection-body.open { display: block; }

        /* ═══════════════════ LIBRARY ═══════════════════ */
        .lib-tabs {
            display: flex;
            gap: 0;
            border-bottom: 1px solid var(--border);
            margin-bottom: 20px;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
            scrollbar-width: none;
        }
        .lib-tabs::-webkit-scrollbar { display: none; }
        .lib-tab {
            padding: 10px 16px;
            font-size: 13px;
            font-weight: 500;
            color: var(--text-secondary);
            cursor: pointer;
            border-bottom: 2px solid transparent;
            white-space: nowrap;
            transition: color 0.15s, border-color 0.15s;
            flex-shrink: 0;
        }
        .lib-tab.active { color: var(--purple-main); border-bottom-color: var(--purple-main); }

        .asset-toggle {
            display: flex;
            gap: 4px;
            background: var(--bg);
            border: 1px solid var(--border);
            border-radius: 24px;
            padding: 3px;
            width: fit-content;
            margin-bottom: 18px;
        }
        .asset-btn {
            padding: 6px 16px;
            border-radius: 20px;
            border: none;
            font-size: 13px;
            font-weight: 500;
            cursor: pointer;
            background: none;
            color: var(--text-secondary);
            transition: background 0.15s, color 0.15s;
            font-family: inherit;
        }
        .asset-btn.active { background: var(--purple-main); color: #fff; }

        .asset-group {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            margin-bottom: 12px;
        }
        .asset-group-header {
            display: flex; align-items: center; justify-content: space-between;
            padding: 14px 18px;
            cursor: pointer;
        }
        .asset-group-left { display: flex; align-items: center; gap: 12px; }
        .asset-name { font-weight: 600; font-size: 14px; }

        /* ═══════════════════ PROCUREMENT ═══════════════════ */
        .proc-toolbar {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 20px;
            flex-wrap: wrap;
        }
        .filter-pill {
            padding: 8px 16px;
            border-radius: 24px;
            border: 1px solid var(--border);
            font-size: 13px;
            font-weight: 500;
            cursor: pointer;
            background: var(--card);
            color: var(--text-secondary);
            transition: background 0.15s;
            font-family: inherit;
        }
        .filter-pill.active { background: var(--text-primary); color: #fff; border-color: var(--text-primary); }

        .proc-section { margin-bottom: 14px; }
        .proc-header {
            display: flex; align-items: center; justify-content: space-between;
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 14px 18px;
            cursor: pointer;
        }
        .proc-header-left { display: flex; align-items: center; gap: 12px; }
        .proc-name { font-weight: 600; font-size: 14px; }
        .proc-body { display: none; }
        .proc-body.open { display: block; }
        .empty-state {
            border: 2px dashed var(--border);
            border-radius: 10px;
            padding: 28px;
            text-align: center;
            margin: 12px 0;
        }
        .empty-state h4 { font-size: 15px; font-weight: 600; margin-bottom: 6px; }
        .empty-state p  { font-size: 13px; color: var(--text-secondary); }

        /* ═══════════════════ CHAT ═══════════════════ */
        .chat-layout { display: flex; gap: 18px; height: calc(100vh - var(--topbar-h) - 48px); }
        .chat-list {
            width: 260px;
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            overflow-y: auto;
            flex-shrink: 0;
        }
        .chat-list-header { padding: 14px 16px 12px; border-bottom: 1px solid var(--border); font-weight: 600; font-size: 14px; }
        .chat-item {
            display: flex; align-items: center; gap: 10px;
            padding: 12px 16px;
            cursor: pointer;
            transition: background 0.15s;
            border-bottom: 1px solid #f3f4f6;
        }
        .chat-item:hover  { background: var(--bg); }
        .chat-item.active { background: var(--purple-pale); }
        .chat-avatar { width: 36px; height: 36px; border-radius: 50%; background: linear-gradient(135deg,#a78bfa,#7c3aed); color:#fff; font-weight:700; font-size:13px; display:flex;align-items:center;justify-content:center;flex-shrink:0; }
        .chat-info { flex:1; overflow:hidden; }
        .chat-name    { font-size: 13px; font-weight: 600; }
        .chat-preview { font-size: 12px; color: var(--text-secondary); white-space:nowrap;overflow:hidden;text-overflow:ellipsis; }
        .chat-time    { font-size: 11px; color: var(--text-light); flex-shrink:0; }

        .chat-window {
            flex: 1;
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            display: flex;
            flex-direction: column;
            min-width: 0;
        }
        .chat-win-header { padding: 14px 18px; border-bottom: 1px solid var(--border); display:flex;align-items:center;gap:12px; }
        .chat-win-name   { font-weight: 600; font-size: 15px; }
        .chat-win-status { font-size: 12px; color: var(--green); }
        .chat-messages   { flex:1; overflow-y:auto; padding:18px; display:flex;flex-direction:column;gap:14px; }
        .msg { display:flex;gap:10px;align-items:flex-end; }
        .msg.mine { flex-direction:row-reverse; }
        .msg-bubble { max-width:65%; background:var(--bg); border-radius:14px 14px 14px 4px; padding:10px 14px; font-size:13px; line-height:1.5; }
        .msg.mine .msg-bubble { background:var(--purple-main);color:#fff;border-radius:14px 14px 4px 14px; }
        .msg-time { font-size:10px; color:var(--text-light); flex-shrink:0; margin-bottom:2px; }
        .chat-input-bar { padding:12px 18px; border-top:1px solid var(--border); display:flex;align-items:center;gap:10px; }
        .chat-input { flex:1;border:1px solid var(--border);border-radius:24px;padding:10px 16px;font-size:13px;font-family:inherit;outline:none;color:var(--text-primary);min-width:0; }
        .chat-input:focus { border-color:var(--purple-light); }

        /* tag */
        .tag-pill { display:inline-flex;align-items:center;gap:5px;background:var(--purple-pale);color:var(--purple-main);border-radius:20px;padding:3px 10px;font-size:11px;font-weight:600; }

        /* scrollbar */
        ::-webkit-scrollbar { width:5px; }
        ::-webkit-scrollbar-thumb { background:var(--border); border-radius:4px; }

        /* floating AI btn */
        .fab {
            position: fixed;
            bottom: 24px; right: 24px;
            width: 46px; height: 46px;
            border-radius: 50%;
            background: var(--purple-main);
            color: #fff;
            border: none;
            cursor: pointer;
            display: flex; align-items: center; justify-content: center;
            box-shadow: 0 4px 20px rgba(92,47,212,0.4);
            z-index: 80;
            transition: transform 0.2s, background 0.15s;
        }
        .fab:hover { background: var(--purple-dark); transform: scale(1.06); }

        /* ═══════════════════════════════════════════════
           RESPONSIVE BREAKPOINTS
        ═══════════════════════════════════════════════ */

        /* ── Tablet: 768px – 1024px ── */
        @media (max-width: 1024px) {
            .stat-grid { grid-template-columns: repeat(2, 1fr); }
            .dash-grid { grid-template-columns: 1fr; }
            .premium-card { flex-direction: row; flex-wrap: wrap; align-items: flex-start; }
            .premium-card ul { flex: 1; min-width: 180px; }
            .search-wrap { width: 160px; }
        }

        /* ── Small tablet / large phone: ≤ 768px ── */
        @media (max-width: 768px) {
            /* sidebar becomes off-canvas drawer */
            .sidebar {
                position: fixed;
                top: 0; left: 0;
                height: 100%;
                transform: translateX(-100%);
                box-shadow: 4px 0 24px rgba(0,0,0,0.25);
            }
            .sidebar.open { transform: translateX(0); }
            .sidebar-close { display: flex; }

            /* hamburger shows */
            .hamburger { display: flex; }

            /* top search hides on small screens */
            .search-wrap { display: none; }

            /* panels take full width */
            .panels { padding: 16px; }

            /* stat grid 2 col */
            .stat-grid { grid-template-columns: repeat(2, 1fr); gap: 10px; }

            /* dash stacks */
            .dash-grid { grid-template-columns: 1fr; }

            /* premium card stacks nicely */
            .premium-card { flex-direction: column; }

            /* chat: hide list, show window only (list accessible via back btn) */
            .chat-layout { flex-direction: column; height: auto; }
            .chat-list {
                width: 100%;
                max-height: 220px;
            }
            .chat-window { min-height: 360px; }

            /* toolbar wraps and btn-primary full-width on very small */
            .toolbar { gap: 8px; }
            .proc-toolbar { gap: 8px; }

            /* filters scroll horizontally */
            .proc-toolbar {
                overflow-x: auto;
                flex-wrap: nowrap;
                -webkit-overflow-scrolling: touch;
                padding-bottom: 4px;
            }
            .proc-toolbar .search-bar { min-width: 160px; }
            .proc-toolbar .btn-primary { margin-left: 0; }
        }

        /* ── Mobile: ≤ 480px ── */
        @media (max-width: 480px) {
            :root { --topbar-h: 56px; }

            .topbar { padding: 0 14px; }
            .topbar-title { font-size: 17px; }

            .stat-grid { grid-template-columns: repeat(2, 1fr); gap: 8px; }
            .stat-value { font-size: 22px; }

            .panels { padding: 12px; }

            /* hide view-toggle & select-pill on mobile to save space */
            .view-toggle { display: none; }
            .select-pill  { display: none; }

            /* toolbar: search full width, buttons right */
            .toolbar { flex-wrap: wrap; }
            .search-bar { max-width: 100%; flex: 1 1 100%; order: -1; }
            .btn-outline, .btn-primary { font-size: 12px; padding: 7px 12px; }

            /* collection name truncate */
            .collection-name, .proc-name, .asset-name { font-size: 13px; }
            .count-badge { font-size: 11px; padding: 2px 8px; }

            /* chat */
            .chat-layout { gap: 12px; }
            .chat-list { max-height: 180px; }
            .msg-bubble { max-width: 80%; font-size: 12px; }

            /* lib tabs font */
            .lib-tab { font-size: 12px; padding: 9px 12px; }

            /* premium stacks fully */
            .premium-card h3 { font-size: 15px; }

            /* fab smaller */
            .fab { width: 40px; height: 40px; bottom: 16px; right: 16px; }
        }

        /* ── Very small: ≤ 360px ── */
        @media (max-width: 360px) {
            .stat-grid { grid-template-columns: 1fr 1fr; }
            .stat-card  { padding: 14px; }
            .stat-value { font-size: 20px; }
            .filter-pill { font-size: 11px; padding: 6px 10px; }
        }

        .icon-btn{
    background:none;
    border:none;
    cursor:pointer;
    padding:0;
}


    </style>
</head>
<body>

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

        <button class="nav-item" data-tab="library" onclick="closeSidebar()">
            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="flex-shrink:0"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/></svg>
            <span class="nav-item-label">Library</span>
        </button>

        <button class="nav-item" data-tab="procurement" onclick="closeSidebar()">
            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="flex-shrink:0"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/></svg>
            <span class="nav-item-label">Procurement</span>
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
        <div class="sidebar-user-name">
            {{ $profile->first_name }} {{ $profile->last_name }}
        </div>

        <div class="sidebar-user-email">
            {{ $user->email }}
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
            <div class="search-wrap">
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="#9ca3af" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                <input type="text" placeholder="Search…">
            </div>
            <button class="icon-btn" title="Notifications">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg>
            </button>
            <form action="{{ route('logout') }}" method="POST" style="display:inline;">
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

        <!-- ── DASHBOARD ── -->
        <div class="panel active" id="panel-dashboard">
            <div class="stat-grid">
                <div class="stat-card">
                    <div class="stat-label">Products</div>
                    <div class="stat-value">8</div>
                </div>
                <div class="stat-card">
                    <div class="stat-label">Quoting</div>
                    <div class="stat-value">0</div>
                </div>
                <div class="stat-card">
                    <div class="stat-label">Sampling</div>
                    <div class="stat-value">0</div>
                </div>
                <div class="stat-card">
                    <div class="stat-label">Production</div>
                    <div class="stat-value">0</div>
                </div>
            </div>

            <!-- ── Quick Start Buttons ── -->
<div class="quick-start">
    <button class="qs-btn primary-qs" onclick="goToProducts()">
        <div class="qs-icon">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
        </div>
        <div class="qs-label">Build from scratch</div>
        <div class="qs-desc">Start with a blank product and configure every detail</div>
    </button>
    <button class="qs-btn" onclick="toggleUpload()">
        <div class="qs-icon">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="var(--purple-main)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>
        </div>
        <div class="qs-label">Upload tech pack</div>
        <div class="qs-desc">Import your existing tech pack PDF</div>
    </button>
</div>

<!-- ── Upload Drop Zone (hidden by default) ── -->
<div class="upload-zone-wrapper" id="uploadZoneWrapper">
    <div class="upload-zone" id="uploadZone"
         onclick="document.getElementById('techpackInput').click()"
         ondragover="handleDragOver(event)"
         ondragleave="handleDragLeave(event)"
         ondrop="handleDrop(event)">
        <div class="upload-zone-icon">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="12" y1="18" x2="12" y2="12"/><line x1="9" y1="15" x2="12" y2="12"/><line x1="15" y1="15" x2="12" y2="12"/></svg>
        </div>
        <h4>Drop your tech pack here</h4>
        <p>or click to browse your files</p>
        <span class="pdf-badge">
            <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
            PDF only
        </span>
    </div>
    <div class="upload-progress" id="uploadProgress">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="var(--purple-main)" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
        <span class="upload-progress-name" id="uploadFileName">techpack.pdf</span>
        <span style="font-size:11px;color:var(--green);font-weight:600;">✓ Ready</span>
        <button class="upload-remove" onclick="clearUpload(event)" title="Remove">✕</button>
    </div>
    <input type="file" id="techpackInput" class="upload-file-input" accept=".pdf" onchange="handleFileSelect(event)">
</div>

           

                <div class="premium-card">
                    <h3>Individual Success<br>Premium Subscription</h3>
                    <ul>
                        <li>1 month Premium free</li>
                        <li>2 months free for students</li>
                        <li>Cancel anytime</li>
                        <li>Best deals &amp; offers monthly</li>
                    </ul>
                    <button class="subscribe-btn">Subscribe</button>
                </div>
            </div>
        

        <!-- ── CHAT ── -->
        <div class="panel" id="panel-chat">
            <div class="chat-layout">
                <div class="chat-list">
                    <div class="chat-list-header">Messages</div>
                    <div class="chat-item active">
                        <div class="chat-avatar">LW</div>
                        <div class="chat-info">
                            <div class="chat-name">PurlStudios Support</div>
                            <div class="chat-preview">How can we help you today?</div>
                        </div>
                        <div class="chat-time">now</div>
                    </div>
                    <div class="chat-item">
                        <div class="chat-avatar" style="background:linear-gradient(135deg,#f59e0b,#ef4444)">SM</div>
                        <div class="chat-info">
                            <div class="chat-name">Sampling Manager</div>
                            <div class="chat-preview">Your sample request has been received</div>
                        </div>
                        <div class="chat-time">2h</div>
                    </div>
                </div>

                <div class="chat-window">
                    <div class="chat-win-header">
                        <div class="chat-avatar" style="width:30px;height:30px;font-size:10px;">LW</div>
                        <div>
                            <div class="chat-win-name">PurlStudios Support</div>
                            <div class="chat-win-status">● Online</div>
                        </div>
                    </div>
                    <div class="chat-messages">
                        <div class="msg">
                            <div class="chat-avatar" style="width:26px;height:26px;font-size:9px;flex-shrink:0;">LW</div>
                            <div>
                                <div class="msg-bubble">Hi Umair! Welcome to PurlStudios. How can we help you today?</div>
                                <div class="msg-time">10:00 AM</div>
                            </div>
                        </div>
                        <div class="msg mine">
                            <div>
                                <div class="msg-bubble">I'd like to get a quote for my activewear collection.</div>
                                <div class="msg-time" style="text-align:right;">10:02 AM</div>
                            </div>
                        </div>
                        <div class="msg">
                            <div class="chat-avatar" style="width:26px;height:26px;font-size:9px;flex-shrink:0;">LW</div>
                            <div>
                                <div class="msg-bubble">Great! Please share your product specs and we'll get back to you within 24 hours.</div>
                                <div class="msg-time">10:03 AM</div>
                            </div>
                        </div>
                    </div>
                    <div class="chat-input-bar">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#9ca3af" stroke-width="2"><path d="M21.44 11.05l-9.19 9.19a6 6 0 0 1-8.49-8.49l9.19-9.19a4 4 0 0 1 5.66 5.66l-9.2 9.19a2 2 0 0 1-2.83-2.83l8.49-8.48"/></svg>
                        <input class="chat-input" type="text" placeholder="Type a message…">
                        <button class="send-btn">
                            <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2.5"><line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- ── PRODUCTS ── -->
        <div class="panel" id="panel-products">
            <div class="toolbar">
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
                <div class="select-pill">
                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z"/></svg>
                    Collection
                    <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 12 15 18 9"/></svg>
                </div>
                <button class="btn-outline">+ New collection</button>
                <button class="btn-primary">+ New product</button>
            </div>

            <div class="collection-group">
                <div class="collection-header" onclick="toggleCollection(this)">
                    <div class="collection-header-left">
                        <div class="collection-name">Untitled Collection</div>
                        <span class="count-badge">1 product</span>
                    </div>
                    <div style="display:flex;align-items:center;gap:10px;">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#9ca3af" stroke-width="2"><circle cx="12" cy="12" r="1"/><circle cx="19" cy="12" r="1"/><circle cx="5" cy="12" r="1"/></svg>
                        <svg class="chevron" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#9ca3af" stroke-width="2"><polyline points="6 9 12 15 18 9"/></svg>
                    </div>
                </div>
                <div class="collection-body">
                    <div style="padding:10px;background:var(--card);border:1px solid var(--border);border-top:none;border-radius:0 0 var(--radius) var(--radius);">
                        <div style="display:flex;align-items:center;gap:12px;padding:10px;border-radius:8px;background:var(--bg);flex-wrap:wrap;">
                            <div style="width:44px;height:44px;border-radius:8px;background:linear-gradient(135deg,var(--purple-pale),var(--purple-light));display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="var(--purple-main)" stroke-width="2"><path d="M20.38 3.46 16 2a4 4 0 0 1-8 0L3.62 3.46a2 2 0 0 0-1.34 2.23l.58 3.57a1 1 0 0 0 .99.84H6v10c0 1.1.9 2 2 2h8a2 2 0 0 0 2-2V10h2.15a1 1 0 0 0 .99-.84l.58-3.57a2 2 0 0 0-1.34-2.23z"/></svg>
                            </div>
                            <div style="flex:1;min-width:0;">
                                <div style="font-weight:600;font-size:13px;">Custom Hoodie</div>
                                <div style="font-size:12px;color:var(--text-secondary);">ID: PRD-001</div>
                            </div>
                            <span class="tag-pill">Draft</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="collection-group">
                <div class="collection-header" onclick="toggleCollection(this)">
                    <div class="collection-header-left">
                        <div class="collection-name">Example products</div>
                        <span class="count-badge">7 products</span>
                    </div>
                    <div style="display:flex;align-items:center;gap:10px;">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#9ca3af" stroke-width="2"><circle cx="12" cy="12" r="1"/><circle cx="19" cy="12" r="1"/><circle cx="5" cy="12" r="1"/></svg>
                        <svg class="chevron" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#9ca3af" stroke-width="2"><polyline points="6 9 12 15 18 9"/></svg>
                    </div>
                </div>
                <div class="collection-body">
                    <div style="padding:10px 16px 14px;background:var(--card);border:1px solid var(--border);border-top:none;border-radius:0 0 var(--radius) var(--radius);">
                        <p style="font-size:13px;color:var(--text-secondary);text-align:center;padding:10px 0;">7 example products — click to expand details</p>
                    </div>
                </div>
            </div>
        </div>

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
                        <div class="proc-name">Quoting</div>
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
</div><!-- /main -->

<!-- Floating AI Button -->
<button class="fab" title="AI Copilot">
    <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2.5"><path d="M12 2L2 7l10 5 10-5-10-5z"/><path d="M2 17l10 5 10-5"/><path d="M2 12l10 5 10-5"/></svg>
</button>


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
const titles = {
    dashboard:   'Brand Dashboard',
    chat:        'Messages',
    products:    'My Products',
    library:     'Asset Library',
    procurement: 'Procurement',
};

document.querySelectorAll('.nav-item[data-tab]').forEach(btn => {
    btn.addEventListener('click', () => {
        const tab = btn.dataset.tab;
        document.querySelectorAll('.nav-item').forEach(b => b.classList.remove('active'));
        btn.classList.add('active');
        document.querySelectorAll('.panel').forEach(p => p.classList.remove('active'));
        document.getElementById('panel-' + tab).classList.add('active');
        document.getElementById('page-title').textContent = titles[tab] || tab;
    });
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
</script>

</body>
</html>