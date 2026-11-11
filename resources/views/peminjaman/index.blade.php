@extends('layouts.app')
@section('title', 'Daftar Peminjaman')

@section('content')
<div class="flex-wrap gap-2 mb-3 d-flex justify-content-between align-items-center">
    <form class="gap-2 d-flex" method="GET">
        <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
            <option value="">Semua Status</option>
            @foreach(['diajukan','disetujui','siap_diambil','dipinjam','dikembalikan','selesai','ditolak'] as $s)
                <option value="{{ $s }}" @selected(request('status') == $s)>{{ ucfirst(str_replace('_',' ',$s)) }}</option>
            @endforeach
            <option value="terlambat" @selected(request('status') == 'terlambat')>Terlambat</option>
        </select>
    </form>
    @if(auth()->user()->isPeminjam())
        <a href="{{ route('peminjaman.create') }}" class="btn btn-gold btn-sm">+ Ajukan Peminjaman</a>
    @endif
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table mb-0 align-middle sfx-rows sfx-table-cards">
            <thead>
                <tr>
                    <th>Barang</th>
                    <th>Kode</th>
                    @unless(auth()->user()->isPeminjam()) <th>Peminjam</th> @endunless
                    <th>Tanggal Butuh</th><th>Status</th><th></th>
                </tr>
            </thead>
            <tbody>
                @forelse($peminjaman as $p)
                <tr>
                    <td class="cell-main"><x-barang-stack :details="$p->detail" /></td>
                    <td data-label="Kode" class="fw-semibold">{{ $p->kode_peminjaman }}</td>
                    @unless(auth()->user()->isPeminjam()) <td data-label="Peminjam">{{ $p->peminjam->name }}</td> @endunless
                    <td data-label="Tanggal Butuh">{{ $p->tanggal_dibutuhkan->format('d M Y') }}</td>
                    <td data-label="Status">
                        <div class="flex-wrap gap-1 d-inline-flex justify-content-end">
                            <x-status-badge :status="$p->status" />
                            <x-terlambat-badge :peminjaman="$p" />
                        </div>
                    </td>
                    <td class="cell-actions text-end"><a href="{{ route('peminjaman.show', $p) }}" class="btn btn-sm btn-outline-secondary">Detail</a></td>
                </tr>
                @empty
                <tr><td colspan="6" class="py-5 text-center text-muted">Belum ada data.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="bg-white card-footer">{{ $peminjaman->links() }}</div>
</div>
@endsection
