# Klienix

Aplikasi internal CS untuk pencatatan order pembuatan aplikasi, kalkulasi paket otomatis berbasis poin, nota PDF, prompt developer, dan rekap order.

## Stack
- Laravel + Blade + Tailwind CSS
- MySQL shared (`shared-mysql`)
- DomPDF
- Docker (1 container app PHP-FPM)

## Jalankan di Docker
1. Pastikan container `shared-mysql` aktif di network `shared-net`.
2. Jalankan:
   - `docker compose up -d --build klienix-app`
3. Pastikan database ada:
   - `echo CREATE DATABASE IF NOT EXISTS klienix CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci | docker exec -i shared-mysql mysql -uroot -prootpass`
4. Migrasi + seed:
   - `docker exec klienix-app php artisan migrate --seed --force`

## Konfigurasi DB
`.env`:
- `DB_HOST=shared-mysql`
- `DB_PORT=3306`
- `DB_DATABASE=klienix`
- `DB_USERNAME=root`
- `DB_PASSWORD=rootpass`

## Akun Login CS
- Email: `cs@klienix.local`
- Password: `password123`

## Modul
- Login CS (tanpa register publik)
- Input order lengkap + validasi
- Engine paket berbasis poin dari database (`order_features`, `packages`)
- Nota PDF (DomPDF)
- Prompt developer otomatis
- Rekap order (total, per paket, per bulan, omzet)
