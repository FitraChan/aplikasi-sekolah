<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NilaiAkhirMapel extends Model
{
    protected $table = 'tb_nilai_akhir_mapel';

    protected $primaryKey = 'id';

    protected $fillable = [
        'nipd',
        'idjadwal',
        'id_mapel',
        'id_thn_ajaran',
        'semester',
        'nilai_akhir',
        'deskripsi',
        'status',
    ];

    protected $casts = [
        'nilai_akhir' => 'decimal:2',
    ];

    public function siswa()
    {
        return $this->belongsTo(
            Siswa::class,
            'nipd',
            'nipd'
        );
    }

    public function jadwal()
    {
        return $this->belongsTo(
            MasterJadwal::class,
            'idjadwal'
        );
    }

    public function mapel()
    {
        return $this->belongsTo(
            Mapel::class,
            'id_mapel'
        );
    }
}