# EduLearn — Learning Management System

LMS berbasis **Laravel 12**, **Fortify**, **Spatie Permission v6**, **Tailwind CSS v4**, dan **MySQL**.
Tiga role: Admin, Dosen, Mahasiswa.

> Status pengerjaan: lihat [PROJECT_STATUS.md](PROJECT_STATUS.md). Saat ini baru **Fase 1 (Foundation)**.

## Instalasi di Laragon (Windows)
1. Pastikan Laragon memakai PHP 8.2+ dan Node.js 20+; nyalakan Apache/Nginx + MySQL.
2. Salin folder `e-learning` ke `C:\laragon\www\e-learning`.
3. Buka terminal Laragon di folder tersebut, lalu:
   ```
   composer install
   copy .env.example .env
   php artisan key:generate
   ```
4. Buat database `edulearn` lewat phpMyAdmin (collation `utf8mb4_unicode_ci`).
5. Sesuaikan `DB_*` di `.env` bila perlu (default: user `root`, password kosong).
6. Frontend:
   ```
   npm install
   npm run build      # atau: npm run dev
   ```
7. Buka `http://e-learning.test` (Laragon Auto Virtual Host) atau jalankan `php artisan serve`.

Migrasi, seeder, dan akun demo akan ditambahkan pada Fase 2 dan 9.
