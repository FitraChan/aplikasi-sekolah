<main class="w-full flex-1 p-4 sm:p-6 lg:p-8 space-y-6 min-w-0">

    {{-- Header --}}
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">

        {{-- Header --}}
        <div class="px-5 py-4 border-b border-slate-100 flex items-center gap-3">

            <div class="w-11 h-11 rounded-xl bg-teal-50 text-teal-600 flex items-center justify-center">
                <svg class="w-6 h-6" fill="none" stroke="currentColor"
                    viewBox="0 0 24 24" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M12 6.5v5.5l3.5 2M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>

            <div>
                <h1 class="text-xl font-extrabold text-slate-800 tracking-tight">
                    Input Nilai Siswa
                </h1>
                <p class="text-xs text-slate-400 mt-0.5">
                    Informasi jadwal dan penilaian
                </p>
            </div>

        </div>

    
       {{-- Informasi --}}
<div class="p-5 grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4">

    {{-- Jadwal --}}
    <div class="bg-slate-50 border border-slate-100 rounded-xl p-4">

        <div class="flex items-center gap-2 mb-2">
            <span class="w-2 h-2 rounded-full bg-teal-500"></span>
            <span class="text-xs font-bold uppercase tracking-wider text-slate-400">
                Informasi Jadwal
            </span>
        </div>

        <p id="infoJadwalNilai" class="text-sm text-slate-600 leading-relaxed">
            Kelola nilai siswa berdasarkan jadwal pembelajaran.
        </p>

    </div>

    {{-- Penilaian --}}
    <div class="bg-teal-50/50 border border-teal-100 rounded-xl p-4">

        <div class="flex items-center gap-2 mb-2">
            <span class="w-2 h-2 rounded-full bg-teal-500"></span>
            <span class="text-xs font-bold uppercase tracking-wider text-teal-600">
                Informasi Penilaian
            </span>
        </div>

        <p id="infoPenilaianNilai" class="text-sm text-slate-700 leading-relaxed">
            Belum ada penilaian dipilih.
        </p>

    </div>

    {{-- Tujuan Pembelajaran --}}
    <div class="bg-indigo-50/50 border border-indigo-100 rounded-xl p-4">

        <div class="flex items-center gap-2 mb-2">
            <span class="w-2 h-2 rounded-full bg-indigo-500"></span>
            <span class="text-xs font-bold uppercase tracking-wider text-indigo-600">
                Tujuan Pembelajaran
            </span>
        </div>

        <div id="infoTujuanPembelajaran" class="space-y-2 text-sm text-slate-700">
            <span class="text-slate-400">
                Belum ada TP dipilih.
            </span>
        </div>

    </div>

