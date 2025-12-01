<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Dokumen extends Model
{
    protected $table = 'dokumen';
    
    protected $fillable = [
        'judul',
        'kategori',
        'file_path',
        'uploaded_by',
        'kelas_id',
        'is_public',
        'deskripsi',
    ];

    protected $casts = [
        'is_public' => 'boolean',
    ];

    public function uploader()
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    public function kelas()
    {
        return $this->belongsTo(Kelas::class);
    }
}
