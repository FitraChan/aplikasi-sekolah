<link href="https://cdn.jsdelivr.net/npm/tom-select@2.4.3/dist/css/tom-select.css" rel="stylesheet">

<div class="w-full mx-auto p-3 sm:p-5 lg:p-6">
    {{-- MAIN CARD --}}
    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

        {{-- CARD HEADER --}}
        <div class="flex flex-col gap-2 border-b border-slate-200 px-5 py-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="flex items-center gap-2 text-lg font-bold text-slate-800">
                    <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-[#02BC9C]/10 text-[#02BC9C]">
                        <i data-lucide="calendar-days" class="h-5 w-5"></i>
                    </span>
                    <span>Daftar Jadwal</span>
                </h2>
                <p class="mt-1 text-sm text-slate-500">
                    Kelola jadwal mata pelajaran, guru, semester, dan angkatan.
                </p>
            </div>
        </div>

        {{-- CARD BODY --}}
        <div class="p-5">

            {{-- FILTER AREA --}}
            <div class="mb-5 rounded-2xl border border-slate-200 bg-slate-50/70 p-4">
                <div class="mb-4 flex items-center gap-2">
                    <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-white text-slate-600 shadow-sm">
                        <i data-lucide="filter" class="h-4 w-4"></i>
                    </span>
                    <div>
                        <h3 class="text-sm font-semibold text-slate-700">Filter Jadwal</h3>
                        <p class="text-xs text-slate-500">Gunakan filter untuk mencari data jadwal.</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-5">

                    <div>
                        <label for="filter_tahun" class="mb-1.5 block text-xs font-semibold text-slate-600">Tahun Ajaran</label>
                        <select id="filter_tahun" class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2.5 text-sm text-slate-700 outline-none transition focus:border-[#02BC9C] focus:ring-2 focus:ring-[#02BC9C]/20">
                            <option value="">Semua Tahun Ajaran</option>
                            @foreach($tahun as $item)
                            <option value="{{ $item->id }}">{{ $item->thn_ajaran }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="filter_jurusan" class="mb-1.5 block text-xs font-semibold text-slate-600">Jurusan</label>
                        <select id="filter_jurusan" class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2.5 text-sm text-slate-700 outline-none transition focus:border-[#02BC9C] focus:ring-2 focus:ring-[#02BC9C]/20">
                            <option value="">Semua Jurusan</option>
                            @foreach($jurusan as $item)
                            <option value="{{ $item->id }}">{{ $item->nama_jurusan }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="filter_kelas" class="mb-1.5 block text-xs font-semibold text-slate-600">Kelas</label>
                        <select id="filter_kelas" class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2.5 text-sm text-slate-700 outline-none transition focus:border-[#02BC9C] focus:ring-2 focus:ring-[#02BC9C]/20">
                            <option value="">Semua Kelas</option>
                            @foreach($kelas as $item)
                            <option value="{{ $item->idx }}">{{ $item->nama_kelas }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="filter_semester" class="mb-1.5 block text-xs font-semibold text-slate-600">Semester</label>
                        <select id="filter_semester" class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2.5 text-sm text-slate-700 outline-none transition focus:border-[#02BC9C] focus:ring-2 focus:ring-[#02BC9C]/20">
                            <option value="">Pilih Semester</option>
                            <option value="1">Ganjil</option>
                            <option value="0">Genap</option>
                        </select>
                    </div>

                    <div>
                        <label for="filter_angkatan" class="mb-1.5 block text-xs font-semibold text-slate-600">Angkatan</label>
                        <select id="filter_angkatan" class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2.5 text-sm text-slate-700 outline-none transition focus:border-[#02BC9C] focus:ring-2 focus:ring-[#02BC9C]/20">
                            <option value="">Semua Angkatan</option>
                            @foreach($tahun as $item)
                            <option value="{{ $item->id }}">{{ $item->thn_ajaran }}</option>
                            @endforeach
                        </select>
                    </div>

                </div>

                <div class="mt-4 flex flex-wrap items-center gap-2">
                    <button type="button" onclick="loadData()" class="inline-flex items-center gap-2 rounded-xl bg-[#02BC9C] px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-[#00A98C] focus:outline-none focus:ring-2 focus:ring-[#02BC9C]/30">
                        <i data-lucide="search" class="h-4 w-4"></i>
                        <span>Cari</span>
                    </button>

                    <button type="button" onclick="resetFilter()" class="inline-flex items-center gap-2 rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-600 shadow-sm transition hover:bg-slate-50 hover:text-slate-800">
                        <i data-lucide="rotate-ccw" class="h-4 w-4"></i>
                        <span>Reset</span>
                    </button>
                </div>
            </div>

            {{-- TABLE --}}

            <input type="hidden" id="id_penilaian">

            <div id="table-jadwal" class="w-full"></div>

            {{-- JADWAL TERPILIH --}}
            <div id="panelPenilaian" class="hidden mt-6 rounded-2xl border border-slate-200 overflow-hidden">

                <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between bg-slate-50 p-4 border-b">

                    <div>
                        <h3 class="font-bold text-slate-800">
                            Daftar Penilaian
                        </h3>

                        <p id="infoJadwal" class="text-sm text-slate-500 mt-1"></p>
                    </div>

                    <button type="button"
                        onclick="bukaFormPenilaian()"
                        class="inline-flex items-center gap-2 rounded-xl bg-[#02BC9C] px-4 py-2.5 text-sm font-semibold text-white hover:bg-[#00A98C]">

                        <i data-lucide="plus" class="w-4 h-4"></i>
                        Tambah Penilaian
                    </button>

                </div>

                <div id="table-penilaian" class="w-full"></div>

            </div>


            {{-- MODAL TAMBAH PENILAIAN --}}
            <div id="modalPenilaian"
                class="hidden fixed inset-0 z-[9999] items-center justify-center bg-black/50 p-4">

                <div class="w-full max-w-xl rounded-2xl bg-white shadow-xl">

                    <div class="flex items-center justify-between border-b p-5">
                        <h3 class="text-lg font-bold text-slate-800">
                            Tambah Penilaian
                        </h3>

                        <button type="button" onclick="tutupFormPenilaian()"
                            class="text-slate-500 hover:text-red-500">
                            <i data-lucide="x"></i>
                        </button>
                    </div>

                    <form id="formPenilaian" class="p-5 space-y-4">

                        <div>
                            <label class="block text-sm font-semibold mb-1">
                                Nama Penilaian
                            </label>

                            <input type="text" id="nama_penilaian"
                                class="w-full rounded-xl border border-slate-300 px-3 py-2.5"
                                placeholder="Contoh: Tugas Bilangan Real" required>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

                            <div>
                                <label class="block text-sm font-semibold mb-1">
                                    Jenis Penilaian
                                </label>

                                <select id="jenis_penilaian"
                                    class="w-full rounded-xl border border-slate-300 px-3 py-2.5">
                                    <option value="formatif">Formatif</option>
                                    <option value="sumatif">Sumatif</option>
                                </select>
                            </div>

                            <div>
                                <label class="block text-sm font-semibold mb-1">
                                    Kategori
                                </label>

                                <select id="kategori"
                                    class="w-full rounded-xl border border-slate-300 px-3 py-2.5">
                                    <option value="tugas">Tugas</option>
                                    <option value="kuis">Kuis</option>
                                    <option value="praktik">Praktik</option>
                                    <option value="ujian">Ujian</option>
                                    <option value="proyek">Proyek</option>
                                    <option value="lainnya">Lainnya</option>
                                </select>
                            </div>

                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

                            <div>
                                <label class="block text-sm font-semibold mb-1">
                                    Tanggal
                                </label>

                                <input type="date" id="tanggal"
                                    class="w-full rounded-xl border border-slate-300 px-3 py-2.5">
                            </div>

                            <div>
                                <label class="block text-sm font-semibold mb-1">
                                    Nilai Maksimal
                                </label>

                                <input type="number" id="nilai_maksimal"
                                    value="100" min="0.01" max="9999.99" step="0.01"
                                    class="w-full rounded-xl border border-slate-300 px-3 py-2.5"
                                    required>
                            </div>

                        </div>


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
                            <label class="block text-sm font-semibold mb-1">
                                Keterangan
                            </label>

                            <textarea id="keterangan" rows="3"
                                class="w-full rounded-xl border border-slate-300 px-3 py-2.5"
                                placeholder="Keterangan penilaian..."></textarea>
                        </div>

                        <div class="flex justify-end gap-2 pt-3">

                            <button type="button" onclick="tutupFormPenilaian()"
                                class="rounded-xl border px-4 py-2.5 text-sm font-semibold">
                                Batal
                            </button>

                            <button type="submit" id="btnSimpanPenilaian"
                                class="rounded-xl bg-[#02BC9C] px-4 py-2.5 text-sm font-semibold text-white">
                                Simpan Penilaian
                            </button>

                        </div>

                    </form>

                </div>
            </div>


        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/tom-select@2.4.3/dist/js/tom-select.complete.min.js"></script>


<script>
    let dataNilaiTP = [];
    let selectedJadwal = null;
    let tablePenilaian = null;
    const guruOptions = @json(
        $guru->pluck('nama_gtk', 'id')
    );






    const tpSelect = new TomSelect('#id_tp', {
        plugins: ['remove_button'],
        placeholder: 'Cari dan pilih tujuan pembelajaran...',
        create: false,
        maxOptions: 1000
    });


    let changedRows = [];

    let table = new Tabulator("#table-jadwal", {

        ajaxURL: "{{ route('nilai.nilai-siswa.data') }}",

        layout: "fitColumns",
        ajaxParams: {},

        pagination: true,

        paginationSize: 10,
        selectableRows: 1,



        columns: [

            {
                title: "No",
                width: 70,
                hozAlign: "center",
                formatter: function(cell) {

                    let row = cell.getRow();
                    let table = row.getTable();

                    let page = table.getPage();
                    let size = table.getPageSize();

                    return ((page - 1) * size) + row.getPosition(true);
                }
            },

            {
                title: "Tahun Ajaran",
                field: "tahun_ajaran",
                width: 180
            },

            {
                title: "Semester",
                field: "semester_berjalan",
                width: 100,
                hozAlign: "center",


            },
            {
                title: "Mapel",
                field: "nama_mapel",
                width: 200
            },

            {
                title: "Guru",
                field: "id_gtk",

                width: 250,

                editor: "list",

                editorParams: {
                    values: guruOptions,
                    autocomplete: true,
                    listOnEmpty: true,
                    freetext: false
                },

                formatter: function(cell) {
                    return guruOptions[cell.getValue()] ?? "-";
                }
            },



            {
                title: "Jml Jam",
                field: "jml_jam",
                width: 130,
                hozAlign: "center"
            },

            {
                title: "Kelas",
                field: "nkelas",
                width: 150,
                hozAlign: "center"
            },

            {
                title: "Angkatan",
                field: "angkatan",
                width: 150,
                hozAlign: "center"
            },


        ]
    });

    table.on("renderComplete", function() {
        if (typeof lucide !== 'undefined') {
            lucide.createIcons();
        }
    });

    table.on("rowClick", function(e, row) {

        // console.log('row',row.getData());


        showDetail(
            row.getData()


        );

    });

    const urlTP = '/penilaian/tujuan-pembelajaran';

    async function loadTP(selected = []) {

        tpSelect.clear(true);
        tpSelect.clearOptions();

        const idjadwal = selectedJadwal.id;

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



    async function showDetail(data) {

        selectedJadwal = data;

        document.getElementById('panelPenilaian').classList.remove('hidden');

        document.getElementById('infoJadwal').innerHTML = `
            <span class="font-semibold text-slate-700">
                ${data.nama_mapel}
            </span>
            - ${data.nama_kelas}
            - ${data.nama_gtk}
            - ${data.tahun_ajaran}
        `;

        // Kirim informasi ke tab Input Nilai Siswa
        document.getElementById('infoJadwalNilai').innerHTML = `
            <span class="font-semibold text-teal-700">
                ${data.nama_mapel}
            </span>
            - ${data.nama_kelas}
            - ${data.nama_gtk}
            - ${data.tahun_ajaran}
        `;

        await muatDaftarPenilaian(data.id);

        document.getElementById('panelPenilaian').scrollIntoView({
            behavior: 'smooth',
            block: 'start'
        });
    }

    function loadData() {
        table.setData(
            "{{ route('nilai.nilai-akhir-mapel.data') }}", {
                id_tahun: document.getElementById('filter_tahun').value,
                id_jurusan: document.getElementById('filter_jurusan').value,
                id_kelas: document.getElementById('filter_kelas').value,
                smt: document.getElementById('filter_semester').value,
                angkatan: document.getElementById('filter_angkatan').value
            }
        );
    }

    function resetFilter() {
        document.getElementById('filter_tahun').value = '';
        document.getElementById('filter_jurusan').value = '';
        document.getElementById('filter_kelas').value = '';
        document.getElementById('filter_semester').value = '';
        document.getElementById('filter_angkatan').value = '';

        loadData();
    }

    table.on("cellEdited", function(cell) {

        let data = cell.getRow().getData();

        let idx = changedRows.findIndex(
            x => x.id == data.id
        );

        if (idx === -1) {
            changedRows.push({
                ...data
            });
        } else {
            changedRows[idx] = {
                ...data
            };
        }

        //console.log(changedRows);
    });


    function editJadwal(data) {
        document.getElementById('edit_id').value =
            data.id ?? '';

        document.getElementById('edit_id_tahun').value =
            data.id_tahun ?? '';

        document.getElementById('edit_semester').value =
            data.semester ?? '';

        document.getElementById('edit_id_kelas').value =
            data.id_kelas ?? '';

        document.getElementById('edit_id_mapel')
            .tomselect
            .setValue(data.id_mapel ?? '');

        document.getElementById('edit_id_gtk').value =
            data.id_gtk ?? '';

        document.getElementById('edit_jml_jam').value =
            data.jml_jam ?? '';


    }

    async function muatDaftarPenilaian(idjadwal) {

        try {

            const response = await fetch(
                `{{ route('nilai.nilai-siswa.daftar-penilaian') }}?idjadwal=${encodeURIComponent(idjadwal)}`, {
                    headers: {
                        'Accept': 'application/json'
                    }
                }
            );

            const data = await response.json();

            if (!response.ok) {
                throw new Error(data.message || 'Gagal mengambil penilaian.');
            }

            const rows = data.map((item, index) => ({
                ...item,
                nomor: index + 1
            }));

            if (!tablePenilaian) {

                tablePenilaian = new Tabulator("#table-penilaian", {

                    layout: "fitColumns",
                    placeholder: "Belum ada penilaian untuk jadwal ini.",

                    data: rows,

                    columns: [{
                            title: "No",
                            field: "nomor",
                            width: 70,
                            hozAlign: "center"
                        },
                        {
                            title: "Nama Penilaian",
                            field: "nama_penilaian",
                            minWidth: 180
                        },
                        {
                            title: "Jenis",
                            field: "jenis_penilaian",
                            width: 120
                        },
                        {
                            title: "Kategori",
                            field: "kategori",
                            width: 120
                        },
                        {
                            title: "Tanggal",
                            field: "tanggal",
                            width: 150,
                            hozAlign: "center",
                            formatter: function(cell) {
                                const value = cell.getValue();

                                if (!value) return '-';

                                const date = new Date(value);

                                if (isNaN(date.getTime())) return '-';

                                return date.toLocaleDateString('en-GB', {
                                    day: '2-digit',
                                    month: '2-digit',
                                    year: 'numeric'
                                });
                            }
                        },
                        {
                            title: "Nilai Maksimal",
                            field: "nilai_maksimal",
                            width: 130,
                            hozAlign: "center"
                        },
                        {
                            title: "Aksi",
                            width: 110,
                            hozAlign: "center",
                            formatter: function() {
                                return `
                                <button class="text-[#02BC9C] font-semibold hover:underline">
                                    Input Nilai
                                </button>
                            `;
                            },
                            cellClick: async function(e, cell) {

                                const item = cell.getRow().getData();

                                document.getElementById('id_penilaian').value = item.id;



                                document.getElementById('tab-detail-jadwal').click();

                                // Informasi Penilaian
                                document.getElementById('infoPenilaianNilai').innerHTML = `
                                    <div class="space-y-2">

                                        <div>
                                            <span class="text-xs text-slate-400 block mb-0.5">
                                                Nama Penilaian
                                            </span>
                                            <span class="font-bold text-slate-800">
                                                ${item.nama_penilaian ?? '-'}
                                            </span>
                                        </div>

                                        <div>
                                            <span class="text-xs text-slate-400 block mb-1">
                                                Kategori
                                            </span>
                                            <span class="inline-flex items-center px-2.5 py-1 rounded-lg
                                                        bg-teal-100 text-teal-700 text-xs font-semibold">
                                                ${item.kategori ?? '-'}
                                            </span>
                                        </div>

                                    </div>
                                `;

                                // Informasi Tujuan Pembelajaran
                                const containerTP = document.getElementById('infoTujuanPembelajaran');

                                const daftarTP = item.penilaian_tp ?? [];

                                console.log('item', item);

                                const urlNilaiTP = '/penilaian/nilai-tp';

                                const response = await fetch(
                                    `${urlNilaiTP}?id_penilaian=${encodeURIComponent(item.id)}`, {
                                        headers: {
                                            Accept: 'application/json'
                                        }
                                    }
                                );

                                dataNilaiTP = await response.json();


                                tampilkanNilaiTP();

                                if (daftarTP.length > 0) {

                                    containerTP.innerHTML = daftarTP.map((tp, index) => `
                                        <div class="flex items-start gap-2">

                                            <span class="w-5 h-5 shrink-0 rounded-md bg-indigo-100
                                                        text-indigo-600 flex items-center justify-center
                                                        text-xs font-bold">
                                                ${index + 1}
                                            </span>

                                            <div class="min-w-0">

                                                <span class="inline-flex items-center px-2 py-0.5 mb-1
                                                            rounded-md bg-indigo-100 text-indigo-700
                                                            text-xs font-bold">
                                                    ${tp.tujuan_pembelajaran.kode_tp ?? '-'}
                                                </span>

                                                <p class="leading-relaxed text-slate-700">
                                                    ${tp.tujuan_pembelajaran.deskripsi ?? '-'}
                                                </p>

                                            </div>

                                        </div>
                                    `).join('');

                                } else {

                                    containerTP.innerHTML = `
                                        <span class="text-slate-400">
                                            Tidak ada TP yang dipilih.
                                        </span>
                                    `;
                                }

                                // Muat tabel nilai siswa
                                if (window.tableData) {

                                    await window.tableData.setData(
                                        "{{ url('penilaian/nilai-siswa') }}", {
                                            id_penilaian: item.id
                                        }
                                    );

                                }
                            }
                        }
                    ]

                });

            } else {

                tablePenilaian.replaceData(rows);

            }

        } catch (error) {

            console.error(error);
            alert(error.message);

        }
    }

    function bukaFormPenilaian() {

        if (!selectedJadwal) {
            alert('Silakan pilih jadwal terlebih dahulu.');
            return;
        }

        document.getElementById('formPenilaian').reset();

        document.getElementById('nilai_maksimal').value = 100;

        const modal = document.getElementById('modalPenilaian');
        loadTP();


        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function tutupFormPenilaian() {

        const modal = document.getElementById('modalPenilaian');

        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    document.getElementById('formPenilaian')
        .addEventListener('submit', async function(e) {

            e.preventDefault();

            if (!selectedJadwal) {
                alert('Jadwal belum dipilih.');
                return;
            }

            const btn = document.getElementById('btnSimpanPenilaian');

            btn.disabled = true;
            btn.textContent = 'Menyimpan...';

            try {

                const response = await fetch(
                    "{{ route('nilai.nilai-siswa.store-penilaian') }}", {
                        method: 'POST',

                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector(
                                'meta[name="csrf-token"]'
                            ).content
                        },

                        body: JSON.stringify({

                            idjadwal: selectedJadwal.id,

                            nama_penilaian: document.getElementById('nama_penilaian').value,

                            jenis_penilaian: document.getElementById('jenis_penilaian').value,

                            kategori: document.getElementById('kategori').value,

                            tanggal: document.getElementById('tanggal').value || null,

                            nilai_maksimal: document.getElementById('nilai_maksimal').value,

                            keterangan: document.getElementById('keterangan').value,

                            id_tp: tpSelect.getValue()


                        })
                    }
                );

                const result = await response.json();

                if (!response.ok) {

                    if (result.errors) {
                        const pesan = Object.values(result.errors).flat().join('\n');
                        throw new Error(pesan);
                    }

                    throw new Error(result.message || 'Gagal menyimpan penilaian.');
                }

                alert(result.message);

                tutupFormPenilaian();

                await muatDaftarPenilaian(selectedJadwal.id);

            } catch (error) {

                alert(error.message);

            } finally {

                btn.disabled = false;
                btn.textContent = 'Simpan Penilaian';

            }

        });

    function escapeHtml(value) {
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

    function renderTable() {

        const tableHead = document.getElementById('tableHead');
        const tableDataTp = document.getElementById('tableDataTp');
        const emptyData = document.getElementById('emptyData');
        const loadingData = document.getElementById('loadingData');



        if (!tableDataTp || !tableHead) {
            console.error('Elemen tabel tidak ditemukan.');
            return;
        }


        tableDataTp.innerHTML = '';
        tableHead.innerHTML = '';

        const tps = dataNilaiTP.tps ?? [];
        const siswaList = dataNilaiTP.siswa ?? [];

        if (!siswaList.length) {
            resetTable('Belum ada data siswa.');
            return;
        }

        // Header tabel
        let header = `
                    <tr>
                        <th class="px-5 py-4 w-12">No</th>
                        <th class="px-5 py-4">NIPD</th>
                        <th class="px-5 py-4">Nama Siswa</th>
                `;

        tps.forEach(tp => {

            const deskripsi = [
                tp.kode_tp,
                tp.deskripsi
            ].filter(Boolean).join(' - ');

            header += `
                    <th class="px-5 py-4 text-center min-w-32 whitespace-nowrap"
                        title="${escapeHtml(deskripsi)}">

                        ${escapeHtml(tp.kode_tp ?? 'TP')}

                    </th>
                `;
        });

        header += '</tr>';

        tableHead.innerHTML = header;

        // Isi tabel
        siswaList.forEach((item, index) => {

            const namaSiswa = item.nama ??
                item.nama_lengkap ??
                '-';

            let row = `
                    <td class="px-5 py-4">${index + 1}</td>

                    <td class="px-5 py-4 font-medium text-slate-700 whitespace-nowrap">
                        ${escapeHtml(item.nipd)}
                    </td>

                    <td class="px-5 py-4 font-semibold text-slate-800 whitespace-nowrap">
                        ${escapeHtml(namaSiswa)}
                    </td>
                `;

            tps.forEach(tp => {

                const nilaiTP = item.nilai_tp?.[tp.id];

                const nilai = nilaiTP?.nilai ?? '';

                row += `
                                <td class="px-5 py-4 text-center">

                                    <input
                                        type="number"
                                        min="0"
                                        max="100"
                                        step="0.01"
                                        placeholder="-"
                                        value="${escapeHtml(nilai)}"

                                        data-id="${nilaiTP?.id ?? ''}"
                                        data-nipd="${escapeHtml(item.nipd)}"
                                        data-id-tp="${tp.id}"

                                        class="input-nilai w-20 px-2 py-2 border border-slate-300
                                            rounded-lg text-center font-semibold text-teal-700
                                            focus:ring-2 focus:ring-teal-500 focus:border-teal-500"
                                    >

                                </td>
                        `;
            });

            const tr = document.createElement('tr');

            tr.innerHTML = row;

            tableDataTp.appendChild(tr);
        });

       // totalData.textContent = siswaList.length;
        const tableWrapper = document.getElementById('tableWrapper');


        emptyData.classList.add('hidden');
        loadingData.classList.add('hidden');
        tableWrapper.classList.remove('hidden');
    }



    function tampilkanNilaiTP() {

        renderTable();

    }

    async function saveNilaiTP() {

        const btn = document.getElementById('btnSimpanNilai');

        const idPenilaian = document.getElementById('id_penilaian').value;

        if (!idPenilaian) {
            alert('Silakan pilih penilaian terlebih dahulu.');
            return;
        }

        const inputs = document.querySelectorAll('.input-nilai');

        const rows = [];

        inputs.forEach(input => {

            rows.push({
                nipd: input.dataset.nipd,
                id_tp: input.dataset.idTp,
                nilai: input.value === '' ? null : input.value
            });

        });

        if (!rows.some(row => row.nilai !== null)) {
            alert('Belum ada nilai yang diisi.');
            return;
        }

        const textAwal = btn.innerHTML;

        try {

            btn.disabled = true;
            btn.innerHTML = 'Menyimpan...';

            const response = await fetch(
                "{{ url('/nilai/nilai-tp/simpan') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        id_penilaian: idPenilaian,
                        rows: rows
                    })
                }
            );

            const result = await response.json();

            if (!response.ok) {

                console.error('ERROR SERVER:', result);

                let pesan = result.message ?? 'Terjadi kesalahan.';

                // Jika error validasi Laravel
                if (result.errors) {
                    pesan = Object.values(result.errors)
                        .flat()
                        .join('\n');
                }

                // Jika error database atau server
                if (result.error) {
                    pesan += '\n\nDetail: ' + result.error;
                }

                alert(pesan);

                return;
            }

            await window.tableData.setData(
                                        "{{ url('penilaian/nilai-siswa') }}", {
                                            id_penilaian: idPenilaian
                                        }
                                    );

            alert(result.message);



        } catch (error) {

            console.error(error);

            alert(error.message);

        } finally {

            btn.disabled = false;
            btn.innerHTML = textAwal;

        }
    }
</script>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        if (typeof lucide !== 'undefined') {
            lucide.createIcons();
        }
    });
</script>