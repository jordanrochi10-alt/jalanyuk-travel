# JalanYuk - Website Travel Sederhana (PHP Native + MySQL)

Website katalog paket wisata Indonesia dan pemesanan sederhana menggunakan **PHP Native (PDO)**, **MySQL**, **Tailwind CSS (CDN)**, dan **Vanilla JavaScript**.

## Fitur Utama

- **Halaman Pengunjung (`index.php` & `detail.php`)**:
  - Pencarian destinasi/kata kunci dan filter kategori (`Semua`, `Pantai`, `Gunung`, `Budaya`).
  - Halaman detail paket lengkap dengan *itinerary* dan form pemesanan dengan kalkulasi total harga otomatis.
  - Tombol **Arahkan ke WordPress** di navbar dan ringkasan pemesanan.
- **Dashboard Admin (`admin/`)**:
  - Autentikasi session PHP dengan `password_verify`, proteksi CSRF, dan pembatasan percobaan login.
  - Ringkasan statistik: Total Paket Wisata, Total Pesanan Masuk, Pesanan Menunggu, dan Estimasi Pendapatan.
  - CRUD Paket Wisata (Tambah, Edit, Hapus).
  - Kelola status pesanan (`Pending`, `Confirmed`, `Cancelled`) dan tautan cepat WhatsApp pelanggan.

## Struktur Proyek

```text
TRAVEL/
├── admin/
│   ├── auth.php            # Proteksi session admin
│   ├── index.php           # Dashboard ringkasan, daftar paket & pesanan
│   ├── login.php           # Halaman login admin
│   ├── logout.php          # Proses logout (POST + CSRF)
│   └── package_form.php    # Form tambah & edit paket wisata
├── assets/
│   └── js/
│       ├── booking.js      # Kalkulasi total harga otomatis
│       └── main.js         # Menu mobile & fallback gambar
├── config/
│   └── database.php        # Koneksi PDO MySQL & variabel $WORDPRESS_URL
├── includes/
│   ├── functions.php       # Helper escaping, Rupiah, CSRF, session
│   ├── header.php          # Navbar & konfigurasi Tailwind CDN
│   └── footer.php          # Footer informasi kontak
├── database.sql            # Skema tabel & data awal
├── detail.php              # Detail paket & form pemesanan
├── index.php               # Beranda & katalog paket
└── README.md
```

## Cara Menjalankan di XAMPP

1. **Salin folder proyek** ke direktori `htdocs` XAMPP, misalnya:
   ```text
   C:\xampp\htdocs\TRAVEL
   ```
2. **Nyalakan layanan** di **XAMPP Control Panel**: klik **Start** pada **Apache** dan **MySQL**.
3. **Import database**:
   - Buka `http://localhost/phpmyadmin` di browser.
   - Klik tab **Import**.
   - Pilih file `database.sql` dari folder proyek ini, lalu klik **Import** / **Go**.
   - Database `travel_db` beserta tabel `admins`, `packages`, dan `bookings` akan dibuat otomatis.
4. **Buka website**:
   - Pengunjung: `http://localhost/TRAVEL/`
   - Admin: `http://localhost/TRAVEL/admin/login.php`

> **Catatan:** Jika terdapat file sementara `test_db.php`, hapus file tersebut sebelum website dipublikasikan.

## Akun Login Admin Default

- **URL Login:** `http://localhost/TRAVEL/admin/login.php`
- **Username:** `admin`
- **Password:** `admin123`

> Segera ganti password default setelah login pertama atau melalui hash `password_hash()` baru di database sebelum dipakai di lingkungan produksi.

## Cara Mengubah Link WordPress (`$WORDPRESS_URL`)

Buka file `config/database.php`, lalu ubah nilai variabel `$WORDPRESS_URL` pada baris 13:

```php
// URL WordPress tujuan (ubah di sini jika alamat berubah)
$WORDPRESS_URL = 'https://royansyah3.wordpress.com/login-2/';
```

Perubahan ini otomatis memperbarui seluruh tombol/tautan WordPress di navbar, footer, dan halaman sukses pemesanan.
