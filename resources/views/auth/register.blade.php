<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar | SIPADU</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --navy-900: #0b1934;
            --navy-700: #1a3363;
            --gold-500: #c8a04b;
            --gold-400: #d8b869;
        }
        * { font-family: 'Inter', sans-serif; }
        body { margin: 0; }

        .sfx-auth-wrap { display: flex; min-height: 100vh; }

        .sfx-auth-brand {
            width: 40%;
            background: linear-gradient(150deg, var(--navy-900), var(--navy-700));
            color: #fff;
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 3rem;
            position: relative;
            overflow: hidden;
        }
        .sfx-auth-brand::after {
            content: '';
            position: absolute;
            right: -60px; bottom: -80px;
            width: 260px; height: 260px;
            background: var(--gold-500);
            opacity: .12;
            border-radius: 50%;
        }
        .sfx-logo-box {
            width: 76px; height: 76px;
            background: #fff;
            padding: 7px;
            box-shadow: 0 0 0 3px rgba(200,160,75,.65), 0 14px 30px -10px rgba(0,0,0,.5);
            color: #0b1934;
            display: flex; align-items: center; justify-content: center;
            font-weight: 700; font-size: 1.2rem;
            border-radius: 18px;
            margin-bottom: 1.5rem;
        }
        .sfx-auth-brand h1 { font-size: 1.7rem; font-weight: 700; margin-bottom: .35rem; }
        .sfx-auth-brand p { color: var(--gold-400); font-size: .82rem; letter-spacing: .04em; margin-bottom: 2rem; }
        .sfx-brand-lines div { height: 3px; background: rgba(255,255,255,.15); border-radius: 2px; margin-bottom: 8px; }
        .sfx-brand-lines div:nth-child(1) { width: 70%; }
        .sfx-brand-lines div:nth-child(2) { width: 50%; }
        .sfx-brand-lines div:nth-child(3) { width: 30%; }

        .sfx-auth-form-panel {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #f9fafb;
            padding: 2rem;
        }
        .sfx-auth-card {
            width: 100%;
            max-width: 420px;
            animation: sfxFadeInUp .5s ease;
        }
        @keyframes sfxFadeInUp {
            from { opacity: 0; transform: translateY(14px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        .sfx-auth-card h4 { font-weight: 700; color: var(--navy-900); margin-bottom: .25rem; }
        .sfx-auth-card .sub { color: #6b7280; font-size: .88rem; margin-bottom: 1.25rem; }

        .sfx-role-note {
            background: #fff7e6;
            border: 1px solid #f0dca6;
            color: #8a6d00;
            font-size: .78rem;
            padding: .6rem .8rem;
            border-radius: .5rem;
            margin-bottom: 1.25rem;
        }

        .form-control:focus { border-color: var(--gold-500); box-shadow: 0 0 0 .2rem rgba(200,160,75,.18); }

        .sfx-toggle-eye {
            border: 1px solid #ced4da;
            border-left: none;
            background: #fff;
            color: #6b7280;
            cursor: pointer;
        }
        .sfx-toggle-eye:hover { color: var(--navy-900); }

        .btn-navy {
            background: var(--navy-900);
            border: none;
            color: #fff;
            font-weight: 600;
            transition: background .15s ease, transform .1s ease;
        }
        .btn-navy:hover { background: var(--navy-700); color: #fff; }
        .btn-navy:active { transform: scale(.98); }
        .btn-navy:disabled { opacity: .75; }

        .sfx-spinner {
            width: 16px; height: 16px;
            border: 2px solid rgba(255,255,255,.4);
            border-top-color: #fff;
            border-radius: 50%;
            display: inline-block;
            animation: sfxSpin .6s linear infinite;
            margin-right: .5rem;
            vertical-align: -2px;
        }
        @keyframes sfxSpin { to { transform: rotate(360deg); } }

        @media (max-width: 767.98px) {
            .sfx-auth-wrap { flex-direction: column; }
            .sfx-auth-brand {
                width: 100%;
                min-height: 170px;
                padding: 2rem 1.5rem;
            }
            .sfx-brand-lines { display: none; }
            .sfx-auth-form-panel { padding: 1.5rem; }
        }
    </style>
</head>
<body>

<div class="sfx-auth-wrap">
    <div class="sfx-auth-brand">
        <div class="sfx-logo-box">
                @if(file_exists(public_path('asset/images/smk-identitas.jpg')))
                    <img src="{{ asset('asset/images/smk-identitas.jpg') }}" alt="Logo SMK Negeri 5 Surakarta" style="width:100%;height:100%;object-fit:contain;">
                @else
                    SP
                @endif
            </div>
        <h1>SIPADU</h1>
        <p>SISTEM INFORMASI PEMINJAMAN<br>ALAT TERPADU</p>
        <div class="sfx-brand-lines">
            <div></div><div></div><div></div>
        </div>
    </div>

    <div class="sfx-auth-form-panel">
        <div class="sfx-auth-card">
            <h4>Buat Akun Baru</h4>
            <p class="sub">Daftar untuk mengajukan peminjaman alat</p>

            <div class="sfx-role-note">
                Akun yang kamu daftarkan lewat sini otomatis berperan sebagai <strong>Peminjam</strong>
                (Siswa/Guru/Staf). Akun Admin dan Petugas TU dibuatkan langsung oleh pengelola sistem.
            </div>

            <form method="POST" action="{{ route('register') }}" id="sfxRegisterForm">
                @csrf

                <div class="mb-3">
                    <label for="name" class="form-label small fw-semibold text-uppercase text-muted">Nama Lengkap</label>
                    <input id="name" type="text" name="name" value="{{ old('name') }}"
                           class="form-control @error('name') is-invalid @enderror"
                           required autofocus autocomplete="name">
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label small fw-semibold text-uppercase text-muted">Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}"
                           class="form-control @error('email') is-invalid @enderror"
                           required autocomplete="username">
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label small fw-semibold text-uppercase text-muted">Kata Sandi</label>
                    <div class="input-group">
                        <input id="password" type="password" name="password"
                               class="form-control @error('password') is-invalid @enderror"
                               required autocomplete="new-password">
                        <button class="btn sfx-toggle-eye" type="button" data-target="password" aria-label="Tampilkan kata sandi">
                            <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7z"/><circle cx="12" cy="12" r="3"/></svg>
                        </button>
                    </div>
                    @error('password')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="password_confirmation" class="form-label small fw-semibold text-uppercase text-muted">Konfirmasi Kata Sandi</label>
                    <div class="input-group">
                        <input id="password_confirmation" type="password" name="password_confirmation"
                               class="form-control" required autocomplete="new-password">
                        <button class="btn sfx-toggle-eye" type="button" data-target="password_confirmation" aria-label="Tampilkan kata sandi">
                            <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7z"/><circle cx="12" cy="12" r="3"/></svg>
                        </button>
                    </div>
                </div>

                <button type="submit" class="py-2 btn btn-navy w-100" id="sfxRegisterBtn">Daftar</button>
            </form>

            <p class="mt-3 mb-0 text-center small text-muted">
                Sudah punya akun? <a href="{{ route('login') }}">Masuk di sini</a>
            </p>
        </div>
    </div>
</div>

<script>
    document.querySelectorAll('.sfx-toggle-eye').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var input = document.getElementById(btn.getAttribute('data-target'));
            input.type = input.type === 'password' ? 'text' : 'password';
        });
    });

    document.getElementById('sfxRegisterForm').addEventListener('submit', function () {
        var btn = document.getElementById('sfxRegisterBtn');
        btn.disabled = true;
        btn.innerHTML = '<span class="sfx-spinner"></span> Memproses...';
    });
</script>
</body>
</html>
