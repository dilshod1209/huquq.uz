<?php
require_once 'config/db.php';
if (session_status() == PHP_SESSION_NONE) { session_start(); }
?>

<!DOCTYPE html>
<html lang="uz">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Eng yaxshi advokatlar – HuquqOnline.uz</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<style>
    :root {
        --gold: #c19a6b;
        --dark: #0f172a;
        --gray: #64748b;
        --light: #f8fafc;
    }
    body {
        background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
        font-family: 'Inter', sans-serif;
        color: var(--dark);
    }
    .navbar {
        background: var(--dark) !important;
        padding: 1.2rem 0;
        box-shadow: 0 10px 30px rgba(0,0,0,0.15);
    }
    .navbar-brand {
        font-family: 'Playfair Display', serif;
        font-size: 2.1rem;
        color: var(--gold) !important;
        font-weight: 700;
    }

    .hero {
        background: linear-gradient(135deg, #1e293b 0%, #334155 100%);
        color: white;
        padding: 6rem 0 4rem;
        text-align: center;
    }
    .hero h1 {
        font-family: 'Playfair Display', serif;
        font-size: 3.8rem;
        font-weight: 700;
        letter-spacing: -1px;
    }
    .hero p { font-size: 1.35rem; opacity: 0.95; }

    /* ADVOKAT KARTA – RASMSIZ, HD SIFAT */
    .advokat-item {
        background: white;
        border-radius: 20px;
        padding: 2rem;
        margin-bottom: 1.8rem;
        box-shadow: 0 12px 35px rgba(0,0,0,0.08);
        transition: all 0.4s ease;
        border-left: 6px solid var(--gold);
        position: relative;
        overflow: hidden;
    }
    .advokat-item::before {
        content: '';
        position: absolute;
        left: 0; top: 0; bottom: 0;
        width: 6px;
        background: linear-gradient(to bottom, var(--gold), #d4af37);
    }
    .advokat-item:hover {
        transform: translateY(-10px);
        box-shadow: 0 25px 60px rgba(0,0,0,0.15);
    }

    .rank-number {
        position: absolute;
        top: -15px;
        left: -15px;
        background: var(--gold);
        color: white;
        width: 60px;
        height: 60px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.8rem;
        font-weight: 900;
        box-shadow: 0 10px 30px rgba(193,154,107,0.4);
    }

    .advokat-name {
        font-family: 'Playfair Display', serif;
        font-size: 1.75rem;
        font-weight: 700;
        color: var(--dark);
        margin-bottom: 0.5rem;
    }
    .location {
        color: var(--gold);
        font-weight: 600;
        font-size: 1.1rem;
    }
    .details {
        color: var(--gray);
        font-size: 1.05rem;
        line-height: 1.8;
    }
    .price {
        background: linear-gradient(135deg, var(--gold), #e6c087);
        color: white;
        padding: 10px 25px;
        border-radius: 50px;
        font-weight: 700;
        font-size: 1.2rem;
        display: inline-block;
        margin: 15px 0;
        box-shadow: 0 8px 25px rgba(193,154,107,0.3);
    }
    .telegram-btn {
        background: linear-gradient(45deg, #0088cc, #006ba6);
        color: white !important;
        padding: 14px 32px;
        border-radius: 50px;
        font-weight: 600;
        font-size: 1.1rem;
        text-decoration: none;
        display: inline-block;
        box-shadow: 0 10px 30px rgba(0,136,204,0.4);
        transition: all 0.4s;
    }
    .telegram-btn:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 40px rgba(0,136,204,0.6);
    }
</style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container">
        <a class="navbar-brand" href="dashboard.php">HuquqOnline.uz</a>
        <div class="d-flex gap-3 align-items-center">
            <?php if(isset($_SESSION['ism'])): ?>
                <span class="text-white">Salom, <?= $_SESSION['ism'] ?></span>
                <a href="shaxsiy.php" class="btn btn-outline-light btn-sm">Profil</a>
                <a href="logout.php" class="btn btn-danger btn-sm">Chiqish</a>
            <?php else: ?>
                <a href="login.php" class="btn btn-outline-light">Kirish</a>
            <?php endif; ?>
        </div>
    </div>
</nav>

<!-- Hero -->
<div class="hero">
    <div class="container">
        <h1>Eng yaxshi advokatlar</h1>
        <p>O‘zbekiston bo‘ylab  tanlangan 50+ tajribali advokatlar</p>
    </div>
</div>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-10">

            <?php
            $advokatlar = [
                // Toshkent shahri
                ["Azizov Ulug‘bek",     "+998 99 123-45-67", "azizov_law",      "Toshkent shahri",     18, "2.5–8 mln"],
                ["Saidova Gulnora",     "+998 97 777-88-99", "gulnora_advokat", "Toshkent shahri",     14, "2–6 mln"],
                ["Qurbonova Feruza",    "+998 94 111-22-33", "feruza_qurbon",    "Toshkent shahri",     15, "2.3–7.5 mln"],
                ["Abduqodirov Shavkat","+998 95 222-11-00", "shavkat_abd",     "Toshkent shahri",     23, "3.8–13 mln"],

                // Toshkent viloyati
                ["Xalilova Munisa",     "+998 97 333-22-11", "munisa_xalil",    "Toshkent viloyati",   9,  "1.7–5 mln"],
                ["Qodirov Farrux",      "+998 90 777-88-99", "farrux_adv",      "Toshkent viloyati",   17, "2.8–8.5 mln"],

                // Samarqand
                ["Karimov Rustam",      "+998 90 555-11-22", "rustamkarimov",   "Samarqand viloyati",  20, "3–10 mln"],
                ["Sobirova Laylo",      "+998 94 555-66-77", "laylo_sobirova",  "Samarqand viloyati",  13, "2–6.5 mln"],
                ["Mamatov Bekzod",      "+998 95 999-88-77", "bekzod_mamatov",  "Samarqand viloyati",  19, "3.2–11 mln"],

                // Farg‘ona
                ["To‘xtayeva Madina",   "+998 93 444-33-22", "madina_law",      "Farg‘ona viloyati",   11, "1.5–5 mln"],
                ["Erkinov Botir",       "+998 99 888-77-66", "botir_erkinov",   "Farg‘ona viloyati",   21, "3.2–11 mln"],
                ["Nizomov Doniyor",     "+998 90 666-77-88", "doniyor_nizomov", "Farg‘ona viloyati",   18, "2.7–9 mln"],

                // Andijon
                ["O‘rolov Sardor",      "+998 91 234-56-78", "sardor_adv",      "Andijon viloyati",    16, "2.2–7 mln"],
                ["Nasrullayeva Sevara", "+998 91 333-44-55", "sevara_nas",      "Andijon viloyati",    8,  "1.6–5 mln"],
                ["Sattorov Jamshid",    "+998 99 555-44-33", "jamshid_sattor",  "Andijon viloyati",    20, "3–10 mln"],

                // Namangan
                ["Rahimov Jasur",       "+998 98 111-22-33", "jasur_rahimov",   "Namangan viloyati",   19, "3.5–12 mln"],
                ["Yuldasheva Mohira",   "+998 93 777-88-99", "mohira_yul",      "Namangan viloyati",   11, "1.8–5.5 mln"],

                // Buxoro
                ["Xojayeva Nilufar",    "+998 94 888-99-11", "nilufar_lawyer",  "Buxoro viloyati",     12, "1.8–5.5 mln"],
                ["Tursunov Olim",       "+998 98 444-55-66", "olim_tursunov",   "Buxoro viloyati",     25, "4–15 mln"],
                ["Odilova Saida",       "+998 93 888-99-00", "saida_odilo",     "Buxoro viloyati",     12, "1.8–5.8 mln"],

                // Xorazm
                ["To‘rayev Javlon",     "+998 91 999-00-11", "javlon_turayev",  "Xorazm viloyati",     17, "2.5–8 mln"],

                // Surxondaryo
                ["Rahmonov Temur",      "+998 91 777-66-55", "temur_rahmonov",  "Surxondaryo viloyati",26, "4.5–18 mln"],

                // Qashqadaryo
                ["Mirzayeva Shaxnoza",  "+998 95 666-77-88", "shaxnoza_adv",    "Qashqadaryo viloyati",10, "1.7–5 mln"],

                // Jizzax
                ["Ismoilova Dildora",   "+998 97 222-33-44", "dildora_law",     "Jizzax viloyati",     9,  "1.5–4.5 mln"],

                // Sirdaryo
                ["Hamroyev Ulug‘bek",   "+998 99 888-77-55", "ulugbek_hamroy",  "Sirdaryo viloyati",   14, "2–6.5 mln"],

                // Navoiy
                ["Boboyev Anvar",       "+998 93 999-00-11", "anvar_law",       "Navoiy viloyati",     22, "3–9 mln"],

                // Qoraqalpog‘iston
                ["To‘xtasinov Baxtiyor","+998 91 555-66-77", "baxtiyor_adv",    "Qoraqalpog‘iston",    20, "3–10 mln"],
            ];

            foreach($advokatlar as $index => $a):
            $rank = $index + 1;
            ?>
            <div class="advokat-item position-relative">
                <div class="rank-number"><?= $rank ?></div>
                
                <div class="row align-items-center">
                    <div class="col-lg-8">
                        <h3 class="advokat-name"><?= $a[0] ?></h3>
                        <p class="location mb-2">
                            <i class="fas fa-map-marker-alt"></i> <?= $a[3] ?>
                        </p>
                        <div class="details">
                            <i class="fas fa-briefcase text-gold"></i> <?= $a[4] ?> yil tajriba | 
                            <i class="fas fa-star text-warning"></i> 4.8–5.0 baho | 
                            <i class="fas fa-check-circle text-success"></i> 100+ muvaffaqiyatli ish
                        </div>
                        <div class="price"><?= $a[5] ?> so‘m</div>
                    </div>
                    <div class="col-lg-4 text-lg-end mt-4 mt-lg-0">
                        <div class="mb-3">
                            <a href="tel:<?= str_replace([' ', '-'], '', $a[1]) ?>" class="text-success fs-4">
                                <i class="fas fa-phone"></i> <?= $a[1] ?>
                            </a>
                        </div>
                        <a href="https://t.me/<?= $a[2] ?>" target="_blank" class="telegram-btn">
                            <i class="fab fa-telegram-plane me-2"></i> Telegram orqali yozish
                        </a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<footer class="bg-dark text-white py-5 mt-5">
    <div class="container text-center">
        <h2>HuquqOnline.uz</h2>
        <p class="mb-0 opacity-80">© 2025 – O‘zbekistonning №1 huquqiy platformasi • 1 500 000+ foydalanuvchi</p>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>