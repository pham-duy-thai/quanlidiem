<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Score;
use Dompdf\Dompdf;
use Dompdf\Options;
use Illuminate\Http\Request;

class TranscriptController extends Controller
{
    public function index(Request $request)
    {
        $student = $request->user()?->student;
        if (! $student) {
            abort(403);
        }

        $data = $this->buildTranscriptData($request, $student->id);

        return view('student.transcript', $data);
    }

    public function exportPdf(Request $request)
    {
        $student = $request->user()?->student;
        if (! $student) {
            abort(403);
        }

        $data = $this->buildTranscriptData($request, $student->id);

        $html = view('student.transcript_pdf', $data)->render();
        $options = new Options();
        $options->set('isRemoteEnabled', true);

        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        return response($dompdf->output(), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename=\"transcript.pdf\"',
        ]);
    }

    private function buildTranscriptData(Request $request, int $studentId): array
    {
        $semester = $request->query('semester');
        $academicYear = $request->query('academic_year');

        $terms = Score::query()
            ->select('exams.semester', 'exams.academic_year')
            ->join('exams', 'scores.exam_id', '=', 'exams.id')
            ->where('scores.student_id', $studentId)
            ->distinct()
            ->orderBy('exams.academic_year')
            ->orderBy('exams.semester')
            ->get();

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

        return [
            'scores' => $scores,
            'gpa' => $gpa,
            'totalCredits' => $totalCredits,
            'terms' => $terms,
            'semester' => $semester,
            'academicYear' => $academicYear,
            'standing' => $this->classifyGpa($gpa),
            'failedScores' => $scores->filter(function ($score) {
                return $score->average_score !== null && $score->average_score < 4.0;
            }),
        ];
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
