// Tutup menu HP setelah sebuah tautan dipilih.
const menu = document.getElementById('navbarNav');
menu.addEventListener('click', (e) => {
    if (e.target.closest('a') && menu.classList.contains('show')) {
        bootstrap.Collapse.getOrCreateInstance(menu).hide();
    }
});

// Tandai menu sesuai bagian yang sedang dilihat.
const tautan = [...menu.querySelectorAll('a[href^="#"]')].filter((a) => a.hash.length > 1 && document.getElementById(a.hash.slice(1)));
function tandaiMenu() {
    const diAkhir = window.innerHeight + window.scrollY >= document.documentElement.scrollHeight - 2;
    let aktif = tautan[0];
    for (const a of tautan) {
        if (document.getElementById(a.hash.slice(1)).getBoundingClientRect().top <= 140) aktif = a;
    }
    if (diAkhir) aktif = tautan[tautan.length - 1];
    tautan.forEach((a) => a.classList.toggle('active', a === aktif));
}
window.addEventListener('scroll', tandaiMenu, { passive: true });
tandaiMenu();

// Perbesar foto galeri.
document.getElementById('fotoModal').addEventListener('show.bs.modal', (e) => {
    const sumber = e.relatedTarget.querySelector('img');
    const foto = e.target.querySelector('img');
    foto.src = sumber.src;
    foto.alt = sumber.alt;
});
