<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/functions.php';

// Logout hanya lewat POST + CSRF agar tidak bisa dipicu dari link/gambar pihak lain.
if ($_SERVER['REQUEST_METHOD'] === 'POST' && csrf_valid($_POST['csrf'] ?? null)) {
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $p = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], (bool) $p['secure'], (bool) $p['httponly']);
    }
    session_destroy();
    header('Location: login.php?bye=1');
    exit;
}

header('Location: index.php');
exit;
