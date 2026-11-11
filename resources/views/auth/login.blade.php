@php
    // ====== FIX v6: sebelumnya path di sini nulis "assets" (jamak), padahal
    // folder yang kamu buat namanya "asset" (tunggal) -> makanya file_exists()
    // selalu false dan foto gak pernah kepakai. Sekarang disamakan ke punyamu. ======
    $sfxHeroPhoto = 'asset/images/sekolah-hero.jpg';
    $sfxHasHeroPhoto = file_exists(public_path($sfxHeroPhoto));

    $sfxTutorialVideo = 'asset/videos/tutorial-sipadu.mp4';
    $sfxHasTutorialVideo = file_exists(public_path($sfxTutorialVideo));

    $sfxSmkPhoto = 'asset/images/smk-identitas.jpg';
    $sfxHasSmkPhoto = file_exists(public_path($sfxSmkPhoto));

    // ====== TAMBAHAN v7: logo SMK asli buat gantiin kotak "SP" ======
    // Logo sekarang pakai smk-identitas.jpg (file yang sama dengan identitas SMK di slide 2)
    $sfxLogo = $sfxSmkPhoto;
    $sfxHasLogo = $sfxHasSmkPhoto;
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk | SIPADU</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --navy-900: #0b1934;
            --navy-700: #1a3363;
            --gold-500: #c8a04b;
            --gold-400: #d8b869;
            --ease: cubic-bezier(.22,.61,.36,1);
        }
        * { font-family: 'Inter', sans-serif; box-sizing: border-box; }
        html, body { margin: 0; height: 100%; overflow: hidden; background: var(--navy-900); }

        /* ---------- Rel horizontal: SELALU geser ke kanan (HP, tablet, desktop), tidak pernah scroll ke bawah ---------- */
        .sfx-rail {
            display: flex;
            height: 100vh; height: 100dvh;
            width: 100vw;
            overflow-x: auto;
            overflow-y: hidden;
            scroll-snap-type: x mandatory;
            scroll-behavior: smooth;
            overscroll-behavior-x: contain;
            -webkit-overflow-scrolling: touch;
            scrollbar-width: none;
        }
        .sfx-rail::-webkit-scrollbar { display: none; }
        .sfx-slide {
            flex: 0 0 100%;
            width: 100%;
            height: 100%;
            scroll-snap-align: start;
            scroll-snap-stop: always;
            display: flex;
            position: relative;
            overflow-x: hidden;
            overflow-y: auto;            /* kalau layar pendek, scroll terjadi di DALAM slide, bukan di halaman */
        }

        /* ================= SLIDE 1 — LOGIN ================= */
        .sfx-slide-1 { background: #f9fafb; }
        .sfx-auth-brand {
            width: 42%;
            min-height: 100%;
            color: #fff;
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 3rem;
            position: relative;
            overflow: hidden;
            flex-shrink: 0;
            @if($sfxHasHeroPhoto)
                background-image:
                    linear-gradient(150deg, rgba(11,25,52,.88), rgba(26,51,99,.82)),
                    url('{{ asset($sfxHeroPhoto) }}');
                background-size: cover;
                background-position: 50% 50%;
                background-repeat: no-repeat;
            @else
                background: linear-gradient(150deg, var(--navy-900), var(--navy-700));
            @endif
        }
        .sfx-auth-brand::after {
            content: '';
            position: absolute;
            right: -60px; bottom: -80px;
            width: 260px; height: 260px;
            background: var(--gold-500);
            opacity: .12;
            border-radius: 50%;
            pointer-events: none;
        }

        /* Logo SMK: JPG berlatar putih, jadi dipasang di "kartu putih" membulat supaya rapi di atas foto gelap */
        .sfx-logo-box {
            width: 84px; height: 84px;
            background: #fff;
            border-radius: 20px;
            padding: 8px;
            margin-bottom: 1.4rem;
            display: flex; align-items: center; justify-content: center;
            box-shadow: 0 0 0 3px rgba(200,160,75,.65), 0 14px 30px -10px rgba(0,0,0,.55);
            color: var(--navy-900); font-weight: 800; font-size: 1.3rem;
        }
        .sfx-logo-box img { width: 100%; height: 100%; object-fit: contain; display: block; }

        .sfx-photo-heading {
            font-size: 4.2rem;
            font-weight: 800;
            line-height: .95;
            letter-spacing: -.01em;
            margin-bottom: .6rem;
            background-image: linear-gradient(120deg, var(--gold-400), var(--gold-500));
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }
        .sfx-brand-caption { color: #fff; font-weight: 600; font-size: .95rem; margin-bottom: .1rem; }
        .sfx-brand-tagline { color: rgba(255,255,255,.7); font-size: .8rem; margin-bottom: 1.5rem; }
        .sfx-brand-lines div { height: 3px; background: rgba(255,255,255,.15); border-radius: 2px; margin-bottom: 8px; }
        .sfx-brand-lines div:nth-child(1) { width: 70%; }
        .sfx-brand-lines div:nth-child(2) { width: 50%; }
        .sfx-brand-lines div:nth-child(3) { width: 30%; }

        .sfx-brand-in { opacity: 0; transform: translateY(12px); animation: sfxFadeInUp .6s var(--ease) forwards; }
        .sfx-brand-in:nth-child(1) { animation-delay: .05s; }
        .sfx-brand-in:nth-child(2) { animation-delay: .2s; }
        .sfx-brand-in:nth-child(3) { animation-delay: .35s; }
        .sfx-brand-in:nth-child(4) { animation-delay: .5s; }
        .sfx-brand-in:nth-child(5) { animation-delay: .6s; }
        @keyframes sfxFadeInUp { from { opacity: 0; transform: translateY(14px); } to { opacity: 1; transform: translateY(0); } }

        .sfx-tutorial-btn {
            display: inline-flex; align-items: center; gap: .5rem;
            color: #fff; background: rgba(255,255,255,.1);
            border: 1px solid rgba(255,255,255,.25);
            -webkit-backdrop-filter: blur(6px); backdrop-filter: blur(6px);
            padding: .55rem 1.05rem; border-radius: 30px; font-size: .82rem;
            text-decoration: none; transition: background .2s ease, transform .2s var(--ease);
        }
        .sfx-tutorial-btn:hover { background: rgba(255,255,255,.2); color: #fff; transform: translateY(-1px); }
        .sfx-tutorial-btn .sfx-play-dot {
            width: 22px; height: 22px; border-radius: 50%;
            background: var(--gold-500);
            display: flex; align-items: center; justify-content: center; flex-shrink: 0;
        }
        .sfx-tutorial-btn svg { width: 10px; height: 10px; }

        .sfx-auth-form-panel {
            flex: 1;
            min-width: 0;
            display: flex; align-items: center; justify-content: center;
            background: #f9fafb;
            padding: 2rem 2rem 4.5rem;
        }
        .sfx-auth-card { width: 100%; max-width: 400px; animation: sfxFadeInUp .5s var(--ease); }
        .sfx-auth-card h4 { font-weight: 700; color: var(--navy-900); margin-bottom: .25rem; }
        .sfx-auth-card .sub { color: #6b7280; font-size: .88rem; margin-bottom: 1.5rem; }

        .form-control { border-radius: 10px; padding: .6rem .85rem; }
        .form-control:focus { border-color: var(--gold-500); box-shadow: 0 0 0 .2rem rgba(200,160,75,.2); }
        .input-group > .form-control { border-top-right-radius: 0; border-bottom-right-radius: 0; }
        .sfx-toggle-eye { border: 1px solid #ced4da; border-left: none; background: #fff; color: #6b7280; cursor: pointer; border-radius: 0 10px 10px 0; }
        .sfx-toggle-eye:hover { color: var(--navy-900); }

        .btn-navy { background: var(--navy-900); border: none; color: #fff; font-weight: 600; border-radius: 10px; transition: background .2s ease, transform .15s var(--ease), box-shadow .2s ease; }
        .btn-navy:hover { background: var(--navy-700); color: #fff; box-shadow: 0 10px 20px -10px rgba(11,25,52,.6); }
        .btn-navy:active { transform: scale(.98); }
        .btn-navy:disabled { opacity: .75; }

        .sfx-spinner {
            width: 16px; height: 16px; border: 2px solid rgba(255,255,255,.4); border-top-color: #fff;
            border-radius: 50%; display: inline-block; animation: sfxSpin .6s linear infinite;
            margin-right: .5rem; vertical-align: -2px;
        }
        @keyframes sfxSpin { to { transform: rotate(360deg); } }

        /* ================= SLIDE 2 — VIDEO TUTORIAL & IDENTITAS SMK ================= */
        .sfx-slide-2 {
            background: var(--navy-900);
            color: #fff;
            align-items: center;
            justify-content: center;
            padding: 3rem 4rem;
            gap: 3rem;
        }
        .sfx-slide-2 .sfx-video-col { flex: 1.2; max-width: 640px; min-width: 0; }
        .sfx-slide-2 .sfx-text-col { flex: 1; max-width: 380px; min-width: 0; }

        .sfx-video-frame {
            width: 100%;
            aspect-ratio: 16/9;
            border-radius: .85rem;
            overflow: hidden;
            background: rgba(255,255,255,.05);
            border: 1px solid rgba(255,255,255,.12);
            display: flex; align-items: center; justify-content: center;
        }
        .sfx-video-frame video { width: 100%; height: 100%; object-fit: cover; display: block; }
        .sfx-video-placeholder { text-align: center; color: rgba(255,255,255,.55); padding: 1.25rem; font-size: .85rem; }
        .sfx-video-placeholder svg { width: 32px; height: 32px; margin-bottom: .5rem; opacity: .6; }
        .sfx-video-placeholder code { color: var(--gold-400); background: rgba(255,255,255,.06); padding: .1rem .35rem; border-radius: 4px; word-break: break-all; }

        .sfx-smk-badge { display: flex; align-items: center; gap: .75rem; margin-top: 1.25rem; }
        .sfx-smk-photo {
            width: 52px; height: 52px; border-radius: 14px;
            background: #fff; padding: 4px;
            box-shadow: 0 0 0 2px var(--gold-500);
            object-fit: contain; flex-shrink: 0;
        }
        .sfx-smk-photo-fallback {
            width: 52px; height: 52px; border-radius: 14px;
            background: #fff; color: var(--navy-900);
            display: flex; align-items: center; justify-content: center;
            font-weight: 700; font-size: .8rem; flex-shrink: 0;
        }

        .sfx-slide-2 h3 { font-weight: 700; margin-bottom: .6rem; }
        .sfx-slide-2 p { color: rgba(255,255,255,.7); font-size: .92rem; line-height: 1.6; }
        .sfx-slide-2 ul { color: rgba(255,255,255,.7); font-size: .88rem; padding-left: 1.1rem; }
        .sfx-slide-2 ul li { margin-bottom: .4rem; }

        /* ================= Navigasi titik + petunjuk geser ================= */
        .sfx-dots {
            position: fixed;
            bottom: calc(22px + env(safe-area-inset-bottom, 0px)); left: 50%; transform: translateX(-50%);
            display: flex; gap: 10px; z-index: 50;
        }
        .sfx-dot {
            width: 9px; height: 9px; border-radius: 50%;
            background: rgba(255,255,255,.3);
            border: none; padding: 0; cursor: pointer;
            transition: background .2s ease, transform .2s ease, width .25s var(--ease);
        }
        .sfx-dot.active { background: var(--gold-500); width: 22px; border-radius: 6px; }
        .sfx-dots.sfx-dots-dark .sfx-dot { background: rgba(11,25,52,.2); }
        .sfx-dots.sfx-dots-dark .sfx-dot.active { background: var(--navy-900); }

        .sfx-next-hint {
            position: fixed;
            right: 20px; bottom: calc(14px + env(safe-area-inset-bottom, 0px));
            display: flex; align-items: center; gap: 6px;
            color: rgba(11,25,52,.7);
            font-size: .72rem; font-weight: 600; letter-spacing: .04em;
            z-index: 50;
            cursor: pointer;
            background: rgba(255,255,255,.85); border: 1px solid rgba(11,25,52,.1);
            border-radius: 30px; padding: .45rem .8rem;
            -webkit-backdrop-filter: blur(6px); backdrop-filter: blur(6px);
            animation: sfxNudge 1.6s ease-in-out infinite;
        }
        .sfx-hint-short { display: none; }
        @keyframes sfxNudge { 0%, 100% { transform: translateX(0); } 50% { transform: translateX(5px); } }

        /* ================= Responsive: tetap geser horizontal, hanya tampilan yang menyesuaikan ================= */
        @media (max-width: 991.98px) {
            .sfx-slide-1 { flex-direction: column; }
            .sfx-auth-brand { width: 100%; min-height: 0; flex: 0 0 auto; padding: 1.75rem 1.5rem 1.5rem; }
            .sfx-auth-form-panel { width: 100%; flex: 1 0 auto; align-items: flex-start; padding: 1.5rem 1.5rem 5rem; }
            .sfx-logo-box { width: 64px; height: 64px; border-radius: 16px; padding: 6px; margin-bottom: 1rem; }
            .sfx-photo-heading { font-size: 2.6rem; margin-bottom: .35rem; }
            .sfx-brand-tagline { margin-bottom: 1rem; }
            .sfx-brand-lines { display: none; }

            .sfx-slide-2 { flex-direction: column; padding: 2rem 1.5rem 5rem; gap: 1.5rem; justify-content: flex-start; text-align: center; }
            .sfx-slide-2 .sfx-video-col, .sfx-slide-2 .sfx-text-col { max-width: 560px; width: 100%; flex: 0 0 auto; }
            .sfx-slide-2 ul { text-align: left; display: inline-block; }
            .sfx-smk-badge { justify-content: center; text-align: left; }
        }
        @media (max-width: 991.98px) and (min-height: 760px) {
            .sfx-auth-form-panel { align-items: center; }
            .sfx-slide-2 { justify-content: center; }
        }
        @media (max-width: 575.98px) {
            .sfx-hint-long { display: none; }
            .sfx-hint-short { display: inline; }
        }
        @media (max-width: 480px) {
            .sfx-auth-form-panel { padding: 1.25rem 1.25rem 5rem; }
            .sfx-next-hint { right: 12px; }
        }
        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { animation: none !important; transition: none !important; }
            .sfx-brand-in { opacity: 1; transform: none; }
            .sfx-rail { scroll-behavior: auto; }
        }
    </style>
</head>
<body>

<div class="sfx-rail" id="sfxRail">

    {{-- ===================== SLIDE 1 : LOGIN ===================== --}}
    <div class="sfx-slide sfx-slide-1" id="sfxSlide1">
        <div class="sfx-auth-brand">
            <div class="sfx-logo-box sfx-brand-in">
                @if($sfxHasLogo)
                    <img src="{{ asset($sfxLogo) }}" alt="Logo SMK Negeri 5 Surakarta">
                @else
                    SP
                @endif
            </div>
            <h1 class="sfx-photo-heading sfx-brand-in">SIPADU</h1>
            <div class="sfx-brand-in">
                <div class="sfx-brand-caption">SMK Negeri 5 Surakarta</div>
                <div class="sfx-brand-tagline">Sistem Informasi Peminjaman Alat Terpadu</div>
            </div>
            <div class="sfx-brand-lines sfx-brand-in"><div></div><div></div><div></div></div>
            <div class="sfx-brand-in">
                <a href="#" class="sfx-tutorial-btn" onclick="sfxGoTo(1); return false;">
                    <span class="sfx-play-dot"><svg viewBox="0 0 10 10" fill="currentColor" style="color:#0b1934"><polygon points="1,0 10,5 1,10"/></svg></span>
                    Lihat Tutorial Cara Pakai SIPADU
                </a>
            </div>
        </div>

        <div class="sfx-auth-form-panel">
            <div class="sfx-auth-card">
                <h4>Masuk ke Akun</h4>
                <p class="sub">Silakan masuk menggunakan akun terdaftar</p>

                @if(session('status'))
                    <div class="py-2 alert alert-success small">{{ session('status') }}</div>
                @endif

                <form method="POST" action="{{ route('login') }}" id="sfxLoginForm">
                    @csrf
                    <div class="mb-3">
                        <label for="email" class="form-label small fw-semibold text-uppercase text-muted">Email</label>
                        <input id="email" type="email" name="email" value="{{ old('email') }}"
                               class="form-control @error('email') is-invalid @enderror"
                               required autofocus autocomplete="username">
                        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label small fw-semibold text-uppercase text-muted">Kata Sandi</label>
                        <div class="input-group">
                            <input id="password" type="password" name="password"
                                   class="form-control @error('password') is-invalid @enderror"
                                   required autocomplete="current-password">
                            <button class="btn sfx-toggle-eye" type="button" data-target="password" aria-label="Tampilkan kata sandi">
                                <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7z"/><circle cx="12" cy="12" r="3"/></svg>
                            </button>
                        </div>
                        @error('password')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3 d-flex justify-content-between align-items-center">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="remember" id="remember">
                            <label class="form-check-label small" for="remember">Ingat saya</label>
                        </div>
                        @if(Route::has('password.request'))
                            <a href="{{ route('password.request') }}" class="small text-muted">Lupa kata sandi?</a>
                        @endif
                    </div>

                    <button type="submit" class="py-2 btn btn-navy w-100" id="sfxLoginBtn">Masuk</button>
                </form>

                @if(Route::has('register'))
                    <p class="mt-3 mb-0 text-center small text-muted">
                        Belum punya akun? <a href="{{ route('register') }}">Daftar sebagai Peminjam</a>
                    </p>
                @endif
            </div>
        </div>
    </div>

    {{-- ===================== SLIDE 2 : VIDEO TUTORIAL + IDENTITAS SMK ===================== --}}
    <div class="sfx-slide sfx-slide-2">
            <div class="sfx-video-col">
                <div class="sfx-video-frame">
                    @if($sfxHasTutorialVideo)
                        <video controls>
                            <source src="{{ asset($sfxTutorialVideo) }}" type="video/mp4">
                        </video>
                    @else
                        <div class="sfx-video-placeholder">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M8 5v14l11-7L8 5z"/></svg>
                            <p class="mb-1 fw-semibold" style="color:rgba(255,255,255,.8)">Video tutorial belum diunggah</p>
                            <p class="mb-0">Simpan file mp4 ke <code>public/{{ $sfxTutorialVideo }}</code></p>
                        </div>
                    @endif
                </div>
            </div>
            <div class="sfx-text-col">
                <h3>Cara Pakai SIPADU</h3>
                <p>Video singkat di samping menunjukkan alur dasar meminjam alat inventaris sekolah lewat SIPADU:</p>
                <ul>
                    <li>Ajukan peminjaman & pilih alat yang tersedia</li>
                    <li>Tunggu verifikasi dari Petugas TU</li>
                    <li>Ambil alat & unggah bukti foto</li>
                    <li>Kembalikan alat sebelum jatuh tempo</li>
                </ul>
                <div class="sfx-smk-badge">
                    @if($sfxHasSmkPhoto)
                        <img src="{{ asset($sfxSmkPhoto) }}" class="sfx-smk-photo" alt="SMK Negeri 5 Surakarta">
                    @else
                        <div class="sfx-smk-photo-fallback">SP</div>
                    @endif
                    <div>
                        <div class="fw-semibold small">SMK Negeri 5 Surakarta</div>
                        <div class="small" style="color:rgba(255,255,255,.5)">Kompetensi Keahlian RPL</div>
                    </div>
                </div>
            </div>
    </div>

</div>

<div class="sfx-dots sfx-dots-dark" id="sfxDots">
    <button class="sfx-dot active" onclick="sfxGoTo(0)" aria-label="Slide 1"></button>
    <button class="sfx-dot" onclick="sfxGoTo(1)" aria-label="Slide 2"></button>
</div>

<button type="button" class="sfx-next-hint" id="sfxNextHint" onclick="sfxGoTo(1)" aria-label="Geser ke video tutorial">
    <span class="sfx-hint-long">Geser untuk tutorial</span><span class="sfx-hint-short">Tutorial</span>
    <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 6l6 6-6 6"/></svg>
</button>

<script>
    var sfxRail = document.getElementById('sfxRail');
    var sfxDotEls = document.querySelectorAll('.sfx-dot');
    var sfxDotsWrap = document.getElementById('sfxDots');
    var sfxHint = document.getElementById('sfxNextHint');

    function sfxGoTo(index) {
        sfxRail.scrollTo({ left: index * sfxRail.clientWidth, behavior: 'smooth' });
    }

    function sfxSyncNav() {
        var index = Math.round(sfxRail.scrollLeft / sfxRail.clientWidth);
        sfxDotEls.forEach(function (d, i) { d.classList.toggle('active', i === index); });
        // slide 1 latarnya terang -> titik gelap; slide 2 latarnya navy -> titik terang
        sfxDotsWrap.classList.toggle('sfx-dots-dark', index === 0);
        sfxHint.style.display = index === 0 ? 'flex' : 'none';
    }
    sfxRail.addEventListener('scroll', sfxSyncNav, { passive: true });

    // tetap sejajar dengan slide saat layar diputar / di-resize
    window.addEventListener('resize', function () {
        var index = sfxDotEls.length ? Array.prototype.findIndex.call(sfxDotEls, function (d) { return d.classList.contains('active'); }) : 0;
        sfxRail.style.scrollBehavior = 'auto';
        sfxRail.scrollLeft = Math.max(index, 0) * sfxRail.clientWidth;
        sfxRail.style.scrollBehavior = '';
    });

    // panah kiri/kanan di keyboard (kecuali sedang mengetik)
    document.addEventListener('keydown', function (e) {
        var tag = (document.activeElement || {}).tagName;
        if (tag === 'INPUT' || tag === 'TEXTAREA' || tag === 'VIDEO') return;
        if (e.key === 'ArrowRight') sfxGoTo(1);
        if (e.key === 'ArrowLeft') sfxGoTo(0);
    });

    // kalau login gagal (ada error), pastikan tetap di slide form
    sfxSyncNav();

    document.querySelectorAll('.sfx-toggle-eye').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var input = document.getElementById(btn.getAttribute('data-target'));
            input.type = input.type === 'password' ? 'text' : 'password';
        });
    });

    document.getElementById('sfxLoginForm').addEventListener('submit', function () {
        var btn = document.getElementById('sfxLoginBtn');
        btn.disabled = true;
        btn.innerHTML = '<span class="sfx-spinner"></span> Memproses...';
    });
</script>
</body>
</html>
