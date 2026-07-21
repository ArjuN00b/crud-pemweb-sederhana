# Tugas Pemrograman Web - Aplikasi CRUD Sederhana

Sebuah aplikasi web sederhana berbasis PHP murni (Native) untuk mengelola data menggunakan operasi CRUD (Create, Read, Update, Delete). Repositori ini dibuat sebagai pemenuhan Tugas Pemrograman Web.

## 👤 Identitas Penulis
- **Nama:** Arjuna Sandya Raissa Naryama
- **NPM:** 24081010119
- **Mata Kuliah:** Pemrograman Web

## ✨ Fitur Utama
Aplikasi ini memiliki fungsionalitas pengelolaan data dasar sebagai berikut:
- **Create (`add.php`):** Menambahkan data baru ke dalam database.
- **Read (`index.php`):** Menampilkan daftar data dari database.
- **Update (`edit.php`):** Mengubah atau memperbarui data yang sudah ada.
- **Delete (`delete.php`):** Menghapus data dari database.

## 🛠️ Prasyarat (Prerequisites)
Sebelum menjalankan aplikasi ini, pastikan environment lokal Anda telah dilengkapi dengan:
- Web Server (Apache/Nginx) dan Database (MySQL/MariaDB). Lingkungan pengembangan seperti **Laragon** (direkomendasikan) atau XAMPP.
- PHP versi 7.x atau 8.x.

## 🚀 Cara Instalasi & Setup
1. Unduh atau clone repositori ini, kemudian tempatkan folder `tugaspemweb` ke dalam root direktori web server Anda (misal: `C:\laragon\www\tugaspemweb` untuk Laragon, atau `htdocs` jika menggunakan XAMPP).
2. Buat database baru di MySQL (misalnya melalui HeidiSQL atau phpMyAdmin).
3. Buka file `config.php` dan sesuaikan kredensial koneksi database:
   ```php
   $host = 'localhost';
   $user = 'root';
   $pass = ''; // Sesuaikan dengan password database lokal Anda
   $db   = 'nama_database_anda'; // Ganti dengan nama database yang baru saja dibuat
   ```
4. Pastikan Anda telah membuat struktur tabel yang diperlukan di database tersebut agar query CRUD dapat berjalan.
5. Jalankan Apache dan MySQL pada local server Anda.
6. Buka browser dan akses aplikasi melalui URL: `http://localhost/tugaspemweb/`

## 📂 Struktur Repositori
```text
tugaspemweb/
├── add.php          # Halaman form untuk menambah data beserta logikanya
├── config.php       # File konfigurasi koneksi ke database
├── delete.php       # File berisi query penghapusan data (diarahkan kembali ke index)
├── edit.php         # Halaman form untuk mengubah data beserta logikanya
├── index.php        # Halaman beranda utama yang menampilkan tabel data
└── halamanutama.php.code-workspace # Konfigurasi workspace Visual Studio Code
```
