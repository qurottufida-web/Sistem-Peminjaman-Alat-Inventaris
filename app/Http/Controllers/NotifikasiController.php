<?php

namespace App\Http\Controllers;

use App\Models\Notifikasi;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class NotifikasiController extends Controller
{
    /**
     * Daftar notifikasi milik user yang sedang login, terbaru duluan.
     * Membuka halaman ini otomatis menandai semua notifikasi sebagai sudah dibaca,
     * sesuai use case "Melihat Notifikasi" + "Menandai Sudah Dibaca" (jadi 1 aksi
     * simpel, bukan 2 langkah terpisah, biar gak nambah klik buat user).
     */
    public function index(): View
    {
        $notifikasi = Notifikasi::where('user_id', Auth::id())
            ->latest()
            ->paginate(15);

        Notifikasi::where('user_id', Auth::id())
            ->where('sudah_dibaca', false)
            ->update(['sudah_dibaca' => true]);

        return view('notifikasi.index', compact('notifikasi'));
    }

    public function destroy(Notifikasi $notifikasi): RedirectResponse
    {
        abort_unless($notifikasi->user_id === Auth::id(), 403);

        $notifikasi->delete();

        return back()->with('sukses', 'Notifikasi dihapus.');
    }
}
