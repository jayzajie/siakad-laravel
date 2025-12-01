<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InfoSekolah extends Model
{
    protected $table = 'info_sekolah';
    
    protected $fillable = [
        'nama_sekolah',
        'npsn',
        'alamat',
        'telepon',
        'email',
        'website',
        'kepala_sekolah',
        'visi',
        'misi',
        'logo_path',
    ];

    // Get single instance (should only have 1 row)
    public static function getInstance()
    {
        return self::first() ?? self::create([
            'nama_sekolah' => 'SMK Negeri 7 Jakarta',
            'npsn' => '20100000',
            'alamat' => 'Jl. Pendidikan No. 1, Jakarta',
            'telepon' => '021-12345678',
            'email' => 'info@smkn7jakarta.sch.id',
            'kepala_sekolah' => 'Drs. H. Ahmad Subarjo, M.Pd',
        ]);
    }
}
