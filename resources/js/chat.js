/**
 * chat.js
 * Shared by user (customer) and faculty (agent) dashboards.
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
    let replyTarget = null;

    let mediaRecorder = null;
    let recordedChunks = [];
    let recordingStream = null;
    let recordingStartTime = null;
    let recordingTimerInterval = null;
    let recordingCancelled = false;
    let activeAudioEl = null;
    let listLoadGen = 0;

    // ── DEBOUNCE: collapse bursts of list-refresh triggers into one call ──
    // Sending a message can trigger a list reload from 3 separate places
    // almost simultaneously: the sendMessage() success handler, the
    // 'message.sent' websocket echo (sender is subscribed to their own
    // conversation channel), and the personal 'conversation.updated'
    // broadcast. Without debouncing that's 3 full /chat/conversations (or
    // /faculty/chat/queue) requests for a single message. refreshList()
    // waits a short moment and only fires the real network call once,
    // no matter how many callers asked for a refresh in that window.
    let listRefreshTimer = null;
    const LIST_REFRESH_DEBOUNCE_MS = 150;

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

    function setButtonLoading(btn, loading) {
        if (!btn) return;
        const text = btn.querySelector('.chat-btn-text');
        const spinner = btn.querySelector('.chat-btn-spinner');
        btn.disabled = loading;
        btn.classList.toggle('is-loading', loading);
        if (text) text.style.visibility = loading ? 'hidden' : 'visible';
        if (spinner) spinner.style.display = loading ? 'inline-block' : 'none';
    }

    // ── FIX: Yellow avatar for admin, normal for others ─────────────────
    // preferProduct=true → a product conversation always shows the PRODUCT
    // image (or a product glyph) in the avatar slot, even when an admin has
    // taken the conversation over. The customer sidebar passes true: in the
    // Products group the useful identifier is the product, not who's replying.
    function avatarHtml(c, preferProduct) {
        if (c.product && preferProduct) {
            return productAvatarHtml(c.product);
        }
        // Admin-controlled conversation → yellow "A" avatar
        if (c.admin_controlled) {
            return `<div class="chat-avatar admin-avatar">A</div>`;
        }
        if (c.product && c.product.image_url) {
            return `<div class="chat-avatar chat-avatar-img"><img src="${c.product.image_url}" alt="${escHtmlChat(c.product.name)}"></div>`;
        }
        return `<div class="chat-avatar">${escHtmlChat(c.display_initials)}</div>`;
    }

    // Product avatar with a graceful fallback: uploaded images render as a
    // photo thumbnail; tech packs / PDFs (image_url === null) get a glyph so
    // the row still reads as a product rather than a person.
    function productAvatarHtml(product) {
        if (product.image_url) {
            return `<div class="chat-avatar chat-avatar-img chat-avatar-product"><img src="${product.image_url}" alt="${escHtmlChat(product.name)}" loading="lazy"></div>`;
        }
        return `<div class="chat-avatar chat-avatar-product chat-avatar-noimg" title="${escHtmlChat(product.name)}">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><path d="M12 20h9"/><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"/></svg>
        </div>`;
    }

    function formatDuration(seconds) {
        seconds = Math.max(0, Math.round(seconds || 0));
        const m = Math.floor(seconds / 60);
        const s = String(seconds % 60).padStart(2, '0');
        return `${m}:${s}`;
    }

    function updateChatTabBadge(count) {
        const badgeId = isFaculty ? 'facultyChatBadge' : 'userChatBadge';
        const badge = document.getElementById(badgeId);
        // The sidebar "Inbox" heading mirrors the same number.
        const inbox = document.getElementById('chatInboxCount');
        if (inbox) {
            inbox.textContent = count > 99 ? '99+' : String(count);
            inbox.style.display = count > 0 ? 'inline-flex' : 'none';
        }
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
    const thisGen = ++listLoadGen;
    const url = isFaculty ? '/faculty/chat/queue' : '/chat/conversations';
    const data = await chatApi(url);
    if (!data.success) return;
    if (thisGen !== listLoadGen) return;   // ← stale response, ignore

        if (isFaculty) {
            renderFacultyLists(data.unassigned, data.mine);
            const badgeCount = [...data.unassigned, ...data.mine].filter(c => c.unread_count > 0).length;
            updateChatTabBadge(badgeCount);
        } else {
            renderCustomerList(data.conversations);
            // Muted conversations still show their own unread pill in the list
            // but they don't bump the tab badge.
            const badgeCount = data.conversations.filter(c => c.unread_count > 0 && !isMuted(c.id)).length;
            updateChatTabBadge(badgeCount);

            if (data.conversations.length === 0) {
                const started = await chatApi('/chat/start', 'POST');
                if (started.success) {
                    conversationsCache[started.conversation.id] = started.conversation;
                    renderCustomerList([started.conversation]);
                    openConversation(started.conversation.id, false);   // mobile: stay on the list
                }
            } else if (!currentConversationId) {
                // Prefer a conversation the user hasn't archived away.
                const first = data.conversations.find(c => !isArchived(c.id)) || data.conversations[0];
                // `false` = don't take over the mobile view. Desktop still
                // auto-selects exactly as before (master/detail); mobile stays
                // on the conversation list until the user taps a row.
                openConversation(first.id, false);
            }
        }
    }

    // refreshList() is the DEBOUNCED entry point. Every place that used to
    // call loadConversationList() directly in response to a websocket
    // event or a message send now calls this instead. Multiple calls
    // within LIST_REFRESH_DEBOUNCE_MS collapse into a single real request.
    function refreshList() {
        clearTimeout(listRefreshTimer);
        listRefreshTimer = setTimeout(loadConversationList, LIST_REFRESH_DEBOUNCE_MS);
    }

    // ── CUSTOMER LIST ──────────────────────────────────────────────────────
    function renderCustomerList(conversations) {
        const list = document.getElementById('chatList');
        if (!list) return;

        conversations.forEach(c => conversationsCache[c.id] = c);

        if (conversations.length === 0) {
            list.innerHTML = '<div class="chat-empty-hint">No conversations yet.</div>';
            return;
        }

        const general = conversations.filter(c => !c.product && !isArchived(c.id));
        const productChats = conversations.filter(c => c.product && !isArchived(c.id));
        const archived = conversations.filter(c => isArchived(c.id));

        let html = '';
        if (general.length) {
            html += `<div class="chat-queue-label">Support</div>`;
            html += general.map(customerListItemHtml).join('');
        }
        if (productChats.length) {
            html += `<div class="chat-queue-label">Products</div>`;
            html += productChats.map(customerListItemHtml).join('');
        }
        if (archived.length) {
            html += `<div class="chat-queue-label">Archived</div>`;
            html += archived.map(customerListItemHtml).join('');
        }
        list.innerHTML = html;

        // Re-apply the active filter after a refresh so search doesn't reset.
        const filterInput = document.getElementById('chatListFilter');
        if (filterInput && filterInput.value.trim()) filterConversationList(filterInput.value);
    }

   function customerListItemHtml(c) {
    const active = c.id === currentConversationId ? 'active' : '';
    const unread = (c.unread_count > 0 && c.id !== currentConversationId) ? `<span class="chat-unread-badge">${c.unread_count}</span>` : '';
    // Closed conversations are marked with a small padlock on the meta column
    // (see the reference design) instead of a red "Closed" word tag.
    const closedTag = c.status === 'closed'
        ? `<span class="chat-lock" title="Conversation closed"><svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg></span>`
        : '';
    const title = c.product ? c.product.name : c.display_name;
    // The product number is its own chip so it stays readable next to the
    // message preview; support chats get a neutral dash chip in the same slot
    // so every row lines up on the same baseline.
    const idChip = c.product
        ? `<span class="chat-item-chip">#${c.product.id}</span>`
        : `<span class="chat-item-chip is-muted">—</span>`;
    const preview = c.last_message_preview || 'Say hello 👋';

    // FIX: Add data-admin-controlled for CSS targeting
    const adminAttr = c.admin_controlled ? 'data-admin-controlled="true"' : '';
    const productAttr = c.product ? 'data-product="true"' : '';

    // Per-device preference indicator (see the conversation-menu block below).
    const mutedIcon = isMuted(c.id)
        ? `<span class="chat-item-flag" title="Muted"><svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M13.73 21a2 2 0 0 1-3.46 0"/><path d="M18.63 13A17.89 17.89 0 0 1 18 8"/><path d="M6.26 6.26A5.86 5.86 0 0 0 6 8c0 7-3 9-3 9h14"/><path d="M18 8a6 6 0 0 0-9.33-5"/><line x1="1" y1="1" x2="23" y2="23"/></svg></span>`
        : '';

    return `
    <div class="chat-item ${active}" data-conversation-id="${c.id}" ${adminAttr} ${productAttr} onclick="ChatApp.openConversation(${c.id})">
        ${avatarHtml(c, true)}
        <div class="chat-info">
            <div class="chat-name-row">
                <span class="chat-name">${escHtmlChat(title)}</span>
                ${mutedIcon}
            </div>
            <div class="chat-preview-row">
                ${idChip}
                <span class="chat-preview">${escHtmlChat(preview)}</span>
            </div>
        </div>
        <div class="chat-item-meta">
            <div class="chat-time">${escHtmlChat(c.last_message_at || '')}</div>
            ${unread}
            ${closedTag}
        </div>
        <button type="button" class="chat-item-delete" style="display:none !important;" title="Delete conversation" onclick="event.stopPropagation(); ChatApp.deleteFromList(${c.id})">
            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><line x1="10" y1="11" x2="10" y2="17"/><line x1="14" y1="11" x2="14" y2="17"/></svg>
        </button>
    </div>`;
}

    // ── FACULTY LISTS ──────────────────────────────────────────────────────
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
    const unread = (c.unread_count > 0 && c.id !== currentConversationId) ? `<span class="chat-unread-badge">${c.unread_count}</span>` : '';
    const closedTag = c.status === 'closed' ? '<span class="chat-closed-tag">Closed</span>' : '';
    
    const isAdminControlled = !!c.admin_controlled;
    const assignBtn = (!c.agent_id && !isAdminControlled)
        ? `<button type="button" class="chat-assign-btn" data-conv-id="${c.id}" onclick="event.stopPropagation(); ChatApp.assignToMe(${c.id}, this)">
             <span class="chat-btn-text">Assign to me</span>
             <span class="chat-btn-spinner" style="display:none;"></span>
           </button>`
        : '';
    
    const title = c.product ? c.product.name : c.display_name;
    const preview = c.product
        ? `#${c.product.id} · ${c.last_message_preview || 'New conversation'}`
        : (c.last_message_preview || 'New conversation');
    
    // FIX: Add data-admin-controlled for CSS targeting
    const adminAttr = c.admin_controlled ? 'data-admin-controlled="true"' : '';
    
    return `
    <div class="chat-item ${active}" data-conversation-id="${c.id}" ${adminAttr} onclick="ChatApp.openConversation(${c.id})">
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
            refreshList();
        }
    }

    // ── MOBILE (WhatsApp-style) LIST ↔ CHAT VIEW SWITCH ─────────────────────
    // Presentation only. This writes data-mobile-view="list|chat" on the
    // .chat-layout root; every layout rule that reads it lives inside
    // chat.css's `@media (max-width: 860px)` block, so desktop rendering and
    // behaviour are completely unaffected. No conversation state, websocket
    // subscription or request is created or torn down here.
    const MOBILE_CHAT_BREAKPOINT = 860;

    function chatLayoutEl() {
        return document.querySelector('#chat-panel .chat-layout')
            || document.querySelector('.chat-layout');
    }

    function isMobileChatViewport() {
        return window.matchMedia(`(max-width: ${MOBILE_CHAT_BREAKPOINT}px)`).matches;
    }

    function setMobileChatView(view) {
        const layout = chatLayoutEl();
        if (!layout || layout.dataset.mobileView === view) return;
        layout.dataset.mobileView = view;

        // The pane was display:none while the list was showing, so #chatMessages
        // had no scroll height to work with — re-pin it to the newest message.
        if (view === 'chat' && isMobileChatViewport()) {
            requestAnimationFrame(() => {
                const c = document.getElementById('chatMessages');
                if (c) c.scrollTop = c.scrollHeight;
            });
        }
    }

    // Mobile header back arrow. Deliberately does NOT call leaveChatTab() /
    // unsubscribeConversation(): the conversation stays open and live in the
    // background exactly like WhatsApp, so unread counts and incoming messages
    // keep working while the list is showing.
    function backToList() {
        setMobileChatView('list');
    }

    // ── OPEN A CONVERSATION ─────────────────────────────────────────────────
   // `mobileFollow` is presentation-only and defaults to true: a tap on a
   // conversation row (or any explicit "open this chat" action) slides the
   // mobile chat pane in. The two automatic call sites in
   // loadConversationList() pass false so that, on mobile, landing on the
   // Chat tab shows the conversation list — desktop auto-selection is
   // completely unchanged either way.
   async function openConversation(id, mobileFollow = true) {
    unsubscribeConversation();          // ← leave OLD convo first
    currentConversationId = id;
    pendingFiles = [];
    renderPendingAttachments();
    cancelReply();
    stopRecording(false);
    oldestMessageId = null;
    hasMoreOlder = true;
    isLoadingOlder = false;

    document.querySelectorAll('.chat-item').forEach(el => {
        el.classList.toggle('active', Number(el.dataset.conversationId) === id);
    });

    toggleEmptyState(false);
    if (mobileFollow) setMobileChatView('chat');   // mobile: slide the chat pane in

        const data = await chatApi(`/chat/conversations/${id}?limit=10`);
        if (!data.success) return;

        renderChatHeader(data.conversation);
        renderMessages(data.messages, true);

        hasMoreOlder = data.has_more;
        if (data.messages.length) oldestMessageId = data.messages[0].id;

        await markRead(id);
        refreshList();
        subscribeConversation(id);
    }

    function toggleEmptyState(show) {
        const empty = document.getElementById('chatEmptyState');
        const headerWrap = document.getElementById('chatWinHeaderWrap');
        const messages = document.getElementById('chatMessages');
        if (empty) empty.style.display = show ? 'flex' : 'none';
        if (headerWrap) headerWrap.style.display = show ? 'none' : 'flex';
        if (messages) messages.style.display = show ? 'none' : 'flex';
        // Mobile: nothing is open any more (left the tab, closed or deleted the
        // conversation) → fall back to the conversation list. Only the `true`
        // branch is mirrored, because toggleEmptyState(false) also runs from
        // renderChatHeader() on live conversation updates and must not yank the
        // user into the chat pane while they are browsing the list.
        if (show) setMobileChatView('list');
    }

    // ── FIX: Header shows "Admin" with yellow avatar for admin-controlled ──
    function renderChatHeader(c) {
        toggleEmptyState(false);

        // Keep the cache authoritative for the open conversation so the kebab
        // menu and the order-details drawer always read fresh values.
        if (c && c.id) conversationsCache[c.id] = Object.assign({}, conversationsCache[c.id] || {}, c);

        const nameEl = document.getElementById('chatWinName');
        const subtitleEl = document.getElementById('chatWinSubtitle');
        const avatarEl = document.getElementById('chatWinAvatar');
        const statusEl = document.getElementById('chatWinStatus');
        const closeBtn = document.getElementById('chatCloseConvBtn');
        const reopenBtn = document.getElementById('chatReopenBtn');
        const deleteBtn = document.getElementById('chatDeleteConvBtn');

        if (nameEl) nameEl.textContent = c.display_name;

        // ── FIX: Yellow avatar for admin, product image, or initials ──
        if (avatarEl) {
            if (c.admin_controlled) {
                avatarEl.innerHTML = '';
                avatarEl.textContent = 'A';
                avatarEl.className = 'chat-avatar admin-avatar';
            } else if (c.product && c.product.image_url) {
                avatarEl.innerHTML = `<img src="${c.product.image_url}" alt="" style="width:100%;height:100%;object-fit:cover;border-radius:50%;">`;
                avatarEl.className = 'chat-avatar chat-avatar-img';
            } else {
                avatarEl.innerHTML = '';
                avatarEl.textContent = c.display_initials;
                avatarEl.className = 'chat-avatar';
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
        
       const isAdminControlled = !!c.admin_controlled;
const awaitingAgent = !!c.awaiting_agent;

// Faculty can type only when the conversation is open, isn't waiting on an
// agent, AND an admin hasn't taken it over. Customers keep typing normally
// either way (they're just switched from talking to faculty to talking to admin).
const canType = isFaculty
    ? (isOpen && !awaitingAgent && !isAdminControlled)
    : isOpen;

        if (statusEl) statusEl.style.display = isOpen ? 'flex' : 'none';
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
        const micBtn = document.getElementById('chatMicBtn');
        [chatInput, sendBtn, attachBtn, emojiBtn, micBtn].forEach(el => { if (el) el.disabled = !canType; });
        
        // ── FIX: Different placeholder for admin chat vs waiting ──
       if (chatInput) {
    if (isAdminControlled && isFaculty) {
        chatInput.placeholder = 'An admin has taken over this conversation…';
    } else if (canType) {
        chatInput.placeholder = 'Type a message…';
    } else {
        chatInput.placeholder = 'Waiting for an agent to join…';
    }
}

        if (!canType) cancelReply();

        // Kebab menu reflects this conversation (labels, availability, flags).
        toggleKebabMenu(false);
        syncKebabMenu();
    }

    function renderMessages(messages, replace = false) {
        const container = document.getElementById('chatMessages');
        if (!container) return;
        if (replace) container.innerHTML = '';
        messages.forEach(m => appendMessage(m, false));
        bindVoicePlayers(container);
        bindImageReveal(container);
        container.dataset.pinned = '1';
        container.scrollTop = container.scrollHeight;
    }

    // ── REPLY-TO-MESSAGE ─────────────────────────────────────────────────
    function setReplyTarget(messageId) {
        const bubbleEl = document.querySelector(`#chatMessages [data-message-id="${messageId}"]`);
        if (!bubbleEl) return;
        if (bubbleEl.classList.contains('mine')) return;

        const senderName = bubbleEl.dataset.senderName || (bubbleEl.classList.contains('mine') ? 'You' : 'Them');
        const voiceEl = bubbleEl.querySelector('.msg-voice');
        const isVoice = !!voiceEl;
        const voiceDuration = voiceEl ? Number(voiceEl.dataset.duration) : null;
        const bodyEl = bubbleEl.querySelector('.msg-bubble');
        const preview = isVoice ? null : (bodyEl ? bodyEl.textContent.trim() : '📎 Attachment');

        replyTarget = { id: Number(messageId), senderName, preview, isVoice, voiceDuration };
        renderReplyPreview();

        const input = document.getElementById('chatInput');
        if (input && !input.disabled) input.focus();
    }

    function renderReplyPreview() {
        const wrap = document.getElementById('chatReplyPreview');
        const senderEl = document.getElementById('chatReplyPreviewSender');
        const textEl = document.getElementById('chatReplyPreviewText');
        if (!wrap) return;

        if (!replyTarget) { wrap.style.display = 'none'; return; }

        wrap.style.display = 'flex';
        if (senderEl) senderEl.textContent = replyTarget.senderName;
        if (textEl) {
            textEl.innerHTML = replyTarget.isVoice
                ? `🎤 Voice message · ${formatDuration(replyTarget.voiceDuration || 0)}`
                : escHtmlChat(replyTarget.preview || '');
        }
    }

    function cancelReply() {
        replyTarget = null;
        renderReplyPreview();
    }

    function scrollToMessage(id) {
        const el = document.querySelector(`#chatMessages [data-message-id="${id}"]`);
        if (!el) return;
        el.scrollIntoView({ behavior: 'smooth', block: 'center' });
        el.classList.add('msg-highlight');
        setTimeout(() => el.classList.remove('msg-highlight'), 1600);
    }

    // ── MESSAGE RENDERING ────────────────────────────────────────────────
    function buildMessageEl(m) {
        if (document.querySelector(`#chatMessages [data-message-id="${m.id}"]`)) return null;

        const mine = m.sender_id === window.currentUserId && m.sender_type === (isFaculty ? 'agent' : 'user');
        const isSystem = m.sender_type === 'system';
        const temp = document.createElement('div');

        if (isSystem) {
            temp.innerHTML = `<div class="msg-system" data-message-id="${m.id}">${escHtmlChat(m.body)}</div>`;
            return temp.firstElementChild;
        }

        const voiceAttachment = (m.attachments || []).find(a => a.kind === 'voice');
        const nonVoiceAttachments = (m.attachments || []).filter(a => a.kind !== 'voice');
        const attachmentsHtml = nonVoiceAttachments.map(renderAttachmentHtml).join('');
        const voiceHtml = voiceAttachment ? renderVoiceHtml(voiceAttachment) : '';

        const replyHtml = m.reply_to ? `
            <div class="msg-reply-quote" onclick="ChatApp.scrollToMessage(${m.reply_to.id})">
                <div class="msg-reply-quote-bar"></div>
                <div class="msg-reply-quote-body">
                    <div class="msg-reply-quote-sender">${escHtmlChat(m.reply_to.sender_name)}</div>
                    <div class="msg-reply-quote-text">${
                        m.reply_to.is_voice
                            ? `🎤 Voice message · ${formatDuration(m.reply_to.voice_duration || 0)}`
                            : escHtmlChat(m.reply_to.body_preview || '')
                    }</div>
                </div>
            </div>` : '';

        const senderNameForData = mine ? 'You' : (m.sender_display_name || m.sender_initials || '');
        const replyActionHtml = !mine ? `
                    <div class="msg-hover-actions">
                        <button type="button" title="Reply" onclick="ChatApp.setReplyTarget(${m.id})">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="9 17 4 12 9 7"/><path d="M20 18v-2a4 4 0 0 0-4-4H4"/></svg>
                        </button>
                    </div>` : '';

        // ── FIX: Yellow avatar for admin messages ──
        const isAdminSender = m.sender_type === 'admin';
        const avatarClass = isAdminSender ? 'chat-avatar admin-avatar' : 'chat-avatar';
        const avatarStyle = 'width:26px;height:26px;font-size:9px;flex-shrink:0;';

        temp.innerHTML = `
            <div class="msg ${mine ? 'mine' : ''}" data-message-id="${m.id}" data-sender-id="${m.sender_id}" data-sender-name="${escHtmlChat(senderNameForData)}" data-sender-type="${m.sender_type}">
                ${!mine ? `<div class="${avatarClass}" style="${avatarStyle}">${escHtmlChat(m.sender_initials)}</div>` : ''}
                <div class="msg-swipe-wrap">
                    ${replyActionHtml}
                    ${replyHtml}
                    ${voiceHtml}
                    ${m.body ? `<div class="msg-bubble">${escHtmlChat(m.body)}</div>` : ''}
                    ${attachmentsHtml}
                    <div class="msg-time" style="${mine ? 'text-align:right;' : ''}">
                        ${escHtmlChat(m.created_at)}
                        ${mine ? `<span class="msg-read-tick" data-tick-for="${m.id}">✓</span>` : ''}
                    </div>
                </div>
            </div>
        `;

        const el = temp.firstElementChild;
        if (!mine) bindSwipeToReply(el);
        return el;
    }

    function renderVoiceHtml(attachment) {
        const src = attachment.stream_url || attachment.url || '';
        return `
        <div class="msg-voice" data-duration="${attachment.duration_seconds || 0}" data-src="${escHtmlChat(src)}">
            <button type="button" class="msg-voice-play">
                <svg class="icon-play" width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><polygon points="5 3 19 12 5 21 5 3"/></svg>
                <svg class="icon-pause" width="14" height="14" viewBox="0 0 24 24" fill="currentColor" style="display:none;"><rect x="6" y="4" width="4" height="16"/><rect x="14" y="4" width="4" height="16"/></svg>
            </button>
            <div class="msg-voice-body">
                <div class="msg-voice-track"><div class="msg-voice-progress"></div></div>
                <div class="msg-voice-time">${formatDuration(attachment.duration_seconds)}</div>
            </div>
        </div>`;
    }

    function appendMessage(m, scroll = true) {
        const container = document.getElementById('chatMessages');
        if (!container) return;
        const el = buildMessageEl(m);
        if (!el) return;
        // `.msg-enter` drives the slide+fade keyframe; it is stripped once the
        // animation ends so re-renders and scrolling stay cheap. Only live
        // arrivals animate — a bulk history render is painted at rest.
        if (scroll) {
            el.classList.add('msg-enter');
            el.addEventListener('animationend', () => el.classList.remove('msg-enter'), { once: true });
        }
        container.appendChild(el);
        bindVoicePlayers(container);
        bindImageReveal(el);
        if (scroll) smoothScrollToBottom(container);
    }

    // Images fade+scale in once decoded so the bubble never "pops" mid-scroll.
    function bindImageReveal(scope) {
        if (!scope) return;
        scope.querySelectorAll('.msg-attachment-image img').forEach(img => {
            if (img.dataset.revealBound) return;
            img.dataset.revealBound = '1';
            const reveal = () => {
                img.classList.add('is-loaded');
                const container = document.getElementById('chatMessages');
                // A late-decoding image changes the scroll height — keep the
                // newest message in view if we were already pinned to the end.
                if (container && container.dataset.pinned === '1') container.scrollTop = container.scrollHeight;
            };
            if (img.complete && img.naturalWidth) reveal();
            else {
                img.addEventListener('load', reveal, { once: true });
                img.addEventListener('error', () => img.classList.add('is-loaded'), { once: true });
            }
        });
    }

    function smoothScrollToBottom(container) {
        if (!container) return;
        container.dataset.pinned = '1';
        try {
            container.scrollTo({ top: container.scrollHeight, behavior: 'smooth' });
        } catch (e) {
            container.scrollTop = container.scrollHeight;
        }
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
        bindVoicePlayers(container);
        bindImageReveal(container);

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
            // Track whether the user is sitting at the bottom; late-loading
            // images only auto-scroll when they are.
            const atBottom = container.scrollHeight - container.scrollTop - container.clientHeight < 40;
            container.dataset.pinned = atBottom ? '1' : '0';
        });
    }

    function renderAttachmentHtml(a) {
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

    // ── VOICE PLAYBACK ────────────────────────────────────────────────────
    function bindVoicePlayers(container) {
        if (!container) return;
        container.querySelectorAll('.msg-voice').forEach(voiceEl => {
            if (voiceEl.dataset.bound) return;
            voiceEl.dataset.bound = '1';

            const src = voiceEl.dataset.src;
            const audio = new Audio(src);
            audio.preload = 'metadata';

            const playBtn = voiceEl.querySelector('.msg-voice-play');
            const iconPlay = voiceEl.querySelector('.icon-play');
            const iconPause = voiceEl.querySelector('.icon-pause');
            const track = voiceEl.querySelector('.msg-voice-track');
            const progress = voiceEl.querySelector('.msg-voice-progress');
            const timeEl = voiceEl.querySelector('.msg-voice-time');
            const totalDuration = Number(voiceEl.dataset.duration) || 0;

            const setPlayingUI = (playing) => {
                if (iconPlay) iconPlay.style.display = playing ? 'none' : 'block';
                if (iconPause) iconPause.style.display = playing ? 'block' : 'none';
            };

            audio.addEventListener('error', () => {
                console.error('Audio load error for:', src, audio.error);
                if (timeEl) timeEl.textContent = 'Load error';
                setPlayingUI(false);
                if (activeAudioEl === audio) activeAudioEl = null;
            });

            playBtn.addEventListener('click', () => {
                if (activeAudioEl && activeAudioEl !== audio) {
                    activeAudioEl.pause();
                }

                if (audio.paused) {
                    const playPromise = audio.play();
                    if (playPromise !== undefined) {
                        playPromise
                            .then(() => {
                                activeAudioEl = audio;
                                setPlayingUI(true);
                            })
                            .catch(err => {
                                console.error('Play failed:', err);
                                setPlayingUI(false);
                            });
                    } else {
                        activeAudioEl = audio;
                        setPlayingUI(true);
                    }
                } else {
                    audio.pause();
                }
            });

            audio.addEventListener('timeupdate', () => {
                const dur = audio.duration || totalDuration || 1;
                if (progress) progress.style.width = `${(audio.currentTime / dur) * 100}%`;
                if (timeEl) timeEl.textContent = formatDuration(audio.currentTime);
            });

            audio.addEventListener('ended', () => {
                setPlayingUI(false);
                if (progress) progress.style.width = '0%';
                if (timeEl) timeEl.textContent = formatDuration(totalDuration);
                if (activeAudioEl === audio) activeAudioEl = null;
            });

            audio.addEventListener('pause', () => {
                setPlayingUI(false);
                if (activeAudioEl === audio) activeAudioEl = null;
            });

            if (track) {
                track.addEventListener('click', (e) => {
                    const rect = track.getBoundingClientRect();
                    const ratio = (e.clientX - rect.left) / rect.width;
                    const dur = audio.duration || totalDuration;
                    if (dur) audio.currentTime = ratio * dur;
                });
            }
        });
    }

    // ── SEND MESSAGE ──────────────────────────────────────────────────────
    async function sendMessage() {
        if (!currentConversationId) return;
        const input = document.getElementById('chatInput');
        if (input && input.disabled) return;
        const body = input.value.trim();
        if (!body && pendingFiles.length === 0) return;

        const fd = new FormData();
        if (body) fd.append('body', body);
        pendingFiles.forEach(f => fd.append('files[]', f));
        if (replyTarget) fd.append('reply_to_id', replyTarget.id);

        input.value = '';
        pendingFiles = [];
        renderPendingAttachments();
        cancelReply();

        const sendBtn = document.getElementById('chatSendBtn');
        if (sendBtn) { sendBtn.disabled = true; sendBtn.classList.add('is-sending'); }

        const data = await chatApi(`/chat/conversations/${currentConversationId}/messages`, 'POST', fd, true);

        if (sendBtn) { sendBtn.disabled = false; sendBtn.classList.remove('is-sending'); }

        if (data.success) {
            appendMessage(data.message);
            // Was loadConversationList() — now debounced so this doesn't
            // stack with the message.sent / conversation.updated echoes
            // that arrive over the websocket a moment later for this
            // same message.
            refreshList();
        } else {
            alert(data.message || 'Could not send message.');
        }
    }

    // ── VOICE RECORDING ──────────────────────────────────────────────────
    async function startRecording() {
        if (mediaRecorder || !currentConversationId) return;

        if (!navigator.mediaDevices || !window.MediaRecorder) {
            alert('Voice messages are not supported in this browser.');
            return;
        }

        try {
            recordingStream = await navigator.mediaDevices.getUserMedia({ audio: true });
        } catch (err) {
            alert('Microphone access is required to record a voice message.');
            return;
        }

        recordedChunks = [];
        recordingCancelled = false;

        try {
            mediaRecorder = new MediaRecorder(recordingStream);
        } catch (err) {
            alert('Could not start recording on this device.');
            recordingStream.getTracks().forEach(t => t.stop());
            recordingStream = null;
            return;
        }

        mediaRecorder.ondataavailable = (e) => { if (e.data.size > 0) recordedChunks.push(e.data); };
        mediaRecorder.onstop = handleRecordingStop;
        mediaRecorder.start();

        recordingStartTime = Date.now();
        showRecordingBar(true);
        recordingTimerInterval = setInterval(updateRecordingTimer, 200);

        document.getElementById('chatMicBtn')?.classList.add('recording');
    }

    function updateRecordingTimer() {
        const secs = Math.floor((Date.now() - recordingStartTime) / 1000);
        const el = document.getElementById('chatRecordingTime');
        if (el) el.textContent = formatDuration(secs);
        if (secs >= 600) stopRecording(true);
    }

    function stopRecording(send = true) {
        if (!mediaRecorder) return;
        recordingCancelled = !send;
        try { mediaRecorder.stop(); } catch (e) { }
        clearInterval(recordingTimerInterval);
        recordingStream?.getTracks().forEach(t => t.stop());
        showRecordingBar(false);
        document.getElementById('chatMicBtn')?.classList.remove('recording');
    }

    async function handleRecordingStop() {
        const durationSecs = Math.round((Date.now() - recordingStartTime) / 1000);
        const chunks = recordedChunks;
        const wasCancelled = recordingCancelled;
        mediaRecorder = null;
        recordingStream = null;
        recordedChunks = [];

        if (wasCancelled || durationSecs < 1 || chunks.length === 0) return;

        const blob = new Blob(chunks, { type: 'audio/webm' });
        const file = new File([blob], `voice-${Date.now()}.webm`, { type: 'audio/webm' });
        await sendVoiceMessage(file, durationSecs);
    }

    function showRecordingBar(show) {
        const bar = document.getElementById('chatRecordingBar');
        const inputBar = document.getElementById('chatInputBar');
        if (bar) bar.style.display = show ? 'flex' : 'none';
        if (inputBar) inputBar.style.display = show ? 'none' : 'flex';
        if (show) {
            const t = document.getElementById('chatRecordingTime');
            if (t) t.textContent = '0:00';
            const hint = document.getElementById('chatRecordingHint');
            if (hint) hint.textContent = ('ontouchstart' in window) ? 'Slide left to cancel' : 'Recording…';
        }
    }

    async function sendVoiceMessage(file, durationSecs) {
        if (!currentConversationId) return;
        const fd = new FormData();
        fd.append('files[]', file);
        fd.append('voice_duration', durationSecs);
        if (replyTarget) fd.append('reply_to_id', replyTarget.id);

        const data = await chatApi(`/chat/conversations/${currentConversationId}/messages`, 'POST', fd, true);
        cancelReply();
        if (data.success) {
            appendMessage(data.message);
            refreshList();
        } else {
            alert(data.message || 'Could not send voice message.');
        }
    }

    // ── SWIPE-TO-REPLY ────────────────────────────────────────────────────
    function bindSwipeToReply(msgEl) {
        if (!('ontouchstart' in window)) return;
        const wrap = msgEl.querySelector('.msg-swipe-wrap');
        if (!wrap) return;

        let startX = null;
        let startY = null;
        let swiping = false;
        const THRESHOLD = 60;

        wrap.addEventListener('touchstart', (e) => {
            startX = e.touches[0].clientX;
            startY = e.touches[0].clientY;
            swiping = false;
        }, { passive: true });

        wrap.addEventListener('touchmove', (e) => {
            if (startX === null) return;
            const dx = e.touches[0].clientX - startX;
            const dy = Math.abs(e.touches[0].clientY - startY);
            if (!swiping && Math.abs(dx) > 10 && Math.abs(dx) > dy) swiping = true;
            if (swiping && dx > 0 && dx < 120) {
                wrap.style.transform = `translateX(${dx}px)`;
                wrap.style.opacity = String(1 - dx / 300);
            }
        }, { passive: true });

        wrap.addEventListener('touchend', (e) => {
            const dx = (e.changedTouches[0]?.clientX ?? 0) - (startX ?? 0);
            wrap.style.transform = '';
            wrap.style.opacity = '';
            const wasSwiping = swiping;
            startX = null;
            startY = null;
            swiping = false;
            if (wasSwiping && dx > THRESHOLD) {
                const id = msgEl.dataset.messageId;
                setReplyTarget(id);
            }
        });
    }

    // ── HOLD-TO-RECORD ────────────────────────────────────────────────────
    function bindHoldToRecord() {
        const micBtn = document.getElementById('chatMicBtn');
        if (!micBtn || micBtn.dataset.holdBound || !('ontouchstart' in window)) return;
        micBtn.dataset.holdBound = '1';

        let startX = null;
        let cancelled = false;
        const CANCEL_THRESHOLD = 80;

        micBtn.addEventListener('touchstart', (e) => {
            if (micBtn.disabled) return;
            e.preventDefault();
            startX = e.touches[0].clientX;
            cancelled = false;
            startRecording();
        }, { passive: false });

        micBtn.addEventListener('touchmove', (e) => {
            if (!mediaRecorder || startX === null) return;
            const dx = e.touches[0].clientX - startX;
            const hint = document.getElementById('chatRecordingHint');
            if (dx < -CANCEL_THRESHOLD && !cancelled) {
                cancelled = true;
                if (hint) hint.textContent = 'Release to cancel';
            } else if (dx >= -CANCEL_THRESHOLD && cancelled) {
                cancelled = false;
                if (hint) hint.textContent = 'Slide left to cancel';
            }
        }, { passive: true });

        micBtn.addEventListener('touchend', () => {
            startX = null;
            if (mediaRecorder) stopRecording(!cancelled);
        });
    }

   function markRead(id) {
    return chatApi(`/chat/conversations/${id}/read`, 'POST');
}

    async function closeConversation() {
        if (!currentConversationId) return;
        if (!confirm('Close this conversation? This cannot be undone.')) return;

        const url = isFaculty
            ? `/faculty/chat/conversations/${currentConversationId}/close`
            : `/chat/conversations/${currentConversationId}/close`;
        const data = await chatApi(url, 'POST');

        if (data.success) refreshList();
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
            refreshList();
        } else {
            alert(data.message || 'Could not delete conversation.');
        }
    }

    function deleteConversation(btnEl) {
        const id = btnEl?.dataset?.convId || currentConversationId;
        if (!id) return;
        deleteFromList(id);
    }

    /* ══════════════════════════════════════════════════════════════════════
       CONVERSATION MENU (3-dot kebab)
       ─────────────────────────────────────────────────────────────────────
       "View order details", "Mark as closed" and "Delete conversation" use
       the existing endpoints. "Mute notifications" and "Archive
       conversation" are per-device preferences — the schema has no columns
       for them — so they persist in localStorage and only affect this
       browser's UI (muted = no toast/badge bump, archived = collapsed to the
       bottom of the list under an "Archived" group).
       ══════════════════════════════════════════════════════════════════════ */
    const CHAT_PREF_KEY = 'purl.chat.prefs.v1';

    function chatPrefs() {
        try {
            return JSON.parse(localStorage.getItem(CHAT_PREF_KEY) || '{}') || {};
        } catch (e) { return {}; }
    }

    function saveChatPrefs(prefs) {
        try { localStorage.setItem(CHAT_PREF_KEY, JSON.stringify(prefs)); } catch (e) { /* storage full/blocked */ }
    }

    function convPref(id, key) {
        const p = chatPrefs();
        return !!(p[String(id)] && p[String(id)][key]);
    }

    function setConvPref(id, key, value) {
        const p = chatPrefs();
        const k = String(id);
        p[k] = p[k] || {};
        p[k][key] = !!value;
        if (!p[k].muted && !p[k].archived) delete p[k];
        saveChatPrefs(p);
    }

    function isMuted(id)    { return convPref(id, 'muted'); }
    function isArchived(id) { return convPref(id, 'archived'); }

    function toggleKebabMenu(force) {
        const menu = document.getElementById('chatKebabMenu');
        const btn  = document.getElementById('chatKebabBtn');
        if (!menu) return;
        const show = typeof force === 'boolean' ? force : menu.style.display !== 'block';
        menu.style.display = show ? 'block' : 'none';
        menu.classList.toggle('is-open', show);
        if (btn) btn.setAttribute('aria-expanded', show ? 'true' : 'false');
        if (show) syncKebabMenu();
    }

    // Keep the menu labels/availability in step with the current conversation.
    function syncKebabMenu() {
        const c = conversationsCache[currentConversationId] || null;
        const muted    = currentConversationId ? isMuted(currentConversationId) : false;
        const archived = currentConversationId ? isArchived(currentConversationId) : false;

        const muteLabel = document.getElementById('chatMenuMuteLabel');
        if (muteLabel) muteLabel.textContent = muted ? 'Unmute notifications' : 'Mute notifications';
        const archLabel = document.getElementById('chatMenuArchiveLabel');
        if (archLabel) archLabel.textContent = archived ? 'Unarchive conversation' : 'Archive conversation';

        const muteItem = document.getElementById('chatMenuMute');
        if (muteItem) muteItem.classList.toggle('is-on', muted);
        const archItem = document.getElementById('chatMenuArchive');
        if (archItem) archItem.classList.toggle('is-on', archived);

        // Closing only makes sense while the conversation is still open.
        const closeItem = document.getElementById('chatMenuClose');
        if (closeItem) closeItem.style.display = (c && c.status === 'closed') ? 'none' : 'flex';

        const orderItem = document.getElementById('chatMenuOrder');
        if (orderItem) orderItem.style.display = (c && c.product) ? 'flex' : 'none';

        // Reflect state next to the header title too.
        const mFlag = document.getElementById('chatMutedFlag');
        if (mFlag) mFlag.style.display = muted ? 'inline-flex' : 'none';
        const aFlag = document.getElementById('chatArchivedFlag');
        if (aFlag) aFlag.style.display = archived ? 'inline-flex' : 'none';
    }

    function toggleMute() {
        if (!currentConversationId) return;
        const next = !isMuted(currentConversationId);
        setConvPref(currentConversationId, 'muted', next);
        syncKebabMenu();
        toggleKebabMenu(false);
        chatToast(next ? 'Notifications muted for this conversation' : 'Notifications unmuted');
    }

    function toggleArchive() {
        if (!currentConversationId) return;
        const next = !isArchived(currentConversationId);
        setConvPref(currentConversationId, 'archived', next);
        syncKebabMenu();
        toggleKebabMenu(false);
        chatToast(next ? 'Conversation archived' : 'Conversation restored');
        loadConversationList();
    }

    function markAsClosed() {
        toggleKebabMenu(false);
        closeConversation();
    }

    function deleteCurrentConversation() {
        toggleKebabMenu(false);
        if (!currentConversationId) return;
        deleteFromList(currentConversationId);
    }

    // Lightweight toast — reuses the dashboard's showToast when it is loaded
    // (products-panel.js), otherwise renders its own.
    function chatToast(msg) {
        if (typeof window.showToast === 'function') { window.showToast(msg); return; }
        let el = document.getElementById('chatToast');
        if (!el) {
            el = document.createElement('div');
            el.id = 'chatToast';
            el.className = 'chat-toast';
            document.body.appendChild(el);
        }
        el.textContent = msg;
        el.classList.add('is-visible');
        clearTimeout(el._t);
        el._t = setTimeout(() => el.classList.remove('is-visible'), 2600);
    }

    // ── ORDER DETAILS ───────────────────────────────────────────────────────
    function viewOrderDetails() {
        toggleKebabMenu(false);
        const c = conversationsCache[currentConversationId];
        const overlay = document.getElementById('chatOrderDetails');
        const body = document.getElementById('chatOdBody');
        const title = document.getElementById('chatOdTitle');
        if (!overlay || !body) return;

        if (!c || !c.product) {
            if (title) title.textContent = 'General support';
            body.innerHTML = '<div class="chat-od-empty">This conversation isn’t linked to a specific order.</div>';
        } else {
            const p = c.product;
            if (title) title.textContent = p.name || 'Order';
            const thumb = p.image_url
                ? `<img src="${p.image_url}" alt="${escHtmlChat(p.name)}">`
                : `<svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="#a78bfa" stroke-width="1.5"><path d="M12 20h9"/><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"/></svg>`;

            const rows = [
                ['Order number', '#' + escHtmlChat(p.id)],
                ['Current status', escHtmlChat(p.status_label || '—')],
                ['Conversation', c.status === 'closed' ? 'Closed' : 'Open'],
            ];
            if (c.customer_email) rows.push(['Customer', escHtmlChat(c.customer_email)]);

            body.innerHTML = `
                <div class="chat-od-product">
                    <div class="chat-od-thumb">${thumb}</div>
                    <div class="chat-od-pinfo">
                        <div class="chat-od-pname">${escHtmlChat(p.name)}</div>
                        <div class="chat-od-pmeta">Order #${escHtmlChat(p.id)}</div>
                    </div>
                </div>
                <div class="chat-od-rows">
                    ${rows.map(r => `<div class="chat-od-row"><span>${r[0]}</span><strong>${r[1]}</strong></div>`).join('')}
                </div>
                <button type="button" class="chat-od-track" onclick="ChatApp.trackFromChat(${p.id})">
                    Track this order
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
                </button>`;
        }

        overlay.style.display = 'flex';
        requestAnimationFrame(() => overlay.classList.add('is-open'));
    }

    function closeOrderDetails() {
        const overlay = document.getElementById('chatOrderDetails');
        if (!overlay) return;
        overlay.classList.remove('is-open');
        setTimeout(() => { overlay.style.display = 'none'; }, 180);
    }

    // Hands off to the shared tracking modal (public/js/tracking.js) when the
    // dashboard has it loaded; otherwise just closes the drawer.
    function trackFromChat(productId) {
        closeOrderDetails();
        if (typeof window.viewTracking === 'function') {
            window.viewTracking(productId, 'production');
        } else {
            chatToast('Open the Production tab to track this order.');
        }
    }

    // ── LIST FILTER (client-side, customer + faculty) ────────────────────────
    function filterConversationList(q) {
        const needle = String(q || '').trim().toLowerCase();
        document.querySelectorAll('.chat-list .chat-item, .chat-queue .chat-item').forEach(item => {
            const name = (item.querySelector('.chat-name')?.textContent || '').toLowerCase();
            const prev = (item.querySelector('.chat-preview')?.textContent || '').toLowerCase();
            item.style.display = (!needle || name.includes(needle) || prev.includes(needle)) ? '' : 'none';
        });
        // Hide group labels whose whole group got filtered out.
        document.querySelectorAll('.chat-list .chat-queue-label').forEach(label => {
            let n = label.nextElementSibling, any = false;
            while (n && !n.classList.contains('chat-queue-label')) {
                if (n.classList.contains('chat-item') && n.style.display !== 'none') { any = true; break; }
                n = n.nextElementSibling;
            }
            label.style.display = (!needle || any) ? '' : 'none';
        });
    }

    // ── REALTIME ────────────────────────────────────────────────────────────
    function subscribeConversation(id) {
        if (!window.Echo) return;

        window.Echo.private(`conversation.${id}`)
            .listen('.message.sent', (e) => {
                appendMessage(e);
                if (e.sender_id !== window.currentUserId) markRead(id);
                // Was loadConversationList() directly — now debounced.
                // This listener fires for the sender too (they're
                // subscribed to their own conversation channel), so
                // without debouncing this stacked with the direct call
                // already made in sendMessage()'s success handler.
                refreshList();
                hidePeerTyping();
            })
            .listen('.conversation.assigned', () => {
                refreshList();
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
                refreshList();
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
        stopRecording(false);
        cancelReply();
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
        el.innerHTML = `<span class="chat-typing-name">${escHtmlChat(name)} is typing</span>` +
            `<span class="chat-typing-dots"><i></i><i></i><i></i></span>`;
        el.style.display = 'flex';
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
            const data = await chatApi(`/faculty/chat/start/product/${productId}`, 'POST');
            if (data.success) {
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

        const micBtn = document.getElementById('chatMicBtn');
        if (micBtn && !micBtn.dataset.bound) {
            micBtn.dataset.bound = '1';
            micBtn.addEventListener('click', () => {
                if (micBtn.disabled) return;
                if ('ontouchstart' in window) return;
                if (mediaRecorder) stopRecording(true);
                else startRecording();
            });
        }
        bindHoldToRecord();

        const recCancelBtn = document.getElementById('chatRecordingCancelBtn');
        if (recCancelBtn && !recCancelBtn.dataset.bound) {
            recCancelBtn.dataset.bound = '1';
            recCancelBtn.addEventListener('click', () => stopRecording(false));
        }

        const recSendBtn = document.getElementById('chatRecordingSendBtn');
        if (recSendBtn && !recSendBtn.dataset.bound) {
            recSendBtn.dataset.bound = '1';
            recSendBtn.addEventListener('click', () => stopRecording(true));
        }

        const replyCloseBtn = document.getElementById('chatReplyPreviewClose');
        if (replyCloseBtn && !replyCloseBtn.dataset.bound) {
            replyCloseBtn.dataset.bound = '1';
            replyCloseBtn.addEventListener('click', cancelReply);
        }

        // ── Conversation kebab menu ──
        const kebabBtn = document.getElementById('chatKebabBtn');
        if (kebabBtn && !kebabBtn.dataset.bound) {
            kebabBtn.dataset.bound = '1';
            kebabBtn.addEventListener('click', (e) => { e.stopPropagation(); toggleKebabMenu(); });
        }

        const odClose = document.getElementById('chatOdClose');
        if (odClose && !odClose.dataset.bound) {
            odClose.dataset.bound = '1';
            odClose.addEventListener('click', closeOrderDetails);
        }
        const odOverlay = document.getElementById('chatOrderDetails');
        if (odOverlay && !odOverlay.dataset.bound) {
            odOverlay.dataset.bound = '1';
            odOverlay.addEventListener('click', (e) => { if (e.target === odOverlay) closeOrderDetails(); });
        }

        const listFilter = document.getElementById('chatListFilter');
        if (listFilter && !listFilter.dataset.bound) {
            listFilter.dataset.bound = '1';
            listFilter.addEventListener('input', () => filterConversationList(listFilter.value));
        }

        setupDropZone();
        bindMessagesScroll();

        if (!window._chatDocClickBound) {
            window._chatDocClickBound = true;
            document.addEventListener('click', (e) => {
                const panel = document.getElementById('chatEmojiPanel');
                const btn = document.getElementById('chatEmojiBtn');
                if (panel && panel.style.display === 'block' && !panel.contains(e.target) && e.target !== btn) {
                    panel.style.display = 'none';
                }
                // Dismiss the kebab menu on any outside click.
                const menu = document.getElementById('chatKebabMenu');
                const kebab = document.getElementById('chatKebabBtn');
                if (menu && menu.style.display === 'block' && !menu.contains(e.target) && !(kebab && kebab.contains(e.target))) {
                    toggleKebabMenu(false);
                }
            });
            document.addEventListener('keydown', (e) => {
                if (e.key !== 'Escape') return;
                toggleKebabMenu(false);
                const od = document.getElementById('chatOrderDetails');
                if (od && od.style.display === 'flex') closeOrderDetails();
            });
        }

        if (window.Echo && isFaculty && !facultyChatChannelInitialized) {
            facultyChatChannelInitialized = true;
            window.Echo.private('faculty-chat').listen('.conversation.started', () => refreshList());
        }

        initPersonalChannel();
    }

    function initPersonalChannel() {
        if (!window.Echo || !window.currentUserId || personalChannelInitialized) return;
        personalChannelInitialized = true;
        window.Echo.private(`user-conversations.${window.currentUserId}`)
            .listen('.conversation.updated', () => {
                // Was loadConversationList() directly — this fires for
                // BOTH participants on every message send (pingParticipants
                // broadcasts ConversationUpdated to the customer and the
                // agent), and it lands right around the same time as the
                // 'message.sent' echo above. Debounced so they merge.
                refreshList();
            });
    }

    function initChatFrame() {
        bindChatControls();
        setMobileChatView('list');   // mobile always lands on the inbox list
        loadConversationList();
    }

    document.addEventListener('turbo:frame-load', (e) => {
        if (e.target.id !== 'chat-panel') return;
        initChatFrame();
    });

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
        openConversation, assignToMe, removePendingFile, insertEmoji, startProductChat, facultyStartProductChat,
        refreshList, reopenConversation, deleteFromList, leaveChatTab,
        setReplyTarget, cancelReply, scrollToMessage,
        // conversation menu
        toggleKebabMenu, viewOrderDetails, closeOrderDetails, trackFromChat,
        toggleMute, toggleArchive, markAsClosed, deleteCurrentConversation,
        filterConversationList,
        // mobile list ↔ chat view switch (no-op on desktop)
        backToList,
    };
})();