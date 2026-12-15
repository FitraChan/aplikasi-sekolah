<?php

namespace App\Http\Controllers\nilai;

use App\Http\Controllers\Controller;

use App\Models\Rapor;
use Illuminate\Http\Request;

class RaporController extends Controller
{
    public function index(Request $request)
    {
        $data = Rapor::with('siswa')
            ->when($request->nipd, function ($query, $nipd) {
                $query->where('nipd', $nipd);
            })
            ->when($request->id_thn_ajaran, function ($query, $tahun) {
                $query->where('id_thn_ajaran', $tahun);
            })
            ->when($request->semester, function ($query, $semester) {
                $query->where('semester', $semester);
            })
            ->get();

        return response()->json($data);
    }

    public function halaman()
    {
        $side = 'rapor';
        return view('penilaian.rapor',compact(
            
            'side'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nipd' => 'required|string',
            'id_thn_ajaran' => 'required|integer',
            'semester' => 'required|integer|between:1,2',
            'tanggal_terbit' => 'nullable|date',
            'status' => 'required|in:draft,final,diterbitkan',
        ]);

        $data = Rapor::updateOrCreate(
            [
                'nipd' => $validated['nipd'],
                'id_thn_ajaran' => $validated['id_thn_ajaran'],
                'semester' => $validated['semester'],
            ],
            $validated
        );

        return response()->json([
            'success' => true,
            'message' => 'Data rapor berhasil disimpan.',
            'data' => $data,
        ]);
    }
}