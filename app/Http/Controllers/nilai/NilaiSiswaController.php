<?php

namespace App\Http\Controllers\nilai;

use App\Http\Controllers\Controller;
use App\Models\Penilaian;
use App\Models\NilaiSiswa;
use App\Models\Siswa;
use App\Models\Konfig;
use App\Models\TahunAjaran;
use App\Models\Kelas;
use App\Models\Mapel;
use App\Models\Gtk;
use App\Models\JamPelajaran;
use App\Models\Jurusan;
use App\Models\PenjadwalanHari;
use App\Models\MasterJadwal;


use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class NilaiSiswaController extends Controller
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
                           
        $tahunSekarang = $this->tahun_ppdb;
        $penilaian = Penilaian::with([
            'jadwal.mapel',
            'jadwal.kelas',
        ])
            ->orderByDesc('tanggal')
            ->get();

        return view('penilaian.nilai-siswa.index', [
            'penilaian' => $penilaian,
            'side' => 'nilai-siswa',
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
                    'semester_berjalan' => $item->semester_berjalan,

                ];
            });

        return response()->json($data);
    }
}
