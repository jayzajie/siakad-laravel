<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QuizQuestion extends Model
{
    protected $table = 'quiz_questions';
    
    protected $fillable = [
        'quiz_id',
        'pertanyaan',
        'tipe',
        'pilihan_a',
        'pilihan_b',
        'pilihan_c',
        'pilihan_d',
        'jawaban_benar',
        'poin',
    ];

    public function quiz()
    {
        return $this->belongsTo(Quiz::class);
    }

    public function answers()
    {
        return $this->hasMany(QuizAnswer::class, 'question_id');
    }

    public function checkAnswer($jawaban)
    {
        if ($this->tipe === 'multiple') {
            return strtoupper($jawaban) === strtoupper($this->jawaban_benar);
        }
        return false;
    }
}
