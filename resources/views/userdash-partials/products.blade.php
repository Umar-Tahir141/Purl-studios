
{{-- resources/views/userdash-partials/products.blade.php --}}

<turbo-frame id="products-panel">

@php
    $allCollectionsForSelect = $collections;
@endphp

<!-- ══════════════════════════════════════════════════
     PRODUCTS PANEL  (single wrapper — tab system controls this one div)
════════════════════════════════════════════════════ -->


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
                    <div style="display:flex;align-items:center;gap:10px;" onclick="event.stopPropagation()">
                        <div class="collection-menu-wrap" style="position:relative;">
                            <button class="icon-btn" onclick="toggleCollectionMenu(this, {{ $col->id }})">
                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#9ca3af" stroke-width="2"><circle cx="12" cy="12" r="1"/><circle cx="19" cy="12" r="1"/><circle cx="5" cy="12" r="1"/></svg>
                            </button>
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
                        <svg class="chevron" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#9ca3af" stroke-width="2" onclick="toggleCollection(this.closest('.collection-header'))"><polyline points="6 9 12 15 18 9"/></svg>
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
            <div class="collection-group" data-collection-id="uncollected">
                <div class="collection-header" onclick="toggleCollection(this)">
                    <div class="collection-header-left">
                        <div class="collection-name">My Uploads</div>
                        <span class="count-badge">{{ $uncollected->count() }} {{ Str::plural('product', $uncollected->count()) }}</span>
                    </div>
                    <div style="display:flex;align-items:center;gap:10px;">
                        <svg class="chevron" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#9ca3af" stroke-width="2"><polyline points="6 9 12 15 18 9"/></svg>
                    </div>
                </div>
                <div class="collection-body">
                    <div style="padding:16px;background:var(--card);border:1px solid var(--border);border-top:none;border-radius:0 0 var(--radius) var(--radius);">
                        <div class="product-grid">
                            @foreach($uncollected as $product)
                                @include('userdash-partials.product-card', ['product' => $product])
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
            @endif

        </div>{{-- /collections-container --}}
    </div>{{-- /products-main-screen --}}


    {{-- ── SCREEN 2: Choose creation method ── --}}
    <div id="new-product-screen" style="display:none;">
        <div style="max-width:98%;margin:0 auto;padding:20px 0; width:100%;">

             <div class="btn-wflex" style="margin-bottom: 36px; gap:30px">
            <button onclick="closeNewProductScreen()" style="display:flex;align-items:center;gap:6px;background:var(--card);border:1px solid var(--border);border-radius:50%;width:46px;height:46px;cursor:pointer;justify-content:center;color:var(--text-secondary);">
                <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="15 18 9 12 15 6"/></svg>
            </button>

            <div>
            <h2 style="font-size:26px;font-weight:700;">How would you like to create your product?</h2>
            <p style="color:var(--text-secondary);font-size:14px; margin-top:10px;">Choose the method that works best for you.</p>
            </div>
            </div>

            <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;">
                <div class="qs-card" onclick="showProductForm('scratch')" style="background:var(--card);border:1.5px solid var(--border);border-radius:16px;padding:28px 24px;cursor:pointer;transition:border-color .18s,transform .15s;">
                    <div style="width:52px;height:52px;border-radius:12px;background:var(--purple-pale);display:flex;align-items:center;justify-content:center;margin-bottom:16px;">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="var(--purple-main)" stroke-width="2"><path d="M12 20h9"/><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"/></svg>
                    </div>
                    <h3 style="font-size:17px;font-weight:700;margin-bottom:8px;">Build from scratch</h3>
                    <p style="font-size:13px;color:var(--text-secondary);line-height:1.5;margin-bottom:16px;">Create your techpack step by step with full control over every detail.</p>
                    <span style="color:var(--purple-main);font-size:13px;font-weight:600;">Get started →</span>
                </div>

                <div class="qs-card" onclick="showProductForm('upload')" style="background:var(--card);border:1.5px solid var(--border);border-radius:16px;padding:28px 24px;cursor:pointer;transition:border-color .18s,transform .15s;">
                    <div style="width:52px;height:52px;border-radius:12px;background:var(--purple-pale);display:flex;align-items:center;justify-content:center;margin-bottom:16px;">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="var(--purple-main)" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>
                    </div>
                    <h3 style="font-size:17px;font-weight:700;margin-bottom:8px;">Upload your own</h3>
                    <p style="font-size:13px;color:var(--text-secondary);line-height:1.5;margin-bottom:16px;">Upload an existing design or techpack. Supports JPG, PNG and PDF up to 20MB.</p>
                    <span style="color:var(--purple-main);font-size:13px;font-weight:600;">Get started →</span>
                </div>
            </div>
             <div style="margin-top: 30px; padding-left:20px">
            <h2 style="font-size:26px;font-weight:700;">Bring your vision to life with confidence.</h2>
            <p style="color:var(--text-secondary);font-size:14px; margin-top:10px;">Our live support team helps you refine designs, answer questions, and confirm details before sampling begins.</p>
            </div>
        </div>
    </div>{{-- /new-product-screen --}}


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
                            <option value="Other">Other</option>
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

                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:14px;">
                        <div>
                            <label class="form-label">Gender <span style="color:#ef4444;">*</span></label>
                            <select name="gender" id="pf-gender" class="form-input" required>
                                <option value="">Select…</option>
                                <option value="Men">Men</option>
                                <option value="Women">Women</option>
                                <option value="Unisex">Unisex</option>
                                <option value="Kids">Kids</option>
                            </select>
                        </div>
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



