<?php
declare(strict_types=1);
require_once __DIR__ . '/auth.php';

const BOOKING_STATUSES = ['pending' => 'Pending', 'confirmed' => 'Confirmed', 'cancelled' => 'Cancelled'];

// ---------- Aksi POST (hapus paket, ubah status pesanan) ----------
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_valid($_POST['csrf'] ?? null)) {
        flash('err', 'Sesi formulir kedaluwarsa. Silakan coba lagi.');
        header('Location: index.php');
        exit;
    }
    $action = (string) ($_POST['action'] ?? '');
    $id     = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);

    if ($action === 'delete_package' && $id) {
        try {
            $pdo->prepare('DELETE FROM packages WHERE id = :id')->execute([':id' => $id]);
            flash('ok', 'Paket berhasil dihapus.');
        } catch (PDOException $e) {
            // FK RESTRICT: paket masih punya pesanan
            flash('err', 'Paket tidak bisa dihapus karena sudah memiliki pesanan. Batalkan/hapus pesanannya terlebih dahulu.');
        }
    } elseif ($action === 'update_status' && $id) {
        $status = (string) ($_POST['status'] ?? '');
        if (isset(BOOKING_STATUSES[$status])) {
            $pdo->prepare('UPDATE bookings SET status = :s WHERE id = :id')->execute([':s' => $status, ':id' => $id]);
            flash('ok', 'Status pesanan JY-' . str_pad((string) $id, 5, '0', STR_PAD_LEFT) . ' diubah menjadi ' . BOOKING_STATUSES[$status] . '.');
        } else {
            flash('err', 'Status tidak valid.');
        }
    } else {
        flash('err', 'Aksi tidak dikenali.');
    }
    header('Location: index.php' . ($action === 'update_status' ? '#pesanan' : '#paket'));
    exit;
}

// ---------- Data ----------
$stats = $pdo->query(
    "SELECT
        (SELECT COUNT(*) FROM packages) AS total_packages,
        (SELECT COUNT(*) FROM bookings) AS total_bookings,
        (SELECT COUNT(*) FROM bookings WHERE status = 'pending') AS pending_bookings,
        (SELECT COALESCE(SUM(total_price), 0) FROM bookings WHERE status <> 'cancelled') AS revenue"
)->fetch();

$packages = $pdo->query(
    'SELECT p.*, (SELECT COUNT(*) FROM bookings b WHERE b.package_id = p.id) AS booking_count
     FROM packages p ORDER BY p.id DESC'
)->fetchAll();

$bookings = $pdo->query(
    'SELECT b.*, p.title AS package_title FROM bookings b JOIN packages p ON p.id = b.package_id ORDER BY b.created_at DESC, b.id DESC'
)->fetchAll();

function status_class(string $s): string
{
    return match ($s) {
        'confirmed' => 'bg-emerald-100 text-emerald-800',
        'cancelled' => 'bg-red-100 text-red-800',
        default     => 'bg-amber-100 text-amber-800',
    };
}

$adminTitle = 'Dashboard';
require __DIR__ . '/_top.php';
?>

<h1 class="text-2xl font-bold text-ocean-900">Dashboard</h1>

<section class="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-4" aria-label="Ringkasan">
    <div class="bg-white rounded-2xl border border-slate-100 p-5 shadow-sm">
        <p class="text-sm text-slate-500">Total Paket Wisata</p>
        <p class="mt-1 text-3xl font-bold text-ocean-600"><?= (int) $stats['total_packages'] ?></p>
    </div>
    <div class="bg-white rounded-2xl border border-slate-100 p-5 shadow-sm">
        <p class="text-sm text-slate-500">Total Pesanan Masuk</p>
        <p class="mt-1 text-3xl font-bold text-ocean-600"><?= (int) $stats['total_bookings'] ?></p>
    </div>
    <div class="bg-white rounded-2xl border border-slate-100 p-5 shadow-sm">
        <p class="text-sm text-slate-500">Pesanan Menunggu</p>
        <p class="mt-1 text-3xl font-bold text-amber-600"><?= (int) $stats['pending_bookings'] ?></p>
    </div>
    <div class="bg-white rounded-2xl border border-slate-100 p-5 shadow-sm">
        <p class="text-sm text-slate-500">Estimasi Pendapatan</p>
        <p class="mt-1 text-2xl font-bold text-sunset-600"><?= rupiah($stats['revenue']) ?></p>
        <p class="text-xs text-slate-400">Di luar pesanan Cancelled</p>
    </div>
</section>

