# Kasir App — Setup Lokal

Langkah cepat untuk menjalankan di `http://127.0.0.1:8000/` tanpa error.

## Prasyarat
- PHP ^8.2
- Composer
- Ekstensi PHP sqlite3 aktif
- (Opsional) Node.js jika ingin meng-compile asset front-end

## Setup
```bash
composer install
php artisan key:generate --force
php artisan migrate --force
php artisan serve --host=127.0.0.1 --port=8000
```

> Database menggunakan **SQLite** di `database/database.sqlite` (sudah disediakan).
> Session, cache, dan queue dikonfigurasi ke **file/sync** sehingga tidak perlu tabel tambahan.

## Halaman
- `/` — Dashboard
- `/kasir` — Modul Kasir
- `/products` — Produk
- `/categories` — Kategori
- `/reports` — Laporan
- `/ping` — Health check sederhana

Jika ada masalah permission pada Linux/Mac:
```bash
chmod -R 775 storage bootstrap/cache
php artisan storage:link
```
