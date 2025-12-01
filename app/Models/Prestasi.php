<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Prestasi extends Model
{
    protected $table = 'prestasi';
    
    protected $fillable = [
        'siswa_id',
        'jenis',
        'nama_prestasi',
        'tingkat',
        'peringkat',
        'tanggal',
        'penyelenggara',
        'bukti_path',
        'keterangan',
    ];

    protected $casts = [
        'tanggal' => 'date',
    ];

    public function siswa()
    {
        return $this->belongsTo(Siswa::class);
    }

    // Get badge color based on tingkat
    public function getTingkatBadgeAttribute()
    {
        return match($this->tingkat) {
            'internasional' => 'badge-danger',
            'nasional' => 'badge-warning',
            'provinsi' => 'badge-info',
            'kota' => 'badge-success',
            default => 'badge-secondary',
        };
    }
}