<!-- PAKET -->
<section id="paket" class="mt-12 scroll-mt-4">
    <div class="flex items-center justify-between gap-4">
        <h2 class="text-xl font-bold text-ocean-900">Paket Wisata</h2>
        <a href="package_form.php" class="bg-sunset-500 hover:bg-sunset-600 text-white text-sm font-semibold px-5 py-2 rounded-full">+ Tambah Paket</a>
    </div>
    <div class="mt-4 bg-white rounded-2xl border border-slate-100 shadow-sm overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50 text-xs uppercase text-slate-500">
                <tr>
                    <th class="px-4 py-3">Paket</th><th class="px-4 py-3">Kategori</th><th class="px-4 py-3">Durasi</th>
                    <th class="px-4 py-3">Harga/orang</th><th class="px-4 py-3">Pesanan</th><th class="px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
            <?php if (!$packages): ?>
                <tr><td colspan="6" class="px-4 py-8 text-center text-slate-400">Belum ada paket. Klik "Tambah Paket".</td></tr>
            <?php endif; ?>
            <?php foreach ($packages as $p): ?>
                <tr class="hover:bg-slate-50">
                    <td class="px-4 py-3">
                        <div class="flex items-center gap-3 min-w-[220px]">
                            <img src="<?= h($p['image_url']) ?>" alt="" loading="lazy" class="h-12 w-16 rounded-lg object-cover bg-ocean-100">
                            <div><p class="font-semibold text-ocean-900"><?= h($p['title']) ?></p><p class="text-xs text-slate-500"><?= h($p['location']) ?></p></div>
                        </div>
                    </td>
                    <td class="px-4 py-3"><span class="text-xs font-semibold px-2.5 py-1 rounded-full <?= category_badge_class($p['category']) ?>"><?= h($p['category']) ?></span></td>
                    <td class="px-4 py-3 whitespace-nowrap"><?= h($p['duration']) ?></td>
                    <td class="px-4 py-3 whitespace-nowrap font-medium"><?= rupiah($p['price']) ?></td>
                    <td class="px-4 py-3"><?= (int) $p['booking_count'] ?></td>
                    <td class="px-4 py-3">
                        <div class="flex justify-end gap-2">
                            <a href="../detail.php?id=<?= (int) $p['id'] ?>" target="_blank" rel="noopener" class="px-3 py-1.5 rounded-full border border-slate-200 text-xs hover:bg-slate-100">Lihat</a>
                            <a href="package_form.php?id=<?= (int) $p['id'] ?>" class="px-3 py-1.5 rounded-full bg-ocean-600 hover:bg-ocean-700 text-white text-xs font-semibold">Edit</a>
                            <form method="post" onsubmit="return confirm('Hapus paket &quot;<?= h(addslashes($p['title'])) ?>&quot;? Tindakan ini tidak bisa dibatalkan.');">
                                <input type="hidden" name="csrf" value="<?= h(csrf_token()) ?>">
                                <input type="hidden" name="action" value="delete_package">
                                <input type="hidden" name="id" value="<?= (int) $p['id'] ?>">
                                <button type="submit" class="px-3 py-1.5 rounded-full bg-red-50 hover:bg-red-100 text-red-700 text-xs font-semibold">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>

<!-- PESANAN -->
<section id="pesanan" class="mt-12 scroll-mt-4">
    <h2 class="text-xl font-bold text-ocean-900">Pesanan Masuk</h2>
    <div class="mt-4 bg-white rounded-2xl border border-slate-100 shadow-sm overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50 text-xs uppercase text-slate-500">
                <tr>
                    <th class="px-4 py-3">Kode</th><th class="px-4 py-3">Pelanggan</th><th class="px-4 py-3">Paket</th>
                    <th class="px-4 py-3">Berangkat</th><th class="px-4 py-3">Orang</th><th class="px-4 py-3">Total</th>
                    <th class="px-4 py-3">Status</th><th class="px-4 py-3">Ubah Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
            <?php if (!$bookings): ?>
                <tr><td colspan="8" class="px-4 py-8 text-center text-slate-400">Belum ada pesanan masuk.</td></tr>
            <?php endif; ?>
            <?php foreach ($bookings as $b): ?>
                <tr class="hover:bg-slate-50">
                    <td class="px-4 py-3 whitespace-nowrap font-mono text-xs">JY-<?= str_pad((string) $b['id'], 5, '0', STR_PAD_LEFT) ?></td>
                    <td class="px-4 py-3 min-w-[200px]">
                        <p class="font-semibold text-ocean-900"><?= h($b['customer_name']) ?></p>
                        <p class="text-xs text-slate-500"><?= h($b['email']) ?></p>
                        <a href="https://wa.me/<?= h(preg_replace('/^0/', '62', preg_replace('/\D/', '', $b['phone']))) ?>" target="_blank" rel="noopener noreferrer" class="text-xs text-emerald-600 hover:underline"><?= h($b['phone']) ?> (WhatsApp)</a>
                    </td>
                    <td class="px-4 py-3 min-w-[160px]"><?= h($b['package_title']) ?></td>
                    <td class="px-4 py-3 whitespace-nowrap"><?= h(date('d M Y', strtotime($b['travel_date']))) ?></td>
                    <td class="px-4 py-3"><?= (int) $b['guests'] ?></td>
                    <td class="px-4 py-3 whitespace-nowrap font-medium"><?= rupiah($b['total_price']) ?></td>
                    <td class="px-4 py-3"><span class="text-xs font-semibold px-2.5 py-1 rounded-full <?= status_class($b['status']) ?>"><?= h(BOOKING_STATUSES[$b['status']] ?? $b['status']) ?></span></td>
                    <td class="px-4 py-3">
                        <form method="post" class="flex items-center gap-2">
                            <input type="hidden" name="csrf" value="<?= h(csrf_token()) ?>">
                            <input type="hidden" name="action" value="update_status">
                            <input type="hidden" name="id" value="<?= (int) $b['id'] ?>">
                            <label class="sr-only" for="st-<?= (int) $b['id'] ?>">Status pesanan <?= (int) $b['id'] ?></label>
                            <select id="st-<?= (int) $b['id'] ?>" name="status" class="rounded-lg border border-slate-200 px-2 py-1.5 text-xs">
                                <?php foreach (BOOKING_STATUSES as $val => $label): ?>
                                    <option value="<?= h($val) ?>" <?= $b['status'] === $val ? 'selected' : '' ?>><?= h($label) ?></option>
                                <?php endforeach; ?>
                            </select>
                            <button type="submit" class="px-3 py-1.5 rounded-full bg-ocean-600 hover:bg-ocean-700 text-white text-xs font-semibold">Simpan</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>

<?php require __DIR__ . '/_bottom.php'; ?>
