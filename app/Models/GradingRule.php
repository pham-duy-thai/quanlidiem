<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GradingRule extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'midterm_weight',
        'final_weight',
        'grade_a_min',
        'grade_b_min',
        'grade_c_min',
        'grade_d_min',
        'is_active',
    ];

    protected $casts = [
        'midterm_weight' => 'decimal:2',
        'final_weight' => 'decimal:2',
        'grade_a_min' => 'decimal:2',
        'grade_b_min' => 'decimal:2',
        'grade_c_min' => 'decimal:2',
        'grade_d_min' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function calculateAverage(float $midterm, float $final): float
    {
        $midtermWeight = (float) $this->midterm_weight;
        $finalWeight = (float) $this->final_weight;
        $total = $midtermWeight + $finalWeight;

        if ($total <= 0) {
            return round(($midterm * 0.4) + ($final * 0.6), 2);
        }

        $midtermWeight /= $total;
        $finalWeight /= $total;

        return round(($midterm * $midtermWeight) + ($final * $finalWeight), 2);
    }

    public function calculateGrade(float $average): string
    {
        if ($average >= (float) $this->grade_a_min) {
            return 'A';
        }
        if ($average >= (float) $this->grade_b_min) {
            return 'B';
        }
        if ($average >= (float) $this->grade_c_min) {
            return 'C';
        }
        if ($average >= (float) $this->grade_d_min) {
            return 'D';
        }

        return 'F';
    }
}
