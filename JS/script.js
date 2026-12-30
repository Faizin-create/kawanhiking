// ==================================================
// script.js - Mengatur tampilan popup login dan register
// Tampilan diubah melalui penambahan atau penghapusan class CSS
// ==================================================

// Ambil elemen utama popup dan tombol pengubah tampilan.
const wrapper = document.querySelector('.wrapper');
const loginLink = document.querySelector('.login-link');
const registerLink = document.querySelector('.register-link');
const btnPopup = document.querySelector('.btnlogin-popup');
const iconClose = document.querySelector('.icon-close');

// Klik "Register" menampilkan form registrasi.
registerLink.addEventListener('click', (e) => {
    e.preventDefault();
    wrapper.classList.add('active');
});

// Klik "Login" menampilkan kembali form login.
loginLink.addEventListener('click', (e) => {
    e.preventDefault();
    wrapper.classList.remove('active');
});

// Buka popup login/register saat tombol login diklik.
btnPopup.addEventListener('click', () => {
    wrapper.classList.add('active-popup');
});

// Tutup popup dan kembalikan tampilan ke form login.
iconClose.addEventListener('click', () => {
    wrapper.classList.remove('active-popup');
    wrapper.classList.remove('active');
});