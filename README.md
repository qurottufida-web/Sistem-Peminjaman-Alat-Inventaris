# SIPADU — Sistem Peminjaman Alat & Inventaris

Aplikasi web untuk mendigitalisasi proses peminjaman alat dan inventaris sekolah yang sebelumnya dilakukan secara manual. Peminjam dapat mengajukan peminjaman secara daring sehingga petugas tata usaha dapat menyiapkan barang lebih awal, dilengkapi dokumentasi bukti foto serah-terima serta fitur pelaporan kerusakan agar pengelolaan inventaris berjalan cepat dan transparan.

## Tech Stack
- PHP 8.2+ & Laravel 12
- MySQL (Database)
- HTML, CSS, JavaScript (Frontend)

## Screenshot

### Form Peminjaman Alat
<img width="1917" height="738" alt="form-peminjaman" src="https://github.com/user-attachments/assets/3fb66c22-62bc-49fd-916a-5f340cedfc55" />

### Dashboard Utama
![Uploading dashboard.png…]()
<img width="1917" height="717" alt="dashboard" src="https://github.com/user-attachments/assets/9e0ebe2f-b3e9-47d8-835e-19b6d9379377" />


## Cara Menjalankan
1. Clone repository ini:
   ```bash
   git clone https://github.com/qurottufida-web/Sistem-Peminjaman-Alat-Inventaris.git
   cd Sistem-Peminjaman-Alat-Inventaris
   ```
2. Install dependency:
   ```bash
   composer install
   ```
3. Salin `.env.example` menjadi `.env`, lalu atur koneksi database MySQL
   (ubah `DB_CONNECTION=mysql` dan isi `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`).
4. Generate key, migrasi, dan isi data awal:
   ```bash
   php artisan key:generate
   php artisan migrate --seed
   ```
5. Jalankan server lokal:
   ```bash
   php artisan serve
   ```
6. Buka `http://127.0.0.1:8000`

## Akun Demo
| Role | Email | Password |
|------|-------|----------|
| Admin | admin@smkn5solo.sch.id | password |
| Petugas | petugas@smkn5solo.sch.id | password |
| Siswa | siswa1@sipadu.test | password |

## Demo Live
Berjalan di lingkungan server lokal (belum di-deploy ke domain publik).

## Portofolio Lengkap
Lihat detail lengkap proyek ini dan dokumentasi karya lainnya di [BuktiKarya](https://buktikarya.id/contributors/fida-qurottu-aini).
