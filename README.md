# TAPAKIN — Digital Travel Passport (Laravel MVC Lengkap)

Sistem Informasi Wisata Interaktif Berbasis Gamifikasi dengan Fitur **Paspor Wisata Digital (Digital Travel Passport)** untuk eksplorasi wisata inklusif Aceh.

## Palet Warna Resmi
- Sky Blue: `#74AED4`
- Ocean Blue: `#2680BE`
- Deep Blue: `#00558E`
- Midnight Navy: `#002248`
- Black Base: `#050911`

## Struktur Folder Modular (MVC)
- `app/Models/` — Model Eloquent terpisah per tabel (`User`, `Destination`, `Guide`, `Booking`, `Payment`, `DigitalStamp`, `Reward`, `RewardRedemption`, `Partner`)
- `app/Http/Controllers/` — Controller terpisah per modul (`LandingController`, `AuthController`, `DestinationController`, `BookingController`, `PassportController`, `ProfileController`)
- `app/Http/Controllers/Admin/` — Controller khusus Admin (`DashboardController`, `DestinationController`, `BookingController`, `GuideController`, `RewardController`, `PartnerController`)
- `app/Http/Middleware/` — `EnsureAdmin.php` & `EnsurePengguna.php`
- `app/Support/Barcode.php` — Helper generator kode & SVG Barcode otomatis
- `database/migrations/` — File migrasi terpisah per modul tabel
- `database/data/` — Dataset JSON awal (`destinations.json`, `guides.json`, `rewards.json`, `partners.json`)
- `database/seeders/` — `DatabaseSeeder.php` & `TapakinSeeder.php`
- `public/css/tapakin.css`, `public/js/tapakin.js`, `public/img/*.jpg`
- `resources/views/layouts/` — `app.blade.php`, `admin.blade.php`, `guest.blade.php`
- `resources/views/pages/` — Satu file Blade terpisah per halaman
- `resources/views/admin/` — Satu file Blade terpisah per halaman Admin
- `resources/views/partials/` — Komponen aksesibilitas, modal login, navbar, footer
- `routes/web.php` — Rute lengkap Pengunjung, Pengguna, dan Admin

## Cara Menjalankan di Komputer Lokal
1. Ekstrak folder `tapakin/`
2. Jalankan:
   ```bash
   composer install
   cp .env.example .env
   php artisan key:generate
   touch database/database.sqlite
   php artisan migrate --seed
   php artisan serve
   ```
3. Buka `http://127.0.0.1:8000`

## Akun Demo
- **Admin**: `admin@tapakin.id` / `admin123`
- **Pengguna**: `rizky@tapakin.id` / `123456`
- **Pengunjung**: Masuk langsung dari landing page (hanya Penjelasan Fitur & Informasi Wisata Daerah)
