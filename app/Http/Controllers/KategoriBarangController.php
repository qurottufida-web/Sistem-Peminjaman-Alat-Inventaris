<?php

namespace App\Http\Controllers;

use App\Models\KategoriBarang;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class KategoriBarangController extends Controller
{
    public function index(): View
    {
        $kategori = KategoriBarang::withCount('barang')->orderBy('nama_kategori')->get();

        return view('kategori.index', compact('kategori'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_kategori' => ['required', 'string', 'max:255', 'unique:kategori_barang,nama_kategori'],
        ]);

        KategoriBarang::create([
            'nama_kategori' => $validated['nama_kategori'],
            'slug' => Str::slug($validated['nama_kategori']),
        ]);

        return back()->with('sukses', 'Kategori berhasil ditambahkan.');
    }

    public function update(Request $request, KategoriBarang $kategori): RedirectResponse
    {
        $validated = $request->validate([
            'nama_kategori' => ['required', 'string', 'max:255', 'unique:kategori_barang,nama_kategori,'.$kategori->id],
        ]);

        $kategori->update([
            'nama_kategori' => $validated['nama_kategori'],
            'slug' => Str::slug($validated['nama_kategori']),
        ]);

        return back()->with('sukses', 'Kategori berhasil diperbarui.');
    }

    public function destroy(KategoriBarang $kategori): RedirectResponse
    {
        if ($kategori->barang()->exists()) {
            return back()->with('gagal', 'Kategori tidak bisa dihapus karena masih dipakai barang.');
        }

        $kategori->delete();

        return back()->with('sukses', 'Kategori berhasil dihapus.');
    }
}
