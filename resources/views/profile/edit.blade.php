@extends('layouts.app')
@section('title', 'Profil Saya')

@section('content')

<div class="row g-4">
    <div class="col-lg-7">
        <div class="card p-4 mb-4">
            <h6 class="fw-semibold mb-1">Informasi Profil</h6>
            <p class="text-muted small mb-3">Perbarui nama dan alamat email akun kamu.</p>

            <form method="POST" action="{{ route('profile.update') }}">
                @csrf
                @method('patch')

                <div class="mb-3">
                    <label for="name" class="form-label small fw-semibold text-uppercase text-muted">Nama</label>
                    <input id="name" name="name" type="text" class="form-control @error('name') is-invalid @enderror"
                           value="{{ old('name', $user->name) }}" required autofocus>
                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label small fw-semibold text-uppercase text-muted">Email</label>
                    <input id="email" name="email" type="email" class="form-control @error('email') is-invalid @enderror"
                           value="{{ old('email', $user->email) }}" required>
                    @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror

                    @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                        <div class="small text-muted mt-2">
                            Email kamu belum diverifikasi.
                            <form id="send-verification" method="POST" action="{{ route('verification.send') }}" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-link btn-sm p-0 align-baseline">Kirim ulang link verifikasi.</button>
                            </form>
                            @if (session('status') === 'verification-link-sent')
                                <div class="text-success mt-1">Link verifikasi baru sudah dikirim ke email kamu.</div>
                            @endif
                        </div>
                    @endif
                </div>

                <button class="btn btn-navy">Simpan Perubahan</button>
                @if (session('status') === 'profile-updated')
                    <span class="text-success small ms-2">Tersimpan.</span>
                @endif
            </form>
        </div>

        <div class="card p-4 mb-4">
            <h6 class="fw-semibold mb-1">Ubah Kata Sandi</h6>
            <p class="text-muted small mb-3">Gunakan kata sandi yang panjang & acak supaya akun tetap aman.</p>

            <form method="POST" action="{{ route('password.update') }}">
                @csrf
                @method('put')

                <div class="mb-3">
                    <label class="form-label small fw-semibold text-uppercase text-muted">Kata Sandi Saat Ini</label>
                    <input name="current_password" type="password" class="form-control @error('current_password', 'updatePassword') is-invalid @enderror" autocomplete="current-password">
                    @error('current_password', 'updatePassword')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-semibold text-uppercase text-muted">Kata Sandi Baru</label>
                    <input name="password" type="password" class="form-control @error('password', 'updatePassword') is-invalid @enderror" autocomplete="new-password">
                    @error('password', 'updatePassword')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-semibold text-uppercase text-muted">Konfirmasi Kata Sandi Baru</label>
                    <input name="password_confirmation" type="password" class="form-control" autocomplete="new-password">
                </div>

                <button class="btn btn-navy">Simpan Kata Sandi</button>
                @if (session('status') === 'password-updated')
                    <span class="text-success small ms-2">Tersimpan.</span>
                @endif
            </form>
        </div>

        <div class="card p-4 border-danger-subtle">
            <h6 class="fw-semibold mb-1 text-danger">Hapus Akun</h6>
            <p class="text-muted small mb-3">Setelah akun dihapus, seluruh data terkait akan hilang permanen. Tindakan ini tidak bisa dibatalkan.</p>

            <button type="button" class="btn btn-outline-danger" data-bs-toggle="modal" data-bs-target="#sfxDeleteModal">
                Hapus Akun
            </button>
        </div>
    </div>
</div>

{{-- Modal konfirmasi hapus akun (pakai modal Bootstrap bawaan, gak butuh Alpine.js) --}}
<div class="modal fade" id="sfxDeleteModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" action="{{ route('profile.destroy') }}">
                @csrf
                @method('delete')
                <div class="modal-header">
                    <h5 class="modal-title">Konfirmasi Hapus Akun</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p class="small text-muted">Masukkan kata sandi kamu untuk memastikan permintaan ini benar dari kamu.</p>
                    <input name="password" type="password" class="form-control @error('password', 'userDeletion') is-invalid @enderror" placeholder="Kata sandi">
                    @error('password', 'userDeletion')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-outline-danger">Hapus Akun Saya</button>
                </div>
            </form>
        </div>
    </div>
</div>

@if ($errors->userDeletion->isNotEmpty())
<script>
    document.addEventListener('DOMContentLoaded', function () {
        new bootstrap.Modal(document.getElementById('sfxDeleteModal')).show();
    });
</script>
@endif
@endsection
