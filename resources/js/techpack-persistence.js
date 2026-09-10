/**
 * resources/js/techpack-persistence.js
 * ─────────────────────────────────────────────────────────
 * Bridges the existing Tech Pack Builder frontend (techpeck.js +
 * step-1..7.js) to the new TechPackController backend.
 *
 * Load this AFTER techpeck.js and AFTER every step-N.js file, e.g.:
 *   @vite([
 *     'resources/js/step-1.js', ... 'resources/js/step-7.js',
 *     'resources/js/techpeck.js',
 *     'resources/js/techpack-persistence.js',
 *   ])
 *
 * Responsibilities:
 *   - POST each step's payload to /techpack/save-step on Next/tab-click
 *     (server re-validates + re-locks — this file is a UX layer, not
 *     the source of truth).
 *   - Track "dirty" state per step so Previous/tab-switch/close can
 *     show the unsaved-changes confirmation.
 *   - Lock tab buttons beyond the server-reported highest unlocked
 *     step, via a CSS class (see bottom of this file) — no existing
 *     class/ID is renamed or removed.
 *   - Load an existing product's saved data for Edit/Continue via
 *     TechPackPersistence.loadExisting(productId) — call this from
 *     wherever your Products tab's Edit/Continue button handler lives
 *     (not included here — that Blade/JS wasn't provided).
 *   - Expose hasSavedProduct() so techpeck.js can lock Product Type +
 *     Variant once the product has a saved id (TASK: added).
 *
 * STEP NUMBER MAPPING (IMPORTANT):
 * The backend's 7 steps are numbered 1-7 in the order the PROJECT
 * BRIEF describes them (Fabric, Sizes, Accessories, Construction,
 * Labels, Packaging, Final). The BUILDER TABS are also in that order
 * (state.tabIds in techpeck.js), but the JS MODULE behind tab index 3
 * is TPStep7 (Construction), not TPStep4 — see STEP_MODULE_ORDER in
 * techpeck.js. TAB_TO_BACKEND_STEP below is simply tab index + 1;
 * getData() for whichever module sits at that tab index is what gets
 * sent as backend "step" (tab+1). No renumbering of your JS modules
 * was done — this file just reads STEP_MODULE_ORDER from
 * window.TechPeck to always call the right module.
 * ─────────────────────────────────────────────────────────
 */

