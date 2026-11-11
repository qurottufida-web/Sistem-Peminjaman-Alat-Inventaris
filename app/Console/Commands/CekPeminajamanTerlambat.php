<?php

namespace App\Console\Commands;

use App\Models\Peminjaman;
use Illuminate\Console\Command;

class CekPeminjamanTerlambat extends Command
{
    protected $signature = 'peminjaman:cek-terlambat';

    protected $description = 'Kirim notifikasi untuk peminjaman yang melewati tanggal rencana kembali';

    public function handle(): int
    {
        $jumlah = Peminjaman::kirimNotifTerlambat();

        $this->info("Selesai. {$jumlah} notifikasi terlambat dikirim.");

        return self::SUCCESS;
    }
}
