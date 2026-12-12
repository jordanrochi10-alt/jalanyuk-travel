<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/functions.php';

$redirect = safe_redirect_path($_GET['redirect'] ?? $_POST['redirect'] ?? '');

if (current_user()) {
    header('Location: ' . $redirect);
    exit;
}

$error  = '';
$email  = '';
$now    = time();
$locked = isset($_SESSION['user_lock']) && $_SESSION['user_lock'] > $now;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = mb_strtolower(trim((string) ($_POST['email'] ?? '')));
    $password = (string) ($_POST['password'] ?? '');

    if ($locked) {
        $error = 'Terlalu banyak percobaan. Coba lagi dalam ' . ($_SESSION['user_lock'] - $now) . ' detik.';
    } elseif (!csrf_valid($_POST['csrf'] ?? null)) {
        $error = 'Sesi formulir kedaluwarsa. Muat ulang halaman dan coba lagi.';
    } else {
        $stmt = $pdo->prepare('SELECT id, name, email, phone, password_hash FROM users WHERE email = :email LIMIT 1');
        $stmt->execute([':email' => $email]);
        $user = $stmt->fetch();

        $hash = $user['password_hash'] ?? '$2y$10$usesomesillystringforsaltuQeRz9q1C0S4tYk5wJm0uL1p3y2e6a';
        if (password_verify($password, $hash) && $user) {
            session_regenerate_id(true);
            $_SESSION['user_id']    = (int) $user['id'];
            $_SESSION['user_name']  = $user['name'];
            $_SESSION['user_email'] = $user['email'];
            $_SESSION['user_phone'] = $user['phone'];
            unset($_SESSION['user_fail'], $_SESSION['user_lock'], $_SESSION['csrf']);

            if (password_needs_rehash($user['password_hash'], PASSWORD_DEFAULT)) {
                $pdo->prepare('UPDATE users SET password_hash = :h WHERE id = :id')
                    ->execute([':h' => password_hash($password, PASSWORD_DEFAULT), ':id' => $user['id']]);
            }
            header('Location: ' . $redirect);
            exit;
        }

        $_SESSION['user_fail'] = ($_SESSION['user_fail'] ?? 0) + 1;
        if ($_SESSION['user_fail'] >= 5) {
            $_SESSION['user_lock'] = time() + 60;
            $_SESSION['user_fail'] = 0;
            $error = 'Terlalu banyak percobaan. Coba lagi dalam 60 detik.';
        } else {
            $error = 'Email atau password salah.';
        }
    }
}

$pageTitle = 'Masuk Akun - JalanYuk';
$inputCls  = 'w-full rounded-xl border border-slate-200 px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-ocean-500';
require __DIR__ . '/includes/header.php';
?>

<section class="max-w-md mx-auto px-4 py-12">
    <div class="bg-white rounded-2xl border border-slate-100 shadow-lg p-6 md:p-8">
        <h1 class="text-2xl font-bold text-ocean-900">Masuk ke JalanYuk</h1>
        <p class="mt-1 text-sm text-slate-500">Masuk untuk memesan tiket wisata dan melihat riwayat pesananmu.</p>

        <?php if (isset($_GET['auth'])): ?>
            <p class="mt-4 bg-sky-50 border border-sky-200 text-sky-800 text-sm rounded-xl p-3" role="status">Silakan masuk atau daftar akun terlebih dahulu untuk memesan paket wisata.</p>
        <?php endif; ?>
        <?php if ($error): ?>
            <p class="mt-4 bg-red-50 border border-red-200 text-red-800 text-sm rounded-xl p-3" role="alert"><?= h($error) ?></p>
        <?php endif; ?>

        <form method="post" class="mt-6 space-y-4">
            <input type="hidden" name="csrf" value="<?= h(csrf_token()) ?>">
            <input type="hidden" name="redirect" value="<?= h($redirect) ?>">

            <div>
                <label for="email" class="block text-sm font-medium mb-1">Email</label>
                <input id="email" name="email" type="email" required maxlength="150" autocomplete="email" autofocus
                       value="<?= h($email) ?>" class="<?= $inputCls ?>">
            </div>
            <div>
                <label for="password" class="block text-sm font-medium mb-1">Password</label>
                <input id="password" name="password" type="password" required autocomplete="current-password"
                       class="<?= $inputCls ?>">
            </div>

            <button type="submit" class="w-full bg-ocean-600 hover:bg-ocean-700 text-white font-semibold py-3 rounded-full transition">Masuk</button>
        </form>

        <p class="mt-5 text-center text-sm text-slate-500">
            Belum punya akun?
            <a href="register.php<?= $redirect !== 'index.php' ? '?redirect=' . urlencode($redirect) : '' ?>" class="text-sunset-600 font-semibold hover:underline">Daftar sekarang</a>
        </p>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
