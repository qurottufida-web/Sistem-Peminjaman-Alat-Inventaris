<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Peminjaman extends Model
{
    use HasFactory;

    protected $table = 'peminjaman';

    protected $fillable = [
        'kode_peminjaman',
        'peminjam_id',
        'petugas_id',
        'keperluan',
        'tanggal_dibutuhkan',
        'tanggal_rencana_kembali',
        'status',
        'catatan_petugas',
        'foto_pengambilan',
        'waktu_pengambilan',
        'foto_pengembalian',
        'waktu_pengembalian',
        'disetujui_at',
        'siap_diambil_at',
        'selesai_at',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_dibutuhkan' => 'date',
            'tanggal_rencana_kembali' => 'date',
            'waktu_pengambilan' => 'datetime',
            'waktu_pengembalian' => 'datetime',
            'disetujui_at' => 'datetime',
            'siap_diambil_at' => 'datetime',
            'selesai_at' => 'datetime',
        ];
    }

    // urutan status yang sah, dipakai untuk validasi transisi di controller
    public const ALUR_STATUS = [
        'diajukan',
        'disetujui',
        'siap_diambil',
        'dipinjam',
        'dikembalikan',
        'selesai',
    ];

    // status yang dihitung "peminjaman aktif" (belum selesai dari sisi peminjam)
    public const STATUS_AKTIF = ['diajukan', 'disetujui', 'siap_diambil', 'dipinjam'];

    // Aturan sekolah: tiap siswa hanya boleh pinjam 1 barang (1 unit) per peminjaman,
    // dan baru boleh mengajukan lagi kalau peminjaman sebelumnya sudah tidak aktif.
    public const MAKS_BARANG_PER_PEMINJAMAN = 1;

    public function peminjam(): BelongsTo
    {
        return $this->belongsTo(User::class, 'peminjam_id');
    }

    public function petugas(): BelongsTo
    {
        return $this->belongsTo(User::class, 'petugas_id');
    }

    public function detail(): HasMany
    {
        return $this->hasMany(PeminjamanDetail::class, 'peminjaman_id');
    }

    // riwayat catatan petugas/admin (terbaru di atas)
    public function catatan(): HasMany
    {
        return $this->hasMany(CatatanPeminjaman::class, 'peminjaman_id')->latest('id');
    }

    public function laporanKerusakan(): HasMany
    {
        return $this->hasMany(LaporanKerusakan::class, 'peminjaman_id');
    }

    // ada laporan kerusakan yang masih menunggu tindak lanjut petugas?
    public function adaKerusakanMenunggu(): bool
    {
        return $this->laporanKerusakan()->where('status', 'menunggu')->exists();
    }

    // ====== TERLAMBAT ======
    // Terlambat = barang masih berstatus 'dipinjam' dan tanggal rencana kembali sudah lewat
    // (di hari H pengembalian masih aman, telat dihitung mulai besoknya).
    public function scopeTerlambat(Builder $query): Builder
    {
        return $query->where('status', 'dipinjam')
            ->whereDate('tanggal_rencana_kembali', '<', today());
    }

    public function isTerlambat(): bool
    {
        return $this->status === 'dipinjam'
            && $this->tanggal_rencana_kembali->copy()->startOfDay()->lt(today());
    }

    public function hariTerlambat(): int
    {
        if (! $this->isTerlambat()) {
            return 0;
        }

        return (int) abs($this->tanggal_rencana_kembali->copy()->startOfDay()->diffInDays(today()));
    }

    /**
     * Kirim notifikasi (sekali per peminjaman) untuk peminjaman yang terlambat:
     * ke peminjamnya + semua petugas/admin. Aman dipanggil berkali-kali (tidak dobel).
     * Dipanggil dari scheduler (peminjaman:cek-terlambat) dan saat dashboard dibuka,
     * jadi tetap jalan walaupun cron belum diaktifkan di server sekolah.
     */
    public static function kirimNotifTerlambat(?int $peminjamId = null): int
    {
        $daftar = static::terlambat()
            ->when($peminjamId, fn ($q) => $q->where('peminjam_id', $peminjamId))
            ->with('peminjam')
            ->get();

        if ($daftar->isEmpty()) {
            return 0;
        }

        $staf = User::whereIn('role', ['petugas', 'admin'])->get();
        $terkirim = 0;

        $kirim = function (int $userId, string $judul, string $pesan, string $link) use (&$terkirim) {
            $sudahAda = Notifikasi::where('user_id', $userId)
                ->where('judul', $judul)
                ->where('link', $link)
                ->exists();

            if (! $sudahAda) {
                Notifikasi::create(['user_id' => $userId, 'judul' => $judul, 'pesan' => $pesan, 'link' => $link]);
                $terkirim++;
            }
        };

        foreach ($daftar as $p) {
            $link = route('peminjaman.show', $p);
            $batas = $p->tanggal_rencana_kembali->format('d M Y');

            $kirim(
                $p->peminjam_id,
                'Peminjaman terlambat dikembalikan',
                "Peminjaman {$p->kode_peminjaman} sudah lewat batas kembali ({$batas}), terlambat {$p->hariTerlambat()} hari. Segera kembalikan ke ruang TU.",
                $link
            );

            foreach ($staf as $u) {
                $kirim(
                    $u->id,
                    'Ada peminjaman terlambat',
                    "{$p->peminjam->name} terlambat mengembalikan {$p->kode_peminjaman} (batas kembali {$batas}).",
                    $link
                );
            }
        }

        return $terkirim;
    }
}
