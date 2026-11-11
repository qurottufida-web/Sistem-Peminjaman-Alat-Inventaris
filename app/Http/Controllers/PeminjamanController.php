<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\CatatanPeminjaman;
use App\Models\LaporanKerusakan;
use App\Models\Notifikasi;
use App\Models\Peminjaman;
use App\Models\PeminjamanDetail;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class PeminjamanController extends Controller
{
    /**
     * Daftar peminjaman. Peminjam hanya lihat miliknya, admin/petugas lihat semua.
     */
    public function index(Request $request): View
    {
        $user = Auth::user();

        $query = Peminjaman::with(['peminjam', 'petugas', 'detail.barang'])
            ->when($user->isPeminjam(), fn ($q) => $q->where('peminjam_id', $user->id))
            // "terlambat" bukan status di database, tapi filter turunan (dipinjam + lewat tanggal kembali)
            ->when($request->status === 'terlambat', fn ($q) => $q->terlambat())
            ->when($request->status && $request->status !== 'terlambat', fn ($q) => $q->where('status', $request->status))
            ->latest();

        $peminjaman = $query->paginate(10)->withQueryString();

        return view('peminjaman.index', compact('peminjaman'));
    }

    /**
     * Form pengajuan peminjaman (khusus peminjam).
     * Aturan: 1 siswa = 1 barang (1 unit), dan tidak boleh mengajukan lagi
     * selama masih ada peminjaman aktif.
     */
    public function create(): View
    {
        $barang = Barang::where('is_active', true)->where('stok_tersedia', '>', 0)->orderBy('nama_barang')->get();

        $peminjamanAktif = Peminjaman::where('peminjam_id', Auth::id())
            ->whereIn('status', Peminjaman::STATUS_AKTIF)
            ->latest()
            ->first();

        return view('peminjaman.create', compact('barang', 'peminjamanAktif'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'keperluan' => ['required', 'string', 'max:500'],
            'tanggal_dibutuhkan' => ['required', 'date', 'after_or_equal:today'],
            'tanggal_rencana_kembali' => ['required', 'date', 'after_or_equal:tanggal_dibutuhkan'],
            'barang_id' => ['required', 'integer', 'exists:barang,id'],
        ], [
            'barang_id.required' => 'Pilih satu barang yang mau dipinjam.',
        ]);

        // ====== ATURAN 1 SISWA = 1 BARANG ======
        // 1) selama masih ada peminjaman aktif (termasuk yang terlambat), gak boleh ajukan lagi
        $masihAktif = Peminjaman::where('peminjam_id', Auth::id())
            ->whereIn('status', Peminjaman::STATUS_AKTIF)
            ->first();

        if ($masihAktif) {
            return back()->withInput()->withErrors([
                'barang_id' => "Kamu masih punya peminjaman aktif ({$masihAktif->kode_peminjaman}). Setiap siswa hanya boleh meminjam 1 barang, selesaikan dulu sebelum mengajukan lagi.",
            ]);
        }

        // 2) jumlah selalu 1 unit, dan barang harus aktif + stok tersedia
        $barang = Barang::findOrFail($validated['barang_id']);

        if (! $barang->is_active || $barang->stok_tersedia < 1) {
            return back()->withInput()->withErrors([
                'barang_id' => "Stok {$barang->nama_barang} sedang habis, pilih barang lain.",
            ]);
        }

        $peminjaman = null;

        DB::transaction(function () use ($validated, $barang, &$peminjaman) {
            $peminjaman = Peminjaman::create([
                'kode_peminjaman' => 'PJM-'.now()->format('Ymd').'-'.str_pad((string) (Peminjaman::whereDate('created_at', now())->count() + 1), 4, '0', STR_PAD_LEFT),
                'peminjam_id' => Auth::id(),
                'keperluan' => $validated['keperluan'],
                'tanggal_dibutuhkan' => $validated['tanggal_dibutuhkan'],
                'tanggal_rencana_kembali' => $validated['tanggal_rencana_kembali'],
                'status' => 'diajukan',
            ]);

            PeminjamanDetail::create([
                'peminjaman_id' => $peminjaman->id,
                'barang_id' => $barang->id,
                'jumlah' => 1,
            ]);
        });

        // ====== TAMBAHAN v6: beri tahu semua Petugas TU & Admin ada pengajuan baru ======
        User::whereIn('role', ['petugas', 'admin'])->get()->each(function (User $u) use ($peminjaman) {
            Notifikasi::create([
                'user_id' => $u->id,
                'judul' => 'Pengajuan peminjaman baru',
                'pesan' => "{$peminjaman->peminjam->name} mengajukan peminjaman {$peminjaman->kode_peminjaman}, menunggu verifikasi.",
                'link' => route('peminjaman.show', $peminjaman),
            ]);
        });

        return redirect()->route('peminjaman.index')->with('sukses', 'Pengajuan peminjaman berhasil dikirim, tunggu verifikasi petugas TU.');
    }

    public function show(Peminjaman $peminjaman): View
    {
        $this->authorizeLihat($peminjaman);

        $peminjaman->load(['peminjam', 'petugas', 'detail.barang', 'detail.barangPengganti', 'laporanKerusakan.barang', 'catatan.user']);

        return view('peminjaman.show', compact('peminjaman'));
    }

    /**
     * Petugas/admin menyetujui pengajuan -> kunci stok barang.
     */
    public function setujui(Request $request, Peminjaman $peminjaman): RedirectResponse
    {
        abort_unless(Auth::user()->isPetugas() || Auth::user()->isAdmin(), 403);
        abort_unless($peminjaman->status === 'diajukan', 400, 'Status transaksi ini sudah berubah.');

        DB::transaction(function () use ($peminjaman) {
            foreach ($peminjaman->detail as $detail) {
                $barang = $detail->barang;
                abort_if($barang->stok_tersedia < $detail->jumlah, 400, "Stok {$barang->nama_barang} tidak mencukupi.");
                $barang->decrement('stok_tersedia', $detail->jumlah);
            }

            $peminjaman->update([
                'status' => 'disetujui',
                'petugas_id' => Auth::id(),
                'disetujui_at' => now(),
            ]);
        });

        // ====== TAMBAHAN v6 ======
        Notifikasi::create([
            'user_id' => $peminjaman->peminjam_id,
            'judul' => 'Pengajuan disetujui',
            'pesan' => "Pengajuan {$peminjaman->kode_peminjaman} disetujui. Tunggu info barang siap diambil.",
            'link' => route('peminjaman.show', $peminjaman),
        ]);

        return back()->with('sukses', 'Peminjaman disetujui. Silakan siapkan barangnya.');
    }

    public function tolak(Request $request, Peminjaman $peminjaman): RedirectResponse
    {
        abort_unless(Auth::user()->isPetugas() || Auth::user()->isAdmin(), 403);
        abort_unless($peminjaman->status === 'diajukan', 400, 'Status transaksi ini sudah berubah.');

        $validated = $request->validate(['catatan_petugas' => ['required', 'string', 'max:500']]);

        $peminjaman->update([
            'status' => 'ditolak',
            'petugas_id' => Auth::id(),
            'catatan_petugas' => $validated['catatan_petugas'],
        ]);

        // ====== TAMBAHAN v6 ======
        Notifikasi::create([
            'user_id' => $peminjaman->peminjam_id,
            'judul' => 'Pengajuan ditolak',
            'pesan' => "Pengajuan {$peminjaman->kode_peminjaman} ditolak. Alasan: {$validated['catatan_petugas']}",
            'link' => route('peminjaman.show', $peminjaman),
        ]);

        return back()->with('sukses', 'Pengajuan ditolak, catatan sudah dikirim ke peminjam.');
    }

    /**
     * Petugas menandai barang sudah siap diambil.
     */
    public function siapDiambil(Peminjaman $peminjaman): RedirectResponse
    {
        abort_unless(Auth::user()->isPetugas() || Auth::user()->isAdmin(), 403);
        abort_unless($peminjaman->status === 'disetujui', 400, 'Status transaksi ini belum disetujui.');

        $peminjaman->update(['status' => 'siap_diambil', 'siap_diambil_at' => now()]);

        // ====== TAMBAHAN v6 ======
        Notifikasi::create([
            'user_id' => $peminjaman->peminjam_id,
            'judul' => 'Barang siap diambil',
            'pesan' => "Barang untuk {$peminjaman->kode_peminjaman} sudah siap diambil di ruang TU.",
            'link' => route('peminjaman.show', $peminjaman),
        ]);

        return back()->with('sukses', 'Barang ditandai siap diambil. Peminjam akan diberi tahu.');
    }

    /**
     * Peminjam datang ke TU, cek fisik barang, upload foto sebagai bukti pengambilan.
     */
    public function konfirmasiPengambilan(Request $request, Peminjaman $peminjaman): RedirectResponse
    {
        abort_unless(Auth::id() === $peminjaman->peminjam_id, 403);
        abort_unless($peminjaman->status === 'siap_diambil', 400, 'Barang belum ditandai siap diambil oleh petugas.');

        $validated = $request->validate(['foto_pengambilan' => ['required', 'image', 'max:2048']]);

        $peminjaman->update([
            'foto_pengambilan' => $request->file('foto_pengambilan')->store('bukti/pengambilan', 'public'),
            'waktu_pengambilan' => now(),
            'status' => 'dipinjam',
        ]);

        return back()->with('sukses', 'Pengambilan barang berhasil dikonfirmasi. Selamat menggunakan alat.');
    }

    /**
     * Peminjam mengembalikan barang, upload foto kondisi akhir. Petugas yang memvalidasi kondisi tiap barang.
     */
    public function konfirmasiPengembalian(Request $request, Peminjaman $peminjaman): RedirectResponse
    {
        abort_unless(Auth::id() === $peminjaman->peminjam_id, 403);
        abort_unless($peminjaman->status === 'dipinjam', 400, 'Transaksi ini tidak dalam status dipinjam.');

        $validated = $request->validate(['foto_pengembalian' => ['required', 'image', 'max:2048']]);

        $peminjaman->update([
            'foto_pengembalian' => $request->file('foto_pengembalian')->store('bukti/pengembalian', 'public'),
            'waktu_pengembalian' => now(),
            'status' => 'dikembalikan',
        ]);

        // ====== TAMBAHAN v6 ======
        User::whereIn('role', ['petugas', 'admin'])->get()->each(function (User $u) use ($peminjaman) {
            Notifikasi::create([
                'user_id' => $u->id,
                'judul' => 'Barang dikembalikan',
                'pesan' => "{$peminjaman->peminjam->name} mengembalikan barang untuk {$peminjaman->kode_peminjaman}, perlu dicek kondisi fisiknya.",
                'link' => route('peminjaman.show', $peminjaman),
            ]);
        });

        return back()->with('sukses', 'Pengembalian dikirim, menunggu pengecekan fisik oleh petugas TU.');
    }

    /**
     * Petugas cek fisik tiap barang, tentukan kondisi, kembalikan stok, tutup transaksi.
     *
     * - Barang yang kembali rusak (ringan/berat) otomatis masuk ke Laporan Kerusakan,
     *   jadi riwayat kerusakan akurat walaupun peminjam tidak membuat laporan sendiri.
     * - Petugas bisa mencatat catatan per barang. Kalau barang yang dikembalikan BEDA dari
     *   yang dipinjam (mis. peminjam mengganti dengan barang lain), barang itu dicatat
     *   sebagai barang baru di Data Barang (inventaris).
     */
    public function selesaikan(Request $request, Peminjaman $peminjaman): RedirectResponse
    {
        abort_unless(Auth::user()->isPetugas() || Auth::user()->isAdmin(), 403);
        abort_unless($peminjaman->status === 'dikembalikan', 400, 'Transaksi ini belum masuk tahap pengembalian.');

        $validated = $request->validate([
            'kondisi_kembali' => ['required', 'array'],
            'kondisi_kembali.*' => ['in:baik,rusak_ringan,rusak_berat'],
            'catatan_item' => ['nullable', 'array'],
            'catatan_item.*' => ['nullable', 'string', 'max:500'],
            'pengganti_nama' => ['nullable', 'array'],
            'pengganti_nama.*' => ['nullable', 'string', 'max:150'],
        ]);

        $peminjaman->load('detail.barang');

        DB::transaction(function () use ($peminjaman, $validated) {
            foreach ($peminjaman->detail as $detail) {
                $barang = $detail->barang;
                $kondisi = $validated['kondisi_kembali'][$detail->id] ?? 'baik';
                $catatan = trim((string) ($validated['catatan_item'][$detail->id] ?? ''));
                $namaBaru = trim((string) ($validated['pengganti_nama'][$detail->id] ?? ''));
                $rusak = in_array($kondisi, ['rusak_ringan', 'rusak_berat'], true);

                // barang "berbeda" = nama/merek yang diisi petugas tidak sama dengan data inventaris
                $beda = $namaBaru !== '' && mb_strtolower($namaBaru) !== mb_strtolower($barang->nama_barang);

                $detail->kondisi_kembali = $kondisi;
                $detail->catatan_petugas = $catatan !== '' ? $catatan : null;

                // barang kembali ke stok tersedia hanya kalau kondisinya masih layak pakai
                if ($kondisi !== 'rusak_berat') {
                    $barang->increment('stok_tersedia', $detail->jumlah);
                }

                // ---- Barang yang dikembalikan beda merek -> tercatat sebagai barang baru di inventaris ----
                $pengganti = null;
                if ($beda) {
                    $pengganti = $this->buatBarangPengganti($barang, $detail, $peminjaman, $namaBaru, $catatan);
                    $detail->barang_pengganti_id = $pengganti->id;

                    // barang asli rusak berat sudah digantikan -> dihapusbukukan dari stok total
                    if ($kondisi === 'rusak_berat') {
                        $barang->update(['stok_total' => max(0, $barang->stok_total - $detail->jumlah)]);
                    }
                }

                $detail->save();

                // ---- Riwayat catatan petugas ----
                if ($catatan !== '') {
                    $this->tulisRiwayat($peminjaman, 'catatan', "[{$barang->nama_barang}] {$catatan}");
                }
                if ($pengganti) {
                    $this->tulisRiwayat(
                        $peminjaman,
                        'penggantian',
                        "{$barang->nama_barang} ({$barang->kode_barang}) dikembalikan sebagai {$pengganti->nama_barang} ({$pengganti->kode_barang}). "
                        ."Barang baru sudah dicatat di inventaris".($kondisi === 'rusak_berat' ? ', stok barang lama dikurangi karena rusak berat.' : '.')
                    );
                }

                // ---- Barang rusak otomatis masuk Laporan Kerusakan ----
                if ($rusak) {
                    $this->catatKerusakan($peminjaman, $detail, $kondisi, $catatan, $pengganti);
                }
            }

            $peminjaman->update(['status' => 'selesai', 'selesai_at' => now()]);
        });

        Notifikasi::create([
            'user_id' => $peminjaman->peminjam_id,
            'judul' => 'Transaksi selesai',
            'pesan' => "Transaksi peminjaman {$peminjaman->kode_peminjaman} sudah selesai. Terima kasih!",
            'link' => route('peminjaman.show', $peminjaman),
        ]);

        return back()->with('sukses', 'Transaksi peminjaman selesai. Stok barang, inventaris & laporan kerusakan sudah diperbarui.');
    }

    /**
     * Petugas/admin menambah catatan ke riwayat peminjaman. Tiap simpan = 1 entri baru
     * (tidak menimpa catatan sebelumnya), lengkap dengan waktu dan nama penulisnya.
     */
    public function simpanCatatan(Request $request, Peminjaman $peminjaman): RedirectResponse
    {
        abort_unless(Auth::user()->isPetugas() || Auth::user()->isAdmin(), 403);
        abort_if($peminjaman->status === 'ditolak', 400, 'Pengajuan yang ditolak sudah punya alasan penolakan.');

        $validated = $request->validate([
            'isi' => ['required', 'string', 'max:1000'],
        ], [
            'isi.required' => 'Catatan tidak boleh kosong.',
        ]);

        $this->tulisRiwayat($peminjaman, 'catatan', trim($validated['isi']));

        return back()->with('sukses', 'Catatan ditambahkan ke riwayat.');
    }

    private function tulisRiwayat(Peminjaman $peminjaman, string $jenis, string $isi): void
    {
        CatatanPeminjaman::create([
            'peminjaman_id' => $peminjaman->id,
            'user_id' => Auth::id(),
            'jenis' => $jenis,
            'isi' => $isi,
        ]);
    }

    /**
     * Tambahkan barang pengganti ke Data Barang (inventaris).
     */
    private function buatBarangPengganti(Barang $asli, $detail, Peminjaman $peminjaman, string $nama, string $catatan): Barang
    {
        // kode otomatis: KODE-ASLI-P1, -P2, dst
        $i = 1;
        do {
            $kode = $asli->kode_barang.'-P'.$i++;
        } while (Barang::where('kode_barang', $kode)->exists());

        $keterangan = "Barang pengganti dari peminjaman {$peminjaman->kode_peminjaman}, menggantikan {$asli->nama_barang} ({$asli->kode_barang})."
            .($catatan !== '' ? " Catatan petugas: {$catatan}" : '');

        return Barang::create([
            'kategori_id' => $asli->kategori_id,
            'kode_barang' => $kode,
            'nama_barang' => $nama,
            'stok_total' => $detail->jumlah,
            'stok_tersedia' => $detail->jumlah,
            'kondisi' => 'baik',
            'deskripsi' => $keterangan,
            'is_active' => true,
        ]);
    }

    /**
     * Pastikan barang yang kembali rusak tercatat di laporan_kerusakan.
     * Kalau peminjam sudah lebih dulu membuat laporan untuk barang yang sama di transaksi ini,
     * laporan itu dilengkapi (bukan dibuat dobel).
     */
    private function catatKerusakan(Peminjaman $peminjaman, $detail, string $kondisi, string $catatan, ?Barang $pengganti): void
    {
        $laporan = LaporanKerusakan::where('peminjaman_id', $peminjaman->id)
            ->where('barang_id', $detail->barang_id)
            ->latest('id')
            ->first();

        if (! $laporan) {
            $laporan = LaporanKerusakan::create([
                'peminjaman_id' => $peminjaman->id,
                'barang_id' => $detail->barang_id,
                'pelapor_id' => Auth::id(),
                'deskripsi_kerusakan' => 'Ditemukan '.str_replace('_', ' ', $kondisi).' saat pengecekan fisik pengembalian.'
                    .($catatan !== '' ? " {$catatan}" : ''),
                'foto_bukti' => $peminjaman->foto_pengembalian,
                'status' => 'menunggu',
                'sumber' => 'pengecekan',
                'kondisi' => $kondisi,
                'tanggal_lapor' => now(),
            ]);
        } else {
            $laporan->update(['kondisi' => $kondisi]);
        }

        // peminjam sudah mengganti dengan barang lain -> kasus ini otomatis tuntas (ganti rugi)
        if ($pengganti && $laporan->status === 'menunggu') {
            $laporan->update([
                'status' => 'selesai',
                'tindak_lanjut' => 'ganti_rugi',
                'catatan_petugas' => "Diganti dengan {$pengganti->nama_barang} ({$pengganti->kode_barang}), sudah masuk inventaris.",
                'tanggal_ditindaklanjuti' => now(),
            ]);
        }
    }

    private function authorizeLihat(Peminjaman $peminjaman): void
    {
        $user = Auth::user();
        abort_unless($user->isAdmin() || $user->isPetugas() || $peminjaman->peminjam_id === $user->id, 403);
    }
}
