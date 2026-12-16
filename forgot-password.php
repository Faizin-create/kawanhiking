<?php
session_start();

$judul        = "Lupa Password";
$css_tambahan = ['css/auth.css'];
$js_tambahan  = [];
include 'includes/header.php';

$status = $_GET['status'] ?? '';

// Link reset dari proses-forgot.php (hanya untuk mode lokal)
$link_reset = $_SESSION['link_reset'] ?? '';
unset($_SESSION['link_reset']);
?>

    <main class="auth-main">
        <div class="wrapper">
            <div class="form-box forgot">
                <h2>Lupa Password</h2>

                <form action="proses/proses-forgot.php" method="post">
                    <div class="input-box">
                        <span class="icon"><ion-icon name="mail"></ion-icon></span>
                        <input type="email" id="email" name="email" required>
                        <label for="email">Email terdaftar</label>
                    </div>

                    <button type="submit" class="btn">Buat Link Reset</button>

                    <?php if ($status === 'terkirim'): ?>
                        <p class="pesan sukses" role="status">
                            Jika email terdaftar, link reset password sudah dibuat.
                        </p>
                        <?php if ($link_reset !== ''): ?>
                            <!-- MODE LOKAL: belum ada server email, jadi link ditampilkan di sini.
                                 Saat online, kirim link ini lewat email (PHPMailer) dan hapus blok ini. -->
                            <p class="pesan sukses">
                                <a href="<?= htmlspecialchars($link_reset) ?>">Klik di sini untuk reset password</a>
                            </p>
                        <?php endif; ?>
                    <?php elseif ($status === 'gagal'): ?>
                        <p class="pesan" role="status">Terjadi kesalahan, silakan coba lagi.</p>
                    <?php endif; ?>

                    <div class="login-register">
                        <p><a href="login.php">Kembali ke Login</a></p>
                    </div>
                </form>
            </div>
        </div>
    </main>

<?php include 'includes/footer.php'; ?>
