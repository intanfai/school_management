<script>
const $ = s => document.querySelector(s);

const admin = $('#app').dataset.admin === 'true';

const esc = v => String(v ?? '-').replace(
    /[&<>"']/g,
    c => `&#${c.charCodeAt(0)};`
);

let db = {
    teachers: [],
    classrooms: [],
    students: [],
    users:[]
};

let tab = 'teachers';
let editId = null;

let sortColumn = '';
let sortDirection = 'asc';

const titles = {
    teachers: 'Manajemen Guru',
    classrooms: 'Manajemen Kelas',
    students: 'Manajemen Siswa',
    report_students: 'Laporan Siswa',
    report_teachers: 'Laporan Guru',
    report_homeroom: 'Laporan Wali Kelas'
};

const names = {
    teachers: 'Guru',
    classrooms: 'Kelas',
    students: 'Siswa'
};

const reportTabs = [
    'report_students',
    'report_teachers',
    'report_homeroom'
];

const descriptions = {
    teachers: 'Kelola data guru dan mata pelajaran sekolah.',
    classrooms: 'Kelola data kelas, wali kelas, dan guru pengajar.',
    students: 'Kelola data siswa, kelas, dan status keaktifan.',
    report_students: 'Lihat dan cari laporan siswa berdasarkan kelas.',
    report_teachers: 'Lihat laporan guru pengajar berdasarkan kelas.',
    report_homeroom: 'Lihat laporan wali kelas beserta data siswa.'
};

/* =========================
   API
========================= */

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

/* =========================
   MODAL FORM
========================= */

// Gunakan form yang sudah ada di dashboard
const form = $('#form');

const modal = document.createElement('dialog');
modal.id = 'crud-modal';
modal.className = 'crud-modal';

document.body.appendChild(modal);

// Pindahkan form ke dalam modal
modal.appendChild(form);

function openModal(id = null) {
    if (!admin || !config[tab]) return;

    editId = id;

    const data = id !== null
        ? db[tab].find(x => String(x.id) === String(id))
        : null;

    if (id !== null && !data) return;

    form.innerHTML = `
        <div class="modal-header">
            <h2 class="form-title">
                ${data ? 'Edit' : 'Tambah'} Data ${names[tab]}
            </h2>

            <button
                type="button"
                class="modal-close"
                data-close-modal
                aria-label="Tutup form"
            >
                ×
            </button>
        </div>

        <div class="modal-body">
            ${config[tab].fields().map(field).join('')}

            <div class="modal-error" hidden></div>
        </div>

        <div class="actions">
            <button type="button" data-close-modal>
                Batal
            </button>

            <button type="submit">
                ${data ? 'Update Data' : 'Simpan Data'}
            </button>
        </div>
    `;

    // Isi form ketika edit
    // Isi form ketika edit
if (data) {
    [...form.elements]
        .filter(el => el.name)
        .forEach(el => {

            if (el.type === 'checkbox') {

                el.checked = (data.teachers ?? [])
                    .some(t =>
                        String(t.id) === el.value
                    );

            } else if (el.name === 'password') {

                el.value = '';

            } else if (el.name === 'email') {

                el.value = data.user?.email ?? '';

            } else {

                el.value = el.name === 'is_active'
                    ? Number(data.is_active)
                    : data[el.name] ?? '';
            }
        });
}

    modal.showModal();

    form.querySelector(
        'input:not([type="checkbox"]), select'
    )?.focus();
}

function closeModal() {
    modal.close();
}

modal.addEventListener('click', e => {
    if (e.target.closest('[data-close-modal]')) {
        closeModal();
        return;
    }

    // Tutup jika klik area luar modal
    if (e.target === modal) {
        const rect = modal.getBoundingClientRect();

        if (
            e.clientX < rect.left ||
            e.clientX > rect.right ||
            e.clientY < rect.top ||
            e.clientY > rect.bottom
        ) {
            closeModal();
        }
    }
});

modal.addEventListener('close', () => {
    editId = null;
    form.innerHTML = '';
});

/* =========================
   CONFIG DATA
========================= */

const opts = list => list.map(x => [x.id, x.name]);

const config = {
    teachers: {
        fields: () => [
            ['nip', 'NIP'],
            ['name', 'Nama'],
            ['subject', 'Mata pelajaran'],
            ['email', 'Email Login'],
            ['password', 'Password']
        ],

        cols: {
            NIP: x => x.nip,
            Nama: x => x.name,
            Email: x => x.user?.email ?? '-',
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

/* =========================
   FORM FIELD
========================= */

function field([key, label, options, multi]) {

    if (multi) {
        return `
            <fieldset class="field-full">
                <legend>${label}</legend>

                <div class="teacher-options">
                    ${options.length
                        ? options.map(([v, t]) => `
                            <label class="chip">
                                <input
                                    type="checkbox"
                                    name="${key}"
                                    value="${esc(v)}"
                                >
                                ${esc(t)}
                            </label>
                        `).join('')
                        : '<p>Belum ada data guru.</p>'
                    }
                </div>
            </fieldset>
        `;
    }

    if (!options) {

        const numeric = key === 'nip' || key === 'nis';
        const isPassword = key === 'password';
        const isEmail = key === 'email';

        const optionalPassword = isPassword
            && editId !== null
            && !!db.teachers.find(
                t => String(t.id) === String(editId)
            )?.user;

        const type = isPassword
            ? 'password'
            : isEmail
                ? 'email'
                : 'text';

        return `
            <label class="form-field">
                ${label}

                <input
                    name="${key}"
                    type="${type}"
                    placeholder="${
                        optionalPassword
                            ? 'Kosongkan jika tidak diubah'
                            : `Masukkan ${label.toLowerCase()}`
                    }"

                    ${numeric ? `
                        inputmode="numeric"
                        pattern="[0-9]+"
                        title="${label} hanya boleh berisi angka"
                        oninput="this.value = this.value.replace(/[^0-9]/g, '')"
                    ` : ''}

                    ${isPassword ? `
                        minlength="8"
                        autocomplete="new-password"
                    ` : ''}

                    ${optionalPassword ? '' : 'required'}
                >

                ${isPassword ? `
                    <small>
                        ${optionalPassword
                            ? 'Kosongkan jika password tidak diubah.'
                            : 'Minimal 8 karakter.'}
                    </small>
                ` : ''}
            </label>
        `;
    }

    const first = key === 'is_active'
        ? ''
        : `<option value="">Pilih ${label.toLowerCase()}</option>`;

    return `
        <label class="form-field">
            ${label}

            <select name="${key}" required>
                ${first}

                ${options.map(([v, t]) => `
                    <option value="${esc(v)}">
                        ${esc(t)}
                    </option>
                `).join('')}
            </select>
        </label>
    `;
}

/* =========================
   SORTING
========================= */

function sortIcon(column) {
    const active = sortColumn === column;

    return `
        <span class="sort-icon"
              style="color:${active ? '#2563eb' : '#94a3b8'};">
            ${active
                ? (sortDirection === 'asc' ? '↑' : '↓')
                : '↕'
            }
        </span>
    `;
}

/* =========================
   TABLE
========================= */

function table(heads, rows, sortable = false) {
    return `
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        ${heads.map(h => {
                            if (!sortable || h === 'Aksi') {
                                return `<th>${esc(h)}</th>`;
                            }

                            const aria = sortColumn === h
                                ? (sortDirection === 'asc'
                                    ? 'ascending'
                                    : 'descending')
                                : 'none';

                            return `
                                <th aria-sort="${aria}">
                                    <button
                                        type="button"
                                        data-sort="${esc(h)}"
                                        class="sort-header"
                                    >
                                        ${esc(h)}
                                        ${sortIcon(h)}
                                    </button>
                                </th>
                            `;
                        }).join('')}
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
    let groups = [];

    if (tab === 'report_students') {
        heads = ['Kelas', 'NIS', 'Nama Siswa'];

        groups = db.classrooms.map(c => ({
            classroom: c.name,
            rows: (c.students ?? [])
                .filter(s => s.is_active)
                .map(s => [s.nis, s.name])
        }));
    }

    if (tab === 'report_teachers') {
        heads = ['Kelas', 'NIP', 'Nama Guru', 'Mapel'];

        groups = db.classrooms.map(c => ({
            classroom: c.name,
            rows: (c.teachers ?? []).map(t => [
                t.nip,
                t.name,
                t.subject
            ])
        }));
    }

    if (tab === 'report_homeroom') {
        heads = ['Kelas', 'Wali Kelas', 'NIS', 'Siswa'];

        groups = db.classrooms.map(c => ({
            classroom: c.name,
            homeroom: c.homeroom?.name,
            rows: (c.students ?? [])
                .filter(s => s.is_active)
                .map(s => [s.nis, s.name])
        }));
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

        const filtered = groups
            .filter(g =>
                !classroom || g.classroom === classroom
            )
            .map(g => ({
                ...g,
                rows: g.rows.filter(row =>
                    [g.classroom, g.homeroom, ...row]
                        .some(v =>
                            String(v ?? '')
                                .toLowerCase()
                                .includes(search)
                        )
                )
            }))
            .filter(g => g.rows.length > 0);

        const totalPages = Math.max(
            1,
            Math.ceil(filtered.length / perPage)
        );

        page = Math.min(page, totalPages);

        const start = (page - 1) * perPage;

        const visible = filtered.slice(
            start,
            start + perPage
        );

        const rows = visible.map(g =>
            g.rows.map((row, i) => `
                <tr>
                    ${i === 0 ? `
                        <td rowspan="${g.rows.length}">
                            <strong>${esc(g.classroom)}</strong>
                        </td>

                        ${tab === 'report_homeroom' ? `
                            <td rowspan="${g.rows.length}">
                                ${esc(g.homeroom)}
                            </td>
                        ` : ''}
                    ` : ''}

                    ${row.map(v => `
                        <td>${esc(v)}</td>
                    `).join('')}
                </tr>
            `).join('')
        ).join('');

        $('#report-table').innerHTML = table(heads, rows);

        const totalData = filtered.reduce(
            (total, g) => total + g.rows.length,
            0
        );

        $('#page-info').textContent =
            `Halaman ${page} dari ${totalPages} · ${totalData} data`;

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
    $('.title').textContent = titles[tab];

    $('.page-description').textContent = descriptions[tab];

    // HEADER JUDUL DAN TOMBOL TAMBAH
    const title = $('.title');
    const description = $('.page-description');

    let header = $('#management-header');

    if (!header) {
        header = document.createElement('div');
        header.id = 'management-header';

        title.parentNode.insertBefore(header, title);

        const heading = document.createElement('div');
        heading.className = 'management-heading';

        heading.appendChild(title);
        heading.appendChild(description);

        header.appendChild(heading);
    }

    // Hapus tombol lama saat pindah halaman
    header.querySelector('[data-add]')?.remove();

    const isReport = reportTabs.includes(tab);

    if (admin && !isReport) {
        const addButton = document.createElement('button');

        addButton.type = 'button';
        addButton.className = 'btn-add-data';
        addButton.dataset.add = '';
        addButton.textContent = `+ Tambah ${names[tab]}`;

        header.appendChild(addButton);
    }
    document.querySelectorAll('[data-tab]').forEach(b => {
        b.classList.toggle('on', b.dataset.tab === tab);
    });

    

    $('#report-toggle').classList.toggle('active', isReport);

    if (isReport) {
        $('#report-submenu').hidden = false;
        $('#report-toggle').setAttribute('aria-expanded', 'true');

        renderReport();
        return;
    }

    const c = config[tab];

    let filterOptions = [];

    if (tab === 'teachers') {
        filterOptions = [...new Set(
            db.teachers.map(t => t.subject).filter(Boolean)
        )].map(s => [s, s]);
    }

    if (tab === 'classrooms') {
        filterOptions = db.teachers.map(t => [t.id, t.name]);
    }

    if (tab === 'students') {
        filterOptions = db.classrooms.map(c => [c.id, c.name]);
    }

    const filterLabels = {
        teachers: 'Semua Mata Pelajaran',
        classrooms: 'Semua Wali Kelas',
        students: 'Semua Kelas'
    };

    // TOMBOL TAMBAH DAN FILTER
    $('#content').innerHTML = `
    <div class="report-filter">
            <input
                type="search"
                id="data-search"
                placeholder="Cari data ${names[tab]}..."
            >

            <select id="data-filter">
                <option value="">${filterLabels[tab]}</option>

                ${filterOptions.map(([v, label]) => `
                    <option value="${esc(v)}">
                        ${esc(label)}
                    </option>
                `).join('')}
            </select>

            ${tab === 'students' ? `
                <select id="status-filter">
                    <option value="">Semua Status</option>
                    <option value="1">Aktif</option>
                    <option value="0">Nonaktif</option>
                </select>
            ` : ''}
        </div>

        <div id="data-table"></div>

        <div class="report-pagination">
            <button type="button" id="data-prev">
                ← Sebelumnya
            </button>

            <span id="data-page-info"></span>

            <button type="button" id="data-next">
                Selanjutnya →
            </button>
        </div>
    `;

    let page = 1;
    const perPage = 10;

    function updateDataTable() {
        const search = $('#data-search')
            .value.toLowerCase().trim();

        const filter = $('#data-filter').value;

        const status = $('#status-filter')?.value ?? '';

        const filtered = db[tab].filter(x => {
            const matchesSearch = Object.values(c.cols)
                .some(fn =>
                    String(fn(x) ?? '')
                        .toLowerCase()
                        .includes(search)
                );

            let matchesFilter = true;

            if (filter !== '') {
                if (tab === 'teachers') {
                    matchesFilter = x.subject === filter;
                }

                if (tab === 'classrooms') {
                    matchesFilter =
                        String(x.homeroom_teacher_id) === filter;
                }

                if (tab === 'students') {
                    matchesFilter =
                        String(x.classroom_id) === filter;
                }
            }

            const matchesStatus = status === ''
                || Number(x.is_active) === Number(status);

            return matchesSearch && matchesFilter && matchesStatus;
        });

        // SORTING
        if (sortColumn && c.cols[sortColumn]) {
            const getValue = c.cols[sortColumn];

            filtered.sort((a, b) => {
                const valueA = getValue(a) ?? '';
                const valueB = getValue(b) ?? '';

                const comparison = String(valueA).localeCompare(
                    String(valueB),
                    'id',
                    {
                        numeric: true,
                        sensitivity: 'base'
                    }
                );

                return sortDirection === 'asc'
                    ? comparison
                    : -comparison;
            });
        }

        const totalPages = Math.max(
            1,
            Math.ceil(filtered.length / perPage)
        );

        page = Math.min(page, totalPages);

        const start = (page - 1) * perPage;

        const visible = filtered.slice(
            start,
            start + perPage
        );

        const heads = [
            ...Object.keys(c.cols),
            ...(admin ? ['Aksi'] : [])
        ];

        const rows = visible.map(x => `
            <tr>
                ${Object.values(c.cols).map(fn => `
                    <td>${esc(fn(x))}</td>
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

        $('#data-table').innerHTML = table(heads, rows, true);

        $('#data-page-info').textContent =
            `Halaman ${page} dari ${totalPages} · ${filtered.length} data`;

        $('#data-prev').disabled = page === 1;
        $('#data-next').disabled = page === totalPages;
    }

    // SEARCH
    $('#data-search').oninput = () => {
        page = 1;
        updateDataTable();
    };

    // FILTER
    $('#data-filter').onchange = () => {
        page = 1;
        updateDataTable();
    };

    if ($('#status-filter')) {
        $('#status-filter').onchange = () => {
            page = 1;
            updateDataTable();
        };
    }

    // SORTING
    $('#data-table').onclick = e => {
        const button = e.target.closest('[data-sort]');

        if (!button) return;

        const column = button.dataset.sort;

        if (sortColumn === column) {
            sortDirection = sortDirection === 'asc'
                ? 'desc'
                : 'asc';
        } else {
            sortColumn = column;
            sortDirection = 'asc';
        }

        page = 1;
        updateDataTable();
    };

    // PAGINATION
    $('#data-prev').onclick = () => {
        if (page > 1) page--;
        updateDataTable();
    };

    $('#data-next').onclick = () => {
        page++;
        updateDataTable();
    };

    updateDataTable();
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

    db = {
        teachers,
        classrooms,
        students
    };

    render();
}

/* =========================
   SIMPAN DAN UPDATE
========================= */

form.onsubmit = async e => {
    e.preventDefault();

    const body = {};
    const currentTab = tab;
    const currentId = editId;

    const submit = form.querySelector('[type="submit"]');
    const errorBox = form.querySelector('.modal-error');

    errorBox.hidden = true;
    errorBox.textContent = '';

    [...form.elements]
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

    if (currentTab === 'classrooms') {
        body.teacher_ids ??= [];
    }

    submit.disabled = true;
    submit.textContent = 'Menyimpan...';

    try {
        await api(
            currentId !== null
                ? `${currentTab}/${currentId}`
                : currentTab,
            currentId !== null ? 'PUT' : 'POST',
            body
        );

        closeModal();

        $('#msg').textContent = '';

        await load();

    } catch (err) {
        if (modal.open) {
            errorBox.textContent = err.message;
            errorBox.hidden = false;
        } else {
            $('#msg').textContent = err.message;
        }

    } finally {
        submit.disabled = false;
        submit.textContent = currentId !== null
            ? 'Update Data'
            : 'Simpan Data';
    }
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
   MODAL KONFIRMASI HAPUS
========================= */

const deleteModal = document.createElement('dialog');

deleteModal.id = 'delete-modal';
deleteModal.className = 'confirm-modal';

deleteModal.innerHTML = `
    <div class="confirm-content">

        <div class="confirm-icon delete-icon">
            <svg width="30" height="30"
                 viewBox="0 0 24 24"
                 fill="none"
                 stroke="currentColor"
                 stroke-width="1.8">
                <path d="M3 6h18"/>
                <path d="M8 6V3h8v3"/>
                <path d="M5 6l1 15h12l1-15"/>
                <path d="M10 10v7m4-7v7"/>
            </svg>
        </div>

        <h2>Konfirmasi Hapus</h2>

        <p id="delete-message"></p>

        <div id="delete-error"
             class="modal-error"
             hidden>
        </div>

        <div class="confirm-actions">

            <button type="button"
                    class="confirm-cancel"
                    id="cancel-delete">
                Batal
            </button>

            <button type="button"
                    class="confirm-danger"
                    id="confirm-delete">
                Ya, Hapus
            </button>

        </div>

    </div>
`;

document.body.appendChild(deleteModal);

let pendingDelete = null;

function openDeleteModal(id) {
    if (!admin || !config[tab]) return;

    pendingDelete = {
        tab,
        id
    };

    const data = db[tab].find(
        x => String(x.id) === String(id)
    );

    $('#delete-message').textContent =
        `Yakin ingin menghapus data ${names[tab]} "${data?.name ?? ''}"? Tindakan ini tidak dapat dibatalkan.`;

    $('#delete-error').hidden = true;
    $('#delete-error').textContent = '';

    deleteModal.showModal();
}

$('#cancel-delete').onclick = () => {
    deleteModal.close();
};

deleteModal.addEventListener('close', () => {
    pendingDelete = null;
});

$('#confirm-delete').onclick = async () => {
    if (!pendingDelete) return;

    const { tab: targetTab, id } = pendingDelete;

    const button = $('#confirm-delete');
    const errorBox = $('#delete-error');

    button.disabled = true;
    button.textContent = 'Menghapus...';

    errorBox.hidden = true;

    try {
        await api(`${targetTab}/${id}`, 'DELETE');

        deleteModal.close();

        $('#msg').textContent = '';

        await load();

    } catch (err) {
        if (deleteModal.open) {
            errorBox.textContent = err.message;
            errorBox.hidden = false;
        } else {
            $('#msg').textContent = err.message;
        }

    } finally {
        button.disabled = false;
        button.textContent = 'Ya, Hapus';
    }
};

/* =========================
   NAVIGASI, TAMBAH, EDIT, DELETE
========================= */

$('#app').onclick = async e => {
    const button = e.target.closest('button');

    if (!button) return;

    const {
        tab: t,
        add,
        edit,
        del
    } = button.dataset;

    // NAVIGASI
    if (t) {
        tab = t;

        sortColumn = '';
        sortDirection = 'asc';

        $('#msg').textContent = '';

        render();
        return;
    }

    // TAMBAH DATA
    if (add !== undefined && admin) {
        openModal();
        return;
    }

    // EDIT DATA
    if (edit && admin) {
        openModal(edit);
        return;
    }

   
   // HAPUS DATA
    if (del && admin) {
        openDeleteModal(del);
        return;
    }
};

/* =========================
   INITIAL LOAD
========================= */

load().catch(err => {
    $('#msg').textContent = err.message;
});
</script>