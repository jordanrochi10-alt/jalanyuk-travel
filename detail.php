<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/functions.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
if (!$id) {
    http_response_code(404);
}

$package = null;
if ($id) {
    $stmt = $pdo->prepare('SELECT * FROM packages WHERE id = :id');
    $stmt->execute([':id' => $id]);
    $package = $stmt->fetch() ?: null;
}

if (!$package) {
    http_response_code(404);
    $pageTitle = 'Paket tidak ditemukan - JalanYuk';
    require __DIR__ . '/includes/header.php';
    echo '<section class="max-w-xl mx-auto px-4 py-24 text-center"><h1 class="text-2xl font-bold text-ocean-900">Paket tidak ditemukan</h1>'
       . '<p class="mt-2 text-slate-500">Paket yang kamu cari mungkin sudah tidak tersedia.</p>'
       . '<a href="index.php#paket" class="inline-block mt-6 bg-ocean-600 text-white font-semibold px-6 py-3 rounded-full">Lihat Semua Paket</a></section>';
    require __DIR__ . '/includes/footer.php';
    exit;
}

$user    = current_user();
$errors  = [];
$old     = [
    'customer_name' => $user['name'] ?? '',
    'email'         => $user['email'] ?? '',
    'phone'         => $user['phone'] ?? '',
    'travel_date'   => '',
    'guests'        => '1',
];
$minDate = (new DateTimeImmutable('+3 days'))->format('Y-m-d');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!$user) {
        header('Location: login.php?auth=1&redirect=' . urlencode('detail.php?id=' . (int) $package['id']));
        exit;
    }
    if (!csrf_valid($_POST['csrf'] ?? null)) {
        $errors[] = 'Sesi formulir kedaluwarsa. Silakan muat ulang halaman dan coba lagi.';
    }

    $old = [
        'customer_name' => trim((string) ($_POST['customer_name'] ?? '')),
        'email'         => trim((string) ($_POST['email'] ?? '')),
        'phone'         => trim((string) ($_POST['phone'] ?? '')),
        'travel_date'   => trim((string) ($_POST['travel_date'] ?? '')),
        'guests'        => trim((string) ($_POST['guests'] ?? '1')),
    ];

    $nameLen = mb_strlen($old['customer_name']);
    if ($nameLen < 3 || $nameLen > 100) {
        $errors[] = 'Nama lengkap harus 3-100 karakter.';
    }
    if (!filter_var($old['email'], FILTER_VALIDATE_EMAIL) || mb_strlen($old['email']) > 150) {
        $errors[] = 'Format email tidak valid.';
    }
    $phone = preg_replace('/[\s\-().]/', '', $old['phone']);
    if (!preg_match('/^(\+62|62|0)8[0-9]{7,12}$/', (string) $phone)) {
        $errors[] = 'Nomor WhatsApp tidak valid (contoh: 081234567890).';
    }
    $date = DateTimeImmutable::createFromFormat('!Y-m-d', $old['travel_date']);
    if (!$date || $date->format('Y-m-d') !== $old['travel_date'] || $old['travel_date'] < $minDate) {
        $errors[] = 'Tanggal keberangkatan minimal 3 hari dari hari ini.';
    }
    $guests = filter_var($old['guests'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 50]]);
    if ($guests === false) {
        $errors[] = 'Jumlah orang harus antara 1 sampai 50.';
    }

    if (!$errors) {
        // Total dihitung ulang di server; nilai dari browser tidak dipercaya.
        $total = (float) $package['price'] * $guests;
        $ins = $pdo->prepare(
            'INSERT INTO bookings (user_id, package_id, customer_name, email, phone, travel_date, guests, total_price, status)
             VALUES (:user_id, :package_id, :name, :email, :phone, :travel_date, :guests, :total, \'pending\')'
        );
        $ins->execute([
            ':user_id'     => $user['id'],
            ':package_id'  => $package['id'],
            ':name'        => $old['customer_name'],
            ':email'       => $old['email'],
            ':phone'       => $phone,
            ':travel_date' => $old['travel_date'],
            ':guests'      => $guests,
            ':total'       => $total,
        ]);

        $_SESSION['last_booking'] = [
            'id'      => (int) $pdo->lastInsertId(),
            'package' => (int) $package['id'],
            'name'    => $old['customer_name'],
            'email'   => $old['email'],
            'phone'   => $phone,
            'date'    => $old['travel_date'],
            'guests'  => $guests,
            'total'   => $total,
        ];
        unset($_SESSION['csrf']);
        header('Location: detail.php?id=' . (int) $package['id'] . '&sukses=1');
        exit;
    }
}

// Ringkasan sukses (dari session, sekali tampil)
$success = null;
if (isset($_GET['sukses']) && !empty($_SESSION['last_booking']) && $_SESSION['last_booking']['package'] === (int) $package['id']) {
    $success = $_SESSION['last_booking'];
    unset($_SESSION['last_booking']);
}

$itinerary = array_values(array_filter(array_map('trim', preg_split('/\R/', (string) $package['itinerary']) ?: [])));

