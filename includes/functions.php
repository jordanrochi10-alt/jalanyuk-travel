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

/** Data pengunjung yang sedang login (null jika belum login). */
function current_user(): ?array
{
    if (empty($_SESSION['user_id'])) {
        return null;
    }
    return [
        'id'    => (int) $_SESSION['user_id'],
        'name'  => (string) ($_SESSION['user_name'] ?? ''),
        'email' => (string) ($_SESSION['user_email'] ?? ''),
        'phone' => (string) ($_SESSION['user_phone'] ?? ''),
    ];
}

/** Pastikan tujuan redirect aman (hanya halaman lokal). */
function safe_redirect_path(?string $target): string
{
    $target = trim((string) $target);
    if ($target === '' || str_starts_with($target, '//') || preg_match('/^[a-z][a-z0-9+.-]*:/i', $target) || str_contains($target, '..')) {
        return 'index.php';
    }
    if (!preg_match('/^(index\.php|detail\.php|my_bookings\.php)(\?[a-zA-Z0-9_=&%-]+)?$/', $target)) {
        return 'index.php';
    }
    return $target;
}

/** Label dan kelas badge untuk status pesanan. */
function booking_status_meta(string $status): array
{
    return match ($status) {
        'confirmed' => ['Confirmed', 'bg-emerald-100 text-emerald-800'],
        'cancelled' => ['Cancelled', 'bg-red-100 text-red-800'],
        default     => ['Pending', 'bg-amber-100 text-amber-800'],
    };
}
