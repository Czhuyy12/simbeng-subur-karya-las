<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - SIMBENG | SUBUR KARYA LAS</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        :root {
            --primary: #a71920;
            --primary-dark: #7d1117;
            --weld-amber: #d97706;
            --steel-dark: #1e1d22;
            --stage-bg: #e7e9ee;
            --ink: #1e293b;
            --muted: #64748b;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
            background:
                linear-gradient(135deg, rgba(30, 29, 34, 0.04) 0%, transparent 45%),
                linear-gradient(315deg, rgba(167, 25, 32, 0.06) 0%, transparent 45%),
                var(--stage-bg);
            color: var(--ink);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px 16px;
            -webkit-font-smoothing: antialiased;
        }

        .auth-stage {
            position: relative;
            width: 100%;
            max-width: 980px;
            min-height: 550px;
            background-color: #ffffff;
            /* Grid teknis halus ala blueprint / bengkel */
            background-image:
                linear-gradient(to right, rgba(148, 163, 184, 0.08) 1px, transparent 1px),
                linear-gradient(to bottom, rgba(148, 163, 184, 0.08) 1px, transparent 1px);
            background-size: 28px 28px;
            border-radius: 22px;
            border: 1px solid rgba(30, 41, 59, 0.08);
            box-shadow:
                0 22px 54px rgba(15, 23, 42, 0.11),
                0 4px 12px rgba(15, 23, 42, 0.05);
            overflow: hidden;
            display: flex;
            align-items: center;
        }

        /* Strip aksen industri di sisi kiri & kanan card */
        .steel-bar-left {
            position: absolute;
            top: 0;
            left: 0;
            bottom: 0;
            width: 10px;
            background: linear-gradient(180deg, var(--steel-dark) 0%, var(--primary) 65%, var(--weld-amber) 100%);
            z-index: 4;
        }

        .curve-layer {
            position: absolute;
            inset: 0;
            pointer-events: none;
            z-index: 1;
        }

        .curve-left-dark {
            position: absolute;
            left: -115px;
            bottom: -125px;
            width: 360px;
            height: 380px;
            background: var(--steel-dark);
            border-radius: 48% 52% 40% 60% / 54% 44% 56% 46%;
        }

        .curve-left-maroon {
            position: absolute;
            left: -55px;
            bottom: -155px;
            width: 300px;
            height: 270px;
            background: var(--primary);
            border-radius: 56% 44% 46% 54% / 45% 58% 42% 55%;
            opacity: 0.92;
        }

        .hazard-corner {
            position: absolute;
            right: -40px;
            bottom: -40px;
            width: 210px;
            height: 210px;
            border-radius: 36px;
            transform: rotate(18deg);
            background: repeating-linear-gradient(
                -45deg,
                rgba(217, 119, 6, 0.12),
                rgba(217, 119, 6, 0.12) 10px,
                rgba(30, 29, 34, 0.05) 10px,
                rgba(30, 29, 34, 0.05) 20px
            );
        }

        .curve-right-soft {
            position: absolute;
            right: -120px;
            top: -90px;
            width: 330px;
            height: 440px;
            background: rgba(241, 245, 249, 0.85);
            border-radius: 62% 38% 50% 50% / 40% 56% 44% 60%;
        }

        .top-strip {
            position: absolute;
            top: 0;
            left: 10px;
            right: 0;
            padding: 24px 34px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            z-index: 4;
        }

        .brand-mark {
            text-decoration: none;
            display: inline-block;
        }

        .brand-mark-title {
            font-weight: 800;
            font-size: 15px;
            letter-spacing: 0.04em;
            color: var(--ink);
            line-height: 1.2;
            display: block;
        }

        .brand-mark-sub {
            font-size: 11.5px;
            color: var(--muted);
            display: block;
            margin-top: 2px;
        }

        .top-tag {
            font-size: 12px;
            font-weight: 600;
            color: #334155;
            background: rgba(255, 255, 255, 0.9);
            border: 1px solid #cbd5e1;
            padding: 5px 12px;
            border-radius: 999px;
        }

        .form-container {
            position: relative;
            z-index: 3;
            width: 100%;
            max-width: 390px;
            margin: 68px auto 44px;
            padding: 0 20px;
        }

        .greet-small {
            font-size: 20px;
            font-weight: 500;
            color: #334155;
            margin-bottom: 2px;
        }

        .greet-main {
            font-size: 26px;
            font-weight: 800;
            color: var(--ink);
            letter-spacing: -0.02em;
            margin-bottom: 6px;
        }

        .greet-line {
            width: 44px;
            height: 3px;
            border-radius: 999px;
            background: linear-gradient(90deg, var(--primary), var(--weld-amber));
            margin-bottom: 12px;
        }

        .greet-desc {
            font-size: 13px;
            color: var(--muted);
            margin-bottom: 24px;
        }

        .field-group {
            margin-bottom: 20px;
        }

        .field-label {
            display: block;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: #475569;
            margin-bottom: 6px;
        }

        .underline-input {
            width: 100%;
            border: none;
            border-bottom: 1.5px solid #cbd5e1;
            background: rgba(255, 255, 255, 0.7);
            padding: 8px 48px 8px 0;
            font-size: 14px;
            color: var(--ink);
            transition: border-color 0.2s ease;
        }

        .underline-input::placeholder {
            color: #94a3b8;
            font-size: 13px;
        }

        .underline-input:focus {
            outline: none;
            border-bottom-color: var(--primary);
        }

        .pass-wrap {
            position: relative;
        }

        .eye-btn {
            position: absolute;
            right: 0;
            top: 50%;
            transform: translateY(-50%);
            background: transparent;
            border: none;
            color: #64748b;
            cursor: pointer;
            padding: 4px 6px;
            font-size: 12px;
            font-weight: 700;
        }

        .eye-btn:hover {
            color: var(--primary);
        }

        .btn-weld-login {
            margin-top: 10px;
            width: 168px;
            padding: 11px 22px;
            border: none;
            border-radius: 8px;
            background: var(--primary);
            color: #ffffff;
            font-size: 12.5px;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            cursor: pointer;
            box-shadow: 0 8px 18px rgba(167, 25, 32, 0.22);
            transition: background-color 0.16s ease, transform 0.16s ease;
        }

        .btn-weld-login:hover {
            background: var(--primary-dark);
            transform: translateY(-1px);
        }

        .bottom-note {
            margin-top: 30px;
            font-size: 12px;
            color: var(--muted);
        }

        .bottom-note span {
            color: var(--primary);
            font-weight: 600;
        }

        @media (max-width: 767.98px) {
            .auth-stage {
                min-height: auto;
                border-radius: 18px;
            }

            .steel-bar-left {
                width: 6px;
            }

            .top-strip {
                position: static;
                padding: 20px 20px 0 22px;
                flex-wrap: wrap;
                gap: 8px;
            }

            .curve-right-soft,
            .hazard-corner {
                display: none;
            }

            .form-container {
                margin: 24px auto 32px;
            }

            .btn-weld-login {
                width: 100%;
            }
        }
    </style>
