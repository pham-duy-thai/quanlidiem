<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Exam;
use App\Models\GradingRule;
use App\Models\SchoolClass;
use App\Models\Score;
use App\Models\ScoreHistory;
use App\Models\Student;
use App\Models\Subject;
use App\Models\Teacher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class ExamController extends Controller
{
    public function index()
    {
        $exams = Exam::with(['subject', 'classroom', 'teacher'])
            ->orderByDesc('id')
            ->get();

        return view('admin.exams.index', compact('exams'));
    }

    public function create()
    {
        $subjects = Subject::orderBy('name')->get();
        $classes = SchoolClass::orderBy('name')->get();
        $teachers = Teacher::with('user')->orderByDesc('id')->get();

        return view('admin.exams.create', compact('subjects', 'classes', 'teachers'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'subject_id' => [
                'required',
                'exists:subjects,id',
                Rule::unique('exams', 'subject_id')
                    ->where(fn ($query) => $query
                        ->where('class_id', $request->class_id)
                        ->where('semester', $request->semester)
                        ->where('academic_year', $request->academic_year)
                    ),
            ],
            'class_id' => ['required', 'exists:classes,id'],
            'teacher_id' => ['nullable', 'exists:teachers,id'],
            'semester' => ['required', 'string', 'max:20'],
            'academic_year' => ['required', 'string', 'max:20'],
            'exam_date' => ['nullable', 'date'],
            'entry_open_at' => ['nullable', 'date'],
            'entry_close_at' => ['nullable', 'date', 'after_or_equal:entry_open_at'],
            'is_locked' => ['nullable', 'boolean'],
        ], [
            'subject_id.unique' => 'This exam already exists for the selected class and subject.',
        ]);

        Exam::create([
            'subject_id' => $data['subject_id'],
            'class_id' => $data['class_id'],
            'teacher_id' => $data['teacher_id'] ?? null,
            'semester' => $data['semester'],
            'academic_year' => $data['academic_year'],
            'exam_date' => $data['exam_date'] ?? null,
            'entry_open_at' => $data['entry_open_at'] ?? null,
            'entry_close_at' => $data['entry_close_at'] ?? null,
            'is_locked' => (bool) ($data['is_locked'] ?? false),
        ]);

        return redirect()->route('admin.exams.index')->with('status', 'Exam created successfully.');
    }

    public function edit(Exam $exam)
    {
        $subjects = Subject::orderBy('name')->get();
        $classes = SchoolClass::orderBy('name')->get();
        $teachers = Teacher::with('user')->orderByDesc('id')->get();

        return view('admin.exams.edit', compact('exam', 'subjects', 'classes', 'teachers'));
    }

    public function update(Request $request, Exam $exam)
    {
        $data = $request->validate([
            'subject_id' => [
                'required',
                'exists:subjects,id',
                Rule::unique('exams', 'subject_id')
                    ->where(fn ($query) => $query
                        ->where('class_id', $request->class_id)
                        ->where('semester', $request->semester)
                        ->where('academic_year', $request->academic_year)
                    )
                    ->ignore($exam->id),
            ],
            'class_id' => ['required', 'exists:classes,id'],
            'teacher_id' => ['nullable', 'exists:teachers,id'],
            'semester' => ['required', 'string', 'max:20'],
            'academic_year' => ['required', 'string', 'max:20'],
            'exam_date' => ['nullable', 'date'],
            'entry_open_at' => ['nullable', 'date'],
            'entry_close_at' => ['nullable', 'date', 'after_or_equal:entry_open_at'],
            'is_locked' => ['nullable', 'boolean'],
        ], [
            'subject_id.unique' => 'This exam already exists for the selected class and subject.',
        ]);

        $exam->update([
            'subject_id' => $data['subject_id'],
            'class_id' => $data['class_id'],
            'teacher_id' => $data['teacher_id'] ?? null,
            'semester' => $data['semester'],
            'academic_year' => $data['academic_year'],
            'exam_date' => $data['exam_date'] ?? null,
            'entry_open_at' => $data['entry_open_at'] ?? null,
            'entry_close_at' => $data['entry_close_at'] ?? null,
            'is_locked' => (bool) ($data['is_locked'] ?? false),
        ]);

        return redirect()->route('admin.exams.index')->with('status', 'Exam updated successfully.');
    }

    public function destroy(Exam $exam)
    {
        $exam->delete();

        return redirect()->route('admin.exams.index')->with('status', 'Exam deleted successfully.');
    }

    public function lock(Exam $exam)
    {
        $exam->update(['is_locked' => true]);

        return redirect()->route('admin.exams.index')->with('status', 'Exam locked successfully.');
    }

    public function unlock(Exam $exam)
    {
        $exam->update(['is_locked' => false]);

        return redirect()->route('admin.exams.index')->with('status', 'Exam unlocked successfully.');
    }

    public function exportScores(Exam $exam)
    {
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

        $filename = 'scores_exam_' . $exam->id . '.xlsx';
        $writer = new Xlsx($spreadsheet);

        return response()->streamDownload(function () use ($writer) {
            $writer->save('php://output');
        }, $filename, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }

    public function importScores(Request $request, Exam $exam)
    {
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

        return redirect()->route('admin.exams.edit', $exam)->with('status', 'Scores imported successfully.');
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

    private function hasChange(array $old, Score $score): bool
    {
        return (string) $old['midterm_score'] !== (string) $score->midterm_score
            || (string) $old['final_score'] !== (string) $score->final_score
            || (string) $old['average_score'] !== (string) $score->average_score
            || (string) $old['grade'] !== (string) $score->grade;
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
