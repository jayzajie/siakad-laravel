<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MataPelajaran extends Model
{
    protected $table = 'mata_pelajaran';
    
    protected $fillable = [
        'kode',
        'nama',
        'kkm',
        'kategori',
    ];

    public function guru()
    {
        return $this->hasMany(Guru::class);
    }

    public function jadwal()
    {
        return $this->hasMany(Jadwal::class);
    }

    public function nilai()
    {
        return $this->hasMany(Nilai::class);
    }

    public function materi()
    {
        return $this->hasMany(Materi::class);
    }
}
