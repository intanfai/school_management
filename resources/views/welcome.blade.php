<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>School Management | Sistem Informasi Sekolah</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        :root {
            --primary: #2563eb;
            --navy: #14264b;
            --muted: #64748b;
            --border: #e2e8f0;
            --background: #f8fafc;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: var(--background);
            color: var(--navy);
            line-height: 1.6;
        }

        a {
            text-decoration: none;
        }

        .container {
            width: min(1240px, 90%);
            margin: 0 auto;
        }

        .icon {
            width: 22px;
            height: 22px;
            fill: none;
            stroke: currentColor;
            stroke-width: 1.8;
            stroke-linecap: round;
            stroke-linejoin: round;
            flex-shrink: 0;
        }

        /* NAVBAR */

        .navbar {
            background: rgba(255, 255, 255, .95);
            border-bottom: 1px solid var(--border);
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .nav-inner {
            min-height: 82px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
        }

        .brand h2 {
            font-size: 23px;
            font-weight: 800;
            letter-spacing: -1px;
            line-height: 1.3;
        }

        .brand p {
            font-size: 12px;
            color: var(--muted);
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 28px;
        }

        .nav-links > a:not(.btn-primary) {
            color: #475569;
            font-size: 14px;
            font-weight: 600;
            transition: color .2s;
        }

        .nav-links > a:hover {
            color: var(--primary);
        }

        .btn-primary {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            background: var(--primary);
            color: white;
            padding: 13px 23px;
            border-radius: 12px;
            font-size: 14px;
            font-weight: 700;
            box-shadow: 0 6px 16px rgba(37, 99, 235, .2);
            transition: .2s ease;
        }

        .btn-primary:hover {
            background: #1d4ed8;
            color: white !important;
            transform: translateY(-2px);
        }

        /* HERO */

        .hero {
            position: relative;
            overflow: hidden;
            background:
                radial-gradient(
                    ellipse at 85% 35%,
                    #dbeafe 0%,
                    transparent 45%
                ),
                linear-gradient(135deg, #ffffff, #eff6ff 70%, #f0f9ff);
            border-bottom: 1px solid var(--border);
        }

        .hero-inner {
            display: grid;
            grid-template-columns: 1fr 1fr;
            align-items: center;
            gap: 60px;
            padding: 85px 0 95px;
            min-height: 550px;
        }

        .hero-content {
            position: relative;
            z-index: 2;
        }

        .eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            padding: 7px 15px;
            border-radius: 50px;
            background: #e0edff;
            color: #1d4ed8;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: .6px;
            margin-bottom: 23px;
        }

        .eyebrow-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: var(--primary);
        }

        .hero h1 {
            font-size: clamp(38px, 4.3vw, 62px);
            font-weight: 800;
            letter-spacing: -2.8px;
            line-height: 1.13;
            margin-bottom: 20px;
        }

        .hero h1 span {
            color: var(--primary);
        }

        .hero-description {
            font-size: 16px;
            line-height: 1.9;
            color: #52647c;
            max-width: 510px;
        }

        .hero-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            margin-top: 28px;
        }

        .hero-actions .btn-primary {
            padding: 15px 25px;
            font-size: 15px;
        }

        .btn-secondary {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 14px 23px;
            border-radius: 12px;
            border: 1px solid #cbd5e1;
            background: white;
            color: var(--navy);
            font-weight: 700;
            font-size: 15px;
            transition: .2s;
        }

        .btn-secondary:hover {
            background: #eff6ff;
            border-color: #93c5fd;
        }

        /* DASHBOARD ILLUSTRATION */

        .hero-visual {
            position: relative;
            padding: 24px 12px;
        }

        .visual-glow {
            position: absolute;
            inset: 12% 5%;
            background: #93c5fd;
            filter: blur(65px);
            opacity: .4;
            border-radius: 50%;
        }

        .dashboard-preview {
            position: relative;
            background: white;
            border: 1px solid #dbe5f3;
            border-radius: 22px;
            box-shadow: 0 24px 60px rgba(30, 64, 175, .15);
            overflow: hidden;
        }

        .preview-header {
            background: linear-gradient(110deg, #172554, #1e40af);
            padding: 18px 20px;
            color: white;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .preview-header strong {
            font-size: 15px;
        }

        .preview-header small {
            display: block;
            font-size: 10px;
            color: #bfdbfe;
        }

        .preview-avatar {
            width: 35px;
            height: 35px;
            border-radius: 50%;
            display: grid;
            place-items: center;
            background: rgba(255, 255, 255, .18);
        }

        .preview-body {
            padding: 22px;
            background: #f8fafc;
        }

        .preview-title {
            font-size: 19px;
            font-weight: 800;
            margin-bottom: 3px;
        }

        .preview-subtitle {
            font-size: 12px;
            color: var(--muted);
            margin-bottom: 18px;
        }

        .preview-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 12px;
        }

        .mini-card {
            background: white;
            border: 1px solid var(--border);
            border-radius: 14px;
            padding: 16px;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .mini-icon,
        .feature-icon {
            display: grid;
            place-items: center;
            flex-shrink: 0;
        }

        .mini-icon {
            width: 42px;
            height: 42px;
            border-radius: 12px;
        }

        .blue {
            background: #dbeafe;
            color: #2563eb;
        }

        .purple {
            background: #ede9fe;
            color: #7c3aed;
        }

        .green {
            background: #dcfce7;
            color: #15803d;
        }

        .orange {
            background: #ffedd5;
            color: #c2410c;
        }

        .mini-card strong {
            font-size: 13px;
            display: block;
        }

        .mini-card small {
            color: var(--muted);
            font-size: 10px;
        }

        .preview-report {
            background: white;
            border: 1px solid var(--border);
            border-radius: 14px;
            margin-top: 14px;
            padding: 17px;
        }

        .report-title {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 13px;
            font-weight: 700;
            margin-bottom: 12px;
        }

        .report-line {
            height: 8px;
            background: #e2e8f0;
            border-radius: 20px;
            margin-top: 8px;
        }

        .report-line:nth-child(2) {
            width: 90%;
            background: #bfdbfe;
        }

        .report-line:nth-child(3) {
            width: 72%;
        }

        .report-line:nth-child(4) {
            width: 82%;
        }

        /* FEATURES */

        .features-section {
            padding: 75px 0;
            background: white;
        }

        .section-heading {
            text-align: center;
            margin-bottom: 36px;
        }

        .section-heading h2 {
            font-size: clamp(28px, 3vw, 38px);
            font-weight: 800;
            letter-spacing: -1.4px;
            margin-bottom: 10px;
        }

        .section-heading p {
            color: var(--muted);
            font-size: 15px;
        }

        .features {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
        }

        .feature-card {
            background: white;
            border: 1px solid var(--border);
            border-radius: 20px;
            padding: 26px;
            box-shadow: 0 5px 20px rgba(15, 23, 42, .035);
            transition: transform .2s, box-shadow .2s;
        }

        .feature-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 30px rgba(37, 99, 235, .1);
        }

        .feature-icon {
            width: 54px;
            height: 54px;
            border-radius: 16px;
            margin-bottom: 20px;
        }

        .feature-icon .icon {
            width: 27px;
            height: 27px;
        }

        .feature-card h3 {
            font-size: 18px;
            font-weight: 800;
            margin-bottom: 8px;
        }

        .feature-card p {
            color: var(--muted);
            font-size: 14px;
            line-height: 1.8;
        }

        /* FOOTER */

        footer {
            background: #14264b;
            color: #cbd5e1;
            padding: 23px 0;
            text-align: center;
            font-size: 13px;
        }

        a:focus-visible {
            outline: 3px solid #60a5fa;
            outline-offset: 4px;
        }

        @media (max-width: 1000px) {
            .hero-inner {
                gap: 25px;
            }

            .features {
                grid-template-columns: repeat(2, 1fr);
            }

            .mini-card {
                padding: 10px;
                gap: 8px;
            }
        }

        @media (max-width: 800px) {
            .hero-inner {
                grid-template-columns: 1fr;
                padding: 45px 0;
                gap: 20px;
            }

            .hero-visual {
                max-width: 550px;
                width: 100%;
                margin: auto;
            }

            .hero h1 {
                letter-spacing: -1.8px;
            }

            .nav-links > a:not(.btn-primary) {
                display: none;
            }
        }

        @media (max-width: 520px) {
            .brand h2 {
                font-size: 17px;
            }

            .brand p {
                font-size: 10px;
            }

            .nav-inner {
                min-height: 68px;
            }

            .nav-links .btn-primary {
                padding: 10px 15px;
            }

            .features {
                grid-template-columns: 1fr;
            }

            .hero h1 {
                font-size: 38px;
            }

            .preview-body {
                padding: 14px;
            }

            .mini-card {
                flex-direction: column;
                align-items: flex-start;
            }

            .features-section {
                padding: 45px 0;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            * {
                transition: none !important;
                scroll-behavior: auto !important;
            }
        }
    </style>
</head>

<body>

    {{-- Lucide SVG Icons --}}
    <svg xmlns="http://www.w3.org/2000/svg"
         style="display: none;"
         aria-hidden="true">

        <symbol id="icon-users" viewBox="0 0 24 24">
            <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/>
            <circle cx="9" cy="7" r="4"/>
            <path d="M22 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/>
        </symbol>

        <symbol id="icon-school" viewBox="0 0 24 24">
            <path d="m2 10 10-6 10 6M4 10v10h16V10M9 20v-6h6v6"/>
            <path d="M2 20h20"/>
        </symbol>

        <symbol id="icon-student" viewBox="0 0 24 24">
            <path d="m2 10 10-5 10 5-10 5-10-5Z"/>
            <path d="M6 12v5c3 3 9 3 12 0v-5M22 10v7"/>
        </symbol>

        <symbol id="icon-report" viewBox="0 0 24 24">
            <path d="M3 3v18h18M8 16v-5M13 16V7M18 16V4"/>
        </symbol>

        <symbol id="icon-arrow" viewBox="0 0 24 24">
            <path d="M5 12h14M13 6l6 6-6 6"/>
        </symbol>

        <symbol id="icon-dashboard" viewBox="0 0 24 24">
            <rect x="3" y="3" width="7" height="7" rx="1.5"/>
            <rect x="14" y="3" width="7" height="7" rx="1.5"/>
            <rect x="3" y="14" width="7" height="7" rx="1.5"/>
            <rect x="14" y="14" width="7" height="7" rx="1.5"/>
        </symbol>

        <symbol id="icon-login" viewBox="0 0 24 24">
            <path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"/>
            <path d="M3 12h12M10 7l5 5-5 5"/>
        </symbol>
    </svg>

    @php
        $accessUrl = auth()->check()
            ? url('/dashboard')
            : route('login');
    @endphp

    {{-- Navbar --}}
    <header class="navbar">
        <div class="container nav-inner">

            <div class="brand">
                <h2>School Management</h2>
                <p>Sistem Informasi Sekolah</p>
            </div>

            <nav class="nav-links">
                <a href="#beranda">Beranda</a>
                <a href="#fitur">Fitur</a>

                <a href="{{ $accessUrl }}" class="btn-primary">
                    <svg class="icon" aria-hidden="true">
                        <use href="#icon-login"/>
                    </svg>

                    {{ auth()->check() ? 'Dashboard' : 'Login' }}
                </a>
            </nav>

        </div>
    </header>

    {{-- Hero Section --}}
    <main>

        <section class="hero" id="beranda">
            <div class="container hero-inner">

                <div class="hero-content">

                    <h1>
                        Kelola Sekolah
                        <span>Lebih Mudah.</span>
                    </h1>

                    <p class="hero-description">
                        Platform pengelolaan data sekolah yang
                        terintegrasi untuk membantu administrasi
                        guru, kelas, siswa, dan laporan dalam
                        satu sistem.
                    </p>

                    <div class="hero-actions">

                        <a href="{{ $accessUrl }}" class="btn-primary">
                            {{ auth()->check() ? 'Buka Dashboard' : 'Masuk ke Sistem' }}

                            <svg class="icon" aria-hidden="true">
                                <use href="#icon-arrow"/>
                            </svg>
                        </a>

                        <a href="#fitur" class="btn-secondary">
                            Jelajahi Fitur
                        </a>

                    </div>
                </div>

                {{-- Ilustrasi dashboard, bukan data asli --}}
                <div class="hero-visual">

                    <div class="visual-glow"></div>

                    <div class="dashboard-preview">

                        <div class="preview-header">
                            <div>
                                <strong>School Management</strong>
                                <small>School Information System</small>
                            </div>

                            <div class="preview-avatar">
                                <svg class="icon" aria-hidden="true">
                                    <use href="#icon-dashboard"/>
                                </svg>
                            </div>
                        </div>

                        <div class="preview-body">

                            <div class="preview-title">
                                Dashboard Sekolah
                            </div>

                            <div class="preview-subtitle">
                                Ringkasan modul pengelolaan
                            </div>

                            <div class="preview-grid">

                                <div class="mini-card">
                                    <div class="mini-icon blue">
                                        <svg class="icon">
                                            <use href="#icon-users"/>
                                        </svg>
                                    </div>

                                    <div>
                                        <strong>Guru</strong>
                                        <small>Data pengajar</small>
                                    </div>
                                </div>

                                <div class="mini-card">
                                    <div class="mini-icon purple">
                                        <svg class="icon">
                                            <use href="#icon-school"/>
                                        </svg>
                                    </div>

                                    <div>
                                        <strong>Kelas</strong>
                                        <small>Data kelas</small>
                                    </div>
                                </div>

                                <div class="mini-card">
                                    <div class="mini-icon green">
                                        <svg class="icon">
                                            <use href="#icon-student"/>
                                        </svg>
                                    </div>

                                    <div>
                                        <strong>Siswa</strong>
                                        <small>Data siswa</small>
                                    </div>
                                </div>

                                <div class="mini-card">
                                    <div class="mini-icon orange">
                                        <svg class="icon">
                                            <use href="#icon-report"/>
                                        </svg>
                                    </div>

                                    <div>
                                        <strong>Laporan</strong>
                                        <small>Rekap data</small>
                                    </div>
                                </div>

                            </div>

                            <div class="preview-report">

                                <div class="report-title">
                                    <svg class="icon" aria-hidden="true">
                                        <use href="#icon-report"/>
                                    </svg>

                                    Laporan Sekolah
                                </div>

                                <div class="report-line"></div>
                                <div class="report-line"></div>
                                <div class="report-line"></div>

                            </div>

                        </div>
                    </div>
                </div>

            </div>
        </section>

        {{-- Fitur Sistem --}}
        <section class="features-section" id="fitur">

            <div class="container">

                <div class="section-heading">
                    <h2>Fitur School Management</h2>

                    <p>
                        Berbagai modul untuk mendukung pengelolaan
                        informasi sekolah.
                    </p>
                </div>

                <div class="features">

                    <article class="feature-card">

                        <div class="feature-icon blue">
                            <svg class="icon" aria-hidden="true">
                                <use href="#icon-users"/>
                            </svg>
                        </div>

                        <h3>Manajemen Guru</h3>

                        <p>
                            Kelola data guru dan mata pelajaran
                            yang diampu.
                        </p>

                    </article>

                    <article class="feature-card">

                        <div class="feature-icon purple">
                            <svg class="icon" aria-hidden="true">
                                <use href="#icon-school"/>
                            </svg>
                        </div>

                        <h3>Manajemen Kelas</h3>

                        <p>
                            Atur data kelas, wali kelas,
                            dan guru pengampu.
                        </p>

                    </article>

                    <article class="feature-card">

                        <div class="feature-icon green">
                            <svg class="icon" aria-hidden="true">
                                <use href="#icon-student"/>
                            </svg>
                        </div>

                        <h3>Manajemen Siswa</h3>

                        <p>
                            Kelola informasi siswa dan
                            penempatan kelas secara terpusat.
                        </p>

                    </article>

                    <article class="feature-card">

                        <div class="feature-icon orange">
                            <svg class="icon" aria-hidden="true">
                                <use href="#icon-report"/>
                            </svg>
                        </div>

                        <h3>Laporan Sekolah</h3>

                        <p>
                            Akses rekap data guru, siswa,
                            dan wali kelas dalam satu sistem.
                        </p>

                    </article>

                </div>
            </div>
        </section>

    </main>

    <footer>
        &copy; {{ date('Y') }} School Management System.
        All rights reserved.
    </footer>

</body>
</html>