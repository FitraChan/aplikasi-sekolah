<?php

namespace App\Http\Controllers\nilai;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Mapel;
use App\Models\CapaianPembelajaran;
use Illuminate\Support\Facades\DB;

class CapaianPembelajaranController extends Controller
{
    public function index(Request $request)
    {
        $data = CapaianPembelajaran::with('mapel')
            ->when($request->id_mapel, function ($query, $idMapel) {
                $query->where('id_mapel', $idMapel);
            })
            ->orderBy('id', 'desc')
            ->get();


        return response()->json($data);
    }

    public function halaman()
    {
        $mapel = Mapel::orderBy('nama_mapel')->where('id',69)->get();

        $side = 'capaian-pembelajaran';

        return view('penilaian.capaian-pembelajaran', compact('mapel','side'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_mapel' => 'required|integer',
            'fase' => 'required|string|max:10',
            'deskripsi' => 'required|string',
        ]);

        $data = CapaianPembelajaran::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Capaian Pembelajaran berhasil ditambahkan.',
            'data' => $data,
        ]);
    }

    public function show($id)
    {
        $data = CapaianPembelajaran::with('tujuanPembelajaran')
            ->findOrFail($id);

        return response()->json($data);
    }

    public function update(Request $request, $id)
    {
        $data = CapaianPembelajaran::findOrFail($id);

        $validated = $request->validate([
            'id_mapel' => 'required|integer',
            'fase' => 'required|string|max:10',
            'deskripsi' => 'required|string',
        ]);

        $data->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Capaian Pembelajaran berhasil diperbarui.',
        ]);
    }

    public function destroy($id)
    {
        $data = CapaianPembelajaran::findOrFail($id);
        $data->delete();

        return response()->json([
            'success' => true,
            'message' => 'Capaian Pembelajaran berhasil dihapus.',
        ]);
    }
}
