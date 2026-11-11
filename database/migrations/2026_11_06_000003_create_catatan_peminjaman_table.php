<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Riwayat catatan petugas/admin per peminjaman (tiap simpan = 1 baris baru, tidak menimpa)
        Schema::create('catatan_peminjaman', function (Blueprint $table) {
            $table->id();
            $table->foreignId('peminjaman_id')->constrained('peminjaman')->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('jenis', 20)->default('catatan'); // catatan | penggantian
            $table->text('isi');
            $table->timestamps();
        });

        // Pindahkan catatan lama (kolom peminjaman.catatan_petugas) ke riwayat.
        // Yang berstatus "ditolak" dibiarkan karena kolom itu dipakai untuk alasan penolakan.
        $lama = DB::table('peminjaman')
            ->whereNotNull('catatan_petugas')
            ->where('catatan_petugas', '!=', '')
            ->where('status', '!=', 'ditolak')
            ->get(['id', 'petugas_id', 'catatan_petugas', 'updated_at']);

        foreach ($lama as $p) {
            DB::table('catatan_peminjaman')->insert([
                'peminjaman_id' => $p->id,
                'user_id' => $p->petugas_id,
                'jenis' => 'catatan',
                'isi' => $p->catatan_petugas,
                'created_at' => $p->updated_at,
                'updated_at' => $p->updated_at,
            ]);
            DB::table('peminjaman')->where('id', $p->id)->update(['catatan_petugas' => null]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('catatan_peminjaman');
    }
};
