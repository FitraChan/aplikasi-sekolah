<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NilaiTp extends Model
{
    protected $table = 'tb_nilai_tp';

    protected $primaryKey = 'id';

    protected $fillable = [
        'id_penilaian',
        'nipd',
        'id_tp',
        'nilai',
        'catatan',
    ];

    protected $casts = [
        'nilai' => 'decimal:2',
    ];

    public function penilaian()
    {
        return $this->belongsTo(
            Penilaian::class,
            'id_penilaian'
        );
    }

    public function siswa()
    {
        return $this->belongsTo(
            Siswa::class,
            'nipd',
            'nipd'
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