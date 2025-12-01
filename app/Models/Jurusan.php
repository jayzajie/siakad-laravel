<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Jurusan extends Model
{
    protected $table = 'jurusan';
    
    protected $fillable = [
        'kode',
        'nama',
        'kepala_jurusan',
        'deskripsi',
    ];

    public function kelas(): HasMany
    {
        return $this->hasMany(Kelas::class);
    }

    public function siswa()
    {
        return $this->hasManyThrough(Siswa::class, Kelas::class);
    }

    public function pendaftar(): HasMany
    {
        return $this->hasMany(Pendaftar::class, 'jurusan_pilihan');
    }
}
