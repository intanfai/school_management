
<style>
    /* =========================
       DASHBOARD LAYOUT
    ========================= */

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
        color: #1e293b;
        align-items: start;
    }

    /* =========================
       SIDEBAR
    ========================= */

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

    #app .menu-label {
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 1.5px;
        color: #94a3b8;
        padding: 8px 14px 16px;
        border-bottom: 1px solid #e2e8f0;
        margin-bottom: 8px;
    }

    /* =========================
       SIDEBAR BUTTON
    ========================= */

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

    #app > nav button:hover {
        background: #eff6ff;
        color: #1d4ed8;
        transform: translateX(3px);
    }

    #app > nav button.on {
        background: linear-gradient(110deg, #1e40af, #2563eb);
        color: #ffffff;
        font-weight: 700;
        box-shadow: 0 5px 14px rgba(37, 99, 235, .22);
    }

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

    /* =========================
       SUBMENU LAPORAN
    ========================= */

    #app #report-toggle.active {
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

    #app #report-submenu {
        display: flex;
        flex-direction: column;
        gap: 4px;
        margin: 3px 0 6px 22px;
        padding-left: 12px;
        border-left: 2px solid #bfdbfe;
    }

    #app #report-submenu button {
        font-size: 13px;
        padding: 10px 12px;
    }

    /* =========================
       MAIN CONTENT
    ========================= */

    #app > main {
        min-width: 0;
        padding: 26px;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        box-shadow: 0 8px 25px rgba(15, 23, 42, .04);
    }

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

    /* =========================
       FORM
    ========================= */

    #app #form {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 16px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-bottom: 24px;
    }

    #app #form:empty {
        display: none;
    }

    #app .form-title {
        grid-column: 1 / -1;
        font-size: 18px;
        font-weight: 700;
        color: #1e3a8a;
        padding-bottom: 12px;
        border-bottom: 1px solid #e2e8f0;
    }

    #app #form label {
        display: flex;
        flex-direction: column;
        gap: 7px;
        font-size: 13px;
        font-weight: 600;
        color: #334155;
    }

    /* =========================
       INPUT DAN SELECT
    ========================= */

    #app #form input:not([type=checkbox]),
    #app #form select,
    #app .report-filter input,
    #app .report-filter select {
        width: 100%;
        min-width: 0;
        box-sizing: border-box;
        background: #ffffff;
        border: 1px solid #cbd5e1;
        border-radius: 10px;
        padding: 11px 13px;
        color: #1e293b;
        font-size: 14px;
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

    #app #form fieldset,
    #app #form .actions {
        grid-column: 1 / -1;
    }

    #app #form legend {
        font-size: 13px;
        font-weight: 600;
        margin-bottom: 10px;
    }

    #app #form label.chip {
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

    /* =========================
       FORM BUTTON
    ========================= */

    #app #form .actions {
        display: flex;
        gap: 10px;
    }

    #app #form button {
        padding: 11px 20px;
        border: none;
        border-radius: 10px;
        font-weight: 600;
        cursor: pointer;
        transition: .2s;
    }

    #app #form button[type=submit] {
        background: #2563eb;
        color: white;
    }

    #app #form button[type=submit]:hover {
        background: #1d4ed8;
    }

    #app #form button[type=reset] {
        background: #e2e8f0;
        color: #334155;
    }

    /* =========================
       TABLE CONTAINER
    ========================= */

    #content {
        min-width: 0;
        width: 100%;
    }

    #app .table-wrapper {
        width: 100%;
        max-width: 100%;
        box-sizing: border-box;
        overflow-x: auto;
        background: #ffffff;
        border: 1px solid #dbe3ef;
        border-radius: 14px;
        box-shadow: 0 3px 12px rgba(15, 23, 42, .04);
        scrollbar-width: thin;
        scrollbar-color: #cbd5e1 #f8fafc;
    }

    /* =========================
       TABLE
    ========================= */

    #app #content table {
        width: 100%;
        border-collapse: collapse;
        border-spacing: 0;
        table-layout: auto;
        font-size: 14px;
        margin: 0;
    }

    /* TABLE HEADER */

    #app #content thead th {
        background: #eff6ff;
        color: #1e3a8a;
        text-align: left;
        font-size: 13px;
        font-weight: 700;
        padding: 16px 18px;
        height: 54px;
        box-sizing: border-box;
        white-space: nowrap;
        vertical-align: middle;
        border-bottom: 1px solid #dbeafe;
    }

    /* TABLE BODY */

    #app #content tbody td {
        padding: 14px 18px;
        height: 58px;
        box-sizing: border-box;
        color: #334155;
        font-size: 14px;
        line-height: 1.5;
        vertical-align: middle;
        border-bottom: 1px solid #e2e8f0;
    }

    #app #content tbody tr:last-child td {
        border-bottom: none;
    }

    #app #content tbody tr {
        background: #ffffff;
        transition: background .15s ease;
    }

    #app #content tbody tr:nth-child(even) {
        background: #f8fafc;
    }

    #app #content tbody tr:hover {
        background: #eff6ff;
    }

    /* =========================
       TABLE COLUMN SIZE
    ========================= */

    #app #content th,
    #app #content td {
        text-align: left;
    }

    /* Kolom pertama */

    #app #content table th:first-child,
    #app #content table td:first-child {
        min-width: 110px;
    }

    /* Kolom kedua */

    #app #content table th:nth-child(2),
    #app #content table td:nth-child(2) {
        min-width: 150px;
    }

    /* Kolom terakhir / aksi */

    #app #content table th:last-child,
    #app #content table td:last-child {
        min-width: 100px;
    }

    /* =========================
       SORTING HEADER
    ========================= */

    #app #content th .sort-header {
        display: inline-flex;
        align-items: center;
        justify-content: flex-start;
        gap: 8px;
        padding: 0;
        margin: 0;
        border: none;
        border-radius: 0;
        background: transparent;
        color: inherit;
        font-family: inherit;
        font-size: inherit;
        font-weight: inherit;
        white-space: nowrap;
        cursor: pointer;
        box-shadow: none;
    }

    #app #content th .sort-header:hover {
        background: transparent;
        color: #2563eb;
    }

    #app #content .sort-icon {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        width: 16px;
        height: 16px;
        color: #64748b;
        font-size: 14px;
        line-height: 1;
    }

    #app #content .sort-icon svg {
        width: 16px;
        height: 16px;
    }

    /* =========================
       ACTION BUTTON
    ========================= */

    #app #content td button {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 7px 12px;
        margin: 2px 4px 2px 0;
        border: none;
        border-radius: 8px;
        background: #dbeafe;
        color: #1d4ed8;
        font-weight: 600;
        font-size: 13px;
        line-height: 1.4;
        white-space: nowrap;
        cursor: pointer;
        transition: background .2s ease;
    }

    #app #content td button[data-edit]:hover {
        background: #bfdbfe;
    }

    #app #content td button[data-del] {
        background: #fee2e2;
        color: #b91c1c;
    }

    #app #content td button[data-del]:hover {
        background: #fecaca;
    }

    /* =========================
       REPORT FILTER
    ========================= */

    #app .report-filter {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 12px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 16px;
        margin-bottom: 20px;
    }

    #app .report-filter input {
        flex: 1;
        min-width: 180px;
    }

    #app .report-filter select {
        width: auto;
        min-width: 160px;
    }

    /* =========================
       PAGINATION
    ========================= */

    #app .report-pagination {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-top: 20px;
        padding-top: 16px;
        border-top: 1px solid #e2e8f0;
        font-size: 13px;
        color: #64748b;
    }

    #app #content .report-pagination button {
        background: #2563eb;
        color: white;
        padding: 9px 14px;
        border: none;
        border-radius: 8px;
        font-weight: 600;
        cursor: pointer;
    }

    #app #content .report-pagination button:hover {
        background: #1d4ed8;
    }

    #app #content button:disabled {
        opacity: .4;
        cursor: not-allowed;
    }

    /* =========================
       MESSAGE
    ========================= */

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

    /* =========================
       ACCESSIBILITY
    ========================= */

    #app button:focus-visible {
        outline: 3px solid #93c5fd;
        outline-offset: 3px;
    }

    /* =========================
       TABLET
    ========================= */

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

        #app .title {
            font-size: 25px;
        }

        #app #content thead th {
            padding: 14px 16px;
        }

        #app #content tbody td {
            padding: 12px 16px;
        }
    }

    /* =========================
       MOBILE
    ========================= */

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

        #app #form {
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

        #app .table-wrapper {
            border-radius: 10px;
        }

        #app #content table {
            min-width: 600px;
        }

        #app #content thead th {
            height: 48px;
            padding: 12px 14px;
            font-size: 12px;
        }

        #app #content tbody td {
            height: 52px;
            padding: 10px 14px;
            font-size: 13px;
        }

        #app .report-pagination {
            justify-content: center;
        }
    }

    /* =========================
   MODERN FORM CRUD
========================= */

