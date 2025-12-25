<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ScoreHistory extends Model
{
    use HasFactory;

    protected $fillable = [
        'score_id',
        'changed_by',
        'old_midterm_score',
        'old_final_score',
        'old_average_score',
        'old_grade',
        'new_midterm_score',
        'new_final_score',
        'new_average_score',
        'new_grade',
        'note',
    ];

    protected $casts = [
        'old_midterm_score' => 'decimal:2',
        'old_final_score' => 'decimal:2',
        'old_average_score' => 'decimal:2',
        'new_midterm_score' => 'decimal:2',
        'new_final_score' => 'decimal:2',
        'new_average_score' => 'decimal:2',
    ];

    public function score()
    {
        return $this->belongsTo(Score::class);
    }

    public function changer()
    {
        return $this->belongsTo(User::class, 'changed_by');
    }
}
