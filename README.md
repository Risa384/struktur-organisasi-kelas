# Struktur Organisasi Kelas — Laravel

Aplikasi CRUD untuk mengelola kelas, dosen wali, jabatan, mahasiswa, dan kegiatan.

## Persyaratan
- PHP >= 8.2
- Composer
- SQLite (atau database lain jika `.env` diubah)

## Menjalankan
```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan serve
```

Buka `http://127.0.0.1:8000`.

## Catatan hosting
Ini adalah **aplikasi Laravel/PHP**, jadi jangan deploy ke Netlify sebagai static site. Gunakan hosting yang mendukung PHP/Laravel (misalnya server VPS/shared hosting atau platform PaaS yang menyediakan PHP).
