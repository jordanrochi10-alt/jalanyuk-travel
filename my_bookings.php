<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/functions.php';

$user = current_user();
if (!$user) {
    header('Location: login.php?redirect=my_bookings.php');
    exit;
}

$stmt = $pdo->prepare(
    'SELECT b.*, p.title AS package_title, p.location, p.duration
     FROM bookings b
     JOIN packages p ON p.id = b.package_id
     WHERE b.user_id = :uid
     ORDER BY b.created_at DESC, b.id DESC'
);
$stmt->execute([':uid' => $user['id']]);
$bookings = $stmt->fetchAll();

$pageTitle = 'Pesanan Saya - JalanYuk';
require __DIR__ . '/includes/header.php';
?>

<section class="max-w-5xl mx-auto px-4 py-10">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl md:text-3xl font-bold text-ocean-900">Pesanan Saya</h1>
            <p class="text-sm text-slate-500 mt-1">Riwayat pemesanan tiket wisata atas nama <strong><?= h($user['name']) ?></strong>.</p>
        </div>
        <a href="index.php#paket" class="bg-sunset-500 hover:bg-sunset-600 text-white text-sm font-semibold px-5 py-2.5 rounded-full transition">Pesan Paket Lain</a>
    </div>

    <?php if (!$bookings): ?>
        <div class="mt-8 bg-ocean-50 rounded-2xl p-10 text-center">
            <p class="text-lg font-semibold text-ocean-900">Belum ada pesanan</p>
            <p class="text-sm text-slate-500 mt-1">Yuk pilih paket liburan impianmu sekarang.</p>
            <a href="index.php#paket" class="inline-block mt-4 bg-ocean-600 text-white text-sm font-semibold px-6 py-2.5 rounded-full">Jelajahi Paket</a>
        </div>
    <?php else: ?>
        <div class="mt-6 space-y-4">
            <?php foreach ($bookings as $b):
                [$statusLabel, $statusCls] = booking_status_meta($b['status']); ?>
                <article class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5 flex flex-col md:flex-row md:items-center justify-between gap-4">
                    <div>
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="font-mono text-xs bg-slate-100 text-slate-600 px-2.5 py-1 rounded-full">JY-<?= str_pad((string) $b['id'], 5, '0', STR_PAD_LEFT) ?></span>
                            <span class="text-xs font-semibold px-2.5 py-1 rounded-full <?= $statusCls ?>"><?= h($statusLabel) ?></span>
                        </div>
                        <h2 class="mt-2 text-lg font-semibold text-ocean-900">
                            <a href="detail.php?id=<?= (int) $b['package_id'] ?>" class="hover:text-ocean-600"><?= h($b['package_title']) ?></a>
                        </h2>
                        <p class="text-xs text-slate-500 mt-1">
                            <?= h($b['location']) ?> &middot; <?= h($b['duration']) ?> &middot; Berangkat: <strong><?= h(date('d M Y', strtotime($b['travel_date']))) ?></strong> &middot; <?= (int) $b['guests'] ?> orang
                        </p>
                    </div>
                    <div class="md:text-right">
                        <p class="text-xs text-slate-400">Total Harga</p>
                        <p class="text-xl font-bold text-sunset-600"><?= rupiah($b['total_price']) ?></p>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
