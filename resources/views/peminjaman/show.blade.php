@extends('layouts.app')
@section('title', 'Detail Peminjaman')

@section('content')
@php
    $user = auth()->user();

    // ====== TAMBAHAN v6: timeline status berjalan ======
    $timelineSteps = [
        'diajukan'      => 'Diajukan',
        'disetujui'     => 'Disetujui',
        'siap_diambil'  => 'Siap Diambil',
        'dipinjam'      => 'Dipinjam',
        'dikembalikan'  => 'Dikembalikan',
        'selesai'       => 'Selesai',
    ];
    $currentIndex = array_search($peminjaman->status, array_keys($timelineSteps));

    // waktu tiap tahap (WIB), supaya timeline menampilkan jam yang sebenarnya
    $timelineTimes = [
        'diajukan'     => $peminjaman->created_at,
        'disetujui'    => $peminjaman->disetujui_at,
        'siap_diambil' => $peminjaman->siap_diambil_at,
        'dipinjam'     => $peminjaman->waktu_pengambilan,
        'dikembalikan' => $peminjaman->waktu_pengembalian,
        'selesai'      => $peminjaman->selesai_at ?? ($peminjaman->status === 'selesai' ? $peminjaman->updated_at : null),
    ];

    // ====== TAMBAHAN v6: tandai kalau barang sudah lewat tanggal rencana kembali ======
    $sfxTerlambat = $peminjaman->isTerlambat();
@endphp

