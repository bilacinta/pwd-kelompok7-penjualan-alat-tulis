# Sistem Penjualan Alat Tulis

## Deskripsi

Sistem Penjualan Alat Tulis merupakan aplikasi berbasis web yang
dirancang untuk membantu proses pengelolaan data dan penjualan alat
tulis. Aplikasi ini digunakan oleh Admin dan Kasir untuk mengelola data
serta mencatat transaksi penjualan.

## Tujuan

-   Mempermudah pengelolaan data pengguna.
-   Mengelola data pelanggan, kategori, supplier, dan produk.
-   Membantu proses pencatatan transaksi penjualan.
-   Mengelola pembayaran dan riwayat transaksi.

## Teknologi

-   PHP Native
-   MySQL
-   HTML
-   CSS
-   JavaScript

## Fitur Aplikasi

### Admin

-   Login dan logout.
-   Dashboard Admin.
-   Mengelola data pengguna.
-   Mengelola data kategori.
-   Mengelola data pelanggan.
-   Mengelola data supplier.
-   Mengelola data produk.

### Kasir

-   Login dan logout.
-   Dashboard Kasir.
-   Melakukan transaksi penjualan.
-   Mengelola detail transaksi.
-   Mencatat pembayaran.
-   Melihat riwayat transaksi.

## Anggota Kelompok

  No.   Nama     Tanggung Jawab
  ----- -------- --------------------------------------------------
  1     Nabila Islami Cinta Widianti  Project Manager
  2     Intan Indah Cahyani  Pengelolaan data pelanggan, supplier, dan produk
  3     Rahmawati   Transaksi dan pembayaran

## Struktur Database

Database dirancang menggunakan tabel berikut: 1. `pengguna` 2.
`pelanggan` 3. `kategori` 4. `supplier` 5. `produk` 6. `transaksi` 7.
`detail_transaksi` 8. `pembayaran`

## Cara Menjalankan Project

1.  Pastikan Laragon atau lingkungan server lokal yang mendukung PHP dan
    MySQL sudah tersedia.
2.  Letakkan folder project di direktori web server lokal.
3.  Jalankan Apache dan MySQL.
4.  Buat database project melalui phpMyAdmin.
5.  Sesuaikan konfigurasi koneksi database pada aplikasi.
6.  Buka aplikasi melalui browser menggunakan alamat lokal sesuai
    konfigurasi server.

## Pengelolaan Branch GitHub

  Branch          Tanggung Jawab
  --------------- ---------------------------------------------------
  `main`          Branch utama dan integrasi project
  `data-kelola`   Modul pelanggan, supplier, dan produk
  `transaksi`     Modul transaksi, detail transaksi, dan pembayaran

Setiap anggota mengerjakan perubahan pada branch yang telah ditentukan.
Perubahan dari branch anggota diajukan ke `main` melalui Pull Request
untuk diperiksa dan digabungkan.

------------------------------------------------------------------------

**Catatan:** README ini merupakan dokumentasi awal dan dapat diperbarui
seiring perkembangan project.