</head>
<body>

<div class="auth-stage">
    <div class="steel-bar-left" aria-hidden="true"></div>

    <div class="curve-layer" aria-hidden="true">
        <div class="curve-left-dark"></div>
        <div class="curve-left-maroon"></div>
        <div class="curve-right-soft"></div>
        <div class="hazard-corner"></div>
    </div>

    <div class="top-strip">
        <a href="{{ url('/') }}" class="brand-mark">
            <span class="brand-mark-title">SUBUR KARYA LAS</span>
            <span class="brand-mark-sub">Sistem SIMBENG</span>
        </a>
        <span class="top-tag">Manajemen Proyek &amp; RAB</span>
    </div>

    <div class="form-container">
        <div class="greet-small">Halo,</div>
        <h1 class="greet-main">Selamat Datang</h1>
        <div class="greet-line"></div>
        <p class="greet-desc">Masuk untuk mengelola proyek, RAB, dan jadwal bengkel las.</p>

        @if ($errors->any())
            <div class="alert alert-danger py-2 px-3 mb-3" style="border-radius: 8px; font-size: 12.5px;">
                {{ $errors->first() }}
            </div>
        @endif

        @if (session('status'))
            <div class="alert alert-success py-2 px-3 mb-3" style="border-radius: 8px; font-size: 12.5px;">
                {{ session('status') }}
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div class="field-group">
                <label for="email" class="field-label">Email</label>
                <input id="email"
                       type="email"
                       name="email"
                       value="{{ old('email', 'admin@simbeng.com') }}"
                       required
                       autofocus
                       autocomplete="username"
                       class="underline-input"
                       placeholder="Masukkan email akun Anda">
            </div>

            <div class="field-group">
                <label for="password" class="field-label">Password</label>
                <div class="pass-wrap">
                    <input id="password"
                           type="password"
                           name="password"
                           required
                           autocomplete="current-password"
                           class="underline-input"
                           placeholder="Masukkan password Anda">
                    <button type="button"
                            class="eye-btn"
                            id="togglePasswordBtn"
                            aria-label="Tampilkan atau sembunyikan password">
                        Lihat
                    </button>
                </div>
            </div>

            <button type="submit" class="btn-weld-login">
                Login
            </button>
        </form>
    </div>

</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const btn = document.getElementById('togglePasswordBtn');
        const input = document.getElementById('password');
        if (btn && input) {
            btn.addEventListener('click', function () {
                const hidden = input.getAttribute('type') === 'password';
                input.setAttribute('type', hidden ? 'text' : 'password');
                btn.textContent = hidden ? 'Sembunyi' : 'Lihat';
            });
        }
    });
</script>

</body>
</html>