<div class="p-3 mb-4 card p-sm-4">
    <div class="flex-wrap gap-2 d-flex justify-content-between align-items-start">
        <div>
            <h5 class="mb-1">{{ $peminjaman->kode_peminjaman }}</h5>
            <div class="text-muted small">Diajukan oleh {{ $peminjaman->peminjam->name }} &bull; {{ $peminjaman->created_at->format('d M Y H:i') }} WIB</div>
        </div>
        <div class="gap-2 d-flex align-items-center">
            @if($sfxTerlambat)
                <span class="badge" style="background:#9B2C2C">Terlambat {{ $peminjaman->hariTerlambat() }} hari</span>
            @endif
            <x-status-badge :status="$peminjaman->status" />
        </div>
    </div>

    @if($peminjaman->status === 'ditolak')
        <div class="mt-3 mb-0 alert alert-danger">
            Pengajuan ini <strong>ditolak</strong>.
            @if($peminjaman->catatan_petugas) Alasan: {{ $peminjaman->catatan_petugas }} @endif
        </div>
    @else
        {{-- ====== TAMBAHAN v6/v7: timeline status, biar peminjam kelihatan lagi di tahap mana ====== --}}
        <div class="sfx-timeline" role="list" aria-label="Tahapan peminjaman">
            @foreach($timelineSteps as $key => $label)
                @php
                    $sfxDone = $currentIndex !== false && $loop->index <= $currentIndex;
                    $sfxNow  = $currentIndex !== false && $loop->index === $currentIndex && $peminjaman->status !== 'selesai';
                    $sfxNext = $currentIndex !== false && ($loop->index + 1) <= $currentIndex;
                    $sfxTime = $timelineTimes[$key] ?? null;
                @endphp
                <div class="sfx-step {{ $sfxDone ? 'sfx-done' : '' }} {{ $sfxNow ? 'sfx-current' : '' }} {{ $sfxNext ? 'sfx-next-done' : '' }}" role="listitem">
                    <div class="sfx-dot">
                        @if($sfxDone)
                            <svg viewBox="0 0 16 16" width="14" height="14" fill="none" stroke="#fff" stroke-width="2.2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 8.5l3 3 7-7"/></svg>
                        @endif
                    </div>
                    <div class="sfx-step-text">
                        <div class="sfx-label">{{ $label }}</div>
                        @if($sfxDone && $sfxTime)
                            <time class="sfx-time" datetime="{{ $sfxTime->toIso8601String() }}">
                                <span class="sfx-time-date">{{ $sfxTime->format('d M Y') }}</span>
                                <span class="sfx-time-hour">{{ $sfxTime->format('H:i') }} WIB</span>
                            </time>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    @endif

    <hr>

    <div class="mb-3 row g-3">
        <div class="col-12 col-md-6">
            <div class="text-muted small">Keperluan</div>
            <div>{{ $peminjaman->keperluan }}</div>
        </div>
        <div class="col-6 col-md-3">
            <div class="text-muted small">Tanggal Dibutuhkan</div>
            <div>{{ $peminjaman->tanggal_dibutuhkan->format('d M Y') }}</div>
        </div>
        <div class="col-6 col-md-3">
            <div class="text-muted small">Rencana Kembali</div>
            <div>{{ $peminjaman->tanggal_rencana_kembali->format('d M Y') }} @if($sfxTerlambat)<span class="text-danger">(lewat)</span>@endif</div>
        </div>
    </div>

    <div class="sfx-section-title">Barang yang dipinjam</div>
    <div class="mb-4 sfx-item-grid">
        @foreach($peminjaman->detail as $d)
        <div class="sfx-item">
            <x-barang-foto :barang="$d->barang" :size="72" :radius="14" :zoom="true" />
            <div class="sfx-item-body">
                <div class="sfx-item-name">{{ $d->barang->nama_barang }}</div>
                <div class="sfx-item-meta">{{ $d->barang->kode_barang }} &bull; Jumlah: <strong>{{ $d->jumlah }}</strong></div>
                <div class="mt-1">
                    @if($d->kondisi_kembali)
                        <span class="kondisi-pill kondisi-{{ $d->kondisi_kembali }}">Kondisi kembali: {{ ucfirst(str_replace('_',' ',$d->kondisi_kembali)) }}</span>
                    @else
                        <span class="small text-muted">Kondisi saat kembali: belum dinilai</span>
                    @endif
                </div>
                @if($d->barangPengganti)
                    <div class="sfx-item-note sfx-item-note-ok">
                        Dikembalikan dengan barang berbeda: <strong>{{ $d->barangPengganti->nama_barang }}</strong> ({{ $d->barangPengganti->kode_barang }}), sudah masuk inventaris.
                    </div>
                @endif
            </div>
        </div>
        @endforeach
    </div>

    {{-- Peminjam: kalau barang dinilai rusak oleh petugas, ingatkan wajib ganti --}}
    @if($user->isPeminjam() && $peminjaman->peminjam_id === $user->id)
        @php $sfxRusak = $peminjaman->detail->filter(fn ($d) => in_array($d->kondisi_kembali, ['rusak_ringan', 'rusak_berat'])); @endphp
        @if($sfxRusak->isNotEmpty())
            <div class="gap-3 border-0 alert alert-warning d-flex align-items-start">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="flex-shrink-0 mt-1"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v4m0 4h.01M10.3 3.9L2.4 18a2 2 0 001.7 3h15.8a2 2 0 001.7-3L13.7 3.9a2 2 0 00-3.4 0z"/></svg>
                <div>
                    <strong>Ada barang yang dinilai rusak oleh petugas.</strong>
                    <div class="small">
                        {{ $sfxRusak->map(fn ($d) => $d->barang->nama_barang.' ('.str_replace('_', ' ', $d->kondisi_kembali).')')->implode(', ') }}.
                        Silakan ganti barang tersebut dan temui Petugas TU.
                    </div>
                </div>
            </div>
        @endif
    @endif

    <div class="row g-3">
        @if($peminjaman->foto_pengambilan)
        <div class="col-12 col-md-6">
            <div class="mb-1 text-muted small">Bukti Foto Pengambilan ({{ $peminjaman->waktu_pengambilan->format('d M Y H:i') }} WIB)</div>
            <img src="{{ Storage::url($peminjaman->foto_pengambilan) }}" class="border rounded img-fluid sfx-proof" data-zoom="1" onerror="this.replaceWith(Object.assign(document.createElement('div'), {className:'text-muted small border rounded p-3 bg-light', innerText:'Foto tidak bisa dimuat (kemungkinan storage:link belum dijalankan di server)'}))">
        </div>
        @endif
        @if($peminjaman->foto_pengembalian)
        <div class="col-12 col-md-6">
            <div class="mb-1 text-muted small">Bukti Foto Pengembalian ({{ $peminjaman->waktu_pengembalian->format('d M Y H:i') }} WIB)</div>
            <img src="{{ Storage::url($peminjaman->foto_pengembalian) }}" class="border rounded img-fluid sfx-proof" data-zoom="1" onerror="this.replaceWith(Object.assign(document.createElement('div'), {className:'text-muted small border rounded p-3 bg-light', innerText:'Foto tidak bisa dimuat (kemungkinan storage:link belum dijalankan di server)'}))">
        </div>
        @endif
    </div>
