@extends('layouts.app')
@section('title', 'Laporan & Rekap')

@section('content')

<div class="flex-wrap gap-2 mb-3 d-flex justify-content-between align-items-end sfx-no-print">
    <form class="flex-wrap gap-2 d-flex align-items-end sfx-filter-laporan" method="GET">
        <div>
            <label class="mb-1 form-label small text-muted">Dari</label>
            <input type="date" name="dari" value="{{ $dari->format('Y-m-d') }}" class="form-control form-control-sm">
        </div>
        <div>
            <label class="mb-1 form-label small text-muted">Sampai</label>
            <input type="date" name="sampai" value="{{ $sampai->format('Y-m-d') }}" class="form-control form-control-sm">
        </div>
        <button class="btn btn-sm btn-outline-secondary">Tampilkan</button>
        <a href="{{ route('laporan.index') }}" class="btn btn-sm btn-outline-secondary">Minggu Ini</a>
    </form>
    <button onclick="window.print()" class="btn btn-navy btn-sm">Cetak Laporan</button>
</div>

<div id="sfxPrintArea">
    <div class="mb-4 text-center d-none sfx-print-only">
        <h4 class="mb-0">Laporan Peminjaman Alat Inventaris</h4>
        <div class="small text-muted">SIPADU — SMK Negeri 5 Surakarta</div>
        <div class="small text-muted">Periode {{ $dari->format('d M Y') }} — {{ $sampai->format('d M Y') }}</div>
    </div>

    {{-- ====== RINGKASAN ANGKA ====== --}}
    <div class="mb-3 row g-3">
        @foreach([
            ['Total Transaksi', $kpi['total'], ''],
            ['Selesai', $kpi['selesai'], ''],
            ['Sedang Dipinjam', $kpi['dipinjam'], ''],
            ['Terlambat', $kpi['terlambat'], $kpi['terlambat'] > 0 ? 'sfx-stat-telat' : ''],
            ['Laporan Kerusakan', $kpi['kerusakan'], ''],
            ['Total Unit Inventaris', $kpi['unit'], ''],
        ] as [$kpiLabel, $kpiNilai, $kpiKelas])
            <div class="col-6 col-lg-4 col-xl-2">
                <div class="p-3 card card-stat h-100 {{ $kpiKelas }}">
                    <div class="text-muted small">{{ $kpiLabel }}</div>
                    <div class="fs-3 fw-bold">{{ $kpiNilai }}</div>
                </div>
            </div>
        @endforeach
    </div>

    {{-- ====== GRAFIK ====== --}}
    <div class="mb-3 row g-3">
        <div class="col-12 col-xl-8">
            <div class="p-3 card h-100 sfx-chart-card">
                <div class="sfx-chart-title">Tren Peminjaman <span>{{ $grafik['tren']['perHari'] ? 'per hari' : 'per bulan' }}</span></div>
                <div class="sfx-chart-box"><canvas id="chTren" role="img" aria-label="Grafik tren peminjaman"></canvas></div>
            </div>
        </div>
        <div class="col-12 col-md-6 col-xl-4">
            <div class="p-3 card h-100 sfx-chart-card">
                <div class="sfx-chart-title">Komposisi Status <span>periode ini</span></div>
                <div class="sfx-chart-box"><canvas id="chStatus" role="img" aria-label="Grafik komposisi status peminjaman"></canvas></div>
            </div>
        </div>
        <div class="col-12 col-md-6 col-xl-4">
            <div class="p-3 card h-100 sfx-chart-card">
                <div class="sfx-chart-title">Barang Paling Sering Dipinjam <span>periode ini</span></div>
                <div class="sfx-chart-box"><canvas id="chTop" role="img" aria-label="Grafik barang paling sering dipinjam"></canvas></div>
            </div>
        </div>
        <div class="col-12 col-md-6 col-xl-4">
            <div class="p-3 card h-100 sfx-chart-card">
                <div class="sfx-chart-title">Kondisi Saat Dikembalikan <span>hasil cek petugas</span></div>
                <div class="sfx-chart-box"><canvas id="chKondisi" role="img" aria-label="Grafik kondisi barang saat dikembalikan"></canvas></div>
            </div>
        </div>
        <div class="col-12 col-md-6 col-xl-4">
            <div class="p-3 card h-100 sfx-chart-card">
                <div class="sfx-chart-title">Ketersediaan Stok <span>saat ini</span></div>
                <div class="sfx-chart-box"><canvas id="chStok" role="img" aria-label="Grafik ketersediaan stok per barang"></canvas></div>
            </div>
        </div>
    </div>

    <div class="mb-4 row g-3">
        <div class="col-md-6">
            <div class="p-3 card h-100">
                <h6 class="mb-3">Rekap Kondisi Barang (keseluruhan)</h6>
                <div class="py-2 d-flex justify-content-between border-bottom">
                    <span>Baik</span><strong>{{ $rekapKondisi['baik'] ?? 0 }}</strong>
                </div>
                <div class="py-2 d-flex justify-content-between border-bottom">
                    <span>Rusak Ringan</span><strong>{{ $rekapKondisi['rusak_ringan'] ?? 0 }}</strong>
                </div>
                <div class="py-2 d-flex justify-content-between">
                    <span>Rusak Berat</span><strong>{{ $rekapKondisi['rusak_berat'] ?? 0 }}</strong>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="p-3 card h-100">
                <h6 class="mb-3">Rekap Peminjaman Periode Ini ({{ $totalPeminjaman }} transaksi)</h6>
                @forelse(['diajukan','disetujui','siap_diambil','dipinjam','dikembalikan','selesai','ditolak'] as $s)
                    <div class="py-2 d-flex justify-content-between border-bottom">
                        <span>{{ ucfirst(str_replace('_',' ',$s)) }}</span>
                        <strong>{{ $rekapStatus[$s] ?? 0 }}</strong>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <div class="card">
        <div class="bg-white card-header fw-semibold">Detail Transaksi Periode Ini</div>
        <div class="table-responsive">
            <table class="table mb-0 table-sm sfx-table-cards">
                <thead><tr><th>Kode</th><th>Peminjam</th><th>Barang</th><th>Tanggal</th><th>Status</th></tr></thead>
                <tbody>
                    @forelse($transaksi as $t)
                    <tr>
                        <td class="cell-main fw-semibold">{{ $t->kode_peminjaman }}</td>
                        <td data-label="Peminjam">{{ $t->peminjam->name }}</td>
                        <td data-label="Barang">{{ $t->detail->pluck('barang.nama_barang')->join(', ') }}</td>
                        <td data-label="Tanggal">{{ $t->created_at->format('d M Y') }}</td>
                        <td data-label="Status">{{ ucfirst(str_replace('_',' ',$t->status)) }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="py-4 text-center text-muted">Tidak ada transaksi di periode ini.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<style>
    .sfx-chart-title { font-weight: 600; color: var(--navy-900); font-size: .95rem; margin-bottom: .75rem; }
    .sfx-chart-title span { font-weight: 500; font-size: .74rem; color: #7b8498; margin-left: .35rem; }
    .sfx-chart-box { position: relative; height: 270px; }
    .sfx-chart-box.sfx-empty::after {
        content: attr(data-empty); position: absolute; inset: 0; display: flex; align-items: center; justify-content: center;
        color: #9aa3b5; font-size: .85rem; text-align: center; padding: 1rem;
    }
    @media (max-width: 575.98px) { .sfx-chart-box { height: 240px; } }
    @media print {
        .sfx-chart-card { break-inside: avoid; page-break-inside: avoid; }
        .sfx-chart-box { height: 230px; }
        * { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
    }
    @media (max-width: 575.98px) {
        .sfx-filter-laporan > div { flex: 1 1 calc(50% - .5rem); }
        .sfx-filter-laporan > .btn { flex: 1 1 auto; }
    }
    @media print {
        .sfx-table-cards thead { display: table-header-group !important; }
        .sfx-table-cards, .sfx-table-cards tbody { display: table !important; }
        .sfx-table-cards tbody { display: table-row-group !important; }
        .sfx-table-cards tr { display: table-row !important; }
        .sfx-table-cards td { display: table-cell !important; text-align: left !important; }
        .sfx-table-cards td::before { content: none !important; }
        .sfx-no-print, .sipadu-sidebar, .sipadu-topbar { display: none !important; }
        .sipadu-content { margin-left: 0 !important; }
        .sfx-print-only { display: block !important; }
        .card { border: 1px solid #999 !important; box-shadow: none !important; }
    }
</style>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script>
(function () {
    var G = @json($grafik);
    var warna = { navy: '#0b1934', navy2: '#1a3363', gold: '#c8a04b', ok: '#12734a', warn: '#c98a1a', bad: '#a3231e', biru: '#0b4f9c', ungu: '#4b3196', abu: '#9aa3b5' };
    var warnaStatus = { diajukan: '#d9b44a', disetujui: warna.biru, siap_diambil: warna.ungu, dipinjam: warna.ok, dikembalikan: warna.warn, selesai: '#6b7280', ditolak: warna.bad };

    function kosong(id, pesan) {
        var el = document.getElementById(id).parentNode;
        el.classList.add('sfx-empty');
        el.setAttribute('data-empty', pesan);
        document.getElementById(id).style.display = 'none';
    }

    if (typeof Chart === 'undefined') {
        ['chTren', 'chStatus', 'chTop', 'chKondisi', 'chStok'].forEach(function (id) {
            kosong(id, 'Grafik butuh koneksi internet (Chart.js dimuat dari CDN).');
        });
        return;
    }

    Chart.defaults.font.family = "'Inter', system-ui, sans-serif";
    Chart.defaults.font.size = 12;
    Chart.defaults.color = '#5b6477';
    Chart.defaults.plugins.legend.labels.usePointStyle = true;
    Chart.defaults.plugins.legend.labels.boxWidth = 8;
    Chart.defaults.plugins.tooltip.backgroundColor = warna.navy;
    Chart.defaults.plugins.tooltip.padding = 10;
    Chart.defaults.plugins.tooltip.cornerRadius = 8;
    var animasi = window.matchMedia('(prefers-reduced-motion: reduce)').matches ? false : { duration: 700 };
    var charts = [];
    function buat(id, cfg) { cfg.options = cfg.options || {}; cfg.options.responsive = true; cfg.options.maintainAspectRatio = false; cfg.options.animation = animasi; charts.push(new Chart(document.getElementById(id), cfg)); }
    var jumlah = function (arr) { return arr.reduce(function (a, b) { return a + b; }, 0); };
    var sumbuInt = { beginAtZero: true, ticks: { precision: 0 }, grid: { color: '#eef0f5' }, border: { display: false } };

    // 1) Tren
    if (jumlah(G.tren.diajukan) + jumlah(G.tren.dikembalikan) === 0) {
        kosong('chTren', 'Belum ada peminjaman di periode ini.');
    } else {
        buat('chTren', {
            type: 'line',
            data: {
                labels: G.tren.label,
                datasets: [
                    { label: 'Diajukan', data: G.tren.diajukan, borderColor: warna.gold, backgroundColor: 'rgba(200,160,75,.18)', fill: true, tension: .35, pointRadius: G.tren.label.length > 20 ? 0 : 3, pointHoverRadius: 5, borderWidth: 2.5 },
                    { label: 'Dikembalikan', data: G.tren.dikembalikan, borderColor: warna.navy2, backgroundColor: 'rgba(26,51,99,.08)', fill: true, tension: .35, pointRadius: G.tren.label.length > 20 ? 0 : 3, pointHoverRadius: 5, borderWidth: 2.5 }
                ]
            },
            options: {
                interaction: { mode: 'index', intersect: false },
                plugins: { legend: { position: 'bottom' } },
                scales: { y: sumbuInt, x: { grid: { display: false }, ticks: { maxRotation: 0, autoSkip: true, maxTicksLimit: 10 } } }
            }
        });
    }

    // 2) Status
    var st = G.status.filter(function (x) { return x.jumlah > 0; });
    if (!st.length) {
        kosong('chStatus', 'Belum ada data status.');
    } else {
        buat('chStatus', {
            type: 'doughnut',
            data: { labels: st.map(function (x) { return x.label; }), datasets: [{ data: st.map(function (x) { return x.jumlah; }), backgroundColor: st.map(function (x) { return warnaStatus[x.kunci]; }), borderColor: '#fff', borderWidth: 3, hoverOffset: 6 }] },
            options: { cutout: '62%', plugins: { legend: { position: 'bottom' } } }
        });
    }

    // 3) Top barang
    if (!G.topBarang.length) {
        kosong('chTop', 'Belum ada barang yang dipinjam di periode ini.');
    } else {
        buat('chTop', {
            type: 'bar',
            data: { labels: G.topBarang.map(function (x) { return x.label; }), datasets: [{ label: 'Jumlah dipinjam', data: G.topBarang.map(function (x) { return x.jumlah; }), backgroundColor: warna.navy2, borderRadius: 6, maxBarThickness: 26 }] },
            options: { indexAxis: 'y', plugins: { legend: { display: false } }, scales: { x: sumbuInt, y: { grid: { display: false } } } }
        });
    }

    // 4) Kondisi kembali
    var k = G.kondisiKembali;
    if (k.baik + k.rusak_ringan + k.rusak_berat === 0) {
        kosong('chKondisi', 'Belum ada barang yang dikembalikan & dicek di periode ini.');
    } else {
        buat('chKondisi', {
            type: 'doughnut',
            data: { labels: ['Baik', 'Rusak ringan', 'Rusak berat'], datasets: [{ data: [k.baik, k.rusak_ringan, k.rusak_berat], backgroundColor: [warna.ok, warna.warn, warna.bad], borderColor: '#fff', borderWidth: 3, hoverOffset: 6 }] },
            options: { cutout: '62%', plugins: { legend: { position: 'bottom' } } }
        });
    }

    // 5) Stok
    if (!G.stok.length) {
        kosong('chStok', 'Belum ada data barang.');
    } else {
        buat('chStok', {
            type: 'bar',
            data: {
                labels: G.stok.map(function (x) { return x.label; }),
                datasets: [
                    { label: 'Tersedia', data: G.stok.map(function (x) { return x.tersedia; }), backgroundColor: warna.ok, borderRadius: 4 },
                    { label: 'Dipinjam / tidak tersedia', data: G.stok.map(function (x) { return x.dipakai; }), backgroundColor: warna.gold, borderRadius: 4 }
                ]
            },
            options: { indexAxis: 'y', plugins: { legend: { position: 'bottom' } }, scales: { x: Object.assign({ stacked: true }, sumbuInt), y: { stacked: true, grid: { display: false } } } }
        });
    }

    // pastikan ukuran grafik pas saat dicetak
    window.addEventListener('beforeprint', function () { charts.forEach(function (c) { c.resize(); }); });
    window.addEventListener('afterprint', function () { charts.forEach(function (c) { c.resize(); }); });
})();
</script>
@endpush
@endsection
