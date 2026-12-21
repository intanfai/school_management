
<x-app-layout>
<style>
    body .min-h-screen {
        background: #f1f5f9;
    }

    #app {
        display: grid;
        grid-template-columns: 240px minmax(0, 1fr);
        gap: 24px;
        max-width: 1440px;
        margin: 28px auto;
        padding: 0 24px;
        color: #1e293b;
        align-items: start;
    }

    /* SIDEBAR */
    #app nav {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 18px;
        padding: 16px;
        position: sticky;
        top: 20px;
        display: flex;
        flex-direction: column;
        gap: 6px;
        box-shadow: 0 4px 20px rgba(15,23,42,.04);
    }

    .menu-label {
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 1.5px;
        color: #94a3b8;
        padding: 8px 12px 14px;
    }

    #app nav button {
        display: flex;
        align-items: center;
        gap: 12px;
        width: 100%;
        padding: 12px 14px;
        text-align: left;
        border: none;
        border-radius: 10px;
        color: #475569;
        background: transparent;
        font-size: 14px;
        font-weight: 500;
        cursor: pointer;
        transition: .2s;
    }

    #app nav button:hover {
        background: #eff6ff;
        color: #1d4ed8;
    }

    #app nav button.on {
        background: #2563eb;
        color: white;
        font-weight: 600;
        box-shadow: 0 4px 10px rgba(37,99,235,.2);
    }

    .menu-icon {
        width: 20px;
        height: 20px;
        flex-shrink: 0;
        fill: none;
        stroke: currentColor;
        stroke-width: 1.8;
        stroke-linecap: round;
        stroke-linejoin: round;
    }

    /* SUBMENU LAPORAN */
    #report-toggle.active {
        background: #eff6ff;
        color: #1d4ed8;
        font-weight: 700;
    }

    .report-arrow {
        margin-left: auto;
        transition: transform .2s;
    }

    #report-toggle[aria-expanded="true"] .report-arrow {
        transform: rotate(180deg);
    }

    #report-submenu[hidden] {
        display: none !important;
    }

    #report-submenu {
        display: flex;
        flex-direction: column;
        gap: 4px;
        margin: 2px 0 4px 20px;
        padding-left: 12px;
        border-left: 2px solid #dbeafe;
    }

    #app nav #report-submenu button {
        padding: 10px 12px;
        font-size: 13px;
    }

    /* PAGE HEADER */
    .page-breadcrumb {
        color: #2563eb;
        font-size: 12px;
        font-weight: 700;
        letter-spacing: .8px;
        margin-bottom: 10px;
    }

    #app .title {
        font-size: 30px;
        font-weight: 800;
        color: #172554;
        line-height: 1.3;
        margin: 0 0 6px;
    }

    .page-description {
        font-size: 14px;
        color: #64748b;
        margin-bottom: 24px;
    }

    /* FORM */
    #form {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 16px;
        background: white;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 24px;
        margin-bottom: 22px;
        box-shadow: 0 4px 15px rgba(15,23,42,.03);
    }

    #form:empty {
        display: none;
    }

    .form-title {
        grid-column: 1 / -1;
        font-size: 18px;
        font-weight: 700;
        color: #172554;
        padding-bottom: 12px;
        border-bottom: 1px solid #e2e8f0;
    }

    #form label {
        display: flex;
        flex-direction: column;
        gap: 7px;
        font-size: 13px;
        font-weight: 600;
        color: #334155;
    }

    #form input:not([type=checkbox]),
    #form select,
    .report-filter input,
    .report-filter select {
        width: 100%;
        border: 1px solid #cbd5e1;
        border-radius: 9px;
        padding: 10px 12px;
        background: #f8fafc;
        color: #1e293b;
        font-size: 14px;
        box-sizing: border-box;
    }

    #form input:focus,
    #form select:focus,
    .report-filter input:focus,
    .report-filter select:focus {
        outline: 2px solid #93c5fd;
        border-color: #2563eb;
    }

    #form fieldset,
    #form .actions {
        grid-column: 1 / -1;
    }

    #form legend {
        font-size: 13px;
        font-weight: 600;
        margin-bottom: 10px;
    }

    #form label.chip {
        display: inline-flex;
        flex-direction: row;
        align-items: center;
        gap: 8px;
        margin: 0 8px 8px 0;
        padding: 8px 14px;
        border: 1px solid #cbd5e1;
        border-radius: 99px;
        font-weight: 400;
    }

    #form .actions {
        display: flex;
        gap: 10px;
    }

    #form button {
        padding: 10px 22px;
        border: none;
        border-radius: 9px;
        background: #2563eb;
        color: white;
        font-weight: 600;
        cursor: pointer;
    }

    #form button:hover {
        background: #1d4ed8;
    }

    #form button[type=reset] {
        background: #e2e8f0;
        color: #334155;
    }

    /* TABLE */
    #content {
        min-width: 0;
    }

    .table-wrapper {
        overflow-x: auto;
        background: white;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        box-shadow: 0 4px 15px rgba(15,23,42,.03);
    }

    #content table {
        width: 100%;
        border-collapse: collapse;
        font-size: 14px;
    }

    #content th {
        background: #eaf2ff;
        color: #1e40af;
        text-align: left;
        font-weight: 700;
        padding: 15px 18px;
        white-space: nowrap;
    }

    #content td {
        padding: 14px 18px;
        border-top: 1px solid #e2e8f0;
        vertical-align: middle;
    }

    #content tbody tr:hover {
        background: #f8fafc;
    }

    #content button {
        padding: 7px 13px;
        margin-right: 5px;
        border: none;
        border-radius: 8px;
        background: #dbeafe;
        color: #1d4ed8;
        font-weight: 600;
        font-size: 13px;
        cursor: pointer;
    }

    #content button[data-del] {
        background: #fee2e2;
        color: #b91c1c;
    }

    /* REPORT FILTER */
    .report-filter {
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
        padding: 18px;
        background: white;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        margin-bottom: 18px;
    }

    .report-filter input {
        flex: 1;
        min-width: 180px;
    }

    .report-filter select {
        width: auto;
        min-width: 160px;
    }

    /* PAGINATION */
    .report-pagination {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-top: 18px;
        font-size: 13px;
        color: #64748b;
    }

    #content .report-pagination button {
        background: #2563eb;
        color: white;
        padding: 9px 14px;
    }

    #content button:disabled {
        opacity: .4;
        cursor: not-allowed;
    }

    /* MESSAGE */
    #msg:empty {
        display: none;
    }

    #msg:not(:empty) {
        background: #fef2f2;
        color: #b91c1c;
        padding: 12px 16px;
        border-radius: 10px;
        margin-bottom: 16px;
    }

    @media (max-width: 900px) {
        #app {
            grid-template-columns: 1fr;
        }

        #app nav {
            position: static;
        }

        #app .title {
            font-size: 25px;
        }
    }

    @media (max-width: 600px) {
        #app {
            padding: 0 12px;
            margin: 16px auto;
            gap: 16px;
        }

        #form {
            padding: 16px;
        }

        .report-filter select {
            width: 100%;
        }
    }

    /* ========================================
   DASHBOARD UI — MODERN REDESIGN
======================================== */