</div>

{{-- ============ RIWAYAT CATATAN PETUGAS / ADMIN ============ --}}
@php $sfxStaf = $user->isPetugas() || $user->isAdmin(); @endphp
@if($peminjaman->status !== 'ditolak' && ($sfxStaf || $peminjaman->catatan->isNotEmpty()))
<div class="p-3 mb-4 card p-sm-4">
    <h6 class="mb-1">Riwayat Catatan Petugas</h6>
    @if($sfxStaf)
        <p class="mb-3 text-muted small">Catat hal penting soal transaksi ini (kelengkapan, kondisi, atau barang yang dikembalikan berbeda merek). Tiap catatan tersimpan sebagai riwayat dengan waktu dan nama penulisnya.</p>
        <form action="{{ route('peminjaman.catatan', $peminjaman) }}" method="POST" class="mb-3">
            @csrf
            <textarea name="isi" rows="2" maxlength="1000" class="mb-2 form-control" placeholder="Tulis catatan baru..." required></textarea>
            <button class="btn btn-navy btn-sm">Tambah Catatan</button>
        </form>
    @else
        <p class="mb-3 text-muted small">Catatan dari petugas TU untuk transaksi ini.</p>
    @endif

    @forelse($peminjaman->catatan as $c)
        <div class="sfx-log {{ $c->jenis === 'penggantian' ? 'sfx-log-ganti' : '' }}">
            <div class="sfx-log-meta">
                <strong>{{ $c->user->name ?? 'Petugas' }}</strong>
                @if($c->jenis === 'penggantian') <span class="badge bg-success">Penggantian barang</span> @endif
                <span class="text-muted">&bull; {{ $c->created_at->format('d M Y H:i') }} WIB</span>
            </div>
            <div class="sfx-log-isi">{{ $c->isi }}</div>
        </div>
    @empty
        <div class="small text-muted">Belum ada catatan.</div>
    @endforelse
</div>
@endif

