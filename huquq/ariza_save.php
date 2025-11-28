<?php
session_start();
require_once "config/db.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // POST orqali kelgan ma'lumotlar
    $familiya = $_POST['familiya'];
    $ism = $_POST['ism'];
    $otch = $_POST['otch'];
    $manzil = $_POST['manzil'];
    $tel = $_POST['tel'];
    $javobgar = $_POST['javobgar'];
    $javobgar_manzil = $_POST['javobgar_manzil'];
    $tur = $_POST['tur'];
    $matn = $_POST['full_ariza'];
    $summa = $_POST['summa'] ?? 0;

    $user_id = $_SESSION['user_id'];

    // SQL yozish
    $sql = "INSERT INTO arizalar (user_id, familiya, ism, otch, manzil, tel, javobgar, javobgar_manzil, tur, matn, summa)
            VALUES (:user_id, :familiya, :ism, :otch, :manzil, :tel, :javobgar, :javobgar_manzil, :tur, :matn, :summa)";
    
    $stmt = $pdo->prepare($sql);

    $ok = $stmt->execute([
        ':user_id' => $user_id,
        ':familiya' => $familiya,
        ':ism' => $ism,
        ':otch' => $otch,
        ':manzil' => $manzil,
        ':tel' => $tel,
        ':javobgar' => $javobgar,
        ':javobgar_manzil' => $javobgar_manzil,
        ':tur' => $tur,
        ':matn' => $matn,
        ':summa' => $summa
    ]);

    if ($ok) {
        echo "<script>alert('Ariza muvaffaqiyatli saqlandi!'); window.location='ariza.php';</script>";
    } else {
        echo "<script>alert('Xatolik: saqlanmadi!'); history.back();</script>";
    }
}
?>