#app #form {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 20px;
    padding: 24px;
    background: #ffffff;
    border: 1px solid #dbe3ef;
    border-radius: 18px;
    box-shadow: 0 4px 16px rgba(15, 23, 42, .04);
    margin-bottom: 28px;
}

#app #form:empty {
    display: none;
}

/* JUDUL FORM */

#app #form .form-title {
    grid-column: 1 / -1;
    font-size: 20px;
    font-weight: 700;
    color: #172554;
    padding: 0 0 16px;
    margin-bottom: 2px;
    border-bottom: 1px solid #e2e8f0;
}

/* LABEL */

#app #form label:not(.chip) {
    display: flex;
    flex-direction: column;
    gap: 8px;
    font-size: 14px;
    font-weight: 600;
    color: #334155;
}

/* INPUT DAN SELECT */

#app #form input:not([type=checkbox]),
#app #form select {
    width: 100%;
    min-width: 0;
    height: 46px;
    box-sizing: border-box;
    padding: 10px 14px;
    background: #f8fafc;
    border: 1px solid #cbd5e1;
    border-radius: 10px;
    color: #1e293b;
    font-size: 14px;
    font-weight: 400;
    transition: all .2s ease;
}

#app #form input:not([type=checkbox]):focus,
#app #form select:focus {
    outline: none;
    background: #ffffff;
    border-color: #2563eb;
    box-shadow: 0 0 0 3px rgba(37, 99, 235, .12);
}

