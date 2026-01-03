<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>WhatsApp POS Simulator</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --whatsapp-green: #25d366;
            --whatsapp-teal: #128c7e;
            --whatsapp-bg: #e5ddd5;
            --chat-bg: #efe7dd;
            --my-message: #dcf8c6;
            --other-message: #ffffff;
            --text-dark: #303030;
            --text-muted: #667781;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #128c7e 0%, #075e54 100%);
            height: 100vh;
            margin: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--text-dark);
        }

        .phone-container {
            width: 380px;
            height: 750px;
            background: #000;
            border-radius: 40px;
            padding: 12px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
            position: relative;
            display: flex;
            flex-direction: column;
        }

        .phone-screen {
            background: var(--whatsapp-bg);
            flex: 1;
            border-radius: 30px;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            position: relative;
        }

        .chat-header {
            background: var(--whatsapp-teal);
            color: white;
            padding: 40px 20px 15px;
            display: flex;
            align-items: center;
            gap: 12px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            z-index: 10;
        }

        .avatar {
            width: 40px;
            height: 40px;
            background: #ccc;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            font-size: 18px;
        }

        .shop-info h2 {
            margin: 0;
            font-size: 16px;
            font-weight: 600;
        }

        .shop-info p {
            margin: 0;
            font-size: 12px;
            opacity: 0.8;
        }

        .chat-messages {
            flex: 1;
            padding: 20px;
            overflow-y: auto;
            display: flex;
            flex-direction: column;
            gap: 8px;
            background-image: url('https://user-images.githubusercontent.com/15075759/28719144-86dc0f70-73b1-11e7-911d-60d70fcded21.png');
            background-repeat: repeat;
        }

        .message {
            max-width: 80%;
            padding: 8px 12px;
            border-radius: 8px;
            font-size: 14px;
            position: relative;
            line-height: 1.4;
            white-space: pre-wrap;
        }

        .message.sent {
            align-self: flex-end;
            background: var(--my-message);
            border-top-right-radius: 0;
        }

        .message.received {
            align-self: flex-start;
            background: var(--other-message);
            border-top-left-radius: 0;
        }

        .message-time {
            font-size: 10px;
            color: var(--text-muted);
            text-align: right;
            margin-top: 4px;
        }

        .chat-input-area {
            background: #f0f2f5;
            padding: 10px;
            display: flex;
            gap: 8px;
            align-items: center;
        }

        .chat-input {
            flex: 1;
            border: none;
            padding: 12px 16px;
            border-radius: 20px;
            outline: none;
            font-size: 14px;
        }

        .send-btn {
            background: var(--whatsapp-teal);
            color: white;
            border: none;
            width: 45px;
            height: 45px;
            border-radius: 50%;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: transform 0.2s;
        }

        .send-btn:active {
            transform: scale(0.9);
        }

        .simulator-controls {
            position: absolute;
            left: -320px;
            top: 50px;
            width: 280px;
            background: white;
            padding: 25px;
            border-radius: 20px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        }

        h1 { margin-top: 0; font-size: 20px; color: var(--whatsapp-teal); }

        .form-group { margin-bottom: 20px; }
        label { display: block; font-size: 12px; color: var(--text-muted); margin-bottom: 5px; font-weight: 600; }
        select, input {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 14px;
            box-sizing: border-box;
        }

        .help-box {
            background: #f8f9fa;
            border-radius: 12px;
            padding: 15px;
            margin-top: 20px;
            font-size: 12px;
        }

        .help-box h3 { font-size: 13px; margin-top: 0; }
        code { background: #eee; padding: 2px 4px; border-radius: 4px; }
    </style>
</head>
<body>

    <div class="simulator-controls" id="controls">
        <h1>POS Control</h1>
        <div class="form-group">
            <label>SELECT SHOP</label>
            <select id="shop_select">
                @foreach($shops as $shop)
                    <option value="{{ $shop->mobile }}">{{ $shop->name }} ({{ $shop->mobile }})</option>
                @endforeach
            </select>
        </div>

        <div class="help-box">
            <h3>Available Commands</h3>
            <div><code>SALE 500 CASH</code></div>
            <div><code>DUE John 1000</code></div>
            <div><code>TODAY</code></div>
            <div><code>DUES</code></div>
            <div><code>HELP</code></div>
        </div>
    </div>

    <div class="phone-container">
        <div class="phone-screen">
            <div class="chat-header">
                <div class="avatar">W</div>
                <div class="shop-info">
                    <h2 id="display_shop_name">Select a Shop</h2>
                    <p>Online</p>
                </div>
            </div>

            <div class="chat-messages" id="chat_box">
                <div class="message received">
                    Welcome to WhatsApp Business Automation!
                    <div class="message-time">9:00 AM</div>
                </div>
            </div>

            <div class="chat-input-area">
                <input type="text" id="msg_input" class="chat-input" placeholder="Type a command..." autocomplete="off">
                <button class="send-btn" id="send_btn">
                    <svg viewBox="0 0 24 24" width="24" height="24" fill="currentColor">
                        <path d="M2.01 21L23 12 2.01 3 2 10l15 2-15 2z"></path>
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <script>
        const shopSelect = document.getElementById('shop_select');
        const displayShopName = document.getElementById('display_shop_name');
        const msgInput = document.getElementById('msg_input');
        const sendBtn = document.getElementById('send_btn');
        const chatBox = document.getElementById('chat_box');

        function updateShopHeader() {
            const selectedOption = shopSelect.options[shopSelect.selectedIndex];
            displayShopName.textContent = selectedOption.text.split('(')[0].trim();
        }

        shopSelect.addEventListener('change', updateShopHeader);
        updateShopHeader();

        function appendMessage(text, type) {
            const time = new Date().toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
            const msgDiv = document.createElement('div');
            msgDiv.className = `message ${type}`;
            msgDiv.innerHTML = `${text}<div class="message-time">${time}</div>`;
            chatBox.appendChild(msgDiv);
            chatBox.scrollTop = chatBox.scrollHeight;
        }

        async function sendMessage() {
            const message = msgInput.value.trim();
            const mobile = shopSelect.value;

            if (!message) return;

            appendMessage(message, 'sent');
            msgInput.value = '';

            try {
                const response = await fetch('{{ route("simulate") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({ mobile, message })
                });

                const data = await response.json();
                
                if (data.status === 'success' && data.response) {
                    appendMessage(data.response, 'received');
                } else {
                    appendMessage("⚠️ Error processing command.", 'received');
                }
            } catch (error) {
                appendMessage("❌ Connection error.", 'received');
            }
        }

        sendBtn.addEventListener('click', sendMessage);
        msgInput.addEventListener('keypress', (e) => {
            if (e.key === 'Enter') sendMessage();
        });
    </script>
</body>
</html>
