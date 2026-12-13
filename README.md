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
`admin@example.com` (admin). Akun user dibuat lewat registrasi.

## Langkah pengujian
Registrasi, cek hash di phpMyAdmin, login salah dan benar, buka dashboard, logout,
akses dashboard tanpa login, hapus artikel sebagai user (403), buka route tak dikenal (404).

## Screenshot

### 1. Struktur direktori

![Struktur direktori](screenshots/01-struktur.png)

### 2. Form registrasi

![Form registrasi](screenshots/02-registrasi.png)

### 3. Registrasi berhasil

![Registrasi berhasil](screenshots/03-registrasi-berhasil.png)

### 4. Hash password di phpMyAdmin

![Hash password di phpMyAdmin](screenshots/04-hash-password.png)

### 5. Login password salah

![Login password salah](screenshots/05-login-salah.png)

### 6. Login

![Login](screenshots/06-login.png)

### 7. Dashboard

![Dashboard](screenshots/07-dashboard.png)

### 8. Logout

![Logout](screenshots/08-logout.png)

### 9. Akses dashboard tanpa login

![Akses dashboard tanpa login](screenshots/09-tanpa-login.png)

### 10. Hak akses: user ditolak (403)

![Hak akses: user ditolak (403)](screenshots/10-role-user.png)

### 11. Hak akses: tampilan admin

![Hak akses: tampilan admin](screenshots/11-role-admin.png)

## Kendala dan solusi
1. "Headers already sent" saat redirect: output modul ditampung dengan `ob_start()`.
2. `insertUser()` lama tidak mengisi `password_hash`: diganti `registerUser()`.
3. Folder `module` bisa diakses langsung: diblokir lewat `.htaccess`.
