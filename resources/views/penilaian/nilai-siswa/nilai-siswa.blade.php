
@push('styles')
<link href="https://cdn.jsdelivr.net/npm/tom-select@2.4.3/dist/css/tom-select.css" rel="stylesheet">
@endpush
<main class="w-full flex-1 p-4 sm:p-6 lg:p-8 space-y-6 min-w-0">

    {{-- Header --}}
    <div>
        <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight">
            Input Nilai Siswa
        </h1>
        <p class="text-sm text-slate-500 mt-1">
            Kelola nilai siswa berdasarkan penilaian yang telah dibuat.
        </p>
    </div>

    {{-- Filter --}}
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-5">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-end">

            <div class="md:col-span-2">
                <label class="block text-sm font-semibold text-slate-700 mb-2">
                    Pilih Penilaian
                </label>

                <select id="id_penilaian" placeholder="-- Pilih Penilaian --">
                    <option value="">-- Pilih Penilaian --</option>

                    @foreach ($penilaian as $item)
                    <option
                        value="{{ $item->id }}"
                        data-maksimal="{{ $item->nilai_maksimal }}">

                        {{ $item->nama_penilaian }}
                        - {{ $item->jadwal?->mapel?->nama_mapel ?? '-' }}
                        - {{ $item->jadwal?->kelas?->nama_kelas ?? '-' }}
                        - {{ $item->tanggal }}

                    </option>
                    @endforeach
                </select>
            </div>

            <div>
                <button type="button"
                    id="btnMuat"
                    disabled
                    class="w-full px-5 py-2.5 rounded-lg bg-teal-600 text-white font-semibold
                    hover:bg-teal-700 disabled:opacity-50 disabled:cursor-not-allowed">
                    Tampilkan Nilai
                </button>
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

        <div id="emptyData" class="p-8 text-center text-slate-500">
            Silakan pilih penilaian terlebih dahulu.
        </div>

                   
                <div id="tableData" class="divide-y divide-slate-100">
                </div>
                  
        <div id="footerTable"
            class="hidden p-5 border-t border-slate-200 flex justify-end">

            <button type="button"
                id="btnSimpan"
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
    document.addEventListener('DOMContentLoaded', function() {

        const urlNilai = '/penilaian/nilai-siswa';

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
                },
                {
                    title: "Aksi",
                    width: 100,
                    hozAlign: "center",
                    headerHozAlign: "center",
                    headerSort: false,

                    formatter: function(cell) {
                        const id = cell.getData().id;

                        if (!id) return '-';

                        return `
                    <button type="button"
                        onclick="hapusNilai(${id})"
                        class="text-red-600 hover:text-red-800 font-semibold">
                        Hapus
                    </button>
                `;
                    }
                }
            ]
        });


        const btnMuat = document.getElementById('btnMuat');
        const btnSimpan = document.getElementById('btnSimpan');

        const loadingData = document.getElementById('loadingData');
        const emptyData = document.getElementById('emptyData');
        const tableWrapper = document.getElementById('tableWrapper');
        const tableData = document.getElementById('tableData');
        const footerTable = document.getElementById('footerTable');

        const totalData = document.getElementById('totalData');
        const infoPenilaian = document.getElementById('infoPenilaian');

        let dataNilai = [];
        let nilaiMaksimal = 100;
        let idPenilaianAktif = null;

        const csrfToken = document.querySelector('meta[name="csrf-token"]').content;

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

        function resetTable(message = 'Silakan pilih penilaian terlebih dahulu.') {
            dataNilai = [];
            tableData.innerHTML = '';
            totalData.textContent = '0';

            loadingData.classList.add('hidden');
            tableWrapper.classList.add('hidden');
            footerTable.classList.add('hidden');

            emptyData.textContent = message;
            emptyData.classList.remove('hidden');
        }

        function getStatusLabel(status) {
            const labels = {
                belum_dinilai: 'Belum Dinilai',
                dinilai: 'Dinilai',
                tidak_hadir: 'Tidak Hadir'
            };

            return labels[status] ?? status;
        }

        function renderTable() {

            tableData.innerHTML = '';

            if (!dataNilai.length) {
                resetTable('Belum ada data nilai siswa untuk penilaian ini.');
                return;
            }

            dataNilai.forEach((item, index) => {

                const siswa = item.siswa ?? {};
                const nama = siswa.nama_lengkap ??
                    siswa.nama_lengkap ??
                    siswa.nama_lengkap ??
                    '-';

                const status = item.status ?? 'belum_dinilai';

                const tr = document.createElement('tr');

                tr.innerHTML = `
                <td class="px-5 py-3">${index + 1}</td>

                <td class="px-5 py-3 font-medium text-slate-700">
                    ${escapeHtml(item.nipd)}
                </td>

                <td class="px-5 py-3 font-semibold text-slate-800">
                    ${escapeHtml(nama)}
                </td>

                <td class="px-5 py-3">
                    <input
                        type="number"
                        class="input-nilai w-24 rounded-lg border border-slate-300 px-3 py-2
                        focus:border-teal-500 focus:ring-teal-500"
                        data-nipd="${escapeHtml(item.nipd)}"
                        value="${item.nilai ?? ''}"
                        min="0"
                        max="${nilaiMaksimal}"
                        step="0.01"
                        ${status === 'tidak_hadir' ? 'disabled' : ''}>
                </td>

                <td class="px-5 py-3">
                    <input
                        type="text"
                        class="input-catatan w-full min-w-40 rounded-lg border border-slate-300
                        px-3 py-2 focus:border-teal-500 focus:ring-teal-500"
                        data-nipd="${escapeHtml(item.nipd)}"
                        value="${escapeHtml(item.catatan ?? '')}"
                        placeholder="Catatan guru">
                </td>

                <td class="px-5 py-3">
                    <select
                        class="input-status w-full rounded-lg border border-slate-300 px-3 py-2"
                        data-nipd="${escapeHtml(item.nipd)}">

                        <option value="belum_dinilai"
                            ${status === 'belum_dinilai' ? 'selected' : ''}>
                            Belum Dinilai
                        </option>

                        <option value="dinilai"
                            ${status === 'dinilai' ? 'selected' : ''}>
                            Dinilai
                        </option>

                        <option value="tidak_hadir"
                            ${status === 'tidak_hadir' ? 'selected' : ''}>
                            Tidak Hadir
                        </option>

                    </select>
                </td>

                <td class="px-5 py-3 text-center">
                    ${item.id ? `
                        <button
                            type="button"
                            onclick="hapusNilai(${item.id})"
                            class="text-red-600 hover:text-red-800 font-semibold">
                            Hapus
                        </button>
                    ` : '-'}
                </td>
            `;

                tableData.appendChild(tr);
            });

            totalData.textContent = dataNilai.length;

            emptyData.classList.add('hidden');
            loadingData.classList.add('hidden');
            tableWrapper.classList.remove('hidden');
            footerTable.classList.remove('hidden');
        }

        window.loadNilai = async function(idjadwal) {

            if (!idjadwal) {
                dataNilai = [];
                return;
            }

            try {

                document.getElementById('idjadwal').value = idjadwal;
                document.getElementById('idjadwaltop').value = idjadwal;

            } catch (error) {

                console.error(error);
                notif(error.message);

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



        btnMuat.addEventListener('click', loadNilai);

        // Simpan seluruh nilai
        btnSimpan.addEventListener('click', async function() {

            if (!idPenilaianAktif) {
                alert('Silakan pilih penilaian terlebih dahulu.');
                return;
            }

            const nilai = [];

            dataNilai.forEach(item => {

                const nipd = item.nipd;

                const inputNilai = tableData.querySelector(
                    `.input-nilai[data-nipd="${CSS.escape(String(nipd))}"]`
                );

                const inputCatatan = tableData.querySelector(
                    `.input-catatan[data-nipd="${CSS.escape(String(nipd))}"]`
                );

                const inputStatus = tableData.querySelector(
                    `.input-status[data-nipd="${CSS.escape(String(nipd))}"]`
                );

                const status = inputStatus.value;
                const nilaiInput = inputNilai.value;

                if (status === 'dinilai' && nilaiInput === '') {
                    throw new Error(`Nilai untuk NIPD ${nipd} belum diisi.`);
                }

                if (
                    nilaiInput !== '' &&
                    (Number(nilaiInput) < 0 || Number(nilaiInput) > nilaiMaksimal)
                ) {
                    throw new Error(
                        `Nilai NIPD ${nipd} harus antara 0 sampai ${nilaiMaksimal}.`
                    );
                }

                nilai.push({
                    nipd: nipd,
                    nilai: status === 'tidak_hadir' || nilaiInput === '' ?
                        null :
                        Number(nilaiInput),
                    catatan: inputCatatan.value,
                    status: status
                });
            });

            if (!confirm('Simpan seluruh nilai siswa?')) {
                return;
            }

            btnSimpan.disabled = true;
            btnSimpan.textContent = 'Menyimpan...';

            try {

                const response = await fetch(urlNilai, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    },
                    body: JSON.stringify({
                        id_penilaian: idPenilaianAktif,
                        nilai: nilai
                    })
                });

                const result = await response.json();

                if (!response.ok) {
                    throw new Error(
                        result.message ?? 'Gagal menyimpan nilai siswa.'
                    );
                }

                alert(result.message);

                await loadNilai();

            } catch (error) {

                alert(error.message);
                console.error(error);

            } finally {

                btnSimpan.disabled = false;
                btnSimpan.textContent = 'Simpan Semua Nilai';

            }
        });

        // Hapus nilai
        window.hapusNilai = async function(id) {

            if (!confirm('Apakah Anda yakin ingin menghapus nilai ini?')) {
                return;
            }

            try {

                const response = await fetch(`${urlNilai}/${id}`, {
                    method: 'DELETE',
                    headers: {
                        Accept: 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    }
                });

                const result = await response.json();

                if (!response.ok) {
                    throw new Error(result.message ?? 'Gagal menghapus nilai.');
                }

                alert(result.message);

                await loadNilai();

            } catch (error) {

                alert(error.message);

            }
        };

    });
</script>
@endpush