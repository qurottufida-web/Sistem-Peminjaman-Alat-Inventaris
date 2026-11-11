@extends('layouts.app')
@section('title', 'Notifikasi')

@section('content')
<div class="card">
    <div class="list-group list-group-flush">
        @forelse($notifikasi as $n)
            <div class="list-group-item d-flex justify-content-between align-items-start gap-3 py-3">
                <a href="{{ $n->link ?? '#' }}" class="text-decoration-none text-dark flex-grow-1">
                    <div class="fw-semibold small">{{ $n->judul }}</div>
                    <div class="small text-muted">{{ $n->pesan }}</div>
                    <div class="small text-muted mt-1" style="font-size:.72rem">{{ $n->created_at->diffForHumans() }}</div>
                </a>
                <form action="{{ route('notifikasi.destroy', $n) }}" method="POST" onsubmit="return confirm('Hapus notifikasi ini?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-outline-secondary">Hapus</button>
                </form>
            </div>
        @empty
            <div class="text-center text-muted py-5">Belum ada notifikasi.</div>
        @endforelse
    </div>
    <div class="card-footer bg-white">{{ $notifikasi->links() }}</div>
</div>
@endsection
