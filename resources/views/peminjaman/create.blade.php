@extends('layouts.app')
@section('title', 'Ajukan Peminjaman')

@section('content')
<div class="p-3 p-sm-4 card sfx-form-card">

    @if($peminjamanAktif)
        {{-- Aturan 1 siswa = 1 barang: form dikunci selama masih ada peminjaman aktif --}}
        <div class="mb-0 alert alert-warning">
            <div class="mb-1 fw-semibold">Kamu masih punya peminjaman aktif</div>
            <div class="mb-2 small">
                Setiap siswa hanya boleh meminjam <strong>1 barang</strong> dalam satu waktu.
                Selesaikan dulu peminjaman <strong>{{ $peminjamanAktif->kode_peminjaman }}</strong>
                (<x-status-badge :status="$peminjamanAktif->status" />) sebelum mengajukan yang baru.
            </div>
            <a href="{{ route('peminjaman.show', $peminjamanAktif) }}" class="btn btn-sm btn-navy">Lihat peminjaman saya</a>
        </div>
    @else
        <form action="{{ route('peminjaman.store') }}" method="POST">
            @csrf

            <div class="mb-3 small text-muted">
                Aturan: <strong>1 siswa meminjam 1 barang (1 unit)</strong>. Barang yang dipinjam menjadi
                tanggung jawab peminjam, termasuk kalau terjadi kerusakan.
            </div>

            <div class="mb-3">
                <label class="form-label" for="keperluan">Keperluan</label>
                <textarea id="keperluan" name="keperluan" class="form-control" rows="2" required>{{ old('keperluan') }}</textarea>
            </div>

            <div class="mb-3 row g-3">
                <div class="col-12 col-sm-6">
                    <label class="form-label" for="tgl-butuh">Tanggal Dibutuhkan</label>
                    <input id="tgl-butuh" type="date" name="tanggal_dibutuhkan" class="form-control" min="{{ now()->toDateString() }}" value="{{ old('tanggal_dibutuhkan') }}" required>
                </div>
                <div class="col-12 col-sm-6">
                    <label class="form-label" for="tgl-kembali">Rencana Tanggal Kembali</label>
                    <input id="tgl-kembali" type="date" name="tanggal_rencana_kembali" class="form-control" min="{{ now()->toDateString() }}" value="{{ old('tanggal_rencana_kembali') }}" required>
                </div>
            </div>

            <div class="mb-4">
                <label class="form-label" for="barang_id">Pilih Barang</label>
                <select id="barang_id" name="barang_id" class="form-select" required>
                    <option value="">-- Pilih satu barang --</option>
                    @foreach($barang as $b)
                        <option value="{{ $b->id }}" @selected(old('barang_id') == $b->id)>{{ $b->nama_barang }} (tersedia: {{ $b->stok_tersedia }})</option>
                    @endforeach
                </select>
                <div class="form-text">Jumlah otomatis 1 unit.</div>
            </div>

            <button class="btn btn-navy">Kirim Pengajuan</button>
        </form>
    @endif
</div>

@push('styles')
<style>.sfx-form-card { max-width: 700px; }</style>
@endpush

@push('scripts')
<script>
    // tanggal kembali tidak boleh sebelum tanggal dibutuhkan
    (function () {
        var butuh = document.getElementById('tgl-butuh');
        var kembali = document.getElementById('tgl-kembali');
        if (!butuh || !kembali) return;
        function sync() {
            if (butuh.value) {
                kembali.min = butuh.value;
                if (kembali.value && kembali.value < butuh.value) kembali.value = butuh.value;
            }
        }
        butuh.addEventListener('change', sync);
        sync();
    })();
</script>
@endpush
@endsection
