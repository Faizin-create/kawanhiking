// main.js : fungsi umum (menu hamburger)
const menuToggle = document.querySelector('.menu-toggle');
const navigation = document.querySelector('.navigation');

if (menuToggle && navigation) {
    menuToggle.addEventListener('click', () => {
        const terbuka = navigation.classList.toggle('buka');
        menuToggle.setAttribute('aria-expanded', terbuka);
    });
}
