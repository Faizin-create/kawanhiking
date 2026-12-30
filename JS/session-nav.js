// ==================================================
// session-nav.js - Menyesuaikan navigasi berdasarkan sesi login
// Data status sesi diperoleh dari server secara asynchronous
// ==================================================

// Fungsi mengambil status login dan memperbarui elemen navigasi.
async function perbaruiNavigasiSesi() {
    const navigation = document.querySelector('.navigation');
    if (!navigation) {
        return;
    }

    const tombolLogin = navigation.querySelector('.btnlogin-popup');
    if (!tombolLogin) {
        return;
    }

    try {
        // Permintaan fetch memastikan navigasi selalu memakai status sesi terbaru.
        const response = await fetch('includes/session-status.php', {
            credentials: 'same-origin',
            cache: 'no-store'
        });
        if (!response.ok) {
            throw new Error(`Status sesi gagal dimuat (${response.status}).`);
        }

        const statusSesi = await response.json();
        let tautanProfil = navigation.querySelector('a[href="profil.php"]');

        // Jika pengguna sudah login, tampilkan Profil dan ubah tombol menjadi Logout.
        if (statusSesi.loggedIn) {
            if (!tautanProfil) {
                tautanProfil = document.createElement('a');
                tautanProfil.href = 'profil.php';
                tautanProfil.textContent = 'Profil';
                navigation.insertBefore(tautanProfil, tombolLogin);
            }
            tombolLogin.href = 'logout.php';
            tombolLogin.textContent = 'Logout';
        } else {
            // Jika belum login, sembunyikan Profil dan tampilkan tombol Login.
            if (tautanProfil) {
                tautanProfil.remove();
            }
            tombolLogin.href = 'login.php';
            tombolLogin.textContent = 'Login';
        }
    } catch (error) {
        // Catat pesan error agar masalah koneksi atau status sesi mudah ditelusuri.
        console.error('Gagal memperbarui navigasi sesi:', error);
    }
}

// Jalankan pembaruan saat halaman ditampilkan kembali dari cache browser.
window.addEventListener('pageshow', perbaruiNavigasiSesi);
