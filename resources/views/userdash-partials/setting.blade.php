<turbo-frame id="settings-panel">

    <div class="settings-wrap">

        {{-- ACCOUNT --}}
        <div class="settings-card">
            <div class="settings-card-title">Account</div>

            <div class="settings-account-row">
                <div class="settings-account-left">
                    <div class="avatar avatar-md avatar-upload avatar-preview-target" id="settingsAvatarWrap" onclick="document.getElementById('avatarFileInput').click()">
                        @if(!empty($profile->avatar_url ?? null))
                            <img src="{{ asset('storage/' . $profile->avatar_url) }}" alt="Profile photo">
                        @else
                            <span>{{ strtoupper(substr($profile->first_name ?? '', 0, 1) . substr($profile->last_name ?? '', 0, 1)) }}</span>
                        @endif
                        <div class="avatar-upload-overlay">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"/><circle cx="12" cy="13" r="4"/></svg>
                        </div>
                    </div>
                    <input type="file" id="avatarFileInput" accept="image/*" style="display:none" onchange="handleAvatarUpload(event)">
                    <div>
                        <div class="settings-account-name">{{ $profile->first_name ?? '' }} {{ $profile->last_name ?? '' }}</div>
                        <div class="settings-account-email">{{ $user->email }}</div>
                    </div>
                </div>
                <!-- <button type="button" class="btn-pill" onclick="enableProfileEdit()">Edit profile</button> -->
            </div>

            <div class="settings-divider"></div>

            <form id="settingsAccountForm" class="settings-grid-2">
                <div class="settings-field">
                    <label for="settingsFullName">Full name</label>
                    <input type="text" id="settingsFullName" name="full_name"
                           value="{{ trim(($profile->first_name ?? '') . ' ' . ($profile->last_name ?? '')) }}"
                           disabled>
                </div>
                <div class="settings-field">
                    <label for="settingsEmail">Email</label>
                    <input type="email" id="settingsEmail" name="email"
                           value="{{ $user->email }}"
                           disabled>
                </div>
            </form>
        </div>

        {{-- NOTIFICATIONS --}}
        <div class="settings-card">
            <div class="settings-card-title">Notifications</div>

            <div class="settings-row">
                <div class="settings-row-icon">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 8a6 6 0 0 0-12 0c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg>
                </div>
                <div class="settings-row-text">
                    <div class="settings-row-title">Email notifications</div>
                    <div class="settings-row-sub">Quotes, invoices and order updates.</div>
                </div>
                <button type="button" class="toggle on" data-setting="email_notifications" onclick="toggleSetting(this)">
                    <span class="toggle-knob"></span>
                </button>
            </div>
        </div>

        {{-- PREFERENCES --}}
        <div class="settings-card">
            <div class="settings-card-title">Preferences</div>

            <div class="settings-row">
                <div class="settings-row-icon">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                </div>
                <div class="settings-row-text">
                    <div class="settings-row-title">Address</div>
                    <div class="settings-row-sub">Shipping and billing address.</div>
                </div>
                <input type="text" class="settings-input-inline" id="settingsAddress"
                       placeholder="Enter your address"
                       value="{{ $profile->address ?? '' }}"
                       onblur="updateAddress(this.value)">
            </div>
        </div>

        {{-- BILLING --}}
        <div class="settings-card">
            <div class="settings-card-title">Billing</div>

            <div class="settings-row">
                <div class="settings-row-icon">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 4l3 12h14l3-12-6 7-4-7-4 7-6-7z"/></svg>
                </div>
                <div class="settings-row-text">
                    <div class="settings-row-title">Subscription plan</div>
                    <div class="settings-row-sub">Manage your plan and billing cycle.</div>
                </div>
                <button type="button" class="btn-pill btn-pill-arrow" onclick="goToBillingTab()">
                    Manage plan
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="9 18 15 12 9 6"/></svg>
                </button>
            </div>
        </div>

        {{-- SECURITY --}}
        <div class="settings-card">
            <div class="settings-card-title">Security</div>

            <div class="settings-row">
                <div class="settings-row-icon">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="4"/><path d="M4 21v-1a6 6 0 0 1 6-6h4a6 6 0 0 1 6 6v1"/></svg>
                </div>
                <div class="settings-row-text">
                    <div class="settings-row-title">Password</div>
                    <div class="settings-row-sub" id="settingsPasswordAge">
                        @if(!empty($profile->password_changed_at))
                            Last changed {{ \Carbon\Carbon::parse($profile->password_changed_at)->diffForHumans(null, true) }} ago.
                        @else
                            Change your password regularly to keep your account secure.
                        @endif
                    </div>
                </div>
                <button type="button" class="btn-pill" onclick="openChangePasswordModal()">Change</button>
            </div>
        </div>

        {{-- SUPPORT CTA --}}
        <div class="settings-card settings-support-card">
            <div class="settings-row settings-support-row">
                <div class="settings-row-icon settings-support-icon">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
                </div>
                <div class="settings-row-text">
                    <div class="settings-row-title">Need a hand?</div>
                    <div class="settings-row-sub">Chat live with the Purl Studios support team — we usually reply within minutes.</div>
                </div>
                <button type="button" class="btn-pill btn-pill-solid" onclick="goToChatTab()">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
                    Chat with support
                </button>
            </div>
        </div>

        {{-- DANGER ZONE --}}
        <div class="settings-card settings-danger-card">
            <div class="settings-row">
                <div class="settings-row-text">
                    <div class="settings-row-title settings-danger-title">Delete account</div>
                    <div class="settings-row-sub">Permanently remove your account and all data.</div>
                </div>
                <button type="button" class="btn-pill btn-pill-danger" onclick="confirmDeleteAccount()">Delete account</button>
            </div>
        </div>

    </div>

    <style>
    .settings-wrap {
        display: flex;
        flex-direction: column;
        gap: 20px;
        max-width: 100%;
        margin: 0 auto;
        padding: 24px 16px 60px;
    }
    .settings-card {
        background: #fff;
        border: 1px solid #eceaf5;
        border-radius: 16px;
        padding: 22px 24px;
        box-shadow: 0 1px 2px rgba(20,10,60,.03);
    }
    .settings-card-title {
        font-size: 12px;
        font-weight: 700;
        letter-spacing: .06em;
        color: #8b87a0;
        text-transform: uppercase;
        margin-bottom: 16px;
    }
    .settings-divider {
        height: 1px;
        background: #f0eef8;
        margin: 18px 0;
    }

    .settings-account-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
    }
    .settings-account-left { display: flex; align-items: center; gap: 14px; }
    .avatar.avatar-md {
        width: 48px; height: 48px; border-radius: 50%;
        background: #5b2fd4; color: #fff;
        display: flex; align-items: center; justify-content: center;
        font-weight: 600; font-size: 16px; overflow: hidden;
        position: relative;
    }
    .avatar.avatar-md img {
        width: 100%; height: 100%; object-fit: cover; border-radius: 50%;
    }
    .avatar-upload {
        cursor: pointer;
    }
    .avatar-upload-overlay {
        position: absolute;
        inset: 0;
        border-radius: 50%;
        background: rgba(0,0,0,.45);
        display: flex;
        align-items: center;
        justify-content: center;
        opacity: 0;
        transition: opacity .15s ease;
    }
    .avatar-upload:hover .avatar-upload-overlay {
        opacity: 1;
    }
    .settings-account-name { font-weight: 600; font-size: 15px; color: #1c1830; }
    .settings-account-email { font-size: 13px; color: #8b87a0; margin-top: 2px; }

    .settings-grid-2 {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 16px;
    }
    .settings-field label {
        display: block; font-size: 13px; color: #6b6780; margin-bottom: 6px;
    }
    .settings-field input {
        width: 100%; padding: 11px 14px;
        border: 1px solid #e6e3f1; border-radius: 10px;
        font-size: 14px; color: #1c1830; background: #fff;
    }
    .settings-field input:disabled { background: #fafafd; color: #4a4660; }

    .settings-row {
        display: flex; align-items: center; gap: 14px;
        padding: 14px 0;
    }
    .settings-row + .settings-row { border-top: 1px solid #f3f1fa; }
    .settings-row-icon {
        width: 36px; height: 36px; border-radius: 10px;
        background: #f5f3fb; color: #5b2fd4;
        display: flex; align-items: center; justify-content: center;
        flex-shrink: 0;
    }
    .settings-row-text { flex: 1; min-width: 0; }
    .settings-row-title { font-weight: 600; font-size: 14.5px; color: #1c1830; }
    .settings-row-sub { font-size: 13px; color: #8b87a0; margin-top: 2px; }

    .toggle {
        width: 42px; height: 24px; border-radius: 999px;
        background: #dedbe8; border: none; position: relative;
        cursor: pointer; flex-shrink: 0; transition: background .15s ease;
    }
    .toggle.on { background: #5b2fd4; }
    .toggle-knob {
        position: absolute; top: 3px; left: 3px;
        width: 18px; height: 18px; border-radius: 50%;
        background: #fff; transition: transform .15s ease;
        box-shadow: 0 1px 2px rgba(0,0,0,.15);
    }
    .toggle.on .toggle-knob { transform: translateX(18px); }

    .settings-input-inline {
        padding: 9px 14px; border-radius: 10px;
        border: 1px solid #e6e3f1; background: #fff;
        font-size: 13.5px; color: #1c1830;
        flex-shrink: 0; width: 260px; max-width: 45vw;
    }

    .btn-pill {
        padding: 9px 18px; border-radius: 999px;
        border: 1px solid #e6e3f1; background: #fff;
        font-size: 13.5px; font-weight: 500; color: #1c1830;
        cursor: pointer; flex-shrink: 0; white-space: nowrap;
        display: inline-flex; align-items: center; gap: 6px;
        transition: background .12s ease;
    }
    .btn-pill:hover { background: #faf9fd; }
    .btn-pill-arrow svg { margin-left: 2px; }
    .btn-pill-solid {
        background: #5b2fd4; color: #fff; border-color: #5b2fd4;
    }
    .btn-pill-solid:hover { background: #4d26b3; }
    .btn-pill-danger {
        color: #d92d20; border-color: #f6c9c4;
    }
    .btn-pill-danger:hover { background: #fef3f2; }

    .settings-support-card { background: #faf9ff; }
    .settings-support-icon { background: #ece5fb; }

    .settings-danger-card { border-color: #fbe0dd; }
    .settings-danger-title { color: #d92d20; }

    @media (max-width: 600px) {
        .settings-grid-2 { grid-template-columns: 1fr; }
        .settings-account-row { flex-direction: column; align-items: flex-start; gap: 14px; }
        .settings-row { flex-wrap: wrap; }
        .settings-row-text { width: 100%; order: 1; flex-basis: 100%; }
        .settings-row-icon { order: 0; }
        .settings-input-inline { width: 100%; max-width: 100%; }
    }
    </style>

    <script>
    function toggleSetting(el) {
        const isOn = el.classList.toggle('on');
        const key = el.dataset.setting;

        fetch("{{ route('dashboard.settings.update') }}", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            },
            body: JSON.stringify({ key, value: isOn }),
        }).catch(() => {
            el.classList.toggle('on');
        });
    }

    function updateAddress(value) {
        fetch("{{ route('dashboard.settings.update') }}", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            },
            body: JSON.stringify({ key: 'address', value }),
        });
    }

    function handleAvatarUpload(e) {
        const file = e.target.files[0];
        if (!file) return;

        if (!file.type.startsWith('image/')) {
            alert('Please choose an image file.');
            return;
        }

        // Instant local preview
        const reader = new FileReader();
        reader.onload = function (ev) {
            document.querySelectorAll('.avatar-preview-target').forEach(el => {
                el.innerHTML = `<img src="${ev.target.result}" alt="Profile photo">`;
            });
        };
        reader.readAsDataURL(file);

        const formData = new FormData();
        formData.append('avatar', file);

        fetch("{{ route('dashboard.settings.avatar') }}", {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            },
            body: formData,
        })
        .then(res => res.json())
        .then(data => {
            if (data.url) {
                document.querySelectorAll('.avatar-preview-target').forEach(el => {
                    el.innerHTML = `<img src="${data.url}" alt="Profile photo">`;
                });
            }
        })
        .catch(() => {
            alert('Failed to upload photo. Please try again.');
        });
    }

    function enableProfileEdit() {
        document.getElementById('settingsFullName').disabled = false;
        document.getElementById('settingsEmail').disabled = false;
        document.getElementById('settingsFullName').focus();
    }

    function goToBillingTab() {
        document.querySelector('.nav-item[data-tab="billing"]')?.click();
    }

    function goToChatTab() {
        document.querySelector('.nav-item[data-tab="chat"]')?.click();
    }

    function openChangePasswordModal() {
        alert('Open change-password modal here');
    }

    function confirmDeleteAccount() {
        if (confirm('This will permanently delete your account and all data. Are you sure?')) {
            // TODO: POST to your delete-account route
        }
    }
    </script>

</turbo-frame>