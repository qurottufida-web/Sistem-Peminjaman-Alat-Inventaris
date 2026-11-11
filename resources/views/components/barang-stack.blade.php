{{-- Ringkasan barang dalam satu peminjaman: foto bertumpuk + nama barang (bukan cuma kode) --}}
@props(['details', 'max' => 3])
@php
    $details = collect($details);
    $tampil = $details->take($max);
    $sisa = $details->count() - $tampil->count();
@endphp
<div class="sfx-stack-wrap">
    <div class="sfx-stack">
        @foreach($tampil as $d)
            <x-barang-foto :barang="$d->barang" :size="40" :radius="10" />
        @endforeach
        @if($sisa > 0)
            <span class="sfx-thumb sfx-thumb-more" style="width:40px;height:40px;border-radius:10px">+{{ $sisa }}</span>
        @endif
    </div>
    <div class="sfx-stack-text">
        @foreach($details->take(2) as $d)
            <div class="sfx-stack-name">{{ $d->barang->nama_barang }} <span class="text-muted">&times;{{ $d->jumlah }}</span></div>
        @endforeach
        @if($details->count() > 2)
            <div class="small text-muted">dan {{ $details->count() - 2 }} barang lain</div>
        @endif
    </div>
</div>
