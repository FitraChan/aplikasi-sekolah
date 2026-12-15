
<main class="w-full flex-1 p-4 sm:p-6 lg:p-8 space-y-6 min-w-0">

    {{-- Header --}}
    <div>
        <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight">
            Nilai Akhir Mata Pelajaran
        </h1>
        <p class="text-sm text-slate-500 mt-1">
            Kelola nilai akhir siswa berdasarkan mata pelajaran dan semester.
        </p>
    </div>

    {{-- Card utama --}}
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm">

        <div class="p-5 border-b border-slate-200 flex items-center justify-between gap-3">

                <div class="flex items-center gap-3">

                    <div class="w-10 h-10 rounded-lg bg-teal-50 border border-teal-100
                                flex items-center justify-center">

                        <svg class="w-5 h-5 text-teal-600"
                            fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">

                            <path stroke-linecap="round"
                                stroke-linejoin="round" stroke-width="2"
                                d="M9 17v-2m3 2v-4m3 4V9m3 12H6a2 2 0 01-2-2V5a2 2 0 012-2h9l5 5v11a2 2 0 01-2 2z"/>

                        </svg>

                    </div>

                    <div>
                        <h2 class="font-bold text-slate-800">
                            Data Nilai Akhir
                        </h2>
                        <p class="text-xs text-slate-500">
                            Pilih jadwal dan semester untuk melihat nilai siswa.
                        </p>
                    </div>

                </div>

                <button type="button" id="btnTambah"
                    class="shrink-0 inline-flex items-center justify-center gap-2
                        px-4 py-2.5 rounded-lg bg-[#00bfa5]
                        hover:bg-[#00a892] text-white text-sm font-semibold
                        disabled:opacity-40 disabled:cursor-not-allowed">

                    <svg class="w-4 h-4" fill="none"
                        stroke="currentColor" viewBox="0 0 24 24">

                        <path stroke-linecap="round"
                            stroke-linejoin="round" stroke-width="2"
                            d="M12 4v16m8-8H4"/>

                    </svg>

                    Tambah Nilai

                </button>

            </div>

        <div class="p-5 space-y-5">

            {{-- Filter --}}
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-end">
                               
                <div class="flex md:justify-end">
                    
                </div>

            </div>

            {{-- Informasi --}}
            <div class="flex items-center justify-between gap-3">

    <span id="totalData"
        class="text-xs font-semibold text-teal-700
               bg-teal-50 border border-teal-100
               px-3 py-1.5 rounded-full">
        0 Siswa
    </span>

    <button type="button" onclick=saveNilai()
        class="inline-flex items-center justify-center gap-2
               px-4 py-2.5 rounded-lg bg-[#00bfa5]
               hover:bg-[#00a892] text-white text-sm font-semibold
               transition disabled:opacity-40 disabled:cursor-not-allowed">

        <svg class="w-4 h-4" fill="none"
            stroke="currentColor" viewBox="0 0 24 24">

            <path stroke-linecap="round"
                stroke-linejoin="round" stroke-width="2"
                d="M5 13l4 4L19 7"/>

        </svg>

        Simpan Nilai

    </button>

</div>

            {{-- Loading --}}
            <div id="loadingData"
                class="hidden py-10 text-center text-sm text-slate-500">
                Memuat data...
            </div>                      
                    <input type="hidden" id="idjadwaltop">
                
                    <div id="tableData" class="divide-y divide-slate-100">
                    </div>                         
        </div>
    </div>

</main>


{{-- Modal --}}
<div id="modalNilai"
    class="hidden fixed inset-0 z-[100] bg-slate-900/50
           flex items-center justify-center p-4">

    <div class="bg-white w-full max-w-xl rounded-xl shadow-xl overflow-hidden">

        <div class="p-5 border-b border-slate-200 flex items-center justify-between">

            <div>
                <h3 id="judulModal" class="text-lg font-bold text-slate-800">
                    Tambah Nilai Akhir
                </h3>

                <p class="text-xs text-slate-500 mt-1">
                    Masukkan nilai akhir siswa.
                </p>
            </div>

            <button type="button" id="btnTutup"
                class="text-slate-400 hover:text-slate-700 text-2xl">
                &times;
            </button>

        </div>

        <form id="formNilai">

            <div class="p-5 space-y-4">

                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">
                        NIPD Siswa
                    </label>

                    <input type="hidden" id="id_tahun">
                    <input type="hidden" id="semester">
                    <input type="hidden" id="id_mapel">
                    <input type="hidden" id="idjadwal">




                    <input type="text" id="nipd" name="nipd"
                        placeholder="Masukkan NIPD siswa"
                        class="w-full rounded-lg border border-slate-300
                               px-3 py-2.5 text-sm focus:border-teal-500
                               focus:ring-2 focus:ring-teal-500/20 focus:outline-none">

                    <p id="errorNipd" class="text-xs text-red-500 mt-1"></p>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">
                        Nilai Akhir
                    </label>

                    <input type="number" id="nilai_akhir"
                        name="nilai_akhir" min="0" max="100"
                        step="0.01" placeholder="Contoh: 85"
                        class="w-full rounded-lg border border-slate-300
                               px-3 py-2.5 text-sm focus:border-teal-500
                               focus:ring-2 focus:ring-teal-500/20 focus:outline-none">

                    <p id="errorNilai" class="text-xs text-red-500 mt-1"></p>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">
                        Deskripsi
                    </label>

                    <textarea id="deskripsi" name="deskripsi" rows="4"
                        placeholder="Deskripsi pencapaian siswa..."
                        class="w-full rounded-lg border border-slate-300
                               px-3 py-2.5 text-sm focus:border-teal-500
                               focus:ring-2 focus:ring-teal-500/20 focus:outline-none"></textarea>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">
                        Status
                    </label>

                    <select id="status" name="status"
                        class="w-full rounded-lg border border-slate-300
                               px-3 py-2.5 text-sm focus:border-teal-500
                               focus:ring-2 focus:ring-teal-500/20 focus:outline-none">

                        <option value="draft">Draft</option>
                        <option value="final">Final</option>

                    </select>
                </div>

                <div id="errorNilaiBox"
                    class="hidden text-sm text-red-600 bg-red-50
                           border border-red-100 rounded-lg p-3">
                </div>

            </div>

            <div class="p-5 border-t border-slate-200 flex justify-end gap-2">

                <button type="button" id="btnBatal"
                    class="px-4 py-2.5 rounded-lg border border-slate-300
                           text-slate-600 text-sm font-semibold hover:bg-slate-50">
                    Batal
                </button>

                <button type="submit" id="btnSimpan"
                    class="px-5 py-2.5 rounded-lg bg-[#00bfa5]
                           hover:bg-[#00a892] text-white text-sm font-semibold">
                    Simpan
                </button>

            </div>

        </form>

    </div>
</div>


@push('scripts')

<link href="https://cdn.jsdelivr.net/npm/tom-select@2.4.3/dist/css/tom-select.css"
    rel="stylesheet">

<script src="https://cdn.jsdelivr.net/npm/tom-select@2.4.3/dist/js/tom-select.complete.min.js"></script>

<style>
    .ts-control {
        border-radius: 0.5rem !important;
        border-color: #cbd5e1 !important;
        padding: 10px 12px !important;
        font-size: 0.875rem !important;
        box-shadow: none !important;
    }

    .ts-control.focus {
        border-color: #14b8a6 !important;
        box-shadow: 0 0 0 2px rgb(20 184 166 / 15%) !important;
    }

    .ts-dropdown {
        border-radius: 0.5rem !important;
        border-color: #cbd5e1 !important;
        font-size: 0.875rem !important;
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const urlNilai = '/penilaian/nilai-akhir-mapel';

    let changedRowsharian = {};

    window.tableData = new Tabulator("#tableData", {
        layout: "fitColumns",
        placeholder: "Belum ada data nilai siswa",     
        columns: [
            {
                title: "No",
                width: 70,
                hozAlign: "center",
                headerHozAlign: "center",
                formatter: "rownum"
            },
            {
                title: "NIPD",
                field: "nipd",
                width: 140,
                hozAlign: "center",
                headerHozAlign: "center",
            },
            {
                title: "Nama Siswa",
                field: "siswa.nama_lengkap",
                minWidth: 200,
                formatter: function(cell) {
                    return escapeHTML(cell.getValue() ?? '-');
                }
            },
           {
                title: "Nilai Akhir",
                field: "nilai_akhir",
                width: 130,
                hozAlign: "center",
                headerHozAlign: "center",

                editor: "number",
                editorParams: {
                    min: 0,
                    max: 100,
                    step: 0.01
                },

                formatter: function(cell) {
                    return cell.getValue() ?? '-';
                }
            },
            {
                title: "Status",
                field: "status",
                width: 130,
                hozAlign: "center",
                headerHozAlign: "center",
                formatter: function(cell) {
                    const status = cell.getValue();

                    const statusClass = status === 'final'
                        ? 'bg-teal-50 text-teal-700 border-teal-100'
                        : 'bg-amber-50 text-amber-700 border-amber-100';

                    return `
                        <span class="inline-flex px-3 py-1 rounded-full
                                    border text-xs font-semibold ${statusClass}">
                            ${escapeHTML(status ?? '-')}
                        </span>
                    `;
                }
            },
            {
                title: "Aksi",
                width: 100,
                hozAlign: "center",
                headerHozAlign: "center",
                headerSort: false,
                formatter: function(cell) {
                    const id = cell.getData().id;

                    return `
                        <button type="button"
                            onclick="editNilai(${id})"
                            class="px-3 py-1.5 rounded-md bg-amber-50
                                text-amber-700 hover:bg-amber-100
                                text-xs font-semibold">
                            Edit
                        </button>
                    `;
                }
            }
        ]
    });

    
    window.tableData.on("cellEdited", function(cell) {


        let rowData = cell.getRow().getData();
        let id = rowData.id;

        if (!changedRowsharian[id]) {

            const {
                nama_lengkap,
                ...data
            } = rowData;

            changedRowsharian[id] = data;

        } else {

            changedRowsharian[id][cell.getField()] = cell.getValue();
        }





    });


   
    const semesterSelect = document.getElementById('semester');

    const btnTambah = document.getElementById('btnTambah');
    const formNilai = document.getElementById('formNilai');
    const modalNilai = document.getElementById('modalNilai');

    const nipdInput = document.getElementById('nipd');
    const nilaiInput = document.getElementById('nilai_akhir');
    const deskripsiInput = document.getElementById('deskripsi');
    const statusInput = document.getElementById('status');

    const loadingData = document.getElementById('loadingData');
    const emptyData = document.getElementById('emptyData');
    const tableWrapper = document.getElementById('tableWrapper');
    const tableData = document.getElementById('tableData');
    const totalData = document.getElementById('totalData');

    const btnSimpan = document.getElementById('btnSimpan');

    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;

    let dataNilai = [];
    let editId = null;

    function headers(json = true) {
        const result = {
            'Accept': 'application/json',
            'X-CSRF-TOKEN': csrfToken
        };

        if (json) {
            result['Content-Type'] = 'application/json';
        }

        return result;
    }

    function escapeHTML(value) {
        return String(value ?? '').replace(/[&<>"']/g, char => ({
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#039;'
        })[char]);
    }

    function notif(message) {
        alert(message);
    }

    

    function resetError() {
        document.getElementById('errorNipd').textContent = '';
        document.getElementById('errorNilai').textContent = '';

        const box = document.getElementById('errorNilaiBox');
        box.textContent = '';
        box.classList.add('hidden');
    }

    function openModal(edit = false) {
        resetError();

        document.getElementById('judulModal').textContent = edit
            ? 'Edit Nilai Akhir'
            : 'Tambah Nilai Akhir';

        modalNilai.classList.remove('hidden');
    }

    function closeModal() {
        modalNilai.classList.add('hidden');
        formNilai.reset();
        resetError();
        editId = null;
    }

    // Ambil data nilai
    window.loadNilai = async function(idjadwal,id_tahun,semester,id_mapel) {
               
        if (!idjadwal) {
            dataNilai = [];          
            return;
        }

       
        try {

        console.log('idjadwal',idjadwal,'id_tahun',id_tahun,'semester',semester,'id_mapel',id_mapel);
        

            document.getElementById('idjadwal').value = idjadwal;
            document.getElementById('id_tahun').value = id_tahun;
            document.getElementById('semester').value = semester;
            document.getElementById('id_mapel').value = id_mapel;



           document.getElementById('idjadwaltop').value = idjadwal;


        } catch (error) {

            console.error(error);
            notif(error.message);

        } finally {

            loadingData.classList.add('hidden');

        }
    }

  

    // Event filter
    function updateFilter() {


        btnTambah.disabled = !lengkap;

        if (lengkap) {
            loadNilai();
        } else {
            dataNilai = [];
          
        }
    }

   

    // Tambah
    btnTambah.addEventListener('click', function () {

        editId = null;
        // formNilai.reset();

        openModal(false);

    });

    // Tutup modal
    document.getElementById('btnTutup').addEventListener('click', closeModal);
    document.getElementById('btnBatal').addEventListener('click', closeModal);

    modalNilai.addEventListener('click', function (e) {
        if (e.target === modalNilai) closeModal();
    });

    // Simpan
    formNilai.addEventListener('submit', async function (e) {

        e.preventDefault();
        resetError();

       
        const idJadwal = document.getElementById('idjadwal').value;
        const idMapel = document.getElementById('id_mapel').value;

        const idTahun = document.getElementById('id_tahun').value;
        const semester = document.getElementById('semester').value;



        const option = getSelectedJadwal();

        if (!idjadwal) {
            notif('Pilih jadwal dan semester terlebih dahulu.');
            return;
        }

        const payload = {
            nipd: nipdInput.value.trim(),
            idjadwal: idJadwal,
            id_mapel: idMapel,
            id_thn_ajaran: idTahun,
            semester: semester,
            nilai_akhir: nilaiInput.value === '' ? null : nilaiInput.value,
            deskripsi: deskripsiInput.value,
            status: statusInput.value
        };

        btnSimpan.disabled = true;
        btnSimpan.textContent = 'Menyimpan...';

        try {

            const response = await fetch(
                editId ? `${urlNilai}/${editId}` : urlNilai,
                {
                    method: 'POST',
                    headers: headers(),
                    body: JSON.stringify(payload)
                }
            );

            const result = await response.json();

            if (!response.ok) {

                if (response.status === 422 && result.errors) {

                    document.getElementById('errorNipd').textContent =
                        result.errors.nipd?.[0] ?? '';

                    document.getElementById('errorNilai').textContent =
                        result.errors.nilai_akhir?.[0] ?? '';

                    return;
                }

                throw new Error(result.message || 'Gagal menyimpan nilai.');
            }

            notif(result.message || 'Nilai akhir berhasil disimpan.');
            window.tableData.setData(
                        `${urlCP}?idjadwal=${encodeURIComponent(idJadwal)}`
            );
            closeModal();
          //  loadNilai();

        } catch (error) {

            console.error(error);

            const box = document.getElementById('errorNilaiBox');
            box.textContent = error.message;
            box.classList.remove('hidden');

        } finally {

            btnSimpan.disabled = false;
            btnSimpan.textContent = 'Simpan';

        }

    });

    // Edit
    window.editNilai = function (id) {

        const row = window.tableData.getRow(id);

        if (!row) {
            console.warn('Data nilai tidak ditemukan:', id);
            return;
        }

        const item = row.getData();

        editId = item.id;

        // Data jadwal
        document.getElementById('id_tahun').value = item.id_tahun ?? '';
        document.getElementById('semester').value = item.semester ?? '';
        document.getElementById('id_mapel').value = item.id_mapel ?? '';
        document.getElementById('idjadwal').value = item.idjadwal ?? '';

        // Data nilai
        nipdInput.value = item.nipd ?? '';
        nilaiInput.value = item.nilai_akhir ?? '';
        deskripsiInput.value = item.deskripsi ?? '';
        statusInput.value = item.status ?? 'draft';

        // Judul modal
        document.getElementById('judulModal').textContent = 'Edit Nilai Akhir';

        openModal(true);
    };

});



 async function saveNilai() {

        try {



            const response = await fetch("{{ url('/nilai/nilai-akhir/update') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document
                        .querySelector('meta[name="csrf-token"]')
                        .getAttribute('content')
                },
                body: JSON.stringify({
                    rows: Object.values(changedRowsharian)
                })
            });

            const result = await response.json();

            changedRowsharian = {};

           

            Swal.fire({
            icon: result.success ? 'success' : 'warning',
            title: result.title,
            text: result.msg
        });
                       
            console.log(result);

        } catch (error) {

            console.error(error);

                        console.log('gagal');

                          Swal.fire({
            icon: 'error',
            title: 'Error',
            text: 'Terjadi kesalahan pada server'
        });


            
        }
    }
</script>

@endpush