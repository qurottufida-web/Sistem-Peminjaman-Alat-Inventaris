@extends('layouts.app')
@section('title', 'Dashboard Admin')

@section('content')
<div class="mb-4 row g-3">
    <div class="col-6 col-lg-4 col-xl">
        <div class="p-3 card card-stat">
            <div class="text-muted small">Total Barang</div>
            <div class="fs-3 fw-bold">{{ $totalBarang }}</div>
        </div>
    </div>
    <div class="col-6 col-lg-4 col-xl">
        <div class="p-3 card card-stat">
            <div class="text-muted small">Peminjaman Aktif</div>
            <div class="fs-3 fw-bold">{{ $totalPeminjamanAktif }}</div>
        </div>
    </div>
    <div class="col-6 col-lg-4 col-xl">
        <div class="p-3 card card-stat">
            <div class="text-muted small">Menunggu Verifikasi</div>
            <div class="fs-3 fw-bold">{{ $menungguVerifikasi }}</div>
        </div>
    </div>
    <div class="col-6 col-lg-4 col-xl">
        <div class="p-3 card card-stat {{ $terlambat > 0 ? 'sfx-stat-telat' : '' }}">
            <div class="text-muted small">Terlambat</div>
            <div class="fs-3 fw-bold">{{ $terlambat }}</div>
        </div>
    </div>
    <div class="col-6 col-lg-4 col-xl">
        <div class="p-3 card card-stat">
            <div class="text-muted small">Laporan Kerusakan Baru</div>
            <div class="fs-3 fw-bold">{{ $laporanMenunggu }}</div>
        </div>
    </div>
</div>

@include('dashboard._terlambat-staf')

<div class="card">
    <div class="bg-white card-header fw-semibold">Peminjaman Terbaru</div>
    <div class="table-responsive">
        <table class="table mb-0 align-middle sfx-rows sfx-table-cards">
            <thead>
                <tr><th>Barang</th><th>Kode</th><th>Peminjam</th><th>Tanggal Butuh</th><th>Status</th></tr>
            </thead>
            <tbody>
                @forelse($peminjamanTerbaru as $p)
                <tr>
                    <td class="cell-main"><x-barang-stack :details="$p->detail" /></td>
                    <td data-label="Kode" class="fw-semibold"><a href="{{ route('peminjaman.show', $p) }}" class="text-decoration-none">{{ $p->kode_peminjaman }}</a></td>
                    <td data-label="Peminjam">{{ $p->peminjam->name }}</td>
                    <td data-label="Tanggal Butuh">{{ $p->tanggal_dibutuhkan->format('d M Y') }}</td>
                    <td data-label="Status"><x-status-badge :status="$p->status" /></td>
                </tr>
                @empty
                <tr><td colspan="5" class="py-5 text-center text-muted">Belum ada data.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