{{-- /panel-products --}}



{{-- ══════════════════════════════════════════════════
     SCOPED CSS
════════════════════════════════════════════════════ --}}
<style>
#panel-products .product-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
    gap: 16px;
    padding: 4px 0;
}
#panel-products .product-card {
    background: var(--card);
    border: 1px solid var(--border);
    border-radius: 12px;
    overflow: hidden;
    cursor: pointer;
    transition: box-shadow .18s, transform .15s;
    position: relative;
}
#panel-products .product-card:hover {
    box-shadow: 0 4px 18px rgba(92,47,212,0.12);
    transform: translateY(-2px);
}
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
.product-action-btn.edit   { background: #fff; color: var(--purple-main); box-shadow: 0 1px 6px rgba(0,0,0,.12); }
.product-action-btn.delete { background: #fff; color: #ef4444;            box-shadow: 0 1px 6px rgba(0,0,0,.12); }
.product-card-img {
    width: 100%; aspect-ratio: 1;
    background: var(--bg); display: flex; align-items: center; justify-content: center; overflow: hidden;
}
.product-card-img img { width:100%; height:100%; object-fit:cover; }
.pdf-thumb, .techpack-thumb {
    display: flex; flex-direction: column; align-items: center; justify-content: center;
    gap: 6px; color: var(--text-secondary); font-size: 11px; font-weight: 500;
}
.pdf-thumb svg { opacity: .5; }
.product-card-body { padding: 12px; }
.product-card-name { font-size:13px; font-weight:600; margin-bottom:3px; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; }
.product-card-type { font-size:11px; color:var(--text-secondary); margin-bottom:8px; }
.product-card-badge { display:inline-flex; align-items:center; gap:4px; font-size:10px; font-weight:600; border-radius:20px; padding:2px 8px; }
.badge-complete { background:#dcfce7; color:#16a34a; }
.badge-draft    { background:var(--bg); color:var(--text-secondary); border:1px solid var(--border); }
.badge-quoted {
    background: #dbeafe;
    color: #1d4ed8;
}

/* Modals are fixed so they escape panel clipping */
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
}
@keyframes modalIn { from { transform:translateY(10px); opacity:0; } to { transform:none; opacity:1; } }
.modal-title { font-size:18px; font-weight:700; margin-bottom:16px; }
.form-label {
    display:block; font-size:12px; font-weight:600;
    color:var(--text-secondary); margin-bottom:5px;
    text-transform:uppercase; letter-spacing:.4px;
}
.form-input {
    width:100%; padding:10px 13px;
    border:1px solid var(--border); border-radius:10px;
    font-size:13px; font-family:inherit;
    color:var(--text-primary); background:var(--card);
    outline:none; transition:border-color .15s;
}
.form-input:focus { border-color: var(--purple-light); }
textarea.form-input { line-height:1.5; }
.qs-card:hover { border-color: var(--purple-main) !important; transform: translateY(-2px); }

@media (max-width:600px) {
    #panel-products .product-grid { grid-template-columns: repeat(2,1fr); gap:10px; }
    #new-product-screen > div > div[style*="grid"] { grid-template-columns: 1fr !important; }
}

.btn-wflex{
    display: flex;
    align-items: center;
}

/* ── LIST VIEW ── */
#panel-products .product-card-list-meta { display: none; }

#panel-products .product-grid.list-view {
    display: block;
}
#panel-products .product-grid.list-view .product-card {
    display: flex;
    align-items: center;
    border-radius: 0;
    border-left: none;
    border-right: none;
    border-top: none;
    box-shadow: none !important;
    transform: none !important;
    padding: 0;
}
#panel-products .product-grid.list-view .product-card:first-child { border-top: 1px solid var(--border); }

