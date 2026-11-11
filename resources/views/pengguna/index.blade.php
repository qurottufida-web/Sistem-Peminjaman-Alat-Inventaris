@extends('layouts.app')
@section('title', 'Kelola Pengguna')

@section('content')
<div class="flex-wrap gap-2 mb-3 d-flex justify-content-between align-items-center">
    <form class="flex-wrap gap-2 d-flex" method="GET">
        <input type="text" name="q" value="{{ request('q') }}" class="form-control form-control-sm" placeholder="Cari nama/email..." style="width:220px;max-width:100%">
        <select name="role" class="form-select form-select-sm" style="width:160px;max-width:100%" onchange="this.form.submit()">
            <option value="">Semua Peran</option>
            <option value="admin" @selected(request('role')=='admin')>Admin</option>
            <option value="petugas" @selected(request('role')=='petugas')>Petugas TU</option>
            <option value="peminjam" @selected(request('role')=='peminjam')>Peminjam</option>
        </select>
        <button class="btn btn-sm btn-outline-secondary">Cari</button>
    </form>
    <a href="{{ route('pengguna.create') }}" class="btn btn-gold btn-sm">+ Tambah Akun</a>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table mb-0 align-middle sfx-rows sfx-table-cards">
            <thead><tr><th>Nama</th><th>Email</th><th>Peran</th><th>Status</th><th></th></tr></thead>
            <tbody>
                @forelse($pengguna as $p)
                <tr>
                    <td class="cell-main fw-semibold">{{ $p->name }}</td>
                    <td data-label="Email" class="text-break">{{ $p->email }}</td>
                    <td data-label="Peran"><span class="badge bg-secondary">{{ ucfirst($p->role) }}</span></td>
                    <td data-label="Status">
                        @if($p->is_active)
                            <span class="badge bg-success">Aktif</span>
                        @else
                            <span class="badge bg-secondary">Nonaktif</span>
                        @endif
                    </td>
                    <td class="cell-actions text-end"><a href="{{ route('pengguna.edit', $p) }}" class="btn btn-sm btn-outline-secondary">Edit</a></td>
                </tr>
                @empty
                <tr><td colspan="5" class="py-4 text-center text-muted">Belum ada akun.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="bg-white card-footer">{{ $pengguna->links() }}</div>
</div>

<p class="mt-2 text-muted small">
    Catatan: halaman ini sengaja tidak punya tombol hapus akun. Kalau ada akun yang sudah
    tidak dipakai, nonaktifkan saja lewat tombol Edit (toggle "Aktif") — akunnya tetap
    tersimpan supaya riwayat peminjaman/laporan yang terkait tidak ikut hilang.
</p>
@endsection
