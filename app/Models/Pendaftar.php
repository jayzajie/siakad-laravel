<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class Pendaftar extends Model
{
    protected $table = 'pendaftar';
    
    protected $fillable = [
        'nama',
        'email',
        'phone',
        'jurusan_pilihan',
        'asal_sekolah',
        'status',
        'catatan',
    ];

    public function jurusan()
    {
        return $this->belongsTo(Jurusan::class, 'jurusan_pilihan');
    }

    // Scopes
    public function scopePending(Builder $query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeApproved(Builder $query)
    {
        return $query->where('status', 'approved');
    }

    public function scopeRejected(Builder $query)
    {
        return $query->where('status', 'rejected');
    }
}
