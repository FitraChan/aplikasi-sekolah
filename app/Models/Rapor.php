<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Rapor extends Model
{
    protected $table = 'tb_rapor';

    protected $primaryKey = 'id';

    protected $fillable = [
        'nipd',
        'id_thn_ajaran',
        'semester',
        'tanggal_terbit',
        'status',
    ];

    protected $casts = [
        'tanggal_terbit' => 'date',
    ];

    public function siswa()
    {
        return $this->belongsTo(
            Siswa::class,
            'nipd',
            'nipd'
        );
    }
}