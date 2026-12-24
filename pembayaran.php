<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php?status=harus_login');
    exit;
}

require_once __DIR__ . '/includes/koneksi.php';

// Hanya pemilik pendaftaran yang boleh melihat
$id    = (int) ($_GET['id'] ?? 0);
$email = (string) ($_SESSION['email'] ?? '');
$stmt  = mysqli_prepare($koneksi, 'SELECT * FROM pendaftaran_trip WHERE id = ? AND email = ?');
mysqli_stmt_bind_param($stmt, 'is', $id, $email);
mysqli_stmt_execute($stmt);
$order = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if (!$order || $order['status'] !== 'menunggu') {
    header('Location: profil.php');
    exit;
}

$total = 'Rp ' . number_format($order['total_biaya'], 0, ',', '.');
$teks  = "Halo Kawan Hiking, saya ingin mengirim bukti pembayaran.\n"
       . "No. pendaftaran: {$order['id']}\n"
       . "Nama: {$order['nama_lengkap']}\n"
       . "Trip: Gunung " . ucfirst($order['gunung']) . " ({$order['tanggal_berangkat']})\n"
       . "Peserta: {$order['jumlah_peserta']}\n"
       . "Total: {$total}";
$linkWa = 'https://wa.me/6282324770545?text=' . rawurlencode($teks);

$judul        = 'Pembayaran';
$css_tambahan = ['css/pendaftaran.css'];
include 'includes/header.php';
?>

<main>
    <section class="panel-pembayaran">
        <h1>Pembayaran Trip</h1>
        <p>No. pendaftaran <?= (int) $order['id'] ?>. Scan QR lalu bayar tepat <strong><?= $total ?></strong>.</p>
        <img src="aset/qr_kawanhiking.jpeg" alt="Kode QRIS pembayaran" style="width:100%;max-width:340px;height:auto">
        <p>Setelah membayar, kirim bukti lewat WhatsApp. Lampirkan foto bukti di chat.</p>
        <div class="payment-actions">
            <a href="<?= htmlspecialchars($linkWa) ?>" class="btn-pembayaran" target="_blank" rel="noopener">Kirim bukti pembayaran</a>
            <a href="profil.php" class="btn-pembayaran">Lihat status pembayaran</a>
        </div>
    </section>
</main>

<?php include 'includes/footer.php'; ?>