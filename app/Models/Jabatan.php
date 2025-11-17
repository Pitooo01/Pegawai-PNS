<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Jabatan extends Model
{
    protected $table = 'jabatan';
    protected $primaryKey = 'id_jabatan';

    protected $fillable = [
        'nama_jabatan',
        'id_eselon',
    ];

    public function pegawais()
    {
        return $this->hasMany(Pegawai::class, 'id_jabatan', 'id_jabatan');
    }

    public function eselon()
    {
        return $this->belongsTo(Eselon::class, 'id_eselon', 'id_eselon');
    }
}
