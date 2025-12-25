<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Exam extends Model
{
    use HasFactory;

    protected $fillable = [
        'subject_id',
        'class_id',
        'teacher_id',
        'semester',
        'academic_year',
        'exam_date',
        'entry_open_at',
        'entry_close_at',
        'is_locked',
    ];

    protected $casts = [
        'exam_date' => 'date',
        'entry_open_at' => 'datetime',
        'entry_close_at' => 'datetime',
        'is_locked' => 'boolean',
    ];

    public function subject()
    {
        return $this->belongsTo(Subject::class);
    }

    public function classroom()
    {
        return $this->belongsTo(SchoolClass::class, 'class_id');
    }

    public function teacher()
    {
        return $this->belongsTo(Teacher::class);
    }

    public function scores()
    {
        return $this->hasMany(Score::class);
    }

    public function isScoreEntryOpen(): bool
    {
        if ($this->is_locked) {
            return false;
        }

        $now = now();
        if ($this->entry_open_at && $now->lt($this->entry_open_at)) {
            return false;
        }
        if ($this->entry_close_at && $now->gt($this->entry_close_at)) {
            return false;
        }

        return true;
    }

    public function entryStatus(): string
    {
        if ($this->is_locked) {
            return 'locked';
        }

        $now = now();
        if ($this->entry_open_at && $now->lt($this->entry_open_at)) {
            return 'not_started';
        }
        if ($this->entry_close_at && $now->gt($this->entry_close_at)) {
            return 'closed';
        }

        return ($this->entry_open_at || $this->entry_close_at) ? 'open' : 'manual';
    }
}