{{-- ============ AKSI PETUGAS TU (v6: Admin gak lagi bisa aksi di sini, cuma pantau) ============ --}}
@if($user->isPetugas())

    @if($peminjaman->status === 'diajukan')
    <div class="p-3 mb-4 card p-sm-4">
        <h6 class="mb-3">Verifikasi Pengajuan</h6>
        <div class="gap-2 mb-3 d-flex">
            <form action="{{ route('peminjaman.setujui', $peminjaman) }}" method="POST">
                @csrf
                <button class="btn btn-navy">Setujui</button>
            </form>
        </div>
        <form action="{{ route('peminjaman.tolak', $peminjaman) }}" method="POST" class="gap-2 d-flex">
            @csrf
            <input type="text" name="catatan_petugas" class="form-control" placeholder="Alasan penolakan (wajib diisi)" required>
            <button class="btn btn-outline-danger text-nowrap">Tolak</button>
        </form>
    </div>
    @endif

    @if($peminjaman->status === 'disetujui')
    <div class="p-3 mb-4 card p-sm-4">
        <h6 class="mb-2">Barang sudah disiapkan?</h6>
        <p class="text-muted small">Tandai siap diambil setelah barang benar-benar sudah disiapkan secara fisik di ruang TU.</p>
        <form action="{{ route('peminjaman.siap-diambil', $peminjaman) }}" method="POST">
            @csrf
            <button class="btn btn-navy">Tandai Siap Diambil</button>
        </form>
    </div>
    @endif

    @if($peminjaman->status === 'dikembalikan')
    <div class="p-3 mb-4 card p-sm-4">
        <h6 class="mb-1">Cek Kondisi Fisik &amp; Selesaikan Transaksi</h6>
        <p class="mb-3 text-muted small">Periksa tiap barang bersama peminjam, lalu tentukan kondisinya. Kalau rusak, peminjam wajib mengganti barangnya.</p>
        <form action="{{ route('peminjaman.selesaikan', $peminjaman) }}" method="POST" id="sfxFormSelesai">
            @csrf
            @foreach($peminjaman->detail as $d)
            <div class="sfx-nilai">
                <div class="sfx-nilai-head">
                    <x-barang-foto :barang="$d->barang" :size="56" :radius="12" :zoom="true" />
                    <div>
                        <div class="fw-semibold">{{ $d->barang->nama_barang }}</div>
                        <div class="small text-muted">{{ $d->barang->kode_barang }} &bull; jumlah {{ $d->jumlah }}</div>
                    </div>
                </div>
                <div class="sfx-seg" role="radiogroup" aria-label="Kondisi {{ $d->barang->nama_barang }}">
                    @foreach(['baik' => 'Baik', 'rusak_ringan' => 'Rusak Ringan', 'rusak_berat' => 'Rusak Berat'] as $val => $label)
                        <input type="radio" class="btn-check" name="kondisi_kembali[{{ $d->id }}]" id="kond-{{ $d->id }}-{{ $val }}" value="{{ $val }}" autocomplete="off" @checked($val === 'baik') required>
                        <label class="sfx-seg-{{ $val }}" for="kond-{{ $d->id }}-{{ $val }}">{{ $label }}</label>
                    @endforeach
                </div>
                <div class="sfx-nilai-hint small text-muted">Rusak berat: barang <strong>tidak</strong> dikembalikan ke stok tersedia. Barang rusak otomatis masuk <strong>Laporan Kerusakan</strong>.</div>

                <div class="mt-3">
                    <label class="mb-1 form-label small text-muted" for="cat-{{ $d->id }}">Catatan petugas untuk barang ini (opsional)</label>
                    <textarea id="cat-{{ $d->id }}" name="catatan_item[{{ $d->id }}]" rows="2" maxlength="500" class="form-control form-control-sm" placeholder="Mis. lensa tergores, kabel remote hilang, atau merek barang yang dikembalikan berbeda">{{ old('catatan_item.'.$d->id) }}</textarea>
                </div>

                <div class="mt-3">
                    <label class="mb-1 form-label small text-muted" for="beda-nama-{{ $d->id }}">Nama / merek barang yang dikembalikan <span class="fw-normal">(isi hanya kalau berbeda dari "{{ $d->barang->nama_barang }}")</span></label>
                    <input type="text" id="beda-nama-{{ $d->id }}" name="pengganti_nama[{{ $d->id }}]" maxlength="150" class="form-control form-control-sm" value="{{ old('pengganti_nama.'.$d->id) }}" placeholder="Mis. {{ $d->barang->nama_barang }} Robot">
                    <div class="mt-1 small text-muted">Kalau diisi, barang ini otomatis tercatat di <strong>Data Barang</strong> dengan nama tersebut dan masuk ke riwayat catatan.</div>
                </div>
            </div>
            @endforeach
            <button class="mt-2 btn btn-navy">Selesaikan Transaksi</button>
        </form>
    </div>
    @endif

    @if($peminjaman->laporanKerusakan->isNotEmpty())
    <div class="p-3 mb-4 card p-sm-4">
        <h6 class="mb-3">Laporan Kerusakan Terkait</h6>
        @foreach($peminjaman->laporanKerusakan as $lap)
        <div class="p-3 mb-2 border rounded">
            <div class="d-flex justify-content-between">
                <strong>{{ $lap->barang->nama_barang }}</strong>
                <span class="badge {{ $lap->status === 'selesai' ? 'bg-secondary' : 'bg-warning text-dark' }}">{{ ucfirst($lap->status) }}</span>
            </div>
            <div class="mb-1 small text-muted">
                {{ $lap->sumber === 'pengecekan' ? 'Temuan saat pengecekan pengembalian' : 'Dilaporkan peminjam' }}
                @if($lap->kondisi) &bull; <span class="kondisi-pill kondisi-{{ $lap->kondisi }}">{{ ucfirst(str_replace('_',' ',$lap->kondisi)) }}</span> @endif
            </div>
            <p class="mb-2 small">{{ $lap->deskripsi_kerusakan }}</p>
            @if($lap->foto_bukti)<img src="{{ Storage::url($lap->foto_bukti) }}" class="mb-2 border rounded img-fluid sfx-proof" data-zoom="1" onerror="this.replaceWith(Object.assign(document.createElement('div'), {className:'text-muted small border rounded p-3 bg-light', innerText:'Foto tidak bisa dimuat (kemungkinan storage:link belum dijalankan di server)'}))">@endif

            @if($lap->status === 'menunggu')
            <form action="{{ route('laporan-kerusakan.tindak-lanjut', $lap) }}" method="POST" class="row g-2">
                @csrf
                <div class="col-md-5">
                    <select name="tindak_lanjut" class="form-select form-select-sm" required>
                        <option value="perbaikan_tu">Perbaikan oleh TU</option>
                        <option value="ganti_rugi">Peminjam Ganti Rugi</option>
                        <option value="lanjut_pinjam">Kerusakan Minor, Lanjut Pinjam</option>
                        <option value="tidak_ada_kerusakan">Ternyata Tidak Ada Kerusakan</option>
                    </select>
                </div>
                <div class="col-md-5">
                    <input type="text" name="catatan_petugas" class="form-control form-control-sm" placeholder="Catatan (opsional)">
                </div>
                <div class="col-md-2">
                    <button class="btn btn-sm btn-navy w-100">Simpan</button>
                </div>
            </form>
            @else
                <div class="small text-muted">Tindak lanjut: {{ ucfirst(str_replace('_',' ',$lap->tindak_lanjut)) }} @if($lap->catatan_petugas) &mdash; {{ $lap->catatan_petugas }} @endif</div>
            @endif
        </div>
        @endforeach
    </div>
    @endif
