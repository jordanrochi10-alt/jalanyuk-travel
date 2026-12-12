<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/functions.php';

$q        = trim((string) ($_GET['q'] ?? ''));
$q        = mb_substr($q, 0, 100);
$category = (string) ($_GET['kategori'] ?? '');
if (!in_array($category, PACKAGE_CATEGORIES, true)) {
    $category = '';
}

$sql    = 'SELECT id, title, location, category, price, duration, description, image_url FROM packages WHERE 1=1';
$params = [];
if ($q !== '') {
    $sql .= ' AND (title LIKE :q1 OR location LIKE :q2 OR description LIKE :q3)';
    $like = '%' . str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $q) . '%';
    $params[':q1'] = $params[':q2'] = $params[':q3'] = $like;
}
if ($category !== '') {
    $sql .= ' AND category = :cat';
    $params[':cat'] = $category;
}
$sql .= ' ORDER BY created_at DESC, id DESC';

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$packages = $stmt->fetchAll();

/** Bangun URL filter dengan mempertahankan kata kunci. */
function filter_url(string $q, string $cat): string
{
    $query = array_filter(['q' => $q, 'kategori' => $cat], static fn($v) => $v !== '');
    return 'index.php' . ($query ? '?' . http_build_query($query) : '') . '#paket';
}

$testimonials = [
    ['name' => 'Sinta R.',  'trip' => 'Nusa Penida',  'text' => 'Itinerary rapi, guide ramah, dan tidak ada biaya tersembunyi. Liburan keluarga kami jadi tanpa ribet!'],
    ['name' => 'Budi A.',   'trip' => 'Sunrise Bromo', 'text' => 'Jeep dan penjemputan tepat waktu. Pemandangan sunrise-nya luar biasa, worth it banget.'],
    ['name' => 'Maya P.',   'trip' => 'Borobudur & Jogja', 'text' => 'Workshop batiknya seru. Booking gampang, konfirmasi cepat lewat WhatsApp.'],
];

$pageTitle = 'JalanYuk - Paket Wisata Indonesia Pantai, Gunung & Budaya';
require __DIR__ . '/includes/header.php';
?>

<!-- HERO -->
<section class="relative bg-gradient-to-br from-ocean-600 via-ocean-500 to-ocean-200 overflow-hidden">
    <div class="absolute -right-24 -top-24 w-96 h-96 rounded-full bg-sunset-400/20 blur-3xl" aria-hidden="true"></div>
    <div class="relative max-w-6xl mx-auto px-4 py-16 md:py-24 text-center text-white">
        <p class="inline-block bg-white/20 text-xs font-semibold tracking-wide px-3 py-1 rounded-full mb-4">Jelajahi Nusantara</p>
        <h1 class="text-3xl md:text-5xl font-bold leading-tight">Liburan Impian Dimulai<br class="hidden md:block"> dari <span class="text-sunset-400">JalanYuk</span></h1>
        <p class="mt-4 max-w-xl mx-auto text-ocean-50">Pilih paket wisata pantai, gunung, dan budaya terbaik dengan harga transparan.</p>

        <form action="index.php#paket" method="get" role="search"
              class="mt-8 max-w-2xl mx-auto bg-white rounded-2xl md:rounded-full p-2 flex flex-col md:flex-row gap-2 shadow-xl">
            <label for="q" class="sr-only">Cari destinasi atau kata kunci</label>
            <input id="q" name="q" type="search" value="<?= h($q) ?>" maxlength="100" placeholder="Cari destinasi, mis. Bali, Bromo, Raja Ampat..."
                   class="flex-1 px-5 py-3 rounded-full text-slate-700 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-ocean-500">
            <?php if ($category !== ''): ?><input type="hidden" name="kategori" value="<?= h($category) ?>"><?php endif; ?>
            <button type="submit" class="bg-sunset-500 hover:bg-sunset-600 text-white font-semibold px-8 py-3 rounded-full transition">Cari</button>
        </form>
    </div>
</section>

