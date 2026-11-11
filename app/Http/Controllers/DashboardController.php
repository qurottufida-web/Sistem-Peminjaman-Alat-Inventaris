<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\LaporanKerusakan;
use App\Models\Peminjaman;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function admin(): View
    {
        Peminjaman::kirimNotifTerlambat();

        $data = [
            'totalBarang' => Barang::count(),
            'totalPeminjamanAktif' => Peminjaman::whereIn('status', ['diajukan', 'disetujui', 'siap_diambil', 'dipinjam'])->count(),
            'menungguVerifikasi' => Peminjaman::where('status', 'diajukan')->count(),
            'laporanMenunggu' => LaporanKerusakan::where('status', 'menunggu')->count(),
            'terlambat' => Peminjaman::terlambat()->count(),
            'peminjamanTerlambat' => Peminjaman::with(['peminjam', 'detail.barang'])->terlambat()->orderBy('tanggal_rencana_kembali')->take(8)->get(),
            'peminjamanTerbaru' => Peminjaman::with(['peminjam', 'detail.barang'])->latest()->take(5)->get(),
        ];

        return view('dashboard.admin', $data);
    }

    public function petugas(): View
    {
        Peminjaman::kirimNotifTerlambat();

        $data = [
            'menungguVerifikasi' => Peminjaman::where('status', 'diajukan')->count(),
            'siapDiambil' => Peminjaman::where('status', 'siap_diambil')->count(),
            'sedangDipinjam' => Peminjaman::where('status', 'dipinjam')->count(),
            'laporanMenunggu' => LaporanKerusakan::where('status', 'menunggu')->count(),
            'terlambat' => Peminjaman::terlambat()->count(),
            'peminjamanTerlambat' => Peminjaman::with(['peminjam', 'detail.barang'])->terlambat()->orderBy('tanggal_rencana_kembali')->take(8)->get(),
            'antrianVerifikasi' => Peminjaman::with(['peminjam', 'detail.barang'])
                ->where('status', 'diajukan')
                ->latest()
                ->take(8)
                ->get(),
        ];

        return view('dashboard.petugas', $data);
    }

    public function peminjam(): View
    {
        $userId = Auth::id();

        // bikin notif terlambat (kalau ada) SEBELUM halaman dirender, biar lonceng langsung nyala
        Peminjaman::kirimNotifTerlambat($userId);

        $data = [
            // Peminjaman yang lewat tenggat: ditampilkan terpisah & mencolok di paling atas
            'peminjamanTerlambat' => Peminjaman::with('detail.barang')
                ->where('peminjam_id', $userId)
                ->terlambat()
                ->orderBy('tanggal_rencana_kembali')
                ->get(),

            // Aktif = belum selesai, TANPA yang terlambat (biar gak tampil dobel)
            'peminjamanAktif' => Peminjaman::with('detail.barang')
                ->where('peminjam_id', $userId)
                ->whereIn('status', Peminjaman::STATUS_AKTIF)
                ->where(fn ($q) => $q->where('status', '!=', 'dipinjam')
                    ->orWhereDate('tanggal_rencana_kembali', '>=', today()))
                ->latest()
                ->get(),

            // Begitu barang dikembalikan, dari sisi peminjam tugasnya selesai -> Riwayat
            'riwayat' => Peminjaman::with('detail.barang')
                ->where('peminjam_id', $userId)
                ->whereIn('status', ['dikembalikan', 'selesai', 'ditolak'])
                ->latest()
                ->take(5)
                ->get(),
        ];

        return view('dashboard.peminjam', $data);
    }
}
