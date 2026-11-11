@extends('layouts.app')
@section('title', 'Tambah Akun')

@section('content')
<div class="card p-4" style="max-width:560px">
    <form action="{{ route('pengguna.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label class="form-label small fw-semibold text-uppercase text-muted">Nama</label>
            <input name="name" type="text" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" required>
            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="mb-3">
            <label class="form-label small fw-semibold text-uppercase text-muted">Email</label>
            <input name="email" type="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" required>
            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="mb-3">
            <label class="form-label small fw-semibold text-uppercase text-muted">Kata Sandi Awal</label>
            <input name="password" type="text" class="form-control @error('password') is-invalid @enderror" placeholder="Minimal 8 karakter" required>
            @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
            <div class="form-text">Ditampilkan sebagai teks biar gampang dicatat/diberikan ke orangnya. Sarankan dia ganti sendiri lewat halaman Profil setelah login pertama.</div>
        </div>

        <div class="mb-3">
            <label class="form-label small fw-semibold text-uppercase text-muted">Peran</label>
            <select name="role" class="form-select @error('role') is-invalid @enderror" required>
                <option value="">-- Pilih peran --</option>
                <option value="petugas" @selected(old('role')=='petugas')>Petugas TU</option>
                <option value="admin" @selected(old('role')=='admin')>Admin</option>
                <option value="peminjam" @selected(old('role')=='peminjam')>Peminjam</option>
            </select>
            @error('role')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="row g-3 mb-3">
            <div class="col-md-6">
                <label class="form-label small fw-semibold text-uppercase text-muted">NIS/NIP (opsional)</label>
                <input name="nis_nip" type="text" class="form-control" value="{{ old('nis_nip') }}">
            </div>
            <div class="col-md-6">
                <label class="form-label small fw-semibold text-uppercase text-muted">No. HP (opsional)</label>
                <input name="no_hp" type="text" class="form-control" value="{{ old('no_hp') }}">
            </div>
        </div>

        <button class="btn btn-navy">Simpan Akun</button>
        <a href="{{ route('pengguna.index') }}" class="btn btn-outline-secondary">Batal</a>
    </form>
</div>
@endsection
