<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UnitKerja extends Model
{
    protected $table = 'unit_kerja';
    protected $primaryKey = 'id_unit_kerja';

    protected $fillable = [
        'nama_unit',
        'id_parent',
        'tempat_tugas',
    ];

    public function pegawai()
    {
        return $this->hasMany(Pegawai::class, 'id_unit_kerja', 'id_unit_kerja');
    }

    public function parent()
    {
        return $this->belongsTo(UnitKerja::class, 'id_parent', 'id_unit_kerja');
    }

    public function children()
    {
        return $this->hasMany(UnitKerja::class, 'id_parent', 'id_unit_kerja');
    }
}
