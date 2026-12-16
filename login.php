<?php
session_start();

// Sudah login → langsung ke beranda
if (isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

$judul        = "Login";
$css_tambahan = ['css/auth.css'];
$js_tambahan  = [];
include 'includes/header.php';

// Pesan dari proses (contoh: login.php?status=gagal)
$daftar_pesan = [
    'gagal'         => ['Email atau password salah.',             'pesan'],
    'harus_login'   => ['Harap login terlebih dahulu.',            'pesan'],
    'daftar_sukses' => ['Registrasi berhasil, silakan login.',    'pesan sukses'],
    'reset_sukses'  => ['Password berhasil diubah, silakan login.', 'pesan sukses'],
    'logout'        => ['Kamu sudah logout.',                     'pesan sukses'],
];
[$pesan, $kelas] = $daftar_pesan[$_GET['status'] ?? ''] ?? ['', 'pesan'];
?>

    <main class="auth-main">
        <div class="wrapper">
            <div class="form-box login">
                <h2>Login</h2>

                <form action="proses/proses-login.php" method="post">
                    <div class="input-box">
                        <span class="icon"><ion-icon name="mail"></ion-icon></span>
                        <input type="email" id="email" name="email" required>
                        <label for="email">Email</label>
                    </div>

                    <div class="input-box">
                        <span class="icon"><ion-icon name="lock-closed"></ion-icon></span>
                        <input type="password" id="password" name="password" required>
                        <label for="password">Password</label>
                    </div>

                    <div class="remember-forgot">
                        <label><input type="checkbox" name="ingat" value="1"> Remember me</label>
                        <a href="forgot-password.php">Forgot Password?</a>
                    </div>

                    <button type="submit" class="btn">Login</button>

                    <?php if ($pesan !== ''): ?>
                        <p class="<?= $kelas ?>" role="status"><?= htmlspecialchars($pesan) ?></p>
                    <?php endif; ?>

                    <div class="login-register">
                        <p>Don't have an account? <a href="register.php">Register</a></p>
                    </div>
                </form>
            </div>
        </div>
    </main>

<?php include 'includes/footer.php'; ?>
