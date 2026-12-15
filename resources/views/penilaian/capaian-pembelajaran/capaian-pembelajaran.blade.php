<main class="w-full flex-1 p-4 sm:p-6 lg:p-8 space-y-6 min-w-0">

    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight">
                Capaian Pembelajaran
            </h1>
            <p class="text-sm text-slate-500 mt-1">
                Kelola capaian pembelajaran berdasarkan mata pelajaran dan fase.
            </p>
        </div>
    </div>

    {{-- Card utama --}}
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm">

        <div class="p-5 border-b border-slate-200 flex items-center justify-between gap-3">

    <div class="flex items-center gap-3">
        <div class="w-10 h-10 rounded-lg bg-teal-50 border border-teal-100 flex items-center justify-center">
            <svg class="w-5 h-5 text-teal-600" fill="none"
                stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round"
                    stroke-width="2" d="M12 6v12m6-6H6" />
            </svg>
        </div>

        <div>
            <h2 class="font-bold text-slate-800">Data Capaian Pembelajaran</h2>
            <p class="text-xs text-slate-500">
                Pilih mata pelajaran untuk melihat data CP.
            </p>
        </div>
    </div>

    <button type="button" id="btnTambah"
        class="inline-flex items-center gap-2 px-4 py-2.5
               rounded-lg bg-[#00bfa5] hover:bg-[#00a892]
               text-white text-sm font-semibold
               disabled:opacity-40 disabled:cursor-not-allowed
               transition">

        <svg class="w-4 h-4" fill="none" stroke="currentColor"
            viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round"
                stroke-width="2" d="M12 4v16m8-8H4" />
        </svg>

        Tambah CP
    </button>

</div>

        <div class="p-5 space-y-5">

            {{-- Filter --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 items-end">



                

            </div>
                      
            {{-- Loading --}}
            <div id="loadingData"
                class="hidden py-10 text-center text-sm text-slate-500">
                Memuat data...
            </div>
          
            <input type="hidden" id="idmapeltop">

            <div id="tableData" class="divide-y divide-slate-100">
            </div>

        </div>
    </div>

</main>

{{-- Modal Tambah/Edit --}}
<div id="modalCP"
    class="hidden fixed inset-0 z-[100] bg-slate-900/50
           flex items-center justify-center p-4">

    <div class="bg-white w-full max-w-2xl rounded-xl shadow-xl
                overflow-hidden">

        <div class="p-5 border-b border-slate-200 flex items-center justify-between">
            <div>
                <h3 id="judulModal" class="text-lg font-bold text-slate-800">
                    Tambah Capaian Pembelajaran
                </h3>
                <p class="text-xs text-slate-500 mt-1">
                    Lengkapi informasi capaian pembelajaran.
                </p>
            </div>

            <button type="button" id="btnTutup"
                class="text-slate-400 hover:text-slate-700 text-2xl">
                &times;
            </button>
        </div>

        <form id="formCP">

            <div class="p-5 space-y-4">

                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">
                        Fase
                    </label>

                    <input type="hidden" id="idmapel">

                    <select name="fase" id="fase"
                        class="w-full rounded-lg border border-slate-300
                               bg-white px-3 py-2.5 text-sm text-slate-700
                               focus:border-teal-500 focus:ring-2
                               focus:ring-teal-500/20 focus:outline-none">

                        <option value="">-- Pilih Fase --</option>
                        <option value="A">Fase A</option>
                        <option value="B">Fase B</option>
                        <option value="C">Fase C</option>
                        <option value="D">Fase D</option>
                        <option value="E">Fase E</option>
                        <option value="F">Fase F</option>

                    </select>

                    <p id="errorFase" class="text-xs text-red-500 mt-1"></p>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">
                        Deskripsi Capaian Pembelajaran
                    </label>

                    <textarea name="deskripsi" id="deskripsi" rows="6"
                        placeholder="Masukkan deskripsi capaian pembelajaran..."
                        class="w-full rounded-lg border border-slate-300
                               bg-white px-3 py-2.5 text-sm text-slate-700
                               focus:border-teal-500 focus:ring-2
                               focus:ring-teal-500/20 focus:outline-none"></textarea>

                    <p id="errorDeskripsi" class="text-xs text-red-500 mt-1"></p>
                </div>

                <div id="errorCP"
                    class="hidden text-sm text-red-600 bg-red-50
                           border border-red-100 rounded-lg p-3">
                </div>

            </div>

            <div class="p-5 border-t border-slate-200
                        flex justify-end gap-2">

                <button type="button" id="btnBatal"
                    class="px-4 py-2.5 rounded-lg border border-slate-300
                           text-slate-600 text-sm font-semibold
                           hover:bg-slate-50">
                    Batal
                </button>

                <button type="submit" id="btnSimpan"
                    class="px-5 py-2.5 rounded-lg bg-[#00bfa5]
                           hover:bg-[#00a892] text-white
                           text-sm font-semibold">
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

    .ts-dropdown .active {
        background-color: #f0fdfa !important;
        color: #0f766e !important;
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {

        const urlCP = '/penilaian/capaian-pembelajaran';

        window.tableData = new Tabulator("#tableData", {

            layout: "fitColumns",

            placeholder: "Belum ada data Capaian Pembelajaran",

            columns: [

                {
                    title: "No",
                    field: "id",
                    width: 70,
                    hozAlign: "center",
                    headerHozAlign: "center",

                    formatter: function(cell) {
                        return cell.getRow().getPosition(true);
                    }
                },

                {
                    title: "Fase",
                    field: "fase",
                    width: 130,

                    formatter: function(cell) {
                        return `
                    <span class="inline-flex px-3 py-1 rounded-full
                                 bg-teal-50 text-teal-700
                                 border border-teal-100
                                 text-xs font-bold">
                        Fase ${escapeHTML(cell.getValue() || '-')}
                    </span>
                `;
                    }
                },

                {
                    title: "Deskripsi Capaian Pembelajaran",
                    field: "deskripsi",
                    minWidth: 300,

                    formatter: function(cell) {
                        return `
                    <div class="whitespace-normal text-sm
                                text-slate-700 leading-relaxed py-2">
                        ${escapeHTML(cell.getValue() || '-')}
                    </div>
                `;
                    }
                },

                {
                    title: "Aksi",
                    field: "id",
                    width: 150,
                    hozAlign: "center",
                    headerHozAlign: "center",
                    headerSort: false,

                    formatter: function(cell) {
                        let data = cell.getRow().getData();

                        return `
                    <div class="flex items-center justify-center gap-2">

                        <button type="button"
                            onclick="editCP(${Number(data.id)})"
                            class="px-3 py-1.5 rounded-md
                                   bg-amber-50 text-amber-700
                                   hover:bg-amber-100 text-xs font-semibold">
                            Edit
                        </button>

                        <button type="button"
                            onclick="hapusCP(${Number(data.id)})"
                            class="px-3 py-1.5 rounded-md
                                   bg-red-50 text-red-600
                                   hover:bg-red-100 text-xs font-semibold">
                            Hapus
                        </button>

                    </div>
                `;
                    }
                }

            ]

        });



        const btnTambah = document.getElementById('btnTambah');
        const formCP = document.getElementById('formCP');
        const modalCP = document.getElementById('modalCP');
        const judulModal = document.getElementById('judulModal');

        const faseInput = document.getElementById('fase');
        const deskripsiInput = document.getElementById('deskripsi');

        const loadingData = document.getElementById('loadingData');
        const emptyData = document.getElementById('emptyData');
        const tableWrapper = document.getElementById('tableWrapper');
        const tableData = document.getElementById('tableData');
        const totalData = document.getElementById('totalData');

        const btnSimpan = document.getElementById('btnSimpan');

        let dataCP = [];
        let editId = null;

        // CSRF Token
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;

        function fetchHeaders(json = true) {
            const headers = {
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrfToken
            };

            if (json) {
                headers['Content-Type'] = 'application/json';
            }

            return headers;
        }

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

        function notif(message, type = 'success') {
            alert(message);
        }

        function resetError() {
            document.getElementById('errorFase').textContent = '';
            document.getElementById('errorDeskripsi').textContent = '';

            const errorBox = document.getElementById('errorCP');
            errorBox.textContent = '';
            errorBox.classList.add('hidden');
        }

        function showModal(edit = false) {
            resetError();

            modalCP.classList.remove('hidden');

            judulModal.textContent = edit ?
                'Edit Capaian Pembelajaran' :
                'Tambah Capaian Pembelajaran';
        }

        function closeModal() {
            modalCP.classList.add('hidden');
            formCP.reset();
            resetError();
            editId = null;
        }

        window.loadCP = async function(idmapel) {
            if (!idmapel) return;

            window.currentIdMapel = idmapel;

            console.log('idmapel', idmapel);

            document.getElementById('idmapel').value = idmapel;
            document.getElementById('idmapeltop').value = idmapel;

        };

        // Ambil data CP
        // async function loadCP() {

        //     if (!idMapel) {
        //         dataCP = [];
        //         return;
        //     }       
        //     try {

        //         const response = await fetch(
        //             `${urlCP}?id_mapel=${encodeURIComponent(idMapel)}`,
        //             {
        //                 headers: fetchHeaders(false)
        //             }
        //         );

        //         if (!response.ok) {
        //             throw new Error('Gagal mengambil data Capaian Pembelajaran.');
        //         }

        //         dataCP = await response.json();



        //     } catch (error) {

        //         console.error(error);
        //         notif(error.message, 'error');

        //     } finally {

        //         loadingData.classList.add('hidden');

        //     }
        // }

        // Render tabel


        // Pilih mata pelajaran


        // Tambah CP
        btnTambah.addEventListener('click', function() {

            editId = null;
            
            showModal(false);

        });

        // Tutup modal
        document.getElementById('btnTutup').addEventListener('click', closeModal);
        document.getElementById('btnBatal').addEventListener('click', closeModal);

        modalCP.addEventListener('click', function(e) {
            if (e.target === modalCP) {
                closeModal();
            }
        });

        // Simpan CP
        formCP.addEventListener('submit', async function(e) {

            e.preventDefault();

            resetError();
        const idMapel = document.getElementById('idmapel').value;


            if (!idMapel) {
                notif('Silakan pilih mata pelajaran terlebih dahulu.', 'error');
                return;
            }

            const payload = {
                id_mapel: idMapel,
                fase: faseInput.value,
                deskripsi: deskripsiInput.value
            };

            const url = editId ?
                `${urlCP}/${editId}` :
                urlCP;

            const method = editId ? 'PUT' : 'POST';

            btnSimpan.disabled = true;
            btnSimpan.textContent = 'Menyimpan...';

            try {

                const response = await fetch(url, {
                    method: method,
                    headers: fetchHeaders(),
                    body: JSON.stringify(payload)
                });

                const result = await response.json();

                if (!response.ok) {

                    if (response.status === 422 && result.errors) {
                        document.getElementById('errorFase').textContent =
                            result.errors.fase?.[0] ?? '';

                        document.getElementById('errorDeskripsi').textContent =
                            result.errors.deskripsi?.[0] ?? '';

                        return;
                    }

                    throw new Error(result.message || 'Gagal menyimpan data.');
                }

                notif(result.message || 'Data berhasil disimpan.');

                  window.tableData.setData(
                        `${urlCP}?idmapel=${encodeURIComponent(idMapel)}`
                  );

                closeModal();
                

            } catch (error) {

                console.error(error);

                const errorBox = document.getElementById('errorCP');
                errorBox.textContent = error.message;
                errorBox.classList.remove('hidden');

            } finally {

                btnSimpan.disabled = false;
                btnSimpan.textContent = 'Simpan';

            }

        });

        // Edit CP
       window.editCP = function(id) {

    // Ambil data langsung dari Tabulator
    const row = window.tableData.getRow(id);

    if (!row) {
        console.warn('Data CP tidak ditemukan:', id);
        return;
    }

    const item = row.getData();

    console.log('item', item);

    editId = item.id;

    // Isi form
    faseInput.value = item.fase ?? '';
    deskripsiInput.value = item.deskripsi ?? '';

    // Ubah judul modal
    document.getElementById('judulModal').textContent =
        'Edit Capaian Pembelajaran';

    // Tampilkan modal
    showModal(true);
};

        // Hapus CP
        window.hapusCP = async function(id) {

            const konfirmasi = confirm(
                'Apakah Anda yakin ingin menghapus Capaian Pembelajaran ini?'
            );

            if (!konfirmasi) return;

            try {

                const response = await fetch(`${urlCP}/${id}`, {
                    method: 'DELETE',
                    headers: fetchHeaders(false)
                });

                const result = await response.json();

                if (!response.ok) {
                    throw new Error(result.message || 'Gagal menghapus data.');
                }

                notif(result.message || 'Data berhasil dihapus.');
        const idMapel = document.getElementById('idmapeltop').value;

                window.tableData.setData(
                        `${urlCP}?idmapel=${encodeURIComponent(idMapel)}`
                  );


            } catch (error) {

                console.error(error);
                notif(error.message, 'error');

            }

        };

    });
</script>

@endpush