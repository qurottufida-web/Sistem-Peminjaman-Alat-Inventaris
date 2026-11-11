{{-- Daftar peminjaman terlambat untuk Petugas TU / Admin (muncul hanya kalau ada) --}}
@if($peminjamanTerlambat->isNotEmpty())
<div class="mb-4 card sfx-card-telat">
    <div class="gap-2 card-header sfx-telat-head d-flex align-items-center fw-semibold">
        <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.8" class="flex-shrink-0"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v4m0 4h.01M10.3 3.9L2.4 18a2 2 0 001.7 3h15.8a2 2 0 001.7-3L13.7 3.9a2 2 0 00-3.4 0z"/></svg>
        <span>Peminjaman Terlambat</span>
        <span class="ms-auto badge sfx-telat-count">{{ $terlambat }}</span>
    </div>
    <div class="table-responsive">
        <table class="table mb-0 align-middle sfx-rows sfx-table-cards">
            <thead>
                <tr><th>Barang</th><th>Kode</th><th>Peminjam</th><th>Batas Kembali</th><th>Keterlambatan</th><th></th></tr>
            </thead>
            <tbody>
                @foreach($peminjamanTerlambat as $p)
                <tr>
                    <td class="cell-main"><x-barang-stack :details="$p->detail" /></td>
                    <td data-label="Kode" class="fw-semibold">{{ $p->kode_peminjaman }}</td>
                    <td data-label="Peminjam">{{ $p->peminjam->name }}</td>
                    <td data-label="Batas Kembali">{{ $p->tanggal_rencana_kembali->format('d M Y') }}</td>
                    <td data-label="Keterlambatan"><x-terlambat-badge :peminjaman="$p" /></td>
                    <td class="cell-actions text-end"><a href="{{ route('peminjaman.show', $p) }}" class="btn btn-sm btn-outline-danger">Detail</a></td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endif
