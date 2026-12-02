# LearnLoop (GDG ITB Semifinal MVP)

Platform *peer-to-peer study matching* dan manajemen sesi mentoring kampus untuk mahasiswa Ilmu Komputer.

## Cara Pasang ke Proyek Laravel
1. Pastikan sudah install Laravel + Laravel Breeze (Blade):
   ```bash
   composer create-project laravel/laravel learnloop
   cd learnloop
   composer require laravel/breeze --dev
   php artisan breeze:install blade
   ```
2. Copy seluruh isi folder `app/`, `database/`, `resources/`, dan `routes/` dari ZIP ini ke dalam folder `learnloop` (timpa jika diminta).
3. Atur database di `.env` (`DB_DATABASE=learnloop`), lalu jalankan:
   ```bash
   php artisan migrate:fresh --seed
   php artisan serve
   ```
4. Login menggunakan akun demo:
   - **Mahasiswa 1 (Jago Pemrograman, Butuh Kalkulus):** `andi@ubbg.ac.id` / `password`
   - **Mahasiswa 2 (Jago Kalkulus, Butuh Pemrograman):** `budi@ubbg.ac.id` / `password`
   - **Mentor Terverifikasi (Basis Data):** `sari@ubbg.ac.id` / `password`
   - **Admin / Kaprodi:** `admin@ubbg.ac.id` / `password`


5. menajalankan proojek ini 

   Set-Location "D:\learnloop_app"
   $env:PATH = "D:\apk\laragon\bin\php\php-8.3.30-Win32-vs16-x64;$env:PATH"
   php artisan serve
