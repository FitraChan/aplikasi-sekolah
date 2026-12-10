<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PenilaianTp extends Model
{
    protected $table = 'tb_penilaian_tp';

    protected $primaryKey = 'id';

    protected $fillable = [
        'id_penilaian',
        'id_tp',
    ];

    public function penilaian()
    {
        return $this->belongsTo(
            Penilaian::class,
            'id_penilaian'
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