/* hide the grid-mode image + body, show list meta row */
#panel-products .product-grid.list-view .product-card > .product-card-img:not(.lv-thumb),
#panel-products .product-grid.list-view .product-card > .product-card-body {
    display: none;
}
#panel-products .product-grid.list-view .product-card-list-meta {
    display: grid;
    grid-template-columns: 2.2fr 1fr 1.4fr 1.2fr 1fr 70px;
    align-items: center;
    gap: 10px;
    width: 100%;
    padding: 14px 18px;
}
#panel-products .product-grid.list-view .lv-name {
    display: flex;
    align-items: center;
    gap: 12px;
    min-width: 0;
}
#panel-products .product-grid.list-view .lv-thumb {
    width: 48px;
    height: 48px;
    flex-shrink: 0;
    border-radius: 8px;
    border: 1px solid var(--border);
}
#panel-products .product-grid.list-view .lv-name-text {
    font-size: 13px;
    font-weight: 600;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}
#panel-products .product-grid.list-view .lv-sku {
    font-size: 11px;
    color: var(--text-light);
}
#panel-products .product-grid.list-view .lv-col {
    font-size: 13px;
    color: var(--text-secondary);
}
#panel-products .product-grid.list-view .lv-actions {
    display: flex;
    justify-content: flex-end;
    gap: 6px;
    opacity: 1;
    position: static;
}
#panel-products .product-grid.list-view .product-card-actions { display: none; }

@media (max-width: 768px) {
    #panel-products .product-grid.list-view .product-card-list-meta {
        grid-template-columns: 1fr auto;
    }
    #panel-products .product-grid.list-view .lv-col:not(.lv-name):not(.lv-actions) { display: none; }
}

.modal-box-lg {
    max-width: 860px;
    width: 95vw;
}
@media (max-width: 760px) {
    .modal-box-lg { max-width: 95vw; }
    .modal-box-lg form > div[style*="display:flex"] { flex-direction: column; }
}

.ep-image-zone {
    position: relative;
    width: 100%;
    aspect-ratio: 1;
    border-radius: 12px;
    border: 1.5px dashed var(--border);
    background: var(--bg);
    overflow: hidden;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
}
.ep-image-zone img {
    width: 100%; height: 100%; object-fit: contain; display: block;
}
.ep-image-placeholder {
    display: flex; flex-direction: column; align-items: center; gap: 8px;
    color: var(--text-light); font-size: 13px;
}
.ep-image-overlay {
    position: absolute; inset: 0;
    background: rgba(0,0,0,0.55);
    color: #fff;
    display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 6px;
    font-size: 13px; font-weight: 600;
    opacity: 0;
    transition: opacity .18s;
}
.ep-image-zone:hover .ep-image-overlay { opacity: 1; }
.ep-remove-link {
    display: block;
    margin-top: 10px;
    background: none; border: none;
    color: #ef4444;
    font-size: 13px; font-weight: 600;
    cursor: pointer;
    text-align: center;
    width: 100%;
}

.product-action-btn.download {
    background:#fff;
    color:#2563eb;
    box-shadow:0 1px 6px rgba(0,0,0,.12);
}

.badge-production {
    background: #dcfce7;
    color: #166534;
}

.badge-sampling {
    background: #fef3c7;
    color: #92400e;
}

.badge-quoting {
    background: #dbeafe;
    color: #1d4ed8;
}

.badge-pending {
    background: #f3f4f6;
    color: #6b7280;
}





/* QUOTE RECEIPT MODAL */
.qr-modal-box {
    max-width: 480px;
    padding: 24px;
    height: 100%;
    overflow-y: auto;

    /* hide scrollbar (cross-browser) */
    scrollbar-width: none;       /* Firefox */
    -ms-overflow-style: none;    /* IE/Edge legacy */
}

/* Chrome, Safari, Edge (WebKit) */
.qr-modal-box::-webkit-scrollbar {
    display: none;
}
.qr-modal-head { display:flex; align-items:center; justify-content:space-between; margin-bottom:18px; }
.qr-close-btn { background:none; border:none; font-size:16px; color:var(--text-secondary); cursor:pointer; width:30px; height:30px; border-radius:8px; }
.qr-close-btn:hover { background:var(--bg); }

