<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('laporan_kerusakan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('peminjaman_id')->constrained('peminjaman')->cascadeOnDelete();
            $table->foreignId('barang_id')->constrained('barang')->cascadeOnDelete();
            $table->foreignId('pelapor_id')->constrained('users')->cascadeOnDelete();
            $table->text('deskripsi_kerusakan');
            $table->string('foto_bukti')->nullable();
            $table->enum('status', ['menunggu', 'selesai'])->default('menunggu');
            $table->enum('tindak_lanjut', [
                'ganti_rugi',
                'perbaikan_tu',
                'lanjut_pinjam',
                'tidak_ada_kerusakan',
            ])->nullable();
            $table->text('catatan_petugas')->nullable();
            $table->dateTime('tanggal_lapor')->nullable();
            $table->dateTime('tanggal_ditindaklanjuti')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('laporan_kerusakan');
    }
};
