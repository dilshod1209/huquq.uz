<?php 
require_once '../config/db.php'; 
if(!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}
?>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow">
  <div class="container">
    <a class="navbar-brand fw-bold" href="../dashboard.php">
      <i class="fas fa-balance-scale"></i> HuquqOnline.uz
    </a>
    <div class="d-flex align-items-center">
      <span class="text-white me-4">Salom, <?=htmlspecialchars($_SESSION['ism'])?></span>
      <a href="../shaxsiy.php" class="text-white me-3"><i class="fas fa-user-circle fa-lg"></i></a>
      <a href="../logout.php" class="btn btn-outline-light btn-sm">Chiqish</a>
    </div>
  </div>
</nav>
<a href="../ai.php" 
   class="btn btn-warning btn-sm ms-3">
   🤖 AI Yordamchi
</a>


<!-- AI yordamchi -->
<div id="ai-assistant" style="position: fixed; bottom: 20px; right: 20px; z-index: 1000;">
    <div id="ai-button" style="width:60px;height:60px;background:#0d6efd;color:white;border-radius:50%;display:flex;align-items:center;justify-content:center;cursor:pointer;font-size:30px;box-shadow:0 5px 15px rgba(0,0,0,0.3);">
        🤖
    </div>
    <div id="ai-chat" style="display:none; width:350px; max-width:90vw; height:450px; background:white; box-shadow:0 5px 25px rgba(0,0,0,0.3); border-radius:10px; overflow:hidden; flex-direction:column;">
        <div style="background:#0d6efd;color:white;padding:10px;font-weight:bold;">AI Yordamchi <span id="ai-close" style="float:right; cursor:pointer;">✖</span></div>
        <div id="ai-messages" style="flex:1; padding:10px; overflow-y:auto;"></div>
        <input type="text" id="ai-input" placeholder="Savolingizni yozing..." style="border:none;border-top:1px solid #ddd;padding:10px;width:100%;box-sizing:border-box;">
    </div>
</div>

<script>
const aiButton = document.getElementById('ai-button');
const aiChat = document.getElementById('ai-chat');
const aiClose = document.getElementById('ai-close');
const aiMessages = document.getElementById('ai-messages');
const aiInput = document.getElementById('ai-input');

aiButton.onclick = () => { aiChat.style.display = 'flex'; }
aiClose.onclick = () => { aiChat.style.display = 'none'; }

aiInput.addEventListener('keypress', async function(e) {
    if(e.key === 'Enter' && this.value.trim() !== '') {
        const userMsg = this.value.trim();
        aiMessages.innerHTML += `<div style="margin:5px 0;"><strong>Men:</strong> ${userMsg}</div>`;
        this.value = '';

        // AI javobini olish
        const res = await fetch('../ai_request.php', {
            method:'POST',
            headers:{'Content-Type':'application/json'},
            body: JSON.stringify({message: userMsg})
        });
        const data = await res.json();
        aiMessages.innerHTML += `<div style="margin:5px 0;"><strong>AI:</strong> ${data.reply}</div>`;
        aiMessages.scrollTop = aiMessages.scrollHeight;
    }
});
</script>
