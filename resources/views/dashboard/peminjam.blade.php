@extends('layouts.app')
@section('title', 'Dashboard Saya')

@section('content')
<div class="flex-wrap gap-2 mb-3 d-flex justify-content-between align-items-center">
    <h6 class="mb-0 text-muted">Ringkasan peminjaman kamu</h6>
    @if($peminjamanAktif->isEmpty() && $peminjamanTerlambat->isEmpty())
        <a href="{{ route('peminjaman.create') }}" class="btn btn-gold btn-sm">+ Ajukan Peminjaman</a>
    @endif
</div>

{{-- ===== TERLAMBAT: muncul paling atas & mencolok, hanya kalau ada ===== --}}
@if($peminjamanTerlambat->isNotEmpty())
<div class="mb-4 card sfx-card-telat">
    <div class="gap-2 card-header sfx-telat-head d-flex align-items-center fw-semibold">
        <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.8" class="flex-shrink-0"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v4m0 4h.01M10.3 3.9L2.4 18a2 2 0 001.7 3h15.8a2 2 0 001.7-3L13.7 3.9a2 2 0 00-3.4 0z"/></svg>
        <span>Peminjaman Terlambat</span>
        <span class="ms-auto badge sfx-telat-count">{{ $peminjamanTerlambat->count() }}</span>
    </div>
    <div class="px-3 pt-2 pb-1 small text-danger">Barang di bawah ini sudah lewat batas pengembalian. Segera kembalikan ke ruang TU ya.</div>
    <div class="table-responsive">
        <table class="table mb-0 align-middle sfx-rows sfx-table-cards">
            <thead>
                <tr><th>Barang</th><th>Kode</th><th>Batas Kembali</th><th>Keterlambatan</th><th></th></tr>
            </thead>
            <tbody>
                @foreach($peminjamanTerlambat as $p)
                <tr>
                    <td class="cell-main"><x-barang-stack :details="$p->detail" /></td>
                    <td data-label="Kode" class="fw-semibold">{{ $p->kode_peminjaman }}</td>
                    <td data-label="Batas Kembali">{{ $p->tanggal_rencana_kembali->format('d M Y') }}</td>
                    <td data-label="Keterlambatan"><x-terlambat-badge :peminjaman="$p" /></td>
                    <td class="cell-actions text-end"><a href="{{ route('peminjaman.show', $p) }}" class="btn btn-sm btn-danger">Kembalikan</a></td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endif

<div class="mb-4 card">
    <div class="bg-white card-header fw-semibold">Peminjaman Aktif</div>
    <div class="table-responsive">
        <table class="table mb-0 align-middle sfx-rows sfx-table-cards">
            <thead>
                <tr><th>Barang</th><th>Kode</th><th>Tanggal Butuh</th><th>Status</th><th></th></tr>
            </thead>
            <tbody>
                @forelse($peminjamanAktif as $p)
                <tr>
                    <td class="cell-main"><x-barang-stack :details="$p->detail" /></td>
                    <td data-label="Kode" class="fw-semibold">{{ $p->kode_peminjaman }}</td>
                    <td data-label="Tanggal Butuh">{{ $p->tanggal_dibutuhkan->format('d M Y') }}</td>
                    <td data-label="Status"><x-status-badge :status="$p->status" /></td>
                    <td class="cell-actions text-end"><a href="{{ route('peminjaman.show', $p) }}" class="btn btn-sm btn-outline-secondary">Detail</a></td>
                </tr>
                @empty
                <tr><td colspan="5" class="py-5 text-center text-muted">Belum ada peminjaman aktif.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="card">
    <div class="bg-white card-header fw-semibold">Riwayat Terakhir</div>
    <div class="table-responsive">
        <table class="table mb-0 align-middle sfx-rows sfx-table-cards">
            <thead>
                <tr><th>Barang</th><th>Kode</th><th>Tanggal Butuh</th><th>Status</th></tr>
            </thead>
            <tbody>
                @forelse($riwayat as $p)
                <tr>
                    <td class="cell-main"><x-barang-stack :details="$p->detail" /></td>
                    <td data-label="Kode" class="fw-semibold">{{ $p->kode_peminjaman }}</td>
                    <td data-label="Tanggal Butuh">{{ $p->tanggal_dibutuhkan->format('d M Y') }}</td>
                    <td data-label="Status"><x-status-badge :status="$p->status" /></td>
                </tr>
                @empty
                <tr><td colspan="4" class="py-5 text-center text-muted">Belum ada riwayat.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
