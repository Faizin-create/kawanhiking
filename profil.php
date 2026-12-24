<?php
// Mulai sesi jika sesi belum dimulai.
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Jika belum login, kembali ke halaman login.
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php?status=harus_login');
    exit;
}

// Hubungkan halaman ini ke database.
require_once __DIR__ . '/includes/koneksi.php';

// Ambil email pengguna yang sedang login.
$email = (string) ($_SESSION['email'] ?? '');

// Ambil riwayat trip milik pengguna berdasarkan email.
$stmt  = mysqli_prepare($koneksi, 'SELECT id, gunung, tanggal_berangkat, jumlah_peserta, total_biaya, status
    FROM pendaftaran_trip WHERE email = ? ORDER BY dibuat_pada DESC, id DESC');
mysqli_stmt_bind_param($stmt, 's', $email);
mysqli_stmt_execute($stmt);
$orders = mysqli_fetch_all(mysqli_stmt_get_result($stmt), MYSQLI_ASSOC);

// Siapkan teks dan warna untuk setiap status pembayaran.
$labelStatus = [
    'menunggu'   => ['Menunggu pembayaran / verifikasi', '#b26a00'],
    'dibayar'    => ['Sudah dibayar', '#1b7f3b'],
    'dibatalkan' => ['Dibatalkan', '#b3261e'],
];

// Judul halaman dan pesan setelah profil berhasil diubah.
$judul = 'Profil';
$pesan = ($_GET['status'] ?? '') === 'edit_sukses' ? 'Profil berhasil diperbarui.' : '';

// Tampilkan bagian atas halaman.
include 'includes/header.php';
?>

<main>
    <section class="panel">
        <h1>Profil</h1>

        <!-- Tampilkan pesan sukses jika profil baru saja diubah. -->
        <?php if ($pesan !== ''): ?>
            <p class="pesan sukses" role="status"><?= htmlspecialchars($pesan) ?></p>
        <?php endif; ?>

        <!-- Tampilkan nama dan email pengguna. -->
        <p><strong>Nama:</strong> <?= htmlspecialchars($_SESSION['nama'] ?? '') ?></p>
        <p><strong>Email:</strong> <?= htmlspecialchars($email) ?></p>

        <!-- Tombol menuju halaman edit profil. -->
        <a href="edit-profil.php" class="btn-edit">Edit Profil</a>
    </section>

    <section class="panel">
        <h2>Status pembayaran</h2>

        <!-- Jika belum ada trip, tampilkan pesan dan tautan menuju daftar trip. -->
        <?php if (!$orders): ?>
            <p>Kamu belum mendaftar trip. <a href="trip.html">Lihat trip</a></p>
        <?php else: ?>
            <div style="overflow-x:auto">
                <table style="width:100%;border-collapse:collapse;text-align:left">
                    <tr><th>No.</th><th>Gunung</th><th>Tanggal</th><th>Peserta</th><th>Total</th><th>Status</th></tr>
                    <!-- Ulangi data untuk menampilkan setiap trip dalam satu baris tabel. -->
                    <?php foreach ($orders as $o):
                        // Gunakan status umum jika status tidak dikenali.
                        [$label, $warna] = $labelStatus[$o['status']] ?? ['Belum diketahui', 'inherit'];
                    ?>
                        <tr style="border-top:1px solid #ccc">
                            <!-- Tampilkan nomor, detail trip, dan jumlah biaya. -->
                            <td style="padding:8px 4px"><?= (int) $o['id'] ?></td>
                            <td><?= htmlspecialchars(ucfirst($o['gunung'])) ?></td>
                            <td><?= date('d-m-Y', strtotime($o['tanggal_berangkat'])) ?></td>
                            <td><?= (int) $o['jumlah_peserta'] ?></td>
                            <td>Rp <?= number_format($o['total_biaya'], 0, ',', '.') ?></td>
                            <td>
                                <strong style="color:<?= $warna ?>"><?= $label ?></strong>
                                <!-- Tampilkan tombol bayar hanya jika status masih menunggu. -->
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

<!-- Tampilkan bagian bawah halaman. -->
<?php include 'includes/footer.php'; ?>