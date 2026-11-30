<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Portal Nessly — Login</title>

    <link href="{{ asset('admin/vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet">

    <style>
        /* ============================================================
           RESET & VARIABLES
        ============================================================ */
        *, *::before, *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        :root {
            --bg-outer:       #060A12;
            --panel-right:    #0B111E;
            --surface-tab:    #141C2B;
            --input-bg:       #262E3D;
            --input-bg-focus: #2C3547;
            --border-subtle:  rgba(255, 255, 255, 0.08);
            --border-light:   rgba(255, 255, 255, 0.18);

            --primary:        #3B66F5;
            --primary-hover:  #2B54E6;
            --primary-glow:   rgba(59, 102, 245, 0.32);
            --accent-yellow:  #FACC15;
            --accent-cyan:    #38BDF8;
            --badge-blue-bg:  rgba(37, 99, 235, 0.16);
            --badge-blue-txt: #6EA8FE;

            --text-primary:   #FFFFFF;
            --text-secondary: #CBD5E1;
            --text-muted:     #94A3B8;
            --text-faint:     #64748B;

            --danger:         #F87171;
            --danger-bg:      rgba(239, 68, 68, 0.14);

            --radius-card:    22px;
            --radius-input:   12px;
            --radius-btn:     14px;
            --shadow-card:    0 28px 70px rgba(0, 0, 0, 0.72);
        }

        html, body {
            min-height: 100%;
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            background-color: var(--bg-outer);
            color: var(--text-primary);
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }

        /* ============================================================
           WRAPPER — konsisten di semua tinggi layar (termasuk mobile)
        ============================================================ */
        .login-wrapper {
            min-height: 100vh;
            min-height: 100dvh;
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: clamp(16px, 3vw, 32px);
            background: radial-gradient(circle at top, #10192C 0%, var(--bg-outer) 70%);
        }

        /* ============================================================
           MAIN CARD — rasio tetap terjaga dari tablet ke desktop
        ============================================================ */
        .login-card {
            display: flex;
            flex-direction: row;
            width: 100%;
            max-width: 960px;
            min-height: 610px;
            border-radius: var(--radius-card);
            overflow: hidden;
            box-shadow: var(--shadow-card);
            border: 1px solid var(--border-subtle);
            background-color: var(--panel-right);
        }

        /* ============================================================
           LEFT PANEL — branding sekolah & background foto
        ============================================================ */
        .left-panel {
            position: relative;
            width: 42%;
            flex-shrink: 0;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            align-items: center;
            padding: clamp(24px, 3.5vw, 36px) clamp(20px, 3vw, 32px);
            overflow: hidden;
            background-color: #131C2E;
        }

        /* Background foto */
        .left-panel::before {
            content: '';
            position: absolute;
            inset: 0;
            background: url("{{ asset('admin/img/bg_nessly.jpg') }}") center center / cover no-repeat;
            opacity: 0.28;
            z-index: 0;
        }

        /* Overlay navy gradient sesuai referensi */
        .left-panel::after {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(
                180deg,
                rgba(22, 34, 56, 0.78) 0%,
                rgba(15, 24, 42, 0.88) 55%,
                rgba(10, 16, 29, 0.96) 100%
            );
            z-index: 1;
        }

        .left-top,
        .left-center,
        .left-footer {
            position: relative;
            z-index: 2;
            width: 100%;
        }

        .left-top {
            display: flex;
            justify-content: center;
        }

        /* Pill badge SIA atas */
        .sia-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            background: rgba(59, 130, 246, 0.14);
            border: 1px solid rgba(96, 165, 250, 0.25);
            border-radius: 999px;
            padding: 8px 18px;
            font-size: 10.5px;
            font-weight: 700;
            letter-spacing: 0.9px;
            color: var(--badge-blue-txt);
            text-transform: uppercase;
            text-align: center;
            line-height: 1.3;
        }

        .left-center {
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            my: auto;
            padding: 20px 0;
        }

        /* Logo container squircle (kotak sudut membulat glassmorphism) */
        .school-logo-wrap {
            width: clamp(92px, 10vw, 114px);
            height: clamp(92px, 10vw, 114px);
            border-radius: 24px;
            background: linear-gradient(145deg, rgba(255, 255, 255, 0.16), rgba(255, 255, 255, 0.04));
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.22);
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 22px;
            box-shadow: 0 14px 32px rgba(0, 0, 0, 0.38);
        }

        .school-logo-wrap img {
            width: 74%;
            height: 74%;
            object-fit: contain;
        }

        /* Nama Sekolah */
        .school-name {
            font-size: clamp(22px, 2.6vw, 28px);
            font-weight: 800;
            letter-spacing: 0.6px;
            line-height: 1.22;
            color: #FFFFFF;
            text-transform: uppercase;
        }

        .school-name .city {
            display: block;
            color: var(--accent-yellow);
            font-size: clamp(19px, 2.2vw, 24px);
            font-weight: 800;
            letter-spacing: 2px;
            margin-top: 2px;
        }

        /* Garis gradien biru ke kuning */
        .left-divider {
            width: 72px;
            height: 3px;
            background: linear-gradient(90deg, var(--accent-cyan) 0%, var(--accent-yellow) 100%);
            border-radius: 999px;
            margin: 16px auto;
        }

        /* Motto */
        .school-motto {
            font-size: 11.5px;
            font-style: italic;
            font-weight: 500;
            color: rgba(255, 255, 255, 0.78);
            letter-spacing: 0.8px;
            line-height: 1.55;
            text-transform: uppercase;
            max-width: 240px;
        }

        /* Footer kiri dua sisi */
        .left-footer {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 12px;
            font-size: 11px;
            line-height: 1.4;
            color: rgba(255, 255, 255, 0.42);
            padding-top: 12px;
        }

        .left-footer-right {
            text-align: right;
        }

        /* ============================================================
           RIGHT PANEL — form login
        ============================================================ */
        .right-panel {
            flex: 1;
            background: var(--panel-right);
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: clamp(28px, 4.5vw, 48px) clamp(24px, 4.5vw, 52px);
            border-left: 1px solid var(--border-subtle);
        }

        /* Top badge Portal Admin */
        .top-portal-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            align-self: flex-start;
            background: var(--badge-blue-bg);
            border: 1px solid rgba(59, 130, 246, 0.32);
            color: var(--badge-blue-txt);
            padding: 7px 14px;
            border-radius: 999px;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.8px;
            text-transform: uppercase;
            margin-bottom: 16px;
        }

        /* Segmented Role Tabs (Admin | Guru | Siswa) */
        .role-switcher {
            display: inline-flex;
            align-items: center;
            align-self: flex-start;
            background: var(--surface-tab);
            border: 1px solid var(--border-subtle);
            border-radius: 14px;
            padding: 4px;
            gap: 4px;
            margin-bottom: 24px;
            max-width: 100%;
        }

        .role-item {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            padding: 8px 14px;
            border-radius: 10px;
            font-size: 12.5px;
            font-weight: 600;
            color: var(--text-muted);
            text-decoration: none;
            white-space: nowrap;
            transition: all 0.2s ease;
            user-select: none;
        }

        .role-item.active {
            background: var(--primary);
            color: #FFFFFF;
            box-shadow: 0 4px 14px var(--primary-glow);
        }

        .role-item:not(.active):hover {
            color: var(--text-primary);
            background: rgba(255, 255, 255, 0.04);
        }

        /* Heading & Subheading */
        .form-heading {
            font-size: clamp(24px, 3vw, 31px);
            font-weight: 800;
            line-height: 1.18;
            color: var(--text-primary);
            margin-bottom: 8px;
        }

        .form-subheading {
            font-size: 13.5px;
            color: var(--text-muted);
            margin-bottom: 24px;
            line-height: 1.5;
        }

        /* Form Group & Label */
        .field-group {
            margin-bottom: 18px;
        }

        .field-label {
            display: block;
            font-size: 11.5px;
            font-weight: 700;
            letter-spacing: 0.7px;
            text-transform: uppercase;
            color: var(--text-secondary);
            margin-bottom: 8px;
        }

        /* Input Wrapper & Input Field */
        .input-wrap {
            position: relative;
            width: 100%;
        }

        .field-input {
            width: 100%;
            height: 48px;
            padding: 0 16px 0 44px;
            border-radius: var(--radius-input);
            border: 1px solid var(--border-subtle);
            background-color: var(--input-bg);
            color: var(--text-primary);
            font-size: 14.5px;
            outline: none;
            transition: border-color 0.2s ease, background-color 0.2s ease, box-shadow 0.2s ease;
        }

        .field-input::placeholder {
            color: rgba(255, 255, 255, 0.35);
        }

        .field-input:focus {
            background-color: var(--input-bg-focus);
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(59, 102, 245, 0.18);
        }

        .field-input.has-toggle {
            padding-right: 46px;
        }

        .field-input.is-invalid {
            border-color: var(--danger) !important;
            box-shadow: 0 0 0 3px rgba(248, 113, 113, 0.16) !important;
        }

        .input-icon {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-muted);
            font-size: 14px;
            pointer-events: none;
        }

        /* Toggle Password */
        .toggle-pw {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            width: 32px;
            height: 32px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: transparent;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            color: var(--text-muted);
            font-size: 14px;
            transition: color 0.2s, background 0.2s;
        }

        .toggle-pw:hover {
            color: var(--text-primary);
            background: rgba(255, 255, 255, 0.06);
        }

        /* Validation & Alert */
        .invalid-msg {
            font-size: 12px;
            color: var(--danger);
            margin-top: 6px;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .alert-error {
            background: var(--danger-bg);
            border: 1px solid rgba(248, 113, 113, 0.35);
            border-radius: var(--radius-input);
            padding: 12px 14px;
            font-size: 13px;
            color: #FCA5A5;
            margin-bottom: 18px;
            display: flex;
            align-items: flex-start;
            gap: 10px;
            line-height: 1.45;
        }

        /* Checkbox Ingat Saya */
        .remember-row {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 22px;
            cursor: pointer;
        }

        .remember-row input[type="checkbox"] {
            appearance: none;
            -webkit-appearance: none;
            width: 18px;
            height: 18px;
            border-radius: 5px;
            background-color: #FFFFFF;
            border: 1px solid rgba(255, 255, 255, 0.3);
            cursor: pointer;
            position: relative;
            flex-shrink: 0;
            transition: background-color 0.15s ease, border-color 0.15s ease;
        }

        .remember-row input[type="checkbox"]:checked {
            background-color: var(--primary);
            border-color: var(--primary);
        }

        .remember-row input[type="checkbox"]:checked::after {
            content: '';
            position: absolute;
            left: 5px;
            top: 2px;
            width: 5px;
            height: 9px;
            border: solid #FFFFFF;
            border-width: 0 2px 2px 0;
            transform: rotate(45deg);
        }

        .remember-label {
            font-size: 13px;
            color: var(--text-secondary);
            user-select: none;
        }

        /* Button Login */
        .btn-login {
            width: 100%;
            min-height: 50px;
            padding: 12px 20px;
            border-radius: var(--radius-btn);
            border: none;
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-hover) 100%);
            color: #FFFFFF;
            font-size: 14.5px;
            font-weight: 700;
            letter-spacing: 0.3px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            box-shadow: 0 10px 24px var(--primary-glow);
            transition: transform 0.15s ease, box-shadow 0.2s ease, filter 0.2s ease;
        }

        .btn-login:hover:not(:disabled) {
            filter: brightness(1.07);
            transform: translateY(-1px);
            box-shadow: 0 14px 28px rgba(59, 102, 245, 0.42);
        }

        .btn-login:active:not(:disabled) {
            transform: translateY(0);
        }

        .btn-login:disabled {
            opacity: 0.75;
            cursor: not-allowed;
        }

        /* Divider & Forgot Link */
        .form-divider {
            border: none;
            border-top: 1px solid var(--border-subtle);
            margin: 22px 0 18px;
        }

        .forgot-link {
            text-align: center;
            font-size: 13px;
        }

        .forgot-link a {
            color: var(--text-secondary);
            text-decoration: underline;
            text-underline-offset: 4px;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            gap: 7px;
            transition: color 0.2s ease;
        }

        .forgot-link a:hover {
            color: #FFFFFF;
        }

        .forgot-link a i {
            color: var(--text-primary);
            font-size: 12px;
        }

        /* Footer Kanan */
        .right-footer {
            margin-top: 22px;
            font-size: 11.5px;
            color: var(--text-faint);
            text-align: center;
            line-height: 1.5;
        }

        /* ============================================================
           RESPONSIVE BREAKPOINTS — konsisten di semua ukuran layar
        ============================================================ */

        /* Tablet (768px - 991px) */
        @media (max-width: 991px) and (min-width: 768px) {
            .login-card {
                max-width: 820px;
                min-height: 580px;
            }
            .left-panel {
                width: 40%;
                padding: 28px 20px;
            }
            .right-panel {
                padding: 32px 28px;
            }
            .role-item {
                padding: 7px 11px;
                font-size: 12px;
            }
        }

        /* Mobile (< 768px) */
        @media (max-width: 767px) {
            .login-wrapper {
                padding: 16px 14px;
                align-items: flex-start;
            }

            .login-card {
                flex-direction: column;
                max-width: 460px;
                min-height: unset;
                margin: auto;
            }

            .left-panel {
                width: 100%;
                padding: 26px 20px 22px;
                gap: 16px;
            }

            .sia-badge {
                padding: 6px 14px;
                font-size: 10px;
            }

            .left-center {
                padding: 4px 0;
            }

            .school-logo-wrap {
                width: 80px;
                height: 80px;
                border-radius: 20px;
                margin-bottom: 14px;
            }

            .school-name {
                font-size: 20px;
            }

            .school-name .city {
                font-size: 18px;
            }

            .left-divider {
                width: 56px;
                margin: 12px auto;
            }

            .school-motto {
                font-size: 10.5px;
                max-width: 260px;
            }

            .left-footer {
                padding-top: 6px;
                font-size: 10.5px;
            }

            .right-panel {
                border-left: none;
                border-top: 1px solid var(--border-subtle);
                padding: 26px 20px 28px;
            }

            .role-switcher {
                width: 100%;
                display: flex;
            }

            .role-item {
                flex: 1;
                padding: 8px 8px;
                font-size: 12px;
            }

            /* Cegah auto-zoom pada input iOS Safari */
            .field-input {
                font-size: 16px;
            }
        }

        /* Layar sangat kecil (< 360px) */
        @media (max-width: 359px) {
            .role-item {
                padding: 7px 6px;
                font-size: 11px;
                gap: 4px;
            }
        }

        /* Layar desktop besar (>= 1440px) */
        @media (min-width: 1440px) {
            .login-card {
                max-width: 1020px;
                min-height: 640px;
            }
        }
    </style>
