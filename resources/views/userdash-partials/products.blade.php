{{-- resources/views/userdash-partials/products.blade.php --}}

<turbo-frame id="products-panel">

@php
    $allCollectionsForSelect = $collections;
@endphp

<!-- ══════════════════════════════════════════════════
     PRODUCTS PANEL  (single wrapper — tab system controls this one div)
═════════════════════════════════════════════════ -->

@vite([
    'resources/css/userdashboard-css/products-panel.css',
    // 'resources/js/userdashboard-js/products-panel.js',
])


    {{-- ── SCREEN 1: Collections list (default) ── --}}
    <div id="products-main-screen">

        {{-- Toolbar --}}
        <div class="toolbar">
            <div class="search-bar">
    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="#9ca3af" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
    <input type="text" id="productSearch" placeholder="Search by product name or ID">
</div>
            <div class="view-toggle">
    <button class="view-btn" data-view="list" onclick="setProductView('list')">
        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="8" y1="6" x2="21" y2="6"/><line x1="8" y1="12" x2="21" y2="12"/><line x1="8" y1="18" x2="21" y2="18"/><line x1="3" y1="6" x2="3.01" y2="6"/><line x1="3" y1="12" x2="3.01" y2="12"/><line x1="3" y1="18" x2="3.01" y2="18"/></svg>
    </button>
    <button class="view-btn active" data-view="grid" onclick="setProductView('grid')">
        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/></svg>
    </button>
