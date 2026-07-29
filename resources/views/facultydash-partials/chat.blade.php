<turbo-frame id="chat-panel">
<div class="chat-layout">
    <div class="chat-list">
        <div class="chat-list-search">
            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="#9ca3af" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
            <input type="text" id="chatSearchInput" placeholder="Search conversations…">
        </div>

        <div class="chat-queue-section">
            <div class="chat-queue-label">Waiting</div>
            <div id="chatQueueUnassigned"></div>
        </div>
        <div class="chat-queue-section">
            <div class="chat-queue-label">My Conversations</div>
            <div id="chatQueueMine"></div>
        </div>
    </div>

    <div class="chat-window" id="chatWindow">
        <div class="chat-empty-state" id="chatEmptyState">
            <div class="chat-empty-icon">💬</div>
            <p>Select a conversation to get started.</p>
        </div>

        <div class="chat-win-header" id="chatWinHeaderWrap" style="display:none;">
            <div class="chat-avatar" id="chatWinAvatar">CU</div>
            <div class="chat-win-titles">
                <div class="chat-win-name" id="chatWinName">Customer</div>
                <div class="chat-win-subtitle" id="chatWinSubtitle"></div>
                <div class="chat-win-status" id="chatWinStatus">
                    <span class="chat-status-dot offline" id="chatPeerStatusDot"></span>
                    <span id="chatPeerStatusText">Offline</span>
                </div>
            </div>
            <div class="chat-win-header-actions">
    <button type="button" id="chatDeleteConvBtn" class="chat-delete-btn" title="Delete conversation" style="display:none;">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><line x1="10" y1="11" x2="10" y2="17"/><line x1="14" y1="11" x2="14" y2="17"/></svg>
        Delete
    </button>
    <button type="button" id="chatCloseConvBtn" class="chat-close-btn" title="Close conversation">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
        Close
    </button>
    <button type="button" id="chatReopenBtn" class="chat-reopen-btn" style="display:none;">
        <span class="chat-btn-text">↻ Start Chat Again</span>
        <span class="chat-btn-spinner" style="display:none;"></span>
    </button>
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
            <button type="button" id="chatEmojiBtn" class="chat-icon-btn" title="Emoji">🙂</button>
            <div class="chat-emoji-panel" id="chatEmojiPanel" style="display:none;"></div>
            <button type="button" class="send-btn" id="chatSendBtn">
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2.5"><line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg>
            </button>
        </div>
    </div>
</div>
</turbo-frame>