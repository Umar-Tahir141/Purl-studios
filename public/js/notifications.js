let _notifUnread = 0;
let _notifLoaded = false;

function csrfNotifToken() {
    return document.querySelector('meta[name="csrf-token"]')?.content ?? '';
}

async function fetchNotifications() {
    try {
        const res = await fetch('/notifications', { headers: { Accept: 'application/json' } });
        const data = await res.json();
        renderNotifDropdown(data.notifications);
        setNotifUnread(data.unread_count);
        _notifLoaded = true;
    } catch (e) {
        const list = document.getElementById('notifList');
        if (list) list.innerHTML = '<div class="notif-empty">Could not load notifications.</div>';
    }
}

function setNotifUnread(count) {
    _notifUnread = count;

    const dot = document.getElementById('notifDot');
    if (dot) dot.style.display = count > 0 ? 'block' : 'none';

    const bellIcon = document.getElementById('notifBellIcon');
    if (bellIcon) {
        if (count > 0) {
            // restart the ring animation even if it's already mid-play
            bellIcon.classList.remove('notif-bell-ring');
            void bellIcon.offsetWidth; // force reflow so animation restarts
            bellIcon.classList.add('notif-bell-ring');
        } else {
            bellIcon.classList.remove('notif-bell-ring');
        }
    }
}

function renderNotifDropdown(items) {
    const list = document.getElementById('notifList');
    if (!list) return;
    if (!items.length) {
        list.innerHTML = '<div class="notif-empty">No notifications yet.</div>';
        return;
    }
    list.innerHTML = items.map(n => notifItemHtml(n)).join('');
}

function notifItemHtml(n) {
    return `
        <div class="notif-item ${n.read ? '' : 'unread'}" data-id="${n.id}" onclick="handleNotifClick(${n.id}, this)">
            <button type="button" class="notif-delete-btn" title="Delete" onclick="event.stopPropagation(); deleteNotification(${n.id}, this)">✕</button>
            <div class="notif-item-title">${escNotif(n.title)}</div>
            <div class="notif-item-body">${escNotif(n.body)}</div>
            <div class="notif-item-time">${escNotif(n.created_at_human)}</div>
        </div>
    `;
}


function toggleNotifDropdown() {
    const dd = document.getElementById('notifDropdown');
    if (!dd) return;
    const opening = dd.style.display !== 'block';
    dd.style.display = opening ? 'block' : 'none';
    if (opening && !_notifLoaded) fetchNotifications();
}

document.addEventListener('click', (e) => {
    const wrap = document.querySelector('.notif-wrap');
    const dd = document.getElementById('notifDropdown');
    if (!wrap || !dd || dd.style.display !== 'block') return;
    if (!wrap.contains(e.target)) dd.style.display = 'none';
});

async function handleNotifClick(id, el) {
    if (el.classList.contains('unread')) {
        el.classList.remove('unread');
        setNotifUnread(Math.max(0, _notifUnread - 1));
        try {
            await fetch(`/notifications/${id}/read`, {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': csrfNotifToken(), Accept: 'application/json' },
            });
        } catch (e) {}
    }
}

async function markAllNotificationsRead() {
    document.querySelectorAll('.notif-item.unread').forEach(el => el.classList.remove('unread'));
    setNotifUnread(0);
    try {
        await fetch('/notifications/read-all', {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': csrfNotifToken(), Accept: 'application/json' },
        });
    } catch (e) {}
}

function prependNotification(n) {
    const list = document.getElementById('notifList');
    if (!list) return;
    if (list.querySelector('.notif-empty')) list.innerHTML = '';
    list.insertAdjacentHTML('afterbegin', notifItemHtml({ ...n, read: false }));
}

function escNotif(str) {
    return String(str ?? '').replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
}

function initNotificationChannel() {
    if (!window.Echo || !window.currentUserId) return;
    window.Echo.private(`notifications.${window.currentUserId}`)
        .listen('.notification.created', (e) => {
            setNotifUnread(e.unread_count);
            prependNotification(e.notification);
        });
}

document.addEventListener('DOMContentLoaded', () => {
    initNotificationChannel();
    fetch('/notifications', { headers: { Accept: 'application/json' } })
        .then(r => r.json())
        .then(d => setNotifUnread(d.unread_count))
        .catch(() => {});
});

async function deleteNotification(id, btn) {
    const item = btn.closest('.notif-item');
    const wasUnread = item.classList.contains('unread');

    item.style.opacity = '0.4';
    btn.disabled = true;

    try {
        const res = await fetch(`/notifications/${id}`, {
            method: 'DELETE',
            headers: { 'X-CSRF-TOKEN': csrfNotifToken(), Accept: 'application/json' },
        });
        const data = await res.json();

        if (data.success) {
            item.remove();
            setNotifUnread(data.unread_count);

            const list = document.getElementById('notifList');
            if (list && !list.children.length) {
                list.innerHTML = '<div class="notif-empty">No notifications yet.</div>';
            }
        } else {
            item.style.opacity = '1';
            btn.disabled = false;
        }
    } catch (e) {
        item.style.opacity = '1';
        btn.disabled = false;
    }
}