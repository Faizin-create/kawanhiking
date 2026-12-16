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
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$userId     = (int) $_SESSION['user_id'];
$nama       = $_SESSION['nama'] ?? '';
$email      = $_SESSION['email'] ?? '';
$pesan      = '';
$kelasPesan = 'pesan';

// Buat token CSRF kalau belum ada
if (empty($_SESSION['csrf_edit_profil'])) {
    $_SESSION['csrf_edit_profil'] = bin2hex(random_bytes(32));
}

// Proses form saat disubmit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['csrf_token'] ?? '';
    $nama  = trim($_POST['nama_lengkap'] ?? '');
    $email = trim($_POST['email'] ?? '');

    if (!is_string($token) || !hash_equals($_SESSION['csrf_edit_profil'], $token)) {
        $pesan = 'Permintaan tidak valid. Muat ulang halaman lalu coba lagi.';
    } elseif (
        $nama === '' || mb_strlen($nama) > 100 ||
        !filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 100
    ) {
        $pesan = 'Nama atau format email tidak valid.';
    } else {
        try {
            // Cek apakah email sudah dipakai akun lain
            $cek = mysqli_prepare($koneksi, 'SELECT id FROM users WHERE email = ? AND id <> ? LIMIT 1');
            mysqli_stmt_bind_param($cek, 'si', $email, $userId);
            mysqli_stmt_execute($cek);
            mysqli_stmt_store_result($cek);
            $emailSudahDipakai = mysqli_stmt_num_rows($cek) > 0;
            mysqli_stmt_close($cek);

            if ($emailSudahDipakai) {
                $pesan = 'Email sudah digunakan akun lain.';
            } else {
                // Simpan perubahan profil
                $stmt = mysqli_prepare($koneksi, 'UPDATE users SET nama_lengkap = ?, email = ? WHERE id = ?');
                mysqli_stmt_bind_param($stmt, 'ssi', $nama, $email, $userId);
                mysqli_stmt_execute($stmt);
                mysqli_stmt_close($stmt);

                $_SESSION['nama']  = $nama;
                $_SESSION['email'] = $email;
                unset($_SESSION['csrf_edit_profil']);

                header('Location: profil.php?status=edit_sukses');
                exit;
            }
        } catch (mysqli_sql_exception $e) {
            error_log('Gagal memperbarui profil: ' . $e->getMessage());
            $pesan      = 'Profil gagal diperbarui. Silakan coba lagi.';
            $kelasPesan = 'pesan error';
        }
    }
}

$judul        = 'Edit Profil';
$css_tambahan = ['css/pendaftaran.css'];
include 'includes/header.php';
?>

<main>
    <section class="panel">
        <h1>Edit Profil</h1>

        <form action="edit-profil.php" method="post">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_edit_profil'], ENT_QUOTES, 'UTF-8') ?>">

            <div class="kolom">
                <label for="nama_lengkap">Nama lengkap</label>
                <input type="text" id="nama_lengkap" name="nama_lengkap" maxlength="100" value="<?= htmlspecialchars($nama, ENT_QUOTES, 'UTF-8') ?>" required>
            </div>

            <div class="kolom">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" maxlength="100" value="<?= htmlspecialchars($email, ENT_QUOTES, 'UTF-8') ?>" required>
            </div>

            <button type="submit" class="btn">Simpan Perubahan</button>
            <a href="profil.php" class="btn">Batal</a>

            <?php if ($pesan !== ''): ?>
                <p class="<?= htmlspecialchars($kelasPesan, ENT_QUOTES, 'UTF-8') ?>" role="alert"><?= htmlspecialchars($pesan, ENT_QUOTES, 'UTF-8') ?></p>
            <?php endif; ?>
        </form>
    </section>
</main>

<?php include 'includes/footer.php'; ?>