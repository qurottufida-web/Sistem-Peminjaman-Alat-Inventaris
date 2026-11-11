@extends('layouts.app')
@section('title', 'Laporan Kerusakan')

@section('content')
<form class="flex-wrap gap-2 mb-3 d-flex" method="GET">
    <select name="status" class="form-select form-select-sm sfx-filter" onchange="this.form.submit()">
        <option value="">Semua Status</option>
        <option value="menunggu" @selected(request('status')=='menunggu')>Menunggu</option>
        <option value="selesai" @selected(request('status')=='selesai')>Selesai</option>
    </select>
    <select name="kondisi" class="form-select form-select-sm sfx-filter" onchange="this.form.submit()">
        <option value="">Semua Kondisi</option>
        <option value="rusak_ringan" @selected(request('kondisi')=='rusak_ringan')>Rusak ringan</option>
        <option value="rusak_berat" @selected(request('kondisi')=='rusak_berat')>Rusak berat</option>
    </select>
</form>

<div class="card">
    <div class="table-responsive">
        <table class="table mb-0 align-middle sfx-rows sfx-table-cards">
            <thead>
                <tr><th>Tanggal Lapor</th><th>Kode Peminjaman</th><th>Barang</th><th>Kondisi</th><th>Pelapor</th><th>Status</th><th></th></tr>
            </thead>
            <tbody>
                @forelse($laporan as $lap)
                <tr>
                    <td data-label="Tanggal Lapor">{{ ($lap->tanggal_lapor ?? $lap->created_at)->format('d M Y H:i') }} <span class="text-muted small">WIB</span></td>
                    <td data-label="Kode" class="fw-semibold">{{ $lap->peminjaman->kode_peminjaman }}</td>
                    <td data-label="Barang">{{ $lap->barang->nama_barang }}</td>
                    <td data-label="Kondisi">
                        @if($lap->kondisi)
                            <span class="kondisi-pill kondisi-{{ $lap->kondisi }}">{{ ucfirst(str_replace('_',' ',$lap->kondisi)) }}</span>
                        @else
                            <span class="text-muted small">-</span>
                        @endif
                    </td>
                    <td data-label="Pelapor">
                        {{ $lap->pelapor->name }}
                        <div class="text-muted small">{{ $lap->sumber === 'pengecekan' ? 'Temuan saat pengecekan' : 'Laporan peminjam' }}</div>
                    </td>
                    <td data-label="Status"><span class="badge {{ $lap->status === 'selesai' ? 'bg-secondary' : 'bg-warning text-dark' }}">{{ ucfirst($lap->status) }}</span></td>
                    <td class="cell-actions text-end"><a href="{{ route('peminjaman.show', $lap->peminjaman) }}" class="btn btn-sm btn-outline-secondary text-nowrap">Tindak Lanjut</a></td>
                </tr>
                @empty
                <tr><td colspan="7" class="py-4 text-center text-muted">Belum ada laporan kerusakan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="bg-white card-footer">{{ $laporan->links() }}</div>
</div>

@push('styles')
<style>
    .sfx-filter { width: 200px; }
    @media (max-width: 575.98px) { .sfx-filter { width: 100%; flex: 1 1 100%; } }
</style>
@endpush
@endsection
