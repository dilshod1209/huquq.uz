<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
session_start();
if(isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="uz">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>HuquqOnline.uz</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body class="bg-gradient bg-primary min-vh-100 d-flex align-items-center">
<div class="container">
  <div class="row justify-content-center">
    <div class="col-md-5">
      <div class="card shadow-lg border-0 rounded-4">
        <div class="card-body p-5 text-center">
          <i class="fas fa-balance-scale fa-4x text-primary mb-4"></i>
          <h2 class="fw-bold text-primary">HuquqOnline.uz</h2>
          <p class="text-muted mb-4">Onlayn huquqiy yordam platformasi</p>
          <a href="login.php" class="btn btn-primary btn-lg w-100 mb-3">Kirish</a>
          <a href="register.php" class="btn btn-outline-primary btn-lg w-100">Ro‘yxatdan o‘tish</a>
        </div>
      </div>
    </div>
  </div>
</div>
</body>
</html>