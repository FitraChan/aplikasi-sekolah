<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DetTahun;
use App\Models\Konfig;
use App\Models\TahunAjaran;
use Illuminate\Support\Facades\DB;

class Home extends Controller
{
    var $tahun_ppdb, $smt;
  
    public function __construct()
    {
        $konfig = Konfig::first();
        $this->tahun_ppdb = $konfig->id_thn_ppdb;
        $this->smt = $konfig->smt;

        
    }

  public function index()
  {
    //SELECT  id_thn_ajaran,id_jurusan,nama_jurusan, target, thn_ajaran,
   $data = DetTahun::query()
    ->with([
        'tahunAjaran:id,thn_ajaran',
        'jurusan:id,nama_jurusan',
    ])
    ->withCount([

        // Belum bayar pendaftaran
        'calonSiswa as jml_daftar' => function ($query) {
            $query
                ->whereColumn(
                    'tb_tmp_siswa.id_jurusan',
                    'tb_det_tahun.id_jurusan'
                )
                ->whereColumn(
                    'tb_tmp_siswa.id_thn_ajaran',
                    'tb_det_tahun.id_thn_ajaran'
                )
                ->where('tb_tmp_siswa.status_daftar', -1);
        },

        // Sudah bayar pendaftaran
        'calonSiswa as jml_bayar' => function ($query) {
            $query
                ->whereColumn(
                    'tb_tmp_siswa.id_jurusan',
                    'tb_det_tahun.id_jurusan'
                )
                ->whereColumn(
                    'tb_tmp_siswa.id_thn_ajaran',
                    'tb_det_tahun.id_thn_ajaran'
                )
                ->where('tb_tmp_siswa.status_daftar', 0);
        },

        // Daftar ulang
        'calonSiswa as jml_regis' => function ($query) {
            $query
                ->whereColumn(
                    'tb_tmp_siswa.id_jurusan',
                    'tb_det_tahun.id_jurusan'
                )
                ->whereColumn(
                    'tb_tmp_siswa.id_thn_ajaran',
                    'tb_det_tahun.id_thn_ajaran'
                )
                ->whereIn('tb_tmp_siswa.status_daftar', [4]);
        },

        // Batal
        'calonSiswa as jml_batal' => function ($query) {
            $query
                ->whereColumn(
                    'tb_tmp_siswa.id_jurusan',
                    'tb_det_tahun.id_jurusan'
                )
                ->whereColumn(
                    'tb_tmp_siswa.id_thn_ajaran',
                    'tb_det_tahun.id_thn_ajaran'
                )
                ->where('tb_tmp_siswa.status_daftar', 2);
        },

        // Siswa
        'calonSiswa as jml_siswa' => function ($query) {
            $query
                ->whereColumn(
                    'tb_tmp_siswa.id_jurusan',
                    'tb_det_tahun.id_jurusan'
                )
                ->whereColumn(
                    'tb_tmp_siswa.id_thn_ajaran',
                    'tb_det_tahun.id_thn_ajaran'
                )
                ->where('tb_tmp_siswa.status_daftar', 1);
        },

    ])
    ->where(
        'id_thn_ajaran',
        konfig()['id_thn_ppdb']
    )
    ->get()
    ->groupBy('id_jurusan')
    ->map(function ($items) {

        $first = $items->first();

        return [
            'id_thn_ajaran' => $first->id_thn_ajaran,
            'id_jurusan'    => $first->id_jurusan,
            'thn_ajaran'    => $first->tahunAjaran?->thn_ajaran,
            'nama_jurusan'  => $first->jurusan?->nama_jurusan,

            'target' => $items->sum('target'),

            'jml_daftar' => $items->sum('jml_daftar'),

            'jml_bayar' => $items->sum('jml_bayar'),

            'jml_regis' => $items->sum('jml_regis'),

            'jml_batal' => $items->sum('jml_batal'),

            'jml_siswa' => $items->sum('jml_siswa'),
        ];
    })
    ->values();



    $bayarSiswa = DB::table('tb_bayar as b')
    ->join('tb_det_bayar as d', 'b.id', '=', 'd.id_bayar')
    ->leftJoin('tb_siswa as s', 's.nipd', '=', 'b.id_siswa')
    ->leftJoin('tb_thn_ajaran as t', 't.id', '=', 's.id_thn_ajaran')
    ->selectRaw('
        s.id_thn_ajaran,
        MAX(t.thn_ajaran) AS thn_ajaran,

        SUM(d.kwajiban_bayar) AS SUMK2,
        SUM(d.potongan) AS SUMP,

        SUM(
            CASE
                WHEN b.sts_trans = 2
                THEN d.jml_bayar
                ELSE 0
            END
        ) AS total_bayar       
    ')
    ->whereNull('b.deleted_at')
    ->whereNull('d.deleted_at')
    ->where('s.is_aktif', 1)
    ->groupBy('s.id_thn_ajaran')
    ->orderByDesc('s.id_thn_ajaran')
    ->limit(3)
    ->get();


    $bayarRegistrasi = DB::table('tb_bayar_regis as b')
    ->leftJoin(
        'tb_det_bayar_regis as d',
        'b.id',
        '=',
        'd.id_bayar'
    )
    ->leftJoin(
        'tb_tmp_siswa as s',
        'b.id_calon_siswa',
        '=',
        's.no_daftar'
    )
    ->leftJoin(
        'tb_thn_ajaran as t',
        't.id',
        '=',
        's.id_thn_ajaran'
    )
    ->selectRaw('
        s.id_thn_ajaran,
        MAX(t.thn_ajaran) AS thn_ajaran,

        SUM(d.kwajiban_bayar) AS SUMK2,
        SUM(d.potongan) AS SUMP,

        SUM(
            CASE
                WHEN b.sts_trans = 2
                THEN d.jml_bayar
                ELSE 0
            END
        ) AS total_bayar,

        COUNT(DISTINCT CASE
            WHEN d.kwajiban_bayar >
                (d.potongan +
                    CASE
                        WHEN b.sts_trans = 2 THEN d.jml_bayar
                        ELSE 0
                    END
                )
            THEN b.id_calon_siswa
        END) AS jml_belum_bayar
    ')
    ->whereNull('b.deleted_at')
    ->whereNull('d.deleted_at')
    ->where(function ($query) {
            $query->where('b.status_migrasi', 0)
                ->orWhereNull('b.status_migrasi');
        })
    ->groupBy('s.id_thn_ajaran')
    ->orderByDesc('s.id_thn_ajaran')
    ->limit(3)
    ->get();
      
 

      $thn = $this->tahun_ppdb;

// Detail daftar


//  Belum Bayar Pendaftaran
$jdaftar = DB::table('tb_tmp_siswa')
    ->selectRaw('COUNT(id) AS jumlah')
    ->where('id_thn_ajaran', $thn)  
    ->where('status_daftar', -1)
    ->first();



// sudah bayar pendaftaran
$daftar = DB::table('tb_tmp_siswa')
    ->selectRaw('COUNT(id) AS jumlah')
    ->where('id_thn_ajaran', $thn)   
    ->where('status_daftar', 0)
    ->first();

// Jumlah  Daftar Ulang
$jregis = DB::table('tb_tmp_siswa')
    ->selectRaw('COUNT(id) AS jumlah')
    ->where('id_thn_ajaran', $thn)
    ->whereIn('status_daftar', [4])
    ->first();

    $jsis = DB::table('tb_tmp_siswa')
    ->selectRaw('COUNT(id) AS jumlah')
    ->where('id_thn_ajaran', $thn)
    ->where('status_daftar', 1)
    ->first();

    $thn = TahunAjaran::where('id',$this->tahun_ppdb)->first();


    return view('dashboard', [
      'data' => $data,
     // 'hasil' => $hasil,

     'bayarSiswa' => $bayarSiswa,
     'bayarRegistrasi' => $bayarRegistrasi,
      'jdaftar' => $jdaftar,
      'daftar' => $daftar,
      'siswa' => $jsis,
      'jregis' => $jregis,
      'thn_ajaran' => $thn->thn_ajaran,
    ])->with(['drop_down' => null, 'side' => 'admin']);;

    // return response()->json($data);

  }

    public function baca()
    {
        DB::table('tb_pesan')
            ->where('status', 0)
            // Tambahkan filter penerima di sini
            ->update([
                'status' => 1
            ]);

        return response()->json([
            'success' => true,
            'message' => 'Notifikasi berhasil dibaca.'
        ]);
    }
}
