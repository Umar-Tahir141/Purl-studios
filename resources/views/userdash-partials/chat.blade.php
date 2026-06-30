@vite(['resources/css/userdash.css'])
<!-- ── CHAT ── -->
        <div class="panel" id="panel-chat">
            <div class="chat-layout">
                <div class="chat-list">
                    <div class="chat-list-header">Messages</div>
                    <div class="chat-item active">
                        <div class="chat-avatar">LW</div>
                        <div class="chat-info">
                            <div class="chat-name">PurlStudios Support</div>
                            <div class="chat-preview">How can we help you today?</div>
                        </div>
                        <div class="chat-time">now</div>
                    </div>
                    <div class="chat-item">
                        <div class="chat-avatar" style="background:linear-gradient(135deg,#f59e0b,#ef4444)">SM</div>
                        <div class="chat-info">
                            <div class="chat-name">Sampling Manager</div>
                            <div class="chat-preview">Your sample request has been received</div>
                        </div>
                        <div class="chat-time">2h</div>
                    </div>
                </div>

                <div class="chat-window">
                    <div class="chat-win-header">
                        <div class="chat-avatar" style="width:30px;height:30px;font-size:10px;">LW</div>
                        <div>
                            <div class="chat-win-name">PurlStudios Support</div>
                            <div class="chat-win-status">● Online</div>
                        </div>
                    </div>
                    <div class="chat-messages">
                        <div class="msg">
                            <div class="chat-avatar" style="width:26px;height:26px;font-size:9px;flex-shrink:0;">LW</div>
                            <div>
                                <div class="msg-bubble">Hi Umair! Welcome to PurlStudios. How can we help you today?</div>
                                <div class="msg-time">10:00 AM</div>
                            </div>
                        </div>
                        <div class="msg mine">
                            <div>
                                <div class="msg-bubble">I'd like to get a quote for my activewear collection.</div>
                                <div class="msg-time" style="text-align:right;">10:02 AM</div>
                            </div>
                        </div>
                        <div class="msg">
                            <div class="chat-avatar" style="width:26px;height:26px;font-size:9px;flex-shrink:0;">LW</div>
                            <div>
                                <div class="msg-bubble">Great! Please share your product specs and we'll get back to you within 24 hours.</div>
                                <div class="msg-time">10:03 AM</div>
                            </div>
                        </div>
                    </div>
                    <div class="chat-input-bar">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#9ca3af" stroke-width="2"><path d="M21.44 11.05l-9.19 9.19a6 6 0 0 1-8.49-8.49l9.19-9.19a4 4 0 0 1 5.66 5.66l-9.2 9.19a2 2 0 0 1-2.83-2.83l8.49-8.48"/></svg>
                        <input class="chat-input" type="text" placeholder="Type a message…">
                        <button class="send-btn">
                            <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2.5"><line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg>
                        </button>
                    </div>
                </div>
            </div>
        </div>
