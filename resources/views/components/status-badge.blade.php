@props(['status'])
@php
    $label = match($status) {
        'diajukan' => 'Diajukan',
        'ditolak' => 'Ditolak',
        'disetujui' => 'Disetujui',
        'siap_diambil' => 'Siap Diambil',
        'dipinjam' => 'Dipinjam',
        'dikembalikan' => 'Dikembalikan',
        'selesai' => 'Selesai',
        default => ucfirst($status),
    };
@endphp
<span class="status-pill status-{{ $status }}">{{ $label }}</span>