window.TechPackPersistence = (function () {

    const SAVE_URL = '/dashboard/techpack/save-step';       // adjust prefix to match your routes file
    const PROGRESS_URL = (id) => `/dashboard/techpack/products/${id}/progress`;

    let productId = null;
    let intake = null; // { name, product_type, quantity, gender, description, variant, predeveloped_fit_id, collection_id }
    let highestUnlockedTabIndex = 0; // 0-based, mirrors backend's highest_unlocked_step - 1
    let completedTabIndexes = new Set();
    let lastSavedSnapshot = {}; // tabIndex -> JSON string of last-saved payload
    let confirmModalEl = null;
    // Tab the builder should open on after the intake/form step, so Edit
    // can show the form first (see TechPeck.openForEdit) without losing
    // the "resume where you left off" behaviour.
    let resumeTabIndex = 0;
    // Server-reported edit permission (false once a quote is requested).
    let editable = true;

    /* ── CSRF ─────────────────────────────────────────────── */
    function csrfToken() {
        const meta = document.querySelector('meta[name="csrf-token"]');
        return meta ? meta.getAttribute('content') : '';
    }

    /* ── Module lookup ────────────────────────────────────── */
    function moduleForTab(tabIndex) {
        const order = (window.TechPeck && window.TechPeck.STEP_MODULE_ORDER) || [];
        const name = order[tabIndex];
        return name ? window[name] : null;
    }

    function payloadForTab(tabIndex) {
        const mod = moduleForTab(tabIndex);
        if (!mod) return null;
        if (typeof mod.getData === 'function') return mod.getData();
        if (typeof mod.getPayload === 'function') return mod.getPayload();
        return null;
    }

    /* ── Lifecycle: brand-new tech pack ──────────────────── */
    function startNew(intakeData) {
        productId = null;
        intake = intakeData;
        highestUnlockedTabIndex = 0;
        completedTabIndexes = new Set();
        lastSavedSnapshot = {};
        resumeTabIndex = 0;
        editable = true;
        renderLocks();
    }

    /* ── Lifecycle: Edit / Continue an existing product ────
       `options.showBuilder === false` loads + restores everything but
       leaves the screen alone, so TechPeck.openForEdit() can show the
       prefilled intake form first. Returns true on success. */
    async function loadExisting(existingProductId, options) {
        const opts = options || {};
        const res = await fetch(PROGRESS_URL(existingProductId), {
            headers: { 'Accept': 'application/json' }
        });
        const json = await res.json();
        if (!json.success) {
            alert(json.message || 'Could not load this tech pack.');
            return false;
        }

        productId = existingProductId;
        editable = json.editable !== false;
        const completedSteps = Array.isArray(json.completed_steps) ? json.completed_steps : [];
        completedTabIndexes = new Set(completedSteps.map(s => s - 1));
        highestUnlockedTabIndex = (json.highest_unlocked_step || 1) - 1;
        lastSavedSnapshot = {};

        // ── 1. Rebuild the intake context FIRST. ──
        // applyIntake() calls each module's setProductType(), and several
        // of those reset the module — so this has to happen before any
        // loadData() below or the restored data would be wiped again.
        // It also repopulates the builder header and hands the selected
        // fit's front/back images to the header, the Construction step
        // and the Embellishment step.
        intake = json.intake || {
            name: json.name,
            product_type: json.product_type,
            quantity: json.quantity,
            gender: json.gender,
            description: json.description
        };
        if (window.TechPeck && typeof window.TechPeck.applyIntake === 'function') {
            window.TechPeck.applyIntake(intake);
        }

        // ── 2. Hand each step's saved data back to its module. ──
        // Every step-N.js now exposes loadData() as the mirror of its
        // getData()/getPayload(). The payload is ALSO seeded into
        // TechPeck's step cache, because each module's init() runs again
        // on every tab entry and some rebuild themselves from scratch
        // there — the cache is what makes the restore stick.
        const steps = json.steps || {};
        Object.keys(steps).forEach((stepNumStr) => {
            const stepNum = parseInt(stepNumStr, 10);
            const tabIndex = stepNum - 1;
            const data = steps[stepNumStr];
            if (!data) return;

            if (window.TechPeck && typeof window.TechPeck.setStepData === 'function') {
                window.TechPeck.setStepData(tabIndex, data);
            }

            const mod = moduleForTab(tabIndex);
            if (mod && typeof mod.loadData === 'function') {
                try {
                    mod.loadData(data);
                } catch (e) {
                    console.warn('[TechPackPersistence] Step ' + stepNum + ' could not be restored', e);
                }
            }
        });

        // ── 3. Mirror completed steps into builder state. ──
        // switchTab() rebuilds every tab's `completed` class from
        // TechPeck's own state, so without this it immediately undid
        // renderLocks() and previously-finished steps looked incomplete.
        if (window.TechPeck && typeof window.TechPeck.setCompletedTabs === 'function') {
            window.TechPeck.setCompletedTabs(Array.from(completedTabIndexes));
        }

        renderLocks();

        // Jump straight to the current/last-incomplete step (or stay
        // on step 1 if the product is fully complete, per spec's
        // "Edit opens Step 1" for completed products).
        const completeProduct = json.techpack_status === 'complete';
        resumeTabIndex = completeProduct ? 0 : Math.max(0, Math.min(highestUnlockedTabIndex, 6));

        // Edit shows the intake form first — the builder is opened by
        // submitTechPackIntake() once the user confirms the basics.
        if (opts.showBuilder === false) return true;

        if (window.TechPeck) window.TechPeck.switchTab(resumeTabIndex);
        return true;
    }

    /* ── TASK: Edit — intake basics (re)submitted from the form step ──
       Refreshes the tracked intake snapshot and, when step 1 has already
       been saved for this product, re-posts step 1 through the existing
       contract so the product row + techpack_intake pick up any changed
       name / type / quantity / description. When step 1 is not saved yet
       there is nothing valid to send — the user's own step-1 save will
       carry the new basics.
       NOTE: `intakeData` reaching this function always has its
       product_type/variant already forced back to the ORIGINAL saved
       values by techpeck.js's submitTechPackIntake() whenever the
       product is locked — this function does not need to (and does
       not) re-check that itself; it trusts the caller the same way it
       always has. */
    async function applyEditedIntake(intakeData) {
        intake = intakeData;
        if (!productId || !completedTabIndexes.has(0)) return false;
        return await saveStep(0);
    }

    /* ── Dirty tracking ───────────────────────────────────── */
    function snapshotTab(tabIndex) {
        const payload = payloadForTab(tabIndex);
        lastSavedSnapshot[tabIndex] = JSON.stringify(payload);
    }

    function isTabDirty(tabIndex) {
        const payload = payloadForTab(tabIndex);
        const current = JSON.stringify(payload);
        const saved = lastSavedSnapshot[tabIndex];
        if (saved === undefined) return current !== JSON.stringify(null) && current !== '{}' && current !== '[]';
        return current !== saved;
    }

    function isCurrentStepDirty() {
        const state = window.TechPeck ? window.TechPeck.getState() : null;
        if (!state) return false;
        return isTabDirty(state.currentTab);
    }

    function onTabEntered(tabIndex) {
        // Baseline snapshot so we can tell later whether the user
        // changed anything on this visit.
        snapshotTab(tabIndex);
    }

    /* ── Locking ──────────────────────────────────────────── */
    function isTabUnlocked(tabIndex) {
        return tabIndex <= highestUnlockedTabIndex || completedTabIndexes.has(tabIndex);
    }

    function renderLocks() {
        if (!window.TechPeck) return;
        const els = window.TechPeck._internal && window.TechPeck._internal.els;
        if (!els || !els.tabButtons) return;

        els.tabButtons.forEach((btn, i) => {
            const unlocked = isTabUnlocked(i);
            btn.classList.toggle('tp-locked', !unlocked);
            btn.setAttribute('aria-disabled', unlocked ? 'false' : 'true');
            btn.classList.toggle('completed', completedTabIndexes.has(i));
        });
    }

    /* ── Products list: live refresh after a save ─────────────
     * The Products tab and the Tech Pack Builder live in the SAME page
     * (the builder is just another screen inside #products-panel), so a
     * newly created or updated tech pack stayed invisible until the
     * server re-rendered the list — which is why a manual browser
     * refresh was needed to see it.
     *
     * There is no websocket event for this and none is needed: the save
     * happens in the very same tab that shows the list, so nothing has
     * to be pushed from the server. (The existing Echo channels in
     * products-panel.js stay untouched — they carry admin-driven status
     * changes, which genuinely do come from elsewhere.)
     *
     * So: mark the list stale on every successful step save, then
     * re-render it the moment the user is looking at it again by
     * re-fetching the same Blade partial the page was built from and
     * swapping ONLY #collections-container's innerHTML.
     *
     * Nothing else is touched — the toolbar, the search input and its
     * existing binding, and every other screen (including the builder's
     * own DOM and techpeck.js's cached element references) are all left
     * exactly as they are.
     *
     * Blade-rendered markup is used deliberately instead of
     * products-panel.js's insertProductCard(): that function renders the
     * generic "REQUEST QUOTE" card, which is the wrong card for an
     * unfinished tech pack (it needs "CONTINUE"), so reusing it would be
     * a visible regression.
     */
    const TechPackProducts = (function () {
        const LIST_URL = '/user/dashboard/products';
        const SCREEN_ID = 'products-main-screen';
        const CONTAINER_ID = 'collections-container';
        const POLL_MS = 700;

        let stale = false;
        let refreshing = false;
        let focusProductId = null;
        let observer = null;
        let observedEl = null;
        let pollTimer = null;

        function screenEl() { return document.getElementById(SCREEN_ID); }
        function containerEl() { return document.getElementById(CONTAINER_ID); }

        // offsetParent is null when the element (or any ancestor) is
        // display:none. showScreen() in products-panel.js keeps the four
        // screens (list / choice / form / techpack-screen) mutually
        // exclusive, so "the list is visible" also means "the builder is
        // not on screen" — no second flag needed, and nothing can wedge
        // this closed if the builder is left via the browser's back
        // button instead of its own close handler.
        function isListVisible() {
            const el = screenEl();
            return !!el && el.offsetParent !== null;
        }

        /** Call after every successful save. `id` is only used to expand
         *  the collection the saved product landed in. */
        function markStale(id) {
            stale = true;
            if (id) focusProductId = String(id);

            // Already back on the list (e.g. saving the final step closes
            // the builder) — refresh straight away.
            if (isListVisible()) {
                refresh();
                return;
            }
            startWatching();
        }

        function startWatching() {
            const el = screenEl();
            if (el && observedEl !== el) {
                if (observer) observer.disconnect();
                observedEl = el;
                observer = new MutationObserver(onMaybeVisible);
                // showScreen() flips inline style.display; class is
                // watched too in case that ever changes.
                observer.observe(el, { attributes: true, attributeFilter: ['style', 'class'] });
            }
            // Safety net: the list can also reappear because an ANCESTOR
            // was shown (switching dashboard tabs), which an observer on
            // this element alone would never see.
            if (!pollTimer) pollTimer = setInterval(onMaybeVisible, POLL_MS);
        }

        function stopWatching() {
            // Only the poll is torn down. The MutationObserver is left
            // attached on purpose: it is bound to a single element, its
            // callback returns immediately while nothing is stale, and
            // keeping it means a later save doesn't have to re-attach.
            if (pollTimer) {
                clearInterval(pollTimer);
                pollTimer = null;
            }
        }

        function onMaybeVisible() {
            if (!stale || refreshing) return;
            if (!isListVisible()) return;
            refresh();
        }

        async function refresh() {
            if (refreshing) return;
            const container = containerEl();
            if (!container) return; // panel not in the DOM — stay stale

            refreshing = true;
            try {
                const res = await fetch(LIST_URL, {
                    headers: { 'Accept': 'text/html', 'X-Requested-With': 'XMLHttpRequest' },
                    credentials: 'same-origin',
                    cache: 'no-store'
                });
                if (!res.ok) throw new Error('HTTP ' + res.status);

                const doc = new DOMParser().parseFromString(await res.text(), 'text/html');
                const fresh = doc.getElementById(CONTAINER_ID);
                if (!fresh) throw new Error('#' + CONTAINER_ID + ' missing from response');

                const openIds = expandedCollectionIds(container);
                container.innerHTML = fresh.innerHTML;
                restoreExpanded(container, openIds);
                revealSavedProduct(container);
                reapplyViewAndSearch();

                stale = false;
                focusProductId = null;
                stopWatching();
            } catch (e) {
                // Leave `stale` set and keep watching so the next
                // visibility change tries again. Deliberately no forced
                // page reload — that would throw away whatever the user
                // is in the middle of.
                console.warn('[TechPackProducts] Could not refresh the products list.', e);
                startWatching();
            } finally {
                refreshing = false;
            }
        }

        /* ── Keep the list looking exactly as the user left it ── */
        // Expanded state lives on .collection-body.open / .chevron.open
        // (see toggleCollection() in userdashfull.blade.php).
        function expandedCollectionIds(root) {
            const ids = [];
            root.querySelectorAll('.collection-group').forEach((g) => {
                const body = g.querySelector('.collection-body');
                if (body && body.classList.contains('open')) {
                    ids.push(String(g.dataset.collectionId || ''));
                }
            });
            return ids;
        }

        function openGroup(group) {
            if (!group) return;
            const body = group.querySelector('.collection-body');
            const chevron = group.querySelector('.chevron');
            if (body) body.classList.add('open');
            if (chevron) chevron.classList.add('open');
        }

        function restoreExpanded(root, ids) {
            if (!ids.length) return;
            root.querySelectorAll('.collection-group').forEach((g) => {
                if (ids.indexOf(String(g.dataset.collectionId || '')) !== -1) openGroup(g);
            });
        }

        // Make sure the product that was just saved is actually on screen
        // rather than hidden inside a collapsed group.
        function revealSavedProduct(root) {
            if (!focusProductId) return;
            const card = root.querySelector('.product-card[data-product-id="' + focusProductId + '"]');
            if (card) openGroup(card.closest('.collection-group'));
        }

        function reapplyViewAndSearch() {
            // Freshly rendered .product-grid nodes come back in grid mode.
            if (typeof window.setProductView === 'function') {
                let mode = 'grid';
                try { mode = localStorage.getItem('productsViewMode') || 'grid'; } catch (e) { /* private mode */ }
                window.setProductView(mode);
            }
            // Re-apply an active search query to the new cards.
            const search = document.getElementById('productSearch');
            if (search && search.value && typeof window.filterProductCards === 'function') {
                window.filterProductCards(search.value);
            }
        }

        return { markStale, refresh };
    })();

    /* ── Server save ──────────────────────────────────────── */
    async function saveStep(tabIndex) {
        const backendStep = tabIndex + 1;
        const payload = payloadForTab(tabIndex);

        const form = new FormData();
        form.append('step', backendStep);
        if (productId) form.append('product_id', productId);
        form.append('data', JSON.stringify(payload || {}));

        // TASK: captured BEFORE the success handler below reassigns
        // productId — true only for THIS product's very first save.
        // Product Type + Variant may only be established on that first
        // save; every later save of step 1 (e.g. editing just the name /
        // quantity / description via applyEditedIntake()) must not
        // resend a changed value for either, even though the frontend
        // already disables those controls once locked (see
        // applyProductLockUI() in techpeck.js). This is the
        // network-layer half of that guard — the authoritative check
        // still belongs server-side in whatever controller action
        // handles SAVE_URL, which should also reject/ignore an incoming
        // product_type that differs from the product's existing one.
        const isInitialCreate = !productId;

        if (backendStep === 1 && intake) {
            if (isInitialCreate) {
                form.append('product_type', intake.product_type || '');
                // Front image of the selected fit/variant — used as the
                // product-card thumbnail. Only ever set at creation time,
                // for the same reason as product_type above.
                if (intake.variant && intake.variant.frontImg) {
                    form.append('front_image', intake.variant.frontImg);
                }
            }
            form.append('name', intake.name || '');
            form.append('quantity', intake.quantity || '');
            form.append('gender', intake.gender || '');
            form.append('description', intake.description || '');
            if (intake.collection_id) form.append('collection_id', intake.collection_id);
            if (intake.predeveloped_fit_id) form.append('predeveloped_fit_id', intake.predeveloped_fit_id);
            // Full intake snapshot (category + variant with both image
            // paths). This is what lets Edit/Continue rebuild the header
            // images and the garment images on the Construction and
            // Embellishment steps. Always sent (even on later saves)
            // because techpeck.js guarantees `intake.product_type` /
            // `intake.variant` already match the ORIGINAL saved values
            // once the product is locked, so this can never carry a
            // changed value either.
            form.append('intake', JSON.stringify(intake));
        }

        const res = await fetch(SAVE_URL, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': csrfToken(),
                'Accept': 'application/json'
            },
            body: form
        });

        const json = await res.json();

        if (!json.success) {
            showValidationErrors(json.errors || [json.message || 'Could not save this step.']);
            return false;
        }

        productId = json.product_id;
        completedTabIndexes = new Set((json.completed_steps || []).map(s => s - 1));
        highestUnlockedTabIndex = (json.highest_unlocked_step || 1) - 1;
        snapshotTab(tabIndex);
        renderLocks();

        // Keep the builder's own completed-tab state in step with the
        // server so switchTab() renders the right ticks.
        if (window.TechPeck && typeof window.TechPeck.setCompletedTabs === 'function') {
            window.TechPeck.setCompletedTabs(Array.from(completedTabIndexes));
        }

        // The products list is now stale — refresh it the moment the user
        // returns to it, instead of making them reload the page.
        TechPackProducts.markStale(productId);

        return true;
    }

    /* ── Validation error display ─────────────────────────── */
    function showValidationErrors(errors) {
        // Uses a plain alert as the safe fallback since no shared
        // notification component was provided. Swap the body of this
        // function for your project's existing toast/notification
        // call if one exists app-wide.
        alert(errors.join('\n'));
    }

    /* ── Unsaved-changes confirmation modal ───────────────── */
    function ensureConfirmModal() {
        if (confirmModalEl) return confirmModalEl;
        const el = document.createElement('div');
        el.className = 'tp-unsaved-overlay';
        el.innerHTML = `
            <div class="tp-unsaved-modal" role="dialog" aria-modal="true">
                <p class="tp-unsaved-text">Your changes on this step will be lost if you leave. Do you want to save your changes and continue?</p>
                <div class="tp-unsaved-actions">
                    <button type="button" class="btn-outline" data-action="leave">Leave without saving</button>
                    <button type="button" class="btn-primary" data-action="save">Save and Continue</button>
                </div>
            </div>`;
        document.body.appendChild(el);
        confirmModalEl = el;
        return el;
    }

    function askUnsavedChanges() {
        return new Promise((resolve) => {
            const el = ensureConfirmModal();
            el.style.display = 'flex';
            const onClick = (e) => {
                const action = e.target.dataset.action;
                if (!action) return;
                el.style.display = 'none';
                el.removeEventListener('click', onClick);
                resolve(action); // 'save' | 'leave'
            };
            el.addEventListener('click', onClick);
        });
    }

    /* ── Leave/Back/Cancel guard for the CURRENT step ──────
       Resolves true when it is safe to navigate away. Only asks when the
       step is genuinely dirty (onTabEntered() snapshots every step on
       entry and saveStep() re-snapshots on save, so an already-saved
       step never triggers this). */
    async function confirmLeave() {
        const state = window.TechPeck ? window.TechPeck.getState() : null;
        if (!state) return true;
        const fromTab = state.currentTab;
        if (!isTabDirty(fromTab)) return true;

        const choice = await askUnsavedChanges();
        if (choice === 'save') return await saveStep(fromTab);
        return choice === 'leave';
    }

    /* ── Main entry point used by techpeck.js for Prev/Next/tab clicks ── */
    async function handleStepChange(direction, targetTabIndex, proceed) {
        const state = window.TechPeck.getState();
        const fromTab = state.currentTab;

        if (targetTabIndex > fromTab && !isTabUnlocked(targetTabIndex) && targetTabIndex !== fromTab + 1) {
            return; // blocked: trying to skip ahead past a locked step
        }

        if (direction > 0) {
            // Moving forward (or clicking Next) always validates+saves.
            const ok = await saveStep(fromTab);
            if (ok) proceed();
            return;
        }

        // Moving backward / clicking an earlier or already-completed tab.
        if (isTabDirty(fromTab)) {
            const choice = await askUnsavedChanges();
            if (choice === 'save') {
                const ok = await saveStep(fromTab);
                if (ok) proceed();
            } else if (choice === 'leave') {
                proceed();
            }
            return;
        }

        proceed();
    }

    return {
        startNew,
        loadExisting,
        onTabEntered,
        handleStepChange,
        isTabUnlocked,
        isCurrentStepDirty,
        // Edit flow: form step first, then resume where the user left off.
        applyEditedIntake,
        getResumeTabIndex: () => resumeTabIndex,
        isEditable: () => editable,
        // TASK: lets techpeck.js ask "does this product already exist in
        // the DB?" — true after the very first successful step-1 save
        // (mid-creation Back navigation) and immediately on Edit/Continue
        // (loadExisting sets productId before anything renders). This is
        // the single source of truth the Product Type / Variant lock
        // (applyProductLockUI() in techpeck.js) is built on.
        hasSavedProduct: () => !!productId,
        // Back / Cancel / leave guard — reuses the unsaved-changes modal.
        confirmLeave,
        // Exposed so the builder's final "✓ Save" button can persist the
        // last step through the same validated server path as every
        // other step (see saveTechPack() in techpeck.js).
        saveStep,
        // Exposed so the products list can also be refreshed on demand
        // (e.g. after closing the builder without saving anything new).
        refreshProductsList: TechPackProducts.refresh
    };
})();