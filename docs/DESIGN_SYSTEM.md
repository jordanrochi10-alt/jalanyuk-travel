# DESIGN SYSTEM - JalanYuk

## Nuansa
Liburan: putih bersih, biru laut, aksen oranye. Font: Poppins (Google Fonts).

## Warna (Tailwind config di includes/header.php)
| Token | Hex | Pemakaian |
|---|---|---|
| ocean-600 | #0284a8 | Brand, tombol utama, link |
| ocean-900 | #0b3b4d | Judul, footer |
| ocean-50/100/200 | #eefaff / #d7f2ff / #b3e8ff | Latar lembut, kartu |
| sunset-500 | #f97316 | CTA (Cari, Pesan, WordPress), harga |
| sunset-600 | #ea580c | Hover CTA, teks harga (kontras AA) |

Badge kategori: Pantai (sky), Gunung (emerald), Budaya (orange).

## Komponen
- Navbar sticky + menu hamburger di mobile (<768px).
- Kartu paket: rasio gambar 4:3, badge kategori, harga/orang, tombol Lihat Detail.
- Tombol/pill: rounded-full. Input: rounded-xl, focus ring ocean-500.
- Detail: 2 kolom (konten + form sticky) di desktop, 1 kolom di mobile.

## Aksesibilitas & SEO
- Skip link, label pada semua input, aria-live pada total harga, aria-current pada filter aktif.
- <title> & meta description per halaman, alt pada gambar, loading=lazy.
- Gambar rusak otomatis diganti gradasi biru (assets/js/main.js).

## Berkas Frontend
index.php, detail.php, includes/{header,footer,functions}.php, assets/js/{main,booking}.js
