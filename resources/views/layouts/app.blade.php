<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>@yield('title', 'SIPADU') | Sistem Informasi Peminjaman Alat Terpadu</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --navy-900: #0b1934;
            --navy-800: #122548;
            --navy-700: #1a3363;
            --gold-500: #c8a04b;
            --gold-400: #d8b869;
            --bg-soft: #f3f5f9;
            --text-dark: #1e2433;
            --line: #e4e7ee;
            --ok: #12734a;
            --warn: #9a5b0c;
            --bad: #a3231e;
            --shadow-sm: 0 1px 2px rgba(11,25,52,.05), 0 1px 3px rgba(11,25,52,.06);
            --shadow-md: 0 8px 24px -8px rgba(11,25,52,.18);
            --ease: cubic-bezier(.22,.61,.36,1);
        }
        * { font-family: 'Inter', system-ui, sans-serif; }
        html { scroll-behavior: smooth; }
        body { background: var(--bg-soft); color: var(--text-dark); -webkit-font-smoothing: antialiased; }
        img { max-width: 100%; }

        /* ================= Sidebar ================= */
        .sipadu-sidebar {
            width: 260px;
            height: 100vh; height: 100dvh;
            background: linear-gradient(180deg, var(--navy-900), #0a1530);
            position: fixed; top: 0; left: 0;
            transition: transform .3s var(--ease);
            z-index: 1050;
            display: flex; flex-direction: column;
            overflow-y: auto;
        }
        .sipadu-sidebar .brand {
            padding: 1.25rem 1.25rem;
            border-bottom: 1px solid rgba(255,255,255,.08);
            display: flex; align-items: center; gap: .75rem;
        }
        .sipadu-sidebar .brand-logo {
            width: 40px; height: 40px; flex-shrink: 0;
            background: #fff; border-radius: 10px; padding: 3px;
            display: flex; align-items: center; justify-content: center;
            box-shadow: 0 0 0 2px rgba(200,160,75,.55);
        }
        .sipadu-sidebar .brand-logo img { width: 100%; height: 100%; object-fit: contain; }
        .sipadu-sidebar .brand-title { color: #fff; font-weight: 700; font-size: 1.1rem; letter-spacing: .5px; line-height: 1.1; }
        .sipadu-sidebar .brand-sub { color: var(--gold-400); font-size: .7rem; margin-top: 2px; }
        .sipadu-sidebar nav { padding: .75rem .65rem; flex: 1; }
        .sipadu-sidebar .nav-link {
            color: rgba(255,255,255,.72);
            padding: .62rem .85rem;
            font-size: .9rem;
            border-radius: 10px;
            display: flex; align-items: center; gap: .7rem;
            margin-bottom: 2px;
            position: relative;
            transition: background .2s var(--ease), color .2s var(--ease), transform .2s var(--ease);
        }
        .sipadu-sidebar .nav-link svg { width: 18px; height: 18px; flex-shrink: 0; opacity: .85; }
        .sipadu-sidebar .nav-link:hover { background: rgba(255,255,255,.07); color: #fff; transform: translateX(2px); }
        .sipadu-sidebar .nav-link.active {
            background: rgba(200,160,75,.14);
            color: var(--gold-400);
            font-weight: 600;
        }
        .sipadu-sidebar .nav-link.active::before {
            content: ''; position: absolute; left: -.65rem; top: 8px; bottom: 8px; width: 3px;
            background: var(--gold-500); border-radius: 0 3px 3px 0;
        }
        .sipadu-backdrop {
            position: fixed; inset: 0; background: rgba(8,15,34,.55);
            backdrop-filter: blur(2px);
            opacity: 0; pointer-events: none;
            transition: opacity .25s ease; z-index: 1045;
        }
        @media (max-width: 991.98px) {
            .sipadu-sidebar { transform: translateX(-100%); box-shadow: none; }
            .sipadu-sidebar.show { transform: translateX(0); box-shadow: 12px 0 40px rgba(0,0,0,.35); }
            .sipadu-backdrop.show { opacity: 1; pointer-events: auto; }
        }

        /* ================= Content + Topbar STICKY ================= */
        .sipadu-content { margin-left: 260px; min-height: 100vh; }
        @media (max-width: 991.98px) { .sipadu-content { margin-left: 0; } }

        .sipadu-topbar {
            position: sticky; top: 0; z-index: 1030;
            background: #fff;               /* solid, tanpa blur: blur di elemen sticky bikin bayangan/dobel di Chrome */
            border-bottom: 1px solid var(--line);
            padding: .7rem 1.5rem;
            padding-top: calc(.7rem + env(safe-area-inset-top, 0px));
            min-height: 64px;
            transition: box-shadow .25s ease;
        }
        .sipadu-topbar.is-scrolled { box-shadow: 0 6px 20px -10px rgba(11,25,52,.25); }
        .sipadu-topbar h5 { font-size: 1.05rem; font-weight: 700; color: var(--navy-900); min-width: 0; }
        .topbar-left { min-width: 0; flex: 1; }
        .topbar-right { flex-shrink: 0; }
        .btn-burger {
            width: 38px; height: 38px; padding: 0; display: inline-flex; align-items: center; justify-content: center;
            border: 1px solid var(--line); background: #fff; border-radius: 10px; color: var(--navy-900);
        }
        .btn-burger svg { width: 20px; height: 20px; }
        .user-chip { font-weight: 500; font-size: .9rem; max-width: 140px; }
        @media (max-width: 575.98px) {
            .sipadu-topbar { padding-left: .85rem; padding-right: .85rem; }
            .sipadu-topbar h5 { font-size: .98rem; }
            .topbar-right { gap: .4rem !important; }
            .topbar-right .badge-role { display: none; }   /* role sudah kelihatan di judul/menu, hemat tempat di HP */
            .sipadu-sidebar { width: min(280px, 86vw); }
            main.p-3 { padding: .85rem !important; }
            .card-header { padding: .8rem 1rem; }
            .form-select-sm[style*="width"], .form-control-sm[style*="width"] { width: 100% !important; max-width: 100% !important; }
        }
        /* toolbar filter (select/search + tombol) boleh turun baris di layar sempit */
        main form.d-flex { flex-wrap: wrap; }
        @media (max-width: 575.98px) { main form.d-flex > .form-select, main form.d-flex > .form-control { flex: 1 1 100%; } }

        .badge-role {
            background: var(--navy-800);
            color: var(--gold-400);
            font-weight: 600;
            font-size: .72rem;
            padding: .4rem .75rem;
            letter-spacing: .02em;
        }


        /* ---- jam realtime (disinkronkan ke jam server, zona WIB) ---- */
        .sfx-clock {
            display: inline-flex; align-items: baseline; gap: .45rem; white-space: nowrap;
            padding: .3rem .7rem; border: 1px solid var(--line); border-radius: 999px; background: #fff;
            font-variant-numeric: tabular-nums; line-height: 1.2;
        }
        .sfx-clock-date { font-size: .74rem; color: #7b8498; }
        .sfx-clock-time { font-size: .92rem; font-weight: 700; color: var(--navy-900); letter-spacing: .02em; }
        .sfx-clock-tz { font-size: .66rem; font-weight: 700; color: var(--gold-500); }
        @media (max-width: 991.98px) { .sfx-clock-date { display: none; } }
        @media (max-width: 575.98px) {
            .sfx-clock { padding: .25rem .5rem; gap: .3rem; }
            .sfx-clock-time { font-size: .8rem; }
            .sfx-clock-tz { display: none; }
        }

        /* ---- lonceng notifikasi ---- */
        .sfx-bell {
            position: relative; display: inline-flex; align-items: center; justify-content: center;
            width: 38px; height: 38px; border-radius: 50%;
            color: var(--navy-900); border: 1px solid var(--line); background: #fff;
            text-decoration: none; transition: background .2s ease, transform .2s var(--ease);
        }
        .sfx-bell:hover { background: #f4f5f8; color: var(--navy-900); transform: translateY(-1px); }
        .sfx-bell svg { width: 18px; height: 18px; }
        .sfx-bell .sfx-dot {
            position: absolute; top: 5px; right: 6px; width: 9px; height: 9px; border-radius: 50%;
            background: #9B2C2C; animation: sfxPulseDot 1.7s infinite;
        }
        @keyframes sfxPulseDot {
            0%   { box-shadow: 0 0 0 0 rgba(155,44,44,.55); }
            70%  { box-shadow: 0 0 0 8px rgba(155,44,44,0); }
            100% { box-shadow: 0 0 0 0 rgba(155,44,44,0); }
        }

        /* ================= Cards, tombol, tabel ================= */
        main { overflow-x: clip; }
        .card { border: 1px solid var(--line); border-radius: 14px; box-shadow: var(--shadow-sm); }
        .card-header { border-bottom: 1px solid var(--line); padding: .95rem 1.25rem; }
        .card-stat {
            border: 1px solid var(--line); border-top: 3px solid var(--gold-500);
            transition: transform .25s var(--ease), box-shadow .25s var(--ease);
        }
        .card-stat:hover { transform: translateY(-3px); box-shadow: var(--shadow-md); }

        .btn { border-radius: 10px; font-weight: 500; transition: background .2s ease, transform .15s var(--ease), box-shadow .2s ease, color .2s ease, border-color .2s ease; }
        .btn:active { transform: scale(.97); }
        .btn-navy { background: var(--navy-900); color: #fff; border: none; }
        .btn-navy:hover, .btn-navy:focus { background: var(--navy-700); color: #fff; box-shadow: 0 6px 16px -6px rgba(11,25,52,.5); }
        .btn-gold { background: var(--gold-500); color: var(--navy-900); border: none; font-weight: 600; }
        .btn-gold:hover { background: var(--gold-400); color: var(--navy-900); box-shadow: 0 6px 16px -6px rgba(200,160,75,.7); }
        .form-control, .form-select { border-radius: 10px; border-color: #d9dde6; }
        .form-control:focus, .form-select:focus { border-color: var(--gold-500); box-shadow: 0 0 0 .22rem rgba(200,160,75,.2); }

        .table { --bs-table-bg: transparent; }
        .table thead { background: var(--navy-900); color: #fff; }
        .table thead th { background: var(--navy-900); color: #fff; border: none; font-weight: 500; font-size: .8rem; letter-spacing: .02em; padding: .8rem 1rem; white-space: nowrap; }
        .table tbody td { padding: .8rem 1rem; border-color: #eef0f5; }
        .table tbody tr { transition: background .15s ease; }
        .table-hover tbody tr:hover, .sfx-rows tbody tr:hover { background: #f8f9fc; }
        .card > .table-responsive > .table thead th:first-child { border-top-left-radius: 13px; }
        .card > .table-responsive > .table thead th:last-child { border-top-right-radius: 13px; }

        .status-pill { font-size: .74rem; padding: .32rem .7rem; border-radius: 20px; font-weight: 600; white-space: nowrap; display: inline-block; }
        .status-diajukan { background: #fff4d6; color: #8a6d00; }
        .status-ditolak { background: #fde2e1; color: #a3231e; }
        .status-disetujui { background: #e1eefd; color: #0b4f9c; }
        .status-siap_diambil { background: #e6e0fb; color: #4b3196; }
        .status-dipinjam { background: #d9f2e6; color: #12734a; }
        .status-dikembalikan { background: #fbe7d4; color: #9a5b0c; }
        .status-selesai { background: #e3e3e3; color: #3d3d3d; }
        .status-terlambat { background: #a3231e; color: #fff; }

        /* ---- blok & kartu "Terlambat" ---- */
        .sfx-card-telat { border-color: #f1b9b6; border-left: 4px solid #a3231e; }
        .sfx-telat-head { background: #fdeceb; color: #a3231e; }
        .sfx-telat-count { background: #a3231e; color: #fff; font-weight: 600; }
        .card-stat.sfx-stat-telat { border-top-color: #a3231e; }
        .card-stat.sfx-stat-telat .fs-3 { color: #a3231e; }

        .kondisi-pill { font-size: .72rem; font-weight: 600; padding: .25rem .6rem; border-radius: 20px; white-space: nowrap; display: inline-block; }
        .kondisi-baik { background: #d9f2e6; color: var(--ok); }
        .kondisi-rusak_ringan { background: #fff0d1; color: var(--warn); }
        .kondisi-rusak_berat { background: #fde2e1; color: var(--bad); }

        /* ================= Foto barang ================= */
        .sfx-thumb {
            display: inline-flex; align-items: center; justify-content: center; flex-shrink: 0;
            background: #eef0f5; overflow: hidden; border: 1px solid var(--line);
            color: #9aa3b5; vertical-align: middle;
        }
        .sfx-thumb img { width: 100%; height: 100%; object-fit: cover; display: block; transition: transform .35s var(--ease); }
        .sfx-thumb img[data-zoom] { cursor: zoom-in; }
        .sfx-thumb-ph { width: 50%; height: 50%; }
        .sfx-thumb-more { background: var(--navy-800); color: var(--gold-400); font-size: .75rem; font-weight: 700; border-color: var(--navy-800); }
        tr:hover .sfx-thumb img, .sfx-item:hover .sfx-thumb img { transform: scale(1.08); }

        .sfx-stack-wrap { display: flex; align-items: center; gap: .75rem; min-width: 0; }
        .sfx-stack { display: flex; flex-shrink: 0; }
        .sfx-stack .sfx-thumb { box-shadow: 0 0 0 2px #fff; }
        .sfx-stack .sfx-thumb + .sfx-thumb { margin-left: -12px; }
        .sfx-stack-text { min-width: 0; line-height: 1.3; }
        .sfx-stack-name { font-size: .88rem; font-weight: 500; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; max-width: 260px; }

        /* ================= Tabel -> kartu di layar kecil ================= */
        @media (max-width: 767.98px) {
            .sfx-table-cards thead { display: none; }
            .sfx-table-cards, .sfx-table-cards tbody, .sfx-table-cards tr, .sfx-table-cards td { display: block; width: 100%; }
            .sfx-table-cards tbody tr { padding: .9rem 1rem; border-bottom: 1px solid var(--line); }
            .sfx-table-cards tbody tr:last-child { border-bottom: none; }
            .sfx-table-cards td { border: none; padding: .25rem 0; display: flex; justify-content: space-between; align-items: center; gap: 1rem; text-align: right; }
            .sfx-table-cards td::before { content: attr(data-label); color: #7b8498; font-size: .76rem; font-weight: 500; text-align: left; flex-shrink: 0; }
            .sfx-table-cards td[data-label=""]::before, .sfx-table-cards td:not([data-label])::before { content: none; }
            .sfx-table-cards td.cell-main { display: block; text-align: left; }
            .sfx-table-cards td.cell-main::before { content: none; }
            .sfx-table-cards td[colspan] { display: block; text-align: center; }
            .sfx-table-cards td.cell-actions { justify-content: flex-end; padding-top: .6rem; }
            .sfx-stack-name { max-width: 200px; }
        }

        /* ================= Animasi masuk halaman (sekali, halus) ================= */
        @keyframes sfxRise { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: none; } }
        main > * { animation: sfxRise .5s var(--ease) backwards; }
        main > *:nth-child(2) { animation-delay: .06s; }
        main > *:nth-child(3) { animation-delay: .12s; }
        main > *:nth-child(4) { animation-delay: .18s; }
        main > *:nth-child(n+5) { animation-delay: .24s; }
        .row.g-3 > [class*="col"] .card-stat { animation: sfxRise .55s var(--ease) backwards; }
        .row.g-3 > [class*="col"]:nth-child(2) .card-stat { animation-delay: .07s; }
        .row.g-3 > [class*="col"]:nth-child(3) .card-stat { animation-delay: .14s; }
        .row.g-3 > [class*="col"]:nth-child(4) .card-stat { animation-delay: .21s; }

        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { animation: none !important; transition: none !important; scroll-behavior: auto !important; }
        }

        /* ================= Lightbox foto ================= */
        .sfx-lightbox .modal-content { background: transparent; border: none; }
        .sfx-lightbox img { max-height: 82vh; border-radius: 14px; box-shadow: 0 20px 60px rgba(0,0,0,.5); }

        /* ===== Pagination (responsive) ===== */
        .card-footer nav { width: 100%; }
        .card-footer nav .d-none.flex-sm-fill { gap: .5rem; flex-wrap: wrap; }
        .pagination { margin: 0; flex-wrap: wrap; gap: 4px; justify-content: center; }
        .pagination .page-item .page-link {
            border-radius: 8px !important; border: 1px solid var(--line);
            color: var(--navy-800); font-size: .85rem; font-weight: 500;
            padding: .4rem .75rem; line-height: 1.2;
        }
        .pagination .page-item.active .page-link { background: var(--navy-800); border-color: var(--navy-800); color: #fff; }
        .pagination .page-item.disabled .page-link { color: #9aa3b5; background: #f8f9fc; }
        .pagination .page-link:hover { background: var(--bg-soft); }
        .card-footer p.small { font-size: .8rem; color: #6b7487; margin: 0; }
        @media (max-width: 575.98px) {
            .pagination .page-link { padding: .35rem .6rem; font-size: .8rem; }
        }
    </style>
    @stack('styles')
</head>
<body>

@php
    $role = auth()->user()->role;
    $dashRoute = match($role) { 'admin' => 'dashboard.admin', 'petugas' => 'dashboard.petugas', default => 'dashboard.peminjam' };

    $ic = [
        'home'    => '<path stroke-linecap="round" stroke-linejoin="round" d="M3 10.5L12 3l9 7.5V20a1 1 0 01-1 1h-5v-6H9v6H4a1 1 0 01-1-1v-9.5z"/>',
        'list'    => '<path stroke-linecap="round" stroke-linejoin="round" d="M8 6h12M8 12h12M8 18h12M4 6h.01M4 12h.01M4 18h.01"/>',
        'plus'    => '<path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14M5 12h14"/>',
        'box'     => '<path stroke-linecap="round" stroke-linejoin="round" d="M21 7.5l-9-4.5-9 4.5m18 0l-9 4.5m9-4.5v9l-9 4.5m0-9L3 7.5m9 4.5v9M3 7.5v9l9 4.5"/>',
        'tag'     => '<path stroke-linecap="round" stroke-linejoin="round" d="M3 12V4a1 1 0 011-1h8l9 9-9 9-9-9z"/><circle cx="7.5" cy="7.5" r="1.2"/>',
        'alert'   => '<path stroke-linecap="round" stroke-linejoin="round" d="M12 9v4m0 4h.01M10.3 3.9L2.4 18a2 2 0 001.7 3h15.8a2 2 0 001.7-3L13.7 3.9a2 2 0 00-3.4 0z"/>',
        'chart'   => '<path stroke-linecap="round" stroke-linejoin="round" d="M4 20V10m6 10V4m6 16v-7m4 7H2"/>',
        'users'   => '<path stroke-linecap="round" stroke-linejoin="round" d="M17 20v-2a4 4 0 00-4-4H7a4 4 0 00-4 4v2m18 0v-2a4 4 0 00-3-3.9M16 3.1a4 4 0 010 7.8M10 11a4 4 0 100-8 4 4 0 000 8z"/>',
        'user'    => '<path stroke-linecap="round" stroke-linejoin="round" d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2m8-10a4 4 0 100-8 4 4 0 000 8z"/>',
    ];

    $navItems = [];
    $navItems[] = [$dashRoute, 'Dashboard', 'home', request()->routeIs($dashRoute)];
    $navItems[] = ['peminjaman.index', 'Peminjaman', 'list', request()->routeIs('peminjaman.index') || request()->routeIs('peminjaman.show')];
    if ($role === 'peminjam') {
        $navItems[] = ['peminjaman.create', 'Ajukan Peminjaman', 'plus', request()->routeIs('peminjaman.create')];
    }
    if (in_array($role, ['admin', 'petugas'])) {
        $navItems[] = ['barang.index', 'Data Barang', 'box', request()->routeIs('barang.*')];
        $navItems[] = ['kategori.index', 'Kategori Barang', 'tag', request()->routeIs('kategori.*')];
        $navItems[] = ['laporan-kerusakan.index', 'Laporan Kerusakan', 'alert', request()->routeIs('laporan-kerusakan.index')];
        $navItems[] = ['laporan.index', 'Laporan & Rekap', 'chart', request()->routeIs('laporan.index')];
    }
    if ($role === 'admin') {
        $navItems[] = ['pengguna.index', 'Kelola Pengguna', 'users', request()->routeIs('pengguna.*')];
    }
    $navItems[] = ['profile.edit', 'Profil Saya', 'user', request()->routeIs('profile.*')];

    $sfxLogoSmk = file_exists(public_path('asset/images/smk-identitas.jpg')) ? asset('asset/images/smk-identitas.jpg') : null;
@endphp

<div class="sipadu-backdrop" id="sipaduBackdrop"></div>

<aside class="sipadu-sidebar" id="sipaduSidebar">
    <div class="brand">
        @if($sfxLogoSmk)
            <div class="brand-logo"><img src="{{ $sfxLogoSmk }}" alt="Logo SMK Negeri 5 Surakarta"></div>
        @endif
        <div>
            <div class="brand-title">SIPADU</div>
            <div class="brand-sub">SMK Negeri 5 Surakarta</div>
        </div>
    </div>
    <nav class="nav flex-column">
        @foreach($navItems as [$routeName, $label, $icon, $aktif])
            <a href="{{ route($routeName) }}" class="nav-link {{ $aktif ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">{!! $ic[$icon] !!}</svg>
                <span>{!! e($label) !!}</span>
            </a>
        @endforeach
    </nav>
</aside>

<div class="sipadu-content">
    <header class="gap-2 sipadu-topbar d-flex justify-content-between align-items-center" id="sipaduTopbar">
        <div class="gap-2 d-flex align-items-center topbar-left">
            <button type="button" class="btn-burger d-lg-none" id="sipaduBurger" aria-label="Buka menu">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" d="M4 7h16M4 12h16M4 17h16"/></svg>
            </button>
            <h5 class="mb-0 text-truncate">@yield('title', 'Dashboard')</h5>
        </div>
        <div class="gap-2 d-flex align-items-center topbar-right">
            <div class="sfx-clock" id="sfxClock" data-server-ms="{{ (int) round(microtime(true) * 1000) }}" title="Waktu server (WIB)">
                <span class="sfx-clock-date" id="sfxClockDate"></span>
                <span class="sfx-clock-time" id="sfxClockTime">--:--:--</span>
                <span class="sfx-clock-tz">WIB</span>
            </div>
            @php $sfxUnreadCount = auth()->user()->notifikasi()->where('sudah_dibaca', false)->count(); @endphp
            <a href="{{ route('notifikasi.index') }}" class="sfx-bell" title="Notifikasi">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M6 8a6 6 0 1112 0c0 4 1.5 5.5 1.5 5.5H4.5S6 12 6 8z"/><path stroke-linecap="round" d="M10 19a2 2 0 004 0"/></svg>
                @if($sfxUnreadCount > 0)<span class="sfx-dot"></span>@endif
            </a>

            <span class="badge-role rounded-pill">{{ ucfirst(auth()->user()->role) }}</span>
            <span class="d-none d-md-inline text-truncate user-chip">{{ auth()->user()->name }}</span>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="btn btn-sm btn-outline-dark">Keluar</button>
            </form>
        </div>
    </header>

    <main class="p-3 p-lg-4">
        @if(session('sukses'))
            <div class="border-0 shadow-sm alert alert-success">{{ session('sukses') }}</div>
        @endif
        @if(session('gagal'))
            <div class="border-0 shadow-sm alert alert-danger">{{ session('gagal') }}</div>
        @endif
        @if($errors->any())
            <div class="border-0 shadow-sm alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>
</div>

{{-- Lightbox foto (klik foto bukti / foto barang untuk memperbesar) --}}
<div class="modal fade sfx-lightbox" id="sfxLightbox" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="text-center modal-content">
            <img id="sfxLightboxImg" src="" alt="Foto">
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // ---- Foto gagal dimuat: coba foto bawaan, kalau tetap gagal tampilkan placeholder ----
    function sfxImgFail(img) {
        var fb = img.getAttribute('data-fallback');
        if (fb && img.src.indexOf(fb) === -1) { img.removeAttribute('data-fallback'); img.src = fb; return; }
        var ph = document.createElement('span');
        ph.className = 'sfx-thumb-ph d-inline-flex align-items-center justify-content-center';
        ph.innerHTML = '<svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M21 7.5l-9-4.5-9 4.5m18 0l-9 4.5m9-4.5v9l-9 4.5m0-9L3 7.5m9 4.5v9M3 7.5v9l9 4.5"/></svg>';
        img.replaceWith(ph);
    }

    (function () {
        // ---- Sidebar mobile: buka/tutup + overlay ----
        var sidebar = document.getElementById('sipaduSidebar');
        var backdrop = document.getElementById('sipaduBackdrop');
        function toggleMenu(open) {
            var show = typeof open === 'boolean' ? open : !sidebar.classList.contains('show');
            sidebar.classList.toggle('show', show);
            backdrop.classList.toggle('show', show);
            document.body.style.overflow = show ? 'hidden' : '';
        }
        document.getElementById('sipaduBurger').addEventListener('click', function () { toggleMenu(); });
        backdrop.addEventListener('click', function () { toggleMenu(false); });
        document.addEventListener('keydown', function (e) { if (e.key === 'Escape') toggleMenu(false); });
        window.addEventListener('resize', function () { if (window.innerWidth >= 992) toggleMenu(false); });


        // ---- Jam realtime: pakai jam SERVER sebagai acuan (bukan jam perangkat yang bisa meleset), zona WIB ----
        (function () {
            var el = document.getElementById('sfxClock');
            if (!el) return;
            var offset = parseInt(el.getAttribute('data-server-ms'), 10) - Date.now();
            var tz = 'Asia/Jakarta';
            var fTime = new Intl.DateTimeFormat('id-ID', { timeZone: tz, hour: '2-digit', minute: '2-digit', second: '2-digit', hourCycle: 'h23' });
            var fDate = new Intl.DateTimeFormat('id-ID', { timeZone: tz, weekday: 'short', day: '2-digit', month: 'short', year: 'numeric' });
            var tEl = document.getElementById('sfxClockTime');
            var dEl = document.getElementById('sfxClockDate');
            function hms(d) {
                var p = {};
                fTime.formatToParts(d).forEach(function (x) { p[x.type] = x.value; });
                return p.hour + ':' + p.minute + ':' + p.second;
            }
            function tick() {
                var now = new Date(Date.now() + offset);
                tEl.textContent = hms(now);
                dEl.textContent = fDate.format(now);
            }
            tick();
            setInterval(tick, 1000);
            document.addEventListener('visibilitychange', function () { if (!document.hidden) tick(); });
        })();

        // ---- Topbar: kasih bayangan tipis begitu halaman di-scroll ----
        var topbar = document.getElementById('sipaduTopbar');
        function onScroll() { topbar.classList.toggle('is-scrolled', window.scrollY > 4); }
        window.addEventListener('scroll', onScroll, { passive: true });
        onScroll();

        // ---- Lightbox foto ----
        var lbEl = document.getElementById('sfxLightbox');
        var lb = new bootstrap.Modal(lbEl);
        document.addEventListener('click', function (e) {
            var img = e.target.closest('img[data-zoom]');
            if (!img) return;
            document.getElementById('sfxLightboxImg').src = img.currentSrc || img.src;
            lb.show();
        });

        // ---- Angka statistik naik pelan-pelan (count-up) ----
        if (!window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
            document.querySelectorAll('.card-stat .fs-3').forEach(function (el) {
                var target = parseInt(el.textContent.trim(), 10);
                if (isNaN(target) || target < 1) return;
                var start = null, dur = 700;
                el.textContent = '0';
                function step(ts) {
                    if (!start) start = ts;
                    var p = Math.min((ts - start) / dur, 1);
                    el.textContent = Math.round(target * (1 - Math.pow(1 - p, 3)));
                    if (p < 1) requestAnimationFrame(step);
                }
                requestAnimationFrame(step);
            });
        }

        // ---- Bunyi lonceng kalau ada notifikasi belum dibaca (diikat ke klik) ----
        var bell = document.querySelector('.sfx-bell');
        var hasUnread = {{ $sfxUnreadCount }} > 0;
        if (bell) bell.addEventListener('click', function () {
            if (!hasUnread) return;
            try {
                var Ctx = window.AudioContext || window.webkitAudioContext;
                var ctx = new Ctx();
                var now = ctx.currentTime;
                [1046.5, 1568].forEach(function (freq, i) {
                    var osc = ctx.createOscillator();
                    var gain = ctx.createGain();
                    osc.type = 'sine';
                    osc.frequency.value = freq;
                    gain.gain.setValueAtTime(0.0001, now + i * 0.09);
                    gain.gain.exponentialRampToValueAtTime(0.12, now + i * 0.09 + 0.015);
                    gain.gain.exponentialRampToValueAtTime(0.0001, now + i * 0.09 + 0.35);
                    osc.connect(gain);
                    gain.connect(ctx.destination);
                    osc.start(now + i * 0.09);
                    osc.stop(now + i * 0.09 + 0.4);
                });
                setTimeout(function () { ctx.close && ctx.close(); }, 900);
            } catch (e) { /* tidak fatal */ }
        });
    })();
</script>
@stack('scripts')
</body>
</html>
