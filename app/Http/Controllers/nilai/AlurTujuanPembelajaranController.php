<?php

namespace App\Http\Controllers\nilai;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\AlurTujuanPembelajaran;
use App\Models\MasterJadwal;


class AlurTujuanPembelajaranController extends Controller
{
    public function index(Request $request)
    {
        $data = AlurTujuanPembelajaran::with('tujuanPembelajaran')
            ->where('idjadwal', $request->idjadwal)
            ->orderBy('urutan')
            ->get();

        return response()->json($data);
    }

    public function halaman()
    {
        $jadwal = MasterJadwal::with(['mapel', 'kelas'])->where('id',4684)
            ->orderBy('id_tahun', 'desc')
            ->get();
            //'side' => 'master-guru'

            $side = 'alur-tujuan-pembelajaran';

        return view(
            'penilaian.alur-tujuan-pembelanjaran',
            compact('jadwal','side')
        );
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'idjadwal' => 'required|integer',
            'id_tp' => 'required|exists:tb_tujuan_pembelajaran,id',
            'urutan' => 'nullable|integer',
        ]);

        $data = AlurTujuanPembelajaran::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Alur Tujuan Pembelajaran berhasil ditambahkan.',
            'data' => $data,
        ]);
    }

    public function update(Request $request, $id)
    {
        $data = AlurTujuanPembelajaran::findOrFail($id);

        $validated = $request->validate([
            'urutan' => 'required|integer',
        ]);

        $data->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Urutan TP berhasil diperbarui.',
        ]);
    }

    public function destroy($id)
    {
        AlurTujuanPembelajaran::findOrFail($id)->delete();

        return response()->json([
            'success' => true,
            'message' => 'Alur TP berhasil dihapus.',
        ]);
    }
}
