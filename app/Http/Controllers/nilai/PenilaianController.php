<?php

namespace App\Http\Controllers\nilai;

use App\Http\Controllers\Controller;
use App\Models\Penilaian;
use App\Models\MasterJadwal;
use App\Models\Siswa;
use App\Models\Konfig;
use App\Models\TahunAjaran;
use App\Models\Kelas;
use App\Models\Mapel;
use App\Models\Gtk;
use App\Models\JamPelajaran;
use App\Models\Jurusan;
use App\Models\PenjadwalanHari;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PenilaianController extends Controller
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
         $tahunSekarang = $this->tahun_ppdb;
        $jadwal = MasterJadwal::with(['kelas'])
            ->get();

        $tujuanPembelajaran = DB::table('tb_tujuan_pembelajaran')
            ->whereNull('deleted_at')
            ->orderBy('id')
            ->get();
            
        $side = 'penilaian';
        return view('penilaian.penilaian.index', 
        [
            'jadwal' => $jadwal,
            'tujuanPembelajaran' => $tujuanPembelajaran,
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
        // compact(
        //     'jadwal',
        //     'tujuanPembelajaran',
        //     'side'
        // )
        );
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
                    'nkelas'        => $item?->nkelas. ' ' .($item->kelas?->nama_kelas ?? ''),                    

                    'semester_berjalan' => $item->semester_berjalan,

                ];
            });

        return response()->json($data);
    }
}
