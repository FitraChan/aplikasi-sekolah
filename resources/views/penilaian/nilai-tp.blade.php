@extends('layout.app')

@section('title', 'Input Nilai TP')
@section('page_title', 'Input Nilai TP')

@section('content')

@push('styles')
<link href="https://cdn.jsdelivr.net/npm/tom-select@2.4.3/dist/css/tom-select.css" rel="stylesheet">
@endpush
<main class="w-full flex-1 p-4 sm:p-6 lg:p-8 space-y-6 min-w-0">

    {{-- Header --}}
    <div class="flex flex-wrap justify-between items-center gap-3">
        <div>
            <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight">
                Input Nilai Tujuan Pembelajaran
            </h1>
            <p class="text-sm text-slate-500 mt-1">
                Kelola pencapaian nilai siswa berdasarkan Tujuan Pembelajaran.
            </p>
        </div>

        <button type="button"
            id="btnTambah"
            disabled
            class="px-5 py-2.5 rounded-lg bg-teal-600 text-white font-semibold
            hover:bg-teal-700 disabled:opacity-50 disabled:cursor-not-allowed">
            + Tambah Nilai TP
        </button>
    </div>

    {{-- Filter Penilaian --}}
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-5">
        <label class="block text-sm font-semibold text-slate-700 mb-2">
            Pilih Penilaian
        </label>

        <div class="grid grid-cols-1 md:grid-cols-4 gap-3">

            <div class="md:col-span-3">
                <select id="id_penilaian" placeholder="-- Pilih Penilaian --">
                    <option value="">-- Pilih Penilaian --</option>

                    @foreach ($penilaian as $item)
                        <option value="{{ $item->id }}">
                            {{ $item->nama_penilaian ?? 'Penilaian #' . $item->id }}
                            -
                            {{ $item->jadwal?->mapel?->nama_mapel ?? '-' }}
                            -
                            {{ $item->jadwal?->kelas?->nama_kelas ?? '-' }}
                        </option>
                    @endforeach
                </select>
            </div>

            <button type="button"
                id="btnMuat"
                disabled
                class="px-5 py-2.5 rounded-lg bg-slate-800 text-white font-semibold
                hover:bg-slate-700 disabled:opacity-50">
                Tampilkan Data
            </button>

        </div>
    </div>

    {{-- Tabel --}}
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">

        <div class="p-5 border-b border-slate-200 flex justify-between items-center">
            <div>
                <h2 class="font-bold text-lg text-slate-800">
                    Daftar Nilai TP
                </h2>
                <p class="text-sm text-slate-500">
                    Nilai setiap siswa berdasarkan tujuan pembelajaran.
                </p>
            </div>

            <div class="text-sm text-slate-500">
                Total:
                <span id="totalData" class="font-bold text-slate-800">0</span>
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

                <thead class="bg-slate-50 text-slate-600 uppercase text-xs">
                    <tr>
                        <th class="px-5 py-4 w-12">No</th>
                        <th class="px-5 py-4">NIPD</th>
                        <th class="px-5 py-4">Nama Siswa</th>
                        <th class="px-5 py-4">Tujuan Pembelajaran</th>
                        <th class="px-5 py-4 w-28">Nilai</th>
                        <th class="px-5 py-4">Catatan</th>
                        <th class="px-5 py-4 w-20 text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody id="tableData" class="divide-y divide-slate-100">
                </tbody>

            </table>
        </div>

    </div>

</main>

