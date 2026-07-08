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
    const productAttr = n.product_id ? `data-product-id="${n.product_id}"` : '';
    const statusAttr  = n.product_status ? `data-product-status="${n.product_status}"` : '';
    return `
        <div class="notif-item ${n.read ? '' : 'unread'}" data-id="${n.id}" ${productAttr} ${statusAttr} onclick="handleNotifClick(${n.id}, this)">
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

    if (opening) {
        if (!_notifLoaded) {
            fetchNotifications().then(() => {
                if (_notifUnread > 0) markAllNotificationsRead();
            });
        } else if (_notifUnread > 0) {
            markAllNotificationsRead();
        }
    }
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

    const dd = document.getElementById('notifDropdown');
    if (dd) dd.style.display = 'none';

    const productId = el.dataset.productId;
    if (productId) navigateToProductFromNotification(productId, el.dataset.productStatus);
}

/** Statuses that live in the Procurement tab (matches procurement-panel.blade's $samplingProducts query) */
/** Hints that should send us straight to Procurement, without a status collision on 'quoted' */
const PROCUREMENT_STATUSES = ['sampling', 'production', 'in_process', 'dispatched', 'under_review', 'completed'];

async function navigateToProductFromNotification(productId, status) {
    const isProcurementStatus = PROCUREMENT_STATUSES.includes(status);
    let targetTab = isProcurementStatus ? 'procurement' : 'products';

    let card = await goToTabAndFindCard(targetTab, productId);

    if (!card && !isProcurementStatus) {
        targetTab = 'procurement';
        card = await goToTabAndFindCard('procurement', productId);
    } else if (card && targetTab === 'products' && ['sampling', 'production'].includes(card.dataset.status)) {
        targetTab = 'procurement';
        card = (await goToTabAndFindCard('procurement', productId)) || card;
    }

    if (!card) return;

    revealCardInAccordion(card);
    card.scrollIntoView({ behavior: 'smooth', block: 'center' });
    card.classList.add('notif-highlight');
    setTimeout(() => card.classList.remove('notif-highlight'), 4500);
}

async function goToTabAndFindCard(tab, productId) {
    const frameId = tab === 'procurement' ? 'procurement-panel' : 'products-panel';
    const tabBtn = document.querySelector(`.nav-item[data-tab="${tab}"]`);
    if (tabBtn) tabBtn.click(); // synchronously runs loadProducts()/loadProcurement(), which registers window._framePending[frameId] before this line returns

    const pending = window._framePending && window._framePending[frameId];
    if (pending) await pending;

    return document.querySelector(`#panel-${tab} .product-card[data-product-id="${productId}"]`);
}

/** Resolves once the given turbo-frame has finished loading (or after a safety timeout). */
function waitForFrameReady(frameId, timeoutMs = 1500) {
    return new Promise(resolve => {
        const frame = document.getElementById(frameId);
        if (!frame) return resolve();

        const stillLoading = frame.querySelector('.products-loader');
        if (!stillLoading && frame.getAttribute('src')) return resolve(); // already loaded

        const handler = (e) => {
            if (e.target.id !== frameId) return;
            frame.removeEventListener('turbo:frame-load', handler);
            resolve();
        };
        frame.addEventListener('turbo:frame-load', handler);

        setTimeout(() => {
            frame.removeEventListener('turbo:frame-load', handler);
            resolve();
        }, timeoutMs);
    });
}

/** Opens the collapsed collection/procurement section a card lives in, if needed. */
function revealCardInAccordion(card) {
    const body = card.closest('.collection-body, .proc-body');
    if (!body || body.classList.contains('open')) return;
    body.classList.add('open');
    const header = body.previousElementSibling; // .collection-header / .proc-header
    header?.querySelector('.chevron')?.classList.add('open');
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