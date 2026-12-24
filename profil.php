<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Kalau belum login, arahkan ke halaman login
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php?status=harus_login');
    exit;
}

require_once __DIR__ . '/includes/koneksi.php';

// Riwayat pendaftaran milik akun ini
$email = (string) ($_SESSION['email'] ?? '');
$stmt  = mysqli_prepare($koneksi, 'SELECT id, gunung, tanggal_berangkat, jumlah_peserta, total_biaya, status
    FROM pendaftaran_trip WHERE email = ? ORDER BY dibuat_pada DESC, id DESC');
mysqli_stmt_bind_param($stmt, 's', $email);
mysqli_stmt_execute($stmt);
$orders = mysqli_fetch_all(mysqli_stmt_get_result($stmt), MYSQLI_ASSOC);

// status di database => [label, warna]
$labelStatus = [
    'menunggu'   => ['Menunggu pembayaran / verifikasi', '#b26a00'],
    'dibayar'    => ['Sudah dibayar', '#1b7f3b'],
    'dibatalkan' => ['Dibatalkan', '#b3261e'],
];

$judul = 'Profil';
$pesan = ($_GET['status'] ?? '') === 'edit_sukses' ? 'Profil berhasil diperbarui.' : '';

include 'includes/header.php';
?>

<main>
    <section class="panel">
        <h1>Profil</h1>

        <?php if ($pesan !== ''): ?>
            <p class="pesan sukses" role="status"><?= htmlspecialchars($pesan) ?></p>
        <?php endif; ?>

        <p><strong>Nama:</strong> <?= htmlspecialchars($_SESSION['nama'] ?? '') ?></p>
        <p><strong>Email:</strong> <?= htmlspecialchars($email) ?></p>

        <a href="edit-profil.php" class="btn-edit-profil">Edit Profil</a>
    </section>

    <section class="panel">
        <h2>Status pembayaran</h2>

        <?php if (!$orders): ?>
            <p>Kamu belum mendaftar trip. <a href="trip.html">Lihat trip</a></p>
        <?php else: ?>
            <div style="overflow-x:auto">
                <table style="width:100%;border-collapse:collapse;text-align:left">
                    <tr><th>No.</th><th>Gunung</th><th>Tanggal</th><th>Peserta</th><th>Total</th><th>Status</th></tr>
                    <?php foreach ($orders as $o):
                        [$label, $warna] = $labelStatus[$o['status']] ?? ['Belum diketahui', 'inherit'];
                    ?>
                        <tr style="border-top:1px solid #ccc">
                            <td style="padding:8px 4px"><?= (int) $o['id'] ?></td>
                            <td><?= htmlspecialchars(ucfirst($o['gunung'])) ?></td>
                            <td><?= date('d-m-Y', strtotime($o['tanggal_berangkat'])) ?></td>
                            <td><?= (int) $o['jumlah_peserta'] ?></td>
                            <td>Rp <?= number_format($o['total_biaya'], 0, ',', '.') ?></td>
                            <td>
                                <strong style="color:<?= $warna ?>"><?= $label ?></strong>
                                <?php if ($o['status'] === 'menunggu'): ?>
                                    <br><a href="pembayaran.php?id=<?= (int) $o['id'] ?>">Bayar / kirim bukti</a>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </table>
            </div>
        <?php endif; ?>
    </section>
</main>

<?php include 'includes/footer.php'; ?>