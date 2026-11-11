<?php

namespace App\Http\Controllers;

use App\Models\LaporanKerusakan;
use App\Models\Notifikasi;
use App\Models\Peminjaman;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class LaporanKerusakanController extends Controller
{
    /**
     * Peminjam lapor kerusakan selama status peminjaman = dipinjam.
     */
    public function store(Request $request, Peminjaman $peminjaman): RedirectResponse
    {
        abort_unless(Auth::id() === $peminjaman->peminjam_id, 403);
        abort_unless($peminjaman->status === 'dipinjam', 400, 'Laporan kerusakan hanya bisa dibuat saat barang masih dipinjam.');

        $validated = $request->validate([
            'barang_id' => ['required', 'exists:barang,id'],
            'deskripsi_kerusakan' => ['required', 'string', 'max:500'],
            'foto_bukti' => ['required', 'image', 'max:2048'],
        ]);

        $laporan = LaporanKerusakan::create([
            'peminjaman_id' => $peminjaman->id,
            'barang_id' => $validated['barang_id'],
            'pelapor_id' => Auth::id(),
            'deskripsi_kerusakan' => $validated['deskripsi_kerusakan'],
            'foto_bukti' => $request->file('foto_bukti')->store('bukti/kerusakan', 'public'),
            'status' => 'menunggu',
            'sumber' => 'peminjam',
            // ====== FIX v6: kolom ini sebelumnya tidak pernah diisi, sehingga
            // resources/views/laporan_kerusakan/index.blade.php error 500
            // ("Call to a member function format() on null") setiap kali dibuka. ======
            'tanggal_lapor' => now(),
        ]);

        // ====== TAMBAHAN v6: beri tahu semua Petugas TU & Admin ada laporan baru ======
        $barangNama = $laporan->barang->nama_barang ?? 'alat';
        User::whereIn('role', ['petugas', 'admin'])->get()->each(function (User $u) use ($peminjaman, $barangNama) {
            Notifikasi::create([
                'user_id' => $u->id,
                'judul' => 'Laporan kerusakan baru',
                'pesan' => "{$peminjaman->peminjam->name} melaporkan kerusakan pada {$barangNama} ({$peminjaman->kode_peminjaman}).",
                'link' => route('peminjaman.show', $peminjaman),
            ]);
        });

        return back()->with('sukses', 'Laporan kerusakan terkirim, petugas TU akan menindaklanjuti.');
    }

    public function index(Request $request): View
    {
        abort_unless(Auth::user()->isPetugas() || Auth::user()->isAdmin(), 403);

        $laporan = LaporanKerusakan::with(['peminjaman.peminjam', 'barang', 'pelapor'])
            ->when($request->status, fn ($q) => $q->where('status', $request->status))
            ->when($request->kondisi, fn ($q) => $q->where('kondisi', $request->kondisi))
            ->latest('tanggal_lapor')
            ->paginate(10)
            ->withQueryString();

        return view('laporan_kerusakan.index', compact('laporan'));
    }

    /**
     * Petugas verifikasi fisik lalu tentukan tindak lanjut.
     */
    public function tindakLanjuti(Request $request, LaporanKerusakan $laporan): RedirectResponse
    {
        abort_unless(Auth::user()->isPetugas() || Auth::user()->isAdmin(), 403);

        $validated = $request->validate([
            'tindak_lanjut' => ['required', 'in:ganti_rugi,perbaikan_tu,lanjut_pinjam,tidak_ada_kerusakan'],
            'catatan_petugas' => ['nullable', 'string', 'max:500'],
        ]);

        $laporan->update([
            'status' => 'selesai',
            'tindak_lanjut' => $validated['tindak_lanjut'],
            'catatan_petugas' => $validated['catatan_petugas'] ?? null,
            'tanggal_ditindaklanjuti' => now(),
        ]);

        // ====== TAMBAHAN v6: beri tahu pelapor bahwa laporannya sudah ditindaklanjuti ======
        Notifikasi::create([
            'user_id' => $laporan->pelapor_id,
            'judul' => 'Laporan kerusakan ditindaklanjuti',
            'pesan' => "Laporan kerusakan {$laporan->barang->nama_barang} sudah ditindaklanjuti: ".str_replace('_', ' ', $validated['tindak_lanjut']).'.',
            'link' => route('peminjaman.show', $laporan->peminjaman_id),
        ]);

        return back()->with('sukses', 'Laporan kerusakan sudah ditindaklanjuti.');
    }
}
