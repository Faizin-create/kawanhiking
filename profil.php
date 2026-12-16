<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Kalau belum login, arahkan ke halaman login
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php?status=harus_login');
    exit;
}

$judul = 'Profil';

// Daftar pesan dari proses edit profil
$daftar_pesan = [
    'edit_sukses' => 'Profil berhasil diperbarui.',
];

$status = $_GET['status'] ?? '';
$pesan  = $daftar_pesan[$status] ?? '';

include 'includes/header.php';
?>

<main>
    <section class="panel">
        <h1>Profil</h1>

        <?php if ($pesan !== ''): ?>
            <p class="pesan sukses" role="status"><?= htmlspecialchars($pesan, ENT_QUOTES, 'UTF-8') ?></p>
        <?php endif; ?>

        <p><strong>Nama:</strong> <?= htmlspecialchars($_SESSION['nama'] ?? '') ?></p>
        <p><strong>Email:</strong> <?= htmlspecialchars($_SESSION['email'] ?? '') ?></p>

        <a href="edit-profil.php" class="btn">Edit Profil</a>
    </section>
</main>

<?php include 'includes/footer.php'; ?>