.qr-loading, .qr-empty { text-align:center; padding:40px 10px; color:var(--text-secondary); font-size:13px; }

.qr-header { display:flex; align-items:center; gap:14px; margin-bottom:18px; padding-bottom:16px; border-bottom:1px dashed var(--border); }
.qr-header-icon { width:44px; height:44px; border-radius:12px; background:var(--purple-pale); display:flex; align-items:center; justify-content:center; flex-shrink:0; }
.qr-header h3 { font-size:16px; font-weight:700; margin:0 0 3px; }
.qr-header p { font-size:12px; color:var(--text-secondary); margin:0; }

.qr-table { width:100%; border-collapse:collapse; margin-bottom:14px; }
.qr-table thead th { text-align:left; font-size:10px; text-transform:uppercase; letter-spacing:.5px; color:var(--text-light); padding-bottom:8px; border-bottom:1px solid var(--border); }
.qr-table td { padding:10px 0; border-bottom:1px dashed var(--border); vertical-align:top; font-size:13px; }
.qr-idx { color:var(--text-light); width:24px; }
.qr-item-label { font-weight:600; }
.qr-item-asset { font-size:11px; color:var(--text-secondary); margin-top:2px; }
.qr-price { text-align:right; font-weight:600; white-space:nowrap; }

.qr-total-row { display:flex; justify-content:space-between; align-items:center; background:var(--purple-pale); border-radius:10px; padding:12px 16px; margin-bottom:10px; }
.qr-total-row span { font-size:13px; color:var(--text-secondary); }
.qr-total-row strong { font-size:18px; color:var(--purple-main); }

.qr-meta { text-align:center; font-size:11px; color:var(--text-light); }

.btn-spinner {
    display: inline-block;
    width: 14px;
    height: 14px;
    border: 2px solid rgba(255,255,255,0.4);
    border-top-color: #fff;
    border-radius: 50%;
    animation: btnSpin 0.6s linear infinite;
    vertical-align: middle;
}
@keyframes btnSpin {
    to { transform: rotate(360deg); }
}

