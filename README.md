# Aplikasi Blog UAS

## Informasi Mahasiswa
- **Nama Lengkap:** [Nama Anda]
- **NIM:** [NIM Anda]

## Deskripsi Aplikasi
Aplikasi ini adalah Sistem Manajemen Blog (CMS) yang dibangun menggunakan Laravel. Aplikasi ini memiliki fitur untuk administrator (penulis) dapat mengelola artikel, kategori artikel, dan profil penulis. Aplikasi juga memiliki halaman publik untuk pengunjung yang menampilkan daftar artikel terbaru, penyaringan berdasarkan kategori, serta halaman detail artikel lengkap beserta artikel terkait. Tema yang digunakan bersifat bersih, sederhana, dan elegan.

## Langkah-langkah Menjalankan Aplikasi Secara Lokal
1. Pastikan XAMPP (Apache & MySQL) sudah berjalan.
2. Clone repositori ini ke dalam direktori `htdocs` XAMPP Anda.
3. Buka terminal di dalam folder proyek dan jalankan perintah `composer install` untuk menginstal dependensi (jika diperlukan).
4. Buat file `.env` dengan menyalin dari `.env.example`, lalu sesuaikan konfigurasi database `db_blog` (pastikan database `db_blog` sudah dibuat dan diimport di MySQL).
5. Jalankan perintah `php artisan storage:link` untuk menghubungkan storage gambar.
6. Jalankan perintah `php artisan serve` untuk memulai development server.
7. Buka browser dan akses `http://localhost:8000` untuk melihat halaman pengunjung, atau `/login` untuk masuk ke CMS.

## Tautan Video YouTube Demonstrasi
[Masukkan Link Video YouTube Anda di Sini]
