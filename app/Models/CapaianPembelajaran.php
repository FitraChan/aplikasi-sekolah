<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CapaianPembelajaran extends Model
{
    protected $table = 'tb_capaian_pembelajaran';

    protected $primaryKey = 'id';

    protected $fillable = [
        'id_mapel',
        'fase',
        'deskripsi',
    ];

    public function mapel()
    {
        return $this->belongsTo(Mapel::class, 'id_mapel');
    }

    public function tujuanPembelajaran()
    {
        return $this->hasMany(TujuanPembelajaran::class, 'id_cp');
    }
}