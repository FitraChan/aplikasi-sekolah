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
            <div class="overflow-hidden rounded-xl border border-slate-200">
                <div id="table-jadwal" class="w-full"></div>
            </div>

        </div>
    </div>
</div>

<script>
    const guruOptions = @json(
        $guru->pluck('nama_gtk', 'id')
    );

    let changedRows = [];

    let table = new Tabulator("#table-jadwal", {

        ajaxURL: "{{ route('nilai.alur-tujuan-pembelajaran.data') }}",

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
                field: "semester",
                width: 100,
                hozAlign: "center",

                formatter: function(cell) {

                    let value = cell.getValue();

                    if (value == 1) {
                        return "Ganjil";
                    }

                    if (value == 0) {
                        return "Genap";
                    }

                    return "-";
                }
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

        showDetail(            
            row.getData()
        );

    });



     async function showDetail(data) {



      const url = `{{ url('nilai/capaian-pembelajaran/index') }}?idmapel=${data.id_mapel}`;

      console.log(url);
      
   
        if(window.tableData){

            await loadCP(data.id_mapel);

       

            await window.tableData.setData(
                    "{{ url('nilai/capaian-pembelajaran/index') }}?idmapel=" + encodeURIComponent(data.id_mapel)
            )
        }

        
        
        
      }

    function loadData() {
        table.setData(
            "{{ route('nilai.capaian-pembelajaran.data') }}", {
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


    


    

    

   


</script>

<script>
document.addEventListener('DOMContentLoaded', function () {
    if (typeof lucide !== 'undefined') {
        lucide.createIcons();
    }
});
</script>
