<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php?status=harus_login');
    exit;
}

$judul = 'Profil';
$daftar_pesan = [
    'edit_sukses' => 'Profil berhasil diperbarui.',
];
$pesan = $daftar_pesan[$_GET['status'] ?? ''] ?? '';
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
