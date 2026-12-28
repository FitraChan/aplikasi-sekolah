<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Penilaian extends Model
{
    protected $table = 'tb_penilaian';

    protected $primaryKey = 'id';

    protected $fillable = [
        'idjadwal',
        'idtransajar',
        'nama_penilaian',
        'jenis_penilaian',
        'kategori',
        'tanggal',
        'nilai_maksimal',
        'keterangan',
    ];

    protected $casts = [
        'tanggal' => 'date',
        'nilai_maksimal' => 'decimal:2',
    ];

    public function jadwal()
    {
        return $this->belongsTo(
            MasterJadwal::class,
            'idjadwal'
        );
    }

    public function transAjar()
    {
        return $this->belongsTo(
            TransAjar::class,
            'idtransajar',
            'id'
        );
    }

    public function tujuanPembelajaran()
    {
        return $this->belongsToMany(
            TujuanPembelajaran::class,
            'tb_penilaian_tp',
            'id_penilaian',
            'id_tp'
        );
    }

    public function nilaiSiswa()
    {
        return $this->hasMany(
            NilaiSiswa::class,
            'id_penilaian'
        );
    }

    public function nilaiTp()
    {
        return $this->hasMany(
            NilaiTp::class,
            'id_penilaian'
        );
    }

    public function penilaianTp()
    {
        return $this->hasMany(
            PenilaianTp::class,
            'id_penilaian'
        );
    }
}