<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TujuanPembelajaran extends Model
{
    protected $table = 'tb_tujuan_pembelajaran';

    protected $primaryKey = 'id';

    protected $fillable = [
        'id_cp',
        'kode_tp',
        'deskripsi',
        'urutan',
    ];

    public function capaianPembelajaran()
    {
        return $this->belongsTo(
            CapaianPembelajaran::class,
            'id_cp'
        );
    }

    public function alurTujuanPembelajaran()
    {
        return $this->hasMany(
            AlurTujuanPembelajaran::class,
            'id_tp'
        );
    }

    public function penilaian()
    {
        return $this->belongsToMany(
            Penilaian::class,
            'tb_penilaian_tp',
            'id_tp',
            'id_penilaian'
        );
    }
}