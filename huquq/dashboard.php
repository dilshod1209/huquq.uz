<?php 
if (session_status() == PHP_SESSION_NONE) { session_start(); }
$user_name = $_SESSION['ism'] ?? 'Foydalanuvchi';
?>

<!DOCTYPE html>
<html lang="uz">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard – HuquqOnline.uz</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
<style>
    body {
        background: linear-gradient(135deg, #e0e7ff 0%, #c3dafe 100%);
        font-family: 'Segoe UI', sans-serif;
        min-height: 100vh;
    }
    .container { padding-top: 3rem; padding-bottom: 5rem; }

    .card {
        border: none;
        border-radius: 24px;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(0,0,0,0.15);
        transition: all 0.4s ease;
        position: relative;
    }
    .card:hover {
        transform: translateY(-18px) scale(1.06);
        box-shadow: 0 30px 60px rgba(0,0,0,0.25) !important;
        z-index: 10;
    }

    .card-body {
        padding: 2.8rem 1.5rem;
        text-align: center;
        color: white;
    }

    .card-icon {
        font-size: 4.2rem;
        margin-bottom: 1.2rem;
        display: block;
        text-shadow: 0 6px 15px rgba(0,0,0,0.3);
        transition: transform 0.4s ease;
    }
    .card:hover .card-icon {
        transform: scale(1.2) rotate(8deg);
    }

    .card-title {
        font-size: 1.4rem;
        font-weight: 800;
        letter-spacing: 0.5px;
    }
    .card-text {
        font-size: 0.95rem;
        opacity: 0.95;
        margin-top: 0.5rem;
    }

    /* Gradientlar – har biri alohida rang */
    .card-1 { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }
    .card-2 { background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); }
    .card-3 { background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); }
    .card-4 { background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%); }
    .card-5 { background: linear-gradient(135deg, #fa709a 0%, #fee140 100%); }

    /* YANGI: Ikonka uchib ketish animatsiyasi (o‘z joyida qoladi + nusxasi uchadi) */
    .fly-clone {
        position: fixed;
        z-index: 9999;
        pointer-events: none;
        font-size: 5rem;
        opacity: 0;
        animation: flyBoom 1.4s forwards ease-out;
    }
    @keyframes flyBoom {
        0% { transform: translate(-50%, -50%) scale(0.4); opacity: 0.9; }
        60% { transform: translate(var(--tx), var(--ty)) scale(2.2); opacity: 1; }
        100% { transform: translate(var(--tx), var(--ty)) scale(0.8); opacity: 0; }
    }

    .pulse-glow {
        animation: pulseGlow 3s infinite;
    }
    @keyframes pulseGlow {
        0%, 100% { box-shadow: 0 0 20px rgba(102, 126, 234, 0.6); }
        50% { box-shadow: 0 0 40px rgba(102, 126, 234, 0.9); }
    }
</style>
</head>
<body>

<div class="container">
    <h2 class="text-center mb-5 text-primary fw-bold display-5">
        <i class="fas fa-balance-scale fa-bounce me-3"></i> HuquqOnline.uz
        <div class="text-dark fs-3 mt-2">Salom, <strong><?= htmlspecialchars($user_name) ?>!</strong></div>
    </h2>

    <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 row-cols-xl-5 g-5 justify-content-center">

        <!-- 1. HuquqAI – eng zo‘r -->
        <div class="col">
            <button type="button" class="border-0 p-0 w-100 h-100" data-bs-toggle="modal" data-bs-target="#huquqAIModal">
                <div class="card card-1 shadow-lg h-100" onclick="flyIcon(this, 'fa-robot', '#fff')">
                    <div class="card-body pulse-glow">
                        <i class="fas fa-robot card-icon"></i>
                        <h5 class="card-title">HuquqAI</h5>
                        <p class="card-text">24/7 huquqiy maslahat</p>
                    </div>
                </div>
            </button>
        </div>

        <!-- 2. Sud bo‘yicha ariza -->
        <div class="col">
            <a href="ariza.php" class="text-decoration-none">
                <div class="card card-2 shadow-lg h-100" onclick="flyIcon(this, 'fa-file-contract', '#fff')">
                    <div class="card-body">
                        <i class="fas fa-file-contract card-icon"></i>
                        <h5 class="card-title">Sud bo‘yicha ariza</h5>
                        <p class="card-text">82+ tayyor shablon</p>
                    </div>
                </div>
            </a>
        </div>

        <!-- 3. Advokat topish -->
        <div class="col">
            <a href="advokat.php" class="text-decoration-none">
                <div class="card card-3 shadow-lg h-100" onclick="flyIcon(this, 'fa-user-tie', '#fff')">
                    <div class="card-body">
                        <i class="fas fa-user-tie card-icon"></i>
                        <h5 class="card-title">Advokat topish</h5>
                        <p class="card-text">Eng yaxshi mutaxassislar</p>
                    </div>
                </div>
            </a>
        </div>

        <!-- 4. Qonunlar -->
        <div class="col">
            <a href="qonunlar.php" class="text-decoration-none">
                <div class="card card-4 shadow-lg h-100" onclick="flyIcon(this, 'fa-gavel', '#fff')">
                    <div class="card-body">
                        <i class="fas fa-gavel card-icon"></i>
                        <h5 class="card-title">Qonunlar</h5>
                        <p class="card-text">Barcha kodekslar</p>
                    </div>
                </div>
            </a>
        </div>

        <!-- 5. Shaxsiy kabinet -->
        <div class="col">
            <a href="shaxsiy.php" class="text-decoration-none">
                <div class="card card-5 shadow-lg h-100" onclick="flyIcon(this, 'fa-user-circle', '#fff')">
                    <div class="card-body">
                        <i class="fas fa-user-circle card-icon"></i>
                        <h5 class="card-title">Shaxsiy kabinet</h5>
                        <p class="card-text">Ma'lumotlar va tarix</p>
                    </div>
                </div>
            </a>
        </div>

    </div>
</div>

<!-- HuquqAI Modal (avvalgidek qoldirdim) -->
<div class="modal fade" id="huquqAIModal" tabindex="-1">
    <div class="modal-dialog modal-fullscreen">
        <div class="modal-content border-0">
            <div class="modal-header text-white" style="background: linear-gradient(135deg, #667eea, #764ba2);">
                <h4 class="modal-title">HuquqAI – Sizning shaxsiy huquqiy yordamchingiz</h4>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body d-flex flex-column bg-light" style="height: 88vh;">
                <div id="chatMessages" class="flex-grow-1 overflow-auto p-4">
                    <div class="alert alert-info rounded-4 shadow">
                        Salom! Men O‘zbekiston qonunlariga asoslangan sun’iy intellektman.<br>
                        Savolingizni yozing — darrov javob beraman!
                    </div>
                </div>
                <form id="aiForm" class="p-3 bg-white border-top d-flex gap-2">
                    <input type="text" id="aiQuestion" class="form-control form-control-lg rounded-pill" placeholder="Savol..." required>
                    <button type="submit" class="btn btn-primary btn-lg rounded-circle px-4">
                        Send
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
// Ikonka uchib ketadi, lekin asl joyida qoladi!
function flyIcon(card, iconClass, color) {
    const icon = card.querySelector('.card-icon');
    const rect = icon.getBoundingClientRect();

    const clone = document.createElement('i');
    clone.className = iconClass + ' fly-clone';
    clone.style.color = color;
    clone.style.left = rect.left + rect.width / 2 + 'px';
    clone.style.top = rect.top + rect.height / 2 + 'px';

    // Tasodifiy yo‘nalish
    const angle = Math.random() * 360;
    const dist = 500;
    const tx = Math.cos(angle * Math.PI / 180) * dist;
    const ty = Math.sin(angle * Math.PI / 180) * dist - 400;

    clone.style.setProperty('--tx', tx + 'px');
    clone.style.setProperty('--ty', ty + 'px');

    document.body.appendChild(clone);
    setTimeout(() => clone.remove(), 1500);
}
</script>
<script>
    // Formani tanlaymiz
    const aiForm = document.getElementById('aiForm');
    const chatMessages = document.getElementById('chatMessages');
    const aiQuestionInput = document.getElementById('aiQuestion');

    // Form yuborilganda bu funksiya ishlaydi
    aiForm.addEventListener('submit', async function(event) {
        event.preventDefault(); // Sahifani qayta yuklanishining oldini olamiz

        const userQuestion = aiQuestionInput.value.trim();
        if (!userQuestion) return; // Agar savol bo'sh bo'lsa, hech narsa qilmaymiz

        // 1. Foydalanuvchi savolini chatga qo'shamiz
        addMessage('user', userQuestion);
        aiQuestionInput.value = ''; // Input maydonini tozalaymiz

        // 2. AI "o'ylayotgan" degan xabarni ko'rsatamiz
        const thinkingId = addMessage('ai', 'O‘ylayapman...');

        try {
            // 3. Savolni serverga yuboramiz (back-end ga)
            const response = await fetch('ai_backend.php', { // <-- Bu faylni keyin yaratamiz
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({ question: userQuestion })
            });

            if (!response.ok) {
                throw new Error('Serverdan javob olinmadi');
            }

            const data = await response.json();

            // 4. "O'ylayapman..." degan xabarni o'chirib, to'g'ri javobni qo'yamiz
            updateMessage(thinkingId, data.answer);

        } catch (error) {
            // Agar xatolik bo'lsa, xatolik haqida xabar ko'rsatamiz
            console.error('Xatolik:', error);
            updateMessage(thinkingId, 'Xatolik yuz berdi. Iltimos, keyinroq harakat qiling.');
        }
    });

    // Xabarlarni chatga qo'shish uchun yordamchi funksiya
    function addMessage(sender, text) {
        const messageDiv = document.createElement('div');
        const messageId = 'msg-' + Date.now();
        messageDiv.id = messageId;
        
        if (sender === 'user') {
            messageDiv.className = 'alert alert-primary rounded-4 shadow text-start';
            messageDiv.innerHTML = `<strong>Siz:</strong> ${text}`;
        } else {
            messageDiv.className = 'alert alert-secondary rounded-4 shadow text-start';
            messageDiv.innerHTML = `<strong>HuquqAI:</strong> ${text}`;
        }
        
        chatMessages.appendChild(messageDiv);
        chatMessages.scrollTop = chatMessages.scrollHeight; // Engel pastga tushirish
        return messageId;
    }
    
    // Mavjud xabarni yangilash uchun funksiya
    function updateMessage(messageId, newText) {
        const message = document.getElementById(messageId);
        if (message) {
            message.innerHTML = `<strong>HuquqAI:</strong> ${newText}`;
        }
    }
</script>

</body>
</html>