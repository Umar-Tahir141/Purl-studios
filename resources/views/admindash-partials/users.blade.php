<turbo-frame id="users-panel" data-base-url="{{ route('admin.users') }}" data-chats-tab-url="{{ route('admin.dashboard.tab', 'chats') }}">

    <div class="au-tabs">
        <button type="button" class="au-tab active" data-au-tab="faculty" onclick="AdminUsers.switchTab('faculty')">Faculty</button>
        <button type="button" class="au-tab" data-au-tab="customers" onclick="AdminUsers.switchTab('customers')">Users</button>
    </div>

    <!-- ═══════════ FACULTY ═══════════ -->
    <div class="au-section active" id="au-section-faculty">
        <div class="toolbar">
            <div class="search-bar">
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="#9ca3af" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                <input type="text" id="auFacultySearch" placeholder="Search faculty by name or email…">
            </div>
            <button type="button" class="btn-primary" onclick="AdminUsers.openFacultyModal()">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                Add Faculty
            </button>
        </div>

        <div class="au-grid" id="auFacultyGrid">
            <div class="ac-empty-hint">Loading faculty…</div>
        </div>
    </div>

    <!-- ═══════════ CUSTOMERS ═══════════ -->
    <div class="au-section" id="au-section-customers">
        <div class="toolbar">
            <div class="search-bar">
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="#9ca3af" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                <input type="text" id="auCustomerSearch" placeholder="Search users by name, brand, or email…">
            </div>
            <select id="auCustomerStatusFilter" class="select-pill">
                <option value="">All statuses</option>
                <option value="active">Active</option>
                <option value="inactive">Inactive</option>
            </select>
        </div>

        <div class="au-table-wrap">
            <table class="au-table">
                <thead>
                    <tr><th>User</th><th>Brand</th><th>Email</th><th>Products</th><th>Joined</th><th>Status</th><th></th></tr>
                </thead>
                <tbody id="auCustomerTableBody">
                    <tr><td colspan="7" class="ac-empty-hint">Loading users…</td></tr>
                </tbody>
            </table>
        </div>
    </div>

    {{-- Faculty create/edit modal --}}
    <div class="modal-overlay" id="modal-au-faculty" style="display:none;" onclick="if(event.target===this) AdminUsers.closeFacultyModal()">
        <div class="modal-box" style="max-width:440px;">
            <div class="modal-title" id="auFacultyModalTitle">Add Faculty Member</div>
            <form id="auFacultyForm">
                <input type="hidden" id="auFacultyId" value="">
                <div class="au-form-row">
                    <label>First Name</label>
                    <input type="text" id="auFirstName" required maxlength="100">
                </div>
                <div class="au-form-row">
                    <label>Last Name</label>
                    <input type="text" id="auLastName" required maxlength="100">
                </div>
                <div class="au-form-row">
                    <label>Email</label>
                    <input type="email" id="auEmail" required maxlength="190">
                </div>
                <div class="au-form-row" id="auPasswordRow">
                    <label>Password</label>
                    <input type="password" id="auPassword" minlength="8" maxlength="100">
                </div>
                <div class="au-form-error" id="auFormError" style="display:none;"></div>
                <div class="au-form-actions">
                    <button type="button" class="btn-outline" onclick="AdminUsers.closeFacultyModal()">Cancel</button>
                    <button type="submit" class="btn-primary" id="auFacultySubmitBtn">Save</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Temp password reveal modal --}}
    <div class="modal-overlay" id="modal-au-temp-password" style="display:none;" onclick="if(event.target===this) AdminUsers.closeTempPasswordModal()">
        <div class="modal-box" style="max-width:420px;">
            <div class="modal-title">Temporary Password Generated</div>
            <p class="ac-modal-hint">Share this with the faculty member securely. It will not be shown again after you close this window.</p>
            <div class="au-temp-password-box" id="auTempPasswordValue">••••••••••••</div>
            <button type="button" class="btn-primary" style="width:100%;margin-top:14px;" onclick="AdminUsers.copyTempPassword()">Copy Password</button>
            <button type="button" class="btn-outline" style="width:100%;margin-top:8px;" onclick="AdminUsers.closeTempPasswordModal()">Done</button>
        </div>
    </div>

    {{-- Customer details modal --}}
    <div class="modal-overlay" id="modal-au-customer" style="display:none;" onclick="if(event.target===this) AdminUsers.closeCustomerModal()">
        <div class="modal-box" style="max-width:440px;">
            <div class="modal-title">User Details</div>
            <div id="auCustomerDetailsBody"><div class="ac-empty-hint">Loading…</div></div>
            <button type="button" class="btn-outline" style="width:100%;margin-top:14px;" onclick="AdminUsers.closeCustomerModal()">Close</button>
        </div>
    </div>

</turbo-frame>