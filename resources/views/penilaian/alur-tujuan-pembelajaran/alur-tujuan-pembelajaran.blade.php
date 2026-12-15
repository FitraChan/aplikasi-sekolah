<link href="https://cdn.jsdelivr.net/npm/tom-select@2.4.3/dist/css/tom-select.css" rel="stylesheet">

<main class="w-full flex-1 p-4 sm:p-6 lg:p-8 space-y-6 min-w-0">

    {{-- HEADER --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight">
                Alur Tujuan Pembelajaran
            </h1>

            <p class="text-sm text-slate-500 mt-1">
                Kelola urutan tujuan pembelajaran berdasarkan jadwal mata pelajaran.
            </p>
        </div>
    </div>


    {{-- CARD DAFTAR ATP --}}
    <section class="bg-white rounded-xl border border-slate-200 shadow-sm">

        {{-- CARD HEADER --}}
        {{-- CARD HEADER --}}
        <div class="flex flex-col gap-3 border-b border-slate-200 p-5 sm:flex-row sm:items-center sm:justify-between">

            <div class="flex items-center gap-3">

                <div class="flex h-10 w-10 items-center justify-center rounded-lg border border-teal-100 bg-teal-50 text-teal-600">

                    <svg class="h-5 w-5" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M8 6h13M8 12h13M8 18h13M3 6h.01M3 12h.01M3 18h.01" />
                    </svg>

                </div>

                <div>
                    <h2 class="text-base font-semibold text-slate-800">
                        Daftar Alur Tujuan Pembelajaran
                    </h2>

                    <p class="mt-0.5 text-xs text-slate-500">
                        Urutan TP yang akan diajarkan kepada siswa.
                    </p>
                </div>

            </div>

            <div class="flex flex-wrap items-center gap-2">

                <span id="totalData"
                    class="inline-flex items-center justify-center rounded-full
                   border border-teal-100 bg-teal-50 px-3 py-1.5
                   text-xs font-semibold text-teal-700">
                    0 TP
                </span>

                <button type="button"
                    id="btnTambah"
                    class="inline-flex items-center gap-2 rounded-xl
                   bg-[#02BC9C] px-4 py-2.5 text-sm font-semibold
                   text-white shadow-sm transition
                   hover:bg-[#00A98C] focus:outline-none
                   focus:ring-2 focus:ring-[#02BC9C]/30">

                    <i data-lucide="plus" class="h-4 w-4"></i>

                    <span>Tambah ATP</span>

                </button>

            </div>

        </div>


        {{-- CARD CONTENT --}}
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

                <input type="hidden"  id="idjadwaltop">


                <div id="tableData"></div>

    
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
                Alur Tujuan Pembelajaran digunakan untuk menentukan urutan
                TP yang akan diajarkan pada suatu jadwal mata pelajaran.
                Satu jadwal dapat memiliki beberapa TP.
            </p>

        </div>

    </section>

</main>


{{-- MODAL TAMBAH ATP --}}
<div id="modalATP"
    class="hidden fixed inset-0 z-50 bg-slate-900/50
           items-center justify-center p-4">

    <div class="bg-white w-full max-w-xl rounded-xl shadow-xl">

        {{-- MODAL HEADER --}}
        <div class="flex items-center justify-between p-5 border-b border-slate-200">

            <div>
                <h3 class="text-base font-bold text-slate-800">
                    Tambah Tujuan Pembelajaran
                </h3>

                <p class="text-xs text-slate-500 mt-1">
                    Masukkan TP ke dalam alur pembelajaran.
                </p>
            </div>

            <button type="button" id="btnTutup"
                class="w-8 h-8 inline-flex items-center justify-center
                       rounded-lg text-slate-400 hover:text-red-500
                       hover:bg-red-50 transition">
                &times;
            </button>

        </div>


        {{-- MODAL BODY --}}
        <form id="formATP" class="p-5 space-y-5">

            <div>
                <label for="id_tp"
                    class="block text-sm font-medium text-slate-700 mb-1.5">
                    Tujuan Pembelajaran
                </label>

                <input type="hidden"  id="idjadwal">

                <select name="id_tp" id="id_tp" required
                    class="w-full rounded-lg border border-slate-300
                           bg-white px-3 py-2.5 text-sm text-slate-700
                           focus:border-teal-500 focus:ring-2
                           focus:ring-teal-500/20 focus:outline-none transition">

                    <option value="">-- Pilih Tujuan Pembelajaran --</option>

                </select>
            </div>


            <div>
                <label for="urutan"
                    class="block text-sm font-medium text-slate-700 mb-1.5">
                    Urutan Pembelajaran
                </label>

                <input type="number" name="urutan" id="urutan"
                    min="1" required
                    class="w-full rounded-lg border border-slate-300
                           bg-white px-3 py-2.5 text-sm text-slate-700
                           focus:border-teal-500 focus:ring-2
                           focus:ring-teal-500/20 focus:outline-none transition">
            </div>


            <div id="errorATP"
                class="hidden bg-red-50 border border-red-200
                       rounded-lg p-3 text-sm text-red-600">
            </div>


            {{-- MODAL FOOTER --}}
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
                    Simpan
                </button>

            </div>

        </form>

    </div>
</div>







@push('scripts')

<script src="https://cdn.jsdelivr.net/npm/tom-select@2.4.3/dist/js/tom-select.complete.min.js"></script>

<script>
    const urlATP = '/penilaian/alur-tujuan-pembelajaran';
    const urlTP = '/penilaian/tujuan-pembelajaran';

    const csrfToken = '{{ csrf_token() }}';




    window.tableData = new Tabulator("#tableData", {

        layout: "fitColumns",


        placeholder: "Belum ada data Alur Tujuan Pembelajaran",

        columns: [

            {
                title: "Urutan",
                field: "urutan",
                width: 90,
                hozAlign: "center",
                headerHozAlign: "center",

                formatter: function(cell) {
                    return `
                    <span class="inline-flex items-center justify-center
                                 w-8 h-8 rounded-lg bg-teal-50
                                 text-[#00B686] font-bold">
                        ${escapeHTML(cell.getValue())}
                    </span>
                `;
                }
            },

            {
                title: "Kode TP",
                field: "tujuan_pembelajaran.kode_tp",
                width: 130,
                formatter: function(cell) {
                    let data = cell.getRow().getData();
                    let tp = data.tujuan_pembelajaran || {};

                    return `
                    <span class="text-xs font-semibold text-slate-700">
                        ${escapeHTML(tp.kode_tp || '-')}
                    </span>
                `;
                }
            },

            {
                title: "Deskripsi Tujuan Pembelajaran",
                field: "tujuan_pembelajaran.deskripsi",
                minWidth: 300,
                formatter: function(cell) {
                    let data = cell.getRow().getData();
                    let tp = data.tujuan_pembelajaran || {};

                    return `
                    <div class="whitespace-normal text-sm text-slate-700 leading-relaxed py-2">
                        ${escapeHTML(tp.deskripsi || '-')}
                    </div>
                `;
                }
            },

            {
                title: "Aksi",
                field: "id",
                width: 160,
                hozAlign: "center",
                headerHozAlign: "center",
                headerSort: false,

                formatter: function(cell) {
                    let data = cell.getRow().getData();

                    console.log('data',data);
                    

                    return `
                    <div class="flex items-center justify-center gap-2">

                        <button
                            type="button"
                            onclick="editATP(${Number(data.id)}, ${Number(data.urutan)})"
                            class="px-3 py-1.5 text-xs font-semibold
                                   text-blue-600 bg-blue-50
                                   hover:bg-blue-100 rounded-lg">
                            Edit
                        </button>

                        <button
                            type="button"
                            onclick="hapusATP(${Number(data.id)})"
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


    const btnTambah = document.getElementById('btnTambah');

    const modalATP = document.getElementById('modalATP');
    const formATP = document.getElementById('formATP');

    const tableData = document.getElementById('tableData');
    //const tableWrapper = document.getElementById('tableWrapper');
    const emptyData = document.getElementById('emptyData');
    const loadingData = document.getElementById('loadingData');

    const selectTP = document.getElementById('id_tp');

    let dataATP = [];

    const params = new URLSearchParams(window.location.search);
    const currentIdJadwal = params.get('idjadwal');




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
    function notif(message, type = 'success') {

        alert(message);

    }


    // HEADER FETCH
    function fetchHeaders() {

        return {
            'Accept': 'application/json',
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': csrfToken
        };

    }


    // PILIH JADWAL

    const idjadwal = window.currentIdJadwal;



    // LOAD DATA ATP
    window.loadATP = async function(idjadwal) {
        if (!idjadwal) return;

        window.currentIdJadwal = idjadwal;

        console.log('id jadwal',idjadwal);
        

            document.getElementById('idjadwal').value = idjadwal;
                        document.getElementById('idjadwaltop').value = idjadwal;



        // const response = await fetch(
        //     `${urlATP}?idjadwal=${encodeURIComponent(idjadwal)}`
        // );

        // dataATP = await response.json();

        // renderTable();
    };


    // RENDER TABLE
   


    // LOAD PILIHAN TP
    async function loadTP() {

        selectTP.innerHTML = `
        <option value="">Memuat Tujuan Pembelajaran...</option>
    `;

        try {

            const response = await fetch(urlTP, {
                headers: {
                    'Accept': 'application/json'
                }
            });

            if (!response.ok) {
                throw new Error('Gagal mengambil data TP.');
            }

            const data = await response.json();

            selectTP.innerHTML = `
            <option value="">-- Pilih Tujuan Pembelajaran --</option>
        `;

            data.forEach(function(item) {

                const option = document.createElement('option');

                option.value = item.id;

                option.textContent =
                    `${item.kode_tp ?? 'TP'} - ${item.deskripsi}`;

                selectTP.appendChild(option);

            });

        } catch (error) {

            notif(error.message, 'error');

        }

    }


    // BUKA MODAL
    btnTambah.addEventListener('click', async function() {

      //  formATP.reset();

        document.getElementById('errorATP').classList.add('hidden');

        await loadTP();

        document.getElementById('urutan').value =
            dataATP.length + 1;

        document.getElementById('urutan').readOnly = false;

        modalATP.classList.remove('hidden');
        modalATP.classList.add('flex');

    });


    // TUTUP MODAL
    function tutupModal() {

        modalATP.classList.add('hidden');
        modalATP.classList.remove('flex');

    }

    document.getElementById('btnTutup')
        .addEventListener('click', tutupModal);

    document.getElementById('btnBatal')
        .addEventListener('click', tutupModal);


    // SIMPAN ATP
    formATP.addEventListener('submit', async function(e) {

        e.preventDefault();


        const id_tp = selectTP.value;

        const urutan = document.getElementById('urutan').value;

        const errorBox = document.getElementById('errorATP');

        const btnSimpan = document.getElementById('btnSimpan');

        errorBox.classList.add('hidden');

        btnSimpan.disabled = true;
        btnSimpan.textContent = 'Menyimpan...';

        const id_jadwal = document.getElementById('idjadwal').value;
       
        

        try {

            const response = await fetch(urlATP, {

                method: 'POST',

                headers: fetchHeaders(),

                body: JSON.stringify({
                    idjadwal: id_jadwal,
                    id_tp: id_tp,
                    urutan: urutan
                })

            });

            const result = await response.json();

            if (!response.ok) {

                const errors = result.errors ?
                    Object.values(result.errors).flat().join('<br>') :
                    result.message;

                throw new Error(errors || 'Gagal menyimpan data.');

            }

            tutupModal();

         

            window.tableData.setData(
    `${urlATP}?idjadwal=${encodeURIComponent(id_jadwal)}`
);

            notif('Tujuan Pembelajaran berhasil ditambahkan.');

        } catch (error) {

            errorBox.innerHTML = error.message;
            errorBox.classList.remove('hidden');

        } finally {

            btnSimpan.disabled = false;
            btnSimpan.textContent = 'Simpan';

        }

    });


    // EDIT URUTAN
    async function editATP(id, urutan) {

        const newUrutan = prompt(
            'Masukkan urutan baru:',
            urutan
        );

        if (newUrutan === null) return;

        if (!Number.isInteger(Number(newUrutan)) || Number(newUrutan) < 1) {
            notif('Urutan harus berupa angka minimal 1.', 'error');
            return;
        }

        try {

            const response = await fetch(`${urlATP}/${id}`, {

                method: 'PUT',

                headers: fetchHeaders(),

                body: JSON.stringify({
                    urutan: newUrutan
                })

            });

            const result = await response.json();

            if (!response.ok) {
                throw new Error(result.message || 'Gagal memperbarui urutan.');
            }

          

        const id_jadwal = document.getElementById('idjadwaltop').value;

            window.tableData.setData(
                `${urlATP}?idjadwal=${encodeURIComponent(id_jadwal)}`
            );

            notif('Urutan berhasil diperbarui.');

        } catch (error) {

            notif(error.message, 'error');

        }

    }


    // HAPUS ATP
    async function hapusATP(id) {

        if (!confirm('Apakah Anda yakin ingin menghapus TP dari alur pembelajaran ini?')) {
            return;
        }

        try {

            const response = await fetch(`${urlATP}/${id}`, {

                method: 'DELETE',

                headers: fetchHeaders()

            });

            const result = await response.json();

            if (!response.ok) {
                throw new Error(result.message || 'Gagal menghapus data.');
            }

        const id_jadwal = document.getElementById('idjadwaltop').value;

             window.tableData.setData(
                `${urlATP}?idjadwal=${encodeURIComponent(id_jadwal)}`
            );

            notif('TP berhasil dihapus.');

        } catch (error) {

            notif(error.message, 'error');

        }

    }
</script>

@endpush