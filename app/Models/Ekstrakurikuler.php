<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ekstrakurikuler extends Model
{
    protected $table = 'ekstrakurikuler';
    
    protected $fillable = [
        'nama',
        'pembina_id',
        'jadwal',
        'kuota',
        'deskripsi',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function pembina()
    {
        return $this->belongsTo(Guru::class, 'pembina_id');
    }

    public function siswa()
    {
        return $this->belongsToMany(Siswa::class, 'siswa_ekstrakurikuler')
            ->withPivot('tanggal_daftar', 'status')
            ->withTimestamps();
    }

    // Alias untuk siswa (untuk dashboard)
    public function peserta()
    {
        return $this->siswa();
    }

    public function siswaAktif()
    {
        return $this->siswa()->wherePivot('status', 'aktif');
    }

    // Check if kuota penuh
    public function isKuotaPenuh()
    {
        return $this->siswaAktif()->count() >= $this->kuota;
    }
}
