<?php

namespace App\Http\Controllers\nilai;

use App\Http\Controllers\Controller;
use App\Models\Penilaian;
use App\Models\NilaiSiswa;
use App\Models\Siswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class NilaiSiswaController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'id_penilaian' => 'required|exists:tb_penilaian,id',
        ]);

        $penilaian = Penilaian::with('jadwal')
            ->findOrFail($request->id_penilaian);

        $jadwal = $penilaian->jadwal;

        $siswa = Siswa::where('id_kelas', $jadwal->id_kelas)
            ->where('id_thn_ajaran', $jadwal->angkatan)
            ->get();

        $nilaiTersimpan = NilaiSiswa::where(
            'id_penilaian',
            $penilaian->id
        )->get()->keyBy('nipd');

        $data = $siswa->map(function ($item) use ($nilaiTersimpan) {

            $nilai = $nilaiTersimpan->get($item->nipd);

            return [
                'id' => $nilai?->id,
                'nipd' => $item->nipd,
                'siswa' => $item,
                'nilai' => $nilai?->nilai,
                'catatan' => $nilai?->catatan,
                'status' => $nilai?->status ?? 'belum_dinilai',
            ];
        });

        return response()->json($data);
    }
    public function halaman()
    {
        $penilaian = Penilaian::with([
            'jadwal.mapel',
            'jadwal.kelas',
        ])
            ->orderByDesc('tanggal')
            ->get();

        return view('penilaian.nilai-siswa', [
            'penilaian' => $penilaian,
            'side' => 'nilai-siswa',
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_penilaian' => 'required|exists:tb_penilaian,id',

            'nilai' => 'required|array',
            'nilai.*.nipd' => 'required|string',
            'nilai.*.nilai' => 'nullable|numeric|min:0',
            'nilai.*.catatan' => 'nullable|string',
            'nilai.*.status' => 'required|in:belum_dinilai,dinilai,tidak_hadir',
        ]);

        $penilaian = Penilaian::findOrFail(
            $validated['id_penilaian']
        );

        foreach ($validated['nilai'] as $item) {
            if (
                $item['nilai'] !== null &&
                $item['nilai'] > $penilaian->nilai_maksimal
            ) {
                return response()->json([
                    'success' => false,
                    'message' => 'Nilai tidak boleh melebihi nilai maksimal.',
                    'nipd' => $item['nipd'],
                ], 422);
            }
        }

        DB::transaction(function () use ($validated) {

            foreach ($validated['nilai'] as $item) {

                NilaiSiswa::updateOrCreate(
                    [
                        'id_penilaian' => $validated['id_penilaian'],
                        'nipd' => $item['nipd'],
                    ],
                    [
                        'nilai' => $item['nilai'] ?? null,
                        'catatan' => $item['catatan'] ?? null,
                        'status' => $item['status'],
                    ]
                );
            }
        });

        return response()->json([
            'success' => true,
            'message' => 'Nilai siswa berhasil disimpan.',
        ]);
    }

    public function destroy($id)
    {
        NilaiSiswa::findOrFail($id)->delete();

        return response()->json([
            'success' => true,
            'message' => 'Nilai berhasil dihapus.',
        ]);
    }
}
