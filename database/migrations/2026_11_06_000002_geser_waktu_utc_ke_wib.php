<?php

use Carbon\Carbon;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Timezone aplikasi dulu 'UTC', sekarang 'Asia/Jakarta' (WIB).
 * Data lama tersimpan sebagai UTC, jadi tanpa migration ini jamnya akan tampil mundur 7 jam.
 * Migration ini menggeser SEKALI semua kolom waktu yang sudah ada dari UTC ke WIB.
 *
 * Kalau database kamu masih kosong / baru, migration ini tidak melakukan apa-apa.
 * Kalau kamu tidak mau data lama digeser, hapus file ini sebelum menjalankan `php artisan migrate`.
 */
return new class extends Migration
{
    private array $kolom = [
        'peminjaman' => ['created_at', 'updated_at', 'waktu_pengambilan', 'waktu_pengembalian', 'disetujui_at', 'siap_diambil_at', 'selesai_at'],
        'peminjaman_detail' => ['created_at', 'updated_at'],
        'laporan_kerusakan' => ['created_at', 'updated_at', 'tanggal_lapor', 'tanggal_ditindaklanjuti'],
        'notifikasi' => ['created_at', 'updated_at'],
        'barang' => ['created_at', 'updated_at'],
        'kategori_barang' => ['created_at', 'updated_at'],
    ];

    public function up(): void
    {
        $this->geser('UTC', 'Asia/Jakarta');
    }

    public function down(): void
    {
        $this->geser('Asia/Jakarta', 'UTC');
    }

    private function geser(string $dari, string $ke): void
    {
        foreach ($this->kolom as $tabel => $daftarKolom) {
            if (! Schema::hasTable($tabel)) {
                continue;
            }

            $daftarKolom = array_values(array_filter($daftarKolom, fn ($k) => Schema::hasColumn($tabel, $k)));

            DB::table($tabel)->orderBy('id')->chunkById(200, function ($rows) use ($tabel, $daftarKolom, $dari, $ke) {
                foreach ($rows as $row) {
                    $data = [];
                    foreach ($daftarKolom as $k) {
                        if ($row->$k) {
                            $data[$k] = Carbon::parse($row->$k, $dari)->setTimezone($ke)->format('Y-m-d H:i:s');
                        }
                    }
                    if ($data) {
                        DB::table($tabel)->where('id', $row->id)->update($data);
                    }
                }
            });
        }
    }
};
