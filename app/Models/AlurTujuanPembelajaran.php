<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AlurTujuanPembelajaran extends Model
{
    protected $table = 'tb_alur_tujuan_pembelajaran';

    protected $primaryKey = 'id';

    protected $fillable = [
        'idjadwal',
        'id_tp',
        'urutan',
    ];

    public function jadwal()
    {
        return $this->belongsTo(
            MasterJadwal::class,
            'idjadwal'
        );
    }

    public function tujuanPembelajaran()
    {
        return $this->belongsTo(
            TujuanPembelajaran::class,
            'id_tp'
        );
    }
}