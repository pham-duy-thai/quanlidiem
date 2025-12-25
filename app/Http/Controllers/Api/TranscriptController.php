<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Score;
use App\Models\User;
use Illuminate\Http\Request;

class TranscriptController extends Controller
{
    public function show(Request $request)
    {
        $user = $request->user();
        if (! $user) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        $studentId = $request->query('student_id');
        if ($user->role === User::ROLE_STUDENT) {
            $studentId = $user->student?->id;
        } elseif ($user->role !== User::ROLE_ADMIN) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        if (! $studentId) {
            return response()->json(['message' => 'student_id is required'], 422);
        }

        $semester = $request->query('semester');
        $academicYear = $request->query('academic_year');

        $query = Score::with(['exam.subject', 'exam.classroom'])
            ->where('student_id', $studentId);

        if ($semester) {
            $query->whereHas('exam', fn ($q) => $q->where('semester', $semester));
        }

        if ($academicYear) {
            $query->whereHas('exam', fn ($q) => $q->where('academic_year', $academicYear));
        }

        $scores = $query->orderByDesc('id')->get();

        $totalCredits = 0;
        $totalPoints = 0;
        foreach ($scores as $score) {
            if ($score->average_score === null || ! $score->exam?->subject) {
                continue;
            }
            $credits = (int) ($score->exam->subject->credits ?? 0);
            if ($credits <= 0) {
                continue;
            }
            $totalCredits += $credits;
            $totalPoints += $score->average_score * $credits;
        }

        $gpa = $totalCredits > 0 ? round($totalPoints / $totalCredits, 2) : null;

        return response()->json([
            'student_id' => (int) $studentId,
            'semester' => $semester,
            'academic_year' => $academicYear,
            'gpa' => $gpa,
            'total_credits' => $totalCredits,
            'standing' => $this->classifyGpa($gpa),
            'scores' => $scores->map(function ($score) {
                return [
                    'subject_code' => $score->exam?->subject?->code,
                    'subject_name' => $score->exam?->subject?->name,
                    'class_name' => $score->exam?->classroom?->name,
                    'semester' => $score->exam?->semester,
                    'academic_year' => $score->exam?->academic_year,
                    'midterm_score' => $score->midterm_score,
                    'final_score' => $score->final_score,
                    'average_score' => $score->average_score,
                    'grade' => $score->grade,
                ];
            }),
        ]);
    }

    private function classifyGpa(?float $gpa): string
    {
        if ($gpa === null) {
            return 'N/A';
        }
        if ($gpa >= 8.5) {
            return 'Xuat sac';
        }
        if ($gpa >= 7.0) {
            return 'Gioi';
        }
        if ($gpa >= 5.5) {
            return 'Kha';
        }
        if ($gpa >= 4.0) {
            return 'Trung binh';
        }

        return 'Yeu';
    }
}
