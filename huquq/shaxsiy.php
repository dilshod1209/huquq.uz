<?php
session_start();
require_once 'config/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

$arizalar = $pdo->prepare("SELECT * FROM arizalar1 WHERE user_id = ? ORDER BY created_at DESC");
$arizalar->execute([$user_id]);
?>

<!DOCTYPE html>
<html lang="uz">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Shaxsiy kabinet • HuquqOnline.uz</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
<style>
    :root {
        --primary: #1976d2;
        --gold: #d4af37;
        --light: #f8f9fa;
    }
    body {
        background: linear-gradient(135deg, #e3f2fd 0%, #bbdefb 100%);
        min-height: 100vh;
        font-family: 'Segoe UI', Tahoma, sans-serif;
    }

    .navbar-brand {
        font-weight: 700;
        font-size: 1.5rem;
    }
    .navbar-brand i {
        color: white;
        font-size: 1.7rem;
        margin-right: 10px;
    }

    .card {
        border: none;
        border-radius: 20px;
        box-shadow: 0 10px 30px rgba(25,118,210,0.12);
        transition: all 0.3s;
    }
    .card:hover {
        transform: translateY(-8px);
        box-shadow: 0 20px 50px rgba(25,118,210,0.2);
    }

    .profile-card {
        background: white;
        border-radius: 24px;
        overflow: hidden;
    }
    .profile-header {
        background: linear-gradient(135deg, var(--primary), #42a5f5);
        color: white;
        padding: 40px 30px;
        text-align: center;
    }
    .avatar {
        width: 100px;
        height: 100px;
        background: var(--gold);
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 2.8rem;
        color: white;
        margin-bottom: 15px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.2);
    }

    .ariza-item {
        background: white;
        border-radius: 18px;
        padding: 20px;
        margin-bottom: 16px;
        border-left: 5px solid var(--primary);
        transition: all 0.3s;
    }
    .ariza-item:hover {
        border-left-color: var(--gold);
        transform: translateX(8px);
    }

    .status-yangi {
        background: #fff3cd;
        color: #856404;
    }
    .status-qabul {
        background: #d1ecf1;
        color: #0c5460;
    }
    .status-jarayonda {
        background: #d4edda;
        color: #155724;
    }
    .status-yakunlangan {
        background: #f8d7da;
        color: #721c24;
    }

    .btn-download {
        background: var(--gold);
        color: white;
        border: none;
        padding: 8px 16px;
        border-radius: 12px;
        font-size: 0.9rem;
        transition: all 0.3s;
    }
    .btn-download:hover {
        background: #c19a6b;
        transform: scale(1.05);
    }

    footer {
        background: rgba(25,118,210,0.05);
        padding: 30px 0;
        margin-top: 80px;
    }
</style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-lg">
    <div class="container">
        <a class="navbar-brand" href="dashboard.php">
            <i class="fas fa-balance-scale"></i>
            HuquqOnline.uz
        </a>
        <div class="d-flex align-items-center gap-3">
            <span class="text-white fw-medium">Salom, <?php echo htmlspecialchars($user['ism']); ?>!</span>
            <a href="logout.php" class="btn btn-outline-light btn-sm">
                <i class="fas fa-sign-out-alt"></i> Chiqish
            </a>
        </div>
    </div>
</nav>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-9">

            <div class="profile-card mb-5">
                <div class="profile-header">
                    <div class="avatar">
                        <?php echo strtoupper(substr($user['ism'], 0, 1)); ?>
                    </div>
                    <h3 class="mb-1"><?php echo htmlspecialchars($user['ism']); ?> <?php echo htmlspecialchars($user['familiya']); ?></h3>
                    <p class="mb-0 opacity-90">Shaxsiy kabinet</p>
                </div>
                <div class="p-4">
                    <div class="row text-muted">
                        <div class="col-md-6 mb-3">
                            <strong><i class="fas fa-phone"></i> Telefon:</strong> +<?php echo htmlspecialchars($user['telefon']); ?>
                        </div>
                        <div class="col-md-6 mb-3">
                            <strong><i class="far fa-calendar"></i> Ro'yxatdan o'tgan:</strong>
                            <?php echo date("d.m.Y", strtotime($user['created_at'] ?? $user['reg_date'])); ?>
                        </div>
                    </div>
                </div>
            </div>

            <h4 class="mb-4 text-primary fw-bold">
                <i class="fas fa-file-alt"></i> Yuborilgan arizalar
            </h4>

            <?php if ($arizalar->rowCount() > 0): ?>
                <?php while($a = $arizalar->fetch()): ?>
                    <div class="ariza-item">
                        <div class="d-flex justify-content-between align-items-start">
                            <div class="flex-grow-1">
                                <h6 class="mb-1 text-dark fw-bold">
                                    Ariza #<?php echo htmlspecialchars($a['id']); ?> 
                                    (Turi: <?php echo htmlspecialchars($a['tur'] ?? 'Noma\'lum'); ?>)
                                </h6>
                                <small class="text-muted">
                                    <i class="far fa-clock"></i>
                                    <?php echo date("d.m.Y H:i", strtotime($a['created_at'])); ?>
                                </small>
                                <?php 
                                $status = $a['status'] ?? 'yangi';
                                $statusClass = 'status-yangi';
                                if ($status == 'qabul') $statusClass = 'status-qabul';
                                elseif ($status == 'jarayonda') $statusClass = 'status-jarayonda';
                                elseif ($status == 'yakunlangan') $statusClass = 'status-yakunlangan';
                                ?>
                                <span class="badge rounded-pill ms-3 <?php echo $statusClass; ?>">
                                    <?php echo ucfirst(htmlspecialchars($status)); ?>
                                </span>
                            </div>

                            <a href="download_ariza.php?id=<?php echo $a['id']; ?>" 
                               class="btn btn-download btn-sm" 
                               title="PDF yuklab olish">
                                <i class="fas fa-download"></i> PDF
                            </a>
                        </div>

                        <?php if (!empty($a['matn'])): ?>
                            <p class="mt-3 mb-0 text-muted small">
                                <?php echo nl2br(htmlspecialchars(substr($a['matn'], 0, 150))); ?>
                                <?php echo strlen($a['matn']) > 150 ? '...' : ''; ?>
                            </p>
                        <?php endif; ?>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="text-center py-5">
                    <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                    <p class="text-muted">Hozircha hech qanday ariza yuborilmagan</p>
                    <a href="ariza.php" class="btn btn-primary mt-3">
                        <i class="fas fa-plus"></i> Yangi ariza yuborish
                    </a>
                </div>
            <?php endif; ?>

        </div>
    </div>
</div>

<footer class="text-center">
    <div class="container">
        <p class="mb-0">
            <strong>HuquqOnline.uz</strong> – O'zbekistonda №1 onlayn huquqiy yordam platformasi
        </p>
        <small class="text-muted">© 2025 Barcha huquqlar himoyalangan</small>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>