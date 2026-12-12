<?php
/** @var string $pageTitle */
/** @var string $WORDPRESS_URL */
$pageTitle = $pageTitle ?? 'JalanYuk - Paket Wisata Indonesia';
$pageDesc  = $pageDesc ?? 'JalanYuk: paket wisata Indonesia pilihan - pantai, gunung, dan budaya dengan harga transparan.';
$navUser   = current_user();
?>
<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= h($pageTitle) ?></title>
    <meta name="description" content="<?= h($pageDesc) ?>">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['Poppins', 'ui-sans-serif', 'system-ui', 'sans-serif'] },
                    colors: {
                        ocean: { 50:'#eefaff', 100:'#d7f2ff', 200:'#b3e8ff', 500:'#0ea5c9', 600:'#0284a8', 700:'#036a89', 900:'#0b3b4d' },
                        sunset: { 400:'#fb923c', 500:'#f97316', 600:'#ea580c' }
                    }
                }
            }
        };
    </script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>
<body class="font-sans text-slate-700 bg-white antialiased min-h-screen flex flex-col">
<a href="#konten" class="sr-only focus:not-sr-only focus:absolute focus:z-50 focus:bg-white focus:p-3">Lewati ke konten</a>

<header class="sticky top-0 z-40 bg-white/90 backdrop-blur border-b border-slate-100">
    <nav class="max-w-6xl mx-auto px-4 h-16 flex items-center justify-between" aria-label="Navigasi utama">
        <a href="index.php" class="text-2xl font-bold text-ocean-600">Jalan<span class="text-sunset-500">Yuk</span></a>

        <ul class="hidden lg:flex items-center gap-6 text-sm font-medium">
            <li><a class="hover:text-ocean-600" href="index.php">Beranda</a></li>
            <li><a class="hover:text-ocean-600" href="index.php#paket">Paket Wisata</a></li>
            <li><a class="hover:text-ocean-600" href="index.php#testimoni">Testimoni</a></li>
            <li><a class="hover:text-ocean-600" href="index.php#kontak">Kontak</a></li>
        </ul>

        <div class="hidden lg:flex items-center gap-3">
            <?php if ($navUser): ?>
                <a href="my_bookings.php" class="text-sm font-medium text-ocean-700 hover:text-ocean-600 whitespace-nowrap">Pesanan Saya</a>
                <form method="post" action="logout.php" class="inline">
                    <input type="hidden" name="csrf" value="<?= h(csrf_token()) ?>">
                    <button type="submit" class="text-sm font-medium text-slate-500 hover:text-red-600 whitespace-nowrap">Keluar</button>
                </form>
            <?php else: ?>
                <a href="login.php" class="text-sm font-medium text-ocean-700 hover:text-ocean-600 whitespace-nowrap">Masuk</a>
                <a href="register.php" class="text-sm font-semibold border border-ocean-600 text-ocean-600 hover:bg-ocean-50 px-3.5 py-1.5 rounded-full transition whitespace-nowrap">Daftar</a>
            <?php endif; ?>
            <a href="<?= h($WORDPRESS_URL) ?>" target="_blank" rel="noopener noreferrer"
               class="bg-sunset-500 hover:bg-sunset-600 text-white text-sm font-semibold px-4 py-2 rounded-full transition whitespace-nowrap">Arahkan ke WordPress</a>
            <a href="admin/login.php" class="text-xs text-slate-400 hover:text-slate-600 whitespace-nowrap">Admin</a>
        </div>

        <button id="menu-btn" type="button" class="lg:hidden p-2 rounded-lg hover:bg-slate-100"
                aria-label="Buka menu" aria-expanded="false" aria-controls="mobile-menu">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
        </button>
    </nav>

    <div id="mobile-menu" class="hidden lg:hidden border-t border-slate-100 bg-white px-4 pb-4">
        <ul class="flex flex-col py-2 text-sm font-medium">
            <li><a class="block py-3" href="index.php">Beranda</a></li>
            <li><a class="block py-3" href="index.php#paket">Paket Wisata</a></li>
            <li><a class="block py-3" href="index.php#testimoni">Testimoni</a></li>
            <li><a class="block py-3" href="index.php#kontak">Kontak</a></li>
            <?php if ($navUser): ?>
                <li><a class="block py-3 text-ocean-700 font-semibold" href="my_bookings.php">Pesanan Saya (<?= h($navUser['name']) ?>)</a></li>
            <?php endif; ?>
        </ul>
        <?php if ($navUser): ?>
            <form method="post" action="logout.php" class="mb-2">
                <input type="hidden" name="csrf" value="<?= h(csrf_token()) ?>">
                <button type="submit" class="w-full text-center border border-slate-200 text-slate-700 font-semibold px-4 py-2.5 rounded-full">Keluar</button>
            </form>
        <?php else: ?>
            <div class="grid grid-cols-2 gap-2 mb-2">
                <a href="login.php" class="text-center border border-ocean-600 text-ocean-600 font-semibold px-4 py-2.5 rounded-full">Masuk</a>
                <a href="register.php" class="text-center bg-ocean-600 text-white font-semibold px-4 py-2.5 rounded-full">Daftar</a>
            </div>
        <?php endif; ?>
        <a href="<?= h($WORDPRESS_URL) ?>" target="_blank" rel="noopener noreferrer"
           class="block text-center bg-sunset-500 text-white font-semibold px-4 py-3 rounded-full">Arahkan ke WordPress</a>
        <a href="admin/login.php" class="block text-center text-xs text-slate-400 mt-3">Login Admin</a>
    </div>
</header>

<main id="konten" class="flex-1">
