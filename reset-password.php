<?php
session_start();
require_once 'includes/koneksi.php';

$judul        = "Reset Password";
$css_tambahan = ['css/auth.css'];
$js_tambahan  = [];

// Cek token: harus valid dan belum kedaluwarsa
$token       = $_GET['token'] ?? '';
$token_valid = false;

if (preg_match('/^[a-f0-9]{64}$/', $token)) {
    $token_hash = hash('sha256', $token);
    $stmt = mysqli_prepare($koneksi, "SELECT id FROM users WHERE reset_token = ? AND reset_expired > NOW() LIMIT 1");
    mysqli_stmt_bind_param($stmt, 's', $token_hash);
    mysqli_stmt_execute($stmt);
    $token_valid = (bool) mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
    mysqli_stmt_close($stmt);
}

include 'includes/header.php';

// Pesan dari proses-reset.php
$daftar_pesan = [
    'pw_pendek' => 'Password minimal 6 karakter.',
    'pw_beda'   => 'Konfirmasi password tidak sama.',
];
$pesan = $daftar_pesan[$_GET['status'] ?? ''] ?? '';
?>

    <main class="auth-main">
        <div class="wrapper">
            <div class="form-box reset">
                <h2>Reset Password</h2>

                <?php if (!$token_valid): ?>
                    <p class="pesan">Link tidak valid atau sudah kedaluwarsa.</p>

                    <div class="login-register">
                        <p><a href="forgot-password.php">Buat link baru</a></p>
                    </div>
                <?php else: ?>
                    <form action="proses/proses-reset.php" method="post">
                        <input type="hidden" name="token" value="<?= htmlspecialchars($token) ?>">

                        <div class="input-box">
                            <span class="icon"><ion-icon name="lock-closed"></ion-icon></span>
                            <input type="password" id="password" name="password" minlength="6" required>
                            <label for="password">Password baru</label>
                        </div>

                        <div class="input-box">
                            <span class="icon"><ion-icon name="lock-closed"></ion-icon></span>
                            <input type="password" id="konfirmasi" name="konfirmasi" minlength="6" required>
                            <label for="konfirmasi">Konfirmasi password</label>
                        </div>

                        <button type="submit" class="btn">Simpan Password</button>

                        <?php if ($pesan !== ''): ?>
                            <p class="pesan" role="status"><?= htmlspecialchars($pesan) ?></p>
                        <?php endif; ?>
                    </form>
                <?php endif; ?>
            </div>
        </div>
    </main>

<?php include 'includes/footer.php'; ?>
