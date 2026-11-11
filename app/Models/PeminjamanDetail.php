<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PeminjamanDetail extends Model
{
    use HasFactory;

    protected $table = 'peminjaman_detail';

    protected $fillable = ['peminjaman_id', 'barang_id', 'jumlah', 'kondisi_kembali', 'catatan_petugas', 'barang_pengganti_id'];

    public function peminjaman(): BelongsTo
    {
        return $this->belongsTo(Peminjaman::class, 'peminjaman_id');
    }

    public function barang(): BelongsTo
    {
        return $this->belongsTo(Barang::class, 'barang_id');
    }

    public function barangPengganti(): BelongsTo
    {
        return $this->belongsTo(Barang::class, 'barang_pengganti_id');
    }
}
