<?php
declare(strict_types=1);

/**
 * Penjaga halaman admin. Wajib di-require di baris pertama setiap halaman admin
 * (kecuali login.php).
 */
require_once __DIR__ . '/../includes/functions.php';

header('Cache-Control: no-store');

if (empty($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit;
}

// Sesi otomatis berakhir setelah 30 menit tidak aktif
if (isset($_SESSION['admin_last']) && time() - (int) $_SESSION['admin_last'] > 1800) {
    $_SESSION = [];
    session_destroy();
    header('Location: login.php?expired=1');
    exit;
}
$_SESSION['admin_last'] = time();

/** Simpan pesan sekali tampil. */
function flash(string $type, string $message): void
{
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}
