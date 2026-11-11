{{-- Pill merah "Terlambat N hari", tampil hanya kalau peminjamannya memang terlambat --}}
@props(['peminjaman'])
@if($peminjaman->isTerlambat())
    <span class="status-pill status-terlambat" title="Batas kembali {{ $peminjaman->tanggal_rencana_kembali->format('d M Y') }}">
        Terlambat {{ $peminjaman->hariTerlambat() }} hari
    </span>
@endif
