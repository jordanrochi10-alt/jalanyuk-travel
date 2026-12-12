</main>

<footer id="kontak" class="bg-ocean-900 text-ocean-100 mt-16 md:mt-20 scroll-mt-20">
    <div class="max-w-6xl mx-auto px-4 py-10 md:py-12 grid gap-6 md:gap-8 md:grid-cols-3">
        <div class="min-w-0">
            <p class="text-2xl font-bold text-white">Jalan<span class="text-sunset-400">Yuk</span></p>
            <p class="mt-3 text-sm leading-relaxed">Teman perjalananmu menjelajahi keindahan Nusantara, dari pantai, gunung, hingga budaya.</p>
        </div>
        <div class="min-w-0 break-words">
            <p class="font-semibold text-white mb-3">Hubungi Kami</p>
            <ul class="space-y-2 text-sm">
                <li>WhatsApp: <a href="https://wa.me/6281234567890" target="_blank" rel="noopener noreferrer" class="hover:text-white underline-offset-2 hover:underline">+62 812-3456-7890</a></li>
                <li>Email: <a href="mailto:halo@jalanyuk.id" class="hover:text-white underline-offset-2 hover:underline">halo@jalanyuk.id</a></li>
                <li>Jl. Malioboro No. 10, Yogyakarta</li>
            </ul>
        </div>
        <div class="min-w-0">
            <p class="font-semibold text-white mb-3">Jam Layanan</p>
            <p class="text-sm">Senin - Sabtu, 08.00 - 20.00 WIB</p>
            <a href="<?= h($WORDPRESS_URL) ?>" target="_blank" rel="noopener noreferrer"
               class="inline-block mt-4 text-sm font-semibold text-sunset-400 hover:text-sunset-500">Kunjungi blog kami &rarr;</a>
        </div>
    </div>
    <div class="border-t border-white/10 py-4 px-4 text-center text-xs text-ocean-200">&copy; <?= date('Y') ?> JalanYuk. Hak cipta dilindungi.</div>
</footer>

<script src="assets/js/main.js?v=<?= filemtime(__DIR__ . '/../assets/js/main.js') ?>"></script>
<?php if (!empty($extraScript)): ?>
<script src="<?= h($extraScript) ?>?v=<?= filemtime(__DIR__ . '/../' . $extraScript) ?>"></script>
<?php endif; ?>
</body>
</html>