body .min-h-screen {
    background: #f1f5f9;
}

#app {
    display: grid;
    grid-template-columns: 250px minmax(0, 1fr);
    gap: 28px;
    max-width: 1440px;
    margin: 28px auto;
    padding: 0 28px;
    align-items: start;
}

/* SIDEBAR */

#app > nav {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 20px;
    padding: 18px 14px;
    position: sticky;
    top: 20px;
    display: flex;
    flex-direction: column;
    gap: 7px;
    box-shadow: 0 8px 25px rgba(15, 23, 42, .05);
}

/* LABEL MENU */

#app .menu-label {
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 1.5px;
    color: #94a3b8;
    padding: 8px 14px 16px;
    border-bottom: 1px solid #e2e8f0;
    margin-bottom: 8px;
}

/* MENU BUTTON */

#app > nav button {
    display: flex;
    align-items: center;
    gap: 12px;
    width: 100%;
    padding: 13px 14px;
    border: none;
    border-radius: 12px;
    background: transparent;
    color: #475569;
    font-size: 14px;
    font-weight: 600;
    text-align: left;
    cursor: pointer;
    transition: all .2s ease;
}

/* MENU HOVER */

#app > nav button:hover {
    background: #eff6ff;
    color: #1d4ed8;
    transform: translateX(3px);
}