#app #form input::placeholder {
    color: #94a3b8;
}

/* DROPDOWN */

#app #form select {
    cursor: pointer;
}

/* GURU PENGAJAR */

#app #form fieldset {
    grid-column: 1 / -1;
    min-width: 0;
    padding: 16px;
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    background: #f8fafc;
}

#app #form legend {
    padding: 0 6px;
    font-size: 14px;
    font-weight: 600;
    color: #334155;
}

/* CHIP PILIHAN GURU */

#app #form label.chip {
    display: inline-flex;
    flex-direction: row;
    align-items: center;
    gap: 8px;
    padding: 9px 14px;
    margin: 4px 6px 4px 0;
    border: 1px solid #cbd5e1;
    border-radius: 10px;
    background: #ffffff;
    color: #475569;
    font-size: 13px;
    font-weight: 500;
    cursor: pointer;
    transition: all .2s ease;
}

#app #form label.chip:hover {
    border-color: #2563eb;
    background: #eff6ff;
}

#app #form label.chip:has(input:checked) {
    background: #dbeafe;
    border-color: #2563eb;
    color: #1d4ed8;
    font-weight: 600;
}

#app #form .chip input[type=checkbox] {
    width: 16px;
    height: 16px;
    margin: 0;
    accent-color: #2563eb;
    cursor: pointer;
}

/* TOMBOL FORM */

#app #form .actions {
    grid-column: 1 / -1;
    display: flex;
    justify-content: flex-start;
    align-items: center;
    gap: 10px;
    padding-top: 18px;
    margin-top: 4px;
    border-top: 1px solid #e2e8f0;
}

#app #form .actions button {
    min-height: 42px;
    padding: 10px 20px;
    border-radius: 10px;
    font-size: 14px;
    font-weight: 600;
    cursor: pointer;
    transition: all .2s ease;
}

#app #form .actions button[type=submit] {
    background: #2563eb;
    color: #ffffff;
    box-shadow: 0 3px 8px rgba(37, 99, 235, .18);
}

#app #form .actions button[type=submit]:hover {
    background: #1d4ed8;
}

#app #form .actions button[type=reset] {
    background: #f1f5f9;
    border: 1px solid #cbd5e1;
    color: #475569;
}

#app #form .actions button[type=reset]:hover {
    background: #e2e8f0;
}

/* RESPONSIVE MOBILE */

@media (max-width: 600px) {
    #app #form {
        grid-template-columns: minmax(0, 1fr);
        gap: 16px;
        padding: 16px;
    }

    #app #form .form-title {
        font-size: 18px;
    }

    #app #form .actions {
        flex-wrap: wrap;
    }
}

/* =========================
   TOMBOL TAMBAH DATA
========================= */

#app .crud-toolbar {
    display: flex;
    justify-content: flex-end;
    margin-bottom: 16px;
}

#app .btn-add-data {
    background: #2563eb;
    color: white;
    border: none;
    border-radius: 10px;
    padding: 11px 18px;
    font-size: 14px;
    font-weight: 600;
    cursor: pointer;
}

