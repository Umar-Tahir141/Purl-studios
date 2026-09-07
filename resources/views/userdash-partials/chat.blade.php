<turbo-frame id="chat-panel">
<div class="chat-layout">
    <aside class="chat-side">
        <div class="chat-side-head">
            <div class="chat-side-titlerow">
                <div class="chat-side-title">Inbox</div>
                {{-- Total conversations with unread messages (muted ones excluded).
                     Populated by renderCustomerList()/renderFacultyLists(). --}}
                <span class="chat-side-count" id="chatInboxCount" style="display:none;">0</span>
            </div>
            <div class="chat-side-search">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                <input type="text" id="chatListFilter" placeholder="Search conversations…" autocomplete="off">
            </div>
        </div>
        <div class="chat-list" id="chatList"></div>
    </aside>

    <div class="chat-window" id="chatWindow">
        <div class="chat-empty-state" id="chatEmptyState">
            <div class="chat-empty-icon">💬</div>
            <p>Select a conversation to get started.</p>
        </div>

        <div class="chat-win-header" id="chatWinHeaderWrap" style="display:none;">
            {{-- Mobile-only back arrow. Hidden on desktop by CSS (.chat-mobile-back
                 is display:none outside the ≤860px media query), so the desktop
                 header is unchanged. Returns to the conversation list without
                 leaving/unsubscribing the conversation. --}}
            <button type="button" class="chat-mobile-back" id="chatMobileBackBtn"
                    aria-label="Back to conversations" title="Back to conversations"
                    onclick="ChatApp.backToList()">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"/></svg>
            </button>
            <div class="chat-avatar" id="chatWinAvatar">CS</div>
            <div class="chat-win-titles">
                <div class="chat-win-name" id="chatWinName">PurlStudios Support</div>
                <div class="chat-win-subtitle" id="chatWinSubtitle"></div>
                <div class="chat-win-status" id="chatWinStatus">
                    <span class="chat-status-dot offline" id="chatPeerStatusDot"></span>
                    <span id="chatPeerStatusText">Offline</span>
                </div>
            </div>
            <div class="chat-win-header-actions">
    {{-- Legacy buttons kept in the DOM (hidden) so existing chat.js
         visibility logic and event bindings continue to work untouched.
         The visible controls are the reopen pill + the kebab menu below. --}}
    <button type="button" id="chatDeleteConvBtn" class="chat-delete-btn chat-legacy-btn" title="Delete conversation" style="display:none !important;">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><line x1="10" y1="11" x2="10" y2="17"/><line x1="14" y1="11" x2="14" y2="17"/></svg>
        Delete
    </button>
    <button type="button" id="chatCloseConvBtn" class="chat-close-btn chat-legacy-btn" title="Close conversation" style="display:none !important;">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
        Close
    </button>

    <span class="chat-flag chat-flag-muted" id="chatMutedFlag" style="display:none;" title="Notifications muted">
        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M13.73 21a2 2 0 0 1-3.46 0"/><path d="M18.63 13A17.89 17.89 0 0 1 18 8"/><path d="M6.26 6.26A5.86 5.86 0 0 0 6 8c0 7-3 9-3 9h14"/><path d="M18 8a6 6 0 0 0-9.33-5"/><line x1="1" y1="1" x2="23" y2="23"/></svg>
        Muted
    </span>
    <span class="chat-flag chat-flag-archived" id="chatArchivedFlag" style="display:none;" title="Archived conversation">
        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="21 8 21 21 3 21 3 8"/><rect x="1" y="3" width="22" height="5"/><line x1="10" y1="12" x2="14" y2="12"/></svg>
        Archived
    </span>

    <button type="button" id="chatReopenBtn" class="chat-reopen-btn" style="display:none;">
        <span class="chat-btn-text">↻ Start Chat Again</span>
        <span class="chat-btn-spinner" style="display:none;"></span>
    </button>

    {{-- 3-dot conversation menu --}}
    <div class="chat-kebab-wrap">
        <button type="button" id="chatKebabBtn" class="chat-kebab-btn" title="Conversation options"
                aria-haspopup="true" aria-expanded="false">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><circle cx="12" cy="5" r="1.9"/><circle cx="12" cy="12" r="1.9"/><circle cx="12" cy="19" r="1.9"/></svg>
        </button>

        <div class="chat-kebab-menu" id="chatKebabMenu" role="menu" style="display:none;">
            <button type="button" class="chat-kebab-item" id="chatMenuOrder" role="menuitem" onclick="ChatApp.viewOrderDetails()">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
                <span>View order details</span>
            </button>
            <button type="button" class="chat-kebab-item" id="chatMenuMute" role="menuitem" onclick="ChatApp.toggleMute()">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg>
                <span class="chat-kebab-label" id="chatMenuMuteLabel">Mute notifications</span>
            </button>
            <button type="button" class="chat-kebab-item" id="chatMenuArchive" role="menuitem" onclick="ChatApp.toggleArchive()">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="21 8 21 21 3 21 3 8"/><rect x="1" y="3" width="22" height="5"/><line x1="10" y1="12" x2="14" y2="12"/></svg>
                <span class="chat-kebab-label" id="chatMenuArchiveLabel">Archive conversation</span>
            </button>
            <div class="chat-kebab-sep"></div>
            <button type="button" class="chat-kebab-item" id="chatMenuClose" role="menuitem" onclick="ChatApp.markAsClosed()">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
                <span>Mark as closed</span>
            </button>
            <button type="button" class="chat-kebab-item chat-kebab-danger" id="chatMenuDelete" role="menuitem" onclick="ChatApp.deleteCurrentConversation()">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><line x1="10" y1="11" x2="10" y2="17"/><line x1="14" y1="11" x2="14" y2="17"/></svg>
                <span>Delete conversation</span>
            </button>
        </div>
    </div>