</div>

    </div>


    {{-- Informasi penilaian --}}
    <div id="infoPenilaian"
        class="hidden bg-teal-50 border border-teal-200 rounded-xl p-4">

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 text-sm">

            <div>
                <div class="text-slate-500">Nama Penilaian</div>
                <div id="infoNama" class="font-bold text-slate-800">-</div>
            </div>

            <div>
                <div class="text-slate-500">Tanggal</div>
                <div id="infoTanggal" class="font-bold text-slate-800">-</div>
            </div>

            <div>
                <div class="text-slate-500">Nilai Maksimal</div>
                <div id="infoMaksimal" class="font-bold text-slate-800">-</div>
            </div>

        </div>
    </div>

    <!-- Daftar Nilai TP -->

    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">

        <div class="p-5 border-b border-slate-200 flex flex-col sm:flex-row
            sm:items-center sm:justify-between gap-4">

            {{-- Judul --}}
            <div>
                <h2 class="font-bold text-lg text-slate-800">
                    Daftar Nilai TP
                </h2>

                <p class="text-sm text-slate-500 mt-1">
                    Nilai setiap siswa berdasarkan tujuan pembelajaran.
                </p>
            </div>

            {{-- Informasi dan Tombol --}}
            <div class="flex flex-wrap items-center gap-4">

               

                {{-- Tombol Simpan --}}
                <button
                    type="button"
                    id="btnSimpanNilai"
                    onclick="saveNilaiTP()"
                    class="inline-flex items-center justify-center gap-2
                   px-5 py-2.5 rounded-lg bg-teal-600 text-white
                   font-semibold shadow-sm hover:bg-teal-700
                   active:scale-95 transition-all duration-200
                   disabled:opacity-50 disabled:cursor-not-allowed">

                    <svg xmlns="http://www.w3.org/2000/svg"
                        class="w-5 h-5"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke="currentColor"
                        stroke-width="2">

                        <path stroke-linecap="round"
                            stroke-linejoin="round"
                            d="M5 13l4 4L19 7" />

                    </svg>

                    <span>Simpan Semua Nilai</span>

                </button>

            </div>

        </div>

        <div id="loadingData" class="hidden p-8 text-center text-slate-500">
            Memuat data...
        </div>

        <div id="emptyData" class="p-8 text-center text-slate-500">
            Silakan pilih penilaian terlebih dahulu.
        </div>

        <div id="tableWrapper" class="hidden overflow-x-auto">
            <table class="w-full text-sm text-left">

                <thead id="tableHead"
                    class="bg-slate-50 text-slate-600 uppercase text-xs">
                </thead>

                <tbody id="tableDataTp" class="divide-y divide-slate-100">
                </tbody>

            </table>
        </div>

    </div>

    {{-- Tabel Nilai --}}
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">

        <div class="p-5 border-b border-slate-200 flex flex-wrap justify-between items-center gap-3">
            <div>
                <h2 class="font-bold text-slate-800 text-lg">
                    Daftar Nilai Siswa
                </h2>
                <p class="text-sm text-slate-500">
                    Masukkan nilai dan status setiap siswa.
                </p>
            </div>

            <div class="text-sm text-slate-500">
                Jumlah data:
                <span id="totalData" class="font-bold text-slate-800">0</span>
            </div>
        </div>

        <div id="loadingData" class="hidden p-8 text-center text-slate-500">
            Memuat data nilai...
        </div>



        <!-- <input type="text" id="idjadwaltop"> -->
        <div id="tableData">
        </div>

        <div
            class="p-5 border-t border-slate-200 flex justify-end">

            <button type="button"
                id="btnSaveNilai"
                onclick=saveNilai()
                class="px-6 py-2.5 rounded-lg bg-teal-600 text-white font-semibold
                hover:bg-teal-700 disabled:opacity-50">

                Simpan Semua Nilai
            </button>

        </div>

    </div>

</main>


@push('scripts')