</head>

<body>
<div class="login-wrapper">
    <div class="login-card">

        {{-- ===================== PANEL KIRI: BRANDING ===================== --}}
        <div class="left-panel">
            <div class="left-top">
                <div class="sia-badge">
                    <i class="fas fa-graduation-cap"></i>
                    <span>Sistem Informasi Akademik</span>
                </div>
            </div>

            <div class="left-center">
                <div class="school-logo-wrap">
                    <img src="{{ asset('admin/img/logo_nessly.png') }}" alt="Logo SMA Negeri 1 Sliyeg">
                </div>

                <div class="school-name">
                    SMA Negeri 1
                    <span class="city">SLIYEG</span>
                </div>

                <div class="left-divider"></div>

                <div class="school-motto">
                    "Udyoga Vinayasca Kamadugha"
                </div>
            </div>

            <div class="left-footer">
                <div>Portal Nessly v2.5</div>
                <div class="left-footer-right">&copy; 2026 SMAN 1 Sliyeg</div>
            </div>
        </div>
        {{-- ===================== END PANEL KIRI ===================== --}}

        {{-- ===================== PANEL KANAN: FORM ===================== --}}
        <div class="right-panel">

            {{-- Badge Portal Admin --}}
            <div class="top-portal-badge">
                <i class="fas fa-shield-alt"></i>
                <span>Portal Admin</span>
            </div>

            {{-- Segmented Role Tabs (Admin | Siswa) --}}
            <div class="role-switcher" role="tablist" aria-label="Pilih Peran Login">
                <a href="{{ route('admin.login.form') }}" class="role-item active" aria-current="page">
                    <i class="fas fa-user-shield"></i>
                    <span>Admin / Guru</span>
                </a>
                <a href="{{ route('siswa.login.form') }}" class="role-item">
                    <i class="fas fa-user-graduate"></i>
                    <span>Siswa</span>
                </a>
            </div>

            {{-- Heading --}}
            <h1 class="form-heading">Selamat Datang! 👋</h1>
            <p class="form-subheading">Masukkan alamat email dan kata sandi admin Anda.</p>

            {{-- Alert error global --}}
            @if(session('error'))
                <div class="alert-error">
                    <i class="fas fa-exclamation-circle" style="margin-top:2px;flex-shrink:0"></i>
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            {{-- FORM LOGIN --}}
            <form method="POST" action="{{ route('admin.login') }}" id="loginForm">
                @csrf

                {{-- EMAIL --}}
                <div class="field-group">
                    <label class="field-label" for="email">Alamat Email</label>
                    <div class="input-wrap">
                        <i class="fas fa-envelope input-icon"></i>
                        <input
                            id="email"
                            type="email"
                            name="email"
                            class="field-input @error('email') is-invalid @enderror"
                            placeholder="admin@sman1sliyeg.sch.id"
                            value="{{ old('email') }}"
                            autocomplete="email"
                            required
                            autofocus>
                    </div>
                    @error('email')
                        <div class="invalid-msg">
                            <i class="fas fa-exclamation-circle"></i>
                            <span>{{ $message }}</span>
                        </div>
                    @enderror
                </div>

                {{-- KATA SANDI --}}
                <div class="field-group">
                    <label class="field-label" for="password">Kata Sandi</label>
                    <div class="input-wrap">
                        <i class="fas fa-lock input-icon"></i>
                        <input
                            id="password"
                            type="password"
                            name="password"
                            class="field-input has-toggle @error('password') is-invalid @enderror"
                            placeholder="••••••••••"
                            autocomplete="current-password"
                            required>
                        <button type="button" class="toggle-pw" id="togglePw" aria-label="Tampilkan kata sandi">
                            <i class="fas fa-eye" id="togglePwIcon"></i>
                        </button>
                    </div>
                    @error('password')
                        <div class="invalid-msg">
                            <i class="fas fa-exclamation-circle"></i>
                            <span>{{ $message }}</span>
                        </div>
                    @enderror
                </div>

                {{-- INGAT SAYA --}}
                <label class="remember-row" for="remember">
                    <input type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                    <span class="remember-label">Ingat Saya di Perangkat Ini</span>
                </label>

                {{-- TOMBOL LOGIN --}}
                <button type="submit" class="btn-login" id="loginBtn">
                    <span id="loginBtnText">Login Sebagai Admin</span>
                    <i class="fas fa-arrow-right" id="loginBtnIcon"></i>
                    <span id="loginSpinner" style="display:none">
                        <i class="fas fa-circle-notch fa-spin"></i>
                    </span>
                </button>
            </form>

            <hr class="form-divider">

            {{-- LUPA KATA SANDI --}}
            <div class="forgot-link">
                <a href="{{ route('admin.password.email.form') }}">
                    <i class="fas fa-key"></i>
                    <span>Lupa Kata Sandi?</span>
                </a>
            </div>

            {{-- Footer Kanan --}}
            <div class="right-footer">
                SMA Negeri 1 Sliyeg &bull; Portal Akademik Terpadu
            </div>

        </div>
        {{-- ===================== END PANEL KANAN ===================== --}}

    </div>
</div>

{{-- Scripts --}}
<script src="{{ asset('admin/vendor/jquery/jquery.min.js') }}"></script>
<script src="{{ asset('admin/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>

<script>
    // Toggle password visibility
    document.getElementById('togglePw').addEventListener('click', function () {
        const pw   = document.getElementById('password');
        const icon = document.getElementById('togglePwIcon');
        const show = pw.type === 'password';
        pw.type = show ? 'text' : 'password';
        icon.classList.toggle('fa-eye', !show);
        icon.classList.toggle('fa-eye-slash', show);
    });

    // Loading state saat form disubmit
    document.getElementById('loginForm').addEventListener('submit', function () {
        const btn     = document.getElementById('loginBtn');
        const txtEl   = document.getElementById('loginBtnText');
        const iconEl  = document.getElementById('loginBtnIcon');
        const spinner = document.getElementById('loginSpinner');

        btn.disabled          = true;
        txtEl.textContent     = 'Memproses...';
        iconEl.style.display  = 'none';
        spinner.style.display = 'inline-flex';
    });
</script>

</body>
</html>