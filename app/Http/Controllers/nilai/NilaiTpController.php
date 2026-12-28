<?php

namespace App\Http\Controllers\nilai;

use App\Http\Controllers\Controller;

use App\Models\NilaiTp;
use App\Models\Penilaian;
use App\Models\Siswa;
use App\Models\NilaiSiswa;

use Illuminate\Support\Facades\DB;
use App\Models\TujuanPembelajaran;


use Illuminate\Http\Request;

class NilaiTpController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'id_penilaian' => 'required|exists:tb_penilaian,id',
        ]);

        $penilaian = Penilaian::with('jadwal')
            ->findOrFail($request->id_penilaian);

        $jadwal = $penilaian->jadwal;

        if (!$jadwal) {
            return response()->json([
                'message' => 'Jadwal tidak ditemukan.'
            ], 404);
        }

        // Ambil seluruh TP berdasarkan mata pelajaran   
        $tps = $penilaian->tujuanPembelajaran;

        // Ambil seluruh siswa berdasarkan kelas dan angkatan
        $siswa = Siswa::where('id_kelas', $jadwal->id_kelas)
            ->where('id_thn_ajaran', $jadwal->angkatan)
           ->orderBy('nipd', 'asc')
            ->get();

        // Ambil nilai TP yang sudah tersimpan
        $nilaiTersimpan = NilaiTp::where(
            'id_penilaian',
            $penilaian->id
        )->get();

        $nilaiGrouped = $nilaiTersimpan->groupBy('nipd');

        $dataSiswa = $siswa->map(function ($item) use ($nilaiGrouped) {

            $nilaiSiswa = $nilaiGrouped->get($item->nipd, collect());

            $nilaiTP = [];

            foreach ($nilaiSiswa as $nilai) {

                $nilaiTP[$nilai->id_tp] = [
                    'id' => $nilai->id,
                    'nilai' => $nilai->nilai,
                    'catatan' => $nilai->catatan,
                ];
            }

            return [
                'nipd' => $item->nipd,
                'nama' => $item->nama_lengkap,
                'nilai_tp' => $nilaiTP,
            ];
        });

        return response()->json([
            'tps' => $tps,
            'siswa' => $dataSiswa,
        ]);
    }

    public function halaman()
    {
        $penilaian = Penilaian::with([
            'jadwal.mapel',
            'jadwal.kelas',
            'jadwal.nilaiAkhirMapel',
        ])->orderByDesc('id')->get();

        $tujuanPembelajaran = TujuanPembelajaran::orderBy('urutan')
            ->get();

        return view('penilaian.nilai-tp', [
            'penilaian' => $penilaian,
            'tujuanPembelajaran' => $tujuanPembelajaran,
            'side' => 'nilai-tp',
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_penilaian' => 'required|exists:tb_penilaian,id',
            'nipd' => 'required|string',
            'id_tp' => 'required|exists:tb_tujuan_pembelajaran,id',
            'nilai' => 'nullable|numeric|min:0',
            'catatan' => 'nullable|string',
        ]);

        $data = NilaiTp::updateOrCreate(
            [
                'id_penilaian' => $validated['id_penilaian'],
                'nipd' => $validated['nipd'],
                'id_tp' => $validated['id_tp'],
            ],
            [
                'nilai' => $validated['nilai'] ?? null,
                'catatan' => $validated['catatan'] ?? null,
            ]
        );

        return response()->json([
            'success' => true,
            'message' => 'Nilai TP berhasil disimpan.',
            'data' => $data,
        ]);
    }

    public function destroy($id)
    {
        NilaiTp::findOrFail($id)->delete();

        return response()->json([
            'success' => true,
            'message' => 'Nilai TP berhasil dihapus.',
        ]);
    }


    public function simpan(Request $request)
    {
        $validated = $request->validate([
            'id_penilaian' => 'required|exists:tb_penilaian,id',
            'rows' => 'required|array|min:1',
            'rows.*.nipd' => 'required',
            'rows.*.id_tp' => 'required|exists:tb_tujuan_pembelajaran,id',
            'rows.*.nilai' => 'nullable|numeric|min:0|max:100',
        ]);

        $penilaian = Penilaian::with('jadwal')
            ->findOrFail($validated['id_penilaian']);

        $jadwal = $penilaian->jadwal;

        if (!$jadwal) {
            return response()->json([
                'message' => 'Jadwal penilaian tidak ditemukan.'
            ], 404);
        }

        // Hanya proses input yang memiliki nilai.
        $rows = collect($validated['rows'])
            ->filter(function ($row) {
                return $row['nilai'] !== null && $row['nilai'] !== '';
            });

        if ($rows->isEmpty()) {
            return response()->json([
                'message' => 'Belum ada nilai yang diisi.'
            ], 422);
        }

        // Validasi siswa berdasarkan kelas dan angkatan.
        $nipdValid = Siswa::where('id_kelas', $jadwal->id_kelas)
            ->where('id_thn_ajaran', $jadwal->angkatan)
            ->whereIn('nipd', $rows->pluck('nipd')->unique())
            ->pluck('nipd')
            ->all();

        $nipdTidakValid = $rows->pluck('nipd')
            ->unique()
            ->diff($nipdValid);

        if ($nipdTidakValid->isNotEmpty()) {
            return response()->json([
                'message' => 'Terdapat siswa yang tidak sesuai dengan kelas penilaian.',
                'nipd' => $nipdTidakValid->values(),
            ], 422);
        }

        try {

            DB::transaction(function () use ($rows, $penilaian) {

                // Simpan nilai setiap TP.
                foreach ($rows as $row) {

                    NilaiTp::updateOrCreate(
                        [
                            'id_penilaian' => $penilaian->id,
                            'nipd' => $row['nipd'],
                            'id_tp' => $row['id_tp'],
                        ],
                        [
                            'nilai' => $row['nilai'],
                        ]
                    );
                }

                // Ambil daftar siswa yang nilainya diproses.
                $daftarNipd = $rows->pluck('nipd')->unique();

                foreach ($daftarNipd as $nipd) {

                    // Ambil seluruh nilai TP siswa pada kegiatan ini.
                    $nilaiTP = NilaiTp::where('id_penilaian', $penilaian->id)
                        ->where('nipd', $nipd)
                        ->whereNotNull('nilai')
                        ->pluck('nilai');

                    if ($nilaiTP->isEmpty()) {
                        continue;
                    }

                    // Hitung rata-rata nilai TP.
                    $nilaiRataRata = round($nilaiTP->avg(), 2);

                    // Simpan atau perbarui nilai kegiatan penilaian.
                    NilaiSiswa::updateOrCreate(
                        [
                            'id_penilaian' => $penilaian->id,
                            'nipd' => $nipd,
                        ],
                        [
                            'nilai' => $nilaiRataRata,
                        ]
                    );
                }
            });

            return response()->json([
                'success' => true,
                'message' => 'Nilai TP dan nilai kegiatan berhasil disimpan.',
                'total' => $rows->count(),
            ]);
        } catch (\Throwable $e) {

            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat menyimpan nilai.',
                'error' => $e->getMessage(),
                'line' => $e->getLine(),
                'file' => basename($e->getFile()),
            ], 500);
        }
    }
}
