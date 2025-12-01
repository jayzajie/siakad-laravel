<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JurnalPembelajaran extends Model
{
    protected $table = 'jurnal_pembelajaran';
    
    protected $fillable = [
        'guru_id',
        'kelas_id',
        'mata_pelajaran_id',
        'tanggal',
        'jam_ke',
        'materi',
        'metode',
        'catatan',
    ];

    protected $casts = [
        'tanggal' => 'date',
    ];

    public function guru()
    {
        return $this->belongsTo(Guru::class);
    }

    public function kelas()
    {
        return $this->belongsTo(Kelas::class);
    }

    public function mataPelajaran()
    {
        return $this->belongsTo(MataPelajaran::class);
    }
}
