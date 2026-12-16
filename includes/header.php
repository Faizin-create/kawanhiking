<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$judul = $judul ?? "Kawan Hiking";
$css_tambahan = $css_tambahan ?? [];   // contoh: ['css/auth.css']
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($judul) ?> | Kawan Hiking</title>
    <link rel="stylesheet" href="css/style.css">
    <?php foreach ($css_tambahan as $css): ?>
        <link rel="stylesheet" href="<?= htmlspecialchars($css) ?>">
    <?php endforeach; ?>
</head>
<body>
    <header>
        <div class="brand">
            <img src="aset/logo.png" alt="Logo Kawan Hiking" class="logo-img">
            <h2 class="logo">Kawan Hiking</h2>
        </div>
        <button class="menu-toggle" aria-label="Buka menu" aria-expanded="false">&#9776;</button>
        <nav class="navigation">
            <a href="index.php">Beranda</a>
            <a href="trip.html">Trip</a>
            <a href="komunitas.php">Komunitas</a>
            <a href="info-gunung.html">Info Gunung</a>
            <a href="tentang.html">Tentang</a>
            <?php if (isset($_SESSION['user_id'])): ?>
                <a href="profil.php">Profil</a>
                <a href="logout.php" class="btnlogin-popup">Logout</a>
            <?php else: ?>
                <a href="login.php" class="btnlogin-popup">Login</a>
            <?php endif; ?>
        </nav>
    </header>
