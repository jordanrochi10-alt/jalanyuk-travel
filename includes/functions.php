<?php
declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params(['lifetime'=>0,'path'=>'/','httponly'=>true,'samesite'=>'Lax','secure'=>!empty($_SERVER['HTTPS'])]);
    session_start();
}

require_once __DIR__ . '/../config/database.php';

/** Escape output HTML. */
function h(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** Format angka ke Rupiah. */
function rupiah(float|int|string $amount): string
{
    return 'Rp ' . number_format((float) $amount, 0, ',', '.');
}

/** Token CSRF untuk form. */
function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrf_valid(?string $token): bool
{
    return is_string($token) && !empty($_SESSION['csrf']) && hash_equals($_SESSION['csrf'], $token);
}

/** Kategori yang tersedia (harus sama dengan ENUM di database). */
const PACKAGE_CATEGORIES = ['Pantai', 'Gunung', 'Budaya'];

/** Ikon emoji sederhana per kategori. */
function category_badge_class(string $category): string
{
    return match ($category) {
        'Pantai' => 'bg-sky-100 text-sky-800',
        'Gunung' => 'bg-emerald-100 text-emerald-800',
        default  => 'bg-orange-100 text-orange-800',
    };
}