$pageTitle = $package['title'] . ' - JalanYuk';
$pageDesc  = mb_substr((string) $package['description'], 0, 150);
$extraScript = 'assets/js/booking.js';
require __DIR__ . '/includes/header.php';
?>

<div class="max-w-6xl mx-auto px-4 pt-6">
    <a href="index.php#paket" class="text-sm text-ocean-600 hover:underline">&larr; Kembali ke semua paket</a>
</div>

<?php if ($success): ?>
<section class="max-w-2xl mx-auto px-4 pt-8" aria-live="polite">
    <div class="bg-emerald-50 border border-emerald-200 rounded-2xl p-6 md:p-8">
        <div class="flex items-center gap-3">
            <span class="flex h-10 w-10 items-center justify-center rounded-full bg-emerald-500 text-white text-xl">&#10003;</span>
            <div>
                <h2 class="text-xl font-bold text-emerald-900">Pesanan berhasil dikirim!</h2>
                <p class="text-sm text-emerald-800">Kode pesanan: <strong>JY-<?= str_pad((string) $success['id'], 5, '0', STR_PAD_LEFT) ?></strong>. Tim kami akan menghubungimu via WhatsApp.</p>
            </div>
        </div>
        <dl class="mt-6 grid grid-cols-3 gap-y-2 text-sm bg-white rounded-xl p-4">
            <dt class="text-slate-500">Paket</dt><dd class="col-span-2 font-medium"><?= h($package['title']) ?></dd>
            <dt class="text-slate-500">Nama</dt><dd class="col-span-2 font-medium"><?= h($success['name']) ?></dd>
            <dt class="text-slate-500">Kontak</dt><dd class="col-span-2 font-medium"><?= h($success['phone']) ?> &middot; <?= h($success['email']) ?></dd>
            <dt class="text-slate-500">Berangkat</dt><dd class="col-span-2 font-medium"><?= h(date('d M Y', strtotime($success['date']))) ?></dd>
            <dt class="text-slate-500">Peserta</dt><dd class="col-span-2 font-medium"><?= (int) $success['guests'] ?> orang</dd>
            <dt class="text-slate-500">Total</dt><dd class="col-span-2 font-bold text-sunset-600"><?= rupiah($success['total']) ?></dd>
        </dl>
        <div class="mt-6 flex flex-col sm:flex-row gap-3">
            <a href="my_bookings.php" class="text-center bg-ocean-600 hover:bg-ocean-700 text-white font-semibold px-6 py-3 rounded-full">Lihat Pesanan Saya</a>
            <a href="<?= h($WORDPRESS_URL) ?>" target="_blank" rel="noopener noreferrer" class="text-center bg-sunset-500 hover:bg-sunset-600 text-white font-semibold px-6 py-3 rounded-full">Lanjut ke WordPress</a>
        </div>
    </div>
</section>
<?php endif; ?>

