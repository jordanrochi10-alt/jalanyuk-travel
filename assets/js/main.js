// Toggle menu mobile & tutup otomatis saat tautan diklik
(function () {
    var btn = document.getElementById('menu-btn');
    var menu = document.getElementById('mobile-menu');
    if (!btn || !menu) return;

    function setOpen(open) {
        menu.classList.toggle('hidden', !open);
        btn.setAttribute('aria-expanded', String(open));
    }

    btn.addEventListener('click', function () {
        setOpen(menu.classList.contains('hidden'));
    });

    menu.querySelectorAll('a').forEach(function (link) {
        link.addEventListener('click', function () {
            setOpen(false);
        });
    });
})();

// Gambar rusak -> fallback gradasi
document.querySelectorAll('img[data-fallback]').forEach(function (img) {
    img.addEventListener('error', function () {
        img.classList.add('hidden');
        if (img.parentElement) img.parentElement.classList.add('bg-gradient-to-br', 'from-ocean-200', 'to-ocean-500');
    });
});
