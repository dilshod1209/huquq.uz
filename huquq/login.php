<?php 
require_once 'config/db.php';
$msg = '';
if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $tel = preg_replace('/\D/', '', $_POST['telefon']);
    $tel = strlen($tel)==9 ? '998'.$tel : $tel;

    $stmt = $pdo->prepare("SELECT * FROM users WHERE telefon = ?");
    $stmt->execute([$tel]);
    $user = $stmt->fetch();

    if($user && password_verify($_POST['parol'], $user['parol'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['ism'] = $user['ism'];
        header("Location: dashboard.php");
        exit();
    } else $msg = "Telefon yoki parol xato";
}
?>

<!DOCTYPE html>
<html lang="uz">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Kirish • HuquqOnline.uz</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
<style>
    body {
        background: linear-gradient(135deg, #e3f2fd 0%, #bbdefb 100%);
        min-height: 100vh;
        font-family: 'Segoe UI', Tahoma, sans-serif;
        display: flex;
        align-items: center;
        padding: 30px 15px;
    }

    .login-card {
        max-width: 460px;
        width: 100%;
        margin: auto;
        background: white;
        border-radius: 28px;
        box-shadow: 0 25px 70px rgba(33,150,243,0.18);
        overflow: hidden;
    }

    /* LOGO – SEN YUBORGAN RASMGA 100% MOS */
    .logo-header {
        background: #bbdefb;
        padding: 40px 30px;
        text-align: center;
    }
    .logo-wrapper {
        display: inline-flex;
        align-items: center;
        gap: 18px;
        background: rgba(255,255,255,0.7);
        padding: 16px 32px;
        border-radius: 20px;
        backdrop-filter: blur(10px);
    }
    .logo-icon {
        font-size: 3.2rem;
        color: #1976d2;
    }
    .logo-text {
        font-size: 2.4rem;
        font-weight: 700;
        color: #1976d2;
        letter-spacing: -0.5px;
        margin: 0;
    }

    .form-area {
        padding: 50px 40px 60px;
    }

    .form-control {
        height: 58px;
        border-radius: 16px;
        border: 2px solid #e3f2fd;
        font-size: 1.1rem;
        padding: 0 20px;
    }
    .form-control:focus {
        border-color: #1976d2;
        box-shadow: 0 0 0 4px rgba(25,118,210,0.15);
    }

    .input-group-text {
        background: #1976d2;
        color: white;
        border-radius: 16px 0 0 16px;
        font-weight: 600;
    }

    .btn-login {
        height: 60px;
        border-radius: 16px;
        background: #1976d2;
        border: none;
        font-size: 1.25rem;
        font-weight: 600;
        color: white;
    }
    .btn-login:hover {
        background: #1565c0;
        transform: translateY(-2px);
    }

    .register-link {
        color: #1976d2;
        font-weight: 600;
        text-decoration: none;
    }
    .register-link:hover {
        text-decoration: underline;
    }
</style>
</head>
<body>

<div class="login-card">
    <!-- LOGO – SEN YUBORGAN RASMGA TO‘LIQ MOS -->
    <div class="logo-header">
        <div class="logo-wrapper">
            <i class="fas fa-balance-scale logo-icon"></i>
            <h1 class="logo-text">HuquqOnline.uz</h1>
        </div>
    </div>

    <div class="form-area">
        <?php if($msg): ?>
            <div class="alert alert-danger rounded-4 text-center py-3 mb-4">
                <?= $msg ?>
            </div>
        <?php endif; ?>

        <form method="POST">
            <div class="mb-4">
                <label class="form-label fw-600">Telefon raqam</label>
                <div class="input-group">
                    <span class="input-group-text">+998</span>
                    <input type="text" name="telefon" class="form-control form-control-lg" 
                           placeholder="90 123 45 67" required maxlength="9" pattern="[0-9]{9}">
                </div>
            </div>

            <div class="mb-4">
                <label class="form-label fw-600">Parol</label>
                <input type="password" name="parol" class="form-control form-control-lg" 
                       placeholder="Parolni kiriting" required minlength="6">
            </div>

            <button type="submit" class="btn btn-login w-100">
                KIRISH
            </button>
        </form>

        <div class="text-center mt-4">
            <p class="mb-0">
                Hisobingiz yo‘qmi? 
                <a href="register.php" class="register-link">Ro‘yxatdan o‘tish</a>
            </p>
        </div>

        <div class="text-center mt-5 text-muted small">
            © 2025 HuquqOnline.uz
        </div>
    </div>
</div>

</body>
</html>