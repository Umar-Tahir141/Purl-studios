/**
 * chat.js
 * Shared by user (customer) and faculty (agent) dashboards. Loaded once at
 * the dashboard-shell level (not inside the turbo-frame), same pattern as
 * products-panel.js — the frame content gets swapped, this script doesn't.
 *
 * Requires, set before this file loads:
 *   window.currentUserId
 *   window.currentUserFirstName
 *   window.chatRole = 'customer' | 'agent'
 *   window.Echo
 */

(function () {
    const EMOJIS = ['😀','😂','😍','👍','🙏','🎉','🔥','❤️','👀','✅','❌','⏳','📌','💡','🚀','😅','😢','😡','🤔','👏','🙌','💯','✨','📎','📷','📄','🤝','👌','😊','🙂'];

    let currentConversationId = null;
    let currentPresenceChannel = null;
    let peerTypingTimeout = null;
    let pendingFiles = [];
    let conversationsCache = {};
    let facultyChatChannelInitialized = false;
    let personalChannelInitialized = false;
    let oldestMessageId = null;
let hasMoreOlder = true;
let isLoadingOlder = false;

    const isFaculty = window.chatRole === 'agent';

    function csrfToken() {
        return document.querySelector('meta[name="csrf-token"]')?.content ?? '';
    }

    async function chatApi(url, method = 'GET', body = null, isFormData = false) {
        const opts = { method, headers: { 'X-CSRF-TOKEN': csrfToken(), 'Accept': 'application/json' } };
        if (body) {
            if (isFormData) { opts.body = body; }
            else { opts.headers['Content-Type'] = 'application/json'; opts.body = JSON.stringify(body); }
        }
        const res = await fetch(url, opts);
        return res.json();
    }

    function escHtmlChat(str) {
        return String(str ?? '').replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
    }

    /** Toggles a button between idle and loading state without losing its label. */
    function setButtonLoading(btn, loading) {
        if (!btn) return;
        const text = btn.querySelector('.chat-btn-text');
        const spinner = btn.querySelector('.chat-btn-spinner');
        btn.disabled = loading;
        btn.classList.toggle('is-loading', loading);
        if (text) text.style.visibility = loading ? 'hidden' : 'visible';
        if (spinner) spinner.style.display = loading ? 'inline-block' : 'none';
    }

    /** Renders either the product's image (circular) or initials, for list items and header. */
    function avatarHtml(c) {
        if (c.product && c.product.image_url) {
            return `<div class="chat-avatar chat-avatar-img"><img src="${c.product.image_url}" alt="${escHtmlChat(c.product.name)}"></div>`;
        }
        return `<div class="chat-avatar">${escHtmlChat(c.display_initials)}</div>`;
    }

    function updateChatTabBadge(count) {
    const badgeId = isFaculty ? 'facultyChatBadge' : 'userChatBadge';
    const badge = document.getElementById(badgeId);
    if (!badge) return;
    if (count > 0) {
        badge.textContent = count > 99 ? '99+' : String(count);
        badge.style.display = 'inline-flex';
    } else {
        badge.textContent = '0';
        badge.style.display = 'none';
    }
}

async function fetchInitialUnreadBadge() {
    const data = await chatApi('/chat/unread-count');
    if (data.success) updateChatTabBadge(data.unread_conversations);
}

    // ── CONVERSATION LIST ──────────────────────────────────────────────────
   async function loadConversationList() {
    const url = isFaculty ? '/faculty/chat/queue' : '/chat/conversations';
    const data = await chatApi(url);
    if (!data.success) return;

    if (isFaculty) {
        renderFacultyLists(data.unassigned, data.mine);
        const badgeCount = [...data.unassigned, ...data.mine].filter(c => c.unread_count > 0).length;
        updateChatTabBadge(badgeCount);
    } else {
        renderCustomerList(data.conversations);
        const badgeCount = data.conversations.filter(c => c.unread_count > 0).length;
        updateChatTabBadge(badgeCount);

        if (data.conversations.length === 0) {
            const started = await chatApi('/chat/start', 'POST');
            if (started.success) {
                conversationsCache[started.conversation.id] = started.conversation;
                renderCustomerList([started.conversation]);
                openConversation(started.conversation.id);
            }
        } else if (!currentConversationId) {
            openConversation(data.conversations[0].id);
        }
    }
}

    function refreshList() {
        loadConversationList();
    }

    // ── CUSTOMER LIST (grouped: Support / Products) ─────────────────────────
    function renderCustomerList(conversations) {
        const list = document.getElementById('chatList');
        if (!list) return;

        conversations.forEach(c => conversationsCache[c.id] = c);

        if (conversations.length === 0) {
            list.innerHTML = '<div class="chat-empty-hint">No conversations yet.</div>';
            return;
        }

        const general = conversations.filter(c => !c.product);
        const productChats = conversations.filter(c => c.product);

        let html = '';
        if (general.length) {
            html += `<div class="chat-queue-label">Support</div>`;
            html += general.map(customerListItemHtml).join('');
        }
        if (productChats.length) {
            html += `<div class="chat-queue-label">Products</div>`;
            html += productChats.map(customerListItemHtml).join('');
        }
        list.innerHTML = html;
    }

    function customerListItemHtml(c) {
        const active = c.id === currentConversationId ? 'active' : '';
        const unread = (c.unread_count > 0 && c.id !== currentConversationId) ? `<span class="chat-unread-badge">${c.unread_count}</span>` : '';        const closedTag = c.status === 'closed' ? '<span class="chat-closed-tag">Closed</span>' : '';
        const title = c.product ? c.product.name : c.display_name;
        const preview = c.product
            ? `#${c.product.id} · ${c.last_message_preview || 'Say hello 👋'}`
            : (c.last_message_preview || 'Say hello 👋');
        return `
        <div class="chat-item ${active}" data-conversation-id="${c.id}" onclick="ChatApp.openConversation(${c.id})">
            ${avatarHtml(c)}
            <div class="chat-info">
                <div class="chat-name-row">
                    <span class="chat-name">${escHtmlChat(title)}</span>
                    ${closedTag}
                </div>
                <div class="chat-preview">${escHtmlChat(preview)}</div>
            </div>
            <div class="chat-item-meta">
                <div class="chat-time">${escHtmlChat(c.last_message_at || '')}</div>
                ${unread}
            </div>
            <button type="button" class="chat-item-delete" style="display:none !important;" title="Delete conversation" onclick="event.stopPropagation(); ChatApp.deleteFromList(${c.id})">
                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><line x1="10" y1="11" x2="10" y2="17"/><line x1="14" y1="11" x2="14" y2="17"/></svg>
            </button>
        </div>`;
    }

    // ── FACULTY LISTS (Waiting / Mine — product avatar per item) ───────────
    function renderFacultyLists(unassigned, mine) {
        const uList = document.getElementById('chatQueueUnassigned');
        const mList = document.getElementById('chatQueueMine');
        if (uList) {
            uList.innerHTML = unassigned.length
                ? unassigned.map(facultyListItemHtml).join('')
                : '<div class="chat-empty-hint">No waiting conversations.</div>';
        }
        if (mList) {
            mList.innerHTML = mine.length
                ? mine.map(facultyListItemHtml).join('')
                : '<div class="chat-empty-hint">No active conversations.</div>';
        }
        [...unassigned, ...mine].forEach(c => conversationsCache[c.id] = c);
    }

    function facultyListItemHtml(c) {
        const active = c.id === currentConversationId ? 'active' : '';
        const unread = (c.unread_count > 0 && c.id !== currentConversationId) ? `<span class="chat-unread-badge">${c.unread_count}</span>` : '';        const closedTag = c.status === 'closed' ? '<span class="chat-closed-tag">Closed</span>' : '';
        const assignBtn = !c.agent_id
            ? `<button type="button" class="chat-assign-btn" data-conv-id="${c.id}" onclick="event.stopPropagation(); ChatApp.assignToMe(${c.id}, this)">
                 <span class="chat-btn-text">Assign to me</span>
                 <span class="chat-btn-spinner" style="display:none;"></span>
               </button>`
            : '';
        const title = c.product ? c.product.name : c.display_name;
        const preview = c.product
            ? `#${c.product.id} · ${c.last_message_preview || 'New conversation'}`
            : (c.last_message_preview || 'New conversation');
        return `
        <div class="chat-item ${active}" data-conversation-id="${c.id}" onclick="ChatApp.openConversation(${c.id})">
            ${avatarHtml(c)}
            <div class="chat-info">
                <div class="chat-name-row">
                    <span class="chat-name">${escHtmlChat(title)}</span>
                    ${closedTag}
                </div>
                <div class="chat-preview">${escHtmlChat(preview)}</div>
            </div>
            <div class="chat-item-meta">
                <div class="chat-time">${escHtmlChat(c.last_message_at || '')}</div>
                ${unread}
                ${assignBtn}
            </div>
            <button type="button" class="chat-item-delete" style="display:none !important;" title="Delete conversation" onclick="event.stopPropagation(); ChatApp.deleteFromList(${c.id})">
                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><line x1="10" y1="11" x2="10" y2="17"/><line x1="14" y1="11" x2="14" y2="17"/></svg>
            </button>
        </div>`;
    }

    async function assignToMe(conversationId, btnEl) {
        setButtonLoading(btnEl, true);
        const data = await chatApi(`/faculty/chat/conversations/${conversationId}/assign`, 'POST');
        if (data.success) {
            await loadConversationList();
            openConversation(conversationId);
        } else {
            alert(data.message || 'Could not assign — someone else may have claimed it.');
            setButtonLoading(btnEl, false);
            loadConversationList();
        }
    }

    // ── OPEN A CONVERSATION ─────────────────────────────────────────────────
   async function openConversation(id) {
    currentConversationId = id;
    pendingFiles = [];
    renderPendingAttachments();
    oldestMessageId = null;
    hasMoreOlder = true;
    isLoadingOlder = false;

    document.querySelectorAll('.chat-item').forEach(el => {
        el.classList.toggle('active', Number(el.dataset.conversationId) === id);
    });

    toggleEmptyState(false);
    unsubscribeConversation();

    const data = await chatApi(`/chat/conversations/${id}?limit=10`);
    if (!data.success) return;

    renderChatHeader(data.conversation);
    renderMessages(data.messages, true);

    hasMoreOlder = data.has_more;
    if (data.messages.length) oldestMessageId = data.messages[0].id;

    await markRead(id);
    loadConversationList();
    subscribeConversation(id);
}

    function toggleEmptyState(show) {
        const empty = document.getElementById('chatEmptyState');
        const headerWrap = document.getElementById('chatWinHeaderWrap');
        const messages = document.getElementById('chatMessages');
        if (empty) empty.style.display = show ? 'flex' : 'none';
        if (headerWrap) headerWrap.style.display = show ? 'none' : 'flex';
        if (messages) messages.style.display = show ? 'none' : 'flex';
    }

    function renderChatHeader(c) {
        toggleEmptyState(false);

        const nameEl = document.getElementById('chatWinName');
        const subtitleEl = document.getElementById('chatWinSubtitle');
        const avatarEl = document.getElementById('chatWinAvatar');
        const statusEl = document.getElementById('chatWinStatus');
        const closeBtn = document.getElementById('chatCloseConvBtn');
        const reopenBtn = document.getElementById('chatReopenBtn');
        const deleteBtn = document.getElementById('chatDeleteConvBtn');

        if (nameEl) nameEl.textContent = c.display_name;

        if (avatarEl) {
            if (c.product && c.product.image_url) {
                avatarEl.innerHTML = `<img src="${c.product.image_url}" alt="" style="width:100%;height:100%;object-fit:cover;border-radius:50%;">`;
            } else {
                avatarEl.textContent = c.display_initials;
            }
        }

        if (subtitleEl) {
            if (isFaculty) {
                const parts = [];
                if (c.product) parts.push(`${c.product.name} · #${c.product.id} · ${c.product.status_label}`);
                if (c.customer_email) parts.push(c.customer_email);
                subtitleEl.textContent = parts.join(' — ');
                subtitleEl.style.display = parts.length ? 'block' : 'none';
            } else {
                subtitleEl.textContent = c.product ? `${c.product.name} · #${c.product.id}` : '';
                subtitleEl.style.display = c.product ? 'block' : 'none';
            }
        }

        const isOpen = c.status === 'open';
        const awaitingAgent = !!c.awaiting_agent;
        const canType = isOpen && !awaitingAgent;

        if (statusEl) statusEl.style.display = isOpen ? 'flex' : 'none';
               // Only faculty can close/delete conversations
        if (closeBtn) closeBtn.style.display = (isOpen && isFaculty) ? 'inline-flex' : 'none';
        if (reopenBtn) {
            reopenBtn.style.display = isOpen ? 'none' : 'inline-flex';
            reopenBtn.dataset.convId = c.id;
        }
        if (deleteBtn) {
            deleteBtn.style.display = isFaculty ? 'inline-flex' : 'none';
            deleteBtn.dataset.convId = c.id;
        }

        const inputBar = document.getElementById('chatInputBar');
        if (inputBar) {
            inputBar.style.display = isOpen ? 'flex' : 'none';
            inputBar.classList.toggle('chat-input-disabled', !canType);
        }

        const chatInput = document.getElementById('chatInput');
        const sendBtn = document.getElementById('chatSendBtn');
        const attachBtn = document.getElementById('chatAttachBtn');
        const emojiBtn = document.getElementById('chatEmojiBtn');
        [chatInput, sendBtn, attachBtn, emojiBtn].forEach(el => { if (el) el.disabled = !canType; });
        if (chatInput) chatInput.placeholder = canType ? 'Type a message…' : 'Waiting for an agent to join…';
    }

    function renderMessages(messages, replace = false) {
        const container = document.getElementById('chatMessages');
        if (!container) return;
        if (replace) container.innerHTML = '';
        messages.forEach(m => appendMessage(m, false));
        container.scrollTop = container.scrollHeight;
    }

    function buildMessageEl(m) {
    if (document.querySelector(`#chatMessages [data-message-id="${m.id}"]`)) return null; // dedupe

    const mine = m.sender_id === window.currentUserId && m.sender_type === (isFaculty ? 'agent' : 'customer');
    const isSystem = m.sender_type === 'system';
    const temp = document.createElement('div');

    if (isSystem) {
        temp.innerHTML = `<div class="msg-system" data-message-id="${m.id}">${escHtmlChat(m.body)}</div>`;
    } else {
        const attachmentsHtml = (m.attachments || []).map(renderAttachmentHtml).join('');
        temp.innerHTML = `
            <div class="msg ${mine ? 'mine' : ''}" data-message-id="${m.id}" data-sender-id="${m.sender_id}">
                ${!mine ? `<div class="chat-avatar" style="width:26px;height:26px;font-size:9px;flex-shrink:0;">${escHtmlChat(m.sender_initials)}</div>` : ''}
                <div>
                    ${m.body ? `<div class="msg-bubble">${escHtmlChat(m.body)}</div>` : ''}
                    ${attachmentsHtml}
                    <div class="msg-time" style="${mine ? 'text-align:right;' : ''}">
                        ${escHtmlChat(m.created_at)}
                        ${mine ? `<span class="msg-read-tick" data-tick-for="${m.id}">✓</span>` : ''}
                    </div>
                </div>
            </div>
        `;
    }
    return temp.firstElementChild;
}

function appendMessage(m, scroll = true) {
    const container = document.getElementById('chatMessages');
    if (!container) return;
    const el = buildMessageEl(m);
    if (!el) return;
    container.appendChild(el);
    if (scroll) container.scrollTop = container.scrollHeight;
}

function prependMessages(messages) {
    const container = document.getElementById('chatMessages');
    if (!container) return;

    const prevScrollHeight = container.scrollHeight;
    const prevScrollTop = container.scrollTop;

    const frag = document.createDocumentFragment();
    messages.forEach(m => {
        const el = buildMessageEl(m);
        if (el) frag.appendChild(el);
    });
    container.insertBefore(frag, container.firstChild);

    // Keep the user's visual scroll position anchored to the same content
    // instead of jumping to the top after older messages are inserted above it.
    container.scrollTop = container.scrollHeight - prevScrollHeight + prevScrollTop;
}

function showOlderLoadingIndicator(show) {
    const container = document.getElementById('chatMessages');
    if (!container) return;
    let el = document.getElementById('chatOlderLoading');
    if (show && !el) {
        el = document.createElement('div');
        el.id = 'chatOlderLoading';
        el.className = 'chat-older-loading';
        el.textContent = 'Loading earlier messages…';
        container.insertBefore(el, container.firstChild);
    } else if (!show && el) {
        el.remove();
    }
}

async function loadOlderMessages() {
    if (!currentConversationId || isLoadingOlder || !hasMoreOlder || !oldestMessageId) return;
    isLoadingOlder = true;
    showOlderLoadingIndicator(true);

    const data = await chatApi(`/chat/conversations/${currentConversationId}?before_id=${oldestMessageId}&limit=10`);

    showOlderLoadingIndicator(false);
    isLoadingOlder = false;

    if (!data.success) return;

    hasMoreOlder = data.has_more;
    if (data.messages.length === 0) return;

    prependMessages(data.messages);
    oldestMessageId = data.messages[0].id;
}

function bindMessagesScroll() {
    const container = document.getElementById('chatMessages');
    if (!container || container.dataset.scrollBound) return;
    container.dataset.scrollBound = '1';
    container.addEventListener('scroll', () => {
        if (container.scrollTop < 60) loadOlderMessages();
    });
}

    function renderAttachmentHtml(a) {
        // Defensive: check kind first, then mime_type fallback
        const isImage = a.kind === 'image' || (a.mime_type && a.mime_type.startsWith('image/'));

        if (isImage) {
            return `<a href="${a.url}" target="_blank" class="msg-attachment msg-attachment-image">
                <img src="${a.url}" alt="${escHtmlChat(a.original_name)}" loading="lazy">
            </a>`;
        }
        return `<a href="${a.url}" target="_blank" class="msg-attachment msg-attachment-file">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
            <div><div class="msg-attachment-name">${escHtmlChat(a.original_name)}</div><div class="msg-attachment-size">${escHtmlChat(a.size_human)}</div></div>
        </a>`;
    }

    // ── SEND MESSAGE ────────────────────────────────────────────────────────
    async function sendMessage() {
        if (!currentConversationId) return;
        const input = document.getElementById('chatInput');
        if (input && input.disabled) return; // gated (awaiting agent / closed)
        const body = input.value.trim();
        if (!body && pendingFiles.length === 0) return;

        const fd = new FormData();
        if (body) fd.append('body', body);
        pendingFiles.forEach(f => fd.append('files[]', f));

        input.value = '';
        pendingFiles = [];
        renderPendingAttachments();

        const sendBtn = document.getElementById('chatSendBtn');
        if (sendBtn) sendBtn.disabled = true;

        const data = await chatApi(`/chat/conversations/${currentConversationId}/messages`, 'POST', fd, true);

        if (sendBtn) sendBtn.disabled = false;

        if (data.success) {
            appendMessage(data.message);
            loadConversationList();
        } else {
            alert(data.message || 'Could not send message.');
        }
    }

    function markRead(id) {
        chatApi(`/chat/conversations/${id}/read`, 'POST');
    }

    async function closeConversation() {
        if (!currentConversationId) return;
        if (!confirm('Close this conversation? This cannot be undone.')) return;
        
        const url = isFaculty 
            ? `/faculty/chat/conversations/${currentConversationId}/close` 
            : `/chat/conversations/${currentConversationId}/close`;
        const data = await chatApi(url, 'POST');
        
        if (data.success) loadConversationList();
    }


    async function reopenConversation(btnEl) {
        const id = btnEl?.dataset?.convId || currentConversationId;
        if (!id) return;
        setButtonLoading(btnEl, true);
        const data = await chatApi(`/chat/conversations/${id}/reopen`, 'POST');
        setButtonLoading(btnEl, false);
        if (data.success) {
            await loadConversationList();
            openConversation(Number(id));
        } else {
            alert(data.message || 'Could not reopen conversation.');
        }
    }

    // ── DELETE CONVERSATION ─────────────────────────────────────────────────
      async function deleteFromList(id) {
        if (!confirm('Delete this conversation permanently? This cannot be undone.')) return;
        
        const url = isFaculty 
            ? `/faculty/chat/conversations/${id}` 
            : `/chat/conversations/${id}`;
        const data = await chatApi(url, 'DELETE');
        
        if (data.success) {
            if (Number(id) === currentConversationId) {
                currentConversationId = null;
                unsubscribeConversation();
                toggleEmptyState(true);
            }
            loadConversationList();
        } else {
            alert(data.message || 'Could not delete conversation.');
        }
    }

    function deleteConversation(btnEl) {
        const id = btnEl?.dataset?.convId || currentConversationId;
        if (!id) return;
        deleteFromList(id);
    }

    // ── REALTIME ────────────────────────────────────────────────────────────
    function subscribeConversation(id) {
        if (!window.Echo) return;

        window.Echo.private(`conversation.${id}`)
            .listen('.message.sent', (e) => {
                appendMessage(e);
                if (e.sender_id !== window.currentUserId) markRead(id);
                loadConversationList();
                hidePeerTyping();
            })
            .listen('.conversation.assigned', () => {
                loadConversationList();
                chatApi(`/chat/conversations/${id}`).then(d => { if (d.success) renderChatHeader(d.conversation); });
            })
            .listen('.conversation.closed', () => {
                chatApi(`/chat/conversations/${id}`).then(d => { if (d.success) renderChatHeader(d.conversation); });
            })
            .listen('.conversation.deleted', () => {
                if (id === currentConversationId) {
                    currentConversationId = null;
                    unsubscribeConversation();
                    toggleEmptyState(true);
                }
                loadConversationList();
            })
            .listen('.messages.read', (e) => {
                if (e.reader_id === window.currentUserId) return;
                document.querySelectorAll('.msg.mine').forEach(el => {
                    const msgId = Number(el.dataset.messageId);
                    if (msgId <= e.last_read_message_id) {
                        const tick = el.querySelector('.msg-read-tick');
                        if (tick) { tick.textContent = '✓✓'; tick.classList.add('read'); }
                    }
                });
            });

        currentPresenceChannel = window.Echo.join(`presence-conversation.${id}`)
            .here((users) => updatePeerPresence(users))
            .joining((user) => updatePeerPresence(null, user, true))
            .leaving((user) => updatePeerPresence(null, user, false))
            .listenForWhisper('typing', (e) => {
                if (e.user_id === window.currentUserId) return;
                showPeerTyping(e.name);
            });
    }

    function unsubscribeConversation() {
        if (currentConversationId && window.Echo) {
            window.Echo.leave(`conversation.${currentConversationId}`);
            window.Echo.leave(`presence-conversation.${currentConversationId}`);
        }
        currentPresenceChannel = null;
    }

    function leaveChatTab() {
    if (currentConversationId) {
        unsubscribeConversation();
        currentConversationId = null;
    }
    toggleEmptyState(true);
    document.querySelectorAll('.chat-item').forEach(el => el.classList.remove('active'));
}

    function updatePeerPresence(hereUsers, singleUser, joined) {
        const dot = document.getElementById('chatPeerStatusDot');
        const text = document.getElementById('chatPeerStatusText');
        if (!dot || !text) return;

        let peerPresent = false;
        if (hereUsers) {
            peerPresent = hereUsers.some(u => u.id !== window.currentUserId);
        } else if (singleUser && singleUser.id !== window.currentUserId) {
            peerPresent = joined;
        }

        dot.classList.toggle('online', peerPresent);
        dot.classList.toggle('offline', !peerPresent);
        text.textContent = peerPresent ? 'Online' : 'Offline';
    }

    function showPeerTyping(name) {
        const el = document.getElementById('chatTypingIndicator');
        if (!el) return;
        el.textContent = `${name} is typing…`;
        el.style.display = 'block';
        clearTimeout(peerTypingTimeout);
        peerTypingTimeout = setTimeout(hidePeerTyping, 3000);
    }
    function hidePeerTyping() {
        const el = document.getElementById('chatTypingIndicator');
        if (el) el.style.display = 'none';
    }

    function whisperTyping() {
        if (!currentPresenceChannel) return;
        const myName = isFaculty ? 'Support agent' : (window.currentUserFirstName || 'Customer');
        currentPresenceChannel.whisper('typing', { user_id: window.currentUserId, name: myName });
    }

    // ── ATTACHMENTS / DRAG & DROP ──────────────────────────────────────────
    function handleFileSelection(files) {
        Array.from(files).forEach(f => {
            const okType = ['image/png', 'image/jpeg', 'image/jpg', 'application/pdf'].includes(f.type);
            if (!okType) { alert(`"${f.name}" is not a supported file type.`); return; }
            if (f.size > 10 * 1024 * 1024) { alert(`"${f.name}" is larger than 10MB.`); return; }
            pendingFiles.push(f);
        });
        renderPendingAttachments();
    }

    function renderPendingAttachments() {
        const wrap = document.getElementById('chatPendingAttachments');
        if (!wrap) return;
        if (pendingFiles.length === 0) { wrap.innerHTML = ''; wrap.style.display = 'none'; return; }
        wrap.style.display = 'flex';
        wrap.innerHTML = pendingFiles.map((f, i) => {
            const isImg = f.type.startsWith('image/');
            const preview = isImg ? `<img src="${URL.createObjectURL(f)}" alt="">` : `<span class="pending-file-icon">📄</span>`;
            return `<div class="pending-attachment">
                ${preview}
                <span class="pending-file-name">${escHtmlChat(f.name)}</span>
                <button type="button" onclick="ChatApp.removePendingFile(${i})">✕</button>
            </div>`;
        }).join('');
    }

    function removePendingFile(i) {
        pendingFiles.splice(i, 1);
        renderPendingAttachments();
    }

    function setupDropZone() {
        const zone = document.getElementById('chatWindow');
        if (!zone || zone.dataset.dropBound) return;
        zone.dataset.dropBound = '1';
        ['dragover', 'dragenter'].forEach(evt => zone.addEventListener(evt, e => {
            e.preventDefault();
            zone.classList.add('chat-drag-over');
        }));
        ['dragleave', 'drop'].forEach(evt => zone.addEventListener(evt, e => {
            e.preventDefault();
            zone.classList.remove('chat-drag-over');
        }));
        zone.addEventListener('drop', e => {
            const input = document.getElementById('chatInput');
            if (input && input.disabled) return;
            if (e.dataTransfer.files.length) handleFileSelection(e.dataTransfer.files);
        });
    }

    // ── EMOJI PICKER ────────────────────────────────────────────────────────
    function toggleEmojiPicker() {
        const panel = document.getElementById('chatEmojiPanel');
        if (!panel) return;
        if (panel.style.display === 'block') { panel.style.display = 'none'; return; }
        panel.innerHTML = EMOJIS.map(e => `<button type="button" onclick="ChatApp.insertEmoji('${e}')">${e}</button>`).join('');
        panel.style.display = 'block';
    }

    function insertEmoji(emoji) {
        const input = document.getElementById('chatInput');
        if (!input || input.disabled) return;
        input.value += emoji;
        input.focus();
    }

    // ── SEARCH (faculty) ───────────────────────────────────────────────────
    async function searchConversations(q) {
        if (!isFaculty) return;
        if (!q) { loadConversationList(); return; }
        const data = await chatApi(`/faculty/chat/search?q=${encodeURIComponent(q)}`);
        if (!data.success) return;
        const unassigned = data.conversations.filter(c => !c.agent_id);
        const mine = data.conversations.filter(c => c.agent_id === window.currentUserId);
        renderFacultyLists(unassigned, mine);
    }

    // ── PRODUCT-LINKED CHAT ─────────────────────────────────────────────────
    async function startProductChat(productId) {
        const chatTab = document.querySelector('.nav-item[data-tab="chat"]');
        if (chatTab) chatTab.click();

        // Give the tab/frame a beat to load if this is the first visit.
        const tryStart = async () => {
            const data = await chatApi(`/chat/start/product/${productId}`, 'POST');
            if (data.success) {
                await loadConversationList();
                openConversation(data.conversation.id);
            }
        };
        setTimeout(tryStart, document.getElementById('chatList') ? 0 : 500);
    }

    // ── FACULTY: start / open a product-linked chat ─────────────────────────
async function facultyStartProductChat(productId) {
    const chatTab = document.querySelector('.nav-item[data-tab="chat"]');
    if (chatTab) chatTab.click();

    const tryStart = async () => {
const data = await chatApi(`/faculty/chat/start/product/${productId}`, 'POST');        if (data.success) {
            await loadConversationList();
            openConversation(data.conversation.id);
        } else {
            alert(data.message || 'Could not open conversation.');
        }
    };
    setTimeout(tryStart, document.getElementById('chatList') ? 0 : 500);
}

    // ── INIT — bound once per frame load ─────────────────────────────────
    function bindChatControls() {
        const sendBtn = document.getElementById('chatSendBtn');
        const input = document.getElementById('chatInput');
        if (sendBtn && !sendBtn.dataset.bound) {
            sendBtn.dataset.bound = '1';
            sendBtn.addEventListener('click', sendMessage);
        }
        if (input && !input.dataset.bound) {
            input.dataset.bound = '1';
            input.addEventListener('keydown', e => {
                if (e.key === 'Enter' && !e.shiftKey) { e.preventDefault(); sendMessage(); }
            });
            input.addEventListener('input', whisperTyping);
        }

        const fileInput = document.getElementById('chatFileInput');
        const attachBtn = document.getElementById('chatAttachBtn');
        if (attachBtn && fileInput && !attachBtn.dataset.bound) {
            attachBtn.dataset.bound = '1';
            attachBtn.addEventListener('click', () => { if (!attachBtn.disabled) fileInput.click(); });
            fileInput.addEventListener('change', () => handleFileSelection(fileInput.files));
        }

        const emojiBtn = document.getElementById('chatEmojiBtn');
        if (emojiBtn && !emojiBtn.dataset.bound) {
            emojiBtn.dataset.bound = '1';
            emojiBtn.addEventListener('click', () => { if (!emojiBtn.disabled) toggleEmojiPicker(); });
        }

        const closeBtn = document.getElementById('chatCloseConvBtn');
        if (closeBtn && !closeBtn.dataset.bound) {
            closeBtn.dataset.bound = '1';
            closeBtn.addEventListener('click', closeConversation);
        }

        const reopenBtn = document.getElementById('chatReopenBtn');
        if (reopenBtn && !reopenBtn.dataset.bound) {
            reopenBtn.dataset.bound = '1';
            reopenBtn.addEventListener('click', () => reopenConversation(reopenBtn));
        }

        const deleteBtn = document.getElementById('chatDeleteConvBtn');
        if (deleteBtn && !deleteBtn.dataset.bound) {
            deleteBtn.dataset.bound = '1';
            deleteBtn.addEventListener('click', () => deleteConversation(deleteBtn));
        }

        const searchInput = document.getElementById('chatSearchInput');
        if (searchInput && !searchInput.dataset.bound) {
            searchInput.dataset.bound = '1';
            let t;
            searchInput.addEventListener('input', () => {
                clearTimeout(t);
                t = setTimeout(() => searchConversations(searchInput.value.trim()), 300);
            });
        }

        

        setupDropZone();
        bindMessagesScroll(); // ← ADD

        if (!window._chatDocClickBound) {
            window._chatDocClickBound = true;
            document.addEventListener('click', (e) => {
                const panel = document.getElementById('chatEmojiPanel');
                const btn = document.getElementById('chatEmojiBtn');
                if (panel && panel.style.display === 'block' && !panel.contains(e.target) && e.target !== btn) {
                    panel.style.display = 'none';
                }
            });
        }

        if (window.Echo && isFaculty && !facultyChatChannelInitialized) {
            facultyChatChannelInitialized = true;
            window.Echo.private('faculty-chat').listen('.conversation.started', () => loadConversationList());
        }

        initPersonalChannel();
    }

    function initPersonalChannel() {
    if (!window.Echo || !window.currentUserId || personalChannelInitialized) return;
    personalChannelInitialized = true;
    window.Echo.private(`user-conversations.${window.currentUserId}`)
        .listen('.conversation.updated', () => {
            loadConversationList();
        });
}

    function initChatFrame() {
        bindChatControls();
        loadConversationList();
    }

    document.addEventListener('turbo:frame-load', (e) => {
        if (e.target.id !== 'chat-panel') return;
        initChatFrame();
    });

    // Fallback for the (unlikely) case the frame content is already present
    // on first paint (e.g. server-side rendered without lazy turbo loading).
    document.addEventListener('DOMContentLoaded', () => {
        if (document.getElementById('chatList') || document.getElementById('chatQueueUnassigned')) {
            initChatFrame();
        }
    });

    document.addEventListener('DOMContentLoaded', () => {
    initPersonalChannel();
    fetchInitialUnreadBadge();
});

    window.ChatApp = {
    openConversation, assignToMe, removePendingFile, insertEmoji, startProductChat,facultyStartProductChat,
    refreshList, reopenConversation, deleteFromList, leaveChatTab,
};
})();