@endif

{{-- ============ AKSI PEMINJAM ============ --}}
@if($user->isPeminjam() && $peminjaman->peminjam_id === $user->id)

    @if($peminjaman->status === 'siap_diambil')
    <div class="p-3 mb-4 card p-sm-4">
        <h6 class="mb-2">Konfirmasi Pengambilan</h6>
        <p class="text-muted small">Silakan datang ke ruang TU, cek fisik barang bersama petugas, lalu upload foto sebagai bukti pengambilan.</p>
        <form action="{{ route('peminjaman.konfirmasi-pengambilan', $peminjaman) }}" method="POST" enctype="multipart/form-data" class="sfx-return-form">
            @csrf
            <input type="file" name="foto_pengambilan" accept="image/*" class="form-control" required>
            <button class="btn btn-navy text-nowrap">Konfirmasi Ambil</button>
        </form>
    </div>
    @endif

    @if($peminjaman->status === 'dipinjam')
    <div class="p-3 mb-4 card p-sm-4">
        <h6 class="mb-2">Kembalikan Barang</h6>
        <p class="mb-3 text-muted small">Upload foto kondisi barang saat dikembalikan. Kondisi barang (baik atau rusak) nanti dinilai langsung oleh Petugas TU. Kalau ada yang rusak, kamu perlu menggantinya.</p>
        <form action="{{ route('peminjaman.konfirmasi-pengembalian', $peminjaman) }}" method="POST" enctype="multipart/form-data" class="sfx-return-form">
            @csrf
            <input type="file" name="foto_pengembalian" accept="image/*" class="form-control" required>
            <button class="btn btn-navy text-nowrap">Konfirmasi Pengembalian</button>
        </form>
    </div>
    @endif
@endif

