@extends('layouts.app')
@section('title', 'Data Barang')

@section('content')
<div class="flex-wrap gap-2 mb-3 d-flex justify-content-between align-items-center">
    <form class="gap-2 d-flex" method="GET">
        <input type="text" name="q" value="{{ request('q') }}" class="form-control form-control-sm" placeholder="Cari barang..." style="width:220px;max-width:55vw">
        <button class="btn btn-sm btn-outline-secondary">Cari</button>
    </form>
    <a href="{{ route('barang.create') }}" class="btn btn-gold btn-sm">+ Tambah Barang</a>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table mb-0 align-middle sfx-rows sfx-table-cards">
            <thead>
                <tr><th style="width:72px">Foto</th><th>Kode</th><th>Nama</th><th>Kategori</th><th>Stok</th><th>Kondisi</th><th>Status</th><th></th></tr>
            </thead>
            <tbody>
                @forelse($barang as $b)
                <tr>
                    <td class="cell-main"><x-barang-foto :barang="$b" :size="52" :radius="12" :zoom="true" /></td>
                    <td data-label="Kode" class="fw-semibold">{{ $b->kode_barang }}</td>
                    <td data-label="Nama">{{ $b->nama_barang }}</td>
                    <td data-label="Kategori">{{ $b->kategori->nama_kategori }}</td>
                    <td data-label="Stok">{{ $b->stok_tersedia }} / {{ $b->stok_total }}</td>
                    <td data-label="Kondisi"><span class="kondisi-pill kondisi-{{ $b->kondisi }}">{{ ucfirst(str_replace('_', ' ', $b->kondisi)) }}</span></td>
                    <td data-label="Status">{!! $b->is_active ? '<span class="badge bg-success">Aktif</span>' : '<span class="badge bg-secondary">Nonaktif</span>' !!}</td>
                    <td class="text-nowrap cell-actions text-end">
                        <a href="{{ route('barang.edit', $b) }}" class="btn btn-sm btn-outline-secondary">Edit</a>
                        <form action="{{ route('barang.destroy', $b) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus barang ini?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="8" class="py-5 text-center text-muted">Belum ada barang.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="bg-white card-footer">{{ $barang->links() }}</div>
</div>
@endsection
