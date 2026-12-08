# PROJECT STATUS — EduLearn LMS

Terakhir diperbarui: 30 Nov 2026

## ⚠️ Catatan lingkungan (penting, jujur)
Sesi pembuatan ini berjalan di sandbox **tanpa PHP, Composer, MySQL, dan akses jaringan**.
Akibatnya:
- Skeleton Laravel 12 ditulis **manual** (bukan `composer create-project`).
- `composer install`, `npm install`, `php artisan migrate`, dan test **BELUM PERNAH DIJALANKAN**.
- Semua status "selesai" di bawah berarti *kode sudah ditulis*, **bukan** *sudah teruji*.
- Verifikasi pertama yang harus dilakukan di Laragon: lihat bagian "Langkah verifikasi Fase 1".

## Ringkasan fase
| Fase | Nama | Status |
|------|------|--------|
| 1 | Project Foundation | ✅ Kode ditulis — ⏳ belum diverifikasi di Laragon |
| 2 | Database | ⬜ Belum |
| 3 | Authentication | 🟡 Sebagian (Actions + provider Fortify sudah; view & route role belum) |
| 4 | Dashboard | ⬜ Belum |
| 5 | Fitur Pembelajaran | ⬜ Belum |
| 6 | Tugas & Kuis | ⬜ Belum |
| 7 | Penilaian | ⬜ Belum |
| 8 | Testing | ⬜ Belum |
| 9 | Finalization | ⬜ Belum |

## FASE 1 — Project Foundation
### File yang dibuat
- `composer.json` (Laravel 12, Fortify ^1.25, Spatie Permission ^6, Tinker; dev: PHPUnit 11, Pint, Faker)
- `package.json`, `vite.config.js` (Vite 6 + Tailwind CSS v4 via `@tailwindcss/vite`)
- `resources/css/app.css` (tema: navy / brand blue), `resources/js/app.js`, `resources/js/bootstrap.js`
- `artisan`, `public/index.php`, `public/.htaccess`
- `bootstrap/app.php` (alias middleware Spatie: `role`, `permission`, `role_or_permission`), `bootstrap/providers.php`
- `config/`: app, auth, cache, database (MySQL), filesystems (disk `local` = privat), fortify, logging, mail, queue, session, view
- `.env.example` (MySQL, DB `edulearn`, locale `id`, timezone Asia/Makassar), `.gitignore`, `phpunit.xml`
- `app/Providers/AppServiceProvider.php`, `app/Providers/FortifyServiceProvider.php`
- `app/Actions/Fortify/*` (CreateNewUser, ResetUserPassword, UpdateUserPassword, UpdateUserProfileInformation, PasswordValidationRules)
- `routes/web.php`, `routes/console.php`, `resources/views/public/home.blade.php`

### Keputusan desain
- Registrasi publik hanya boleh role `mahasiswa` / `dosen`; `admin` tidak bisa dipilih dari form.
- File materi & tugas disimpan di disk privat (`storage/app/private`) dan hanya disajikan lewat controller berotorisasi.
- Session/cache memakai `file` agar tidak butuh tabel tambahan.

### Langkah verifikasi Fase 1 (dilakukan pengguna di Laragon)
1. `composer install`
2. `copy .env.example .env` → `php artisan key:generate`
3. Buat database `edulearn` di phpMyAdmin
4. `npm install` → `npm run build`
5. Buka `http://e-learning.test` → harus tampil halaman "EduLearn".
6. `php artisan vendor:publish --provider="Spatie\Permission\PermissionServiceProvider"` (dilakukan di Fase 2)

### Error / risiko yang belum terverifikasi
- Seluruh kode belum pernah dieksekusi. Kemungkinan ada typo/konfigurasi yang baru terlihat saat `composer install`/`artisan`.
- `config/fortify.php` ditulis ringkas; jika ada key yang kurang, jalankan `php artisan vendor:publish --tag=fortify-config`.
- View `auth.*` belum ada → `/login` & `/register` belum berfungsi sampai Fase 3.

## Langkah selanjutnya
**FASE 2 — Database:** migration 9 tabel (+ kolom `nomor_induk` di `users`), publish migration Spatie, 9 model + relasi, seeder (role, permission, akun demo), `DATABASE_DESIGN.md` diperbarui.
