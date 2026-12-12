<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/functions.php';

$redirect = safe_redirect_path($_GET['redirect'] ?? $_POST['redirect'] ?? '');

if (current_user()) {
    header('Location: ' . $redirect);
    exit;
}

$errors = [];
$old    = ['name' => '', 'email' => '', 'phone' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_valid($_POST['csrf'] ?? null)) {
        $errors[] = 'Sesi formulir kedaluwarsa. Muat ulang halaman dan coba lagi.';
    }

    $old = [
        'name'  => trim((string) ($_POST['name'] ?? '')),
        'email' => mb_strtolower(trim((string) ($_POST['email'] ?? ''))),
        'phone' => trim((string) ($_POST['phone'] ?? '')),
    ];
    $password = (string) ($_POST['password'] ?? '');
    $confirm  = (string) ($_POST['password_confirm'] ?? '');

    $nameLen = mb_strlen($old['name']);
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
    if (mb_strlen($password) < 6) {
        $errors[] = 'Password minimal 6 karakter.';
    } elseif ($password !== $confirm) {
        $errors[] = 'Konfirmasi password tidak cocok.';
    }

    if (!$errors) {
        $chk = $pdo->prepare('SELECT id FROM users WHERE email = :email LIMIT 1');
        $chk->execute([':email' => $old['email']]);
        if ($chk->fetch()) {
            $errors[] = 'Email sudah terdaftar. Silakan masuk ke akunmu.';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $ins  = $pdo->prepare(
                'INSERT INTO users (name, email, phone, password_hash) VALUES (:name, :email, :phone, :hash)'
            );
            $ins->execute([
                ':name'  => $old['name'],
                ':email' => $old['email'],
                ':phone' => $phone,
                ':hash'  => $hash,
            ]);

            session_regenerate_id(true);
            $_SESSION['user_id']    = (int) $pdo->lastInsertId();
            $_SESSION['user_name']  = $old['name'];
            $_SESSION['user_email'] = $old['email'];
            $_SESSION['user_phone'] = $phone;
            unset($_SESSION['csrf']);

            header('Location: ' . $redirect);
            exit;
        }
    }
}

$pageTitle = 'Daftar Akun - JalanYuk';
$inputCls  = 'w-full rounded-xl border border-slate-200 px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-ocean-500';
require __DIR__ . '/includes/header.php';
?>

<section class="max-w-md mx-auto px-4 py-12">
    <div class="bg-white rounded-2xl border border-slate-100 shadow-lg p-6 md:p-8">
        <h1 class="text-2xl font-bold text-ocean-900">Daftar Akun Baru</h1>
        <p class="mt-1 text-sm text-slate-500">Buat akun untuk memesan paket wisata dan memantau status pesananmu.</p>

        <?php if ($errors): ?>
            <div class="mt-4 bg-red-50 border border-red-200 text-red-800 text-sm rounded-xl p-3" role="alert">
                <ul class="list-disc pl-5 space-y-1"><?php foreach ($errors as $e): ?><li><?= h($e) ?></li><?php endforeach; ?></ul>
            </div>
        <?php endif; ?>

        <form method="post" class="mt-6 space-y-4" novalidate>
            <input type="hidden" name="csrf" value="<?= h(csrf_token()) ?>">
            <input type="hidden" name="redirect" value="<?= h($redirect) ?>">

            <div>
                <label for="name" class="block text-sm font-medium mb-1">Nama Lengkap</label>
                <input id="name" name="name" type="text" required minlength="3" maxlength="100" autocomplete="name"
                       value="<?= h($old['name']) ?>" class="<?= $inputCls ?>">
            </div>
            <div>
                <label for="email" class="block text-sm font-medium mb-1">Email</label>
                <input id="email" name="email" type="email" required maxlength="150" autocomplete="email"
                       value="<?= h($old['email']) ?>" class="<?= $inputCls ?>">
            </div>
            <div>
                <label for="phone" class="block text-sm font-medium mb-1">No. WhatsApp</label>
                <input id="phone" name="phone" type="tel" required inputmode="tel" placeholder="081234567890" autocomplete="tel"
                       value="<?= h($old['phone']) ?>" class="<?= $inputCls ?>">
            </div>
            <div>
                <label for="password" class="block text-sm font-medium mb-1">Password <span class="text-xs text-slate-400 font-normal">(min. 6 karakter)</span></label>
                <input id="password" name="password" type="password" required minlength="6" autocomplete="new-password"
                       class="<?= $inputCls ?>">
            </div>
            <div>
                <label for="password_confirm" class="block text-sm font-medium mb-1">Konfirmasi Password</label>
                <input id="password_confirm" name="password_confirm" type="password" required minlength="6" autocomplete="new-password"
                       class="<?= $inputCls ?>">
            </div>

            <button type="submit" class="w-full bg-sunset-500 hover:bg-sunset-600 text-white font-semibold py-3 rounded-full transition">Daftar &amp; Lanjutkan</button>
        </form>

        <p class="mt-5 text-center text-sm text-slate-500">
            Sudah punya akun?
            <a href="login.php<?= $redirect !== 'index.php' ? '?redirect=' . urlencode($redirect) : '' ?>" class="text-ocean-600 font-semibold hover:underline">Masuk di sini</a>
        </p>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
