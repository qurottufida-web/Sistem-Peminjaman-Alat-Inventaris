<?php

namespace Database\Seeders;

use App\Models\Barang;
use App\Models\KategoriBarang;
use App\Models\PeminjamanDetail;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    /**
     * Mengisi ulang data awal SIPADU.
     * Dibuat berdasarkan data yang sebelumnya ada di database lama
     * (3 akun, 5 kategori) + data barang asli RPL.
     */
    public function run(): void
    {
        // ---------- 1. Akun ----------
        User::updateOrCreate(
            ['email' => 'admin@smkn5solo.sch.id'],
            [
                'name' => 'Admin SIPADU',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'is_active' => true,
            ]
        );

        User::updateOrCreate(
            ['email' => 'petugas@smkn5solo.sch.id'],
            [
                'name' => 'Petugas TU',
                'password' => Hash::make('password'),
                'role' => 'petugas',
                'is_active' => true,
            ]
        );

        User::updateOrCreate(
            ['email' => 'siswa1@sipadu.test'],
            [
                'name' => 'Siswa Percobaan',
                'password' => Hash::make('password'),
                'role' => 'peminjam',
                'nis_nip' => '12345678',
                'is_active' => true,
            ]
        );

        // ---------- 2. Kategori ----------
        $kategoriList = [
            'Elektronik',
            'Multimedia',
            'Perkakas Praktikum',
            'Perlengkapan Olahraga',
            'Perlengkapan Umum',
        ];

        $kategori = [];
        foreach ($kategoriList as $nama) {
            $kategori[$nama] = KategoriBarang::updateOrCreate(
                ['slug' => Str::slug($nama)],
                ['nama_kategori' => $nama]
            );
        }

        // ---------- 3. Barang (data asli inventaris RPL) ----------
        // [kode, nama, kategori, stok]
        // CATATAN: "Mouse 36x3" diartikan 36 x 3 = 108 unit, "Laptop 3 hp" = Laptop HP 3 unit.
        // Kalau jumlahnya beda, cukup ubah angka di daftar ini lalu jalankan: php artisan db:seed
        $barangList = [
            ['FLD-001',  'Flashdisk',   'Elektronik', 10],
            ['LPT-001',  'Laptop HP',   'Elektronik', 3],
            ['LCD-001',  'Proyektor',   'Multimedia', 4],
            ['MSE-001',  'Mouse',       'Elektronik', 36 * 3],
            ['HDMI-001', 'Kabel HDMI',  'Multimedia', 4],
            ['HPN-001',  'Headphone',   'Elektronik', 35],
            ['MIC-001',  'Mic',         'Elektronik', 2],
        ];

        foreach ($barangList as [$kode, $nama, $namaKategori, $stok]) {
            $barang = Barang::updateOrCreate(
                ['kode_barang' => $kode],
                [
                    'kategori_id' => $kategori[$namaKategori]->id,
                    'nama_barang' => $nama,
                    'stok_total' => $stok,
                    'kondisi' => 'baik',
                    'is_active' => true,
                ]
            );

            // stok tersedia = total - unit yang sedang terkunci di peminjaman berjalan,
            // supaya seeding ulang tidak merusak hitungan kalau ada transaksi yang masih jalan.
            $terkunci = (int) PeminjamanDetail::where('barang_id', $barang->id)
                ->whereHas('peminjaman', fn ($q) => $q->whereIn('status', ['disetujui', 'siap_diambil', 'dipinjam']))
                ->sum('jumlah');

            $barang->update(['stok_tersedia' => max(0, $stok - $terkunci)]);
        }

        // ---------- 4. Hapus barang di luar daftar RPL ----------
        // (riwayat peminjaman yang memakai barang tersebut ikut terhapus karena cascade)
        // barang pengganti hasil pengecekan petugas (kode berakhiran -P1, -P2, ...) jangan ikut terhapus
        Barang::whereNotIn('kode_barang', array_column($barangList, 0))
            ->where('kode_barang', 'not like', '%-P%')
            ->delete();
    }
}
