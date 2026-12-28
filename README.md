# SIPADU — Sistem Peminjaman Alat & Inventaris

Aplikasi web untuk mendigitalisasi proses peminjaman alat dan inventaris sekolah yang sebelumnya dilakukan secara manual. Peminjam dapat mengajukan peminjaman secara daring sehingga petugas tata usaha dapat menyiapkan barang lebih awal, dilengkapi dokumentasi bukti foto serah-terima serta fitur pelaporan kerusakan agar pengelolaan inventaris berjalan cepat dan transparan.

## Masalah
Sebelum aplikasi ini dibuat, proses pencatatan peminjaman alat dan inventaris masih dilakukan secara manual di buku log, sehingga menyulitkan pelacakan ketersediaan stok barang secara real-time, memperlambat persiapan alat oleh petugas tata usaha, dan membuat bukti kondisi fisik barang saat serah-terima maupun kerusakan kurang terdokumentasi dengan baik.

## Fitur Utama
- **Pengajuan Peminjaman Daring:** Peminjam dapat melihat katalog barang yang tersedia dan mengajukan peminjaman secara mandiri.
- **Verifikasi & Persetujuan Petugas:** Admin dan petugas tata usaha dapat menyetujui pengajuan, menyiapkan alat, serta memantau status transaksi secara terpusat.
- **Dokumentasi Bukti Foto:** Unggah foto saat pengambilan, pengembalian, dan pelaporan kerusakan barang.
- **Manajemen Inventaris & Stok:** Pembaruan otomatis jumlah stok tersedia saat transaksi disetujui hingga selesai.

## Tech Stack
- PHP 8.2+ & Laravel 12
- MySQL (Database)
- HTML, CSS, JavaScript, Tailwind CSS (Frontend)

## Screenshot

### Form Peminjaman Alat
<img width="1917" height="738" alt="form-peminjaman" src="https://github.com/user-attachments/assets/3fb66c22-62bc-49fd-916a-5f340cedfc55" />

### Dashboard Utama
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
| Peminjam | peminjam@contoh.invalid | password123 |
| Petugas | petugas@contoh.invalid | password123 |

## Batasan
- Aplikasi berjalan di lingkungan server lokal dan belum di-deploy ke domain publik.
- Pemeriksaan keamanan kode (SEC-01) dilakukan secara statis tanpa uji beban bersamaan maupun eksploitasi langsung di jaringan publik.
- Penyimpanan bukti foto masih menggunakan disk lokal publik (`public/storage`) dan belum dilengkapi pembatasan akses berbasis autentikasi berkas.

## Demo Live
Berjalan di lingkungan server lokal (belum di-deploy ke domain publik).

## Portofolio Lengkap
Lihat detail lengkap proyek ini dan dokumentasi karya lainnya di [BuktiKarya](https://buktikarya.id/contributors/fida-qurottu-aini).
