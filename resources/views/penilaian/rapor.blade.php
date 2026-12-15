@extends('layout.app')

@section('title', 'Manajemen Rapor')
@section('page_title', 'Manajemen Rapor')

@section('content')

@push('styles')
<link href="https://cdn.jsdelivr.net/npm/tom-select@2.4.3/dist/css/tom-select.css" rel="stylesheet">
@endpush

<main class="w-full flex-1 p-4 sm:p-6 lg:p-8 space-y-6 min-w-0">

    {{-- Header --}}
    <div class="flex flex-wrap justify-between items-center gap-3">
        <div>
            <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight">
                Manajemen Rapor
            </h1>

            <p class="text-sm text-slate-500 mt-1">
                Kelola rapor siswa berdasarkan tahun ajaran dan semester.
            </p>
        </div>

        <button type="button"
            id="btnTambah"
            class="px-5 py-2.5 rounded-lg bg-teal-600 text-white font-semibold hover:bg-teal-700">
            + Tambah Rapor
        </button>
    </div>

    {{-- Filter --}}
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-5">

        <label class="block text-sm font-semibold text-slate-700 mb-2">
            Filter Data Rapor
        </label>

        <div class="grid grid-cols-1 md:grid-cols-4 gap-3">

            <div>
                <input type="text"
                    id="filter_nipd"
                    placeholder="Cari NIPD..."
                    class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm">
            </div>

            <div>
                <input type="number"
                    id="filter_tahun"
                    placeholder="Tahun ajaran..."
                    class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm">
            </div>

            <div>
                <select id="filter_semester">
                    <option value="">-- Semua Semester --</option>
                    <option value="1">Semester 1</option>
                    <option value="2">Semester 2</option>
                </select>
            </div>

            <div class="flex gap-2">
                <button type="button"
                    id="btnMuat"
                    class="flex-1 px-5 py-2.5 rounded-lg bg-slate-800 text-white font-semibold hover:bg-slate-700">
                    Tampilkan Data
                </button>

                <button type="button"
                    id="btnReset"
                    class="px-4 py-2.5 rounded-lg bg-slate-100 text-slate-700 font-semibold hover:bg-slate-200">
                    Reset
                </button>
            </div>

        </div>
    </div>

    {{-- Tabel --}}
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">

        <div class="p-5 border-b border-slate-200 flex justify-between items-center">

            <div>
                <h2 class="font-bold text-lg text-slate-800">
                    Daftar Rapor Siswa
                </h2>

                <p class="text-sm text-slate-500">
                    Data penerbitan rapor siswa.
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
            Silakan tampilkan data rapor.
        </div>

        <div id="tableWrapper" class="hidden overflow-x-auto">

            <table class="w-full text-sm text-left">

                <thead class="bg-slate-50 text-slate-600 uppercase text-xs">
                    <tr>
                        <th class="px-5 py-4 w-12">No</th>
                        <th class="px-5 py-4">NIPD</th>
                        <th class="px-5 py-4">Nama Siswa</th>
                        <th class="px-5 py-4">Tahun Ajaran</th>
                        <th class="px-5 py-4">Semester</th>
                        <th class="px-5 py-4">Tanggal Terbit</th>
                        <th class="px-5 py-4">Status</th>
                        <th class="px-5 py-4 text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody id="tableData" class="divide-y divide-slate-100">
                </tbody>

            </table>

        </div>

    </div>

</main>