@push('styles')
<style>
    /* ===== Timeline: horizontal di layar lebar, vertikal di HP ===== */
    .sfx-timeline { display: flex; align-items: flex-start; margin: 1.5rem 0 .75rem; }
    .sfx-timeline .sfx-step { flex: 1 1 0; min-width: 0; text-align: center; position: relative; padding-top: 6px; }
    .sfx-timeline .sfx-step .sfx-dot {
        width: 26px; height: 26px; border-radius: 50%; background: #fff;
        border: 2.5px solid #d7dbe3;
        margin: 0 auto .5rem;
        position: relative; z-index: 2; flex-shrink: 0;
        display: flex; align-items: center; justify-content: center;
        transition: background-color .35s ease, border-color .35s ease, transform .25s ease;
    }
    .sfx-timeline .sfx-step.sfx-done .sfx-dot { background: var(--gold-500, #c8a04b); border-color: var(--gold-500, #c8a04b); transform: scale(1.05); }
    .sfx-timeline .sfx-step.sfx-current .sfx-dot { animation: sfxRing 1.8s infinite; }
    @keyframes sfxRing {
        0%   { box-shadow: 0 0 0 0 rgba(200,160,75,.55); }
        70%  { box-shadow: 0 0 0 9px rgba(200,160,75,0); }
        100% { box-shadow: 0 0 0 0 rgba(200,160,75,0); }
    }
    .sfx-timeline .sfx-step::before { content: ''; position: absolute; top: 19px; left: -50%; width: 100%; height: 3px; background: #d7dbe3; z-index: 1; }
    .sfx-timeline .sfx-step:first-child::before { display: none; }
    .sfx-timeline .sfx-step.sfx-done::before { background: var(--gold-500, #c8a04b); }
    .sfx-timeline .sfx-label { font-size: .78rem; color: #8b93a3; line-height: 1.25; }
    .sfx-timeline .sfx-step.sfx-done .sfx-label { color: var(--navy-900, #0b1934); font-weight: 700; }
    .sfx-timeline .sfx-time { display: block; margin-top: 2px; font-size: .7rem; color: #7b8498; line-height: 1.3; }
    .sfx-timeline .sfx-time span { display: block; }
    .sfx-timeline .sfx-time-hour { font-weight: 600; color: #4a5368; font-variant-numeric: tabular-nums; }

    @media (max-width: 767.98px) {
        .sfx-timeline { flex-direction: column; align-items: stretch; margin: 1.25rem 0 .25rem; padding-left: .25rem; }
        .sfx-timeline .sfx-step { flex: none; display: flex; align-items: flex-start; gap: .85rem; text-align: left; padding: 0 0 1.2rem; }
        .sfx-timeline .sfx-step:last-child { padding-bottom: 0; }
        .sfx-timeline .sfx-step .sfx-dot { margin: 0; width: 26px; height: 26px; }
        /* garis penghubung vertikal: dari bawah titik ini sampai titik berikutnya */
        .sfx-timeline .sfx-step::before { display: none !important; }
        .sfx-timeline .sfx-step:not(:last-child)::after {
            content: ''; position: absolute; left: 11.5px; top: 28px; bottom: 2px; width: 3px; border-radius: 2px;
            background: #d7dbe3; z-index: 1;
        }
        .sfx-timeline .sfx-step.sfx-next-done:not(:last-child)::after { background: var(--gold-500, #c8a04b); }
        .sfx-timeline .sfx-step-text { display: flex; flex-wrap: wrap; align-items: baseline; justify-content: space-between; gap: 0 .75rem; flex: 1; min-width: 0; padding-top: 2px; }
        .sfx-timeline .sfx-label { font-size: .9rem; }
        .sfx-timeline .sfx-time { margin-top: 0; text-align: right; }
        .sfx-timeline .sfx-time span { display: inline; }
        .sfx-timeline .sfx-time-date::after { content: ' · '; }
    }
    @media (max-width: 360px) {
        .sfx-timeline .sfx-time span { display: block; }
        .sfx-timeline .sfx-time-date::after { content: none; }
    }

    .sfx-item-note { margin-top: .4rem; font-size: .78rem; color: #5b6477; background: #f4f5f9; border-radius: 8px; padding: .4rem .6rem; }
    .sfx-item-note-ok { background: #e7f6ee; color: #0d5a39; }
    .sfx-beda-box { margin-top: .6rem; padding: .85rem; border: 1px dashed #c9cfdb; border-radius: 12px; background: #fff; }
    .sfx-log { padding: .7rem .85rem; border: 1px solid var(--line); border-left: 3px solid var(--gold-500, #c8a04b); border-radius: 10px; margin-bottom: .6rem; background: #fff; }
    .sfx-log-ganti { border-left-color: #12734a; background: #f4fbf7; }
    .sfx-log-meta { font-size: .78rem; display: flex; flex-wrap: wrap; gap: .25rem .5rem; align-items: center; margin-bottom: .2rem; }
    .sfx-log-isi { font-size: .9rem; white-space: pre-line; overflow-wrap: anywhere; }
    .sfx-item { min-width: 0; }
    .sfx-item-body { min-width: 0; }

    .sfx-section-title { font-size: .8rem; font-weight: 600; color: #7b8498; margin-bottom: .6rem; }
    .sfx-item-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(min(100%, 290px), 1fr)); gap: .85rem; }
    .sfx-item {
        display: flex; gap: .9rem; align-items: center; padding: .8rem;
        border: 1px solid var(--line); border-radius: 14px; background: #fff;
        transition: box-shadow .25s var(--ease), transform .25s var(--ease), border-color .25s;
    }
    .sfx-item:hover { box-shadow: var(--shadow-md); transform: translateY(-2px); border-color: #d8dce6; }
    .sfx-item-name { font-weight: 600; color: var(--navy-900); line-height: 1.25; }
    .sfx-item-meta { font-size: .8rem; color: #7b8498; }
    .sfx-proof { max-height: 240px; cursor: zoom-in; transition: transform .3s var(--ease), box-shadow .3s; }
    .sfx-proof:hover { transform: scale(1.02); box-shadow: var(--shadow-md); }

    .sfx-return-form { display: flex; gap: .6rem; flex-wrap: wrap; }
    .sfx-return-form input[type=file] { flex: 1 1 260px; min-width: 0; }

    .sfx-nilai { padding: 1rem; border: 1px solid var(--line); border-radius: 14px; margin-bottom: .85rem; background: #fcfcfe; }
    .sfx-nilai-head { display: flex; align-items: center; gap: .8rem; margin-bottom: .8rem; }
    .sfx-seg { display: grid; grid-template-columns: repeat(3, 1fr); gap: .5rem; }
    .sfx-seg label {
        text-align: center; padding: .6rem .4rem; border: 1.5px solid #d9dde6; border-radius: 10px; background: #fff;
        font-size: .86rem; font-weight: 500; cursor: pointer; user-select: none;
        transition: all .2s var(--ease);
    }
    .sfx-seg label:hover { transform: translateY(-1px); border-color: #b9c0cf; }
    .sfx-seg .btn-check:focus-visible + label { outline: 3px solid rgba(200,160,75,.45); outline-offset: 2px; }
    .sfx-seg .btn-check:checked + .sfx-seg-baik { background: #d9f2e6; border-color: #12734a; color: #0d5a39; font-weight: 600; }
    .sfx-seg .btn-check:checked + .sfx-seg-rusak_ringan { background: #fff0d1; border-color: #c98a1a; color: #8a5a00; font-weight: 600; }
    .sfx-seg .btn-check:checked + .sfx-seg-rusak_berat { background: #fde2e1; border-color: #a3231e; color: #8a1c17; font-weight: 600; }
    .sfx-nilai-hint { margin-top: .5rem; }
    @media (max-width: 400px) { .sfx-seg label { font-size: .78rem; padding: .55rem .2rem; } }

</style>
@endpush

@push('scripts')
<script>
    var sfxFormSelesai = document.getElementById('sfxFormSelesai');
    if (sfxFormSelesai) {
        sfxFormSelesai.addEventListener('submit', function (e) {
            var rusak = sfxFormSelesai.querySelectorAll('input[type=radio]:checked[value^="rusak"]').length;
            if (rusak > 0 && !confirm(rusak + ' barang dinilai rusak. Barang ini akan masuk ke Laporan Kerusakan. Lanjutkan menyelesaikan transaksi?')) {
                e.preventDefault();
            }
        });
    }
</script>
@endpush
@endsection
