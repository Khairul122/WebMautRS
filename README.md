# Sistem Informasi Evaluasi Rumah Sakit (SPK Metode MAUT)

![PHP](https://img.shields.io/badge/PHP-7.4%2B-777BB4?style=flat&logo=php)
![MySQL](https://img.shields.io/badge/MySQL-Database-4479A1?style=flat&logo=mysql)
![HTML/CSS/JS](https://img.shields.io/badge/Frontend-Native-E34F26?style=flat)

## 📌 Deskripsi Proyek
**WebMautRS** adalah sebuah Sistem Pendukung Keputusan (SPK) berbasis web yang dirancang untuk melakukan evaluasi dan pemilihan Rumah Sakit terbaik berdasarkan serangkaian kriteria tertentu. Sistem ini mengimplementasikan metode perhitungan **MAUT (Multi-Attribute Utility Theory)** yang membantu dalam memberikan rekomendasi yang objektif dan terukur. 

Proyek ini dibangun menggunakan **PHP Native dengan arsitektur MVC (Model-View-Controller)**, database **MySQL**, dan antarmuka pengguna yang responsif.

## 🚀 Fitur Utama
1. **Manajemen Autentikasi**
   - Login dan Logout pengguna yang aman.
2. **Dashboard Interaktif**
   - Menampilkan ringkasan statistik dan informasi umum sistem.
3. **Manajemen Kriteria**
   - Tambah, ubah, dan hapus data kriteria evaluasi beserta bobot kepentingannya.
4. **Manajemen Rumah Sakit (Alternatif)**
   - Mendata daftar Rumah Sakit yang akan dievaluasi.
5. **Manajemen Evaluasi**
   - Menginput nilai atau matriks evaluasi untuk masing-masing Rumah Sakit berdasarkan kriteria yang telah ditentukan.
6. **Perhitungan SPK Metode MAUT**
   - Sistem secara otomatis memproses data menggunakan algoritma MAUT untuk mendapatkan hasil akhir berupa peringkat Rumah Sakit.
7. **Laporan & Ekspor Data**
   - Hasil perhitungan dan evaluasi dapat diekspor dalam format **PDF** (menggunakan TCPDF) dan **Excel** (menggunakan PhpSpreadsheet).

## 🛠️ Teknologi yang Digunakan
- **Backend:** PHP (Native MVC)
- **Database:** MySQL
- **Frontend:** HTML5, CSS3, JavaScript, Bootstrap (Template UI)
- **Library Tambahan:** 
  - [TCPDF](https://tcpdf.org/) (Untuk cetak laporan PDF)
  - [PhpSpreadsheet](https://phpspreadsheet.readthedocs.io/) (Untuk ekspor/impor Excel)

## ⚙️ Persyaratan Sistem
Pastikan sistem Anda memenuhi persyaratan berikut sebelum menginstal aplikasi:
- **Web Server:** XAMPP, Laragon, MAMP, atau WAMP (Apache/Nginx).
- **PHP:** Versi 7.4 atau lebih baru (Rekomendasi 8.x).
- **Database:** MariaDB atau MySQL.
- **Composer:** Terinstal di komputer Anda untuk mengelola library PHP.

## 📥 Cara Instalasi

Ikuti langkah-langkah di bawah ini untuk menjalankan aplikasi di lingkungan lokal (localhost):

1. **Clone Repositori**
   Buka terminal atau command prompt, lalu jalankan perintah berikut:
   ```bash
   git clone https://github.com/Khairul122/WebMautRS.git
   ```

2. **Pindahkan ke Direktori Web Server**
   - Jika menggunakan **XAMPP**: pindahkan folder `WebMautRS` (atau `maut-rs`) ke direktori `C:\xampp\htdocs\`.
   - Jika menggunakan **Laragon**: pindahkan ke direktori `C:\laragon\www\`.

3. **Instalasi Dependencies (Composer)**
   Buka terminal di dalam folder proyek, lalu jalankan:
   ```bash
   composer install
   ```
   *Catatan: Langkah ini penting untuk mengunduh library TCPDF dan PhpSpreadsheet.*

4. **Konfigurasi Database**
   - Buka phpMyAdmin (biasanya di `http://localhost/phpmyadmin`).
   - Buat database baru dengan nama **`db_maut_rs`**.
   - Impor file SQL yang terdapat pada direktori proyek: `database/db_maut_rs.sql`.

5. **Penyesuaian Koneksi (Opsional)**
   Secara default, koneksi sudah diatur di file `koneksi.php`. Namun, jika Anda menggunakan *username* atau *password* database yang berbeda, silakan sesuaikan pada file `koneksi.php`:
   ```php
   $host = 'localhost';
   $user = 'root'; // Sesuaikan username database Anda
   $pass = '';     // Sesuaikan password database Anda
   $dbname = 'db_maut_rs';
   ```

6. **Jalankan Aplikasi**
   Buka browser dan akses aplikasi melalui URL:
   ```
   http://localhost/maut-rs/
   ```

## 📁 Struktur Direktori
- `assets/` - Menyimpan file CSS, JavaScript, gambar, dan plugin frontend lainnya.
- `controllers/` - Menyimpan seluruh logika controller (AuthController, MautController, dll).
- `database/` - Menyimpan file backup database SQL.
- `models/` - Menyimpan file model untuk query ke database.
- `views/` - Menyimpan antarmuka halaman pengguna (UI).
- `template/` - Menyimpan komponen template seperti header, sidebar, dan footer.
- `vendor/` - Direktori library dari Composer.
- `index.php` - Entry point atau file utama yang mengatur *routing* sistem.
- `koneksi.php` - File konfigurasi koneksi database.

## 👨‍💻 Penulis / Pengembang
Dikembangkan oleh **Khairul122**

---
*Jika Anda memiliki pertanyaan atau kendala dalam menjalankan proyek ini, silakan buat Issues di repositori ini.*
