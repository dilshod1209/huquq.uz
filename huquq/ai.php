<?php
session_start();
?>
<!DOCTYPE html>
<html>
<head>
    <title>AI Yordamchi</title>
    <meta charset="UTF-8">
    <style>
    body {
        background: #f3f3f3;
        font-family: Arial;
    }
    .chat-box {
        width: 500px;
        margin: 40px auto;
        background: white;
        padding: 20px;
        border-radius: 10px;
        box-shadow: 0 5px 25px rgba(0,0,0,0.2);
    }
    .chat-messages {
        height: 350px;
        overflow-y: auto;
        border: 1px solid #ddd;
        padding: 10px;
        margin-bottom: 15px;
    }
    .msg-user { text-align: right; margin: 5px 0; font-weight: bold; }
    .msg-bot { text-align: left; color: #0d6efd; margin: 5px 0; }
    .send-box { display: flex; }
    .send-box input {
        flex: 1;
        padding: 10px;
        border: 1px solid #aaa;
        border-radius: 5px 0 0 5px;
    }
    .send-box button {
        padding: 10px 15px;
        background: #0d6efd;
        border: none;
        color: white;
        border-radius: 0 5px 5px 0;
        cursor: pointer;
    }
    </style>
</head>

<body>

<div class="chat-box">
    <h2>AI Yordamchi</h2>

    <div class="chat-messages" id="msgs"></div>

    <div class="send-box">
        <input type="text" id="input" placeholder="Savolingizni yozing...">
        <button onclick="send()">Yuborish</button>
    </div>
</div>

<script>
async function send() {
    let text = document.getElementById('input').value;
    if (!text.trim()) return;

    let msgs = document.getElementById('msgs');
    msgs.innerHTML += `<div class='msg-user'>${text}</div>`;
    document.getElementById('input').value = "";

    try {
        // API ga so'rov yuborish
        const response = await fetch('ai_server.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({ message: text })
        });

        const data = await response.json();
        msgs.innerHTML += `<div class='msg-bot'>AI: ${data.reply}</div>`;
    } catch (error) {
        msgs.innerHTML += `<div class='msg-bot'>AI: Javob olishda xatolik. Birozdan keyin urining.</div>`;
    } finally {
        msgs.scrollTop = msgs.scrollHeight;
    }
}

document.getElementById("input").addEventListener("keypress", e => {
    if (e.key === "Enter") send();
});
</script>

</body>
</html>