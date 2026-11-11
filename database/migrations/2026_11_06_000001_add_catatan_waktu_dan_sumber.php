<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1) Waktu tiap tahap, supaya timeline bisa menampilkan jam yang sebenarnya
        Schema::table('peminjaman', function (Blueprint $table) {
            $table->dateTime('disetujui_at')->nullable()->after('waktu_pengembalian');
            $table->dateTime('siap_diambil_at')->nullable()->after('disetujui_at');
            $table->dateTime('selesai_at')->nullable()->after('siap_diambil_at');
        });

        // 2) Catatan petugas per barang + barang pengganti (kalau barang yang dikembalikan beda)
        Schema::table('peminjaman_detail', function (Blueprint $table) {
            $table->text('catatan_petugas')->nullable()->after('kondisi_kembali');
            $table->foreignId('barang_pengganti_id')->nullable()->after('catatan_petugas')
                ->constrained('barang')->nullOnDelete();
        });

        // 3) Laporan kerusakan: tahu asal laporan (peminjam / temuan saat pengecekan) + kondisinya
        Schema::table('laporan_kerusakan', function (Blueprint $table) {
            $table->string('sumber', 20)->default('peminjam')->after('status');
            $table->string('kondisi', 20)->nullable()->after('sumber');
        });

        // ---- Backfill data lama ----
        // Catatan: nilai waktu di tabel masih dalam UTC (timezone lama). Migration berikutnya
        // (2026_11_06_000002) menggeser semuanya ke WIB, jadi di sini semua nilai disalin apa adanya.
        DB::table('peminjaman')->where('status', 'selesai')->update(['selesai_at' => DB::raw('updated_at')]);

        $rusak = DB::table('peminjaman_detail as d')
            ->join('peminjaman as p', 'p.id', '=', 'd.peminjaman_id')
            ->whereIn('d.kondisi_kembali', ['rusak_ringan', 'rusak_berat'])
            ->select('d.peminjaman_id', 'd.barang_id', 'd.kondisi_kembali', 'p.peminjam_id', 'p.petugas_id',
                'p.foto_pengembalian', 'p.updated_at', 'p.kode_peminjaman')
            ->get();

        foreach ($rusak as $r) {
            $ada = DB::table('laporan_kerusakan')
                ->where('peminjaman_id', $r->peminjaman_id)
                ->where('barang_id', $r->barang_id)
                ->first();

            if ($ada) {
                DB::table('laporan_kerusakan')->where('id', $ada->id)->update(['kondisi' => $r->kondisi_kembali]);
                continue;
            }

            DB::table('laporan_kerusakan')->insert([
                'peminjaman_id' => $r->peminjaman_id,
                'barang_id' => $r->barang_id,
                'pelapor_id' => $r->petugas_id ?: $r->peminjam_id,
                'deskripsi_kerusakan' => 'Ditemukan rusak saat pengecekan fisik pengembalian ('.$r->kode_peminjaman.').',
                'foto_bukti' => $r->foto_pengembalian,
                'status' => 'menunggu',
                'sumber' => 'pengecekan',
                'kondisi' => $r->kondisi_kembali,
                'tanggal_lapor' => $r->updated_at,
                'created_at' => $r->updated_at,
                'updated_at' => $r->updated_at,
            ]);
        }
    }

    public function down(): void
    {
        Schema::table('laporan_kerusakan', function (Blueprint $table) {
            $table->dropColumn(['sumber', 'kondisi']);
        });
        Schema::table('peminjaman_detail', function (Blueprint $table) {
            $table->dropConstrainedForeignId('barang_pengganti_id');
            $table->dropColumn('catatan_petugas');
        });
        Schema::table('peminjaman', function (Blueprint $table) {
            $table->dropColumn(['disetujui_at', 'siap_diambil_at', 'selesai_at']);
        });
    }
};