{{-- Modal Tambah/Edit --}}
<div id="modalNilaiTP"
    class="fixed inset-0 z-[100] hidden items-center justify-center bg-black/50 p-4">

    <div class="bg-white rounded-xl shadow-xl w-full max-w-xl">

        <div class="p-5 border-b border-slate-200 flex justify-between items-center">
            <h3 id="modalTitle" class="text-lg font-bold text-slate-800">
                Tambah Nilai TP
            </h3>

            <button type="button"
                id="btnTutup"
                class="text-slate-400 hover:text-slate-700 text-2xl">
                &times;
            </button>
        </div>

        <form id="formNilaiTP">

            <div class="p-5 space-y-4">

                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">
                        NIPD Siswa
                    </label>

                    <input type="text"
                        id="nipd"
                        required
                        class="w-full rounded-lg border border-slate-300 px-3 py-2.5
                        focus:border-teal-500 focus:ring-teal-500"
                        placeholder="Masukkan NIPD siswa">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">
                        Tujuan Pembelajaran
                    </label>

                    <select id="id_tp" required>
                        <option value="">-- Pilih Tujuan Pembelajaran --</option>

                        @foreach ($tujuanPembelajaran as $tp)
                            <option value="{{ $tp->id }}">
                                {{ $tp->kode_tp }} - {{ $tp->deskripsi }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">
                        Nilai
                    </label>

                    <input type="number"
                        id="nilai"
                        min="0"
                        step="0.01"
                        class="w-full rounded-lg border border-slate-300 px-3 py-2.5
                        focus:border-teal-500 focus:ring-teal-500"
                        placeholder="Masukkan nilai">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">
                        Catatan
                    </label>

                    <textarea id="catatan"
                        rows="3"
                        class="w-full rounded-lg border border-slate-300 px-3 py-2.5
                        focus:border-teal-500 focus:ring-teal-500"
                        placeholder="Catatan pencapaian siswa"></textarea>
                </div>

            </div>

            <div class="p-5 border-t border-slate-200 flex justify-end gap-2">

                <button type="button"
                    id="btnBatal"
                    class="px-5 py-2.5 rounded-lg border border-slate-300
                    text-slate-700 font-semibold hover:bg-slate-50">
                    Batal
                </button>

                <button type="submit"
                    id="btnSimpan"
                    class="px-5 py-2.5 rounded-lg bg-teal-600 text-white
                    font-semibold hover:bg-teal-700">
                    Simpan
                </button>

            </div>

        </form>
    </div>
</div>
@endsection

@push('scripts')

<script src="https://cdn.jsdelivr.net/npm/tom-select@2.4.3/dist/js/tom-select.complete.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const urlNilaiTP = '/penilaian/nilai-tp';

    const csrfToken = document.querySelector(
        'meta[name="csrf-token"]'
    ).content;

    const selectPenilaian = new TomSelect('#id_penilaian', {
        placeholder: '-- Pilih Penilaian --',
        allowEmptyOption: true,
        create: false,
        searchField: ['text']
    });

    const selectTP = new TomSelect('#id_tp', {
        placeholder: '-- Pilih Tujuan Pembelajaran --',
        allowEmptyOption: true,
        create: false,
        searchField: ['text']
    });

    const btnTambah = document.getElementById('btnTambah');
    const btnMuat = document.getElementById('btnMuat');
    const btnSimpan = document.getElementById('btnSimpan');

    const modal = document.getElementById('modalNilaiTP');
    const form = document.getElementById('formNilaiTP');

    const loadingData = document.getElementById('loadingData');
    const emptyData = document.getElementById('emptyData');
    const tableWrapper = document.getElementById('tableWrapper');
    const tableData = document.getElementById('tableData');
    const totalData = document.getElementById('totalData');

    let dataNilaiTP = [];
    let idPenilaianAktif = null;
    let idEdit = null;

    function escapeHtml(value) {
        return String(value ?? '').replace(/[&<>"']/g, function (char) {
            return {
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;'
            }[char];
        });
    }

    function bukaModal() {
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function tutupModal() {
        modal.classList.add('hidden');
        modal.classList.remove('flex');
        form.reset();
        selectTP.clear();
        idEdit = null;
    }

    function resetTable(message = 'Silakan pilih penilaian terlebih dahulu.') {
        tableData.innerHTML = '';
        totalData.textContent = '0';

        loadingData.classList.add('hidden');
        tableWrapper.classList.add('hidden');

        emptyData.textContent = message;
        emptyData.classList.remove('hidden');
    }

    function renderTable() {

        tableData.innerHTML = '';

        if (!dataNilaiTP.length) {
            resetTable('Belum ada nilai TP yang tersimpan.');
            return;
        }

        dataNilaiTP.forEach((item, index) => {

            const siswa = item.siswa ?? {};
            const tp = item.tujuan_pembelajaran ?? {};

            const namaSiswa = siswa.nama
                ?? siswa.nama_lengkap
                ?? siswa.nama_lengkap
                ?? '-';

            const deskripsiTP = [
                tp.kode_tp,
                tp.deskripsi
            ].filter(Boolean).join(' - ') || '-';

            const tr = document.createElement('tr');

            tr.innerHTML = `
                <td class="px-5 py-4">${index + 1}</td>

                <td class="px-5 py-4 font-medium text-slate-700">
                    ${escapeHtml(item.nipd)}
                </td>

                <td class="px-5 py-4 font-semibold text-slate-800">
                    ${escapeHtml(namaSiswa)}
                </td>

                <td class="px-5 py-4 text-slate-700">
                    ${escapeHtml(deskripsiTP)}
                </td>

                <td class="px-5 py-4 font-bold text-teal-700">
                    ${item.nilai ?? '-'}
                </td>

                <td class="px-5 py-4 text-slate-600">
                    ${escapeHtml(item.catatan ?? '-')}
                </td>

                <td class="px-5 py-4 text-center whitespace-nowrap">
                    <button
                        type="button"
                        onclick="editNilaiTP(${item.id})"
                        class="text-teal-600 hover:text-teal-800 font-semibold mr-2">
                        Edit
                    </button>

                    <button
                        type="button"
                        onclick="hapusNilaiTP(${item.id})"
                        class="text-red-600 hover:text-red-800 font-semibold">
                        Hapus
                    </button>
                </td>
            `;

            tableData.appendChild(tr);
        });

        totalData.textContent = dataNilaiTP.length;

        emptyData.classList.add('hidden');
        loadingData.classList.add('hidden');
        tableWrapper.classList.remove('hidden');
    }

    async function loadNilaiTP() {

        idPenilaianAktif = selectPenilaian.getValue();

        //console.log('idPenilaianAktif',idPenilaianAktif);
        

        if (!idPenilaianAktif) {
            resetTable();
            return;
        }

        loadingData.classList.remove('hidden');
        emptyData.classList.add('hidden');
        tableWrapper.classList.add('hidden');

        try {

            const response = await fetch(
                `${urlNilaiTP}?id_penilaian=${encodeURIComponent(idPenilaianAktif)}`,
                {
                    headers: {
                        Accept: 'application/json'
                    }
                }
            );

            console.log('response',response);
            

            if (!response.ok) {
                throw new Error('Gagal mengambil data nilai TP.');
            }

            dataNilaiTP = await response.json();

            renderTable();

        } catch (error) {

            console.error(error);
            resetTable('Terjadi kesalahan saat mengambil data.');

        }
    }

    // Pilih penilaian
    selectPenilaian.on('change', function (value) {

        idPenilaianAktif = value;

        btnTambah.disabled = !value;
        btnMuat.disabled = !value;

        resetTable();
    });

    btnMuat.addEventListener('click', loadNilaiTP);

    // Tambah
    btnTambah.addEventListener('click', function () {

        if (!idPenilaianAktif) {
            alert('Silakan pilih penilaian terlebih dahulu.');
            return;
        }

        form.reset();
        selectTP.clear();

        idEdit = null;

        document.getElementById('modalTitle').textContent = 'Tambah Nilai TP';
        document.getElementById('nipd').disabled = false;
        selectTP.enable();

        bukaModal();
    });

    // Edit
    window.editNilaiTP = function (id) {

        const item = dataNilaiTP.find(row => Number(row.id) === Number(id));

        if (!item) return;

        idEdit = id;

        document.getElementById('modalTitle').textContent = 'Edit Nilai TP';

        document.getElementById('nipd').value = item.nipd;
        document.getElementById('nipd').disabled = true;

        selectTP.setValue(String(item.id_tp), true);
        selectTP.disable();

        document.getElementById('nilai').value = item.nilai ?? '';
        document.getElementById('catatan').value = item.catatan ?? '';

        bukaModal();
    };

    // Tutup modal
    document.getElementById('btnTutup').addEventListener('click', tutupModal);
    document.getElementById('btnBatal').addEventListener('click', tutupModal);

    // Simpan
    form.addEventListener('submit', async function (e) {

        e.preventDefault();

        if (!idPenilaianAktif) {
            alert('Silakan pilih penilaian terlebih dahulu.');
            return;
        }

        const nipd = document.getElementById('nipd').value.trim();
        const idTP = idEdit
            ? dataNilaiTP.find(item => Number(item.id) === Number(idEdit))?.id_tp
            : selectTP.getValue();

        const nilaiInput = document.getElementById('nilai').value;

        const payload = {
            id_penilaian: idPenilaianAktif,
            nipd: nipd,
            id_tp: idTP,
            nilai: nilaiInput === '' ? null : Number(nilaiInput),
            catatan: document.getElementById('catatan').value
        };

        if (!payload.nipd || !payload.id_tp) {
            alert('NIPD dan Tujuan Pembelajaran wajib diisi.');
            return;
        }

        if (payload.nilai !== null && payload.nilai < 0) {
            alert('Nilai tidak boleh kurang dari 0.');
            return;
        }

        btnSimpan.disabled = true;
        btnSimpan.textContent = 'Menyimpan...';

        try {

            const response = await fetch(urlNilaiTP, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: JSON.stringify(payload)
            });

            const result = await response.json();

            if (!response.ok) {
                throw new Error(result.message ?? 'Gagal menyimpan nilai TP.');
            }

            alert(result.message);

            tutupModal();
            await loadNilaiTP();

        } catch (error) {

            alert(error.message);
            console.error(error);

        } finally {

            btnSimpan.disabled = false;
            btnSimpan.textContent = 'Simpan';

        }
    });

    // Hapus
    window.hapusNilaiTP = async function (id) {

        if (!confirm('Apakah Anda yakin ingin menghapus nilai TP ini?')) {
            return;
        }

        try {

            const response = await fetch(`${urlNilaiTP}/${id}`, {
                method: 'DELETE',
                headers: {
                    Accept: 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                }
            });

            const result = await response.json();

            if (!response.ok) {
                throw new Error(result.message ?? 'Gagal menghapus nilai TP.');
            }

            alert(result.message);

            await loadNilaiTP();

        } catch (error) {

            alert(error.message);

        }
    };

});
</script>
@endpush