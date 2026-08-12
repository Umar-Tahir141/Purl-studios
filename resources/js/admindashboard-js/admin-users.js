/**
 * admin-users.js
 * Faculty CRUD (create / edit / delete / reset password) + customer
 * (brand) management for the Super Admin Users tab.
 */
(function () {
    let facultyCache = [];
    let customerSearchDebounce = null;
    let customerPage = 1;
    let lastTempPassword = '';

    // Where to send the browser when a chat icon is clicked — set via
    // data-chats-tab-url on #users-panel. Falls back to the known route
    // shape if the attribute isn't present yet.
    const CHATS_TAB_URL = document.getElementById('users-panel')?.dataset.chatsTabUrl || '/admin/dashboard/tab/chats';

    function csrfToken() {
        return document.querySelector('meta[name="csrf-token"]')?.content ?? '';
    }

    async function api(url, method = 'GET', body = null) {
        const opts = { method, headers: { 'X-CSRF-TOKEN': csrfToken(), Accept: 'application/json' } };
        if (body) { opts.headers['Content-Type'] = 'application/json'; opts.body = JSON.stringify(body); }
        const res = await fetch(url, opts);
        return res.json();
    }

    function escHtml(str) {
        return String(str ?? '').replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
    }

    // ── TAB SWITCH ───────────────────────────────────────────────────────
    function switchTab(tab) {
        document.querySelectorAll('.au-tab').forEach(b => b.classList.toggle('active', b.dataset.auTab === tab));
        document.querySelectorAll('.au-section').forEach(s => s.classList.remove('active'));
        document.getElementById('au-section-' + tab)?.classList.add('active');

        if (tab === 'customers') loadCustomers();
    }

    // ── DIRECT CHAT (from Users tab → Chats tab) ────────────────────────
    // Starts/reuses an admin-owned conversation, stashes its id so the
    // Chats panel can auto-open it once it loads, then navigates over.
    async function startAdminChat(url, payload) {
        const data = await api(url, 'POST', payload);
        if (!data.success) {
            alert(data.message || 'Could not start this conversation.');
            return;
        }
        try {
            sessionStorage.setItem('acPendingOpenConversationId', String(data.conversation.id));
        } catch (e) {
            // sessionStorage unavailable — the chats tab will just open to its default view.
        }
        window.location.href = CHATS_TAB_URL;
    }

    function chatWithFaculty(facultyId) {
        startAdminChat('/admin/chats/start-with-faculty', { faculty_id: facultyId });
    }

    function chatWithCustomer(customerId) {
        startAdminChat('/admin/chats/start-with-customer', { user_id: customerId });
    }

    // ── FACULTY LIST ─────────────────────────────────────────────────────
    async function loadFaculty(q = '') {
        const params = q ? `?q=${encodeURIComponent(q)}` : '';
        const data = await api(`/admin/users/faculty${params}`);
        if (!data.success) return;
        facultyCache = data.faculty;
        renderFacultyGrid();
    }

    function renderFacultyGrid() {
        const grid = document.getElementById('auFacultyGrid');
        if (!grid) return;
        if (!facultyCache.length) { grid.innerHTML = '<div class="ac-empty-hint">No faculty members yet.</div>'; return; }

        grid.innerHTML = facultyCache.map(f => `
            <div class="au-faculty-card" data-faculty-id="${f.id}">
                <div class="au-faculty-card-top">
                    <div class="chat-avatar" style="width:42px;height:42px;font-size:14px;">${escHtml((f.first_name[0] || 'F') + (f.last_name[0] || ''))}</div>
                    <div class="au-faculty-card-status ${f.chat_disabled ? 'au-status-disabled' : 'au-status-active'}">
                        ${f.chat_disabled ? 'Chat Disabled' : 'Chat Enabled'}
                    </div>
                </div>
                <div class="au-faculty-card-name">${escHtml(f.full_name)}</div>
                <div class="au-faculty-card-email">${escHtml(f.email)}</div>
                <div class="au-faculty-card-meta">Joined ${escHtml(f.created_at)}</div>
                <div class="au-faculty-card-actions">
                    <button type="button" class="au-icon-action au-icon-action--chat" title="Chat with ${escHtml(f.full_name)}" onclick="AdminUsers.chatWithFaculty(${f.id})">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
                    </button>
                    <button type="button" class="au-icon-action" title="Edit" onclick="AdminUsers.openFacultyModal(${f.id})">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4z"/></svg>
                    </button>
                    <button type="button" class="au-icon-action" title="Reset password" onclick="AdminUsers.resetPassword(${f.id})">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                    </button>
                    <button type="button" class="au-icon-action au-icon-action--danger" title="Delete" onclick="AdminUsers.deleteFaculty(${f.id})">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/></svg>
                    </button>
                </div>
            </div>
        `).join('');
    }

    // ── FACULTY CREATE / EDIT MODAL ─────────────────────────────────────
    function openFacultyModal(facultyId = null) {
        const modal = document.getElementById('modal-au-faculty');
        const form = document.getElementById('auFacultyForm');
        const title = document.getElementById('auFacultyModalTitle');
        const passwordRow = document.getElementById('auPasswordRow');
        const errorBox = document.getElementById('auFormError');
        errorBox.style.display = 'none';
        form.reset();

        if (facultyId) {
            const f = facultyCache.find(x => x.id === facultyId);
            title.textContent = 'Edit Faculty Member';
            document.getElementById('auFacultyId').value = facultyId;
            document.getElementById('auFirstName').value = f?.first_name || '';
            document.getElementById('auLastName').value = f?.last_name || '';
            document.getElementById('auEmail').value = f?.email || '';
            passwordRow.style.display = 'none';
            document.getElementById('auPassword').required = false;
        } else {
            title.textContent = 'Add Faculty Member';
            document.getElementById('auFacultyId').value = '';
            passwordRow.style.display = 'block';
            document.getElementById('auPassword').required = true;
        }

        modal.style.display = 'flex';
    }
    function closeFacultyModal() {
        document.getElementById('modal-au-faculty').style.display = 'none';
    }

    async function submitFacultyForm(e) {
        e.preventDefault();
        const id = document.getElementById('auFacultyId').value;
        const errorBox = document.getElementById('auFormError');
        errorBox.style.display = 'none';

        const payload = {
            first_name: document.getElementById('auFirstName').value.trim(),
            last_name: document.getElementById('auLastName').value.trim(),
            email: document.getElementById('auEmail').value.trim(),
        };
        if (!id) payload.password = document.getElementById('auPassword').value;

        const url = id ? `/admin/users/faculty/${id}` : '/admin/users/faculty';
        const method = id ? 'PATCH' : 'POST';

        const data = await api(url, method, payload);
        if (data.success) {
            closeFacultyModal();
            loadFaculty();
        } else {
            errorBox.textContent = data.message || 'Please check the form and try again.';
            errorBox.style.display = 'block';
        }
    }

    async function deleteFaculty(id) {
        if (!confirm('Remove this faculty member? They will lose dashboard access immediately.')) return;
        const data = await api(`/admin/users/faculty/${id}`, 'DELETE');
        if (data.success) loadFaculty();
        else alert(data.message || 'Could not delete this faculty member.');
    }

    async function resetPassword(id) {
        if (!confirm('Generate a new temporary password for this faculty member? Their current password will stop working immediately.')) return;
        const data = await api(`/admin/users/faculty/${id}/reset-password`, 'POST');
        if (data.success) {
            lastTempPassword = data.temp_password;
            document.getElementById('auTempPasswordValue').textContent = lastTempPassword;
            document.getElementById('modal-au-temp-password').style.display = 'flex';
        } else {
            alert(data.message || 'Could not reset password.');
        }
    }
    function closeTempPasswordModal() {
        document.getElementById('modal-au-temp-password').style.display = 'none';
        lastTempPassword = '';
    }
    function copyTempPassword() {
        if (!lastTempPassword) return;
        navigator.clipboard?.writeText(lastTempPassword);
    }

    // ── CUSTOMERS ────────────────────────────────────────────────────────
    async function loadCustomers(page = 1) {
        customerPage = page;
        const q = document.getElementById('auCustomerSearch')?.value.trim() || '';
        const status = document.getElementById('auCustomerStatusFilter')?.value || '';
        const params = new URLSearchParams({ page });
        if (q) params.set('q', q);
        if (status) params.set('status', status);

        const data = await api(`/admin/users/customers?${params.toString()}`);
        if (!data.success) return;
        renderCustomerTable(data.users);
    }

    function renderCustomerTable(users) {
        const tbody = document.getElementById('auCustomerTableBody');
        if (!tbody) return;
        if (!users.length) {
            tbody.innerHTML = '<tr><td colspan="7" class="ac-empty-hint">No users found.</td></tr>';
            return;
        }
        tbody.innerHTML = users.map(u => `
            <tr>
                <td>${escHtml(u.full_name)}</td>
                <td>${escHtml(u.brand_name)}</td>
                <td>${escHtml(u.email)}</td>
                <td>${u.products_count}</td>
                <td>${escHtml(u.joined)}</td>
                <td><span class="au-status-pill ${u.is_active ? 'au-status-pill--active' : 'au-status-pill--inactive'}">${u.is_active ? 'Active' : 'Inactive'}</span></td>
                <td class="au-table-actions">
                    <button type="button" class="au-icon-action" title="View details" onclick="AdminUsers.viewCustomer(${u.id})">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                    </button>
                    <button type="button" class="au-icon-action" title="Chat with ${escHtml(u.full_name)}" onclick="AdminUsers.chatWithCustomer(${u.id})">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
                    </button>
                    <button type="button" class="au-toggle-btn ${u.is_active ? 'au-toggle-btn--disable' : 'au-toggle-btn--enable'}" onclick="AdminUsers.toggleCustomer(${u.id})">
                        ${u.is_active ? 'Block' : 'Unblock'}
                    </button>
                </td>
            </tr>
        `).join('');
    }

    async function toggleCustomer(id) {
        const data = await api(`/admin/users/customers/${id}/toggle-active`, 'PATCH');
        if (data.success) loadCustomers(customerPage);
        else alert(data.message || 'Could not update this user.');
    }

    async function viewCustomer(id) {
        const modal = document.getElementById('modal-au-customer');
        const body = document.getElementById('auCustomerDetailsBody');
        body.innerHTML = '<div class="ac-empty-hint">Loading…</div>';
        modal.style.display = 'flex';

        const data = await api(`/admin/users/customers/${id}`);
        if (!data.success) { body.innerHTML = '<div class="ac-empty-hint">Could not load user.</div>'; return; }

        const u = data.user;
        body.innerHTML = `
            <div class="au-detail-row"><span>Name</span><strong>${escHtml(u.first_name)} ${escHtml(u.last_name)}</strong></div>
            <div class="au-detail-row"><span>Brand</span><strong>${escHtml(u.brand_name || '—')}</strong></div>
            <div class="au-detail-row"><span>Email</span><strong>${escHtml(u.email)}</strong></div>
            <div class="au-detail-row"><span>Status</span><strong>${u.is_active ? 'Active' : 'Inactive'}</strong></div>
            <div class="au-detail-row"><span>Products</span><strong>${u.products_count}</strong></div>
            <div class="au-detail-row"><span>Production Volume</span><strong>${escHtml(u.production_volume)}</strong></div>
            <div class="au-detail-row"><span>Joined</span><strong>${escHtml(u.joined)}</strong></div>
        `;
    }
    function closeCustomerModal() {
        document.getElementById('modal-au-customer').style.display = 'none';
    }

    // ── INIT ─────────────────────────────────────────────────────────────
    function bindControls() {
        const form = document.getElementById('auFacultyForm');
        if (form && !form.dataset.bound) {
            form.dataset.bound = '1';
            form.addEventListener('submit', submitFacultyForm);
        }

        const facultySearch = document.getElementById('auFacultySearch');
        if (facultySearch && !facultySearch.dataset.bound) {
            facultySearch.dataset.bound = '1';
            let t;
            facultySearch.addEventListener('input', () => {
                clearTimeout(t);
                t = setTimeout(() => loadFaculty(facultySearch.value.trim()), 300);
            });
        }

        const customerSearch = document.getElementById('auCustomerSearch');
        if (customerSearch && !customerSearch.dataset.bound) {
            customerSearch.dataset.bound = '1';
            customerSearch.addEventListener('input', () => {
                clearTimeout(customerSearchDebounce);
                customerSearchDebounce = setTimeout(() => loadCustomers(1), 300);
            });
        }

        const customerStatus = document.getElementById('auCustomerStatusFilter');
        if (customerStatus && !customerStatus.dataset.bound) {
            customerStatus.dataset.bound = '1';
            customerStatus.addEventListener('change', () => loadCustomers(1));
        }
    }

    function initUsersFrame() {
        bindControls();
        loadFaculty();
    }

    document.addEventListener('turbo:frame-load', (e) => {
        if (e.target.id !== 'users-panel') return;
        initUsersFrame();
    });

    window.AdminUsers = {
        switchTab, openFacultyModal, closeFacultyModal, deleteFaculty,
        resetPassword, closeTempPasswordModal, copyTempPassword,
        toggleCustomer, viewCustomer, closeCustomerModal,
        loadCustomers, chatWithFaculty, chatWithCustomer,
    };
})();