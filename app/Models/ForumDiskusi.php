<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ForumDiskusi extends Model
{
    protected $table = 'forum_diskusi';
    
    protected $fillable = [
        'judul',
        'deskripsi',
        'created_by',
        'kelas_id',
        'mata_pelajaran_id',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function kelas()
    {
        return $this->belongsTo(Kelas::class);
    }

    public function mataPelajaran()
    {
        return $this->belongsTo(MataPelajaran::class);
    }

    public function posts()
    {
        return $this->hasMany(ForumPost::class, 'forum_id');
    }

    public function topLevelPosts()
    {
        return $this->posts()->whereNull('parent_id')->latest();
    }
}
