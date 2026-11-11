<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\KategoriBarang;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class BarangController extends Controller
{
    public function index(Request $request): View
    {
        $barang = Barang::with('kategori')
            ->when($request->q, fn ($q) => $q->where('nama_barang', 'like', '%'.$request->q.'%'))
            ->orderBy('nama_barang')
            ->paginate(10)
            ->withQueryString();

        $kategori = KategoriBarang::orderBy('nama_kategori')->get();

        return view('barang.index', compact('barang', 'kategori'));
    }

    public function create(): View
    {
        $kategori = KategoriBarang::orderBy('nama_kategori')->get();

        return view('barang.create', compact('kategori'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validasi($request);

        if ($request->hasFile('foto')) {
            $validated['foto'] = $request->file('foto')->store('barang', 'public');
        }

        $validated['stok_tersedia'] = $validated['stok_total'];

        Barang::create($validated);

        return redirect()->route('barang.index')->with('sukses', 'Barang berhasil ditambahkan.');
    }

    public function edit(Barang $barang): View
    {
        $kategori = KategoriBarang::orderBy('nama_kategori')->get();

        return view('barang.edit', compact('barang', 'kategori'));
    }

    public function update(Request $request, Barang $barang): RedirectResponse
    {
        $validated = $this->validasi($request, $barang->id);

        // stok tersedia menyesuaikan selisih kalau admin mengubah stok total
        $selisih = $validated['stok_total'] - $barang->stok_total;
        $validated['stok_tersedia'] = max(0, $barang->stok_tersedia + $selisih);

        if ($request->hasFile('foto')) {
            if ($barang->foto) {
                Storage::disk('public')->delete($barang->foto);
            }
            $validated['foto'] = $request->file('foto')->store('barang', 'public');
        }

        $barang->update($validated);

        return redirect()->route('barang.index')->with('sukses', 'Barang berhasil diperbarui.');
    }

    public function destroy(Barang $barang): RedirectResponse
    {
        if ($barang->peminjamanDetail()->exists()) {
            return back()->with('gagal', 'Barang tidak bisa dihapus karena punya riwayat peminjaman. Nonaktifkan saja.');
        }

        if ($barang->foto) {
            Storage::disk('public')->delete($barang->foto);
        }

        $barang->delete();

        return back()->with('sukses', 'Barang berhasil dihapus.');
    }

    private function validasi(Request $request, ?int $ignoreId = null): array
    {
        return $request->validate([
            'kategori_id' => ['required', 'exists:kategori_barang,id'],
            'kode_barang' => ['required', 'string', 'max:50', 'unique:barang,kode_barang,'.$ignoreId],
            'nama_barang' => ['required', 'string', 'max:255'],
            'stok_total' => ['required', 'integer', 'min:0'],
            'kondisi' => ['required', 'in:baik,rusak_ringan,rusak_berat'],
            'deskripsi' => ['nullable', 'string'],
            'foto' => ['nullable', 'image', 'max:2048'],
            'is_active' => ['nullable', 'boolean'],
        ]);
    }
}
