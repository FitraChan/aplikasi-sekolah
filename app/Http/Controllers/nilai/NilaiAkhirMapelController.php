<?php

namespace App\Http\Controllers\nilai;

use App\Http\Controllers\Controller;
use App\Models\NilaiAkhirMapel;
use App\Models\MasterJadwal;

use Illuminate\Http\Request;

class NilaiAkhirMapelController extends Controller
{
    public function index(Request $request)
    {
        $data = NilaiAkhirMapel::with([
            'siswa',
            'mapel',
            'jadwal',
        ])
            ->when($request->nipd, function ($query, $nipd) {
                $query->where('nipd', $nipd);
            })
            ->when($request->idjadwal, function ($query, $idjadwal) {
                $query->where('idjadwal', $idjadwal);
            })
            ->when($request->semester, function ($query, $semester) {
                $query->where('semester', $semester);
            })
            ->get();

        return response()->json($data);
    }

    public function halaman()
    {
        $jadwal = MasterJadwal::with(['mapel', 'kelas'])->where('id',4684)
            ->orderBy('id_tahun', 'desc')
            ->get();

        return view('penilaian.nilai-akhir-mapel', [
            'jadwal' => $jadwal,
            'side' => 'nilai-akhir-mapel',
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nipd' => 'required|string',
            'idjadwal' => 'required|integer',
            'id_mapel' => 'required|integer',
            'id_thn_ajaran' => 'required|integer',
            'semester' => 'required|integer|between:1,2',
            'nilai_akhir' => 'nullable|numeric|min:0|max:100',
            'deskripsi' => 'nullable|string',
            'status' => 'required|in:draft,final',
        ]);

        $data = NilaiAkhirMapel::updateOrCreate(
            [
                'nipd' => $validated['nipd'],
                'idjadwal' => $validated['idjadwal'],
                'semester' => $validated['semester'],
            ],
            $validated
        );

        return response()->json([
            'success' => true,
            'message' => 'Nilai akhir berhasil disimpan.',
            'data' => $data,
        ]);
    }
}