# Lab10Web - Praktikum 11: Autentikasi dan Manajemen Sesi PHP

Lanjutan Praktikum 10 (PHP OOP dan Framework Modular): registrasi, login, logout, session, dan hak akses.

## Kebutuhan
PHP, Apache (mod_rewrite aktif), MySQL/MariaDB, XAMPP atau Laragon.

## Menjalankan
1. Salin folder `Lab10Web` ke `htdocs`.
2. Nyalakan Apache dan MySQL.
3. Import `latihan_oop.sql` lewat phpMyAdmin.
4. Sesuaikan `config.php` bila username/password MySQL berbeda.
5. Buka `http://localhost/Lab10Web/`.

## Konfigurasi database
Host `localhost`, username `root`, password kosong, database `latihan_oop`.

## Skema users
`id`, `nama`, `email` (unik), `password_hash` VARCHAR(255), `role` VARCHAR(20) default `user`.
Kolom `password_hash` dan `role` adalah tambahan dari Praktikum 10.

## Daftar route
| Route | Akses |
|---|---|
| artikel/index | Semua |
| auth/register, auth/login, auth/logout | Semua |
| dashboard/index | Harus login |
| artikel/tambah, artikel/ubah | Harus login |
| artikel/hapus | Admin |

## Akun uji
`cm@gmail.com` (12345678). Akun user dibuat lewat registrasi.

## Langkah pengujian
Registrasi, cek hash di phpMyAdmin, login salah dan benar, buka dashboard, logout,
akses dashboard tanpa login, hapus artikel sebagai user (403), buka route tak dikenal (404).

## Screenshot

### 1. Struktur direktori

![Tampilan Halaman Web](foto/1s.jpg)

### 2. Form registrasi

![Tampilan Halaman Web](foto/2.jpg)

![Tampilan Halaman Web](foto/2a.jpg)

### 3. Hash password

![Tampilan Halaman Web](foto/3.jpg)

![Tampilan Halaman Web](foto/3a.jpg)

### 4. login

![Tampilan Halaman Web](foto/4.jpg)

![Tampilan Halaman Web](foto/4a.jpg)

### 5. Dashboard

![Tampilan Halaman Web](foto/5.jpg)

![Tampilan Halaman Web](foto/5a.jpg)

### 6. Logout

![Tampilan Halaman Web](foto/6.jpg)

![Tampilan Halaman Web](foto/6a.jpg)



## Kendala dan solusi
1. "Headers already sent" saat redirect: output modul ditampung dengan `ob_start()`.
2. `insertUser()` lama tidak mengisi `password_hash`: diganti `registerUser()`.
3. Folder `module` bisa diakses langsung: diblokir lewat `.htaccess`.
