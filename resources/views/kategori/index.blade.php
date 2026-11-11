@extends('layouts.app')
@section('title', 'Kategori Barang')

@section('content')
<div class="row g-4">
    <div class="col-lg-5">
        <div class="p-3 card">
            <h6 class="mb-3">Tambah Kategori</h6>
            <form action="{{ route('kategori.store') }}" method="POST" class="flex-wrap gap-2 d-flex">
                @csrf
                <input type="text" name="nama_kategori" class="form-control flex-grow-1" style="min-width:0" placeholder="Nama kategori" required>
                <button class="btn btn-navy">Tambah</button>
            </form>
        </div>
    </div>
    <div class="col-lg-7">
        <div class="card">
            <div class="table-responsive">
            <table class="table mb-0 align-middle sfx-table-cards">
                <thead><tr><th>Nama Kategori</th><th>Jumlah Barang</th><th></th></tr></thead>
                <tbody>
                    @forelse($kategori as $k)
                    <tr>
                        <td class="cell-main fw-semibold">{{ $k->nama_kategori }}</td>
                        <td data-label="Jumlah Barang">{{ $k->barang_count }}</td>
                        <td class="cell-actions text-end">
                            <form action="{{ route('kategori.destroy', $k) }}" method="POST" onsubmit="return confirm('Hapus kategori ini?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="3" class="py-4 text-center text-muted">Belum ada kategori.</td></tr>
                    @endforelse
                </tbody>
            </table>
            </div>
        </div>
    </div>
</div>
@endsection
