{{-- =========================================
     CHAT WITH US — FLOATING BUTTON
========================================= --}}

<div class="storex-chat-widget" id="storexChatWidget">

    {{-- Chat Button --}}
    <button type="button" class="storex-chat-btn" id="storexChatBtn">

        <span class="storex-chat-icon">
            💬
        </span>

        <span class="storex-chat-label">
            Chat with us
        </span>

    </button>


    {{-- Chat Modal --}}
    <div class="storex-chat-modal" id="storexChatModal">

        <div class="storex-chat-modal-header">

            <div>

                <strong>
                    StoreX Support
                </strong>

                <small>
                    🟢 Online — usually replies instantly
                </small>

            </div>

            <button type="button" class="storex-chat-close" id="storexChatClose">
                ✕
            </button>

        </div>


        <div class="storex-chat-modal-body">

            <div class="storex-chat-message storex-chat-message-bot">

                <span>
                    👋 Hi there! How can we help you today?
                </span>

            </div>


            <div class="storex-chat-message storex-chat-message-bot">

                <span>
                    You can ask about orders, shipping, returns,
                    payment, products or anything else!
                </span>

            </div>

        </div>


        <div class="storex-chat-modal-footer">

            <input
                type="text"
                id="storexChatInput"
                placeholder="Type your message..."
                autocomplete="off"
            >

            <button type="button" id="storexChatSend">
                ➤
            </button>

        </div>

    </div>

</div>