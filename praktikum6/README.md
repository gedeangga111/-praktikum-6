# BALI HERITAGE SHOP

## Identitas Mahasiswa
- **Nama:** I Gede Angga Taruna Saputra
- **NIM:** 2501020037
- **Program Studi:** Rekayasa Sistem Komputer

## Deskripsi Proyek
BALI HERITAGE SHOP adalah aplikasi toko online sederhana berbasis PHP. Aplikasi ini dibuat untuk memenuhi tugas Praktikum 6 dengan menerapkan fitur login, session, cookie, dan keranjang belanja.

Produk yang tersedia merupakan produk khas Bali, seperti Kopi Kintamani, Kain Endek, Pie Susu, dan lainnya.

## Fitur Aplikasi
1. Login dan logout pengguna.
2. Password menggunakan `password_hash()` dan `password_verify()`.
3. Session untuk menyimpan data login dan keranjang.
4. Cookie untuk mengingat username.
5. Menampilkan daftar produk.
6. Menambahkan produk ke keranjang.
7. Mengurangi dan menghapus produk dari keranjang.
8. Mengosongkan keranjang.
9. Menghitung subtotal, diskon, dan total pembayaran.
10. Memeriksa batas stok produk.
11. Menggunakan Post/Redirect/Get (PRG).

## Pengembangan Tambahan
Dua pengembangan tambahan yang telah dikerjakan:

1. **Jumlah Item Berbeda:** Menampilkan jumlah jenis produk yang ada di keranjang.
2. **Isi Jumlah Langsung:** Mengubah jumlah produk melalui kolom input dan melakukan validasi stok.

## Akun Pengujian

| Username | Password |
|---|---|
| admin | rahasia123 |
| ayu | pembeli123 |

## Teknologi
- PHP
- HTML
- Tailwind CSS
- Session
- Cookie

## Cara Menjalankan
1. Jalankan Apache melalui XAMPP.
2. Letakkan folder proyek di dalam `htdocs`.
3. Buka browser.
4. Akses alamat `http://localhost/praktikum6/`.

## Pengujian
Fitur yang telah diuji:
- Login berhasil dan gagal.
- Pengalihan ke halaman login jika belum masuk.
- Menambahkan produk ke keranjang.
- Mengubah jumlah produk.
- Validasi stok produk.
- Menghapus produk.
- Mengosongkan keranjang.
- Menghitung total belanja dan diskon.
- Mengingat username melalui cookie.
- Memastikan refresh halaman tidak menambahkan produk berulang kali.

---
**Proyek Praktikum 6 - PHP Mini Toko dengan Login dan Keranjang Belanja.**