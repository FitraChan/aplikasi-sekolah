<link href="https://cdn.jsdelivr.net/npm/tom-select@2.4.3/dist/css/tom-select.css" rel="stylesheet">

<main class="w-full flex-1 p-4 sm:p-6 lg:p-8 space-y-6 min-w-0">

    {{-- HEADER --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight">
                Manajemen Penilaian
            </h1>

            <p class="text-sm text-slate-500 mt-1">
                Kelola penilaian formatif dan sumatif berdasarkan jadwal mata pelajaran.
            </p>
        </div>
    </div>

    {{-- CARD PILIH JADWAL --}}
    <section class="bg-white rounded-xl border border-slate-200 shadow-sm">

        <div class="flex items-center justify-between gap-3 p-5 border-b border-slate-200">

            {{-- Icon dan Judul --}}
            <div class="flex items-center gap-3 min-w-0">

                <div class="w-10 h-10 shrink-0 rounded-lg bg-teal-50 border border-teal-100
                    flex items-center justify-center text-teal-600">

                    <svg class="w-5 h-5" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M8 7V3m8 4V3M3 11h18M5 5h14a2 2 0 012 2v12a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2z" />
                    </svg>

                </div>

                <div class="min-w-0">
                    <h2 id="judulJadwal" class="text-base font-semibold text-slate-800">
                        Pilih Jadwal Mata Pelajaran
                    </h2>

                    <p id="deskripsiJadwal" class="text-xs text-slate-500 mt-0.5">
                        Tentukan kelas dan mata pelajaran yang akan dinilai.
                    </p>
                </div>

            </div>

            {{-- Tombol Tambah --}}
            <button type="button"
                id="btnTambah"
                class="inline-flex items-center gap-2 px-4 py-2.5 shrink-0
               bg-teal-600 hover:bg-teal-700 text-white
               text-sm font-semibold rounded-lg shadow-sm transition">

                <svg class="w-4 h-4" fill="none" stroke="currentColor"
                    viewBox="0 0 24 24" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M12 5v14m-7-7h14" />
                </svg>

                Tambah
            </button>

        </div>

    </section>


    {{-- CARD DAFTAR PENILAIAN --}}
    <section class="bg-white rounded-xl border border-slate-200 shadow-sm">

        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between
                    gap-3 p-5 border-b border-slate-200">

            <div class="flex items-center gap-3">

                <div class="w-10 h-10 rounded-lg bg-teal-50 border border-teal-100
                            flex items-center justify-center text-teal-600">

                    <svg class="w-5 h-5" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 012-2h2a2 2 0 012 2v2H9V5zM9 12h6M9 16h6" />
                    </svg>

                </div>

                <div>
                    <h2 class="text-base font-semibold text-slate-800">
                        Daftar Penilaian
                    </h2>

                    <p class="text-xs text-slate-500 mt-0.5">
                        Daftar penilaian berdasarkan jadwal mata pelajaran.
                    </p>
                </div>

            </div>

            <span id="totalData"
                class="inline-flex items-center justify-center
                    text-xs font-semibold text-teal-700
                    bg-teal-50 border border-teal-100
                    px-3 py-1.5 rounded-full">
                0 Penilaian
            </span>

        </div>


        <div class="p-5">

            {{-- LOADING --}}
            <div id="loadingData" class="hidden text-center py-10">

                <div class="inline-block w-7 h-7 border-2 border-[#00bfa5]
                            border-t-transparent rounded-full animate-spin">
                </div>

                <p class="text-sm text-slate-500 mt-3">
                    Memuat data...
                </p>

            </div>








            <input type="hidden" id="idjadwaltop">



            <div id="tableData" class="divide-y divide-slate-100">
            </div>

        </div>
    </section>


    {{-- INFORMASI --}}
    <section class="bg-blue-50 rounded-xl border border-blue-100 p-5
                    flex items-start gap-4">

        <div class="text-blue-600 flex-shrink-0 mt-0.5">

            <svg class="w-6 h-6" fill="none" stroke="currentColor"
                viewBox="0 0 24 24" stroke-width="2">
                <circle cx="12" cy="12" r="10" />
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M12 16v-4m0-4h.01" />
            </svg>

        </div>

        <div class="space-y-1 text-sm leading-relaxed text-slate-600">

            <h4 class="font-semibold text-blue-700">
                Informasi
            </h4>

            <p>
                Penilaian digunakan untuk mengukur pencapaian siswa
                berdasarkan Tujuan Pembelajaran (TP). Satu penilaian
                dapat dikaitkan dengan beberapa TP.
            </p>

        </div>

    </section>

</main>


{{-- MODAL PENILAIAN --}}
<div id="modalPenilaian"
    class="hidden fixed inset-0 z-50 bg-slate-900/50
        items-center justify-center p-4">

    <div class="bg-white w-full max-w-2xl rounded-xl shadow-xl max-h-[90vh] overflow-y-auto">

        {{-- HEADER --}}
        <div class="flex items-center justify-between p-5 border-b border-slate-200">

            <div>
                <h3 class="text-base font-bold text-slate-800" id="modalTitle">
                    Tambah Penilaian
                </h3>

                <p class="text-xs text-slate-500 mt-1">
                    Lengkapi informasi penilaian.
                </p>
            </div>

            <button type="button" id="btnTutup"
                class="w-8 h-8 inline-flex items-center justify-center
                    rounded-lg text-slate-400 hover:text-red-500
                    hover:bg-red-50 transition">
                &times;
            </button>

        </div>


        {{-- FORM --}}
        <form id="formPenilaian" class="p-5 space-y-5">

            <input type="hidden" id="penilaian_id">

            <input type="hidden" id="idjadwal">


            <div>
                <label for="nama_penilaian"
                    class="block text-sm font-medium text-slate-700 mb-1.5">
                    Nama Penilaian
                </label>

                <input type="text" id="nama_penilaian"
                    required maxlength="150"
                    placeholder="Contoh: Ulangan Harian Bab 1"
                    class="w-full rounded-lg border border-slate-300 px-3 py-2.5
                        text-sm focus:border-teal-500 focus:ring-2
                        focus:ring-teal-500/20 focus:outline-none">
            </div>


            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

                <div>
                    <label for="jenis_penilaian"
                        class="block text-sm font-medium text-slate-700 mb-1.5">
                        Jenis Penilaian
                    </label>

                    <select id="jenis_penilaian" required
                        class="w-full rounded-lg border border-slate-300 px-3 py-2.5
                            text-sm focus:border-teal-500 focus:ring-2
                            focus:ring-teal-500/20 focus:outline-none">

                        <option value="">-- Pilih Jenis --</option>
                        <option value="formatif">Formatif</option>
                        <option value="sumatif">Sumatif</option>

                    </select>
                </div>


                <div>
                    <label for="kategori"
                        class="block text-sm font-medium text-slate-700 mb-1.5">
                        Kategori
                    </label>

                    <select id="kategori" required
                        class="w-full rounded-lg border border-slate-300 px-3 py-2.5
                            text-sm focus:border-teal-500 focus:ring-2
                            focus:ring-teal-500/20 focus:outline-none">

                        <option value="">-- Pilih Kategori --</option>
                        <option value="tugas">Tugas</option>
                        <option value="kuis">Kuis</option>
                        <option value="praktik">Praktik</option>
                        <option value="ujian">Ujian</option>
                        <option value="proyek">Proyek</option>
                        <option value="lainnya">Lainnya</option>

                    </select>
                </div>


                <div>
                    <label for="tanggal"
                        class="block text-sm font-medium text-slate-700 mb-1.5">
                        Tanggal Penilaian
                    </label>

                    <input type="date" id="tanggal"
                        class="w-full rounded-lg border border-slate-300 px-3 py-2.5
                            text-sm focus:border-teal-500 focus:ring-2
                            focus:ring-teal-500/20 focus:outline-none">
                </div>


                <div>
                    <label for="nilai_maksimal"
                        class="block text-sm font-medium text-slate-700 mb-1.5">
                        Nilai Maksimal
                    </label>

                    <input type="number" id="nilai_maksimal"
                        min="0" step="0.01" value="100" required
                        class="w-full rounded-lg border border-slate-300 px-3 py-2.5
                            text-sm focus:border-teal-500 focus:ring-2
                            focus:ring-teal-500/20 focus:outline-none">
                </div>

            </div>


            {{-- TP --}}
            <div>

                <label for="id_tp"
                    class="block text-sm font-medium text-slate-700 mb-1.5">
                    Tujuan Pembelajaran (TP)
                </label>

                <select id="id_tp" multiple
                    placeholder="Cari dan pilih tujuan pembelajaran...">

                </select>

                <p class="text-xs text-slate-500 mt-2">
                    Pilih satu atau beberapa TP yang berkaitan dengan penilaian ini.
                </p>

            </div>


            <div>
                <label for="keterangan"
                    class="block text-sm font-medium text-slate-700 mb-1.5">
                    Keterangan
                </label>

                <textarea id="keterangan" rows="3"
                    placeholder="Keterangan tambahan..."
                    class="w-full rounded-lg border border-slate-300 px-3 py-2.5
                        text-sm focus:border-teal-500 focus:ring-2
                        focus:ring-teal-500/20 focus:outline-none"></textarea>
            </div>


            <div id="errorPenilaian"
                class="hidden bg-red-50 border border-red-200
                    rounded-lg p-3 text-sm text-red-600">
            </div>


            {{-- FOOTER --}}
            <div class="flex items-center justify-end gap-3
                pt-4 border-t border-slate-200">

                <button type="button" id="btnBatal"
                    class="px-4 py-2.5 text-sm font-semibold
                        text-slate-600 bg-white border border-slate-300
                        rounded-lg hover:bg-slate-50 transition">
                    Batal
                </button>

                <button type="submit" id="btnSimpan"
                    class="px-4 py-2.5 bg-[#00bfa5] hover:bg-[#00a892]
                        text-white text-sm font-semibold rounded-lg
                        shadow-sm transition">
                    Simpan Penilaian
                </button>

            </div>

        </form>

    </div>
</div>




@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/tom-select@2.4.3/dist/js/tom-select.complete.min.js"></script>


<script>
    const urlPenilaian = '/nilai/penilaian';
    const urlTP = '/penilaian/tujuan-pembelajaran';

    const csrfToken = '{{ csrf_token() }}';


    // ELEMENT
    const jadwalElement = document.getElementById('idjadwal');
    const btnTambah = document.getElementById('btnTambah');

    const modalPenilaian = document.getElementById('modalPenilaian');
    const formPenilaian = document.getElementById('formPenilaian');

    const tableData = document.getElementById('tableData');
    const tableWrapper = document.getElementById('tableWrapper');

    const emptyData = document.getElementById('emptyData');
    const loadingData = document.getElementById('loadingData');

    const errorBox = document.getElementById('errorPenilaian');

    const tpSelect = new TomSelect('#id_tp', {
        plugins: ['remove_button'],
        placeholder: 'Cari dan pilih tujuan pembelajaran...',
        create: false,
        maxOptions: 1000
    });

    let dataPenilaian = [];

    window.tableData = new Tabulator("#tableData", {

        layout: "fitColumns",

        placeholder: "Belum ada penilaian",

        responsiveLayout: "hide",

        pagination: true,
        paginationSize: 10,

        columns: [

            {
                title: "No",
                formatter: "rownum",
                width: 65,
                hozAlign: "center",
                headerHozAlign: "center",
                headerSort: false,
            },

            {
                title: "Nama Penilaian",
                field: "nama_penilaian",
                minWidth: 200,
                formatter: function(cell) {

                    const data = cell.getRow().getData();

                    return `
                    <div>
                        <p class="font-semibold text-slate-800">
                            ${escapeHTML(data.nama_penilaian ?? '-')}
                        </p>

                        ${data.keterangan ? `
                            <p class="text-xs text-slate-400 mt-1">
                                ${escapeHTML(data.keterangan)}
                            </p>
                        ` : ''}
                    </div>
                `;
                }
            },

            {
                title: "Jenis",
                field: "jenis_penilaian",
                width: 130,
                hozAlign: "center",
                formatter: function(cell) {

                    const value = cell.getValue();

                    const jenisClass = value === 'formatif' ?
                        'bg-blue-50 text-blue-700 border-blue-100' :
                        'bg-green-50 text-green-700 border-green-100';

                    return `
                    <span class="inline-flex px-2.5 py-1 rounded-full
                        text-xs font-semibold border ${jenisClass}">
                        ${escapeHTML(value ?? '-')}
                    </span>
                `;
                }
            },

            {
                title: "Kategori",
                field: "kategori",
                width: 130,
                formatter: function(cell) {
                    return `
                    <span class="text-slate-600">
                        ${escapeHTML(cell.getValue() ?? '-')}
                    </span>
                `;
                }
            },

            {
                title: "Tanggal",
                field: "tanggal",
                width: 130,
                hozAlign: "center",
                formatter: function(cell) {

                    const value = cell.getValue();

                    if (!value) return '-';

                    const parts = String(value).split('-');

                    if (parts.length !== 3) {
                        return escapeHTML(value);
                    }

                    return `${parseInt(parts[2])}-${parseInt(parts[1])}-${parts[0]}`;
                }
            },

            {
                title: "Nilai Maksimal",
                field: "nilai_maksimal",
                width: 140,
                hozAlign: "center",
                headerHozAlign: "center",
                formatter: function(cell) {
                    return `
                    <span class="font-semibold text-slate-700">
                        ${escapeHTML(cell.getValue() ?? '-')}
                    </span>
                `;
                }
            },

            {
                title: "Tujuan Pembelajaran",
                field: "tujuan_pembelajaran",
                minWidth: 250,
                formatter: function(cell) {

                    const tp = cell.getValue() ?? [];

                    if (!tp.length) return '-';

                    return tp.map(function(x) {

                        const kode = x.kode_tp ?
                            `${escapeHTML(x.kode_tp)} - ` : '';

                        return `
                        <div class="text-xs text-slate-600 leading-relaxed mb-1">
                            ${kode}${escapeHTML(x.deskripsi ?? '')}
                        </div>
                    `;

                    }).join('');
                }
            },

            {
                title: "Aksi",
                field: "id",
                width: 150,
                hozAlign: "center",
                headerHozAlign: "center",
                headerSort: false,
                responsive: 0,
                formatter: function(cell) {

                    const id = Number(cell.getValue());

                    return `
                    <div class="flex items-center justify-center gap-2">

                        <button type="button"
                            onclick="editPenilaian(${id})"
                            class="px-3 py-1.5 text-xs font-semibold
                                text-blue-600 bg-blue-50
                                hover:bg-blue-100 rounded-lg">
                            Edit
                        </button>

                        <button type="button"
                            onclick="hapusPenilaian(${id})"
                            class="px-3 py-1.5 text-xs font-semibold
                                text-red-600 bg-red-50
                                hover:bg-red-100 rounded-lg">
                            Hapus
                        </button>

                    </div>
                `;
                }
            }

        ]

    });







    // TOM SELECT TP



    // ESCAPE HTML
    function escapeHTML(value) {

        return String(value ?? '').replace(/[&<>"']/g, function(char) {

            return {
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;'
            } [char];

        });

    }


    // NOTIFIKASI
    function notif(message) {
        alert(message);
    }


    // FETCH HEADERS
    function fetchHeaders() {

        return {
            'Accept': 'application/json',
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': csrfToken
        };

    }


    window.loadPenilaian = async function(idjadwal) {

        if (!idjadwal) {
            dataNilai = [];
            return;
        }


        try {

            console.log('idjadwal', idjadwal);


            document.getElementById('idjadwal').value = idjadwal;

            document.getElementById('idjadwaltop').value = idjadwal;


        } catch (error) {

            console.error(error);
            notif(error.message);

        } finally {

            loadingData.classList.add('hidden');

        }
    }





    // LOAD PENILAIAN
    async function loadPenilaian(idjadwal) {

        loadingData.classList.remove('hidden');
        emptyData.classList.add('hidden');
        tableWrapper.classList.add('hidden');

        try {

            const response = await fetch(
                `${urlPenilaian}?idjadwal=${encodeURIComponent(idjadwal)}`, {
                    headers: {
                        'Accept': 'application/json'
                    }
                }
            );

            if (!response.ok) {
                throw new Error('Gagal mengambil data penilaian.');
            }

            dataPenilaian = await response.json();

            renderTable();

        } catch (error) {

            notif(error.message);

        } finally {

            loadingData.classList.add('hidden');

        }

    }


    // RENDER TABLE
    function renderTable() {

        tableData.innerHTML = '';

        document.getElementById('totalData').textContent =
            `${dataPenilaian.length} Penilaian`;

        if (dataPenilaian.length === 0) {

            tableWrapper.classList.add('hidden');
            emptyData.classList.remove('hidden');

            emptyData.querySelector('h4').textContent =
                'Belum Ada Penilaian';

            emptyData.querySelector('p').textContent =
                'Silakan tambahkan penilaian untuk jadwal ini.';

            return;

        }

        emptyData.classList.add('hidden');
        tableWrapper.classList.remove('hidden');

        dataPenilaian.forEach(function(item, index) {

            const tp = item.tujuan_pembelajaran ?? [];

            const daftarTP = tp.map(function(x) {
                return x.kode_tp ?
                    `${x.kode_tp} - ${x.deskripsi}` :
                    x.deskripsi;
            }).join('<br>');

            const jenisClass = item.jenis_penilaian === 'formatif' ?
                'bg-blue-50 text-blue-700 border-blue-100' :
                'bg-green-50 text-green-700 border-green-100';

            const tr = document.createElement('tr');

            tr.className = 'hover:bg-slate-50 transition-colors';

            tr.innerHTML = `

            <td class="px-4 py-4 text-center">
                <span class="font-semibold text-slate-600">
                    ${index + 1}
                </span>
            </td>

            <td class="px-4 py-4">
                <p class="font-semibold text-slate-800">
                    ${escapeHTML(item.nama_penilaian)}
                </p>

                ${item.keterangan ? `
                    <p class="text-xs text-slate-400 mt-1">
                    ${escapeHTML(item.keterangan)}
                    </p>
                ` : ''}
            </td>

            <td class="px-4 py-4">
                <span class="inline-flex px-2.5 py-1 rounded-full
                    text-xs font-semibold border ${jenisClass}">
                    ${escapeHTML(item.jenis_penilaian)}
                </span>
            </td>

            <td class="px-4 py-4">
                <span class="text-slate-600">
                    ${escapeHTML(item.kategori)}
                </span>
            </td>

            <td class="px-4 py-4 text-slate-600">
                ${escapeHTML(item.tanggal || '-')}
            </td>

            <td class="px-4 py-4 text-center font-semibold text-slate-700">
                ${escapeHTML(item.nilai_maksimal)}
            </td>

            <td class="px-4 py-4 text-xs text-slate-600 leading-relaxed">
                ${daftarTP || '-'}
            </td>

            <td class="px-4 py-4">
                <div class="flex items-center justify-center gap-2">

                    <button type="button"
                        onclick="editPenilaian(${Number(item.id)})"
                        class="px-3 py-1.5 text-xs font-semibold
                            text-blue-600 bg-blue-50
                            hover:bg-blue-100 rounded-lg">
                        Edit
                    </button>

                    <button type="button"
                        onclick="hapusPenilaian(${Number(item.id)})"
                        class="px-3 py-1.5 text-xs font-semibold
                            text-red-600 bg-red-50
                            hover:bg-red-100 rounded-lg">
                        Hapus
                    </button>

                </div>
            </td>

        `;

            tableData.appendChild(tr);

        });

    }


    // LOAD TP
    async function loadTP(selected = []) {

        tpSelect.clear(true);
        tpSelect.clearOptions();

        const idjadwal = document.getElementById('idjadwal').value;

        if (!idjadwal) {
            return;
        }

        try {

            const response = await fetch(
                `${urlTP}?idjadwal=${encodeURIComponent(idjadwal)}`, {
                    headers: {
                        Accept: 'application/json'
                    }
                }
            );

            if (!response.ok) {
                throw new Error('Gagal mengambil data TP.');
            }

            const data = await response.json();

            data.forEach(function(item) {

                const tp = item.tujuan_pembelajaran;

                if (!tp) return;

                tpSelect.addOption({
                    value: String(tp.id),
                    text: `${tp.kode_tp ?? 'TP'} - ${tp.deskripsi ?? ''}`
                });

            });

            tpSelect.refreshOptions(false);


            if (selected.length) {
                tpSelect.setValue(
                    selected.map(x => String(x.id ?? x)),
                    true
                );
            }

        } catch (error) {

            notif(error.message);

        }
    }


    // BUKA MODAL
    function bukaModal() {

        modalPenilaian.classList.remove('hidden');
        modalPenilaian.classList.add('flex');

    }


    // TUTUP MODAL
    function tutupModal() {

        modalPenilaian.classList.add('hidden');
        modalPenilaian.classList.remove('flex');

    }


    // RESET FORM
    function resetForm() {

        formPenilaian.reset();

        document.getElementById('penilaian_id').value = '';

        tpSelect.clear(true);

        errorBox.classList.add('hidden');

        document.getElementById('modalTitle').textContent =
            'Tambah Penilaian';

    }


    // TAMBAH
    btnTambah.addEventListener('click', async function() {

        // resetForm();

        await loadTP();

        bukaModal();

    });


    // TUTUP MODAL
    document.getElementById('btnTutup')
        .addEventListener('click', tutupModal);

    document.getElementById('btnBatal')
        .addEventListener('click', tutupModal);

    modalPenilaian.addEventListener('click', function(e) {

        if (e.target === modalPenilaian) {
            tutupModal();
        }

    });


    // SIMPAN
    formPenilaian.addEventListener('submit', async function(e) {

        e.preventDefault();

        const id = document.getElementById('penilaian_id').value;


        const idjadwal = document.getElementById('idjadwal').value;

        const payload = {

            idjadwal: idjadwal,

            nama_penilaian: document.getElementById('nama_penilaian').value,

            jenis_penilaian: document.getElementById('jenis_penilaian').value,

            kategori: document.getElementById('kategori').value,

            tanggal: document.getElementById('tanggal').value || null,

            nilai_maksimal: document.getElementById('nilai_maksimal').value,

            keterangan: document.getElementById('keterangan').value,

            id_tp: tpSelect.getValue()

        };

        const url = id ? `${urlPenilaian}/${id}` : urlPenilaian;

        const method = id ? 'PUT' : 'POST';

        const btnSimpan = document.getElementById('btnSimpan');

        btnSimpan.disabled = true;
        btnSimpan.textContent = 'Menyimpan...';

        errorBox.classList.add('hidden');

        try {

            const response = await fetch(url, {

                method: method,

                headers: fetchHeaders(),

                body: JSON.stringify(payload)

            });

            const result = await response.json();

            if (!response.ok) {

                const errors = result.errors ?
                    Object.values(result.errors).flat().join('\n') :
                    result.message;

                throw new Error(errors || 'Gagal menyimpan penilaian.');

            }

            tutupModal();

            await loadPenilaian(idjadwal);

            notif(result.message);

        } catch (error) {

            errorBox.textContent = error.message;

            errorBox.classList.remove('hidden');

        } finally {

            btnSimpan.disabled = false;
            btnSimpan.textContent = 'Simpan Penilaian';

        }

    });


    // EDIT
    async function editPenilaian(id) {

        try {

            const response = await fetch(`${urlPenilaian}/${id}`, {
                headers: {
                    'Accept': 'application/json'
                }
            });

            if (!response.ok) {
                throw new Error('Gagal mengambil detail penilaian.');
            }

            const item = await response.json();

            //  resetForm();

            await loadTP(item.tujuan_pembelajaran ?? []);

            document.getElementById('penilaian_id').value = item.id;

            document.getElementById('nama_penilaian').value =
                item.nama_penilaian;

            document.getElementById('jenis_penilaian').value =
                item.jenis_penilaian;

            document.getElementById('kategori').value =
                item.kategori;

            document.getElementById('tanggal').value =
                item.tanggal ?? '';

            document.getElementById('nilai_maksimal').value =
                item.nilai_maksimal;

            document.getElementById('keterangan').value =
                item.keterangan ?? '';

            document.getElementById('modalTitle').textContent =
                'Edit Penilaian';

            bukaModal();

        } catch (error) {

            notif(error.message);

        }

    }

    window.editPenilaian = editPenilaian;


    // HAPUS
    async function hapusPenilaian(id) {

        if (!confirm('Apakah Anda yakin ingin menghapus penilaian ini?')) {
            return;
        }

        try {

            const response = await fetch(`${urlPenilaian}/${id}`, {

                method: 'DELETE',

                headers: fetchHeaders()

            });

            const result = await response.json();

            if (!response.ok) {
                throw new Error(result.message || 'Gagal menghapus penilaian.');
            }

            await loadPenilaian(jadwalSelect.getValue());

            notif(result.message);

        } catch (error) {

            notif(error.message);

        }

    }

    window.hapusPenilaian = hapusPenilaian;
</script>

@endpush