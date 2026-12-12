// Kalkulasi total harga otomatis di form booking
(function () {
    var form = document.getElementById('booking-form');
    if (!form) return;

    var price = parseFloat(form.dataset.price) || 0;
    var guests = document.getElementById('guests');
    var totalEl = document.getElementById('total-price');
    var perPersonEl = document.getElementById('summary-guests');
    var fmt = new Intl.NumberFormat('id-ID');

    function update() {
        var n = parseInt(guests.value, 10);
        if (isNaN(n) || n < 1) n = 0;
        if (n > 50) n = 50;
        totalEl.textContent = 'Rp ' + fmt.format(price * n);
        perPersonEl.textContent = n + ' orang x Rp ' + fmt.format(price);
    }

    document.querySelectorAll('[data-step]').forEach(function (b) {
        b.addEventListener('click', function () {
            var n = (parseInt(guests.value, 10) || 1) + parseInt(b.dataset.step, 10);
            guests.value = Math.min(50, Math.max(1, n));
            update();
        });
    });

    guests.addEventListener('input', update);
    update();

    // Cegah double submit
    form.addEventListener('submit', function () {
        var btn = form.querySelector('button[type=submit]');
        if (btn) { btn.disabled = true; btn.textContent = 'Memproses...'; }
    });
})();
