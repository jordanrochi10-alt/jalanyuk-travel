</main>

<footer id="kontak" class="bg-ocean-900 text-ocean-100 mt-20">
    <div class="max-w-6xl mx-auto px-4 py-12 grid gap-8 md:grid-cols-3">
        <div>
            <p class="text-2xl font-bold text-white">Jalan<span class="text-sunset-400">Yuk</span></p>
            <p class="mt-3 text-sm leading-relaxed">Teman perjalananmu menjelajahi keindahan Nusantara, dari pantai, gunung, hingga budaya.</p>
        </div>
        <div>
            <p class="font-semibold text-white mb-3">Hubungi Kami</p>
            <ul class="space-y-2 text-sm">
                <li>WhatsApp: +62 812-3456-7890</li>
                <li>Email: halo@jalanyuk.id</li>
                <li>Jl. Malioboro No. 10, Yogyakarta</li>
            </ul>
        </div>
        <div>
            <p class="font-semibold text-white mb-3">Jam Layanan</p>
            <p class="text-sm">Senin - Sabtu, 08.00 - 20.00 WIB</p>
            <a href="<?= h($WORDPRESS_URL) ?>" target="_blank" rel="noopener noreferrer"
               class="inline-block mt-4 text-sm font-semibold text-sunset-400 hover:text-sunset-500">Kunjungi blog kami &rarr;</a>
        </div>
    </div>
    <div class="border-t border-white/10 py-4 text-center text-xs text-ocean-200">&copy; <?= date('Y') ?> JalanYuk. Hak cipta dilindungi.</div>
</footer>

<script src="assets/js/main.js"></script>
<?php if (!empty($extraScript)): ?>
<script src="<?= h($extraScript) ?>"></script>
<?php endif; ?>
</body>
</html>