/* ALL RQBUTTON CSS */
.rq-btn {
    align-items: center;
  appearance: none;
  background-image: radial-gradient(100% 100% at 100% 0, #5adaff 0, #5468ff 100%);
  border: 0;
  border-radius: 6px;
  box-shadow: rgba(45, 35, 66, .4) 0 2px 4px,rgba(45, 35, 66, .3) 0 7px 13px -3px,rgba(58, 65, 111, .5) 0 -3px 0 inset !important;
  box-sizing: border-box;
  color: #fff;
  cursor: pointer;
  display: inline-flex;
  font-family: "poppins",sans-serif;
  height: 48px;
  width: 95% !important;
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
  transition: box-shadow .15s,transform .15s;
  user-select: none;
  -webkit-user-select: none;
  touch-action: manipulation;
  white-space: nowrap;
  will-change: box-shadow,transform;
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

/* All buttons get the pseudo-element — but collapsed by default */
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

/* Only non-disabled buttons show it on hover */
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

/* product statuses — your current colors with the new inset shadow style */
.rq-btn--pending {
    background-image: radial-gradient(100% 100% at 100% 0, #5adaff 0, #5468ff 100%);
    box-shadow: rgba(45, 35, 66, .4) 0 2px 4px,
                rgba(45, 35, 66, .3) 0 7px 13px -3px,
                rgba(92, 47, 212, .5) 0 -3px 0 inset;
}

.rq-btn--pending:not(.disabled):hover {
    box-shadow: rgba(45, 35, 66, .4) 0 4px 8px,
                rgba(45, 35, 66, .3) 0 7px 13px -3px,
                rgba(92, 47, 212, .5) 0 -3px 0 inset;
}

.rq-btn--pending:not(.disabled):active {
    box-shadow: rgba(92, 47, 212, .5) 0 3px 7px inset;
}

.rq-btn--request_quote {
    background: #f59e0b;
    box-shadow: rgba(45, 35, 66, .4) 0 2px 4px,
                rgba(45, 35, 66, .3) 0 7px 13px -3px,
                rgba(245, 158, 11, .5) 0 -3px 0 inset;
}

.rq-btn--request_quote:not(.disabled):hover {
    box-shadow: rgba(45, 35, 66, .4) 0 4px 8px,
                rgba(45, 35, 66, .3) 0 7px 13px -3px,
                rgba(245, 158, 11, .5) 0 -3px 0 inset;
}

.rq-btn--request_quote:not(.disabled):active {
    box-shadow: rgba(245, 158, 11, .5) 0 3px 7px inset;
}

.rq-btn--quoted {
    background: #2563eb;
    box-shadow: rgba(45, 35, 66, .4) 0 2px 4px,
                rgba(45, 35, 66, .3) 0 7px 13px -3px,
                rgba(37, 99, 235, .5) 0 -3px 0 inset;
}

.rq-btn--quoted:not(.disabled):hover {
    box-shadow: rgba(45, 35, 66, .4) 0 4px 8px,
                rgba(45, 35, 66, .3) 0 7px 13px -3px,
                rgba(37, 99, 235, .5) 0 -3px 0 inset;
}

.rq-btn--quoted:not(.disabled):active {
    box-shadow: rgba(37, 99, 235, .5) 0 3px 7px inset;
}

.rq-btn--sampling {
    background: #16a34a;
    box-shadow: rgba(45, 35, 66, .4) 0 2px 4px,
                rgba(45, 35, 66, .3) 0 7px 13px -3px,
                rgba(22, 163, 74, .5) 0 -3px 0 inset;
}

.rq-btn--sampling:not(.disabled):hover {
    box-shadow: rgba(45, 35, 66, .4) 0 4px 8px,
                rgba(45, 35, 66, .3) 0 7px 13px -3px,
                rgba(22, 163, 74, .5) 0 -3px 0 inset;
}

.rq-btn--sampling:not(.disabled):active {
    box-shadow: rgba(22, 163, 74, .5) 0 3px 7px inset;
}

.rq-btn--production {
    background: #0f766e;
    box-shadow: rgba(45, 35, 66, .4) 0 2px 4px,
                rgba(45, 35, 66, .3) 0 7px 13px -3px,
                rgba(15, 118, 110, .5) 0 -3px 0 inset;
}

.rq-btn--production:not(.disabled):hover {
    box-shadow: rgba(45, 35, 66, .4) 0 4px 8px,
                rgba(45, 35, 66, .3) 0 7px 13px -3px,
                rgba(15, 118, 110, .5) 0 -3px 0 inset;
}

.rq-btn--production:not(.disabled):active {
    box-shadow: rgba(15, 118, 110, .5) 0 3px 7px inset;
}

.rq-btn.disabled {
    filter: grayscale(.35) brightness(.9);
    opacity: .35;
    cursor: not-allowed;
    pointer-events: none;
    box-shadow: none !important;
    transform: none !important;
}
/* status-change pulse */
.status-pulse { animation: statusPulseRing 1.4s ease-out, statusPulseFlash 1.4s ease-out; }
@keyframes statusPulseRing {
    0%   { box-shadow: 0 0 0 0 rgba(0,0,0,.35), 0 2px 6px rgba(0,0,0,.12); }
    70%  { box-shadow: 0 0 0 10px rgba(0,0,0,0), 0 2px 6px rgba(0,0,0,.12); }
    100% { box-shadow: 0 0 0 0 rgba(0,0,0,0), 0 2px 6px rgba(0,0,0,.12); }
}
@keyframes statusPulseFlash {
    0%, 100% { filter: brightness(1); }
    30%      { filter: brightness(1.35); }
}

/* status-change pulse (triggered by JS) */
.status-pulse {
    animation: statusPulseRing 1.4s ease-out, statusPulseFlash 1.4s ease-out;
}
@keyframes statusPulseRing {
    0%   { box-shadow: 0 0 0 0 rgba(0,0,0,.35), 0 2px 6px rgba(0,0,0,.12); }
    70%  { box-shadow: 0 0 0 10px rgba(0,0,0,0), 0 2px 6px rgba(0,0,0,.12); }
    100% { box-shadow: 0 0 0 0 rgba(0,0,0,0), 0 2px 6px rgba(0,0,0,.12); }
}
@keyframes statusPulseFlash {
    0%, 100% { filter: brightness(1); }
    30%      { filter: brightness(1.35); }
}

/* Pending stays blue/grey as is */
.rq-btn--pending {
    /* keep existing */
}

/* All procurement stages = green */
.rq-btn--request_quote,
.rq-btn--quoted,
.rq-btn--sampling,
.rq-btn--production {
    background: #16a34a !important;
    background-image: none !important;
    box-shadow: rgba(45, 35, 66, .4) 0 2px 4px,
                rgba(45, 35, 66, .3) 0 7px 13px -3px,
                rgba(22, 163, 74, .5) 0 -3px 0 inset !important;
}
</style>
</turbo-frame>
