# TM13 — Pengenalan Framework Laravel (`Hello World` / `Halo Bro`)

Implementasi tugas **Pertemuan 13 (PBKK C 2026)** menggunakan Laravel dan Docker

## Cara Menjalankan dengan Docker

1. Pastikan **Docker** sedang menyala, lalu jalankan dari folder `Result/` ini:
   ```powershell
   docker compose up -d --build
   ```
2. Jika baru pertama kali clone dari GitHub (folder `vendor/` dan `.env` belum ada), jalankan instalasi dependensi di dalam container:
   ```powershell
   docker exec pbkk-tm13-laravel composer install
   docker exec pbkk-tm13-laravel cp .env.example .env
   docker exec pbkk-tm13-laravel php artisan key:generate
   ```
3. Buka browser di: **http://localhost:8000**

## Verifikasi CLI & Feature Test

```powershell
docker exec pbkk-tm13-laravel php artisan --version
docker exec pbkk-tm13-laravel php artisan route:list --except-vendor
docker exec pbkk-tm13-laravel php artisan test
```

## Teardown Bersih (Hapus Container & Image Lokal)

Setelah selesai mencoba:
```powershell
docker compose down -v --rmi local
```
