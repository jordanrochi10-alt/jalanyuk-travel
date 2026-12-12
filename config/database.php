<?php
/**
 * Konfigurasi koneksi database (PDO + MySQL) - default XAMPP.
 * Gunakan: require_once __DIR__ . '/config/database.php'; lalu pakai $pdo.
 */

$DB_HOST = 'localhost';
$DB_NAME = 'travel_db';
$DB_USER = 'root';
$DB_PASS = '';

// URL WordPress tujuan (ubah di sini jika alamat berubah)
$WORDPRESS_URL = 'https://royansyah3.wordpress.com/login-2/';

try {
    $pdo = new PDO(
        "mysql:host={$DB_HOST};dbname={$DB_NAME};charset=utf8mb4",
        $DB_USER,
        $DB_PASS,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]
    );
} catch (PDOException $e) {
    error_log('Koneksi database gagal: ' . $e->getMessage());
    http_response_code(500);
    exit('Koneksi database gagal. Pastikan MySQL XAMPP aktif dan database "travel_db" sudah diimport.');
}
