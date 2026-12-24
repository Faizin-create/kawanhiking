<?php
// FUNGSI: Mulai sesi PHP jika sesi belum aktif.
// Sesi digunakan untuk mengetahui data pengguna yang sedang login.
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// FUNGSI: Lindungi halaman edit profil.
// Jika pengguna belum login, halaman dialihkan ke halaman login.
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php?status=harus_login');
    exit;
}

// FUNGSI: Hubungkan halaman ini ke database.
require_once __DIR__ . '/includes/koneksi.php';

// FUNGSI: Aktifkan pelaporan error database secara ketat.
// Error SQL akan ditangkap oleh blok try/catch agar halaman tidak berhenti tiba-tiba.
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

// FUNGSI: Ambil data awal pengguna dari sesi.
$userId     = (int) $_SESSION['user_id'];
$nama       = $_SESSION['nama'] ?? '';
$email      = $_SESSION['email'] ?? '';
$pesan      = '';
$kelasPesan = 'pesan';

// FUNGSI: Buat token keamanan CSRF.
// Token ini memastikan perubahan profil dikirim oleh formulir halaman ini.
if (empty($_SESSION['csrf_edit_profil'])) {
    $_SESSION['csrf_edit_profil'] = bin2hex(random_bytes(32));
}

// FUNGSI: Jalankan proses penyimpanan saat formulir dikirim.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Ambil nilai dari formulir dan hapus spasi di awal serta akhir teks.
    $token = $_POST['csrf_token'] ?? '';
    $nama  = trim($_POST['nama_lengkap'] ?? '');
    $email = trim($_POST['email'] ?? '');

    // FUNGSI: Pastikan token CSRF sesuai dengan token yang tersimpan di sesi.
    if (!is_string($token) || !hash_equals($_SESSION['csrf_edit_profil'], $token)) {
        $pesan = 'Permintaan tidak valid. Muat ulang halaman lalu coba lagi.';
    } elseif (
        // FUNGSI: Validasi nama dan format email.
        $nama === '' || mb_strlen($nama) > 100 ||
        !filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 100
    ) {
        $pesan = 'Nama atau format email tidak valid.';
    } else {
        try {
            // FUNGSI: Periksa email agar tidak dipakai oleh akun lain.
            $cek = mysqli_prepare($koneksi, 'SELECT id FROM users WHERE email = ? AND id <> ? LIMIT 1');
            mysqli_stmt_bind_param($cek, 'si', $email, $userId);
            mysqli_stmt_execute($cek);
            mysqli_stmt_store_result($cek);
            $emailSudahDipakai = mysqli_stmt_num_rows($cek) > 0;
            mysqli_stmt_close($cek);

            if ($emailSudahDipakai) {
                $pesan = 'Email sudah digunakan akun lain.';
            } else {
                // FUNGSI: Simpan nama dan email baru ke tabel users.
                $stmt = mysqli_prepare($koneksi, 'UPDATE users SET nama_lengkap = ?, email = ? WHERE id = ?');
                mysqli_stmt_bind_param($stmt, 'ssi', $nama, $email, $userId);
                mysqli_stmt_execute($stmt);
                mysqli_stmt_close($stmt);

                // FUNGSI: Perbarui data pengguna yang tersimpan dalam sesi.
                $_SESSION['nama']  = $nama;
                $_SESSION['email'] = $email;
                unset($_SESSION['csrf_edit_profil']);

                // FUNGSI: Kembali ke halaman profil dengan pesan berhasil.
                header('Location: profil.php?status=edit_sukses');
                exit;
            }
        } catch (mysqli_sql_exception $e) {
            // FUNGSI: Catat error database dan tampilkan pesan yang ramah bagi pengguna.
            error_log('Gagal memperbarui profil: ' . $e->getMessage());
            $pesan      = 'Profil gagal diperbarui. Silakan coba lagi.';
            $kelasPesan = 'pesan error';
        }
    }
}

// FUNGSI: Siapkan judul dan CSS tambahan untuk halaman ini.
$judul        = 'Edit Profil';
$css_tambahan = ['css/pendaftaran.css'];

// FUNGSI: Tampilkan bagian header halaman.
include 'includes/header.php';
?>

<main>
    <!-- FUNGSI: Bagian utama berisi formulir edit profil. -->
    <section class="panel">
        <h1>Edit Profil</h1>

        <!-- FUNGSI: Kirim data formulir kembali ke edit-profil.php menggunakan metode POST. -->
        <form action="edit-profil.php" method="post">
            <!-- FUNGSI: Kirim token CSRF untuk validasi keamanan. -->
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_edit_profil'], ENT_QUOTES, 'UTF-8') ?>">

            <div class="kolom">
                <label for="nama_lengkap">Nama lengkap</label>
                <!-- FUNGSI: Kolom nama dengan nilai lama yang aman ditampilkan. -->
                <input type="text" id="nama_lengkap" name="nama_lengkap" maxlength="100" value="<?= htmlspecialchars($nama, ENT_QUOTES, 'UTF-8') ?>" required>
            </div>

            <div class="kolom">
                <label for="email">Email</label>
                <!-- FUNGSI: Kolom email dengan validasi bawaan browser. -->
                <input type="email" id="email" name="email" maxlength="100" value="<?= htmlspecialchars($email, ENT_QUOTES, 'UTF-8') ?>" required>
            </div>

            <!-- FUNGSI: Tombol simpan perubahan atau tombol kembali ke profil. -->
            <button type="submit" class="btn-edit">Simpan Perubahan</button>
            <a href="profil.php" class="btn-edit">Batal</a>

            <!-- FUNGSI: Tampilkan pesan error atau keberhasilan validasi. -->
            <?php if ($pesan !== ''): ?>
                <p class="<?= htmlspecialchars($kelasPesan, ENT_QUOTES, 'UTF-8') ?>" role="alert"><?= htmlspecialchars($pesan, ENT_QUOTES, 'UTF-8') ?></p>
            <?php endif; ?>
        </form>
    </section>
</main>

<!-- FUNGSI: Tampilkan bagian bawah halaman. -->
<?php include 'includes/footer.php'; ?>