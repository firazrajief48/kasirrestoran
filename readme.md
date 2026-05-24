# KasirRestoran

Aplikasi Kasir Sederhana untuk kebutuhan manajemen restoran.

## 🚀 Fitur
- **Manajemen Login**: Sistem autentikasi untuk membedakan hak akses.
- **Kasir**: Modul untuk melayani transaksi pelanggan.
- **Manager**: Modul untuk melihat laporan dan manajemen restoran.
- **Manajemen Data**: Pengolahan data menu dan transaksi.

## 🛠 Teknologi
- PHP (Native)
- HTML/CSS
- MySQL (Database)

## 📋 Struktur Folder
- `/admin`: Halaman pengaturan admin.
- `/controller`: Logika pemrosesan data.
- `/kasir`: Halaman khusus kasir.
- `/manager`: Halaman laporan untuk manajer.
- `/upload`: Tempat penyimpanan file/gambar.

## ⚙️ Cara Menjalankan
1. Pastikan Anda memiliki server lokal seperti **XAMPP** atau **Laragon**.
2. Clone atau download proyek ini ke folder `htdocs` (jika XAMPP) atau `www` (jika Laragon).
3. Buat database baru di **phpMyAdmin** dengan nama `kasir_restoran`.
4. Sesuaikan koneksi database (biasanya di dalam folder `inc` atau `config`).
5. Buka browser dan akses melalui `localhost/KasirRestoran1`.