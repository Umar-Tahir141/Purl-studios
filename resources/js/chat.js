/**
 * chat.js
 * Shared by user (customer) and faculty (agent) dashboards.
 * Requires, set in a <script> tag before this file loads:
 *   window.currentUserId
 *   window.currentUserFirstName
 *   window.chatRole = 'customer' | 'agent'
 *   window.Echo (already configured elsewhere)
 */

(function () {
    const EMOJIS = ['😀','😂','😍','👍','🙏','🎉','🔥','❤️','👀','✅','❌','⏳','📌','💡','🚀','😅','😢','😡','🤔','👏','🙌','💯','✨','📎','📷','📄','🤝','👌','😊','🙂'];

    let currentConversationId = null;
    let currentPresenceChannel = null;
    let peerTypingTimeout = null;
    let pendingFiles = [];
    let conversationsCache = {};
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

    // ── CONVERSATION LIST ──────────────────────────────────────────────────
    async function loadConversationList() {
        const url = isFaculty ? '/faculty/chat/queue' : '/chat/conversations';
        const data = await chatApi(url);
        if (!data.success) return;

        if (isFaculty) {
            renderFacultyLists(data.unassigned, data.mine);
        } else {
            renderCustomerList(data.conversations);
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

    function renderCustomerList(conversations) {
        const list = document.getElementById('chatList');
        if (!list) return;
        list.innerHTML = '';
        conversations.forEach(c => {
            conversationsCache[c.id] = c;
            list.insertAdjacentHTML('beforeend', customerListItemHtml(c));
        });
    }

    function customerListItemHtml(c) {
        const active = c.id === currentConversationId ? 'active' : '';
        const unread = c.unread_count > 0 ? `<span class="chat-unread-badge">${c.unread_count}</span>` : '';
        return `
        <div class="chat-item ${active}" data-conversation-id="${c.id}" onclick="ChatApp.openConversation(${c.id})">
            <div class="chat-avatar">${escHtmlChat(c.display_initials)}</div>
            <div class="chat-info">
                <div class="chat-name">${escHtmlChat(c.display_name)}${c.product ? ' · ' + escHtmlChat(c.product.name) : ''}</div>
                <div class="chat-preview">${escHtmlChat(c.last_message_preview || 'Say hello 👋')}</div>
            </div>
            <div class="chat-time">${escHtmlChat(c.last_message_at || '')}</div>
            ${unread}
        </div>`;
    }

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
        const unread = c.unread_count > 0 ? `<span class="chat-unread-badge">${c.unread_count}</span>` : '';
        const assignBtn = !c.agent_id ? `<button type="button" class="chat-assign-btn" onclick="event.stopPropagation(); ChatApp.assignToMe(${c.id})">Assign to me</button>` : '';
        return `
        <div class="chat-item ${active}" data-conversation-id="${c.id}" onclick="ChatApp.openConversation(${c.id})">
            <div class="chat-avatar">${escHtmlChat(c.display_initials)}</div>
            <div class="chat-info">
                <div class="chat-name">${escHtmlChat(c.display_name)}${c.product ? ' · ' + escHtmlChat(c.product.name) : ''}</div>
                <div class="chat-preview">${escHtmlChat(c.last_message_preview || 'New conversation')}</div>
            </div>
            <div class="chat-time">${escHtmlChat(c.last_message_at || '')}</div>
            ${unread}
            ${assignBtn}
        </div>`;
    }

    async function assignToMe(conversationId) {
        const data = await chatApi(`/faculty/chat/conversations/${conversationId}/assign`, 'POST');
        if (data.success) {
            await loadConversationList();
            openConversation(conversationId);
        } else {
            alert(data.message || 'Could not assign — someone else may have claimed it.');
            loadConversationList();
        }
    }

    // ── OPEN A CONVERSATION ─────────────────────────────────────────────────
    async function openConversation(id) {
        currentConversationId = id;
        pendingFiles = [];
        renderPendingAttachments();

        document.querySelectorAll('.chat-item').forEach(el => {
            el.classList.toggle('active', Number(el.dataset.conversationId) === id);
        });

        const win = document.getElementById('chatWindow');
        if (win) win.style.display = 'flex';

        unsubscribeConversation();

        const data = await chatApi(`/chat/conversations/${id}`);
        if (!data.success) return;

        renderChatHeader(data.conversation);
        renderMessages(data.messages, true);
        markRead(id);
        subscribeConversation(id);
    }

    function renderChatHeader(c) {
        const nameEl = document.getElementById('chatWinName');
        const avatarEl = document.getElementById('chatWinAvatar');
        const statusEl = document.getElementById('chatWinStatus');
        const closeBtnWrap = document.getElementById('chatCloseBtnWrap');

        if (nameEl) nameEl.textContent = c.display_name + (c.product ? ` — ${c.product.name}` : '');
        if (avatarEl) avatarEl.textContent = c.display_initials;
        if (statusEl) {
            statusEl.innerHTML = c.status === 'closed'
                ? '<span class="chat-status-dot offline"></span> Closed'
                : '<span class="chat-status-dot offline" id="chatPeerStatusDot"></span> <span id="chatPeerStatusText">Offline</span>';
        }

        if (closeBtnWrap) closeBtnWrap.style.display = c.status === 'open' ? 'inline-flex' : 'none';

        const inputBar = document.getElementById('chatInputBar');
        if (inputBar) inputBar.style.display = c.status === 'open' ? 'flex' : 'none';

        const closedNotice = document.getElementById('chatClosedNotice');
        if (closedNotice) closedNotice.style.display = c.status === 'closed' ? 'block' : 'none';
    }

    function renderMessages(messages, replace = false) {
        const container = document.getElementById('chatMessages');
        if (!container) return;
        if (replace) container.innerHTML = '';
        messages.forEach(m => appendMessage(m, false));
        container.scrollTop = container.scrollHeight;
    }

    function appendMessage(m, scroll = true) {
        const container = document.getElementById('chatMessages');
        if (!container) return;
        if (container.querySelector(`[data-message-id="${m.id}"]`)) return; // dedupe

        const mine = m.sender_id === window.currentUserId && m.sender_type === (isFaculty ? 'agent' : 'customer');
        const isSystem = m.sender_type === 'system';

        if (isSystem) {
            container.insertAdjacentHTML('beforeend', `
                <div class="msg-system" data-message-id="${m.id}">${escHtmlChat(m.body)}</div>
            `);
        } else {
            const attachmentsHtml = (m.attachments || []).map(renderAttachmentHtml).join('');
            container.insertAdjacentHTML('beforeend', `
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
            `);
        }

        if (scroll) container.scrollTop = container.scrollHeight;
    }

    function renderAttachmentHtml(a) {
        if (a.kind === 'image') {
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
        const body = input.value.trim();
        if (!body && pendingFiles.length === 0) return;

        const fd = new FormData();
        if (body) fd.append('body', body);
        pendingFiles.forEach(f => fd.append('files[]', f));

        input.value = '';
        pendingFiles = [];
        renderPendingAttachments();

        const data = await chatApi(`/chat/conversations/${currentConversationId}/messages`, 'POST', fd, true);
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
        const data = await chatApi(`/chat/conversations/${currentConversationId}/close`, 'POST');
        if (data.success) loadConversationList();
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
            .listen('.conversation.assigned', () => loadConversationList())
            .listen('.conversation.closed', () => renderChatHeader({ ...conversationsCache[id], status: 'closed' }))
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
        if (!zone) return;
        ['dragover', 'dragenter'].forEach(evt => zone.addEventListener(evt, e => {
            e.preventDefault();
            zone.classList.add('chat-drag-over');
        }));
        ['dragleave', 'drop'].forEach(evt => zone.addEventListener(evt, e => {
            e.preventDefault();
            zone.classList.remove('chat-drag-over');
        }));
        zone.addEventListener('drop', e => {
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
        if (!input) return;
        input.value += emoji;
        input.focus();
    }

    // ── SEARCH (faculty) ───────────────────────────────────────────────────
    async function searchConversations(q) {
        if (!isFaculty) return;
        const data = await chatApi(`/faculty/chat/search?q=${encodeURIComponent(q)}`);
        if (!data.success) return;
        const unassigned = data.conversations.filter(c => !c.agent_id);
        const mine = data.conversations.filter(c => c.agent_id === window.currentUserId);
        renderFacultyLists(unassigned, mine);
    }

    // ── PRODUCT-LINKED CHAT ─────────────────────────────────────────────────
    async function startProductChat(productId) {
        const data = await chatApi(`/chat/start/product/${productId}`, 'POST');
        if (data.success) {
            const chatTab = document.querySelector('.nav-item[data-tab="chat"]');
            if (chatTab) chatTab.click();
            await loadConversationList();
            openConversation(data.conversation.id);
        }
    }

    // ── INIT ────────────────────────────────────────────────────────────────
    function initChat() {
        loadConversationList();

        const sendBtn = document.getElementById('chatSendBtn');
        const input = document.getElementById('chatInput');
        if (sendBtn) sendBtn.addEventListener('click', sendMessage);
        if (input) {
            input.addEventListener('keydown', e => {
                if (e.key === 'Enter' && !e.shiftKey) { e.preventDefault(); sendMessage(); }
            });
            input.addEventListener('input', whisperTyping);
        }

        const fileInput = document.getElementById('chatFileInput');
        const attachBtn = document.getElementById('chatAttachBtn');
        if (attachBtn && fileInput) attachBtn.addEventListener('click', () => fileInput.click());
        if (fileInput) fileInput.addEventListener('change', () => handleFileSelection(fileInput.files));

        const emojiBtn = document.getElementById('chatEmojiBtn');
        if (emojiBtn) emojiBtn.addEventListener('click', toggleEmojiPicker);

        const closeBtn = document.getElementById('chatCloseConvBtn');
        if (closeBtn) closeBtn.addEventListener('click', closeConversation);

        const searchInput = document.getElementById('chatSearchInput');
        if (searchInput) {
            let t;
            searchInput.addEventListener('input', () => {
                clearTimeout(t);
                t = setTimeout(() => searchConversations(searchInput.value.trim()), 300);
            });
        }

        setupDropZone();

        document.addEventListener('click', (e) => {
            const panel = document.getElementById('chatEmojiPanel');
            const btn = document.getElementById('chatEmojiBtn');
            if (panel && panel.style.display === 'block' && !panel.contains(e.target) && e.target !== btn) {
                panel.style.display = 'none';
            }
        });

        if (window.Echo && isFaculty) {
            window.Echo.private('faculty-chat').listen('.conversation.started', () => loadConversationList());
        }
    }

    document.addEventListener('DOMContentLoaded', initChat);

    window.ChatApp = {
        openConversation, assignToMe, removePendingFile, insertEmoji, startProductChat,
    };
})();