/* ACTIVE MENU */

#app > nav button.on {
    background: linear-gradient(
        110deg,
        #1e40af,
        #2563eb
    );
    color: #ffffff;
    font-weight: 700;
    box-shadow: 0 5px 14px rgba(37, 99, 235, .22);
}

/* MENU ICON */

#app .menu-icon {
    width: 21px;
    height: 21px;
    flex-shrink: 0;
    fill: none;
    stroke: currentColor;
    stroke-width: 1.8;
    stroke-linecap: round;
    stroke-linejoin: round;
}

/* REPORT MENU */

#app #report-toggle.active {
    background: #eff6ff;
    color: #1d4ed8;
}

#app #report-submenu {
    margin: 3px 0 6px 22px;
    padding-left: 12px;
    border-left: 2px solid #bfdbfe;
}

#app #report-submenu button {
    font-size: 13px;
    padding: 10px 12px;
}

/* MAIN CONTENT */

#app > main {
    min-width: 0;
    padding: 26px;
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 20px;
    box-shadow: 0 8px 25px rgba(15, 23, 42, .04);
}

/* PAGE TITLE */

#app .title {
    font-size: 30px;
    font-weight: 800;
    color: #172554;
    letter-spacing: -.8px;
    line-height: 1.3;
    margin: 0 0 8px;
}

#app .page-description {
    font-size: 14px;
    color: #64748b;
    line-height: 1.6;
    margin-bottom: 24px;
    padding-bottom: 20px;
    border-bottom: 1px solid #e2e8f0;
}

/* FORM CARD */

#app #form:not(:empty) {
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 16px;
    padding: 22px;
    margin-bottom: 24px;
}

#app .form-title {
    color: #1e3a8a;
    font-size: 18px;
    font-weight: 700;
}

/* INPUT */

#app #form input:not([type=checkbox]),
#app #form select,
#app .report-filter input,
#app .report-filter select {
    background: #ffffff;
    border: 1px solid #cbd5e1;
    border-radius: 10px;
    padding: 11px 13px;
    color: #1e293b;
    transition: border-color .2s, box-shadow .2s;
}

#app #form input:focus,
#app #form select:focus,
#app .report-filter input:focus,
#app .report-filter select:focus {
    outline: none;
    border-color: #2563eb;
    box-shadow: 0 0 0 3px rgba(37, 99, 235, .12);
}

/* ACTION BUTTON */

#app #form button {
    border-radius: 10px;
    padding: 11px 20px;
    transition: .2s;
}

#app #form button[type=submit] {
    background: #2563eb;
    color: white;
}

#app #form button[type=submit]:hover {
    background: #1d4ed8;
}

/* TABLE CARD */

#app .table-wrapper {
    background: white;
    border: 1px solid #e2e8f0;
    border-radius: 14px;
    overflow-x: auto;
    box-shadow: 0 3px 12px rgba(15, 23, 42, .03);
}

/* TABLE HEADER */

#app #content th {
    background: #eff6ff;
    color: #1e3a8a;
    font-size: 13px;
    font-weight: 700;
    padding: 15px 18px;
    border-bottom: 1px solid #dbeafe;
}

/* TABLE BODY */

#app #content td {
    padding: 14px 18px;
    color: #334155;
    font-size: 14px;
    border-top: 1px solid #e2e8f0;
}

#app #content tbody tr {
    transition: background .15s;
}

#app #content tbody tr:hover {
    background: #f8fafc;
}

/* EDIT BUTTON */

#app #content button[data-edit] {
    background: #dbeafe;
    color: #1d4ed8;
    border-radius: 8px;
}

#app #content button[data-edit]:hover {
    background: #bfdbfe;
}

/* DELETE BUTTON */

#app #content button[data-del] {
    background: #fee2e2;
    color: #b91c1c;
    border-radius: 8px;
}

#app #content button[data-del]:hover {
    background: #fecaca;
}

/* REPORT FILTER */

#app .report-filter {
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 14px;
    padding: 16px;
    margin-bottom: 20px;
}

/* PAGINATION */