</div>
        </div>

        <div class="chat-messages" id="chatMessages" style="display:none;"></div>
        <div class="chat-typing-indicator" id="chatTypingIndicator" style="display:none;"></div>

        <div class="chat-reply-preview" id="chatReplyPreview" style="display:none;">
    <div class="chat-reply-preview-bar"></div>
    <div class="chat-reply-preview-body">
        <div class="chat-reply-preview-sender" id="chatReplyPreviewSender"></div>
        <div class="chat-reply-preview-text" id="chatReplyPreviewText"></div>
    </div>
    <button type="button" id="chatReplyPreviewClose" title="Cancel reply">✕</button>
</div>

<div class="chat-recording-bar" id="chatRecordingBar" style="display:none;">
    <span class="chat-recording-dot"></span>
    <span id="chatRecordingTime">0:00</span>
    <span class="chat-recording-hint" id="chatRecordingHint">Recording…</span>
    <button type="button" id="chatRecordingCancelBtn" class="chat-recording-cancel-btn" title="Cancel">✕</button>
    <button type="button" id="chatRecordingSendBtn" class="chat-recording-send-btn" title="Send voice message">
        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2.5"><line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg>
    </button>
</div>

        <div class="chat-pending-attachments" id="chatPendingAttachments" style="display:none;"></div>

        <div class="chat-input-bar" id="chatInputBar" style="display:none;">
            <button type="button" id="chatMicBtn" class="chat-icon-btn chat-mic-btn" title="Record a voice message">
    <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
        <path d="M12 1a3 3 0 0 0-3 3v8a3 3 0 0 0 6 0V4a3 3 0 0 0-3-3z"/>
        <path d="M19 10v2a7 7 0 0 1-14 0v-2"/>
        <line x1="12" y1="19" x2="12" y2="23"/>
        <line x1="8" y1="23" x2="16" y2="23"/>
    </svg>
</button>
            <button type="button" id="chatAttachBtn" class="chat-icon-btn" title="Attach a file">
                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21.44 11.05l-9.19 9.19a6 6 0 0 1-8.49-8.49l9.19-9.19a4 4 0 0 1 5.66 5.66l-9.2 9.19a2 2 0 0 1-2.83-2.83l8.49-8.48"/></svg>
            </button>
            <input type="file" id="chatFileInput" accept="image/png,image/jpeg,image/jpg,application/pdf" multiple style="display:none;">
            <input class="chat-input" id="chatInput" type="text" placeholder="Type a message…">
            <button type="button" id="chatEmojiBtn" class="chat-icon-btn" title="Emoji" style="display:none;">🙂</button>
            <div class="chat-emoji-panel" id="chatEmojiPanel" style="display:none;"></div>
            <button type="button" class="send-btn" id="chatSendBtn">
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2.5"><line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg>
            </button>
        </div>
    </div>
</div>

{{-- Order details drawer — populated from the conversation payload already
     returned by /chat/conversations/{id} (no extra endpoint). --}}
<div class="chat-od-overlay" id="chatOrderDetails" style="display:none;">
    <div class="chat-od-panel" role="dialog" aria-modal="true" aria-labelledby="chatOdTitle">
        <div class="chat-od-head">
            <div>
                <div class="chat-od-kicker">Order details</div>
                <h3 class="chat-od-title" id="chatOdTitle">—</h3>
            </div>
            <button type="button" class="chat-od-close" id="chatOdClose" aria-label="Close">✕</button>
        </div>
        <div class="chat-od-body" id="chatOdBody"></div>
    </div>
</div>
</turbo-frame>