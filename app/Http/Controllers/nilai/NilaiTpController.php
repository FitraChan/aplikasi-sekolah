<?php

namespace App\Http\Controllers\nilai;

use App\Http\Controllers\Controller;

use App\Models\NilaiTp;
use App\Models\Penilaian;
use App\Models\TujuanPembelajaran;


use Illuminate\Http\Request;

class NilaiTpController extends Controller
{
    public function index(Request $request)
    {
        $data = NilaiTp::with([
            'siswa',
            'tujuanPembelajaran',
        ])
            ->where('id_penilaian', $request->id_penilaian)
            ->get();

        return response()->json($data);
    }

    public function halaman()
    {
        $penilaian = Penilaian::with([
            'jadwal.mapel',
            'jadwal.kelas',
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
}