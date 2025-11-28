<?php 
require_once 'config/db.php';
ini_set('display_errors', 1);
error_reporting(E_ALL);

$msg = '';
$success = '';

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $ism      = trim($_POST['ism']);
    $familiya = trim($_POST['familiya'] ?? '');
    $telefon  = trim($_POST['telefon']);
    $parol    = password_hash($_POST['parol'], PASSWORD_DEFAULT);

    $telefon_clean = preg_replace('/\D/', '', $telefon);
    if(strlen($telefon_clean) == 9) {
        $telefon_clean = '998' . $telefon_clean;
    } elseif(substr($telefon_clean, 0, 3) !== '998' || strlen($telefon_clean) !== 12) {
        $msg = "Telefon raqam noto‘g‘ri formatda!";
    }

    if(empty($msg)) {
        try {
            $check = $pdo->prepare("SELECT id FROM users WHERE telefon = ?");
            $check->execute([$telefon_clean]);
            if($check->rowCount() > 0) {
                $msg = "Bu telefon bilan allaqachon ro‘yxatdan o‘tilgan!";
            } else {
                $pdo->prepare("INSERT INTO users (ism, familiya, telefon, parol, reg_date) VALUES (?, ?, ?, ?, NOW())")
                    ->execute([$ism, $familiya, $telefon_clean, $parol]);
                $success = "Tabriklaymiz! Hisobingiz yaratildi!";
            }
        } catch(Exception $e) {
            $msg = "Xatolik yuz berdi. Qayta urining.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="uz">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Ro‘yxatdan o‘tish • HuquqOnline.uz</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Inter:wght@400;500;700&display=swap" rel="stylesheet">
<style>
    :root {
        --gold: #c19a6b;
        --dark: #1e293b;
        --light-gold: #f4e8d4;
    }
    body {
        background: linear-gradient(135deg, #1f22c7ff 0%, #8b5cf6 100%);
        font-family: 'Inter', sans-serif;
        min-height: 100vh;
        display: flex;
        align-items: center;
        padding: 20px 0;
    }

    /* Kengaytirilgan karta – endi 600px gacha cho‘ziladi */
    .register-card {
        max-width: 600px;
        width: 100%;
        margin: auto;
        background: rgba(255, 255, 255, 0.98);
        border-radius: 34px;
        overflow: hidden;
        box-shadow: 0 30px 100px rgba(0,0,0,0.25);
        backdrop-filter: blur(20px);
        border: 1px solid rgba(255,255,255,0.3);
        animation: fadeInUp 1s ease-out;
    }
    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(60px); }
        to { opacity: 1; transform: translateY(0); }
    }

    /* Tarozzi – kattaroq va markazda */
    .scale-wrapper {
        text-align: center;
        margin: -80px auto 30px;
        position: relative;
        z-index: 10;
    }
    .scale-icon {
        width: 160px;
        height: 160px;
        background: linear-gradient(135deg, var(--gold), #e6b800);
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 25px 70px rgba(193,154,107,0.6);
        animation: float 6s infinite ease-in-out;
    }
    .scale-icon i {
        font-size: 5.5rem;
        color: white;
    }
    .left-pan, .right-pan {
        position: absolute;
        width: 60px;
        height: 60px;
        background: white;
        border-radius: 50%;
        top: 50%;
        transform: translateY(-50%);
        box-shadow: 0 12px 35px rgba(0,0,0,0.25);
    }
    .left-pan  { left: -40px; animation: swingLeft 4s infinite ease-in-out; }
    .right-pan { right: -40px; animation: swingRight 4s infinite ease-in-out; }

    @keyframes swingLeft {
        0%, 100% { transform: translateY(-50%) rotate(-12deg); }
        50%      { transform: translateY(-50%) rotate(12deg); }
    }
    @keyframes swingRight {
        0%, 100% { transform: translateY(-50%) rotate(12deg); }
        50%      { transform: translateY(-50%) rotate(-12deg); }
    }
    @keyframes float {
        0%, 100% { transform: translateY(0); }
        50%      { transform: translateY(-15px); }
    }

    .title {
        font-family: 'Playfair Display', serif;
        font-size: 3.2rem;
        color: var(--dark);
        text-align: center;
        margin: 20px 0 8px;
        font-weight: 700;
    }
    .subtitle {
        text-align: center;
        color: #64748b;
        font-size: 1.1rem;
        margin-bottom: 40px;
    }

    .form-control, .input-group-text {
        border-radius: 18px !important;
        height: 58px;
        font-size: 1.1rem;
    }
    .form-control {
        border: 2px solid #e2e8f0;
        background: #f8fafc;
        padding: 0 20px;
    }
    .form-control:focus {
        border-color: var(--gold) !important;
        box-shadow: 0 0 0 0.25rem rgba(193,154,107,0.2) !important;
        background: white;
    }
    .input-group-text {
        background: var(--gold);
        color: white;
        font-weight: 600;
        border: none;
    }

    .btn-register {
        background: linear-gradient(135deg, var(--gold), #b8860b);
        border: none;
        border-radius: 18px;
        padding: 18px;
        font-size: 1.35rem;
        font-weight: 700;
        color: white;
        letter-spacing: 1.5px;
        height: 64px;
        transition: all 0.4s;
        box-shadow: 0 10px 30px rgba(193,154,107,0.4);
    }
    .btn-register:hover {
        transform: translateY(-6px);
        box-shadow: 0 20px 50px rgba(193,154,107,0.6);
    }

    .form-label {
        font-weight: 600;
        color: var(--dark);
        margin-bottom: 10px;
        font-size: 1.05rem;
    }

    .alert {
        border-radius: 18px;
        padding: 20px;
        font-size: 1.1rem;
    }

    @media (max-width: 576px) {
        .register-card { max-width: 95%; margin: 20px auto; }
        .scale-icon { width: 130px; height: 130px; }
        .scale-icon i { font-size: 4.5rem; }
        .title { font-size: 2.5rem; }
    }
</style>
</head>
<body>

<div class="container">
    <div class="register-card">
        <div class="px-5 pt-5 pb-4">
            <!-- Tarozzi pallalari bilan -->
            <div class="scale-wrapper">
                <div class="scale-icon">
                    <i class="fas fa-balance-scale"></i>
                </div>
                <div class="left-pan"></div>
                <div class="right-pan"></div>
            </div>

            <h1 class="title">HuquqOnline.uz</h1>
            <p class="subtitle">Ro‘yxatdan o‘tish</p>

            <?php if($success): ?>
                <div class="alert alert-success text-center">
                    <i class="fas fa-check-circle fa-3x mb-3 text-success"></i>
                    <h4><?= $success ?></h4>
                    <a href="login.php" class="btn btn-success btn-lg mt-3 px-5">Kirish</a>
                </div>
            <?php endif; ?>

            <?php if($msg): ?>
                <div class="alert alert-danger text-center">
                    <i class="fas fa-exclamation-triangle me-2"></i> <?= $msg ?>
                </div>
            <?php endif; ?>

            <?php if(!$success): ?>
            <form method="POST" class="mt-4">
                <div class="row g-4">
                    <div class="col-md-6">
                        <label class="form-label">Ism</label>
                        <input type="text" name="ism" class="form-control form-control-lg" 
                               placeholder="Ali" required value="<?= $_POST['ism'] ?? '' ?>">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Familiya</label>
                        <input type="text" name="familiya" class="form-control form-control-lg" 
                               placeholder="Valiyev" value="<?= $_POST['familiya'] ?? '' ?>">
                    </div>
                </div>

                <div class="mt-4">
                    <label class="form-label">Telefon raqam</label>
                    <div class="input-group">
                        <span class="input-group-text">+998</span>
                        <input type="text" name="telefon" class="form-control form-control-lg" 
                               placeholder="90 123 45 67" required maxlength="9" pattern="[0-9]{9}"
                               value="<?= substr(($_POST['telefon'] ?? ''), 3) ?>">
                    </div>
                </div>

                <div class="mt-4">
                    <label class="form-label">Parol</label>
                    <input type="password" name="parol" class="form-control form-control-lg" 
                           placeholder="Kamida 6 ta belgi" required minlength="6">
                </div>

                <button type="submit" class="btn btn-register w-100 mt-5">
                    RO‘YXATDAN O‘TISH
                </button>
            </form>
            <?php endif; ?>

            <div class="text-center mt-5 pb-4">
                <p class="text-muted">
                    Hisobingiz bormi? 
                    <a href="login.php" class="fw-bold" style="color: var(--gold);">Kirish</a>
                </p>
            </div>
        </div>
    </div>

    <div class="text-center mt-4 text-white opacity-75">
        <small>© 2025 HuquqOnline.uz – O‘zbekistonda №1 huquqiy platforma</small>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>