{{-- Modal Tambah/Edit --}}
<div id="modalRapor"
    class="fixed inset-0 z-[100] hidden items-center justify-center bg-black/50 p-4">

    <div class="bg-white rounded-xl shadow-xl w-full max-w-xl">

        <div class="p-5 border-b border-slate-200 flex justify-between items-center">

            <h3 id="modalTitle" class="text-lg font-bold text-slate-800">
                Tambah Rapor
            </h3>

            <button type="button"
                id="btnTutup"
                class="text-slate-400 hover:text-slate-700 text-2xl">
                &times;
            </button>

        </div>

        <form id="formRapor">

            <div class="p-5 space-y-4">

                {{-- NIPD --}}
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">
                        NIPD Siswa
                    </label>

                    <input type="text"
                        id="nipd"
                        required
                        class="w-full rounded-lg border border-slate-300 px-3 py-2.5 focus:border-teal-500 focus:ring-teal-500"
                        placeholder="Masukkan NIPD siswa">
                </div>

                {{-- Tahun Ajaran --}}
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">
                        Tahun Ajaran
                    </label>

                    <input type="number"
                        id="id_thn_ajaran"
                        required
                        class="w-full rounded-lg border border-slate-300 px-3 py-2.5 focus:border-teal-500 focus:ring-teal-500"
                        placeholder="Contoh: 2027">
                </div>

                {{-- Semester --}}
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">
                        Semester
                    </label>

                    <select id="semester" required>
                        <option value="">-- Pilih Semester --</option>
                        <option value="1">Semester 1</option>
                        <option value="2">Semester 2</option>
                    </select>
                </div>

                {{-- Tanggal Terbit --}}
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">
                        Tanggal Terbit
                    </label>

                    <input type="date"
                        id="tanggal_terbit"
                        class="w-full rounded-lg border border-slate-300 px-3 py-2.5 focus:border-teal-500 focus:ring-teal-500">
                </div>

                {{-- Status --}}
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">
                        Status Rapor
                    </label>

                    <select id="status" required>
                        <option value="draft">Draft</option>
                        <option value="final">Final</option>
                        <option value="diterbitkan">Diterbitkan</option>
                    </select>
                </div>

            </div>

            <div class="p-5 border-t border-slate-200 flex justify-end gap-2">

                <button type="button"
                    id="btnBatal"
                    class="px-5 py-2.5 rounded-lg border border-slate-300 text-slate-700 font-semibold hover:bg-slate-50">
                    Batal
                </button>

                <button type="submit"
                    id="btnSimpan"
                    class="px-5 py-2.5 rounded-lg bg-teal-600 text-white font-semibold hover:bg-teal-700">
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

    const urlRapor = "{{ route('rapor.index') }}";
    const urlSimpan = "{{ route('rapor.store') }}";

    const csrfToken = document.querySelector('meta[name="csrf-token"]').content;

    // Tom Select
    const selectSemesterFilter = new TomSelect('#filter_semester', {
        placeholder: '-- Semua Semester --',
        allowEmptyOption: true,
        create: false
    });

    const selectSemester = new TomSelect('#semester', {
        placeholder: '-- Pilih Semester --',
        allowEmptyOption: true,
        create: false
    });

    const selectStatus = new TomSelect('#status', {
        create: false,
        allowEmptyOption: false
    });

    const modal = document.getElementById('modalRapor');
    const form = document.getElementById('formRapor');

    const btnTambah = document.getElementById('btnTambah');
    const btnMuat = document.getElementById('btnMuat');
    const btnReset = document.getElementById('btnReset');
    const btnSimpan = document.getElementById('btnSimpan');

    const loadingData = document.getElementById('loadingData');
    const emptyData = document.getElementById('emptyData');
    const tableWrapper = document.getElementById('tableWrapper');
    const tableData = document.getElementById('tableData');
    const totalData = document.getElementById('totalData');

    let dataRapor = [];
    let idEdit = null;

    // Escape HTML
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

    // Modal
    function bukaModal() {
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function tutupModal() {
        modal.classList.add('hidden');
        modal.classList.remove('flex');

        form.reset();

        selectSemester.clear();
        selectStatus.setValue('draft', true);

        document.getElementById('nipd').disabled = false;
        document.getElementById('id_thn_ajaran').disabled = false;
        document.getElementById('semester').disabled = false;

        idEdit = null;
    }

    function resetTable(message = 'Silakan tampilkan data rapor.') {
        tableData.innerHTML = '';
        totalData.textContent = '0';

        loadingData.classList.add('hidden');
        tableWrapper.classList.add('hidden');

        emptyData.textContent = message;
        emptyData.classList.remove('hidden');
    }

    // Badge Status
    function badgeStatus(status) {

        const badges = {
            draft: 'bg-slate-100 text-slate-600',
            final: 'bg-blue-100 text-blue-700',
            diterbitkan: 'bg-green-100 text-green-700'
        };

        const label = {
            draft: 'Draft',
            final: 'Final',
            diterbitkan: 'Diterbitkan'
        };

        return `
            <span class="px-3 py-1 rounded-full text-xs font-semibold ${badges[status] ?? 'bg-slate-100 text-slate-600'}">
                ${label[status] ?? escapeHtml(status)}
            </span>
        `;
    }

    // Render tabel
    function renderTable() {

        tableData.innerHTML = '';

        if (!dataRapor.length) {
            resetTable('Belum ada data rapor.');
            return;
        }

        dataRapor.forEach((item, index) => {

            const siswa = item.siswa ?? {};

            const namaSiswa = siswa.nama
                ?? siswa.nama_lengkap
                ?? siswa.nama_siswa
                ?? '-';

            const tr = document.createElement('tr');

            tr.className = 'hover:bg-slate-50';

            tr.innerHTML = `
                <td class="px-5 py-4">${index + 1}</td>

                <td class="px-5 py-4 font-medium text-slate-700">
                    ${escapeHtml(item.nipd)}
                </td>

                <td class="px-5 py-4 font-semibold text-slate-800">
                    ${escapeHtml(namaSiswa)}
                </td>

                <td class="px-5 py-4">
                    ${escapeHtml(item.id_thn_ajaran)}
                </td>

                <td class="px-5 py-4">
                    Semester ${escapeHtml(item.semester)}
                </td>

   <td class="px-5 py-4">
    ${item.tanggal_terbit
        ? escapeHtml(new Date(item.tanggal_terbit).toLocaleDateString('id-ID', {
            day: '2-digit',
            month: '2-digit',
            year: 'numeric'
        }).replaceAll('/', '-'))
        : '-'}
</td>

                <td class="px-5 py-4">
                    ${badgeStatus(item.status)}
                </td>

                <td class="px-5 py-4 text-center">
                    <button
                        type="button"
                        onclick="editRapor(${item.id})"
                        class="text-teal-600 hover:text-teal-800 font-semibold">
                        Edit
                    </button>
                </td>
            `;

            tableData.appendChild(tr);
        });

        totalData.textContent = dataRapor.length;

        emptyData.classList.add('hidden');
        loadingData.classList.add('hidden');
        tableWrapper.classList.remove('hidden');
    }

    // Load Data
    async function loadData() {

        const params = new URLSearchParams();

        const nipd = document.getElementById('filter_nipd').value.trim();
        const tahun = document.getElementById('filter_tahun').value;
        const semester = selectSemesterFilter.getValue();

        if (nipd) params.append('nipd', nipd);
        if (tahun) params.append('id_thn_ajaran', tahun);
        if (semester) params.append('semester', semester);

        loadingData.classList.remove('hidden');
        emptyData.classList.add('hidden');
        tableWrapper.classList.add('hidden');

        try {

            const response = await fetch(`${urlRapor}?${params.toString()}`, {
                headers: {
                    Accept: 'application/json'
                }
            });

            if (!response.ok) {
                throw new Error('Gagal mengambil data rapor.');
            }

            dataRapor = await response.json();

            renderTable();

        } catch (error) {

            console.error(error);
            resetTable('Terjadi kesalahan saat mengambil data.');

        }
    }

    // Tambah
    btnTambah.addEventListener('click', function () {

        form.reset();

        idEdit = null;

        selectSemester.clear();
        selectStatus.setValue('draft', true);

        document.getElementById('modalTitle').textContent = 'Tambah Rapor';

        document.getElementById('nipd').disabled = false;
        document.getElementById('id_thn_ajaran').disabled = false;
        document.getElementById('semester').disabled = false;

        bukaModal();
    });

    // Edit
    window.editRapor = function (id) {

        const item = dataRapor.find(row => Number(row.id) === Number(id));

        if (!item) return;

        idEdit = id;

        document.getElementById('modalTitle').textContent = 'Edit Rapor';

        document.getElementById('nipd').value = item.nipd;
        document.getElementById('id_thn_ajaran').value = item.id_thn_ajaran;
        document.getElementById('tanggal_terbit').value = item.tanggal_terbit ?? '';

        selectSemester.setValue(String(item.semester), true);
        selectStatus.setValue(item.status, true);

        // Identitas rapor tidak diubah ketika edit
        document.getElementById('nipd').disabled = true;
        document.getElementById('id_thn_ajaran').disabled = true;
        document.getElementById('semester').disabled = true;

        bukaModal();
    };

    // Tutup Modal
    document.getElementById('btnTutup').addEventListener('click', tutupModal);
    document.getElementById('btnBatal').addEventListener('click', tutupModal);

    // Simpan
    form.addEventListener('submit', async function (e) {

        e.preventDefault();

        const payload = {
            nipd: document.getElementById('nipd').value.trim(),
            id_thn_ajaran: document.getElementById('id_thn_ajaran').value,
            semester: selectSemester.getValue(),
            tanggal_terbit: document.getElementById('tanggal_terbit').value || null,
            status: selectStatus.getValue()
        };

        if (!payload.nipd || !payload.id_thn_ajaran || !payload.semester) {
            alert('NIPD, tahun ajaran, dan semester wajib diisi.');
            return;
        }

        btnSimpan.disabled = true;
        btnSimpan.textContent = 'Menyimpan...';

        try {

            const response = await fetch(urlSimpan, {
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

                if (response.status === 422 && result.errors) {
                    throw new Error(
                        Object.values(result.errors).flat().join('\n')
                    );
                }

                throw new Error(result.message ?? 'Gagal menyimpan data rapor.');
            }

            alert(result.message);

            tutupModal();
            await loadData();

        } catch (error) {

            alert(error.message);
            console.error(error);

        } finally {

            btnSimpan.disabled = false;
            btnSimpan.textContent = 'Simpan';

        }
    });

    // Filter
    btnMuat.addEventListener('click', loadData);

    btnReset.addEventListener('click', function () {

        document.getElementById('filter_nipd').value = '';
        document.getElementById('filter_tahun').value = '';

        selectSemesterFilter.clear();

        resetTable();
    });

    // Load awal
    loadData();

});
</script>

@endpush