{{--
    Komponen foto barang (VIEW ONLY, backend tidak diubah).
    Urutan sumber foto:
      1. foto yang diupload lewat form Data Barang (kolom "foto" di DB)
      2. foto bawaan di public/asset/images (dicocokkan lewat nama/kode barang)
      3. placeholder ikon kalau dua-duanya tidak ada
    Kalau file upload gagal dimuat (mis. storage:link belum jalan), otomatis
    jatuh ke foto bawaan, lalu ke placeholder.
--}}
@props(['barang', 'size' => 48, 'radius' => 12, 'zoom' => false])
@php
    // urutan penting: yang lebih spesifik ditaruh dulu
    $fotoBawaan = [
        'flash'     => 'flashdisk.jpg',
        'fld'       => 'flashdisk.jpg',
        'laptop'    => 'laptop.jpg',
        'lpt'       => 'laptop.jpg',
        'proyektor' => 'lcdproyektor.jpg',
        'lcd'       => 'lcdproyektor.jpg',
        'mouse'     => 'mouse.jpg',
        'mse'       => 'mouse.jpg',
        'hdmi'      => 'kabel.jpg',
        'kabel'     => 'kabel.jpg',
        'headphone' => 'headphone.jpg',
        'hpn'       => 'headphone.jpg',
        'clip'      => 'clip.on.jpg',
        'mic'       => 'MIC.jpg',
    ];

    $fallbackUrl = null;
    if ($barang) {
        $haystack = strtolower(($barang->nama_barang ?? '').' '.($barang->kode_barang ?? ''));
        foreach ($fotoBawaan as $kata => $file) {
            if (str_contains($haystack, $kata) && file_exists(public_path('asset/images/'.$file))) {
                $fallbackUrl = asset('asset/images/'.$file);
                break;
            }
        }
    }

    $primaryUrl = ($barang && $barang->foto) ? \Illuminate\Support\Facades\Storage::url($barang->foto) : $fallbackUrl;
    $nama = $barang->nama_barang ?? 'Barang';
@endphp
<span {{ $attributes->class(['sfx-thumb']) }} style="width:{{ $size }}px;height:{{ $size }}px;border-radius:{{ $radius }}px;">
    @if($primaryUrl)
        <img src="{{ $primaryUrl }}" alt="{{ $nama }}" loading="lazy"
             @if($fallbackUrl && $fallbackUrl !== $primaryUrl) data-fallback="{{ $fallbackUrl }}" @endif
             @if($zoom) data-zoom="1" @endif
             onerror="sfxImgFail(this)">
    @else
        <svg class="sfx-thumb-ph" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M21 7.5l-9-4.5-9 4.5m18 0l-9 4.5m9-4.5v9l-9 4.5m0-9L3 7.5m9 4.5v9M3 7.5v9l9 4.5"/></svg>
    @endif
</span>
