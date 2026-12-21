<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login | School Management</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: #f1f5f9;
            color: #172554;
            min-height: 100vh;
        }

        .login-page {
            display: grid;
            grid-template-columns: 1fr 1fr;
            min-height: 100vh;
        }

        /* LEFT SIDE */

        .welcome-panel {
            position: relative;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 48px 9%;
            background: linear-gradient(
                145deg,
                #14264b 0%,
                #1e3a8a 55%,
                #2563eb 100%
            );
            color: white;
        }

        .welcome-panel::before {
            content: '';
            position: absolute;
            width: 420px;
            height: 420px;
            border-radius: 50%;
            background: rgba(96, 165, 250, .15);
            top: -180px;
            right: -180px;
        }

        .welcome-panel::after {
            content: '';
            position: absolute;
            width: 350px;
            height: 350px;
            border: 60px solid rgba(255, 255, 255, .05);
            border-radius: 50%;
            bottom: -150px;
            left: -120px;
        }

        .brand {
            position: relative;
            z-index: 1;
        }

        .brand h2 {
            font-size: 25px;
            font-weight: 800;
            letter-spacing: -1px;
        }

        .brand p {
            font-size: 13px;
            color: #bfdbfe;
            margin-top: 4px;
        }

        .welcome-content {
            position: relative;
            z-index: 1;
            max-width: 520px;
            padding: 50px 0;
        }

        .welcome-tag {
            display: inline-block;
            padding: 8px 15px;
            border: 1px solid rgba(255, 255, 255, .25);
            background: rgba(255, 255, 255, .1);
            border-radius: 30px;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 1px;
            margin-bottom: 24px;
        }

        .welcome-content h1 {
            font-size: clamp(36px, 4.2vw, 60px);
            font-weight: 800;
            line-height: 1.15;
            letter-spacing: -2px;
            margin-bottom: 20px;
        }

        .welcome-content p {
            color: #dbeafe;
            font-size: 16px;
            line-height: 1.8;
        }

        .panel-footer {
            position: relative;
            z-index: 1;
            color: #bfdbfe;
            font-size: 12px;
        }

        /* RIGHT SIDE */

        .form-panel {
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            position: relative;
            background: #ffffff;
            padding: 80px 35px;
        }

        .back-link {
            position: absolute;
            top: 35px;
            right: 40px;
            color: #64748b;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
            transition: color .2s;
        }

        .back-link:hover {
            color: #2563eb;
        }

        .login-card {
            width: 100%;
            max-width: 420px;
        }

        .login-heading {
            margin-bottom: 32px;
        }

        .login-heading h1 {
            font-size: 36px;
            font-weight: 800;
            letter-spacing: -1.5px;
            margin-bottom: 10px;
        }

        .login-heading p {
            color: #64748b;
            font-size: 15px;
            line-height: 1.7;
        }

        /* FORM */

        .form-group {
            margin-bottom: 22px;
        }

        .form-group label {
            display: block;
            font-size: 14px;
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 9px;
        }

        .input-wrapper {
            position: relative;
        }

        .form-input {
            width: 100%;
            height: 52px;
            padding: 0 16px;
            border: 1.5px solid #cbd5e1;
            border-radius: 12px;
            background: #f8fafc;
            color: #172554;
            font-family: inherit;
            font-size: 15px;
            outline: none;
            transition: .2s;
        }

        .form-input:focus {
            border-color: #2563eb;
            background: white;
            box-shadow: 0 0 0 4px rgba(37, 99, 235, .1);
        }

        .form-input::placeholder {
            color: #94a3b8;
        }

        .password-input {
            padding-right: 55px;
        }

        .toggle-password {
            position: absolute;
            top: 50%;
            right: 15px;
            transform: translateY(-50%);
            border: none;
            background: transparent;
            color: #64748b;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .toggle-password:hover {
            color: #2563eb;
        }

        .toggle-password svg {
            width: 21px;
            height: 21px;
        }

        .form-options {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            margin-bottom: 26px;
        }

        .remember {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 13px;
            color: #475569;
            cursor: pointer;
        }

        .remember input {
            width: 17px;
            height: 17px;
            accent-color: #2563eb;
        }

        .forgot-link {
            color: #2563eb;
            font-size: 13px;
            font-weight: 700;
            text-decoration: none;
        }

        .forgot-link:hover {
            text-decoration: underline;
        }

        .login-button {
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            padding: 15px 20px;
            border: none;
            border-radius: 12px;
            background: linear-gradient(
                110deg,
                #1e40af,
                #2563eb
            );
            color: white;
            font-family: inherit;
            font-size: 15px;
            font-weight: 700;
            cursor: pointer;
            box-shadow: 0 8px 20px rgba(37, 99, 235, .2);
            transition: .2s;
        }

        .login-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 24px rgba(37, 99, 235, .3);
        }

        .error-message {
            color: #dc2626;
            font-size: 13px;
            margin-top: 7px;
        }

        .status-message {
            padding: 12px 15px;
            background: #dcfce7;
            color: #166534;
            border-radius: 10px;
            font-size: 14px;
            margin-bottom: 20px;
        }

        .form-footer {
            margin-top: 28px;
            padding-top: 22px;
            border-top: 1px solid #e2e8f0;
            text-align: center;
            font-size: 12px;
            color: #94a3b8;
        }

        a:focus-visible,
        button:focus-visible,
        input:focus-visible {
            outline: 3px solid #60a5fa;
            outline-offset: 3px;
        }

        /* RESPONSIVE */

        @media (max-width: 900px) {
            .login-page {
                grid-template-columns: 1fr;
            }

            .welcome-panel {
                padding: 24px 6%;
            }

            .welcome-content,
            .panel-footer {
                display: none;
            }

            .form-panel {
                min-height: calc(100vh - 90px);
                padding: 80px 25px 40px;
            }

            .back-link {
                top: 22px;
                right: 25px;
            }
        }

        @media (max-width: 480px) {
            .brand h2 {
                font-size: 20px;
            }

            .login-heading h1 {
                font-size: 30px;
            }

            .form-options {
                flex-wrap: wrap;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            * {
                transition: none !important;
            }
        }
    </style>
</head>

<body>

<div class="login-page">

    {{-- LEFT PANEL --}}
    <aside class="welcome-panel">

        <div class="brand">
            <h2>School Management</h2>
            <p>Sistem Informasi Sekolah</p>
        </div>

        <div class="welcome-content">

            <h1>
                Selamat Datang Kembali.
            </h1>

            <p>
                Akses sistem informasi sekolah untuk
                mengelola data guru, kelas, siswa,
                dan laporan dalam satu platform.
            </p>

        </div>

        <div class="panel-footer">
            &copy; {{ date('Y') }} School Management
        </div>

    </aside>

    {{-- RIGHT PANEL --}}
    <main class="form-panel">

        <a href="{{ url('/') }}" class="back-link">
            &larr; Kembali ke Beranda
        </a>

        <div class="login-card">

            <div class="login-heading">
                <h1>Login</h1>

                <p>
                    Masukkan email dan password untuk
                    mengakses dashboard sekolah.
                </p>
            </div>

            {{-- SESSION STATUS --}}
            @if (session('status'))
                <div class="status-message">
                    {{ session('status') }}
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}">

                @csrf

                {{-- EMAIL --}}
                <div class="form-group">

                    <label for="email">
                        Email
                    </label>

                    <input
                        id="email"
                        class="form-input"
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="Masukkan email"
                        required
                        autofocus
                        autocomplete="username"
                    >

                    @error('email')
                        <p class="error-message">
                            {{ $message }}
                        </p>
                    @enderror

                </div>

                {{-- PASSWORD --}}
                <div class="form-group">

                    <label for="password">
                        Password
                    </label>

                    <div class="input-wrapper">

                        <input
                            id="password"
                            class="form-input password-input"
                            type="password"
                            name="password"
                            placeholder="Masukkan password"
                            required
                            autocomplete="current-password"
                        >

                        <button
                            type="button"
                            class="toggle-password"
                            id="togglePassword"
                            aria-label="Tampilkan password"
                            aria-pressed="false"
                        >
                            <svg
                                xmlns="http://www.w3.org/2000/svg"
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="2"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                aria-hidden="true"
                            >
                                <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z"/>
                                <circle cx="12" cy="12" r="3"/>
                            </svg>
                        </button>

                    </div>

                    @error('password')
                        <p class="error-message">
                            {{ $message }}
                        </p>
                    @enderror

                </div>

                {{-- REMEMBER & FORGOT PASSWORD --}}
                <div class="form-options">

                    <label class="remember">

                        <input
                            type="checkbox"
                            name="remember"
                            value="1"
                            {{ old('remember') ? 'checked' : '' }}
                        >

                        Remember me

                    </label>

                    @if (Route::has('password.request'))

                        <a
                            href="{{ route('password.request') }}"
                            class="forgot-link"
                        >
                            Lupa password?
                        </a>

                    @endif

                </div>

                {{-- LOGIN BUTTON --}}
                <button type="submit" class="login-button">

                    Masuk ke Dashboard

                    <svg
                        width="20"
                        height="20"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        aria-hidden="true"
                    >
                        <path d="M5 12h14M13 6l6 6-6 6"/>
                    </svg>

                </button>

            </form>

            <div class="form-footer">
                School Management System
            </div>

        </div>

    </main>

</div>

<script>
    const passwordInput = document.getElementById('password');
    const togglePassword = document.getElementById('togglePassword');

    togglePassword.addEventListener('click', function () {
        const showPassword = passwordInput.type === 'password';

        passwordInput.type = showPassword ? 'text' : 'password';

        togglePassword.setAttribute(
            'aria-label',
            showPassword ? 'Sembunyikan password' : 'Tampilkan password'
        );

        togglePassword.setAttribute(
            'aria-pressed',
            String(showPassword)
        );
    });
</script>

</body>
</html>