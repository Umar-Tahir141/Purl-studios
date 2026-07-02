{{-- resources/views/facultydash-partials/chat.blade.php --}}
{{-- Static placeholder for now. TODOs mark where to wire up the real-time
     chat system later (Laravel Echo / websockets / a Message model). --}}
<div class="panel" id="panel-chat">
    <div class="chat-layout">

        {{-- TODO: replace with @foreach($conversations as $c) once a
             Conversation/Message model exists. Each item should carry
             data-user-id so the chat window can be loaded/opened via
             a real endpoint, e.g. openChat(userId). --}}
        <div class="chat-list" id="facultyChatList">
            <div class="chat-list-header">Brand Conversations</div>

            <div class="chat-item active" data-user-id="">
                <div class="chat-avatar">—</div>
                <div class="chat-info">
                    <div class="chat-name">No conversations yet</div>
                    <div class="chat-preview">Live chat coming soon</div>
                </div>
                <div class="chat-time"></div>
            </div>
        </div>

        <div class="chat-window">
            <div class="chat-win-header">
                <div class="chat-avatar" style="width:30px;height:30px;font-size:10px;">—</div>
                <div>
                    <div class="chat-win-name">Select a conversation</div>
                    <div class="chat-win-status" style="color:var(--text-light);">● Offline</div>
                </div>
            </div>

            <div class="chat-messages" id="facultyChatMessages">
                <div class="msg">
                    <div class="chat-avatar" style="width:26px;height:26px;font-size:9px;flex-shrink:0;">i</div>
                    <div>
                        <div class="msg-bubble">
                            The live chat system isn't connected yet. Once it is, brand messages
                            will stream in here in real time.
                        </div>
                        <div class="msg-time">—</div>
                    </div>
                </div>
            </div>

            {{-- TODO: wire this input to a real send endpoint / websocket
                 broadcast once the live chat backend exists. --}}
            <div class="chat-input-bar">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#9ca3af" stroke-width="2"><path d="M21.44 11.05l-9.19 9.19a6 6 0 0 1-8.49-8.49l9.19-9.19a4 4 0 0 1 5.66 5.66l-9.2 9.19a2 2 0 0 1-2.83-2.83l8.49-8.48"/></svg>
                <input class="chat-input" type="text" placeholder="Type a message…" disabled>
                <button class="send-btn" disabled style="opacity:.5;cursor:not-allowed;">
                    <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2.5"><line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg>
                </button>
            </div>
        </div>
    </div>
</div>
