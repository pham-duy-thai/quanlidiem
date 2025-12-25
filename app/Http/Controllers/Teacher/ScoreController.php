<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Exam;
use App\Models\GradingRule;
use App\Models\Score;
use App\Models\ScoreHistory;
use App\Models\Student;
use App\Models\TeacherAssignment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class ScoreController extends Controller
{
    public function index(Request $request)
    {
        $teacher = $request->user()?->teacher;
        if (! $teacher) {
            abort(403);
        }

        $assignments = TeacherAssignment::with(['subject', 'classroom'])
            ->where('teacher_id', $teacher->id)
            ->orderByDesc('id')
            ->get();

        $exams = collect();
        if ($assignments->isNotEmpty()) {
            $exams = Exam::with(['subject', 'classroom'])
                ->where(function ($query) use ($assignments) {
                    foreach ($assignments as $assignment) {
                        $query->orWhere(function ($inner) use ($assignment) {
                            $inner->where('subject_id', $assignment->subject_id)
                                ->where('class_id', $assignment->class_id)
                                ->where('semester', $assignment->semester)
                                ->where('academic_year', $assignment->academic_year);
                        });
                    }
                })
                ->orderByDesc('id')
                ->get();
        }

        $exams = $exams->keyBy(fn ($exam) => $this->examKey($exam));

        $classIds = $assignments->pluck('class_id')->unique();
        $studentCounts = Student::whereIn('class_id', $classIds)
            ->select('class_id', DB::raw('count(*) as total'))
            ->groupBy('class_id')
            ->pluck('total', 'class_id');

        $examAverages = Score::whereNotNull('average_score')
            ->select('exam_id', DB::raw('avg(average_score) as avg_score'))
            ->groupBy('exam_id')
            ->pluck('avg_score', 'exam_id');

        return view('teacher.scores.index', compact('assignments', 'exams', 'studentCounts', 'examAverages'));
    }

    public function edit(Request $request, Exam $exam)
    {
        $teacher = $request->user()?->teacher;
        if (! $teacher || ! $this->canAccessExam($teacher->id, $exam)) {
            abort(403);
        }

        $students = Student::with('user')
            ->where('class_id', $exam->class_id)
            ->orderBy('student_code')
            ->get();

        $scores = Score::where('exam_id', $exam->id)->get()->keyBy('student_id');

        $isEditable = $exam->isScoreEntryOpen();

        return view('teacher.scores.edit', compact('exam', 'students', 'scores', 'isEditable'));
    }

    public function update(Request $request, Exam $exam)
    {
        $teacher = $request->user()?->teacher;
        if (! $teacher || ! $this->canAccessExam($teacher->id, $exam)) {
            abort(403);
        }

        if (! $exam->isScoreEntryOpen()) {
            return back()->withErrors(['exam' => 'Score entry window is closed.']);
        }

        $data = $request->validate([
            'scores' => ['array'],
            'scores.*.midterm_score' => ['nullable', 'numeric', 'min:0', 'max:10'],
            'scores.*.final_score' => ['nullable', 'numeric', 'min:0', 'max:10'],
            'note' => ['nullable', 'string', 'max:255'],
        ]);

        $this->persistScores(
            $data['scores'] ?? [],
            $exam,
            $request->user()->id,
            $data['note'] ?? null
        );

        return redirect()->route('teacher.scores.index')->with('status', 'Scores updated successfully.');
    }

    public function export(Request $request, Exam $exam)
    {
        $teacher = $request->user()?->teacher;
        if (! $teacher || ! $this->canAccessExam($teacher->id, $exam)) {
            abort(403);
        }

        $students = Student::with('user')
            ->where('class_id', $exam->class_id)
            ->orderBy('student_code')
            ->get();

        $scores = Score::where('exam_id', $exam->id)->get()->keyBy('student_id');

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Scores');

        $sheet->fromArray([
            ['Student Code', 'Name', 'Midterm', 'Final'],
        ], null, 'A1');

        $row = 2;
        foreach ($students as $student) {
            $score = $scores->get($student->id);
            $sheet->fromArray([
                $student->student_code,
                $student->user?->name,
                $score?->midterm_score,
                $score?->final_score,
            ], null, 'A' . $row);
            $row++;
        }

        $filename = 'scores_' . $exam->id . '.xlsx';
        $writer = new Xlsx($spreadsheet);

        return response()->streamDownload(function () use ($writer) {
            $writer->save('php://output');
        }, $filename, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }

    public function import(Request $request, Exam $exam)
    {
        $teacher = $request->user()?->teacher;
        if (! $teacher || ! $this->canAccessExam($teacher->id, $exam)) {
            abort(403);
        }

        if (! $exam->isScoreEntryOpen()) {
            return back()->withErrors(['exam' => 'Score entry window is closed.']);
        }

        $data = $request->validate([
            'file' => ['required', 'file', 'mimes:xlsx,xls'],
        ]);

        $students = Student::where('class_id', $exam->class_id)->get()->keyBy('student_code');

        $spreadsheet = IOFactory::load($data['file']->getRealPath());
        $rows = $spreadsheet->getActiveSheet()->toArray(null, true, true, true);

        $scoresInput = [];
        foreach ($rows as $index => $row) {
            if ($index === 1) {
                continue;
            }
            $studentCode = trim((string) ($row['A'] ?? ''));
            if ($studentCode === '' || ! $students->has($studentCode)) {
                continue;
            }
            $student = $students->get($studentCode);
            $scoresInput[$student->id] = [
                'midterm_score' => $row['C'] ?? null,
                'final_score' => $row['D'] ?? null,
            ];
        }

        $this->persistScores($scoresInput, $exam, $request->user()->id, 'import');

        return redirect()->route('teacher.scores.index')->with('status', 'Scores imported successfully.');
    }

    private function normalizeScore($value): ?float
    {
        if ($value === '' || $value === null) {
            return null;
        }

        return round((float) $value, 2);
    }

    private function calculateAverage(float $midterm, float $final, ?GradingRule $rule): float
    {
        if ($rule) {
            return $rule->calculateAverage($midterm, $final);
        }

        return round(($midterm * 0.4) + ($final * 0.6), 2);
    }

    private function calculateGrade(float $average, ?GradingRule $rule): string
    {
        if ($rule) {
            return $rule->calculateGrade($average);
        }

        if ($average >= 8.5) {
            return 'A';
        }
        if ($average >= 7.0) {
            return 'B';
        }
        if ($average >= 5.5) {
            return 'C';
        }
        if ($average >= 4.0) {
            return 'D';
        }

        return 'F';
    }

    private function canAccessExam(int $teacherId, Exam $exam): bool
    {
        return TeacherAssignment::where('teacher_id', $teacherId)
            ->where('subject_id', $exam->subject_id)
            ->where('class_id', $exam->class_id)
            ->where('semester', $exam->semester)
            ->where('academic_year', $exam->academic_year)
            ->exists();
    }

    private function hasChange(array $old, Score $score): bool
    {
        return (string) $old['midterm_score'] !== (string) $score->midterm_score
            || (string) $old['final_score'] !== (string) $score->final_score
            || (string) $old['average_score'] !== (string) $score->average_score
            || (string) $old['grade'] !== (string) $score->grade;
    }

    private function examKey(Exam $exam): string
    {
        return implode('|', [
            $exam->subject_id,
            $exam->class_id,
            $exam->semester,
            $exam->academic_year,
        ]);
    }

    private function persistScores(array $scoresInput, Exam $exam, int $userId, ?string $note): void
    {
        $rule = GradingRule::active()->first();

        DB::transaction(function () use ($scoresInput, $note, $exam, $userId, $rule) {
            $allowedStudents = Student::where('class_id', $exam->class_id)
                ->pluck('id')
                ->all();
            $allowedLookup = array_flip($allowedStudents);

            foreach ($scoresInput as $studentId => $values) {
                if (! isset($allowedLookup[$studentId])) {
                    continue;
                }
                $midterm = $this->normalizeScore($values['midterm_score'] ?? null);
                $final = $this->normalizeScore($values['final_score'] ?? null);

                if ($midterm === null && $final === null) {
                    continue;
                }

                $score = Score::firstOrNew([
                    'exam_id' => $exam->id,
                    'student_id' => $studentId,
                ]);

                $old = $score->exists ? $score->only([
                    'midterm_score',
                    'final_score',
                    'average_score',
                    'grade',
                ]) : [
                    'midterm_score' => null,
                    'final_score' => null,
                    'average_score' => null,
                    'grade' => null,
                ];

                $average = null;
                $grade = null;
                if ($midterm !== null && $final !== null) {
                    $average = $this->calculateAverage($midterm, $final, $rule);
                    $grade = $this->calculateGrade($average, $rule);
                }

                $score->midterm_score = $midterm;
                $score->final_score = $final;
                $score->average_score = $average;
                $score->grade = $grade;
                $score->save();

                if ($this->hasChange($old, $score)) {
                    ScoreHistory::create([
                        'score_id' => $score->id,
                        'changed_by' => $userId,
                        'old_midterm_score' => $old['midterm_score'],
                        'old_final_score' => $old['final_score'],
                        'old_average_score' => $old['average_score'],
                        'old_grade' => $old['grade'],
                        'new_midterm_score' => $score->midterm_score,
                        'new_final_score' => $score->final_score,
                        'new_average_score' => $score->average_score,
                        'new_grade' => $score->grade,
                        'note' => $note,
                    ]);
                }
            }
        });
    }
}
