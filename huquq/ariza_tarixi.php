<!-- ariza_tarixi.php -->
<?php require_once 'config/db.php'; session_start(); if(!$_SESSION['user_id']) header('Location: login.php'); ?>
<!DOCTYPE html><html lang="uz"><head><meta charset="UTF-8"><title>Arizalar tarixi</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body class="bg-light">
<div class="container py-5">
    <h2 class="text-center mb-4">Mening arizalarim</h2>
    <table class="table table-hover">
        <thead class="table-primary"><tr><th>ID</th><th>Turi</th><th>Mavzu</th><th>Sana</th><th>Status</th></tr></thead>
        <tbody>
        <?php
        $stmt = $pdo->prepare("SELECT a.*, t.nom FROM arizalar a LEFT JOIN ariza_turlari t ON a.tur_id=t.id WHERE a.user_id=? ORDER BY id DESC");
        $stmt->execute([$_SESSION['user_id']]);
        foreach($stmt as $r): ?>
            <tr><td><?= $r['id'] ?></td><td><?= $r['nom']??$r['tur_id'] ?></td><td><?= $r['mavzu'] ?></td><td><?= $r['sana'] ?></td><td class="text-success fw-bold"><?= $r['status'] ?></td></tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
</body></html>