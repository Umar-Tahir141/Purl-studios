/**
 * admin-chats.js
 * Super Admin full-control chat oversight panel.
 */
(function () {
    let currentConversationId = null;
    let facultyCache = [];
    let searchDebounce = null;

    // ── DEBOUNCE: same pattern as chat.js's refreshList(). This panel has
    // no websocket listeners piling on top of loadList() the way the
    // customer/faculty chat.js does, but sendMessage() and
    // sendVoiceMessage() both call it right after a POST completes — this
    // keeps that consistent with the rest of the codebase and protects
    // against a future feature (e.g. adding a websocket listener here)
    // silently re-introducing the multi-call problem chat.js had.
    let listRefreshTimer = null;
    const LIST_REFRESH_DEBOUNCE_MS = 150;

    // ── Current admin id (read from meta tag as fallback, or from frame) ──
    function currentAdminId() {
        // Try frame first (most reliable when frame is loaded)
        const frame = document.getElementById('chats-panel');
        if (frame?.dataset?.adminId) {
            return Number(frame.dataset.adminId);
        }
        // Fallback to window variable if set by blade
        if (window.currentUserId) {
            return Number(window.currentUserId);
        }
        return 0;
    }


    // ── Voice + attachment state (mirrors faculty/user chat.js) ─────────
    let mediaRecorder = null;
    let recordedChunks = [];
    let recordingStream = null;
    let recordingStartTime = null;
    let recordingTimerInterval = null;
    let recordingCancelled = false;
    let pendingFiles = [];
    let activeAudioEl = null;
    let replyTarget = null;

    const EMOJIS = ['😀','😂','😍','👍','🙏','🎉','🔥','❤️','👀','✅','❌','⏳','📌','💡','🚀','😅','😢','😡','🤔','👏','🙌','💯','✨','📎','📷','📄','🤝','👌','😊','🙂'];

    function csrfToken() {
        return document.querySelector('meta[name="csrf-token"]')?.content ?? '';
    }

    async function api(url, method = 'GET', body = null, isFormData = false) {
        const opts = { method, headers: { 'X-CSRF-TOKEN': csrfToken(), Accept: 'application/json' } };
        if (body) {
            if (isFormData) { opts.body = body; }
            else { opts.headers['Content-Type'] = 'application/json'; opts.body = JSON.stringify(body); }
        }
        const res = await fetch(url, opts);
        return res.json();
    }

    function escHtml(str) {
        return String(str ?? '').replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
    }

    function formatDuration(seconds) {
        seconds = Math.max(0, Math.round(seconds || 0));
        const m = Math.floor(seconds / 60);
        const s = String(seconds % 60).padStart(2, '0');
        return `${m}:${s}`;
    }

    // ── AVATAR HELPER (product image support) ─────────────────────────────
    function avatarHtml(c) {
        if (c.product && c.product.image_url) {
            return `<div class="chat-avatar chat-avatar-img"><img src="${c.product.image_url}" alt="${escHtml(c.product.name)}"></div>`;
        }
        return `<div class="chat-avatar">${escHtml(c.customer_initials)}</div>`;
    }

    // ── CONVERSATION LIST ─────────────────────────────────────────────────
    async function loadList() {
        const status = document.getElementById('acStatusFilter')?.value || '';
        const facultyId = document.getElementById('acFacultyFilter')?.value || '';
        const q = document.getElementById('acSearchInput')?.value.trim() || '';

        const params = new URLSearchParams();
        if (status) params.set('status', status);
        if (facultyId) params.set('faculty_id', facultyId);
        if (q) params.set('q', q);

        const data = await api(`/admin/chats/list?${params.toString()}`);
        if (!data.success) return;
        renderList(data.conversations);

        // The badge counts conversations with UNREAD messages, not open ones.
        // Counting open conversations meant it never cleared: reading a chat
        // does not close it, so the number sat there permanently.
        const badge = document.getElementById('adminChatBadge');
        if (badge) {
            const unreadConvos = data.conversations.filter(c => (c.unread_count || 0) > 0).length;
            badge.textContent = unreadConvos > 99 ? '99+' : String(unreadConvos);
            badge.style.display = unreadConvos > 0 ? 'inline-flex' : 'none';
        }
    }

    // Debounced entry point — use this instead of loadList() anywhere a
    // refresh is triggered by an action rather than by the user directly
    // opening/filtering the list. See note above LIST_REFRESH_DEBOUNCE_MS.
    function refreshList() {
        clearTimeout(listRefreshTimer);
        listRefreshTimer = setTimeout(loadList, LIST_REFRESH_DEBOUNCE_MS);
    }

    function renderList(conversations) {
        const list = document.getElementById('acConversationList');
        if (!list) return;
        if (!conversations.length) {
            list.innerHTML = '<div class="ac-empty-hint">No conversations match these filters.</div>';
            return;
        }
        list.innerHTML = conversations.map(itemHtml).join('');
    }

    async function deleteConversation(id) {
    if (!confirm('Permanently delete this conversation? This cannot be undone.')) return;

    const data = await api(`/admin/chats/conversations/${id}`, 'DELETE');

    if (data.success) {
        if (currentConversationId === id) {
            currentConversationId = null;
            document.getElementById('acEmptyState').style.display = 'flex';
            document.getElementById('acWinHeader').style.display = 'none';
            document.getElementById('acMessages').style.display = 'none';
            document.getElementById('acInputBar').style.display = 'none';
            setMobileChatView('list');  // mobile: nothing open → back to list
        }
        refreshList();
    } else {
        alert(data.message || 'Could not delete this conversation.');
    }
}

    function itemHtml(c) {
    const active = c.id === currentConversationId ? 'active' : '';
    const closedTag = c.status === 'closed' ? '<span class="chat-closed-tag">Closed</span>' : '';
    const awaitingTag = c.awaiting_agent ? '<span class="ac-awaiting-tag">Unassigned</span>' : '';
    const disabledTag = c.agent_chat_disabled ? '<span class="ac-disabled-tag">Agent Disabled</span>' : '';
    const productLine = c.product ? `#${c.product.id} · ${escHtml(c.product.name)}` : 'General support';
    return `
    <div class="ac-conv-item ${active}" data-id="${c.id}" onclick="AdminChat.open(${c.id})">
        ${avatarHtml(c)}
        <div class="ac-conv-info">
            <div class="ac-conv-name-row">
                <span class="ac-conv-name">${escHtml(c.customer_name)}</span>
                ${closedTag}${awaitingTag}${disabledTag}
            </div>
            <div class="ac-conv-sub">${productLine}</div>
            <div class="ac-conv-preview">${escHtml(c.last_message_preview)}</div>
            <div class="ac-conv-meta-row">
                <span>Agent: ${c.agent_name ? escHtml(c.agent_name) : '—'}</span>
                <span>${escHtml(c.last_message_at || '')}</span>
            </div>
        </div>
        <button type="button" class="ac-conv-delete-btn" title="Delete conversation"
                onclick="event.stopPropagation(); AdminChat.deleteConversation(${c.id})">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <polyline points="3 6 5 6 21 6"/>
                <path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/>
                <path d="M10 11v6"/><path d="M14 11v6"/>
                <path d="M9 6V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"/>
            </svg>
        </button>
    </div>`;
}

    // ── MOBILE (WhatsApp-style) LIST ↔ CHAT VIEW SWITCH ─────────────────────
    // Same pattern as chat.js, kept in this file so the admin panel keeps its
    // own separate implementation. Presentation only: it writes
    // data-mobile-view="list|chat" on .ac-layout and every rule that reads it
    // lives inside chats.css's `@media (max-width: 900px)` block, so desktop is
    // untouched. No conversation state or request is created/torn down here.
    const MOBILE_CHAT_BREAKPOINT = 900;

    function acLayoutEl() {
        return document.querySelector('#chats-panel .ac-layout')
            || document.querySelector('.ac-layout');
    }

    function isMobileChatViewport() {
        return window.matchMedia(`(max-width: ${MOBILE_CHAT_BREAKPOINT}px)`).matches;
    }

    function setMobileChatView(view) {
        const layout = acLayoutEl();
        if (!layout || layout.dataset.mobileView === view) return;
        layout.dataset.mobileView = view;

        if (view === 'chat' && isMobileChatViewport()) {
            requestAnimationFrame(() => {
                const c = document.getElementById('acMessages');
                if (c) c.scrollTop = c.scrollHeight;
            });
        }
    }

    // Mobile header back arrow — flips the view only, the conversation stays
    // open so live updates and moderation state are unaffected.
    function backToList() {
        setMobileChatView('list');
    }

    // ── OPEN CONVERSATION ───────────────────────────────────────────────
    async function open(id) {
        currentConversationId = id;
        pendingFiles = [];
        renderPendingAttachments();
        cancelReply();
        stopRecording(false);

        document.querySelectorAll('.ac-conv-item').forEach(el => el.classList.toggle('active', Number(el.dataset.id) === id));

        document.getElementById('acEmptyState').style.display = 'none';
        document.getElementById('acWinHeader').style.display = 'flex';
        document.getElementById('acMessages').style.display = 'flex';
        document.getElementById('acInputBar').style.display = 'flex';
        setMobileChatView('chat');      // mobile: slide the chat pane in

        const data = await api(`/admin/chats/conversations/${id}`);
        if (!data.success) return;

        renderHeader(data.conversation);
        renderMessages(data.messages);

        // Subscribe AFTER the history is painted, so a message arriving
        // mid-load cannot be wiped by renderMessages().
        subscribeConversation(id);

        // Viewing a conversation clears its unread state, which is what makes
        // the sidebar badge go down. refreshList() re-reads the counts.
        await api(`/admin/chats/conversations/${id}/read`, 'POST');
        refreshList();
    }

    function renderHeader(c) {
        const avatarEl = document.getElementById('acWinAvatar');
        const nameEl = document.getElementById('acWinName');
        const subtitleEl = document.getElementById('acWinSubtitle');
        const transferSelect = document.getElementById('acTransferSelect');
        const transferBtn = document.getElementById('acTransferBtn');
        const cutBtn = document.getElementById('acCutBtn');

        if (nameEl) nameEl.textContent = c.customer_name;

        if (avatarEl) {
            if (c.product && c.product.image_url) {
                avatarEl.innerHTML = `<img src="${c.product.image_url}" alt="" style="width:100%;height:100%;object-fit:cover;border-radius:50%;">`;
            } else {
                avatarEl.textContent = c.customer_initials;
            }
        }

        // ── Ownership state ──
        const adminId = currentAdminId();
        const controllerId = Number(c.admin_controller_id || 0);
        const isControlled = !!c.is_admin_controlled;
        const iAmController = isControlled && controllerId === adminId && adminId !== 0;
        const controlledByOther = isControlled && controllerId !== adminId && controllerId !== 0;

        console.log('renderHeader debug:', {
            adminId, controllerId, isControlled, iAmController, controlledByOther,
            status: c.status, is_admin_controlled: c.is_admin_controlled,
            admin_controller_id: c.admin_controller_id
        });

        if (subtitleEl) {
            const parts = [c.customer_email];
            if (c.product) parts.push(`${c.product.name} · #${c.product.id}`);
            if (iAmController) parts.push('You are handling this');
            else if (controlledByOther) parts.push(`Handled by ${c.admin_controller_name || 'another admin'}`);
            else parts.push(c.agent_name ? `Assigned to ${c.agent_name}` : 'Unassigned');
            subtitleEl.textContent = parts.join(' — ');
        }

        // ── Cut / Reopen / Transfer button logic ──
        if (cutBtn) {
            if (c.status === 'closed') {
                cutBtn.textContent = '↻ Reopen';
                cutBtn.className = 'ac-btn ac-btn--primary';
                cutBtn.style.display = 'inline-flex';
                cutBtn.disabled = false;
                cutBtn.title = 'Reopen this conversation';
            } else if (iAmController) {
                cutBtn.textContent = 'Cut';
                cutBtn.className = 'ac-btn ac-btn--cut';
                cutBtn.style.display = 'inline-flex';
                cutBtn.disabled = false;
                cutBtn.title = 'Close this conversation';
            } else if (controlledByOther) {
                cutBtn.textContent = 'Cut';
                cutBtn.className = 'ac-btn ac-btn--cut';
                cutBtn.style.display = 'inline-flex';
                cutBtn.disabled = true;
                cutBtn.title = `Being handled by ${c.admin_controller_name || 'another admin'}`;
            } else {
                // Not controlled yet — show Cut to take over
                cutBtn.textContent = 'Cut';
                cutBtn.className = 'ac-btn ac-btn--cut';
                cutBtn.style.display = 'inline-flex';
                cutBtn.disabled = false;
                cutBtn.title = 'Take over this conversation';
            }
        }

        // Transfer shows for any open conversation, regardless of who — if
        // anyone — currently has it cut.
        const showTransfer = c.status === 'open';
        if (transferSelect) transferSelect.style.display = showTransfer ? '' : 'none';
        if (transferBtn) transferBtn.style.display = showTransfer ? '' : 'none';

        if (transferSelect && showTransfer) {
            transferSelect.innerHTML = '<option value="">Transfer to…</option>' +
                facultyCache.filter(f => !f.chat_disabled).map(f =>
                    `<option value="${f.id}" ${f.id === c.agent_id ? 'selected disabled' : ''}>${escHtml(f.name)}</option>`
                ).join('');
        }

        // ── Composer: enabled when I control it AND convo is open ──
        const canType = iAmController && c.status === 'open';
        setComposerEnabled(canType);
    }

    // ── COMPOSER LOCK ──
    function setComposerEnabled(enabled) {
        const input = document.getElementById('acInput');
        const sendBtn = document.getElementById('acSendBtn');
        const micBtn = document.getElementById('acMicBtn');
        const attachBtn = document.getElementById('acAttachBtn');
        const emojiBtn = document.getElementById('acEmojiBtn');

        [input, sendBtn, micBtn, attachBtn, emojiBtn].forEach(el => { if (el) el.disabled = !enabled; });
        if (input) input.placeholder = enabled ? 'Reply as PurlStudios Support…' : 'Click "Cut" to take over and reply…';
    }

    // ── REPLY-TO-MESSAGE ────────────────────────────────────────────────
    function setReplyTarget(messageId) {
        const bubbleEl = document.querySelector(`#acMessages [data-message-id="${messageId}"]`);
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

        const input = document.getElementById('acInput');
        if (input && !input.disabled) input.focus();
    }

    function renderReplyPreview() {
        const wrap = document.getElementById('acReplyPreview');
        const senderEl = document.getElementById('acReplyPreviewSender');
        const textEl = document.getElementById('acReplyPreviewText');
        if (!wrap) return;

        if (!replyTarget) { wrap.style.display = 'none'; return; }

        wrap.style.display = 'flex';
        if (senderEl) senderEl.textContent = replyTarget.senderName;
        if (textEl) {
            textEl.innerHTML = replyTarget.isVoice
                ? `🎤 Voice message · ${formatDuration(replyTarget.voiceDuration || 0)}`
                : escHtml(replyTarget.preview || '');
        }
    }

    function cancelReply() {
        replyTarget = null;
        renderReplyPreview();
    }

    function scrollToMessage(id) {
        const el = document.querySelector(`#acMessages [data-message-id="${id}"]`);
        if (!el) return;
        el.scrollIntoView({ behavior: 'smooth', block: 'center' });
        el.classList.add('msg-highlight');
        setTimeout(() => el.classList.remove('msg-highlight'), 1600);
    }

    // ── MESSAGE RENDERING (with attachments, voice, reply support) ──────
    function renderMessages(messages) {
        const container = document.getElementById('acMessages');
        if (!container) return;
        container.innerHTML = messages.map(m => buildMessageHtml(m)).join('');
        bindVoicePlayers(container);
        container.scrollTop = container.scrollHeight;
    }

    function buildMessageHtml(m) {
        if (m.sender_type === 'system') {
            return `<div class="msg-system" data-message-id="${m.id}">${escHtml(m.body)}</div>`;
        }

        const mine = m.sender_type === 'admin';
        const isStaff = m.sender_type === 'agent' || m.sender_type === 'admin';
        const senderNameForData = mine ? 'You' : (m.sender_display_name || m.sender_initials || '');

        const voiceAttachment = (m.attachments || []).find(a => a.kind === 'voice');
        const nonVoiceAttachments = (m.attachments || []).filter(a => a.kind !== 'voice');
        const attachmentsHtml = nonVoiceAttachments.map(renderAttachmentHtml).join('');
        const voiceHtml = voiceAttachment ? renderVoiceHtml(voiceAttachment) : '';

        const replyHtml = m.reply_to ? `
            <div class="msg-reply-quote" onclick="AdminChat.scrollToMessage(${m.reply_to.id})">
                <div class="msg-reply-quote-bar"></div>
                <div class="msg-reply-quote-body">
                    <div class="msg-reply-quote-sender">${escHtml(m.reply_to.sender_name)}</div>
                    <div class="msg-reply-quote-text">${m.reply_to.is_voice ? `🎤 Voice message · ${formatDuration(m.reply_to.voice_duration || 0)}` : escHtml(m.reply_to.body_preview || '')}</div>
                </div>
            </div>` : '';

        const replyActionHtml = !mine ? `
            <div class="msg-hover-actions">
                <button type="button" title="Reply" onclick="AdminChat.setReplyTarget(${m.id})">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="9 17 4 12 9 7"/><path d="M20 18v-2a4 4 0 0 0-4-4H4"/></svg>
                </button>
            </div>` : '';

        return `
        <div class="msg ${mine ? 'mine' : ''}" data-message-id="${m.id}" data-sender-id="${m.sender_id}" data-sender-name="${escHtml(senderNameForData)}">
            ${!mine ? `<div class="chat-avatar" style="width:26px;height:26px;font-size:9px;flex-shrink:0;">${escHtml(m.sender_initials)}</div>` : ''}
            <div class="msg-swipe-wrap">
                ${replyActionHtml}
                ${replyHtml}
                ${voiceHtml}
                ${m.body ? `<div class="msg-bubble">${escHtml(m.body)}</div>` : ''}
                ${attachmentsHtml}
                <div class="msg-time" style="${mine ? 'text-align:right;' : ''}">
                    ${isStaff ? (mine ? 'You (Admin)' : 'Faculty') : escHtml(m.sender_display_name)} · ${escHtml(m.created_at)}
                    ${mine ? `<span class="msg-read-tick" data-tick-for="${m.id}">✓</span>` : ''}
                </div>
            </div>
        </div>`;
    }

    function renderVoiceHtml(attachment) {
        const src = attachment.stream_url || attachment.url || '';
        return `
        <div class="msg-voice" data-duration="${attachment.duration_seconds || 0}" data-src="${escHtml(src)}">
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

    function renderAttachmentHtml(a) {
        const isImage = a.kind === 'image' || (a.mime_type && a.mime_type.startsWith('image/'));
        if (isImage) {
            return `<a href="${a.url}" target="_blank" class="msg-attachment msg-attachment-image">
                <img src="${a.url}" alt="${escHtml(a.original_name)}" loading="lazy">
            </a>`;
        }
        return `<a href="${a.url}" target="_blank" class="msg-attachment msg-attachment-file">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
            <div><div class="msg-attachment-name">${escHtml(a.original_name)}</div><div class="msg-attachment-size">${escHtml(a.size_human || '')}</div></div>
        </a>`;
    }

    // ── VOICE PLAYBACK (single-audio enforcement) ───────────────────────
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
                        playPromise.then(() => {
                            activeAudioEl = audio;
                            setPlayingUI(true);
                        }).catch(err => {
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

    // ── SEND MESSAGE (text / attachments / reply) ─────────────────────────
    async function sendMessage() {
        if (!currentConversationId) return;
        const input = document.getElementById('acInput');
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

        const sendBtn = document.getElementById('acSendBtn');
        if (sendBtn) sendBtn.disabled = true;

        const data = await api(`/admin/chats/conversations/${currentConversationId}/messages`, 'POST', fd, true);

        if (sendBtn) sendBtn.disabled = false;

        if (data.success) {
            appendMessage(data.message);
            refreshList();
        } else {
            alert(data.message || 'Could not send message.');
        }
    }

    function appendMessage(m) {
        const container = document.getElementById('acMessages');
        if (!container) return;

        // ChatMessageSent is dispatched with event(), not ->toOthers(), so the
        // sender receives their own message back over the websocket. Without
        // this guard every message an admin sends would render twice.
        if (m.id && container.querySelector(`[data-message-id="${m.id}"]`)) return;

        const html = buildMessageHtml(m);
        const temp = document.createElement('div');
        temp.innerHTML = html;
        const el = temp.firstElementChild;
        if (!el) return;
        container.appendChild(el);
        bindVoicePlayers(container);
        container.scrollTop = container.scrollHeight;
    }

    // ── VOICE RECORDING ─────────────────────────────────────────────────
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

        document.getElementById('acMicBtn')?.classList.add('recording');
    }

    function updateRecordingTimer() {
        const secs = Math.floor((Date.now() - recordingStartTime) / 1000);
        const el = document.getElementById('acRecordingTime');
        if (el) el.textContent = formatDuration(secs);
        if (secs >= 600) stopRecording(true);
    }

    function stopRecording(send = true) {
        if (!mediaRecorder) return;
        recordingCancelled = !send;
        try { mediaRecorder.stop(); } catch (e) { /* already stopped */ }
        clearInterval(recordingTimerInterval);
        recordingStream?.getTracks().forEach(t => t.stop());
        showRecordingBar(false);
        document.getElementById('acMicBtn')?.classList.remove('recording');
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
        const bar = document.getElementById('acRecordingBar');
        const inputBar = document.getElementById('acInputBar');
        if (bar) bar.style.display = show ? 'flex' : 'none';
        if (inputBar) inputBar.style.display = show ? 'none' : 'flex';
        if (show) {
            const t = document.getElementById('acRecordingTime');
            if (t) t.textContent = '0:00';
            const hint = document.getElementById('acRecordingHint');
            if (hint) hint.textContent = ('ontouchstart' in window) ? 'Slide left to cancel' : 'Recording…';
        }
    }

    async function sendVoiceMessage(file, durationSecs) {
        if (!currentConversationId) return;
        const fd = new FormData();
        fd.append('files[]', file);
        fd.append('voice_duration', durationSecs);
        if (replyTarget) fd.append('reply_to_id', replyTarget.id);

        const data = await api(`/admin/chats/conversations/${currentConversationId}/messages`, 'POST', fd, true);
        cancelReply();
        if (data.success) {
            appendMessage(data.message);
            refreshList();
        } else {
            alert(data.message || 'Could not send voice message.');
        }
    }

    // ── ATTACHMENTS ───────────────────────────────────────────────────────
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
        const wrap = document.getElementById('acPendingAttachments');
        if (!wrap) return;
        if (pendingFiles.length === 0) { wrap.innerHTML = ''; wrap.style.display = 'none'; return; }
        wrap.style.display = 'flex';
        wrap.innerHTML = pendingFiles.map((f, i) => {
            const isImg = f.type.startsWith('image/');
            const preview = isImg ? `<img src="${URL.createObjectURL(f)}" alt="">` : `<span class="pending-file-icon">📄</span>`;
            return `<div class="pending-attachment">
                ${preview}
                <span class="pending-file-name">${escHtml(f.name)}</span>
                <button type="button" onclick="AdminChat.removePendingFile(${i})">✕</button>
            </div>`;
        }).join('');
    }

    function removePendingFile(i) {
        pendingFiles.splice(i, 1);
        renderPendingAttachments();
    }

    // ── EMOJI PICKER ────────────────────────────────────────────────────
    function toggleEmojiPicker() {
        const panel = document.getElementById('acEmojiPanel');
        if (!panel) return;
        if (panel.style.display === 'block') { panel.style.display = 'none'; return; }
        panel.innerHTML = EMOJIS.map(e => `<button type="button" onclick="AdminChat.insertEmoji('${e}')">${e}</button>`).join('');
        panel.style.display = 'block';
    }

    function insertEmoji(emoji) {
        const input = document.getElementById('acInput');
        if (!input || input.disabled) return;
        input.value += emoji;
        input.focus();
    }

    // ── CUT / REOPEN (close or reopen conversation) ─────────────────────
    async function cutConversation() {
        if (!currentConversationId) return;

        const cutBtn = document.getElementById('acCutBtn');
        const isReopen = cutBtn && cutBtn.textContent.includes('Reopen');

        if (isReopen) {
            // Reopen a closed conversation
            const data = await api(`/admin/chats/conversations/${currentConversationId}/reopen`, 'POST');
            if (data.success) {
                renderHeader(data.conversation);
                refreshList();
                open(currentConversationId);
            } else {
                alert(data.message || 'Could not reopen this conversation.');
            }
            return;
        }

        // Cut (close) an open conversation
        if (!confirm('Close this conversation? The faculty member will no longer be able to send or receive messages here.')) return;

        const data = await api(`/admin/chats/conversations/${currentConversationId}/cut`, 'POST');
        if (data.success) {
            renderHeader(data.conversation);
            refreshList();
            open(currentConversationId); // reload so the system message shows
        } else {
            alert(data.message || 'Could not cut this conversation.');
        }
    }

    // ── TRANSFER & FACULTY MODAL (existing logic preserved) ─────────────
    async function transfer() {
        if (!currentConversationId) return;
        const select = document.getElementById('acTransferSelect');
        const toFacultyId = select.value;
        if (!toFacultyId) { alert('Choose a faculty member to transfer to.'); return; }

        const data = await api(`/admin/chats/conversations/${currentConversationId}/transfer`, 'POST', { to_faculty_id: Number(toFacultyId) });
        if (data.success) {
            renderHeader(data.conversation);
            refreshList();
            open(currentConversationId);
        } else {
            alert(data.message || 'Could not transfer this conversation.');
        }
    }

    async function loadFacultyOptions() {
        const data = await api('/admin/chats/faculty-list');
        if (!data.success) return;
        facultyCache = data.faculty;

        const filterSelect = document.getElementById('acFacultyFilter');
        if (filterSelect) {
            filterSelect.innerHTML = '<option value="">All faculty</option>' +
                facultyCache.map(f => `<option value="${f.id}">${escHtml(f.name)}</option>`).join('');
        }
    }

    function openFacultyModal() {
        renderFacultyModalList();
        document.getElementById('modal-ac-faculty').style.display = 'flex';
    }
    function closeFacultyModal() {
        document.getElementById('modal-ac-faculty').style.display = 'none';
    }

    function renderFacultyModalList() {
        const wrap = document.getElementById('acFacultyModalList');
        if (!wrap) return;
        if (!facultyCache.length) { wrap.innerHTML = '<div class="ac-empty-hint">No faculty members found.</div>'; return; }

        wrap.innerHTML = facultyCache.map(f => `
            <div class="ac-faculty-row" data-faculty-id="${f.id}">
                <div class="chat-avatar" style="width:32px;height:32px;font-size:11px;">${escHtml(f.name.slice(0,2).toUpperCase())}</div>
                <div class="ac-faculty-row-info">
                    <div class="ac-faculty-row-name">${escHtml(f.name)}</div>
                    <div class="ac-faculty-row-email">${escHtml(f.email)}</div>
                </div>
                <button type="button" class="ac-toggle-btn ${f.chat_disabled ? 'ac-toggle-btn--enable' : 'ac-toggle-btn--disable'}"
                        onclick="AdminChat.toggleFacultyChat(${f.id}, ${f.chat_disabled ? 'false' : 'true'})">
                    ${f.chat_disabled ? 'Enable Chat' : 'Disable Chat'}
                </button>
            </div>
        `).join('');
    }

    async function toggleFacultyChat(facultyId, disable) {
        const endpoint = disable ? 'disable' : 'enable';
        const data = await api(`/admin/chats/faculty/${facultyId}/${endpoint}`, 'POST');
        if (data.success) {
            await loadFacultyOptions();
            renderFacultyModalList();
            refreshList();
        } else {
            alert(data.message || 'Could not update faculty chat access.');
        }
    }

    // ── AUTO-OPEN (arriving here from a "Chat" click on the Users tab) ──
    function consumePendingOpenConversation() {
        let pendingId = null;
        try {
            pendingId = sessionStorage.getItem('acPendingOpenConversationId');
        } catch (e) {
            return;
        }
        if (!pendingId) return;
        try { sessionStorage.removeItem('acPendingOpenConversationId'); } catch (e) { /* ignore */ }
        open(Number(pendingId));
    }

    // ── INIT & BINDINGS ─────────────────────────────────────────────────
    function bindControls() {
        const search = document.getElementById('acSearchInput');
        if (search && !search.dataset.bound) {
            search.dataset.bound = '1';
            search.addEventListener('input', () => {
                clearTimeout(searchDebounce);
                searchDebounce = setTimeout(loadList, 300);
            });
        }

        const statusFilter = document.getElementById('acStatusFilter');
        if (statusFilter && !statusFilter.dataset.bound) {
            statusFilter.dataset.bound = '1';
            statusFilter.addEventListener('change', loadList);
        }

        const facultyFilter = document.getElementById('acFacultyFilter');
        if (facultyFilter && !facultyFilter.dataset.bound) {
            facultyFilter.dataset.bound = '1';
            facultyFilter.addEventListener('change', loadList);
        }

        const manageBtn = document.getElementById('acManageFacultyBtn');
        if (manageBtn && !manageBtn.dataset.bound) {
            manageBtn.dataset.bound = '1';
            manageBtn.addEventListener('click', openFacultyModal);
        }

        const sendBtn = document.getElementById('acSendBtn');
        const input = document.getElementById('acInput');
        if (sendBtn && !sendBtn.dataset.bound) {
            sendBtn.dataset.bound = '1';
            sendBtn.addEventListener('click', sendMessage);
        }
        if (input && !input.dataset.bound) {
            input.dataset.bound = '1';
            input.addEventListener('keydown', e => { if (e.key === 'Enter') sendMessage(); });
        }

        const cutBtn = document.getElementById('acCutBtn');
        if (cutBtn && !cutBtn.dataset.bound) {
            cutBtn.dataset.bound = '1';
            cutBtn.addEventListener('click', cutConversation);
        }

        const transferBtn = document.getElementById('acTransferBtn');
        if (transferBtn && !transferBtn.dataset.bound) {
            transferBtn.dataset.bound = '1';
            transferBtn.addEventListener('click', transfer);
        }

        // ── Mic button ──
        const micBtn = document.getElementById('acMicBtn');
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

        // ── Attach button ──
        const attachBtn = document.getElementById('acAttachBtn');
        const fileInput = document.getElementById('acFileInput');
        if (attachBtn && fileInput && !attachBtn.dataset.bound) {
            attachBtn.dataset.bound = '1';
            attachBtn.addEventListener('click', () => { if (!attachBtn.disabled) fileInput.click(); });
            fileInput.addEventListener('change', () => handleFileSelection(fileInput.files));
        }

        // ── Emoji button ──
        const emojiBtn = document.getElementById('acEmojiBtn');
        if (emojiBtn && !emojiBtn.dataset.bound) {
            emojiBtn.dataset.bound = '1';
            emojiBtn.addEventListener('click', () => { if (!emojiBtn.disabled) toggleEmojiPicker(); });
        }

        // ── Recording controls ──
        const recCancelBtn = document.getElementById('acRecordingCancelBtn');
        if (recCancelBtn && !recCancelBtn.dataset.bound) {
            recCancelBtn.dataset.bound = '1';
            recCancelBtn.addEventListener('click', () => stopRecording(false));
        }

        const recSendBtn = document.getElementById('acRecordingSendBtn');
        if (recSendBtn && !recSendBtn.dataset.bound) {
            recSendBtn.dataset.bound = '1';
            recSendBtn.addEventListener('click', () => stopRecording(true));
        }

        // ── Reply preview close ──
        const replyCloseBtn = document.getElementById('acReplyPreviewClose');
        if (replyCloseBtn && !replyCloseBtn.dataset.bound) {
            replyCloseBtn.dataset.bound = '1';
            replyCloseBtn.addEventListener('click', cancelReply);
        }

        // ── Emoji panel click-outside ──
        if (!window._acChatDocClickBound) {
            window._acChatDocClickBound = true;
            document.addEventListener('click', (e) => {
                const panel = document.getElementById('acEmojiPanel');
                const btn = document.getElementById('acEmojiBtn');
                if (panel && panel.style.display === 'block' && !panel.contains(e.target) && e.target !== btn) {
                    panel.style.display = 'none';
                }
            });
        }
    }

    // ── HOLD-TO-RECORD (mobile) ─────────────────────────────────────────
    function bindHoldToRecord() {
        const micBtn = document.getElementById('acMicBtn');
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
            const hint = document.getElementById('acRecordingHint');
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

    // ── REALTIME ────────────────────────────────────────────────────────
    // This panel shipped with no websocket listeners at all, which is why an
    // admin had to reload the page to see incoming messages. Mirrors the
    // subscription chat.js uses on the customer/faculty side.
    let subscribedConversationId = null;

    function subscribeConversation(id) {
        if (!window.Echo || !id) return;
        if (subscribedConversationId === id) return;

        unsubscribeConversation();

        window.Echo.private(`conversation.${id}`)
            .listen('.message.sent', (e) => {
                if (id !== currentConversationId) return;
                appendMessage(e);
                // The admin is looking at this conversation right now, so the
                // message is already read - keep the badge from ticking up.
                api(`/admin/chats/conversations/${id}/read`, 'POST').then(refreshList);
            })
            .listen('.conversation.assigned', () => refreshList())
            .listen('.conversation.closed', () => refreshList())
            .listen('.conversation.deleted', () => {
                if (id === currentConversationId) backToList();
                refreshList();
            });

        subscribedConversationId = id;
    }

    function unsubscribeConversation() {
        if (!window.Echo || subscribedConversationId === null) return;
        window.Echo.leave(`conversation.${subscribedConversationId}`);
        subscribedConversationId = null;
    }

    async function initChatsFrame() {
        bindControls();
        setMobileChatView('list');   // mobile always lands on the conversation list
        await loadFacultyOptions();
        loadList();
        consumePendingOpenConversation();
    }

    document.addEventListener('turbo:frame-load', (e) => {
        if (e.target.id !== 'chats-panel') return;
        initChatsFrame();
    });

    window.AdminChat = {
    open, transfer, cutConversation, toggleFacultyChat, closeFacultyModal,
    refreshList,
    setReplyTarget, cancelReply, scrollToMessage,
    removePendingFile, insertEmoji,
    deleteConversation, // new
    // mobile list ↔ chat view switch (no-op on desktop)
    backToList,
};
})();