#app .report-pagination {
    margin-top: 20px;
    padding-top: 16px;
    border-top: 1px solid #e2e8f0;
}

/* KEYBOARD ACCESSIBILITY */

#app button:focus-visible {
    outline: 3px solid #93c5fd;
    outline-offset: 3px;
}

/* TABLET */

@media (max-width: 900px) {

    #app {
        grid-template-columns: minmax(0, 1fr);
        gap: 18px;
        padding: 0 18px;
        margin: 20px auto;
    }

    #app > nav {
        position: static;
        padding: 14px;
    }

    #app > main {
        padding: 22px;
    }

    #app > nav button:hover {
        transform: none;
    }
}

/* MOBILE */

@media (max-width: 600px) {

    #app {
        padding: 0 12px;
        margin: 14px auto;
        gap: 14px;
    }

    #app > nav,
    #app > main {
        border-radius: 14px;
        padding: 14px;
    }

    #app .title {
        font-size: 23px;
    }

    #app .page-description {
        font-size: 13px;
    }

    #app #form:not(:empty) {
        padding: 14px;
        grid-template-columns: 1fr;
    }

    #app .report-filter {
        flex-direction: column;
    }

    #app .report-filter input,
    #app .report-filter select {
        width: 100%;
        min-width: 0;
    }

    #app .report-pagination {
        justify-content: center;
    }
}

/* SIDEBAR HEADER */

.sidebar-header {
    display: flex;
    align-items: center;
    gap: 11px;
    padding: 8px 8px 18px;
}

.sidebar-icon {
    width: 42px;
    height: 42px;
    flex-shrink: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    background: linear-gradient(135deg, #1e3a8a, #2563eb);
    color: white;
    border-radius: 12px;
}

.sidebar-title {
    font-size: 16px;
    font-weight: 800;
    color: #172554;
}

.sidebar-subtitle {
    font-size: 11px;
    color: #64748b;
    margin-top: 2px;
}
</style>

<div id="app" data-admin="{{ auth()->user()->role === 'admin' ? 'true' : 'false' }}">

    {{-- SIDEBAR --}}
    <nav class="dashboard-sidebar">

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
@if(auth()->user()->role === 'admin')
        <button type="button" data-tab="teachers">
            <svg class="menu-icon" viewBox="0 0 24 24">
                <circle cx="12" cy="7" r="4"/>
                <path d="M4 21v-2a8 8 0 0 1 16 0v2"/>
            </svg>
            Data Guru
        </button>

        <button type="button" data-tab="classrooms">
            <svg class="menu-icon" viewBox="0 0 24 24">
                <path d="M3 21h18M5 21V8l7-5 7 5v13"/>
                <path d="M9 11h2m2 0h2M9 15h2m2 0h2"/>
            </svg>
            Data Kelas
        </button>

        <button type="button" data-tab="students">
            <svg class="menu-icon" viewBox="0 0 24 24">
                <path d="m2 9 10-5 10 5-10 5-10-5z"/>
                <path d="M6 11v6c4 3 8 3 12 0v-6"/>
            </svg>
            Data Siswa
        </button>

        <button type="button" id="report-toggle"
                aria-expanded="false">
            <svg class="menu-icon" viewBox="0 0 24 24">
                <path d="M4 3v18h17M8 16v-5m5 5V6m5 10V9"/>
            </svg>
            Laporan
            <span class="report-arrow">⌄</span>
        </button>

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
        @else

    <button type="button" data-tab="my_classes">
        Kelas Saya
    </button>

    <button type="button" data-tab="my_students">
        Data Siswa
    </button>

    <button type="button" data-tab="my_reports">
        Laporan
    </button>

@endif
    </nav>

    {{-- MAIN CONTENT --}}
    <main>
        <h1 class="title">Manajemen Guru</h1>

        <p class="page-description">
            Kelola data guru, kelas, siswa, dan laporan sekolah.
        </p>

        <p id="msg" role="alert"></p>

        <form id="form"></form>

        <div id="content"></div>
    </main>
</div>

@if(auth()->user()->role === 'admin')
    @include('dashboard.scripts.dashboard-js')
@else
    @include('dashboard.scripts.teacher-js')
@endif

</x-app-layout>
