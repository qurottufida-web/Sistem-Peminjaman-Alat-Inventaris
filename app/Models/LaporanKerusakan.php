<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LaporanKerusakan extends Model
{
    use HasFactory;

    protected $table = 'laporan_kerusakan';

    protected $fillable = [
        'peminjaman_id',
        'barang_id',
        'pelapor_id',
        'deskripsi_kerusakan',
        'foto_bukti',
        'status',
        'tindak_lanjut',
        'catatan_petugas',
        'tanggal_lapor',
        'tanggal_ditindaklanjuti',
        'sumber',
        'kondisi',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_lapor' => 'datetime',
            'tanggal_ditindaklanjuti' => 'datetime',
        ];
    }

    public function peminjaman(): BelongsTo
    {
        return $this->belongsTo(Peminjaman::class, 'peminjaman_id');
    }

    public function barang(): BelongsTo
    {
        return $this->belongsTo(Barang::class, 'barang_id');
    }

    public function pelapor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'pelapor_id');
    }
}
