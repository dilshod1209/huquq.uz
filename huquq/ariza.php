<?php
// Baza ulanishini yuklash
require_once 'config/db.php';

// Agar foydalanuvchi tizimga kirmagan bo'lsa, yo'naltirish
if(!isset($_SESSION['user_id'])) { header("Location: login.php"); exit; }

$telefon = $_SESSION['telefon'] ?? '';
$success_message = ''; // Muvaffaqiyat xabari
$error_message = '';   // Xato xabari

// --- MA'LUMOTLARNI BAZAGA YUBORISH (INSERT) QISMI ---
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // 1. POST ma'lumotlarni tozalash va olish
    // Eslatma: Viloyat va Tuman jadval ustunlarida bo'lmasa-da, ularni tekshirish va PDF uchun olamiz.
    $viloyat = $_POST['viloyat'] ?? '';
    $tuman = $_POST['tuman'] ?? '';
    $familiya = $_POST['familiya'] ?? '';
    $ism = $_POST['ism'] ?? '';
    $otch = $_POST['otch'] ?? '';
    $manzil = $_POST['manzil'] ?? '';
    $tel = $_POST['tel'] ?? '';
    $javobgar = $_POST['javobgar'] ?? '';
    $javobgar_manzil = $_POST['javobgar_manzil'] ?? '';
    $tur_id = $_POST['tur'] ?? '';       // Jadvaldagi 'tur' ustuniga mos
    $matn = $_POST['full_ariza'] ?? '';  // Jadvaldagi 'matn' ustuniga mos
    $summa = $_POST['summa'] ?? 0;
    
    // Foydalanuvchi IDsi va Sanalar
    $user_id = $_SESSION['user_id'];
    $hozirgi_vaqt = date('Y-m-d H:i:s');
    
    try {
        // !!! INSERT INTO arizalar1 jadvaliga to'g'irlangan ustunlar ro'yxati !!!
        $sql = "INSERT INTO arizalar1 (user_id, familiya, ism, otch, manzil, tel, javobgar, javobgar_manzil, tur, matn, summa, created_at, sana) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        
        $stmt = $pdo->prepare($sql);
        
        // Qiymatlarni xavfsiz tarzda bajarish. Tartibi SQL so'roviga qat'iy mos bo'lishi kerak.
        $stmt->execute([
            $user_id, $familiya, $ism, $otch, $manzil, $tel, $javobgar, $javobgar_manzil, 
            $tur_id, $matn, $summa, $hozirgi_vaqt, $hozirgi_vaqt // created_at va sana uchun bir xil vaqt
        ]);
        
        $success_message = "Da'vo arizasi ma'lumotlar bazasiga muvaffaqiyatli **YUBORILDI**!";
        
        // Muvaffaqiyatli yuborilgandan so'ng formani tozalash
        $_POST = [];
        
    } catch (PDOException $e) {
        $error_message = "Ma'lumotlarni yuborishda Xatolik yuz berdi: " . $e->getMessage();
    }
}
// --- YUBORISH QISMI TUGADI ---