#app .btn-add-data:hover {
    background: #1d4ed8;
}

/* =========================
   MODAL POPUP
========================= */

#crud-modal {
    width: min(560px, calc(100% - 32px));
    max-height: 90vh;
    padding: 0;
    margin: auto;
    border: none;
    border-radius: 20px;
    background: white;
    color: #1e293b;
    box-shadow: 0 20px 60px rgba(15, 23, 42, .25);
    overflow-y: auto;
}

#crud-modal::backdrop {
    background: rgba(15, 23, 42, .55);
}

/* FORM */

#crud-modal #form {
    display: flex;
    flex-direction: column;
    gap: 0;
    margin: 0;
    padding: 0;
    background: white;
    border: none;
    border-radius: 20px;
}

/* HEADER */

#crud-modal .modal-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 22px 24px;
    border-bottom: 1px solid #e2e8f0;
}

#crud-modal .form-title {
    margin: 0;
    padding: 0;
    border: none;
    color: #172554;
    font-size: 20px;
    font-weight: 700;
}

#crud-modal .modal-close {
    background: transparent;
    border: none;
    color: #64748b;
    font-size: 26px;
    cursor: pointer;
    line-height: 1;
}

/* BODY */

#crud-modal .modal-body {
    display: flex;
    flex-direction: column;
    gap: 16px;
    padding: 24px;
}

#crud-modal .form-field {
    display: flex;
    flex-direction: column;
    gap: 8px;
    font-size: 14px;
    font-weight: 600;
    color: #334155;
}

#crud-modal .form-field input,
#crud-modal .form-field select {
    width: 100%;
    box-sizing: border-box;
    padding: 11px 13px;
    min-height: 44px;
    border: 1px solid #cbd5e1;
    border-radius: 10px;
    background: #f8fafc;
    color: #1e293b;
    font-size: 14px;
    font-weight: 400;
}

#crud-modal .form-field input:focus,
#crud-modal .form-field select:focus {
    outline: none;
    border-color: #2563eb;
    background: white;
    box-shadow: 0 0 0 3px rgba(37, 99, 235, .12);
}

/* GURU PENGAJAR */

#crud-modal fieldset {
    padding: 12px;
    border: 1px solid #e2e8f0;
    border-radius: 12px;
}

#crud-modal legend {
    padding: 0 5px;
    font-size: 14px;
    font-weight: 600;
}

#crud-modal .teacher-options {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
    max-height: 180px;
    overflow-y: auto;
}

#crud-modal .chip {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 8px 12px;
    background: #f8fafc;
    border: 1px solid #cbd5e1;
    border-radius: 8px;
    font-size: 13px;
    cursor: pointer;
}

#crud-modal .chip:has(input:checked) {
    background: #dbeafe;
    border-color: #2563eb;
    color: #1d4ed8;
}

#crud-modal .chip input {
    width: 16px;
    height: 16px;
    accent-color: #2563eb;
}

/* FOOTER */

#crud-modal .actions {
    display: flex;
    justify-content: flex-end;
    gap: 10px;
    padding: 18px 24px;
    border-top: 1px solid #e2e8f0;
}

#crud-modal .actions button {
    padding: 10px 18px;
    border: none;
    border-radius: 9px;
    font-size: 14px;
    font-weight: 600;
    cursor: pointer;
}

#crud-modal .actions button[type="submit"] {
    background: #2563eb;
    color: white;
}

#crud-modal .actions button[type="submit"]:hover {
    background: #1d4ed8;
}

#crud-modal .actions button[data-close-modal] {
    background: #f1f5f9;
    color: #475569;
}

/* ERROR */

#crud-modal .modal-error:not([hidden]) {
    background: #fef2f2;
    color: #b91c1c;
    padding: 12px;
    border-radius: 8px;
    font-size: 13px;
}

/* HEADER MANAJEMEN */

#management-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 20px;
    margin-bottom: 24px;
}

.management-heading {
    min-width: 0;
}

#management-header .title {
    margin: 0;
}

#management-header .page-description {
    margin: 6px 0 0;
}

#management-header .btn-add-data {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    background: #1e3a8a;
    color: white;
    border: none;
    border-radius: 10px;
    padding: 12px 20px;
    font-size: 14px;
    font-weight: 600;
    cursor: pointer;
    white-space: nowrap;
    transition: background .2s ease;
}

#management-header .btn-add-data:hover {
    background: #172554;
}

/* MOBILE */

@media (max-width: 640px) {
    #management-header {
        flex-wrap: wrap;
        gap: 12px;
    }
}


</style>
