<?php

namespace App\Http\Controllers\nilai;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Mapel;
use App\Models\CapaianPembelajaran;
use App\Models\Konfig;
use App\Models\TahunAjaran;
use App\Models\Kelas;
use App\Models\Gtk;
use App\Models\MasterJadwal;
use App\Models\JamPelajaran;
use App\Models\Jurusan;
use App\Models\PenjadwalanHari;

use Illuminate\Support\Facades\DB;

class CapaianPembelajaranController extends Controller
{
    var $tahun_ppdb, $smt, $tahun_ajaran_sekarang;

    public function __construct()
    {
        $konfig = Konfig::first();
        $this->tahun_ppdb = $konfig->id_thn_ppdb;
        $this->smt = $konfig->smt;
        $this->tahun_ajaran_sekarang = $konfig->id_tahun;
    }
    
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
        $tahunSekarang = $this->tahun_ppdb;

        $mapel = Mapel::orderBy('nama_mapel')->get();

        $side = 'capaian-pembelajaran';

        return view('penilaian.capaian-pembelajaran.index',
        [
            'side' => $side,

            'jam' => JamPelajaran::orderBy('id', 'desc')->get(),
                'jurusan' => Jurusan::orderBy('id', 'desc')->get(),
                'tahun' => TahunAjaran::whereBetween('id', [
                    $tahunSekarang - 3,
                    $tahunSekarang
                ])
                    ->orderBy('id', 'desc')
                    ->get(),
                'kelas' => Kelas::orderBy('nama_kelas')->get(),
                'mapel' => Mapel::orderBy('nama_mapel')->get(),
                'guru'  => Gtk::orderBy('nama_gtk')->get(),

                'mapel_2' => PenjadwalanHari::with([
                    'jam',
                    'jadwal.tahun',
                    'jadwal.kelas',
                    'jadwal.mapel',
                    'jadwal.guru'
                ])->select([
                    'tb_penjadwalan_hari.id as id',
                    'tb_penjadwalan_hari.idpenjadwalan as idpenjadwalan',
                    'tb_penjadwalan_hari.id_hari',
                    'tb_penjadwalan_hari.id_jam',
                ])->leftJoin('tb_master_jadwal', 'tb_master_jadwal.id', '=', 'tb_penjadwalan_hari.idpenjadwalan')
                    ->whereBetween('tb_master_jadwal.id_tahun', [
                        $tahunSekarang - 3,
                        $tahunSekarang - 1
                    ])->get(),

        ]
        );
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

    public function data(Request $request)
    {

        $tahunSekarang = $this->tahun_ppdb;
        $query = MasterJadwal::with([
            'tahun',
            'kelas',
            'mapel',
            'guru'
        ])
            ->whereBetween('id_tahun', [
                $tahunSekarang - 3,
                $tahunSekarang - 1
            ]);

        if ($request->id_tahun) {
            $query->where('id_tahun', $request->id_tahun);
        }


        if ($request->angkatan) {
            $query->where('angkatan', $request->angkatan);
        }


        if ($request->id_kelas) {
            $query->where('id_kelas', $request->id_kelas);
        }


        if ($request->filled('smt')) {
            $query->where('semester', $request->smt);
        }

        if ($request->id_jurusan) {
            $query->whereHas('kelas', function ($q) use ($request) {
                $q->where('id_jurusan', $request->id_jurusan);
            });
        }

        if ($request->filled('mapel')) {
            $query->whereHas('mapel', function ($q) use ($request) {
                $q->where('nama_mapel', 'like', '%' . $request->mapel . '%');
            });
        }

        $data = $query
            ->orderBy('id', 'desc')
            ->get()
            ->map(function ($item) {

                return [
                    'id'            => $item->id,
                    'id_tahun'      => $item->id_tahun,
                    'semester'      => $item->semester,
                    'id_kelas'      => $item->id_kelas,
                    'id_mapel'      => $item->id_mapel,
                    'id_gtk'        => $item->id_gtk,
                    'jml_jam'       => $item->jml_jam,
                    'angkatan'      => $item->angkatan,
                    'tahun_ajaran'  => $item->tahun->thn_ajaran ?? '',
                    'nama_kelas'    => $item->kelas->nama_kelas ?? '',
                    'nama_mapel'    => $item->mapel->nama_mapel ?? '',
                    'nama_gtk'      => $item->guru->nama_gtk ?? '',
                    'nkelas'        => $item?->nkelas ?? '',

                ];
            });

        return response()->json($data);
    }
}
