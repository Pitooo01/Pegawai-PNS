<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Golongan extends Model
{
    protected $table = 'golongan';
    protected $primaryKey = 'id_golongan';

    protected $fillable = [
        'nama_golongan',
        'keterangan',
    ];

    public function pegawai()
    {
        return $this->hasMany(Pegawai::class, 'id_golongan', 'id_golongan');
    }
}
