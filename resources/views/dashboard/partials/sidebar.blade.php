{{-- SIDEBAR DASHBOARD --}}
<nav class="dashboard-sidebar">

    {{-- SIDEBAR HEADER --}}
    <div class="sidebar-header">
        <div class="sidebar-icon">
            <svg class="menu-icon" viewBox="0 0 24 24">
                <rect x="3" y="3" width="7" height="7" rx="2"/>
                <rect x="14" y="3" width="7" height="7" rx="2"/>
                <rect x="3" y="14" width="7" height="7" rx="2"/>
                <rect x="14" y="14" width="7" height="7" rx="2"/>
            </svg>
        </div>

        <div>
            <div class="sidebar-title">Dashboard</div>
            <div class="sidebar-subtitle">School Management</div>
        </div>
    </div>

    <div class="menu-label">MENU UTAMA</div>

    {{-- DATA GURU --}}
    <button type="button" data-tab="teachers">
        <svg class="menu-icon" viewBox="0 0 24 24">
            <circle cx="12" cy="7" r="4"/>
            <path d="M4 21v-2a8 8 0 0 1 16 0v2"/>
        </svg>
        Data Guru
    </button>

    {{-- DATA KELAS --}}
    <button type="button" data-tab="classrooms">
        <svg class="menu-icon" viewBox="0 0 24 24">
            <path d="M3 21h18M5 21V8l7-5 7 5v13"/>
            <path d="M9 11h2m2 0h2M9 15h2m2 0h2"/>
        </svg>
        Data Kelas
    </button>

    {{-- DATA SISWA --}}
    <button type="button" data-tab="students">
        <svg class="menu-icon" viewBox="0 0 24 24">
            <path d="m2 9 10-5 10 5-10 5-10-5z"/>
            <path d="M6 11v6c4 3 8 3 12 0v-6"/>
        </svg>
        Data Siswa
    </button>

    {{-- LAPORAN --}}
    <button type="button"
            id="report-toggle"
            aria-expanded="false"
            aria-controls="report-submenu">

        <svg class="menu-icon" viewBox="0 0 24 24">
            <path d="M4 3v18h17M8 16v-5m5 5V6m5 10V9"/>
        </svg>

        Laporan
        <span class="report-arrow">⌄</span>
    </button>

    {{-- SUBMENU LAPORAN --}}
    <div id="report-submenu" hidden>

        <button type="button" data-tab="report_students">
            Laporan Siswa
        </button>

        <button type="button" data-tab="report_teachers">
            Laporan Guru
        </button>

        <button type="button" data-tab="report_homeroom">
            Laporan Wali Kelas
        </button>

    </div>

</nav>