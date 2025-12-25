<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Score extends Model
{
    use HasFactory;

    protected $fillable = [
        'exam_id',
        'student_id',
        'midterm_score',
        'final_score',
        'average_score',
        'grade',
    ];

    protected $casts = [
        'midterm_score' => 'decimal:2',
        'final_score' => 'decimal:2',
        'average_score' => 'decimal:2',
    ];

    public function exam()
    {
        return $this->belongsTo(Exam::class);
    }

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function histories()
    {
        return $this->hasMany(ScoreHistory::class);
    }

    public function appeals()
    {
        return $this->hasMany(Appeal::class);
    }
}
