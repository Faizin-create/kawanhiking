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
        const response = await fetch('includes/session-status.php', {
            credentials: 'same-origin',
            cache: 'no-store'
        });
        if (!response.ok) {
            throw new Error(`Status sesi gagal dimuat (${response.status}).`);
        }

        const statusSesi = await response.json();
        let tautanProfil = navigation.querySelector('a[href="profil.php"]');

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
            if (tautanProfil) {
                tautanProfil.remove();
            }
            tombolLogin.href = 'login.php';
            tombolLogin.textContent = 'Login';
        }
    } catch (error) {
        console.error('Gagal memperbarui navigasi sesi:', error);
    }
}

window.addEventListener('pageshow', perbaruiNavigasiSesi);
