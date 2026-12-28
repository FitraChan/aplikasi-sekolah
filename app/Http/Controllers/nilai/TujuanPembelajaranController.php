<?php

namespace App\Http\Controllers\nilai;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\TujuanPembelajaran;
use App\Models\CapaianPembelajaran;
use App\Models\AlurTujuanPembelajaran;



class TujuanPembelajaranController extends Controller
{
    public function index(Request $request)
    {
        // $data = TujuanPembelajaran::with('capaianPembelajaran')

        //     ->when($request->id_cp, function ($query, $idCp) {
        //         $query->where('id_cp', $idCp);
        //     })
        //     ->orderBy('urutan')
        //     ->get();

         $data = AlurTujuanPembelajaran::with('tujuanPembelajaran')
            ->where('idjadwal', $request->idjadwal)
            ->orderBy('urutan')
            ->get();

        return response()->json($data);
    }

    public function halaman()
    {
        $capaianPembelajaran = CapaianPembelajaran::orderBy('id')->get();

        $side = 'tujuan-pembelajaran';

        return view('penilaian.tujuan-pembelajaran', compact(
            'capaianPembelajaran',
            'side'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_cp' => 'required|exists:tb_capaian_pembelajaran,id',
            'kode_tp' => 'nullable|string|max:20',
            'deskripsi' => 'required|string',
            'urutan' => 'nullable|integer',
        ]);

        $data = TujuanPembelajaran::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Tujuan Pembelajaran berhasil ditambahkan.',
            'data' => $data,
        ]);
    }

    public function show($id)
    {
        return response()->json(
            TujuanPembelajaran::with('capaianPembelajaran')
                ->findOrFail($id)
        );
    }

    public function update(Request $request, $id)
    {
        $data = TujuanPembelajaran::findOrFail($id);

        $validated = $request->validate([
            'id_cp' => 'required|exists:tb_capaian_pembelajaran,id',
            'kode_tp' => 'nullable|string|max:20',
            'deskripsi' => 'required|string',
            'urutan' => 'nullable|integer',
        ]);

        $data->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Tujuan Pembelajaran berhasil diperbarui.',
        ]);
    }

    public function destroy($id)
    {
        TujuanPembelajaran::findOrFail($id)->delete();

        return response()->json([
            'success' => true,
            'message' => 'Tujuan Pembelajaran berhasil dihapus.',
        ]);
    }
}
