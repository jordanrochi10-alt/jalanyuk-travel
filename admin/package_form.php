<?php
declare(strict_types=1);
require_once __DIR__ . '/auth.php';

$id      = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) ?: null;
$editing = $id !== null;

$data = ['title' => '', 'location' => '', 'category' => 'Pantai', 'price' => '', 'duration' => '', 'description' => '', 'itinerary' => '', 'image_url' => ''];

if ($editing) {
    $stmt = $pdo->prepare('SELECT * FROM packages WHERE id = :id');
    $stmt->execute([':id' => $id]);
    $row = $stmt->fetch();
    if (!$row) {
        flash('err', 'Paket tidak ditemukan.');
        header('Location: index.php#paket');
        exit;
    }
    $data = array_intersect_key($row, $data);
    $data['price'] = (string) (int) $row['price'];
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_valid($_POST['csrf'] ?? null)) {
        $errors[] = 'Sesi formulir kedaluwarsa. Muat ulang halaman lalu coba lagi.';
    }
    foreach (array_keys($data) as $k) {
        $data[$k] = trim((string) ($_POST[$k] ?? ''));
    }

    if ($data['title'] === '' || mb_strlen($data['title']) > 150)    $errors[] = 'Judul wajib diisi (maks. 150 karakter).';
    if ($data['location'] === '' || mb_strlen($data['location']) > 100) $errors[] = 'Lokasi wajib diisi (maks. 100 karakter).';
    if (!in_array($data['category'], PACKAGE_CATEGORIES, true))       $errors[] = 'Kategori tidak valid.';
    $price = filter_var($data['price'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 999999999]]);
    if ($price === false)                                              $errors[] = 'Harga harus berupa angka bulat positif (tanpa titik/koma).';
    if ($data['duration'] === '' || mb_strlen($data['duration']) > 50) $errors[] = 'Durasi wajib diisi (maks. 50 karakter), mis. "3 Hari 2 Malam".';
    if ($data['description'] === '')                                   $errors[] = 'Deskripsi wajib diisi.';
    if ($data['itinerary'] === '')                                     $errors[] = 'Itinerary wajib diisi (satu hari per baris, mis. "Hari 1: ...").';
    $scheme = strtolower((string) parse_url($data['image_url'], PHP_URL_SCHEME));
    if (!filter_var($data['image_url'], FILTER_VALIDATE_URL) || !in_array($scheme, ['http', 'https'], true) || mb_strlen($data['image_url']) > 500) {
        $errors[] = 'URL gambar harus diawali http:// atau https:// (maks. 500 karakter).';
    }

    if (!$errors) {
        $params = [
            ':title' => $data['title'], ':location' => $data['location'], ':category' => $data['category'],
            ':price' => $price, ':duration' => $data['duration'], ':description' => $data['description'],
            ':itinerary' => $data['itinerary'], ':image_url' => $data['image_url'],
        ];
        if ($editing) {
            $params[':id'] = $id;
            $pdo->prepare('UPDATE packages SET title=:title, location=:location, category=:category, price=:price, duration=:duration,
                           description=:description, itinerary=:itinerary, image_url=:image_url WHERE id=:id')->execute($params);
            flash('ok', 'Paket berhasil diperbarui.');
        } else {
            $pdo->prepare('INSERT INTO packages (title, location, category, price, duration, description, itinerary, image_url)
                           VALUES (:title, :location, :category, :price, :duration, :description, :itinerary, :image_url)')->execute($params);
            flash('ok', 'Paket baru berhasil ditambahkan.');
        }
        header('Location: index.php#paket');
        exit;
    }
}

$adminTitle = $editing ? 'Edit Paket' : 'Tambah Paket';
$inputCls = 'w-full rounded-xl border border-slate-200 px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-ocean-500';
require __DIR__ . '/_top.php';
?>
<a href="index.php#paket" class="text-sm text-ocean-600 hover:underline">&larr; Kembali ke dashboard</a>
<h1 class="mt-2 text-2xl font-bold text-ocean-900"><?= h($adminTitle) ?></h1>

<?php if ($errors): ?>
    <div class="mt-4 bg-red-50 border border-red-200 text-red-800 text-sm rounded-xl p-4" role="alert">
        <ul class="list-disc pl-5 space-y-1"><?php foreach ($errors as $e): ?><li><?= h($e) ?></li><?php endforeach; ?></ul>
    </div>
<?php endif; ?>

<form method="post" class="mt-6 bg-white rounded-2xl border border-slate-100 shadow-sm p-6 grid gap-5 md:grid-cols-2" novalidate>
    <input type="hidden" name="csrf" value="<?= h(csrf_token()) ?>">

    <div class="md:col-span-2">
        <label for="title" class="block text-sm font-medium mb-1">Judul Paket</label>
        <input id="title" name="title" type="text" required maxlength="150" value="<?= h($data['title']) ?>" class="<?= $inputCls ?>">
    </div>
    <div>
        <label for="location" class="block text-sm font-medium mb-1">Lokasi</label>
        <input id="location" name="location" type="text" required maxlength="100" value="<?= h($data['location']) ?>" class="<?= $inputCls ?>">
    </div>
    <div>
        <label for="category" class="block text-sm font-medium mb-1">Kategori</label>
        <select id="category" name="category" class="<?= $inputCls ?>">
            <?php foreach (PACKAGE_CATEGORIES as $c): ?>
                <option value="<?= h($c) ?>" <?= $data['category'] === $c ? 'selected' : '' ?>><?= h($c) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div>
        <label for="price" class="block text-sm font-medium mb-1">Harga per Orang (Rp)</label>
        <input id="price" name="price" type="number" required min="1" step="1" inputmode="numeric" value="<?= h($data['price']) ?>" class="<?= $inputCls ?>">
    </div>
    <div>
        <label for="duration" class="block text-sm font-medium mb-1">Durasi</label>
        <input id="duration" name="duration" type="text" required maxlength="50" placeholder="3 Hari 2 Malam" value="<?= h($data['duration']) ?>" class="<?= $inputCls ?>">
    </div>
    <div class="md:col-span-2">
        <label for="image_url" class="block text-sm font-medium mb-1">URL Gambar</label>
        <input id="image_url" name="image_url" type="url" required maxlength="500" placeholder="https://images.unsplash.com/..." value="<?= h($data['image_url']) ?>" class="<?= $inputCls ?>">
    </div>
    <div class="md:col-span-2">
        <label for="description" class="block text-sm font-medium mb-1">Deskripsi</label>
        <textarea id="description" name="description" required rows="4" class="<?= $inputCls ?>"><?= h($data['description']) ?></textarea>
    </div>
    <div class="md:col-span-2">
        <label for="itinerary" class="block text-sm font-medium mb-1">Itinerary <span class="text-slate-400 font-normal">(satu hari per baris, format "Hari 1: kegiatan")</span></label>
        <textarea id="itinerary" name="itinerary" required rows="6" class="<?= $inputCls ?>"><?= h($data['itinerary']) ?></textarea>
    </div>

    <div class="md:col-span-2 flex gap-3">
        <button type="submit" class="bg-sunset-500 hover:bg-sunset-600 text-white font-semibold px-8 py-3 rounded-full"><?= $editing ? 'Simpan Perubahan' : 'Tambah Paket' ?></button>
        <a href="index.php#paket" class="px-8 py-3 rounded-full border border-slate-200 font-semibold hover:bg-slate-50">Batal</a>
    </div>
</form>
<?php require __DIR__ . '/_bottom.php'; ?>