</div>
            <button class="btn-outline" onclick="openModal('modal-add-collection')">+ New collection</button>
            <button class="btn-primary" onclick="openNewProductScreen()">+ New product</button>
        </div>

        {{-- Collections --}}
        <div id="collections-container">

            @forelse($collections as $col)
            <div class="collection-group" data-collection-id="{{ $col->id }}">
                <div class="collection-header" onclick="toggleCollection(this)">
                    <div class="collection-header-left">
                        <div class="collection-name">{{ $col->name }}</div>
                        <span class="count-badge">{{ $col->products->count() }} {{ Str::plural('product', $col->products->count()) }}</span>
                    </div>
                    <div style="display:flex;align-items:center;gap:10px;">
                        <div class="collection-menu-wrap" style="position:relative;" onclick="event.stopPropagation()">
                            <!-- <div class="collection-menu-btn" onclick="toggleMenu({{ $col->id }})" style="cursor:pointer;padding:4px;border-radius:6px;">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#6b7280" stroke-width="2">
                                    <circle cx="12" cy="5" r="1.5" fill="#6b7280"/>
                                    <circle cx="12" cy="12" r="1.5" fill="#6b7280"/>
                                    <circle cx="12" cy="19" r="1.5" fill="#6b7280"/>
                                </svg>
                            </div> -->
                            <div class="collection-dropdown" id="col-menu-{{ $col->id }}" style="display:none;position:absolute;right:0;top:32px;background:#fff;border:1px solid var(--border);border-radius:10px;box-shadow:0 4px 16px rgba(0,0,0,0.1);z-index:200;min-width:160px;">
                                <button onclick="openEditCollection({{ $col->id }}, '{{ addslashes($col->name) }}')" style="display:flex;align-items:center;gap:8px;width:100%;padding:10px 14px;border:none;background:none;font-size:13px;cursor:pointer;color:var(--text-primary);">
                                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                                    Edit collection
                                </button>
                                <button onclick="confirmDeleteCollection({{ $col->id }})" style="display:flex;align-items:center;gap:8px;width:100%;padding:10px 14px;border:none;background:none;font-size:13px;cursor:pointer;color:#ef4444;">
                                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14H6L5 6"/><path d="M10 11v6"/><path d="M14 11v6"/><path d="M9 6V4h6v2"/></svg>
                                    Delete collection
                                </button>
                            </div>
                        </div>
                        <svg class="chevron" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="#9ca3af" stroke-width="2"><polyline points="6 9 12 15 18 9"/></svg>
                    </div>
                </div>
                <div class="collection-body">
                    <div style="padding:16px;background:var(--card);border:1px solid var(--border);border-top:none;border-radius:0 0 var(--radius) var(--radius);">
                        @if($col->products->isEmpty())
                            <div class="empty-collection-state" style="text-align:center;padding:32px 16px;">
                                <div style="width:48px;height:48px;border-radius:12px;background:var(--purple-pale);display:flex;align-items:center;justify-content:center;margin:0 auto 12px;">
                                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="var(--purple-main)" stroke-width="2"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/></svg>
                                </div>
                                <h4 style="font-size:14px;font-weight:600;margin-bottom:6px;">No products yet!</h4>
                                <p style="font-size:13px;color:var(--text-secondary);margin-bottom:14px;">Start building your collection by adding your first product.</p>
                                <button class="btn-primary" onclick="openNewProductScreen({{ $col->id }})">+ Add new product</button>
                            </div>
                        @else
                            <div class="product-grid" data-collection="{{ $col->id }}">
                                @foreach($col->products as $product)
                                    @include('userdash-partials.product-card', ['product' => $product])
                                @endforeach
                            </div>
                        @endif
                    </div>
                </div>
            </div>
            @empty
            @endforelse

            @if($uncollected->isNotEmpty())
            @php
                // Products with no collection are split by origin:
                //   • Tech Pack Builder products  → "Pre Developed Fits"
                //   • everything else (uploads)   → "My Uploads"
                // Nothing is re-assigned in the DB — this is display-only,
                // so collection_id stays null exactly as before.
                $predevFits    = $uncollected->where('source_type', 'techpack_builder')->values();
                $uploadsOnly   = $uncollected->where('source_type', '!=', 'techpack_builder')->values();
            @endphp

            @if($predevFits->isNotEmpty())
            <div class="collection-group" data-collection-id="predeveloped-fits">
                <div class="collection-header" onclick="toggleCollection(this)">
                    <div class="collection-header-left">
                        <div class="collection-name">Pre Developed Fits</div>
                        <span class="count-badge">{{ $predevFits->count() }} {{ Str::plural('product', $predevFits->count()) }}</span>
                    </div>
                    <div style="display:flex;align-items:center;gap:10px;">
                        <svg class="chevron" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="#9ca3af" stroke-width="2"><polyline points="6 9 12 15 18 9"/></svg>
                    </div>
                </div>
                <div class="collection-body">
                    <div style="padding:16px;background:var(--card);border:1px solid var(--border);border-top:none;border-radius:0 0 var(--radius) var(--radius);">
                        <div class="product-grid">
                            @foreach($predevFits as $product)
                                @include('userdash-partials.product-card', ['product' => $product])
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
            @endif

            @if($uploadsOnly->isNotEmpty())
            <div class="collection-group" data-collection-id="uncollected">
                <div class="collection-header" onclick="toggleCollection(this)">
                    <div class="collection-header-left">
                        <div class="collection-name">My Uploads</div>
                        <span class="count-badge">{{ $uploadsOnly->count() }} {{ Str::plural('product', $uploadsOnly->count()) }}</span>
                    </div>
                    <div style="display:flex;align-items:center;gap:10px;">
                        <svg class="chevron" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="#9ca3af" stroke-width="2"><polyline points="6 9 12 15 18 9"/></svg>
                    </div>
                </div>
                <div class="collection-body">
                    <div style="padding:16px;background:var(--card);border:1px solid var(--border);border-top:none;border-radius:0 0 var(--radius) var(--radius);">
                        <div class="product-grid">
                            @foreach($uploadsOnly as $product)
                                @include('userdash-partials.product-card', ['product' => $product])
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
            @endif
            @endif

        </div>{{-- /collections-container --}}
    </div>{{-- /products-main-screen --}}


    {{-- ── SCREEN 2: Choose creation method ── --}}
    <div id="new-product-screen" style="display:none;">
        <div class="npc-wrap">

            <div class="npc-header">
                <div>
                    <h2 class="npc-title">How would you like to create your product?</h2>
                    <p class="npc-subtitle">Simple pricing. No hidden fees. Switch or cancel whenever you like.</p>
                </div>
                <button class="npc-back-btn" onclick="closeNewProductScreen()">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/></svg>
                    Back
                </button>
            </div>

            <div class="npc-cards">
                <div class="npc-card npc-card--desktop-only" onclick="startPreDevelopedFits()">
                    <div class="npc-card-top">
                        <div class="npc-icon npc-icon--purple">
                            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2">
                                <path d="M20.38 3.46L16 2a4 4 0 0 1-8 0L3.62 3.46a2 2 0 0 0-1.34 2.23l.58 3.47a1 1 0 0 0 .99.84H6v10a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2V10h2.15a1 1 0 0 0 .99-.84l.58-3.47a2 2 0 0 0-1.34-2.23z"/>
                            </svg>
                        </div>
                        <span class="npc-plus">+</span>
                    </div>
                    <h3 class="npc-card-title">Pre Developed Fits</h3>
                    <p class="npc-card-desc">Create your techpack step by step with full control over every detail</p>
                    <button type="button" class="npc-btn npc-btn--primary" onclick="event.stopPropagation(); startPreDevelopedFits()">+ Create Product</button>

                    {{-- Replaces the button below 769px: the step-by-step tech pack
                         builder needs a wide screen to be usable. Hidden on desktop. --}}
                    <p class="npc-desktop-note">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <rect x="2" y="3" width="20" height="14" rx="2"/><line x1="8" y1="21" x2="16" y2="21"/><line x1="12" y1="17" x2="12" y2="21"/>
                        </svg>
                        Log in on desktop to use this feature.
                    </p>
                </div>

                <div class="npc-card" onclick="showProductForm('upload')">
                    <div class="npc-card-top">
                        <div class="npc-icon npc-icon--pale">
                            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="var(--purple-main)" stroke-width="2">
                                <path d="M17 1l4 4-4 4"/><path d="M3 11V9a4 4 0 0 1 4-4h14"/>
                                <path d="M7 23l-4-4 4-4"/><path d="M21 13v2a4 4 0 0 1-4 4H3"/>
                            </svg>
                        </div>
                        <span class="npc-plus">+</span>
                    </div>
                    <h3 class="npc-card-title">Build from Scratch</h3>
                    <p class="npc-card-desc">Upload your own techpack file</p>
                    <button type="button" class="npc-btn npc-btn--secondary" onclick="event.stopPropagation(); showProductForm('upload')">+ Upload Product</button>
                </div>
            </div>

            <div class="npc-support-card">
                <div class="npc-support-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 259 273"><path fill="#aad4d4" d="M110 29.4c-19 4.4-33.3 12-46.9 25-13.3 12.8-22.2 28.2-26.2 45.1-1.2 4.9-3 10.6-4 12.5-6.2 11.7-6.4 12.3-6.4 20.5 0 6.2.6 9.2 2.4 13.3 3 6.7 11.4 14.5 18 16.7 4.1 1.3 5.1 2.2 6.7 5.8 7.5 16.5 22.8 31.8 40.5 40.2 11.8 5.5 21.5 7.6 35.4 7.6 15.1 0 24.2-2.2 38.3-9.2 15.7-7.9 29.1-21.4 36.8-37.1 2.5-5.1 3.3-5.9 7.3-7.3 2.4-.8 4.7-1.3 4.9-1 1 1-3 13.1-7 21.1-12.7 25.8-37.7 44-66.8 48.8-3.1.5-3.7.2-5.1-2.3-3.8-6.6-14.1-5.9-17.5 1.2-2 4.1-1.4 7.5 2 11.4 2 2.3 3.2 2.8 7.1 2.8 4.2 0 5.1-.4 7.6-3.4s3.9-3.7 11.1-5.2c37.1-7.5 66.7-36.8 74.6-73.9 1-4.6 2.7-9 4.4-11.4 7.7-10.8 7.5-25.6-.6-37-2-2.8-3.7-6.6-4.1-9.2-1.5-10.4-8.4-26.2-16-37-5.9-8.2-19.7-21-28.1-26-8.1-4.7-17.5-8.7-25.9-11-7.9-2.2-34.7-2.8-42.5-1m41.5 6.5c24.2 6.2 45.7 23.5 57.4 46.1 3.4 6.5 8.1 19.4 8.1 22.1 0 .5-1.5.2-3.2-.5-1.8-.8-4.1-1.7-5-2s-2.5-2.5-3.6-5c-5.6-12.4-18.5-26.9-31.4-34.9-14.9-9.3-31.1-13.4-49.1-12.4-13.1.7-19.8 2.5-32.2 8.6C76 66 63.2 78.6 54.4 95.2c-1.9 3.8-4.2 6.8-5 6.8s-2.9.7-4.5 1.6c-1.7.8-3.3 1.3-3.6 1-.8-.8 2.6-11.6 6.2-19.2 12.3-26.8 36.3-45.4 65.8-51 9.9-1.9 28-1.2 38.2 1.5m-2 35.6c37.7 12.6 55.2 54.4 37.6 90-7.2 14.5-20.9 26.7-36.4 32.4-6.5 2.3-8.6 2.6-21.2 2.6-12.9-.1-14.6-.3-21.5-2.9-10.5-4-19-9.7-26-17.4-23.1-25.2-22.5-64.4 1.5-88.7 17.4-17.6 42.9-23.8 66-16"/><path fill="#5500d4" d="M94.4 112.9c-7.1 4.3-9.7 10.9-6.9 17.9 4.1 10.3 16.6 12.2 24.4 3.8 3.6-3.9 4.1-11.9.9-16.6-4.4-6.5-12.4-8.7-18.4-5.1m57.6-.1c-5.5 2.7-8.3 7.7-7.8 14 .7 8.3 7.3 13.9 15.4 12.9 5.6-.6 9.8-3.7 11.9-8.9s1.4-9.6-2.2-13.9c-4.8-5.7-11.2-7.2-17.3-4.1"/></svg>
                </div>
                <h3 class="npc-support-title">Bring your vision to life with confidence.</h3>
                <p class="npc-support-desc">Our live support team helps you refine designs, answer questions, and confirm details before sampling begins.</p>
                <a href="/dashboard/tab/chat" class="npc-btn npc-btn--support">Contact Support</a>
            </div>

        </div>
    </div>{{-- /new-product-screen --}}

    <style>
    .npc-wrap { max-width:100%; margin:0 auto; padding:8px 4px 40px; font-family:'poppins', sans-serif; }

    .npc-header { display:flex; align-items:flex-start; justify-content:space-between; gap:20px; margin-bottom:28px; }
    .npc-title { font-size:24px; font-weight:700; color:var(--text-primary,#1f2937); margin:0 0 6px; letter-spacing:-0.3px; }
    .npc-subtitle { font-size:14px; color:var(--text-secondary,#6b7280); margin:0; }

    .npc-back-btn {
        display:inline-flex; align-items:center; gap:8px;
        padding:11px 22px; border-radius:999px;
        background:#fff; border:1px solid var(--border,#e5e7eb);
        font-size:14px; font-weight:600; color:var(--text-primary,#1f2937);
        cursor:pointer; flex-shrink:0; transition:all .2s ease;
    }
    .npc-back-btn:hover { border-color:var(--purple-main); color:var(--purple-main); }

    .npc-cards { display:grid; grid-template-columns:1fr 1fr; gap:24px; margin-bottom:24px; }

    .npc-card {
        position:relative;
        background:#fff;
        border:1.5px solid var(--border,#e5e7eb);
        border-radius:20px;
        padding:28px;
        cursor:pointer;
        transition:all .25s cubic-bezier(.16,1,.3,1);
    }
    /* The purple border is a hover affordance, not a selected state - nothing
       selects these cards, they both just open a form. Width stays 1.5px so
       the card cannot reflow on hover; the ring is a box-shadow, which does
       not take up layout space. :focus-visible keeps it reachable by keyboard,
       since these are clickable divs. */
    .npc-card:hover,
    .npc-card:focus-visible {
        border-color:var(--purple-main);
        transform:translateY(-2px);
        box-shadow:0 0 0 4px rgba(124,58,237,.08), 0 12px 28px rgba(0,0,0,.06);
    }

    /* ── Desktop-only card ───────────────────────────────────────────
       The step-by-step tech pack builder is a wide, multi-column form and
       is not usable on a phone, so below 769px the Pre Developed Fits card
       is dimmed and its button is replaced by a note. "Build from Scratch"
       (upload your own file) is left alone - that one works fine on mobile.
       startPreDevelopedFits() enforces the same rule in JS, so a tap cannot
       get through even if this CSS never loads. */
    .npc-desktop-note { display:none; }

    @media (max-width: 768px) {
        .npc-card--desktop-only {
            cursor:default;
            background:#fbfbfd;
            border-style:dashed;
        }
        /* neutralise the hover affordance - there is nothing to click */
        .npc-card--desktop-only:hover,
        .npc-card--desktop-only:focus-visible {
            transform:none;
            border-color:var(--border,#e5e7eb);
            box-shadow:none;
        }
        .npc-card--desktop-only .npc-icon,
        .npc-card--desktop-only .npc-card-title,
        .npc-card--desktop-only .npc-card-desc { opacity:.55; }

        .npc-card--desktop-only .npc-btn { display:none; }

        .npc-card--desktop-only .npc-desktop-note {
            display:flex;
            align-items:center;
            gap:8px;
            margin:0;
            padding:12px 14px;
            border-radius:12px;
            background:var(--purple-pale,rgba(124,58,237,.08));
            color:var(--purple-main,#7c3aed);
            font-size:13px;
            font-weight:600;
            line-height:1.4;
        }
        .npc-card--desktop-only .npc-desktop-note svg { flex-shrink:0; }
    }

    .npc-card-top { display:flex; align-items:flex-start; justify-content:space-between; margin-bottom:20px; }

    .npc-icon { width:48px; height:48px; border-radius:14px; display:flex; align-items:center; justify-content:center; flex-shrink:0; }
    .npc-icon--purple { background:linear-gradient(135deg,#6d28d9,#7c3aed); }
    .npc-icon--pale { background:var(--purple-pale,rgba(124,58,237,.1)); }

    .npc-plus { font-size:22px; font-weight:300; color:var(--border,#e5e7eb); line-height:1; }

    .npc-card-title { font-size:19px; font-weight:700; color:var(--text-primary,#1f2937); margin:0 0 8px; }
    .npc-card-desc { font-size:13.5px; color:var(--text-secondary,#6b7280); line-height:1.55; margin:0 0 24px; }

    .npc-btn {
        display:block; width:100%; text-align:center;
        padding:14px; border-radius:999px; border:none;
        font-size:14px; font-weight:600; cursor:pointer;
        transition:all .25s cubic-bezier(.16,1,.3,1);
        text-decoration:none; box-sizing:border-box;
    }
    .npc-btn--primary { background:linear-gradient(135deg,var(--purple-main,#7c3aed),#8b5cf6); color:#fff; box-shadow:0 4px 16px rgba(124,58,237,.3); }
    .npc-btn--primary:hover { box-shadow:0 8px 24px rgba(124,58,237,.4); transform:translateY(-1px); }

    .npc-btn--secondary { background:#f3f4f6; color:var(--text-primary,#1f2937); }
    .npc-btn--secondary:hover { background:#e5e7eb; }

    .npc-support-card {
        background:#fff;
        border:1px solid var(--border,#e5e7eb);
        border-radius:20px;
        padding:56px 24px;
        text-align:center;
    }
    .npc-support-icon {
        width:96px; height:96px; border-radius:50%;
        background:var(--purple-pale,rgba(124,58,237,.06));
        display:flex; align-items:center; justify-content:center;
        margin:0 auto 24px;
    }
    .npc-support-title { font-size:22px; font-weight:700; color:var(--text-primary,#1f2937); margin:0 0 10px; }
    .npc-support-desc { font-size:14px; color:var(--text-secondary,#6b7280); max-width:480px; margin:0 auto 24px; line-height:1.6; }
    .npc-btn--support {
        display:inline-block; width:auto; padding:13px 32px;
        background:linear-gradient(135deg,var(--purple-main,#7c3aed),#8b5cf6);
        color:#fff; box-shadow:0 4px 16px rgba(124,58,237,.3);
    }
    .npc-btn--support:hover { box-shadow:0 8px 24px rgba(124,58,237,.4); transform:translateY(-1px); }

    @media (max-width:900px) {
        .npc-cards { grid-template-columns:1fr; }
        .npc-header { flex-direction:column; }
    }
    </style>


    {{-- ── SCREEN 3: Product form ── --}}
    <div id="product-form-screen" style="display:none;">
        <div style="max-width:90%);margin:0 auto;padding:20px 0;">

            <div class="b-wflex" style="display: flex; align-items:center; gap:30px; margin-bottom:30px">
            <button onclick="backToChoice()" style="display:flex;align-items:center;gap:6px;background:var(--card);border:1px solid var(--border);border-radius:50%;width:46px;height:46px;cursor:pointer;justify-content:center;color:var(--text-secondary);">
                <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="15 18 9 12 15 6"/></svg>
            </button>

            <div>
            <h2 id="product-form-title" style="font-size:22px;font-weight:700;margin-bottom:10px;"></h2>
            <p id="product-form-subtitle" style="font-size:13px;color:var(--text-secondary);"></p>
            </div>
            </div>

            <form id="product-form" enctype="multipart/form-data" onsubmit="submitProductForm(event)">
                @csrf
                <input type="hidden" name="source_type" id="product-source-type" value="upload">
                <input type="hidden" name="collection_id" id="form-collection-id" value="">

                <div style="display:flex;flex-direction:column;gap:16px;">

                    <div>
                        <label class="form-label">Product Name <span style="color:#ef4444;">*</span></label>
                        <input type="text" name="name" id="pf-name" class="form-input" placeholder="e.g. Classic Tee" required>
                    </div>

                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:14px;">
                    <div>
    <label class="form-label">Product Type <span style="color:#ef4444;">*</span></label>
    <select name="product_type" id="pf-type" class="form-input" required>
        <option value="">Select type…</option>
        <option value="T-Shirt">T-Shirt</option>
        <option value="Hoodie">Longsleeve shirt</option>
        <option value="Jacket">Hoodie</option>
        <option value="Pants">Polo</option>
        <option value="Shorts">Henly</option>
        <option value="Dress">Zip hoodie</option>
        <option value="Skirt">Crew neck</option>
        <option value="Outerwear">Tank top</option>
        <option value="Activewear">Tube top</option>
        <option value="Accessories">Track suit</option>
        <option value="Accessories">Sweat shorts</option>
        <option value="Accessories">Sweat pants</option>
        <option value="Others">Others</option>
    </select>
</div>

                    <div>
    <label class="form-label">
        Quantity <span style="color:#ef4444;">*</span>
    </label>
    <input
        type="number"
        name="quantity"
        id="pf-quantity"
        class="form-input"
        min="50"
        value="50"
        placeholder="Minimum 50"
        required>
</div>

                    </div>

                    <div style="display:grid;grid-template-columns:1fr ;gap:14px;">

                        <div>
                        <label class="form-label">Collection</label>
                        <select name="collection_id" id="pf-collection" class="form-input">
                            <option value="">No collection</option>
                            @foreach($allCollectionsForSelect as $col)
                                <option value="{{ $col->id }}">{{ $col->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    </div>

                    <div>
                        <label class="form-label">Description <span style="font-size:11px;color:var(--text-light);">(optional)</span></label>
                        <textarea name="description" id="pf-description" class="form-input" rows="3" placeholder="Add any notes or description…" style="resize:vertical;"></textarea>
                    </div>

                    <div id="pf-file-wrap">
                        <label class="form-label">Upload File <span style="color:#ef4444;">*</span></label>
                        <div class="upload-zone" id="pf-drop-zone" onclick="document.getElementById('pf-file-input').click()">
                            <div class="upload-zone-icon">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>
                            </div>
                            <h4>Drop your file here or click to browse</h4>
                            <p>Supports JPG, PNG, GIF, PDF — max 20 MB</p>
                            <span class="pdf-badge">
                                <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/></svg>
                                PDF supported
                            </span>
                        </div>
                        <input type="file" id="pf-file-input" name="file" accept="image/*,.pdf" class="upload-file-input" onchange="handleFileSelect(this)">
                        <div class="upload-progress" id="pf-file-preview">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="var(--purple-main)" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/></svg>
                            <span class="upload-progress-name" id="pf-file-name"></span>
                            <button type="button" class="upload-remove" onclick="clearFile()">✕</button>
                        </div>
                    </div>

                </div>

                <div style="margin-top:24px;display:flex;gap:10px;justify-content:flex-end;">
                    <button type="button" onclick="backToChoice()" class="btn-outline">Cancel</button>
                    <button type="submit" id="product-form-submit" class="btn-primary">Submit</button>
                </div>
            </form>
        </div>
    </div>{{-- /product-form-screen --}}


    </div>{{-- /product-form-screen --}}

   @include('userdash-partials.techpeck')

     {{-- ══ MODALS (inside panel but fixed-position so always visible) ══ --}}

    {{-- ══ MODALS (inside panel but fixed-position so always visible) ══ --}}

    <div class="modal-overlay" id="modal-add-collection" style="display:none;">
        <div class="modal-box">
            <h3 class="modal-title">Add New Collection</h3>
            <div style="margin-bottom:16px;">
                <label class="form-label">Collection Name</label>
                <input type="text" id="new-collection-name" class="form-input" placeholder="e.g. Summer 2025">
            </div>
            <div style="display:flex;gap:10px;justify-content:flex-end;">
                <button class="btn-outline" onclick="closeModal('modal-add-collection')">Close</button>
                <button class="btn-primary" onclick="submitAddCollection()">Add New Collection</button>
            </div>
        </div>
    </div>

    <div class="modal-overlay" id="modal-edit-collection" style="display:none;">
        <div class="modal-box">
            <h3 class="modal-title">Edit Collection</h3>
            <input type="hidden" id="edit-col-id">
            <div style="margin-bottom:16px;">
                <label class="form-label">Collection Name</label>
                <input type="text" id="edit-collection-name" class="form-input">
            </div>
            <div style="display:flex;gap:10px;justify-content:flex-end;">
                <button class="btn-outline" onclick="closeModal('modal-edit-collection')">Cancel</button>
                <button class="btn-primary" onclick="submitEditCollection()">Save</button>
            </div>
        </div>
    </div>

    <div class="modal-overlay" id="modal-confirm-delete" style="display:none;">
        <div class="modal-box">
            <h3 class="modal-title" style="color:#ef4444;" id="confirm-delete-title">Delete</h3>
            <p id="confirm-delete-msg" style="font-size:14px;color:var(--text-secondary);margin-bottom:20px;"></p>
            <div style="display:flex;gap:10px;justify-content:flex-end;">
                <button class="btn-outline" onclick="closeModal('modal-confirm-delete')">Cancel</button>
                <button id="confirm-delete-btn" class="btn-primary" style="background:#ef4444;">Delete</button>
            </div>
        </div>
    </div>

    <div class="modal-overlay" id="modal-edit-product" style="display:none;">
    <div class="modal-box modal-box-lg">
        <h3 class="modal-title">Edit Product</h3>
        <form id="edit-product-form" enctype="multipart/form-data" onsubmit="submitEditProduct(event)">
            @csrf
            <input type="hidden" id="ep-product-id">
            <input type="hidden" id="ep-remove-image" value="0">

            <div style="display:flex;gap:20px;">

                {{-- Left: image preview + upload --}}
                <div style="flex:0 0 360px;">
                    <label class="form-label">Product Image</label>
                    <div class="ep-image-zone" id="ep-image-zone" onclick="document.getElementById('ep-file-input').click()">
                        <img id="ep-image-preview" src="" alt="" style="display:none;">
                        <div id="ep-image-placeholder" class="ep-image-placeholder">
                            <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="#9ca3af" stroke-width="1.5"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
                            <span>No image</span>
                        </div>
                        <div class="ep-image-overlay">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>
                            <span>Change file</span>
                        </div>
                    </div>
                    <input type="file" id="ep-file-input" accept="image/*,.pdf" style="display:none;" onchange="handleEditFileSelect(this)">
                    <button type="button" id="ep-remove-btn" class="ep-remove-link" onclick="removeEditImage()" style="display:none;">Remove image</button>
                </div>

                {{-- Right: fields --}}
                <div style="flex:1;display:flex;flex-direction:column;gap:14px;min-width:0;">
                    <div>
                        <label class="form-label">Product Name <span style="color:#ef4444;">*</span></label>
                        <input type="text" name="name" id="ep-name" class="form-input" required>
                    </div>
                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">
    <div>
        <label class="form-label">Product Type <span style="color:#ef4444;">*</span></label>
        <select id="ep-type" name="product_type" class="form-input" required>
            <option value="">Select type…</option>
            <option>T-Shirt</option>
            <option>Hoodie</option>
            <option>Jacket</option>
            <option>Pants</option>
            <option>Shorts</option>
            <option>Dress</option>
            <option>Skirt</option>
            <option>Outerwear</option>
            <option>Activewear</option>
            <option>Accessories</option>
            <option>Other</option>
        </select>
    </div>

    <div>
        <label class="form-label">Quantity <span style="color:#ef4444;">*</span></label>
        <input
            type="number"
            id="ep-quantity"
            name="quantity"
            class="form-input"
            min="50"
            required>
    </div>
</div>
                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">
                        <div>
                            <label class="form-label">Gender <span style="color:#ef4444;">*</span></label>
                            <select id="ep-gender" name="gender" class="form-input" required>
                                <option>Men</option><option>Women</option><option>Unisex</option><option>Kids</option>
                            </select>
                        </div>
                        <div style="display:none">
                            <label class="form-label">Season <span style="color:#ef4444;">*</span></label>
                            <select id="ep-season" name="season" class="form-input">
                                <option>SS25</option><option>FW25</option><option>SS26</option><option>FW26</option><option>Year Round</option>
                            </select>
                        </div>
                    </div>
                    <div style="display:none">
                        <label class="form-label">Colorway <span style="color:#ef4444;">*</span></label>
                        <input type="text" id="ep-colorway" name="colorway" class="form-input">
                    </div>
                    <div>
                        <label class="form-label">Collection</label>
                        <select id="ep-collection" name="collection_id" class="form-input">
                            <option value="">No collection</option>
                            @foreach($allCollectionsForSelect as $col)
                                <option value="{{ $col->id }}">{{ $col->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="form-label">Description <span style="font-size:11px;color:var(--text-light);">(optional)</span></label>
                        <textarea id="ep-description" name="description" class="form-input" rows="2" style="resize:vertical;"></textarea>
                    </div>
                </div>
            </div>

            <div style="margin-top:20px;display:flex;gap:10px;justify-content:flex-end;">
                <button type="button" class="btn-outline" onclick="closeModal('modal-edit-product')">Cancel</button>
                <button type="submit" id="ep-save-btn" class="btn-primary">
    <span id="ep-save-btn-text">Save Changes</span>
    <span id="ep-save-btn-spinner" class="btn-spinner" style="display:none;"></span>
</button>
            </div>
        </form>
    </div>
</div>

{{-- QUOTE RECIEPT MODAL --}}
<div class="modal-overlay" id="modal-quote-receipt" style="display:none;">
    <div class="modal-box qr-modal-box">
        <div class="qr-modal-head">
            <h3 class="modal-title" style="margin:0;">Quote Receipt</h3>
            <button class="qr-close-btn" onclick="closeQuoteReceipt()">✕</button>
        </div>
        <div id="quote-receipt-body"></div>
    </div>
</div>


</turbo-frame>