<section class="max-w-6xl mx-auto px-4 pt-6 grid gap-10 lg:grid-cols-3">
    <!-- Detail -->
    <article class="lg:col-span-2">
        <div class="aspect-[16/9] rounded-2xl overflow-hidden bg-ocean-100">
            <img src="<?= h($package['image_url']) ?>" alt="Foto <?= h($package['title']) ?>" data-fallback class="w-full h-full object-cover">
        </div>
        <div class="mt-6 flex flex-wrap items-center gap-2">
            <span class="text-xs font-semibold px-3 py-1 rounded-full <?= category_badge_class($package['category']) ?>"><?= h($package['category']) ?></span>
            <span class="text-sm text-slate-500">&#128205; <?= h($package['location']) ?></span>
            <span class="text-sm text-slate-500">&middot; &#128337; <?= h($package['duration']) ?></span>
        </div>
        <h1 class="mt-3 text-2xl md:text-4xl font-bold text-ocean-900"><?= h($package['title']) ?></h1>
        <p class="mt-4 leading-relaxed text-slate-600"><?= nl2br(h($package['description'])) ?></p>

        <h2 class="mt-10 text-xl font-bold text-ocean-900">Itinerary</h2>
        <ol class="mt-4 space-y-4 border-l-2 border-ocean-200 pl-6">
            <?php foreach ($itinerary as $line): ?>
                <?php
                $parts = explode(':', $line, 2);
                $hasLabel = count($parts) === 2 && mb_strlen($parts[0]) <= 12;
                ?>
                <li class="relative">
                    <span class="absolute -left-[31px] top-1.5 h-3 w-3 rounded-full bg-sunset-500 ring-4 ring-white"></span>
                    <?php if ($hasLabel): ?>
                        <p class="font-semibold text-ocean-700"><?= h($parts[0]) ?></p>
                        <p class="text-sm text-slate-600"><?= h(trim($parts[1])) ?></p>
                    <?php else: ?>
                        <p class="text-sm text-slate-600"><?= h($line) ?></p>
                    <?php endif; ?>
                </li>
            <?php endforeach; ?>
        </ol>
    </article>

    <!-- Form booking -->
    <aside class="lg:col-span-1">
        <div class="lg:sticky lg:top-24 bg-white border border-slate-100 rounded-2xl shadow-lg p-6">
            <p class="text-xs text-slate-400">Harga per orang</p>
            <p class="text-2xl font-bold text-sunset-600"><?= rupiah($package['price']) ?></p>

            <?php if ($errors): ?>
                <div class="mt-4 bg-red-50 border border-red-200 text-red-800 text-sm rounded-xl p-3" role="alert">
                    <ul class="list-disc pl-5 space-y-1"><?php foreach ($errors as $e): ?><li><?= h($e) ?></li><?php endforeach; ?></ul>
                </div>
            <?php endif; ?>

            <?php if (!$user): ?>
                <?php $detailRedirect = urlencode('detail.php?id=' . (int) $package['id']); ?>
                <div class="mt-5 rounded-xl bg-ocean-50 border border-ocean-100 p-4 text-sm text-ocean-900">
                    <p class="font-semibold">Masuk untuk memesan tiket</p>
                    <p class="mt-1 text-xs text-slate-600 leading-relaxed">Untuk memesan paket wisata dan memantau status pesanan, silakan masuk atau daftar akun terlebih dahulu.</p>
                </div>
                <div class="mt-4 space-y-2.5">
                    <a href="login.php?auth=1&redirect=<?= $detailRedirect ?>"
                       class="block w-full text-center bg-ocean-600 hover:bg-ocean-700 text-white font-semibold py-3 rounded-full transition">Masuk ke Akun</a>
                    <a href="register.php?redirect=<?= $detailRedirect ?>"
                       class="block w-full text-center bg-sunset-500 hover:bg-sunset-600 text-white font-semibold py-3 rounded-full transition">Daftar Akun Baru</a>
                </div>
            <?php else: ?>
                <form id="booking-form" method="post" action="detail.php?id=<?= (int) $package['id'] ?>#booking-form"
                      data-price="<?= h((string) (float) $package['price']) ?>" class="mt-5 space-y-4" novalidate>
                    <input type="hidden" name="csrf" value="<?= h(csrf_token()) ?>">

                    <div>
                        <label for="customer_name" class="block text-sm font-medium mb-1">Nama Lengkap</label>
                        <input id="customer_name" name="customer_name" type="text" required minlength="3" maxlength="100" autocomplete="name"
                               value="<?= h($old['customer_name']) ?>" class="w-full rounded-xl border border-slate-200 px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-ocean-500">
                    </div>
                    <div>
                        <label for="email" class="block text-sm font-medium mb-1">Email</label>
                        <input id="email" name="email" type="email" required maxlength="150" autocomplete="email"
                               value="<?= h($old['email']) ?>" class="w-full rounded-xl border border-slate-200 px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-ocean-500">
                    </div>
                    <div>
                        <label for="phone" class="block text-sm font-medium mb-1">No. WhatsApp</label>
                        <input id="phone" name="phone" type="tel" required inputmode="tel" placeholder="081234567890" autocomplete="tel"
                               value="<?= h($old['phone']) ?>" class="w-full rounded-xl border border-slate-200 px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-ocean-500">
                    </div>
                    <div>
                        <label for="travel_date" class="block text-sm font-medium mb-1">Tanggal Berangkat</label>
                        <input id="travel_date" name="travel_date" type="date" required min="<?= h($minDate) ?>"
                               value="<?= h($old['travel_date']) ?>" class="w-full rounded-xl border border-slate-200 px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-ocean-500">
                    </div>
                    <div>
                        <label for="guests" class="block text-sm font-medium mb-1">Jumlah Orang</label>
                        <div class="flex items-center gap-2">
                            <button type="button" data-step="-1" aria-label="Kurangi" class="h-11 w-11 rounded-xl border border-slate-200 text-lg hover:bg-slate-50">&minus;</button>
                            <input id="guests" name="guests" type="number" min="1" max="50" required value="<?= h($old['guests']) ?>"
                                   class="w-full text-center rounded-xl border border-slate-200 px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-ocean-500">
                            <button type="button" data-step="1" aria-label="Tambah" class="h-11 w-11 rounded-xl border border-slate-200 text-lg hover:bg-slate-50">+</button>
                        </div>
                    </div>

                    <div class="rounded-xl bg-ocean-50 p-4" aria-live="polite">
                        <p id="summary-guests" class="text-xs text-slate-500"></p>
                        <p class="text-sm text-slate-600">Total Harga</p>
                        <p id="total-price" class="text-2xl font-bold text-ocean-700"><?= rupiah($package['price']) ?></p>
                    </div>

                    <button type="submit" class="w-full bg-sunset-500 hover:bg-sunset-600 disabled:opacity-60 text-white font-semibold py-3 rounded-full transition">Pesan Sekarang</button>
                    <p class="text-xs text-slate-400 text-center">Tanpa pembayaran di muka. Tim kami akan mengonfirmasi via WhatsApp.</p>
                </form>
            <?php endif; ?>
        </div>
    </aside>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
