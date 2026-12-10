<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NilaiSiswa extends Model
{
    protected $table = 'tb_nilai_siswa';

    protected $primaryKey = 'id';

    protected $fillable = [
        'id_penilaian',
        'nipd',
        'nilai',
        'catatan',
        'status',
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
}