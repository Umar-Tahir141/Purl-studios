<turbo-frame id="chats-panel" data-base-url="{{ route('admin.chats') }}" data-admin-id="{{ auth()->id() }}">
<div class="ac-layout">

    <div class="ac-list">
        <div class="ac-toolbar">
            <div class="ac-search">
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="#9ca3af" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                <input type="text" id="acSearchInput" placeholder="Search customer, product, or ID…">
            </div>
            <div class="ac-filters">
                <select id="acStatusFilter">
                    <option value="">All statuses</option>
                    <option value="open">Open</option>
                    <option value="closed">Closed</option>
                </select>
                <select id="acFacultyFilter">
                    <option value="">All faculty</option>
                </select>
                <button type="button" class="ac-manage-faculty-btn" id="acManageFacultyBtn" title="Manage faculty chat access">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 20h9"/><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"/></svg>
                </button>
            </div>
        </div>

        <div id="acConversationList" class="ac-conv-list">
            <div class="ac-empty-hint">Loading conversations…</div>
        </div>
    </div>

    <div class="ac-window" id="acWindow">
        <div class="ac-empty-state" id="acEmptyState">
            <div class="ac-empty-icon">🛡️</div>
            <p>Select a conversation to view and moderate it.</p>
        </div>

        <div class="ac-win-header" id="acWinHeader" style="display:none;">
            {{-- Mobile-only back arrow (hidden on desktop by CSS). --}}
            <button type="button" class="chat-mobile-back" id="acMobileBackBtn"
                    aria-label="Back to conversations" title="Back to conversations"
                    onclick="AdminChat.backToList()">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"/></svg>
            </button>
            <div class="chat-avatar" id="acWinAvatar">CU</div>
            <div class="ac-win-titles">
                <div class="ac-win-name" id="acWinName"></div>
                <div class="ac-win-subtitle" id="acWinSubtitle"></div>
            </div>
            <div class="ac-win-actions">
    <button type="button" id="acCutBtn" class="ac-btn ac-btn--cut">Cut</button>
    <select id="acTransferSelect" title="Transfer to faculty member" style="display:none;">
        <option value="">Transfer to…</option>
    </select>
    <button type="button" id="acTransferBtn" class="ac-btn ac-btn--primary" style="display:none;">Transfer</button>
</div>
        </div>

        <div class="ac-messages" id="acMessages" style="display:none;"></div>

        {{-- Reply preview (same pattern as faculty/user chat) --}}
        <div class="chat-reply-preview" id="acReplyPreview" style="display:none;">
            <div class="chat-reply-preview-bar"></div>
            <div class="chat-reply-preview-body">
                <div class="chat-reply-preview-sender" id="acReplyPreviewSender"></div>
                <div class="chat-reply-preview-text" id="acReplyPreviewText"></div>
            </div>
            <button type="button" id="acReplyPreviewClose" title="Cancel reply">✕</button>
        </div>

        {{-- Voice recording bar (same pattern as faculty/user chat) --}}
        <div class="chat-recording-bar" id="acRecordingBar" style="display:none;">
            <span class="chat-recording-dot"></span>
            <span id="acRecordingTime">0:00</span>
            <span class="chat-recording-hint" id="acRecordingHint">Recording…</span>
            <button type="button" id="acRecordingCancelBtn" class="chat-recording-cancel-btn" title="Cancel">✕</button>
            <button type="button" id="acRecordingSendBtn" class="chat-recording-send-btn" title="Send voice message">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2.5"><line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg>
            </button>
        </div>

        {{-- Pending attachments preview --}}
        <div class="chat-pending-attachments" id="acPendingAttachments" style="display:none;"></div>

        <div class="ac-input-bar" id="acInputBar" style="display:none;">
            {{-- Mic button --}}
            <button type="button" id="acMicBtn" class="chat-icon-btn chat-mic-btn" title="Record a voice message">
                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M12 1a3 3 0 0 0-3 3v8a3 3 0 0 0 6 0V4a3 3 0 0 0-3-3z"/>
                    <path d="M19 10v2a7 7 0 0 1-14 0v-2"/>
                    <line x1="12" y1="19" x2="12" y2="23"/>
                    <line x1="8" y1="23" x2="16" y2="23"/>
                </svg>
            </button>
            {{-- Attach button --}}
            <button type="button" id="acAttachBtn" class="chat-icon-btn" title="Attach a file">
                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21.44 11.05l-9.19 9.19a6 6 0 0 1-8.49-8.49l9.19-9.19a4 4 0 0 1 5.66 5.66l-9.2 9.19a2 2 0 0 1-2.83-2.83l8.49-8.48"/></svg>
            </button>
            <input type="file" id="acFileInput" accept="image/png,image/jpeg,image/jpg,application/pdf" multiple style="display:none;">
            {{-- Text input --}}
            <input type="text" id="acInput" class="ac-input" placeholder="Reply as PurlStudios Support…">
            {{-- Emoji button --}}
            <button type="button" id="acEmojiBtn" class="chat-icon-btn" title="Emoji">🙂</button>
            <div class="chat-emoji-panel" id="acEmojiPanel" style="display:none;"></div>
            {{-- Send button --}}
            <button type="button" id="acSendBtn" class="ac-send-btn">
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2.5"><line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg>
            </button>
        </div>
    </div>
</div>

{{-- Manage faculty chat access modal --}}
<div class="modal-overlay" id="modal-ac-faculty" style="display:none;" onclick="if(event.target===this) AdminChat.closeFacultyModal()">
    <div class="modal-box" style="max-width:480px;">
        <div class="modal-title">Faculty Chat Access</div>
        <p class="ac-modal-hint">Disabling a faculty member here immediately blocks them from replying to or claiming any conversation, until you re-enable them.</p>
        <div id="acFacultyModalList" class="ac-faculty-modal-list"></div>
        <button type="button" class="btn-outline" style="width:100%;margin-top:14px;" onclick="AdminChat.closeFacultyModal()">Close</button>
    </div>
</div>

</turbo-frame>