<script src="https://cdn.jsdelivr.net/npm/tom-select@2.4.3/dist/js/tom-select.complete.min.js"></script>
<script>
    let changedRowsharian = {};
    document.addEventListener('DOMContentLoaded', function() {

        const urlNilai = '/penilaian/nilai-siswa';




        const btnMuat = document.getElementById('btnMuat');

        const loadingData = document.getElementById('loadingData');
        const emptyData = document.getElementById('emptyData');
        const tableWrapper = document.getElementById('tableWrapper');
        const footerTable = document.getElementById('footerTable');

        const totalData = document.getElementById('totalData');
        const infoPenilaian = document.getElementById('infoPenilaian');

        


        let dataNilai = [];
        let nilaiMaksimal = 100;
        let idPenilaianAktif = null;

        const csrfToken = document.querySelector('meta[name="csrf-token"]').content;

// table data untuk penilaian TP (Tujuan Pembelajaran)
      

// table data untuk tb_nilai_siswa
        window.tableData = new Tabulator("#tableData", {
            layout: "fitColumns",
            placeholder: "Belum ada data nilai siswa untuk penilaian ini.",

            columns: [{
                    title: "No",
                    width: 70,
                    hozAlign: "center",
                    headerHozAlign: "center",
                    formatter: "rownum"
                },
                {
                    title: "NIPD",
                    field: "nipd",
                    width: 130,
                    hozAlign: "center",
                    headerHozAlign: "center"
                },
                {
                    title: "Nama Siswa",
                    field: "siswa.nama_lengkap",
                    minWidth: 200,
                    formatter: function(cell) {
                        return escapeHtml(cell.getValue() ?? '-');
                    }
                },
                {
                    title: "Nilai",
                    field: "nilai",
                    width: 130,
                    hozAlign: "center",
                    headerHozAlign: "center",

                    editor: "number",
                    editorParams: {
                        min: 0,
                        max: nilaiMaksimal,
                        step: 0.01
                    },

                    formatter: function(cell) {
                        return cell.getValue() ?? '-';
                    },

                    editable: function(cell) {
                        return cell.getRow().getData().status !== 'tidak_hadir';
                    }
                },
                {
                    title: "Catatan",
                    field: "catatan",
                    minWidth: 180,

                    editor: "input",

                    formatter: function(cell) {
                        return escapeHtml(cell.getValue() ?? '-');
                    }
                },
                {
                    title: "Status",
                    field: "status",
                    width: 160,
                    hozAlign: "center",
                    headerHozAlign: "center",

                    editor: "list",
                    editorParams: {
                        values: {
                            belum_dinilai: "Belum Dinilai",
                            dinilai: "Dinilai",
                            tidak_hadir: "Tidak Hadir"
                        },
                        clearable: false
                    },

                    formatter: function(cell) {
                        const status = cell.getValue();

                        let statusClass = 'bg-amber-50 text-amber-700 border-amber-100';
                        let label = 'Belum Dinilai';

                        if (status === 'dinilai') {
                            statusClass = 'bg-teal-50 text-teal-700 border-teal-100';
                            label = 'Dinilai';
                        } else if (status === 'tidak_hadir') {
                            statusClass = 'bg-red-50 text-red-700 border-red-100';
                            label = 'Tidak Hadir';
                        }

                        return `
                    <span class="inline-flex px-3 py-1 rounded-full
                        border text-xs font-semibold ${statusClass}">
                        ${label}
                    </span>
                `;
                    }
                }
            ]
        });


        window.tableData.on("cellEdited", function(cell) {

            let rowData = cell.getRow().getData();
            let id = rowData.nipd;
            if (!changedRowsharian[id]) {

                changedRowsharian[id] = {
                    id: rowData.id,
                    nipd: rowData.nipd,
                    id_penilaian: rowData.id_penilaian,
                    nilai: rowData.nilai,
                    catatan: rowData.catatan,
                    status: rowData.status ?? 'Belum_dinilai',
                };

            } else {
                changedRowsharian[id][cell.getField()] = cell.getValue();
            }


            console.log('changedRowsharian', changedRowsharian);


        });

        window.saveNilai = async function() {

            const btn = document.getElementById('btnSaveNilai');

            // Simpan tulisan awal
            const originalText = btn.innerHTML;

            // Ubah tombol saat proses berjalan
            btn.disabled = true;
            btn.innerHTML = `
        <span class="inline-flex items-center gap-2">
            <svg class="animate-spin h-4 w-4" viewBox="0 0 24 24"
                fill="none">
                <circle class="opacity-25" cx="12" cy="12" r="10"
                    stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor"
                    d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path>
            </svg>
            Tunggu sebentar...
        </span>
    `;

            try {

                console.log('changedRowsharian save nilai', changedRowsharian);

                const response = await fetch("{{ url('/nilai/nilai-siswa/update') }}", {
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

                Swal.fire({
                    icon: result.success ? 'success' : 'warning',
                    title: result.title,
                    text: result.msg
                });

                console.log(result);

            } catch (error) {

                console.error('Pesan:', error.message);

                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Terjadi kesalahan pada server'
                });

            } finally {

                // Kembalikan tombol seperti semula
                btn.disabled = false;
                btn.innerHTML = originalText;

            }
        }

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

        // function resetTable(message = 'Silakan pilih penilaian terlebih dahulu.') {
        //     dataNilai = [];
        //     tableData.innerHTML = '';
        //     totalData.textContent = '0';

        //     loadingData.classList.add('hidden');
        //     tableWrapper.classList.add('hidden');
        //     footerTable.classList.add('hidden');

        //     emptyData.textContent = message;
        //     emptyData.classList.remove('hidden');
        // }

        function getStatusLabel(status) {
            const labels = {
                belum_dinilai: 'Belum Dinilai',
                dinilai: 'Dinilai',
                tidak_hadir: 'Tidak Hadir'
            };

            return labels[status] ?? status;
        }

        // function renderTable() {

        //    // tableData.innerHTML = '';

        //     if (!dataNilai.length) {
        //         resetTable('Belum ada data nilai siswa untuk penilaian ini.');
        //         return;
        //     }

        //     dataNilai.forEach((item, index) => {

        //         const siswa = item.siswa ?? {};
        //         const nama = siswa.nama_lengkap ??
        //             siswa.nama_lengkap ??
        //             siswa.nama_lengkap ??
        //             '-';

        //         const status = item.status ?? 'belum_dinilai';

        //         const tr = document.createElement('tr');

        //         tr.innerHTML = `
        //         <td class="px-5 py-3">${index + 1}</td>

        //         <td class="px-5 py-3 font-medium text-slate-700">
        //             ${escapeHtml(item.nipd)}
        //         </td>

        //         <td class="px-5 py-3 font-semibold text-slate-800">
        //             ${escapeHtml(nama)}
        //         </td>

        //         <td class="px-5 py-3">
        //             <input
        //                 type="number"
        //                 class="input-nilai w-24 rounded-lg border border-slate-300 px-3 py-2
        //                 focus:border-teal-500 focus:ring-teal-500"
        //                 data-nipd="${escapeHtml(item.nipd)}"
        //                 value="${item.nilai ?? ''}"
        //                 min="0"
        //                 max="${nilaiMaksimal}"
        //                 step="0.01"
        //                 ${status === 'tidak_hadir' ? 'disabled' : ''}>
        //         </td>

        //         <td class="px-5 py-3">
        //             <input
        //                 type="text"
        //                 class="input-catatan w-full min-w-40 rounded-lg border border-slate-300
        //                 px-3 py-2 focus:border-teal-500 focus:ring-teal-500"
        //                 data-nipd="${escapeHtml(item.nipd)}"
        //                 value="${escapeHtml(item.catatan ?? '')}"
        //                 placeholder="Catatan guru">
        //         </td>

        //         <td class="px-5 py-3">
        //             <select
        //                 class="input-status w-full rounded-lg border border-slate-300 px-3 py-2"
        //                 data-nipd="${escapeHtml(item.nipd)}">

        //                 <option value="belum_dinilai"
        //                     ${status === 'belum_dinilai' ? 'selected' : ''}>
        //                     Belum Dinilai
        //                 </option>

        //                 <option value="dinilai"
        //                     ${status === 'dinilai' ? 'selected' : ''}>
        //                     Dinilai
        //                 </option>

        //                 <option value="tidak_hadir"
        //                     ${status === 'tidak_hadir' ? 'selected' : ''}>
        //                     Tidak Hadir
        //                 </option>

        //             </select>
        //         </td>

        //         <td class="px-5 py-3 text-center">
        //             ${item.id ? `
        //                 <button
        //                     type="button"
        //                     onclick="hapusNilai(${item.id})"
        //                     class="text-red-600 hover:text-red-800 font-semibold">
        //                     Hapus
        //                 </button>
        //             ` : '-'}
        //         </td>
        //     `;

        //         tableData.appendChild(tr);
        //     });

        //     totalData.textContent = dataNilai.length;

        //     emptyData.classList.add('hidden');
        //     loadingData.classList.add('hidden');
        //     tableWrapper.classList.remove('hidden');
        //     footerTable.classList.remove('hidden');
        // }

        window.loadNilai = async function(idjadwal) {

            if (!idjadwal) {
                dataNilai = [];
                return;
            }

            try {

                //document.getElementById('idjadwal').value = idjadwal;
                document.getElementById('idjadwaltop').value = idjadwal;

            } catch (error) {

                console.error(error);
                // notif(error.message);

            } finally {

                loadingData.classList.add('hidden');

            }
        }

        

        // async function loadNilai() {

        //     idPenilaianAktif = selectPenilaian.getValue();

        //     if (!idPenilaianAktif) {
        //         resetTable();
        //         infoPenilaian.classList.add('hidden');
        //         return;
        //     }

        //     const option = document.querySelector(
        //         `#id_penilaian option[value="${CSS.escape(idPenilaianAktif)}"]`
        //     );

        //     nilaiMaksimal = Number(option?.dataset.maksimal ?? 100);

        //     const selected = selectPenilaian.options[idPenilaianAktif];

        //     document.getElementById('infoNama').textContent = selected?.text ?? '-';
        //     document.getElementById('infoTanggal').textContent = '-';
        //     document.getElementById('infoMaksimal').textContent = nilaiMaksimal;

        //     infoPenilaian.classList.remove('hidden');

        //     emptyData.classList.add('hidden');
        //     tableWrapper.classList.add('hidden');
        //     footerTable.classList.add('hidden');
        //     loadingData.classList.remove('hidden');

        //     try {

        //         const response = await fetch(
        //             `${urlNilai}?id_penilaian=${encodeURIComponent(idPenilaianAktif)}`,
        //             {
        //                 headers: {
        //                     Accept: 'application/json'
        //                 }
        //             }
        //         );

        //         console.log('response data nilai',response);


        //         if (!response.ok) {
        //             throw new Error('Gagal mengambil data nilai.');
        //         }

        //         dataNilai = await response.json();

        //         renderTable();

        //     } catch (error) {

        //         console.error(error);
        //         resetTable('Terjadi kesalahan saat memuat data nilai.');

        //     }
        // }





        // Simpan seluruh nilai
        // btnSimpan.addEventListener('click', async function() {



        //     const nilai = [];

        //     dataNilai.forEach(item => {

        //         const nipd = item.nipd;

        //         const inputNilai = tableData.querySelector(
        //             `.input-nilai[data-nipd="${CSS.escape(String(nipd))}"]`
        //         );

        //         const inputCatatan = tableData.querySelector(
        //             `.input-catatan[data-nipd="${CSS.escape(String(nipd))}"]`
        //         );

        //         const inputStatus = tableData.querySelector(
        //             `.input-status[data-nipd="${CSS.escape(String(nipd))}"]`
        //         );

        //         const status = inputStatus.value;
        //         const nilaiInput = inputNilai.value;

        //         if (status === 'dinilai' && nilaiInput === '') {
        //             throw new Error(`Nilai untuk NIPD ${nipd} belum diisi.`);
        //         }

        //         if (
        //             nilaiInput !== '' &&
        //             (Number(nilaiInput) < 0 || Number(nilaiInput) > nilaiMaksimal)
        //         ) {
        //             throw new Error(
        //                 `Nilai NIPD ${nipd} harus antara 0 sampai ${nilaiMaksimal}.`
        //             );
        //         }

        //         nilai.push({
        //             nipd: nipd,
        //             nilai: status === 'tidak_hadir' || nilaiInput === '' ?
        //                 null :
        //                 Number(nilaiInput),
        //             catatan: inputCatatan.value,
        //             status: status
        //         });
        //     });

        //     if (!confirm('Simpan seluruh nilai siswa?')) {
        //         return;
        //     }

        //     btnSimpan.disabled = true;
        //     btnSimpan.textContent = 'Menyimpan...';

        //     try {

        //         const response = await fetch(urlNilai, {
        //             method: 'POST',
        //             headers: {
        //                 'Content-Type': 'application/json',
        //                 'Accept': 'application/json',
        //                 'X-CSRF-TOKEN': csrfToken
        //             },
        //             body: JSON.stringify({
        //                 id_penilaian: idPenilaianAktif,
        //                 nilai: nilai
        //             })
        //         });

        //         const result = await response.json();

        //         if (!response.ok) {
        //             throw new Error(
        //                 result.message ?? 'Gagal menyimpan nilai siswa.'
        //             );
        //         }

        //         alert(result.message);



        //     } catch (error) {

        //         alert(error.message);
        //         console.error(error);

        //     } finally {

        //         btnSimpan.disabled = false;
        //         btnSimpan.textContent = '';

        //     }
        // });

        // Hapus nilai


    });
</script>
@endpush