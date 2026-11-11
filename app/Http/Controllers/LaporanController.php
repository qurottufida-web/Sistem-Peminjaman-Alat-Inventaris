<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\LaporanKerusakan;
use App\Models\Peminjaman;
use App\Models\PeminjamanDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class LaporanController extends Controller
{
    /**
     * Halaman "Laporan & Rekap": ringkasan angka, grafik, dan detail transaksi per periode.
     * Export-nya pakai print bawaan browser (window.print + CSS @media print),
     * bukan library PDF baru, supaya tidak perlu composer install tambahan.
     */
    public function index(Request $request): View
    {
        $dari = $request->filled('dari')
            ? Carbon::parse($request->dari)->startOfDay()
            : now()->startOfWeek();

        $sampai = $request->filled('sampai')
            ? Carbon::parse($request->sampai)->endOfDay()
            : now()->endOfDay();

        if ($sampai->lt($dari)) {
            [$dari, $sampai] = [$sampai->copy()->startOfDay(), $dari->copy()->endOfDay()];
        }

        // ----- Rekap kondisi barang (baik / rusak ringan / rusak berat) -----
        $rekapKondisi = Barang::selectRaw('kondisi, count(*) as jumlah')
            ->groupBy('kondisi')
            ->pluck('jumlah', 'kondisi');

        // ----- Rekap peminjaman per status, dalam rentang tanggal -----
        $rekapStatus = Peminjaman::whereBetween('created_at', [$dari, $sampai])
            ->selectRaw('status, count(*) as jumlah')
            ->groupBy('status')
            ->pluck('jumlah', 'status');

        $totalPeminjaman = $rekapStatus->sum();

        // ----- Daftar transaksi dalam rentang tanggal -----
        $transaksi = Peminjaman::with(['peminjam', 'detail.barang'])
            ->whereBetween('created_at', [$dari, $sampai])
            ->latest()
            ->get();

        // ================= DATA GRAFIK =================

        // 1) Tren per hari (periode <= 62 hari) atau per bulan (periode lebih panjang)
        $perHari = abs((int) $dari->diffInDays($sampai)) <= 62;
        $kunci = fn (Carbon $c) => $perHari ? $c->format('Y-m-d') : $c->format('Y-m');

        $diajukan = $transaksi->groupBy(fn ($t) => $kunci($t->created_at))->map->count();
        $dikembalikan = Peminjaman::whereBetween('waktu_pengembalian', [$dari, $sampai])
            ->get(['waktu_pengembalian'])
            ->groupBy(fn ($t) => $kunci($t->waktu_pengembalian))
            ->map->count();

        $trenLabel = [];
        $trenDiajukan = [];
        $trenKembali = [];
        $kursor = $perHari ? $dari->copy()->startOfDay() : $dari->copy()->startOfMonth();
        while ($kursor->lte($sampai)) {
            $trenLabel[] = $perHari ? $kursor->format('d M') : $kursor->format('M Y');
            $trenDiajukan[] = $diajukan[$kunci($kursor)] ?? 0;
            $trenKembali[] = $dikembalikan[$kunci($kursor)] ?? 0;
            $perHari ? $kursor->addDay() : $kursor->addMonth();
        }

        // 2) Barang paling sering dipinjam (pengajuan yang tidak ditolak)
        $topBarang = PeminjamanDetail::query()
            ->join('peminjaman', 'peminjaman.id', '=', 'peminjaman_detail.peminjaman_id')
            ->join('barang', 'barang.id', '=', 'peminjaman_detail.barang_id')
            ->whereBetween('peminjaman.created_at', [$dari, $sampai])
            ->where('peminjaman.status', '!=', 'ditolak')
            ->selectRaw('barang.nama_barang as nama, sum(peminjaman_detail.jumlah) as total')
            ->groupBy('barang.id', 'barang.nama_barang')
            ->orderByDesc('total')
            ->limit(6)
            ->get();

        // 3) Kondisi barang saat dikembalikan (hasil cek fisik petugas)
        $kondisiKembali = PeminjamanDetail::query()
            ->join('peminjaman', 'peminjaman.id', '=', 'peminjaman_detail.peminjaman_id')
            ->whereBetween('peminjaman.created_at', [$dari, $sampai])
            ->whereNotNull('peminjaman_detail.kondisi_kembali')
            ->selectRaw('peminjaman_detail.kondisi_kembali as kondisi, count(*) as jumlah')
            ->groupBy('peminjaman_detail.kondisi_kembali')
            ->pluck('jumlah', 'kondisi');

        // 4) Ketersediaan stok per barang (kondisi saat ini)
        $stokBarang = Barang::where('is_active', true)
            ->orderBy('nama_barang')
            ->get(['nama_barang', 'stok_total', 'stok_tersedia']);

        // 5) Angka ringkas (KPI)
        $kpi = [
            'total' => $totalPeminjaman,
            'selesai' => (int) ($rekapStatus['selesai'] ?? 0),
            'dipinjam' => Peminjaman::where('status', 'dipinjam')->count(),
            'terlambat' => Peminjaman::terlambat()->count(),
            'kerusakan' => LaporanKerusakan::whereBetween('tanggal_lapor', [$dari, $sampai])->count(),
            'unit' => (int) $stokBarang->sum('stok_total'),
        ];

        $grafik = [
            'tren' => [
                'perHari' => $perHari,
                'label' => $trenLabel,
                'diajukan' => $trenDiajukan,
                'dikembalikan' => $trenKembali,
            ],
            'status' => collect(['diajukan', 'disetujui', 'siap_diambil', 'dipinjam', 'dikembalikan', 'selesai', 'ditolak'])
                ->map(fn ($s) => ['kunci' => $s, 'label' => ucfirst(str_replace('_', ' ', $s)), 'jumlah' => (int) ($rekapStatus[$s] ?? 0)])
                ->values(),
            'topBarang' => $topBarang->map(fn ($b) => ['label' => $b->nama, 'jumlah' => (int) $b->total])->values(),
            'kondisiKembali' => [
                'baik' => (int) ($kondisiKembali['baik'] ?? 0),
                'rusak_ringan' => (int) ($kondisiKembali['rusak_ringan'] ?? 0),
                'rusak_berat' => (int) ($kondisiKembali['rusak_berat'] ?? 0),
            ],
            'stok' => $stokBarang->map(fn ($b) => [
                'label' => $b->nama_barang,
                'tersedia' => (int) $b->stok_tersedia,
                'dipakai' => max(0, (int) $b->stok_total - (int) $b->stok_tersedia),
            ])->values(),
        ];

        return view('laporan.index', compact(
            'rekapKondisi', 'rekapStatus', 'totalPeminjaman', 'transaksi', 'dari', 'sampai', 'kpi', 'grafik'
        ));
    }
}