// TO‘LIQ VILOYAT-TUMANLAR (O‘zbekiston 2025)
$viloyatlar = [
    "Toshkent shahri" => ["Bektemir","Chilonzor","Mirobod","Mirzo Ulug‘bek","Olmazor","Sergeli","Shayxontohur","Uchtepa","Yakkasaroy","Yunusobod","Yangihayot"],
    "Andijon viloyati" => ["Andijon sh.","Andijon t.","Asaka","Baliqchi","Buloqboshi","Jalaquduq","Izboskan","Marhamat","Oltinko‘l","Paxtaobod","Qo‘rg‘ontepa","Shahrixon","Ulug‘nor","Xo‘jaobod"],
    "Buxoro viloyati" => ["Buxoro sh.","Buxoro t.","G‘ijduvon","Kogon","Olot","Peshku","Romitan","Shofirkon","Vobkent","Jondor","Qorako‘l","Qorovulbozor"],
    "Farg‘ona viloyati" => ["Farg‘ona sh.","Farg‘ona t.","Beshariq","Bog‘dod","Dang‘ara","Furqat","Quva","Rishton","So‘x","Toshloq","Uchko‘prik","O‘zbekiston","Oltiariq","Qo‘qon sh.","Marg‘ilon sh."],
    "Jizzax viloyati" => ["Jizzax sh.","Arnasoy","Baxmal","Do‘stlik","Forish","G‘allaorol","Mirzacho‘l","Zomin","Zarbdor","Zafarobod","Paxtakor","Dashtobod"],
    "Xorazm viloyati" => ["Urganch sh.","Urganch t.","Xiva","Bog‘ot","Gurlan","Xonqa","Yangibozor","Yangiariq","Qo‘shko‘pir","Shovot","Hazorasp"],
    "Namangan viloyati" => ["Namangan sh.","Namangan t.","Chortoq","Chust","Kosonsoy","Norin","Pop","To‘raqo‘rg‘on","Uchqo‘rg‘on","Yangiqo‘rg‘on","Uychi","Davlatobod"],
    "Navoiy viloyati" => ["Navoiy sh.","Zarafshon sh.","Karmana","Konimex","Nurota","Tomdi","Uchquduq","Xatirchi","Navbahor","Kanimeh"],
    "Qashqadaryo viloyati" => ["Qarshi sh.","Qarshi t.","Dehqonobod","G‘uzor","Kasbi","Kitob","Koson","Mirishkor","Muborak","Nishon","Shahrisabz","Yakkabog‘","Chiroqchi","Kamashi"],
    "Samarqand viloyati" => ["Samarqand sh.","Samarqand t.","Bulung‘ur","Ishtixon","Kattaqo‘rg‘on","Narpay","Oqdaryo","Payariq","Pastdarg‘om","Urgut","Toyloq","Jomboy","Qo‘shrabot"],
    "Sirdaryo viloyati" => ["Guliston sh.","Guliston t.","Boyovut","Mirzaobod","Sardoba","Sayxunobod","Sirdaryo","Oqdaryo","Xovos"],
    "Surxondaryo viloyati" => ["Termiz sh.","Termiz t.","Angor","Boysun","Denov","Jarqo‘rg‘on","Qumqo‘rg‘on","Sherobod","Uzun","Bandixon","Muzrabot","Sariosiyo","Altinsoy"],
    "Toshkent viloyati" => ["Chirchiq","Angren","Olmaliq","Bekobod","Ohangaron","Yangiyo‘l","Oqqo‘rg‘on","Parkent","Zangiota","Yuqori Chirchiq","Bo‘stonliq","Bo‘ka","Qibray","Toshkent t.","Chinoz","O‘rtachirchiq"],
    "Qoraqalpog‘iston Respublikasi" => ["Nukus sh.","Amudaryo","Beruniy","Kegeyli","Qo‘ng‘irot","Qorao‘zak","Taxtako‘pir","Xo‘jayli","Chimboy","Ellikqal‘a","Turtkul","Qanliko‘l","Muynoq","Nukus t."]
];

$shablonlar = json_decode(file_get_contents('shablonlar.json'), true);
?>

