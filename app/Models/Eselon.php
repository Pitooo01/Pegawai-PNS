<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Eselon extends Model
{
    protected $table = 'eselon';
    protected $primaryKey = 'id_eselon';

    protected $fillable = [
        'nama_eselon',
        'keterangan',
    ];

    public function pegawai()
    {
        return $this->hasMany(Pegawai::class, 'id_eselon', 'id_eselon');
    }

    public function jabatan()
    {
        return $this->hasMany(Jabatan::class, 'id_eselon', 'id_eselon');
    }
}
