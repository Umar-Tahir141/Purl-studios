@vite(['resources/css/userdash.css', 'resources/js/chat.js'])
<script>
    window.chatRole = 'customer';
    window.currentUserFirstName = @json($profile->first_name ?? 'Customer');
</script>

<div class="panel" id="panel-chat">
    <div class="chat-layout">
        <div class="chat-list" id="chatList"></div>

        <div class="chat-window" id="chatWindow" style="display:none;">
            <div class="chat-win-header">
                <div class="chat-avatar" id="chatWinAvatar" style="width:30px;height:30px;font-size:10px;">CS</div>
                <div>
                    <div class="chat-win-name" id="chatWinName">PurlStudios Support</div>
                    <div class="chat-win-status" id="chatWinStatus">
                        <span class="chat-status-dot offline" id="chatPeerStatusDot"></span>
                        <span id="chatPeerStatusText">Offline</span>
                    </div>
                </div>
                <div style="margin-left:auto;" id="chatCloseBtnWrap">
                    <button type="button" id="chatCloseConvBtn" class="chat-close-btn" title="Close conversation">✕ Close</button>
                </div>
            </div>

            <div class="chat-messages" id="chatMessages"></div>
            <div class="chat-typing-indicator" id="chatTypingIndicator" style="display:none;"></div>
            <div class="chat-closed-notice" id="chatClosedNotice" style="display:none;">This conversation is closed.</div>

            <div class="chat-pending-attachments" id="chatPendingAttachments" style="display:none;"></div>

            <div class="chat-input-bar" id="chatInputBar">
                <button type="button" id="chatAttachBtn" title="Attach a file">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#9ca3af" stroke-width="2"><path d="M21.44 11.05l-9.19 9.19a6 6 0 0 1-8.49-8.49l9.19-9.19a4 4 0 0 1 5.66 5.66l-9.2 9.19a2 2 0 0 1-2.83-2.83l8.49-8.48"/></svg>
                </button>
                <input type="file" id="chatFileInput" accept="image/png,image/jpeg,image/jpg,application/pdf" multiple style="display:none;">
                <input class="chat-input" id="chatInput" type="text" placeholder="Type a message…">
                <button type="button" id="chatEmojiBtn" title="Emoji">🙂</button>
                <div class="chat-emoji-panel" id="chatEmojiPanel" style="display:none;"></div>
                <button type="button" class="send-btn" id="chatSendBtn">
                    <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2.5"><line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg>
                </button>
            </div>
        </div>
    </div>
</div>