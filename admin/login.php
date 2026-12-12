<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/functions.php';

header('Cache-Control: no-store');

if (!empty($_SESSION['admin_id'])) {
    header('Location: index.php');
    exit;
}

$error    = '';
$username = '';
$now      = time();
$locked   = isset($_SESSION['login_lock']) && $_SESSION['login_lock'] > $now;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = mb_substr(trim((string) ($_POST['username'] ?? '')), 0, 50);
    $password = (string) ($_POST['password'] ?? '');

    if ($locked) {
        $error = 'Terlalu banyak percobaan. Coba lagi dalam ' . ($_SESSION['login_lock'] - $now) . ' detik.';
    } elseif (!csrf_valid($_POST['csrf'] ?? null)) {
        $error = 'Sesi formulir kedaluwarsa. Muat ulang halaman.';
    } else {
        $stmt = $pdo->prepare('SELECT id, username, password_hash FROM admins WHERE username = :u LIMIT 1');
        $stmt->execute([':u' => $username]);
        $admin = $stmt->fetch();

        // Selalu jalankan password_verify agar waktu respons seragam
        $hash = $admin['password_hash'] ?? '$2y$10$usesomesillystringforsaltuQeRz9q1C0S4tYk5wJm0uL1p3y2e6a';
        $ok   = password_verify($password, $hash) && $admin;

        if ($ok) {
            session_regenerate_id(true);
            $_SESSION['admin_id']   = (int) $admin['id'];
            $_SESSION['admin_name'] = $admin['username'];
            $_SESSION['admin_last'] = time();
            unset($_SESSION['login_fail'], $_SESSION['login_lock']);
            if (password_needs_rehash($admin['password_hash'], PASSWORD_DEFAULT)) {
                $pdo->prepare('UPDATE admins SET password_hash = :h WHERE id = :id')
                    ->execute([':h' => password_hash($password, PASSWORD_DEFAULT), ':id' => $admin['id']]);
            }
            header('Location: index.php');
            exit;
        }

        $_SESSION['login_fail'] = ($_SESSION['login_fail'] ?? 0) + 1;
        if ($_SESSION['login_fail'] >= 5) {
            $_SESSION['login_lock'] = time() + 60;
            $_SESSION['login_fail'] = 0;
            $error = 'Terlalu banyak percobaan. Coba lagi dalam 60 detik.';
        } else {
            $error = 'Username atau password salah.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex,nofollow">
    <title>Login Admin - JalanYuk</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script>tailwind.config={theme:{extend:{fontFamily:{sans:['Poppins','sans-serif']},colors:{ocean:{50:'#eefaff',500:'#0ea5c9',600:'#0284a8',700:'#036a89',900:'#0b3b4d'},sunset:{500:'#f97316',600:'#ea580c'}}}}}</script>
</head>
<body class="font-sans min-h-screen flex items-center justify-center bg-gradient-to-br from-ocean-600 to-ocean-50 px-4">
    <main class="w-full max-w-sm bg-white rounded-2xl shadow-xl p-8">
        <p class="text-center text-2xl font-bold text-ocean-600">Jalan<span class="text-sunset-500">Yuk</span></p>
        <h1 class="text-center text-sm text-slate-500 mt-1">Masuk ke Dashboard Admin</h1>

        <?php if (isset($_GET['expired'])): ?>
            <p class="mt-4 bg-amber-50 border border-amber-200 text-amber-800 text-sm rounded-xl p-3" role="alert">Sesi berakhir, silakan login kembali.</p>
        <?php endif; ?>
        <?php if (isset($_GET['bye'])): ?>
            <p class="mt-4 bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm rounded-xl p-3" role="status">Kamu sudah keluar.</p>
        <?php endif; ?>
        <?php if ($error): ?>
            <p class="mt-4 bg-red-50 border border-red-200 text-red-800 text-sm rounded-xl p-3" role="alert"><?= h($error) ?></p>
        <?php endif; ?>

        <form method="post" class="mt-6 space-y-4">
            <input type="hidden" name="csrf" value="<?= h(csrf_token()) ?>">
            <div>
                <label for="username" class="block text-sm font-medium mb-1">Username</label>
                <input id="username" name="username" type="text" required maxlength="50" autocomplete="username" autofocus
                       value="<?= h($username) ?>" class="w-full rounded-xl border border-slate-200 px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-ocean-500">
            </div>
            <div>
                <label for="password" class="block text-sm font-medium mb-1">Password</label>
                <input id="password" name="password" type="password" required autocomplete="current-password"
                       class="w-full rounded-xl border border-slate-200 px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-ocean-500">
            </div>
            <button type="submit" class="w-full bg-sunset-500 hover:bg-sunset-600 text-white font-semibold py-3 rounded-full transition">Masuk</button>
        </form>
        <a href="../index.php" class="block text-center text-xs text-slate-400 hover:text-slate-600 mt-5">&larr; Kembali ke website</a>
    </main>
</body>
</html>
