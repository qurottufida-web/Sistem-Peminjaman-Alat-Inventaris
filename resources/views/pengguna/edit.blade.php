@extends('layouts.app')
@section('title', 'Edit Akun')

@section('content')
<div class="card p-4" style="max-width:560px">
    <form action="{{ route('pengguna.update', $pengguna) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label small fw-semibold text-uppercase text-muted">Nama</label>
            <input name="name" type="text" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $pengguna->name) }}" required>
            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="mb-3">
            <label class="form-label small fw-semibold text-uppercase text-muted">Email</label>
            <input name="email" type="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $pengguna->email) }}" required>
            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="mb-3">
            <label class="form-label small fw-semibold text-uppercase text-muted">Kata Sandi Baru (opsional)</label>
            <input name="password" type="text" class="form-control @error('password') is-invalid @enderror" placeholder="Kosongkan kalau tidak ingin ganti">
            @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="mb-3">
            <label class="form-label small fw-semibold text-uppercase text-muted">Peran</label>
            <select name="role" class="form-select @error('role') is-invalid @enderror" required>
                <option value="petugas" @selected($pengguna->role=='petugas')>Petugas TU</option>
                <option value="admin" @selected($pengguna->role=='admin')>Admin</option>
                <option value="peminjam" @selected($pengguna->role=='peminjam')>Peminjam</option>
            </select>
            @error('role')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="row g-3 mb-3">
            <div class="col-md-6">
                <label class="form-label small fw-semibold text-uppercase text-muted">NIS/NIP</label>
                <input name="nis_nip" type="text" class="form-control" value="{{ old('nis_nip', $pengguna->nis_nip) }}">
            </div>
            <div class="col-md-6">
                <label class="form-label small fw-semibold text-uppercase text-muted">No. HP</label>
                <input name="no_hp" type="text" class="form-control" value="{{ old('no_hp', $pengguna->no_hp) }}">
            </div>
        </div>

        <div class="form-check form-switch mb-3">
            <input class="form-check-input" type="checkbox" role="switch" name="is_active" value="1" id="is_active" {{ $pengguna->is_active ? 'checked' : '' }}>
            <label class="form-check-label" for="is_active">Akun aktif (bisa login)</label>
        </div>

        <button class="btn btn-navy">Simpan Perubahan</button>
        <a href="{{ route('pengguna.index') }}" class="btn btn-outline-secondary">Batal</a>
    </form>
</div>

<p class="text-muted small mt-3" style="max-width:560px">
    Gak ada tombol hapus akun di sini secara sengaja — matikan toggle "Akun aktif" di atas
    kalau orangnya sudah tidak perlu akses lagi, supaya riwayat peminjaman/laporan miliknya
    tetap aman tersimpan.
</p>
@endsection
