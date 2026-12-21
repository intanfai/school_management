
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
</style>

<div id="app"
     data-admin="{{ auth()->user()->role === 'admin' ? 1 : 0 }}">

    {{-- SIDEBAR --}}
    <nav>
        <div class="menu-label">MENU UTAMA</div>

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

@verbatim
<script>
const $ = s => document.querySelector(s);

const admin = $('#app').dataset.admin === '1';

const esc = v => String(v ?? '-').replace(
    /[&<>"']/g,
    c => `&#${c.charCodeAt(0)};`
);

let db = {
    teachers: [],
    classrooms: [],
    students: []
};

let tab = 'teachers';
let editId = null;

const titles = {
    teachers: 'Manajemen Guru',
    classrooms: 'Manajemen Kelas',
    students: 'Manajemen Siswa',
    report_students: 'Laporan Siswa',
    report_teachers: 'Laporan Guru',
    report_homeroom: 'Laporan Wali Kelas'
};

const reportTabs = [
    'report_students',
    'report_teachers',
    'report_homeroom'
];

async function api(url, method = 'GET', body) {
    const res = await fetch('/api/' + url, {
        method,
        headers: {
            'Accept': 'application/json',
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN':
                $('meta[name="csrf-token"]')?.content ?? ''
        },
        body: body ? JSON.stringify(body) : undefined
    });

    const data = res.status === 204
        ? null
        : await res.json();

    if (!res.ok) {
        throw new Error(
            data?.errors
                ? Object.values(data.errors).flat().join(' ')
                : data?.message || 'Terjadi kesalahan.'
        );
    }

    return data;
}

const opts = list => list.map(x => [x.id, x.name]);

const config = {
    teachers: {
        fields: () => [
            ['nip', 'NIP'],
            ['name', 'Nama'],
            ['subject', 'Mata pelajaran']
        ],
        cols: {
            NIP: x => x.nip,
            Nama: x => x.name,
            Mapel: x => x.subject
        }
    },

    classrooms: {
        fields: () => [
            ['name', 'Nama kelas'],
            [
                'homeroom_teacher_id',
                'Wali kelas',
                opts(db.teachers)
            ],
            [
                'teacher_ids',
                'Guru pengajar',
                opts(db.teachers),
                true
            ]
        ],
        cols: {
            Kelas: x => x.name,
            'Wali kelas': x => x.homeroom?.name,
            Pengajar: x =>
                (x.teachers ?? []).map(t => t.name).join(', '),
            'Jumlah siswa': x =>
                (x.students ?? []).filter(s => s.is_active).length
        }
    },

    students: {
        fields: () => [
            ['nis', 'NIS'],
            ['name', 'Nama'],
            ['classroom_id', 'Kelas', opts(db.classrooms)],
            [
                'is_active',
                'Status',
                [[1, 'Aktif'], [0, 'Nonaktif']]
            ]
        ],
        cols: {
            NIS: x => x.nis,
            Nama: x => x.name,
            Kelas: x => x.classroom?.name,
            Status: x => x.is_active ? 'Aktif' : 'Nonaktif'
        }
    }
};

function field([key, label, options, multi]) {
    if (multi) {
        return `
            <fieldset>
                <legend>${label}</legend>
                ${options.map(([v, t]) => `
                    <label class="chip">
                        <input type="checkbox"
                               name="${key}" value="${v}">
                        ${esc(t)}
                    </label>
                `).join('')}
            </fieldset>
        `;
    }

    if (!options) {
        return `
            <label>
                ${label}
                <input name="${key}" type="text">
            </label>
        `;
    }

    const first = key === 'is_active'
        ? ''
        : `<option value="">Pilih ${label}</option>`;

    return `
        <label>
            ${label}
            <select name="${key}">
                ${first}
                ${options.map(([v, t]) => `
                    <option value="${v}">${esc(t)}</option>
                `).join('')}
            </select>
        </label>
    `;
}

function table(heads, rows) {
    return `
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        ${heads.map(h => `<th>${h}</th>`).join('')}
                    </tr>
                </thead>
                <tbody>
                    ${rows || `
                        <tr>
                            <td colspan="${heads.length}">
                                Belum ada data
                            </td>
                        </tr>
                    `}
                </tbody>
            </table>
        </div>
    `;
}

/* =========================
   LAPORAN
========================= */

function renderReport() {
    let heads = [];
    let rows = [];

    if (tab === 'report_students') {
        heads = ['Kelas', 'NIS', 'Nama Siswa'];

        rows = db.classrooms.flatMap(c =>
            (c.students ?? [])
                .filter(s => s.is_active)
                .map(s => [
                    c.name,
                    s.nis,
                    s.name
                ])
        );
    }

    if (tab === 'report_teachers') {
        heads = ['Kelas', 'NIP', 'Nama Guru', 'Mapel'];

        rows = db.classrooms.flatMap(c =>
            (c.teachers ?? []).map(t => [
                c.name,
                t.nip,
                t.name,
                t.subject
            ])
        );
    }

    if (tab === 'report_homeroom') {
        heads = ['Kelas', 'Wali Kelas', 'NIS', 'Siswa'];

        rows = db.classrooms.flatMap(c =>
            (c.students ?? [])
                .filter(s => s.is_active)
                .map(s => [
                    c.name,
                    c.homeroom?.name,
                    s.nis,
                    s.name
                ])
        );
    }

    $('#content').innerHTML = `
        <div class="report-filter">
            <input type="search"
                   id="report-search"
                   placeholder="Cari nama, NIS, atau NIP...">

            <select id="report-class">
                <option value="">Semua kelas</option>

                ${db.classrooms.map(c => `
                    <option value="${esc(c.name)}">
                        ${esc(c.name)}
                    </option>
                `).join('')}
            </select>
        </div>

        <div id="report-table"></div>

        <div class="report-pagination">
            <button type="button" id="prev-page">
                ← Sebelumnya
            </button>

            <span id="page-info"></span>

            <button type="button" id="next-page">
                Selanjutnya →
            </button>
        </div>
    `;

    let page = 1;
    const perPage = 10;

    function updateTable() {
        const search = $('#report-search')
            .value.toLowerCase().trim();

        const classroom = $('#report-class').value;

        const filtered = rows.filter(row =>
            (!classroom || row[0] === classroom) &&
            row.some(v =>
                String(v ?? '')
                    .toLowerCase()
                    .includes(search)
            )
        );

        const totalPages = Math.max(
            1,
            Math.ceil(filtered.length / perPage)
        );

        page = Math.min(page, totalPages);

        const start = (page - 1) * perPage;
        const visible = filtered.slice(start, start + perPage);

        $('#report-table').innerHTML = table(
            heads,
            visible.map(row => `
                <tr>
                    ${row.map(v => `
                        <td>${esc(v)}</td>
                    `).join('')}
                </tr>
            `).join('')
        );

        $('#page-info').textContent =
            `Halaman ${page} dari ${totalPages} · ${filtered.length} data`;

        $('#prev-page').disabled = page === 1;
        $('#next-page').disabled = page === totalPages;
    }

    $('#report-search').oninput = () => {
        page = 1;
        updateTable();
    };

    $('#report-class').onchange = () => {
        page = 1;
        updateTable();
    };

    $('#prev-page').onclick = () => {
        if (page > 1) page--;
        updateTable();
    };

    $('#next-page').onclick = () => {
        page++;
        updateTable();
    };

    updateTable();
}

/* =========================
   RENDER HALAMAN
========================= */

function render() {
    editId = null;

    $('.title').textContent = titles[tab];

    document.querySelectorAll('[data-tab]').forEach(b => {
        b.classList.toggle('on', b.dataset.tab === tab);
    });

    const isReport = reportTabs.includes(tab);

    $('#report-toggle').classList.toggle('active', isReport);

    if (isReport) {
        $('#report-submenu').hidden = false;
        $('#report-toggle').setAttribute('aria-expanded', 'true');

        $('#form').innerHTML = '';
        renderReport();
        return;
    }

    const c = config[tab];

    const names = {
        teachers: 'Guru',
        classrooms: 'Kelas',
        students: 'Siswa'
    };

    $('#form').innerHTML = c && admin
        ? `
            <div class="form-title">
                Tambah Data ${names[tab]}
            </div>

            ${c.fields().map(field).join('')}

            <div class="actions">
                <button type="submit">Simpan Data</button>
                <button type="reset">Batal</button>
            </div>
        `
        : '';

    const heads = [
        ...Object.keys(c.cols),
        ...(admin ? ['Aksi'] : [])
    ];

    const rows = db[tab].map(x => `
        <tr>
            ${Object.values(c.cols).map(f => `
                <td>${esc(f(x))}</td>
            `).join('')}

            ${admin ? `
                <td>
                    <button type="button"
                            data-edit="${x.id}">
                        Edit
                    </button>

                    <button type="button"
                            data-del="${x.id}">
                        Hapus
                    </button>
                </td>
            ` : ''}
        </tr>
    `).join('');

    $('#content').innerHTML = table(heads, rows);
}

/* =========================
   LOAD DATA
========================= */

async function load() {
    const [teachers, classrooms, students] =
        await Promise.all([
            api('teachers'),
            api('classrooms'),
            api('students')
        ]);

    db = { teachers, classrooms, students };

    render();
}

/* =========================
   SIMPAN DAN UPDATE
========================= */

$('#form').onsubmit = async e => {
    e.preventDefault();

    const body = {};

    [...e.target.elements]
        .filter(el => el.name)
        .forEach(el => {
            if (el.type === 'checkbox') {
                body[el.name] ??= [];

                if (el.checked) {
                    body[el.name].push(el.value);
                }
            } else {
                body[el.name] = el.value;
            }
        });

    try {
        await api(
            editId ? `${tab}/${editId}` : tab,
            editId ? 'PUT' : 'POST',
            body
        );

        $('#msg').textContent = '';

        await load();

    } catch (err) {
        $('#msg').textContent = err.message;
    }
};

$('#form').onreset = () => {
    editId = null;
    $('#msg').textContent = '';

    const heading = $('#form .form-title');
    const submit = $('#form button[type="submit"]');

    if (heading) {
        const names = {
            teachers: 'Guru',
            classrooms: 'Kelas',
            students: 'Siswa'
        };

        heading.textContent = `Tambah Data ${names[tab]}`;
    }

    if (submit) submit.textContent = 'Simpan Data';
};

/* =========================
   TOGGLE LAPORAN
========================= */

$('#report-toggle').onclick = () => {
    const submenu = $('#report-submenu');
    const toggle = $('#report-toggle');

    submenu.hidden = !submenu.hidden;

    toggle.setAttribute(
        'aria-expanded',
        String(!submenu.hidden)
    );
};

/* =========================
   NAVIGASI, EDIT, DELETE
========================= */

$('#app').onclick = async e => {
    const button = e.target.closest('button');

    if (!button) return;

    const { tab: t, edit, del } = button.dataset;

    if (t) {
        tab = t;
        $('#msg').textContent = '';
        render();
        return;
    }

    if (edit && admin) {
        const x = db[tab].find(i => i.id == edit);

        if (!x) return;

        editId = edit;

        const heading = $('#form .form-title');
        const submit = $('#form button[type="submit"]');

        if (heading) heading.textContent = 'Edit Data';
        if (submit) submit.textContent = 'Update Data';

        [...$('#form').elements]
            .filter(el => el.name)
            .forEach(el => {
                if (el.type === 'checkbox') {
                    el.checked = (x.teachers ?? [])
                        .some(t => t.id == el.value);
                } else {
                    el.value = el.name === 'is_active'
                        ? Number(x.is_active)
                        : x[el.name] ?? '';
                }
            });

        $('#form').scrollIntoView({
            behavior: 'smooth',
            block: 'start'
        });
    }

    if (del && admin && confirm('Yakin ingin menghapus data ini?')) {
        try {
            await api(`${tab}/${del}`, 'DELETE');

            $('#msg').textContent = '';

            await load();

        } catch (err) {
            $('#msg').textContent = err.message;
        }
    }
};

load().catch(err => {
    $('#msg').textContent = err.message;
});
</script>
@endverbatim
</x-app-layout>