<!-- KATALOG -->
<section id="paket" class="max-w-6xl mx-auto px-4 pt-16 scroll-mt-20">
    <div class="text-center mb-8">
        <h2 class="text-2xl md:text-3xl font-bold text-ocean-900">Paket Wisata Pilihan</h2>
        <p class="mt-2 text-slate-500">
            <?php if ($q !== ''): ?>Hasil untuk "<strong><?= h($q) ?></strong>" &middot; <?php endif; ?>
            <?= count($packages) ?> paket ditemukan
        </p>
    </div>

    <div class="flex flex-wrap justify-center gap-2 mb-10" role="group" aria-label="Filter kategori">
        <?php foreach (array_merge([''], PACKAGE_CATEGORIES) as $cat):
            $active = $cat === $category; ?>
            <a href="<?= h(filter_url($q, $cat)) ?>" <?= $active ? 'aria-current="true"' : '' ?>
               class="px-5 py-2 rounded-full text-sm font-semibold border transition <?= $active ? 'bg-ocean-600 border-ocean-600 text-white' : 'bg-white border-slate-200 text-slate-600 hover:border-ocean-500 hover:text-ocean-600' ?>">
                <?= $cat === '' ? 'Semua' : h($cat) ?>
            </a>
        <?php endforeach; ?>
    </div>

    <?php if (!$packages): ?>
        <div class="text-center py-16 bg-ocean-50 rounded-2xl">
            <p class="text-lg font-semibold text-ocean-900">Yah, paket tidak ditemukan</p>
            <p class="text-slate-500 mt-1">Coba kata kunci lain atau lihat semua paket.</p>
            <a href="index.php#paket" class="inline-block mt-4 bg-ocean-600 text-white font-semibold px-6 py-2 rounded-full">Lihat Semua Paket</a>
        </div>
    <?php else: ?>
        <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            <?php foreach ($packages as $p): ?>
                <article class="group bg-white rounded-2xl border border-slate-100 shadow-sm hover:shadow-xl transition overflow-hidden flex flex-col">
                    <a href="detail.php?id=<?= (int) $p['id'] ?>" class="block relative aspect-[4/3] overflow-hidden bg-ocean-100">
                        <img src="<?= h($p['image_url']) ?>" alt="Foto <?= h($p['title']) ?>" loading="lazy" data-fallback
                             class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                        <span class="absolute top-3 left-3 text-xs font-semibold px-3 py-1 rounded-full <?= category_badge_class($p['category']) ?>"><?= h($p['category']) ?></span>
                    </a>
                    <div class="p-5 flex flex-col flex-1">
                        <p class="text-xs text-slate-500">&#128205; <?= h($p['location']) ?> &middot; <?= h($p['duration']) ?></p>
                        <h3 class="mt-1 text-lg font-semibold text-ocean-900"><?= h($p['title']) ?></h3>
                        <p class="mt-2 text-sm text-slate-500 line-clamp-2"><?= h($p['description']) ?></p>
                        <div class="mt-auto pt-4 flex items-end justify-between">
                            <div>
                                <p class="text-xs text-slate-400">Mulai dari</p>
                                <p class="text-lg font-bold text-sunset-600"><?= rupiah($p['price']) ?><span class="text-xs font-normal text-slate-400">/orang</span></p>
                            </div>
                            <a href="detail.php?id=<?= (int) $p['id'] ?>" class="bg-ocean-600 hover:bg-ocean-700 text-white text-sm font-semibold px-4 py-2 rounded-full transition">Lihat Detail</a>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>

<!-- TESTIMONI -->
<section id="testimoni" class="max-w-6xl mx-auto px-4 pt-20 scroll-mt-20">
    <h2 class="text-2xl md:text-3xl font-bold text-ocean-900 text-center">Kata Mereka</h2>
    <div class="mt-8 grid gap-6 md:grid-cols-3">
        <?php foreach ($testimonials as $t): ?>
            <figure class="bg-ocean-50 rounded-2xl p-6">
                <div class="text-sunset-500 text-lg" aria-label="Rating 5 dari 5">&#9733;&#9733;&#9733;&#9733;&#9733;</div>
                <blockquote class="mt-3 text-sm text-slate-600 leading-relaxed">&ldquo;<?= h($t['text']) ?>&rdquo;</blockquote>
                <figcaption class="mt-4 text-sm"><strong class="text-ocean-900"><?= h($t['name']) ?></strong> <span class="text-slate-400">&middot; <?= h($t['trip']) ?></span></figcaption>
            </figure>
        <?php endforeach; ?>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
