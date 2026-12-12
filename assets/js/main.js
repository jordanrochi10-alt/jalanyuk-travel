// Toggle menu mobile
(function () {
    var btn = document.getElementById('menu-btn');
    var menu = document.getElementById('mobile-menu');
    if (!btn || !menu) return;
    btn.addEventListener('click', function () {
        var open = menu.classList.toggle('hidden') === false;
        btn.setAttribute('aria-expanded', String(open));
    });
})();

// Gambar rusak -> fallback gradasi
document.querySelectorAll('img[data-fallback]').forEach(function (img) {
    img.addEventListener('error', function () {
        img.classList.add('hidden');
        if (img.parentElement) img.parentElement.classList.add('bg-gradient-to-br', 'from-ocean-200', 'to-ocean-500');
    });
});
