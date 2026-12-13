# SIMNILAI

Sistem informasi pengelolaan nilai mahasiswa berbasis Laravel 12 dengan tiga peran: admin, dosen, dan mahasiswa.

## Menjalankan aplikasi

```bash
composer install
npm install
copy .env.example .env
php artisan key:generate
php artisan migrate
composer dev
```

Perintah `composer dev` menjalankan web server, worker, Vite, log, dan scheduler. Jika menjalankan `php artisan serve` sendiri, jalankan `php artisan schedule:work` di terminal lain agar absensi pertemuan otomatis ditutup saat jam selesai.

## Alur absensi

- Dosen membuat sesi pertemuan dan membuka check-in.
- Durasi sesi mengikuti durasi jadwal kelas; dosen dapat mengubah tanggal dan jam mulai ketika kuliah digeser.
- Mahasiswa yang terdaftar melalui KRS dapat mengisi kehadiran selama sesi dibuka.
- Dosen menutup sesi secara manual atau sistem menutupnya otomatis pada akhir jam. Peserta yang belum check-in ditandai alpa.
- Zona waktu aplikasi default `Asia/Jakarta`; dapat diubah dengan `APP_TIMEZONE`.

## Dokumentasi API

- Halaman web: `/dokumentasi-api`
- Spesifikasi OpenAPI: `/api/openapi.json`
- Login API: `POST /api/login`; kirim token hasil login sebagai `Authorization: Bearer <token>`.

## Pengujian

```bash
php artisan test
```
