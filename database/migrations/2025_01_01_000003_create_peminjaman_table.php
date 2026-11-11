<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('peminjaman', function (Blueprint $table) {
            $table->id();
            $table->string('kode_peminjaman')->unique();
            $table->foreignId('peminjam_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('petugas_id')->nullable()->constrained('users')->nullOnDelete();
            $table->text('keperluan');
            $table->date('tanggal_dibutuhkan');
            $table->date('tanggal_rencana_kembali');
            $table->enum('status', [
                'diajukan',
                'disetujui',
                'siap_diambil',
                'dipinjam',
                'dikembalikan',
                'selesai',
                'ditolak',
            ])->default('diajukan');
            $table->text('catatan_petugas')->nullable();
            $table->string('foto_pengambilan')->nullable();
            $table->dateTime('waktu_pengambilan')->nullable();
            $table->string('foto_pengembalian')->nullable();
            $table->dateTime('waktu_pengembalian')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('peminjaman');
    }
};
