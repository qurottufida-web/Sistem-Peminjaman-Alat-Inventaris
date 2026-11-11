@extends('layouts.app')
@section('title', 'Dashboard Petugas TU')

@section('content')
<div class="mb-4 row g-3">
    <div class="col-6 col-lg-4 col-xl">
        <div class="p-3 card card-stat">
            <div class="text-muted small">Menunggu Verifikasi</div>
            <div class="fs-3 fw-bold">{{ $menungguVerifikasi }}</div>
        </div>
    </div>
    <div class="col-6 col-lg-4 col-xl">
        <div class="p-3 card card-stat">
            <div class="text-muted small">Siap Diambil</div>
            <div class="fs-3 fw-bold">{{ $siapDiambil }}</div>
        </div>
    </div>
    <div class="col-6 col-lg-4 col-xl">
        <div class="p-3 card card-stat">
            <div class="text-muted small">Sedang Dipinjam</div>
            <div class="fs-3 fw-bold">{{ $sedangDipinjam }}</div>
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
    <div class="bg-white card-header fw-semibold">Antrian Perlu Diverifikasi</div>
    <div class="table-responsive">
        <table class="table mb-0 align-middle sfx-rows sfx-table-cards">
            <thead>
                <tr><th>Barang</th><th>Kode</th><th>Peminjam</th><th>Tanggal Butuh</th><th>Keperluan</th><th></th></tr>
            </thead>
            <tbody>
                @forelse($antrianVerifikasi as $p)
                <tr>
                    <td class="cell-main"><x-barang-stack :details="$p->detail" /></td>
                    <td data-label="Kode" class="fw-semibold">{{ $p->kode_peminjaman }}</td>
                    <td data-label="Peminjam">{{ $p->peminjam->name }}</td>
                    <td data-label="Tanggal Butuh">{{ $p->tanggal_dibutuhkan->format('d M Y') }}</td>
                    <td data-label="Keperluan">{{ \Illuminate\Support\Str::limit($p->keperluan, 40) }}</td>
                    <td class="cell-actions text-end"><a href="{{ route('peminjaman.show', $p) }}" class="btn btn-sm btn-navy">Proses</a></td>
                </tr>
                @empty
                <tr><td colspan="6" class="py-5 text-center text-muted">Tidak ada antrian, semua sudah diproses.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