<!DOCTYPE html>
<html lang="uz">
<head>
    <meta charset="UTF-8">
    <title>Da’vo arizasi – HuquqOnline.uz</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <style>
        :root { --gold:#c19a6b; --dark:#0d1b2a; }
        body { background:#f4f6f9; font-family:'Times New Roman',serif; }
        .card { max-width:1000px; margin:20px auto; border-radius:20px; overflow:hidden; box-shadow:0 15px 50px rgba(0,0,0,0.2); }
        .header { background:linear-gradient(135deg,var(--dark),#1e293b); color:white; padding:2rem; text-align:center; }
        .header h1 { font-size:2.5rem; }
        .form-control, .form-select {
            border:none; border-bottom:2px solid #ddd; border-radius:0;
            font-size:1.15rem; padding:10px 5px; background:transparent;
        }
        .form-control:focus, .form-select:focus {
            border-bottom:3px solid var(--gold); box-shadow:none; background:#fff8f0;
        }
        textarea { height:280px !important; resize:none; font-size:1.22rem; line-height:1.9; }
        .btn-pdf { background:linear-gradient(45deg,#dc2626,#ef4444); color:white; padding:16px 50px; border-radius:50px; font-size:1.4rem; font-weight:bold; box-shadow:0 10px 30px rgba(220,38,38,0.4); }
        .btn-pdf:hover { transform:translateY(-5px); box-shadow:0 15px 40px rgba(220,38,38,0.6); }
        .boj { background:var(--dark); color:white; padding:18px; border-radius:12px; font-size:1.8rem; }
    </style>
</head>
<body>

<div class="card">
    <div class="header">
        <h1>O‘ZBEKISTON RESPUBLIKASI</h1>
        <h2 class="display-6 fw-bold">DA’VO ARIZASI</h2>
        <p class="lead">Rasmiy sud hujjati – 100% qabul qilinadi</p>
    </div>

    <div class="p-4">
        
        <?php if ($success_message): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <strong>Muvaffaqiyatli!</strong> <?= $success_message ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        <?php endif; ?>

        <?php if ($error_message): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <strong>Xatolik!</strong> <?= $error_message ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        <?php endif; ?>
        
        <form method="POST" id="arizaForm">
            
            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <label class="fw-bold text-primary">Viloyat / Respublika</label>
                    <select class="form-select" id="viloyat" name="viloyat" onchange="loadTumanlar()" required>
                        <option value="">Tanlang</option>
                        <?php foreach($viloyatlar as $v => $t): ?>
                            <option value="<?=htmlspecialchars($v)?>"><?=htmlspecialchars($v)?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="fw-bold text-primary">Tuman / Shahar</label>
                    <select class="form-select" id="tuman" name="tuman" required>
                        <option value="">Avval viloyatni tanlang</option>
                    </select>
                </div>
            </div>

            <div class="border-bottom pb-4 mb-4">
                <h4 class="text-primary mb-3">DA’VOGAR</h4>
                <div class="row g-3">
                    <div class="col-md-4"><input type="text" name="familiya" class="form-control" placeholder="Familiya" required></div>
                    <div class="col-md-4"><input type="text" name="ism" class="form-control" placeholder="Ism" required></div>
                    <div class="col-md-4"><input type="text" name="otch" class="form-control" placeholder="Otasining ismi" required></div>
                    <div class="col-12"><input type="text" name="manzil" class="form-control" placeholder="To‘liq manzil (ko‘cha, uy, xonadon)" required></div>
                    <div class="col-12"><input type="text" name="tel" class="form-control" value="<?= $telefon ?>" placeholder="Telefon raqami" required></div>
                </div>
            </div>

            <div class="border-bottom pb-4 mb-4">
                <h4 class="text-primary mb-3">JAVOBGAR</h4>
                <input type="text" name="javobgar" class="form-control mb-3" placeholder="Tashkilot nomi yoki F.I.O." required>
                <input type="text" name="javobgar_manzil" class="form-control" placeholder="Javobgar manzili" required>
            </div>

            <div class="mb-4">
                <label class="fw-bold text-primary fs-5">Ariza turi (82 ta)</label>
                <select name="tur" id="tur" class="form-select form-select-lg" onchange="loadShablon()" required>
                    <option value="">Tanlang...</option>
                    <?php
                    // Ariza turlarini bazadan yuklash
                    $stmt = $pdo->query("SELECT id, nom FROM ariza_turlari ORDER BY id");
                    while($r = $stmt->fetch()) {
                        echo "<option value='{$r['id']}'>{$r['id']}. {$r['nom']}</option>";
                    }
                    ?>
                </select>
            </div>

            <div class="mb-4">
                <textarea name="full_ariza" id="full_ariza" class="form-control" rows="10"
                            placeholder="Ariza turi tanlansa – avtomatik to‘ldiriladi..." required></textarea>
            </div>

            <div class="row align-items-center mb-5">
                <div class="col-lg-8">
                    <strong>SUDDAN SO‘RAYMAN:</strong><br>
                    1. Javobgardan <input type="number" name="summa" id="summa" class="border-0 border-bottom border-dark text-center" style="width:180px;" placeholder="0"> so‘m undirib berish<br>
                    2. Davlat boji va xarajatlarni javobgardan undirish
                </div>
                <div class="col-lg-4 text-center">
                    <div class="boj" id="boj">0 so‘m</div>
                    <small>Davlat boji</small>
                </div>
            </div>

            <div class="text-center">
                <button type="submit" class="btn btn-success btn-lg px-5 me-3">Yuborish</button>
                <button type="button" id="pdfBtn" class="btn btn-pdf btn-lg px-5">PDF YUKLASH</button>
            </div>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script>
const viloyatlar_data = <?= json_encode($viloyatlar, JSON_UNESCAPED_UNICODE) ?>;
const shablonlar = <?= json_encode($shablonlar, JSON_UNESCAPED_UNICODE) ?>;
const initialSumma = parseInt(document.getElementById('summa')?.value) || 0;


function loadTumanlar() {
    const vil = document.getElementById('viloyat').value;
    const t = document.getElementById('tuman');
    t.innerHTML = '<option value="">Tuman/shahar tanlang</option>';
    if(!vil) return;
    const tumanlar = viloyatlar_data[vil] || [];
    tumanlar.forEach(n => t.add(new Option(n, n)));
}

function loadShablon() {
    const tur = document.getElementById('tur').value;
    const txt = document.getElementById('full_ariza');
    
    if(!tur || !shablonlar[tur]) { 
        if (!txt.value.trim()) {
            txt.value = '';
        }
        return; 
    }

    let matn = shablonlar[tur].shablon;
    const f = document.querySelector('[name="familiya"]').value.trim();
    const i = document.querySelector('[name="ism"]').value.trim();
    const o = document.querySelector('[name="otch"]').value.trim();
    const ismFull = [f,i,o].filter(x=>x).join(' ') || '[F.I.O]';

    matn = matn.replace(/{ism}/g, ismFull);
    matn = matn.replace(/{javobgar}/g, document.querySelector('[name="javobgar"]').value || '[JAVOBGAR]');
    matn = matn.replace(/{manzil}/g, document.querySelector('[name="manzil"]').value || '[MANZIL]');
    
    txt.value = matn;
}

function calculateBoj(summa) {
    const s = parseInt(summa) || 0;
    let boj = 0;
    
    if (s > 0) {
        boj = s <= 1000000 ? 50000 : (s <= 10000000 ? s * 0.05 : s * 0.04);
    }
    
    document.getElementById('boj').textContent = boj.toLocaleString('uz-UZ') + " so‘m";
}


document.getElementById('summa')?.addEventListener('input', e => {
    calculateBoj(e.target.value);
});

document.addEventListener('DOMContentLoaded', () => {
    calculateBoj(initialSumma);
});

document.getElementById('pdfBtn').addEventListener('click', () => {
    // PDF Yaratish funksiyasi
    const { jsPDF } = window.jspdf;
    const doc = new jsPDF('p', 'mm', 'a4');
    doc.setFont("times");
    doc.setFontSize(12);

    const vil = document.getElementById('viloyat').selectedOptions[0]?.text || "________";
    const tuman = document.getElementById('tuman').value || "________";

    doc.setFontSize(16);
    doc.text("O'ZBEKISTON RESPUBLIKASI", 105, 20, {align:'center'});
    doc.text(`${vil} ${tuman} FUQAROLIK ISHLARI BO‘YICHA SUDIGA`, 105, 30, {align:'center'});
    doc.setFontSize(14);
    doc.text("DA’VO ARIZASI", 105, 50, {align:'center'});

    let y = 70;
    const lines = [
        `Da’vogar: ${document.querySelector('[name="familiya"]').value} ${document.querySelector('[name="ism"]').value} ${document.querySelector('[name="otch"]').value}`,
        `Manzili: ${document.querySelector('[name="manzil"]').value}`,
        `Tel: ${document.querySelector('[name="tel"]').value}`,
        ``,
        `Javobgar: ${document.querySelector('[name="javobgar"]').value}`,
        `Manzili: ${document.querySelector('[name="javobgar_manzil"]').value}`,
        ``,
        document.getElementById('full_ariza').value
    ];

    doc.setFontSize(12);
    lines.forEach(line => {
        if (y > 270) { doc.addPage(); y = 20; }
        const split = doc.splitTextToSize(line, 170);
        split.forEach(l => { doc.text(l, 20, y); y += 7; });
    });

    doc.text(`Sana: ${new Date().toLocaleDateString('uz-UZ')}`, 150, y + 20);
    doc.save("Davo_Arizasi_" + Date.now() + ".pdf");
});
</script>
</body>
</html>