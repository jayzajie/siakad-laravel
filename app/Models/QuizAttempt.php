<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QuizAttempt extends Model
{
    protected $table = 'quiz_attempts';
    
    protected $fillable = [
        'quiz_id',
        'siswa_id',
        'started_at',
        'finished_at',
        'score',
        'passed',
    ];

    protected $casts = [
        'started_at' => 'datetime',
        'finished_at' => 'datetime',
        'passed' => 'boolean',
    ];

    public function quiz()
    {
        return $this->belongsTo(Quiz::class);
    }

    public function siswa()
    {
        return $this->belongsTo(Siswa::class);
    }

    public function answers()
    {
        return $this->hasMany(QuizAnswer::class, 'attempt_id');
    }

    public function calculateScore()
    {
        $totalPoin = $this->answers()->sum('poin_didapat');
        $maxPoin = $this->quiz->questions()->sum('poin');
        
        $this->score = $maxPoin > 0 ? ($totalPoin / $maxPoin) * 100 : 0;
        $this->passed = $this->score >= $this->quiz->passing_score;
        $this->save();
    }
}
