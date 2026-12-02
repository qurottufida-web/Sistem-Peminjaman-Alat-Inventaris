# SIPADU — Sistem Peminjaman Alat & Inventaris

Aplikasi web untuk mendigitalisasi proses peminjaman alat dan inventaris sekolah yang sebelumnya dilakukan secara manual. Peminjam dapat mengajukan peminjaman secara daring sehingga petugas tata usaha dapat menyiapkan barang lebih awal, dilengkapi dokumentasi bukti foto serah-terima serta fitur pelaporan kerusakan agar pengelolaan inventaris berjalan cepat dan transparan.

## Tech Stack
- PHP & Laravel Framework
- MySQL (Database)
- HTML, CSS, JavaScript (Frontend)

## Screenshot & Demo Video

### Tampilan Aplikasi
![Dashboard Utama](./screenshots/dashboard.png)
![Form Peminjaman Alat](./screenshots/peminjaman.png)

### Video Tutorial Penggunaan
[Tonton Video Tutorial SIPADU](./video-tutorial.mp4)

## Cara Menjalankan
1. Clone repository ini ke komputer lokal:
   `git clone https://github.com`
2. Masuk ke folder project dan install dependency:
   `composer install`
3. Salin file `.env.example` menjadi `.env`, lalu atur konfigurasi koneksi database MySQL.
4. Generate application key dan jalankan migrasi database:
   `php artisan key:generate`
   `php artisan migrate`
5. Jalankan server lokal:
   `php artisan serve`
6. Buka browser dan akses `http://127.0.0.1:8000`

## Demo Live
Berjalan di lingkungan server lokal (belum di-deploy ke domain publik).

## Portofolio Lengkap
Lihat detail lengkap proyek ini, termasuk Jurnal Keputusan dan dokumentasi karya lainnya di [BuktiKarya](https://buktikarya.id/contributors/fida-qurottu-aini)
