// ==================================================
// main.js - Fungsi navigasi umum untuk menu hamburger
// Digunakan pada tampilan yang memiliki tombol menu
// ==================================================

// Cari elemen tombol menu dan menu navigasi pada halaman.
const menuToggle = document.querySelector('.menu-toggle');
const navigation = document.querySelector('.navigation');

// Pastikan kedua elemen tersedia sebelum memasang event.
if (menuToggle && navigation) {
    // Jalankan fungsi ini setiap tombol hamburger diklik.
    menuToggle.addEventListener('click', () => {
        // Tambah atau hapus class "buka" untuk membuka/menutup menu.
        const terbuka = navigation.classList.toggle('buka');

        // Perbarui atribut aksesibilitas sebagai status menu.
        menuToggle.setAttribute('aria-expanded', terbuka);
    });
}
