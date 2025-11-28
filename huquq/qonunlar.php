<?php
require_once 'config/db.php';
if (session_status() == PHP_SESSION_NONE) { session_start(); }
$user_name = $_SESSION['ism'] ?? 'Mehmon';
?>

<!DOCTYPE html>
<html lang="uz">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>O‘zbekistonning 15 ta Kodeksi – HuquqOnline.uz</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <style>
        body { background-color: #f8f9fa; }
        .card-hover { transition: all 0.3s ease; border: none; border-radius: 16px; overflow: hidden; }
        .card-hover:hover { transform: translateY(-10px); box-shadow: 0 15px 35px rgba(0,0,0,0.12) !important; }
        .card-body { background: white; }
        .icon-box {
            width: 90px; height: 90px;
            background: linear-gradient(135deg, #007bff, #0056b3);
            border-radius: 20px;
            display: flex; align-items: center; justify-content: center;
            margin: 0 auto 20px;
            cursor: pointer; transition: all 0.3s ease;
        }
        .icon-box:hover { transform: scale(1.12); box-shadow: 0 10px 30px rgba(0,123,255,0.5); }
        .icon-box i { font-size: 2.5rem; color: white; }
        .pdf-link { color: #007bff; font-weight: 500; text-decoration: none; }
        .pdf-link:hover { color: #0056b3; text-decoration: underline; }
        .download-btn { background: #28a745; color: white; border: none; padding: 8px 16px; border-radius: 8px; font-size: 0.9rem; margin-top: 10px; display: inline-block; }
        .download-btn:hover { background: #218838; }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="dashboard.php">HuquqOnline.uz</a>
        <div class="d-flex align-items-center gap-3">
            <span class="text-white">Salom, <?= htmlspecialchars($user_name) ?></span>
            <a href="shaxsiy.php" class="btn btn-outline-light btn-sm">Profil</a>
            <a href="logout.php" class="btn btn-outline-light btn-sm">Chiqish</a>
        </div>
    </div>
</nav>

<div class="container py-5">
    <h2 class="text-center mb-3 text-primary fw-bold">
        O‘zbekiston Respublikasining 15 ta asosiy Kodeksi
    </h2>
    <p class="text-center text-muted mb-5">Eng so‘nggi tahrir (2025-yil holatiga)</p>

    <div class="row mb-4">
        <div class="col-lg-6 mx-auto">
            <input type="text" id="searchKodeks" class="form-control form-control-lg rounded-pill shadow-sm" placeholder="Kodeks nomini qidiring...">
        </div>
    </div>

    <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 row-cols-xl-4 g-4" id="kodeksList">
        <?php
        $kodekslar = [
            ["O‘zbekiston Respublikasi Konstitutsiyasi",               "https://lex.uz/docs/-20596",     "fa-landmark"],
            ["Fuqarolik kodeksi",                                      "https://lex.uz/docs/-139111",    "fa-file-contract"],
            ["Jinoyat kodeksi",                                        "https://lex.uz/docs/-111453",    "fa-gavel"],
            ["Jinoyat-protsessual kodeksi",                            "https://lex.uz/docs/-111460",    "fa-scale-balanced"],
            ["Ma'muriy javobgarlik to‘g‘risidagi kodeks",              "https://lex.uz/docs/-97664",     "fa-exclamation-triangle"],
            ["Mehnat kodeksi",                                         "https://lex.uz/docs/-5735892",   "fa-briefcase"],
            ["Oilaviy kodeks",                                         "https://lex.uz/docs/-111455",     "fa-home"],
            ["Soliq kodeksi",                                          "https://lex.uz/docs/-4674902",   "fa-calculator"],
            ["Yer kodeksi",                                            "https://lex.uz/docs/-140977",    "fa-globe"],
            ["Uy-joy kodeksi",                                         "https://lex.uz/docs/-139113",    "fa-building"],
            ["Budjet kodeksi",                                         "https://lex.uz/docs/-4674905",   "fa-money-bill-wave"],
            ["Bojiyxona kodeksi",                                      "https://lex.uz/docs/-4674903",   "fa-truck"],
            ["Suv kodeksi",                                            "https://lex.uz/docs/-140979",    "fa-tint"],
            ["Havo kodeksi",                                           "https://lex.uz/docs/-140981",    "fa-plane"],
            ["O‘rmon kodeksi",                                         "https://lex.uz/docs/-140983",    "fa-tree"]
        ];

        foreach($kodekslar as $k): ?>
        <div class="col kodeks-item">
            <div class="card h-100 card-hover shadow-sm">
                <div class="card-body text-center py-5 px-4">
                    <div class="icon-box" onclick="window.open('<?= $k[1] ?>', '_blank')">
                        <i class="fas <?= $k[2] ?>"></i>
                    </div>
                    <h5 class="card-title mb-3"><?= $k[0] ?></h5>
                    <div>
                        <a href="<?= $k[1] ?>" target="_blank" class="pdf-link">
                            Rasmiy matnni ochish
                        </a>
                        <br>
                        <a href="<?= $k[1] ?>?print=1" download class="btn download-btn mt-2">
                            Yuklab olish
                        </a>
                    </div>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>

<script>
document.getElementById('searchKodeks').addEventListener('input', function() {
    const query = this.value.toLowerCase().trim();
    document.querySelectorAll('.kodeks-item').forEach(item => {
        const title = item.querySelector('.card-title').textContent.toLowerCase();
        item.style.display = title.includes(query) ? '' : 'none';
    });
});
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>