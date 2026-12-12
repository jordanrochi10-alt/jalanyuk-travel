<?php if (!function_exists('h')) { http_response_code(403); exit; } ?>
<?php
/** @var string $adminTitle */
$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex,nofollow">
    <title><?= h($adminTitle ?? 'Dashboard') ?> - Admin JalanYuk</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script>tailwind.config={theme:{extend:{fontFamily:{sans:['Poppins','sans-serif']},colors:{ocean:{50:'#eefaff',100:'#d7f2ff',500:'#0ea5c9',600:'#0284a8',700:'#036a89',900:'#0b3b4d'},sunset:{500:'#f97316',600:'#ea580c'}}}}}</script>
</head>
<body class="font-sans bg-slate-50 text-slate-700 antialiased">
<header class="bg-ocean-900 text-white">
    <div class="max-w-7xl mx-auto px-4 h-14 flex items-center justify-between gap-4">
        <a href="index.php" class="text-lg font-bold">Jalan<span class="text-sunset-500">Yuk</span> <span class="text-xs font-normal text-ocean-100">Admin</span></a>
        <nav class="flex items-center gap-4 text-sm">
            <a href="index.php#paket" class="hover:text-sunset-500 hidden sm:inline">Paket</a>
            <a href="index.php#pesanan" class="hover:text-sunset-500 hidden sm:inline">Pesanan</a>
            <a href="../index.php" target="_blank" rel="noopener" class="hover:text-sunset-500 hidden sm:inline">Lihat Website</a>
            <span class="text-ocean-100 hidden md:inline">Halo, <?= h($_SESSION['admin_name'] ?? '') ?></span>
            <form method="post" action="logout.php">
                <input type="hidden" name="csrf" value="<?= h(csrf_token()) ?>">
                <button type="submit" class="bg-white/10 hover:bg-white/20 px-3 py-1.5 rounded-full text-xs font-semibold">Keluar</button>
            </form>
        </nav>
    </div>
</header>
<main class="max-w-7xl mx-auto px-4 py-8">
<?php if ($flash): ?>
    <div class="mb-6 rounded-xl border p-4 text-sm <?= $flash['type'] === 'ok' ? 'bg-emerald-50 border-emerald-200 text-emerald-800' : 'bg-red-50 border-red-200 text-red-800' ?>" role="status">
        <?= h($flash['message']) ?>
    </div>
<?php endif; ?>
