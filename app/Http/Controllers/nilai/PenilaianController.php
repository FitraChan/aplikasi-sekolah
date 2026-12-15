<?php

namespace App\Http\Controllers\nilai;

use App\Http\Controllers\Controller;
use App\Models\Penilaian;
use App\Models\MasterJadwal;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PenilaianController extends Controller
{
    public function index(Request $request)
    {
        $data = Penilaian::with([
            'jadwal',
            'tujuanPembelajaran',
        ])
            ->when($request->idjadwal, function ($query, $idjadwal) {
                $query->where('idjadwal', $idjadwal);
            })
            ->orderBy('tanggal', 'desc')
            ->get();

        return response()->json($data);
    }

    public function halaman()
    {
        $jadwal = MasterJadwal::with(['kelas'])->where('id',4684)
            ->get();

        $tujuanPembelajaran = DB::table('tb_tujuan_pembelajaran')
            ->whereNull('deleted_at')
            ->orderBy('id')
            ->get();
            
        $side = 'penilaian';
        return view('penilaian.penilaian', compact(
            'jadwal',
            'tujuanPembelajaran',
            'side'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'idjadwal' => 'required|integer',
            'idtransajar' => 'nullable|integer',
            'nama_penilaian' => 'required|string|max:150',
            'jenis_penilaian' => 'required|in:formatif,sumatif',
            'kategori' => 'required|in:tugas,kuis,praktik,ujian,proyek,lainnya',
            'tanggal' => 'nullable|date',
            'nilai_maksimal' => 'required|numeric|min:0',
            'keterangan' => 'nullable|string',

            'id_tp' => 'nullable|array',
            'id_tp.*' => 'exists:tb_tujuan_pembelajaran,id',
        ]);

        $data = DB::transaction(function () use ($validated) {

            $penilaian = Penilaian::create([
                'idjadwal' => $validated['idjadwal'],
                'idtransajar' => $validated['idtransajar'] ?? null,
                'nama_penilaian' => $validated['nama_penilaian'],
                'jenis_penilaian' => $validated['jenis_penilaian'],
                'kategori' => $validated['kategori'],
                'tanggal' => $validated['tanggal'] ?? null,
                'nilai_maksimal' => $validated['nilai_maksimal'],
                'keterangan' => $validated['keterangan'] ?? null,
            ]);

            if (!empty($validated['id_tp'])) {
                $penilaian->tujuanPembelajaran()->sync(
                    $validated['id_tp']
                );
            }

            return $penilaian;
        });

        return response()->json([
            'success' => true,
            'message' => 'Penilaian berhasil dibuat.',
            'data' => $data->load('tujuanPembelajaran'),
        ]);
    }

    public function show($id)
    {
        return response()->json(
            Penilaian::with([
                'jadwal',
                'tujuanPembelajaran',
                'nilaiSiswa.siswa',
            ])->findOrFail($id)
        );
    }

    public function update(Request $request, $id)
    {
        $penilaian = Penilaian::findOrFail($id);

        $validated = $request->validate([
            'nama_penilaian' => 'required|string|max:150',
            'jenis_penilaian' => 'required|in:formatif,sumatif',
            'kategori' => 'required|in:tugas,kuis,praktik,ujian,proyek,lainnya',
            'tanggal' => 'nullable|date',
            'nilai_maksimal' => 'required|numeric|min:0',
            'keterangan' => 'nullable|string',

            'id_tp' => 'nullable|array',
            'id_tp.*' => 'exists:tb_tujuan_pembelajaran,id',
        ]);

        DB::transaction(function () use ($penilaian, $validated) {

            $penilaian->update([
                'nama_penilaian' => $validated['nama_penilaian'],
                'jenis_penilaian' => $validated['jenis_penilaian'],
                'kategori' => $validated['kategori'],
                'tanggal' => $validated['tanggal'] ?? null,
                'nilai_maksimal' => $validated['nilai_maksimal'],
                'keterangan' => $validated['keterangan'] ?? null,
            ]);

            if (array_key_exists('id_tp', $validated)) {
                $penilaian->tujuanPembelajaran()->sync(
                    $validated['id_tp'] ?? []
                );
            }
        });

        return response()->json([
            'success' => true,
            'message' => 'Penilaian berhasil diperbarui.',
        ]);
    }

    public function destroy($id)
    {
        Penilaian::findOrFail($id)->delete();

        return response()->json([
            'success' => true,
            'message' => 'Penilaian berhasil dihapus.',
        ]);
    }
}
