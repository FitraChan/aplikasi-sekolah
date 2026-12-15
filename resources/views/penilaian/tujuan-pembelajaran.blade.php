@extends('layout.app')

@section('title', 'Manajemen Tujuan Pembelajaran')
@section('page_title', 'Manajemen Tujuan Pembelajaran')

@push('styles')
<link href="https://cdn.jsdelivr.net/npm/tom-select@2.4.3/dist/css/tom-select.css" rel="stylesheet">
@endpush

@section('content')

<main class="w-full flex-1 p-4 sm:p-6 lg:p-8 space-y-6 min-w-0">

    {{-- Header --}}
    <div class="flex flex-wrap justify-between items-center gap-3">
        <div>
            <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight">
                Manajemen Tujuan Pembelajaran
            </h1>

            <p class="text-sm text-slate-500 mt-1">
                Kelola tujuan pembelajaran berdasarkan capaian pembelajaran.
            </p>
        </div>

        <button type="button"
            id="btnTambah"
            class="px-5 py-2.5 rounded-lg bg-teal-600 text-white font-semibold hover:bg-teal-700">
            + Tambah Tujuan Pembelajaran
        </button>
    </div>

    {{-- Filter --}}
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-5">

        <label class="block text-sm font-semibold text-slate-700 mb-2">
            Filter Tujuan Pembelajaran
        </label>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-3">

            <div>
                <select id="filter_id_cp">
                    <option value="">-- Semua Capaian Pembelajaran --</option>

                    @foreach ($capaianPembelajaran as $cp)
                        <option value="{{ $cp->id }}">
                            {{ $cp->kode_cp ?? 'CP' }} - {{ $cp->deskripsi }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="flex gap-2 md:col-span-2">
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
                    Daftar Tujuan Pembelajaran
                </h2>

                <p class="text-sm text-slate-500">
                    Data tujuan pembelajaran berdasarkan CP.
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
            Silakan tampilkan data tujuan pembelajaran.
        </div>

        <div id="tableWrapper" class="hidden overflow-x-auto">

            <table class="w-full text-sm text-left">

                <thead class="bg-slate-50 text-slate-600 uppercase text-xs">
                    <tr>
                        <th class="px-5 py-4 w-12">No</th>
                        <th class="px-5 py-4">Kode TP</th>
                        <th class="px-5 py-4">Capaian Pembelajaran</th>
                        <th class="px-5 py-4">Deskripsi Tujuan Pembelajaran</th>
                        <th class="px-5 py-4 text-center">Urutan</th>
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
<div id="modalTP"
    class="fixed inset-0 z-[100] hidden items-center justify-center bg-black/50 p-4">

    <div class="bg-white rounded-xl shadow-xl w-full max-w-xl">

        <div class="p-5 border-b border-slate-200 flex justify-between items-center">

            <h3 id="modalTitle" class="text-lg font-bold text-slate-800">
                Tambah Tujuan Pembelajaran
            </h3>

            <button type="button"
                id="btnTutup"
                class="text-slate-400 hover:text-slate-700 text-2xl">
                &times;
            </button>

        </div>

        <form id="formTP">

            <div class="p-5 space-y-4">

                {{-- CP --}}
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">
                        Capaian Pembelajaran
                    </label>

                    <select id="id_cp" required>
                        <option value="">-- Pilih Capaian Pembelajaran --</option>

                        @foreach ($capaianPembelajaran as $cp)
                            <option value="{{ $cp->id }}">
                                {{ $cp->kode_cp ?? 'CP' }} - {{ $cp->deskripsi }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Kode TP dan Urutan --}}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-2">
                            Kode TP
                        </label>

                        <input type="text"
                            id="kode_tp"
                            maxlength="20"
                            placeholder="Contoh: TP-01"
                            class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm focus:border-teal-500 focus:ring-teal-500">
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-2">
                            Urutan
                        </label>

                        <input type="number"
                            id="urutan"
                            min="0"
                            placeholder="Contoh: 1"
                            class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm focus:border-teal-500 focus:ring-teal-500">
                    </div>

                </div>

                {{-- Deskripsi --}}
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">
                        Deskripsi Tujuan Pembelajaran
                    </label>

                    <textarea id="deskripsi"
                        rows="5"
                        required
                        placeholder="Masukkan deskripsi tujuan pembelajaran..."
                        class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm focus:border-teal-500 focus:ring-teal-500"></textarea>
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

    const urlIndex = "{{ route('tujuan-pembelajaran.index') }}";
    const urlStore = "{{ route('tujuan-pembelajaran.store') }}";
    const urlShow = "{{ url('/tujuan-pembelajaran') }}";

    const csrfToken = document.querySelector('meta[name="csrf-token"]').content;

    // Tom Select
    const selectFilterCP = new TomSelect('#filter_id_cp', {
        placeholder: '-- Semua Capaian Pembelajaran --',
        allowEmptyOption: true,
        create: false
    });

    const selectCP = new TomSelect('#id_cp', {
        placeholder: '-- Pilih Capaian Pembelajaran --',
        allowEmptyOption: true,
        create: false
    });

    const modal = document.getElementById('modalTP');
    const form = document.getElementById('formTP');

    const btnTambah = document.getElementById('btnTambah');
    const btnMuat = document.getElementById('btnMuat');
    const btnReset = document.getElementById('btnReset');
    const btnSimpan = document.getElementById('btnSimpan');

    const loadingData = document.getElementById('loadingData');
    const emptyData = document.getElementById('emptyData');
    const tableWrapper = document.getElementById('tableWrapper');
    const tableData = document.getElementById('tableData');
    const totalData = document.getElementById('totalData');

    let dataTP = [];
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
        selectCP.clear();

        idEdit = null;
    }

    function resetTable(message = 'Silakan tampilkan data tujuan pembelajaran.') {
        tableData.innerHTML = '';
        totalData.textContent = '0';

        loadingData.classList.add('hidden');
        tableWrapper.classList.add('hidden');

        emptyData.textContent = message;
        emptyData.classList.remove('hidden');
    }

    // Render tabel
    function renderTable() {

        tableData.innerHTML = '';

        if (!dataTP.length) {
            resetTable('Belum ada data tujuan pembelajaran.');
            return;
        }

        dataTP.forEach((item, index) => {

            const cp = item.capaian_pembelajaran ?? {};

            const tr = document.createElement('tr');

            tr.className = 'hover:bg-slate-50';

            tr.innerHTML = `
                <td class="px-5 py-4">${index + 1}</td>

                <td class="px-5 py-4 font-semibold text-teal-700">
                    ${escapeHtml(item.kode_tp || '-')}
                </td>

                <td class="px-5 py-4 text-slate-700">
                    <div class="font-semibold">
                        ${escapeHtml(cp.kode_cp || '-')}
                    </div>
                    <div class="text-xs text-slate-500 mt-1">
                        ${escapeHtml(cp.deskripsi || '')}
                    </div>
                </td>

                <td class="px-5 py-4 text-slate-700">
                    ${escapeHtml(item.deskripsi)}
                </td>

                <td class="px-5 py-4 text-center">
                    ${escapeHtml(item.urutan ?? '-')}
                </td>

                <td class="px-5 py-4 text-center">
                    <div class="flex justify-center gap-3">

                        <button type="button"
                            onclick="editTP(${item.id})"
                            class="text-teal-600 hover:text-teal-800 font-semibold">
                            Edit
                        </button>

                        <button type="button"
                            onclick="hapusTP(${item.id})"
                            class="text-red-500 hover:text-red-700 font-semibold">
                            Hapus
                        </button>

                    </div>
                </td>
            `;

            tableData.appendChild(tr);
        });

        totalData.textContent = dataTP.length;

        emptyData.classList.add('hidden');
        loadingData.classList.add('hidden');
        tableWrapper.classList.remove('hidden');
    }

    // Load Data
    async function loadData() {

        const params = new URLSearchParams();

        const idCP = selectFilterCP.getValue();

        if (idCP) {
            params.append('id_cp', idCP);
        }

        loadingData.classList.remove('hidden');
        emptyData.classList.add('hidden');
        tableWrapper.classList.add('hidden');

        try {

            const response = await fetch(`${urlIndex}?${params.toString()}`, {
                headers: {
                    Accept: 'application/json'
                }
            });

            if (!response.ok) {
                throw new Error('Gagal mengambil data tujuan pembelajaran.');
            }

            dataTP = await response.json();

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
        selectCP.clear();

        document.getElementById('modalTitle').textContent =
            'Tambah Tujuan Pembelajaran';

        btnSimpan.textContent = 'Simpan';

        bukaModal();
    });

    // Edit
    window.editTP = function (id) {

        const item = dataTP.find(row => Number(row.id) === Number(id));

        if (!item) return;

        idEdit = id;

        document.getElementById('modalTitle').textContent =
            'Edit Tujuan Pembelajaran';

        selectCP.setValue(String(item.id_cp), true);

        document.getElementById('kode_tp').value =
            item.kode_tp ?? '';

        document.getElementById('deskripsi').value =
            item.deskripsi ?? '';

        document.getElementById('urutan').value =
            item.urutan ?? '';

        btnSimpan.textContent = 'Perbarui';

        bukaModal();
    };

    // Tutup Modal
    document.getElementById('btnTutup').addEventListener('click', tutupModal);
    document.getElementById('btnBatal').addEventListener('click', tutupModal);

    // Simpan / Update
    form.addEventListener('submit', async function (e) {

        e.preventDefault();

        const payload = {
            id_cp: selectCP.getValue(),
            kode_tp: document.getElementById('kode_tp').value.trim() || null,
            deskripsi: document.getElementById('deskripsi').value.trim(),
            urutan: document.getElementById('urutan').value || null
        };

        if (!payload.id_cp || !payload.deskripsi) {
            alert('Capaian Pembelajaran dan deskripsi wajib diisi.');
            return;
        }

        btnSimpan.disabled = true;
        btnSimpan.textContent = 'Menyimpan...';

        try {

            const response = await fetch(
                idEdit ? `${urlShow}/${idEdit}` : urlStore,
                {
                    method: idEdit ? 'PUT' : 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    },
                    body: JSON.stringify(payload)
                }
            );

            const result = await response.json();

            if (!response.ok) {

                if (response.status === 422 && result.errors) {
                    throw new Error(
                        Object.values(result.errors).flat().join('\n')
                    );
                }

                throw new Error(result.message ?? 'Gagal menyimpan data.');
            }

            alert(result.message);

            tutupModal();
            await loadData();

        } catch (error) {

            alert(error.message);
            console.error(error);

        } finally {

            btnSimpan.disabled = false;
            btnSimpan.textContent = idEdit ? 'Perbarui' : 'Simpan';

        }
    });

    // Hapus
    window.hapusTP = async function (id) {

        if (!confirm('Yakin ingin menghapus Tujuan Pembelajaran ini?')) {
            return;
        }

        try {

            const response = await fetch(`${urlShow}/${id}`, {
                method: 'DELETE',
                headers: {
                    Accept: 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                }
            });

            const result = await response.json();

            if (!response.ok) {
                throw new Error(result.message ?? 'Gagal menghapus data.');
            }

            alert(result.message);

            await loadData();

        } catch (error) {

            alert(error.message);
            console.error(error);

        }
    };

    // Filter
    btnMuat.addEventListener('click', loadData);

    btnReset.addEventListener('click', function () {
        selectFilterCP.clear();
        resetTable();
    });

    // Load awal
    loadData();

});
</script>

@endpush