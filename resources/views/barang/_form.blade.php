@php $b = $barang ?? null; @endphp

<div class="mb-3">
    <label class="form-label">Kategori</label>
    <select name="kategori_id" class="form-select" required>
        <option value="">-- Pilih kategori --</option>
        @foreach($kategori as $k)
            <option value="{{ $k->id }}" @selected(old('kategori_id', $b->kategori_id ?? '') == $k->id)>{{ $k->nama_kategori }}</option>
        @endforeach
    </select>
</div>

<div class="mb-3">
    <label class="form-label">Kode Barang</label>
    <input type="text" name="kode_barang" class="form-control" value="{{ old('kode_barang', $b->kode_barang ?? '') }}" placeholder="contoh: HDMI-002" required>
</div>

<div class="mb-3">
    <label class="form-label">Nama Barang</label>
    <input type="text" name="nama_barang" class="form-control" value="{{ old('nama_barang', $b->nama_barang ?? '') }}" required>
</div>

<div class="mb-3">
    <label class="form-label">Stok Total</label>
    <input type="number" min="0" name="stok_total" class="form-control" value="{{ old('stok_total', $b->stok_total ?? 0) }}" required>
</div>

<div class="mb-3">
    <label class="form-label">Kondisi</label>
    <select name="kondisi" class="form-select" required>
        @foreach(['baik' => 'Baik', 'rusak_ringan' => 'Rusak Ringan', 'rusak_berat' => 'Rusak Berat'] as $val => $label)
            <option value="{{ $val }}" @selected(old('kondisi', $b->kondisi ?? 'baik') == $val)>{{ $label }}</option>
        @endforeach
    </select>
</div>

<div class="mb-3">
    <label class="form-label">Deskripsi (opsional)</label>
    <textarea name="deskripsi" class="form-control" rows="2">{{ old('deskripsi', $b->deskripsi ?? '') }}</textarea>
</div>

<div class="mb-3">
    <label class="form-label">Foto (opsional)</label>
    <input type="file" name="foto" class="form-control" accept="image/*">
    @if($b?->foto)
        <div class="form-text">Foto saat ini akan diganti kalau upload baru.</div>
    @endif
</div>

@if($b)
<div class="form-check form-switch mb-3">
    <input type="hidden" name="is_active" value="0">
    <input class="form-check-input" type="checkbox" name="is_active" value="1" id="isActive" @checked(old('is_active', $b->is_active))>
    <label class="form-check-label" for="isActive">Barang aktif (bisa dipinjam)</label>
</div>
@endif
