<?php
session_start();

// Sudah login → langsung ke beranda
if (isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

$judul        = "Register";
$css_tambahan = ['css/auth.css'];
$js_tambahan  = [];
include 'includes/header.php';

// Pesan dari proses (contoh: register.php?status=email_ada)
$daftar_pesan = [
    'kosong'        => 'Semua kolom wajib diisi.',
    'email_invalid' => 'Format email tidak valid.',
    'pw_pendek'     => 'Password minimal 6 karakter.',
    'pw_beda'       => 'Konfirmasi password tidak sama.',
    'email_ada'     => 'Email sudah terdaftar.',
    'gagal'         => 'Registrasi gagal, silakan coba lagi.',
];
$pesan = $daftar_pesan[$_GET['status'] ?? ''] ?? '';
?>

    <main class="auth-main">
        <div class="wrapper">
            <div class="form-box register">
                <h2>Register</h2>

                <form action="proses/proses-register.php" method="post">
                    <div class="input-box">
                        <span class="icon"><ion-icon name="person"></ion-icon></span>
                        <input type="text" id="nama_lengkap" name="nama_lengkap" maxlength="100" required>
                        <label for="nama_lengkap">Nama lengkap</label>
                    </div>

                    <div class="input-box">
                        <span class="icon"><ion-icon name="mail"></ion-icon></span>
                        <input type="email" id="email" name="email" maxlength="100" required>
                        <label for="email">Email</label>
                    </div>

                    <div class="input-box">
                        <span class="icon"><ion-icon name="lock-closed"></ion-icon></span>
                        <input type="password" id="password" name="password" minlength="6" required>
                        <label for="password">Password</label>
                    </div>

                    <div class="input-box">
                        <span class="icon"><ion-icon name="lock-closed"></ion-icon></span>
                        <input type="password" id="konfirmasi" name="konfirmasi" minlength="6" required>
                        <label for="konfirmasi">Konfirmasi password</label>
                    </div>

                    <button type="submit" class="btn">Register</button>

                    <?php if ($pesan !== ''): ?>
                        <p class="pesan" role="status"><?= htmlspecialchars($pesan) ?></p>
                    <?php endif; ?>

                    <div class="login-register">
                        <p>Already have an account? <a href="login.php">Login</a></p>
                    </div>
                </form>
            </div>
        </div>
    </main>

<?php include 'includes/footer.php'; ?>
