<?php
// Mulai sesi hanya jika belum aktif agar status pengguna tersedia di header.
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Nilai default kalau halaman tidak mengisi judul / CSS tambahan
$judul        = $judul ?? "Kawan Hiking";
$css_tambahan = $css_tambahan ?? [];   // contoh: ['css/auth.css']

// Tentukan menu aktif berdasarkan nama file halaman yang sedang dibuka.
$halamanAktif = basename(parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH) ?: '');
$aktif = function ($halaman) use ($halamanAktif) {
    return $halamanAktif === $halaman ? ' class="aktif" aria-current="page"' : '';
};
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
    <!-- Muat Ionicons agar elemen <ion-icon> pada halaman dapat ditampilkan. -->
    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
</head>
<body>
<header>
    <div class="brand">
        <img src="aset/logo.png" alt="Logo Kawan Hiking" class="logo-img">
        <h2 class="logo">Kawan Hiking</h2>
    </div>

    <button class="menu-toggle" aria-label="Buka menu" aria-expanded="false">&#9776;</button>

    <nav class="navigation">
        <a href="index.php"<?php echo $aktif('index.php'); ?>>Beranda</a>
        <a href="trip.html"<?php echo $aktif('trip.html'); ?>>Trip</a>
        <a href="komunitas.php"<?php echo $aktif('komunitas.php'); ?>>Komunitas</a>
        <a href="info-gunung.html"<?php echo $aktif('info-gunung.html'); ?>>Info Gunung</a>
        <a href="tentang.html"<?php echo $aktif('tentang.html'); ?>>Tentang</a>

        <!-- Tampilkan menu sesuai status login pengguna. -->
        <?php if (isset($_SESSION['user_id'])): ?>
            <a href="profil.php"<?php echo $aktif('profil.php'); ?>>Profil</a>
            <a href="logout.php" class="btnlogin-popup">Logout</a>
        <?php else: ?>
            <a href="login.php" class="btnlogin-popup">Login</a>
        <?php endif; ?>
    </nav>
</header>