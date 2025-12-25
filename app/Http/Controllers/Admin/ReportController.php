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
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $classGpa = DB::table('scores')
            ->join('students', 'scores.student_id', '=', 'students.id')
            ->join('classes', 'students.class_id', '=', 'classes.id')
            ->join('exams', 'scores.exam_id', '=', 'exams.id')
            ->join('subjects', 'exams.subject_id', '=', 'subjects.id')
            ->select('classes.name', DB::raw('SUM(scores.average_score * subjects.credits) / SUM(subjects.credits) as gpa'))
            ->whereNotNull('scores.average_score')
            ->groupBy('classes.name')
            ->orderByDesc('gpa')
            ->get();

        $termAverages = DB::table('scores')
            ->join('exams', 'scores.exam_id', '=', 'exams.id')
            ->select('exams.semester', 'exams.academic_year', DB::raw('AVG(scores.average_score) as avg_score'))
            ->whereNotNull('scores.average_score')
            ->groupBy('exams.semester', 'exams.academic_year')
            ->orderBy('exams.academic_year')
            ->orderBy('exams.semester')
            ->get();

        $classLabels = $classGpa->pluck('name')->values();
        $classData = $classGpa->pluck('gpa')->map(fn ($val) => round((float) $val, 2))->values();

        $termLabels = $termAverages->map(function ($row) {
            return $row->semester . '/' . $row->academic_year;
        })->values();
        $termData = $termAverages->pluck('avg_score')->map(fn ($val) => round((float) $val, 2))->values();

        $classes = SchoolClass::orderBy('name')->get();
        $terms = Exam::select('semester', 'academic_year')
            ->distinct()
            ->orderBy('academic_year')
            ->orderBy('semester')
            ->get();

        $selectedSemester = $request->query('semester');
        $selectedAcademicYear = $request->query('academic_year');
        if ((! $selectedSemester || ! $selectedAcademicYear) && $terms->isNotEmpty()) {
            $latestTerm = $terms->last();
            $selectedSemester = $selectedSemester ?: $latestTerm->semester;
            $selectedAcademicYear = $selectedAcademicYear ?: $latestTerm->academic_year;
        }

        $subjectStats = DB::table('scores')
            ->join('exams', 'scores.exam_id', '=', 'exams.id')
            ->join('subjects', 'exams.subject_id', '=', 'subjects.id')
            ->select(
                'subjects.code',
                'subjects.name',
                DB::raw('AVG(scores.average_score) as avg_score'),
                DB::raw('SUM(CASE WHEN scores.average_score >= 4 THEN 1 ELSE 0 END) as pass_count'),
                DB::raw('COUNT(scores.id) as total_count')
            )
            ->whereNotNull('scores.average_score')
            ->when($selectedSemester, fn ($q) => $q->where('exams.semester', $selectedSemester))
            ->when($selectedAcademicYear, fn ($q) => $q->where('exams.academic_year', $selectedAcademicYear))
            ->groupBy('subjects.code', 'subjects.name')
            ->orderBy('subjects.code')
            ->get();

        $subjectLabels = $subjectStats->pluck('code')->values();
        $subjectPassRates = $subjectStats->map(function ($row) {
            if ($row->total_count <= 0) {
                return 0;
            }

            return round(($row->pass_count / $row->total_count) * 100, 2);
        })->values();
        $subjectAverages = $subjectStats->pluck('avg_score')
            ->map(fn ($val) => round((float) $val, 2))
            ->values();

        $gradeDistribution = DB::table('scores')
            ->join('exams', 'scores.exam_id', '=', 'exams.id')
            ->selectRaw("SUM(CASE WHEN scores.grade = 'A' THEN 1 ELSE 0 END) as a_count")
            ->selectRaw("SUM(CASE WHEN scores.grade = 'B' THEN 1 ELSE 0 END) as b_count")
            ->selectRaw("SUM(CASE WHEN scores.grade = 'C' THEN 1 ELSE 0 END) as c_count")
            ->selectRaw("SUM(CASE WHEN scores.grade = 'D' THEN 1 ELSE 0 END) as d_count")
            ->selectRaw("SUM(CASE WHEN scores.grade = 'F' THEN 1 ELSE 0 END) as f_count")
            ->when($selectedSemester, fn ($q) => $q->where('exams.semester', $selectedSemester))
            ->when($selectedAcademicYear, fn ($q) => $q->where('exams.academic_year', $selectedAcademicYear))
            ->first();

        $studentRankings = DB::table('scores')
            ->join('students', 'scores.student_id', '=', 'students.id')
            ->join('users', 'students.user_id', '=', 'users.id')
            ->join('exams', 'scores.exam_id', '=', 'exams.id')
            ->join('subjects', 'exams.subject_id', '=', 'subjects.id')
            ->select(
                'students.student_code',
                'users.name as student_name',
                DB::raw('SUM(scores.average_score * subjects.credits) / SUM(subjects.credits) as gpa'),
                DB::raw('SUM(subjects.credits) as total_credits')
            )
            ->whereNotNull('scores.average_score')
            ->when($selectedSemester, fn ($q) => $q->where('exams.semester', $selectedSemester))
            ->when($selectedAcademicYear, fn ($q) => $q->where('exams.academic_year', $selectedAcademicYear))
            ->groupBy('students.student_code', 'users.name')
            ->orderByDesc('gpa')
            ->limit(20)
            ->get();

        return view('admin.reports.index', [
            'classGpa' => $classGpa,
            'termAverages' => $termAverages,
            'classLabels' => $classLabels,
            'classData' => $classData,
            'termLabels' => $termLabels,
            'termData' => $termData,
            'classes' => $classes,
            'terms' => $terms,
            'selectedSemester' => $selectedSemester,
            'selectedAcademicYear' => $selectedAcademicYear,
            'subjectStats' => $subjectStats,
            'subjectLabels' => $subjectLabels,
            'subjectPassRates' => $subjectPassRates,
            'subjectAverages' => $subjectAverages,
            'gradeDistribution' => $gradeDistribution,
            'studentRankings' => $studentRankings,
        ]);
    }

    public function recalculateScores(Request $request)
    {
        $rule = GradingRule::active()->first();
        if (! $rule) {
            return back()->withErrors(['rule' => 'No active grading rule found.']);
        }

        $updated = 0;
        $skipped = 0;

        Score::whereNotNull('midterm_score')
            ->whereNotNull('final_score')
            ->orderBy('id')
            ->chunkById(200, function ($scores) use ($rule, $request, &$updated, &$skipped) {
                foreach ($scores as $score) {
                    $average = $rule->calculateAverage((float) $score->midterm_score, (float) $score->final_score);
                    $grade = $rule->calculateGrade($average);

                    $old = $score->only(['midterm_score', 'final_score', 'average_score', 'grade']);
                    if ((string) $old['average_score'] === (string) $average && (string) $old['grade'] === (string) $grade) {
                        $skipped++;
                        continue;
                    }

                    $score->average_score = $average;
                    $score->grade = $grade;
                    $score->save();

                    ScoreHistory::create([
                        'score_id' => $score->id,
                        'changed_by' => $request->user()->id,
                        'old_midterm_score' => $old['midterm_score'],
                        'old_final_score' => $old['final_score'],
                        'old_average_score' => $old['average_score'],
                        'old_grade' => $old['grade'],
                        'new_midterm_score' => $score->midterm_score,
                        'new_final_score' => $score->final_score,
                        'new_average_score' => $score->average_score,
                        'new_grade' => $score->grade,
                        'note' => 'recalculate',
                    ]);

                    $updated++;
                }
            });

        return redirect()->route('admin.reports.index')
            ->with('status', 'Recalculate done. Updated: ' . $updated . ', Skipped: ' . $skipped . '.');
    }

    public function exportTranscript(Request $request)
    {
        $data = $this->validateTranscriptRequest($request);

        $rows = DB::table('scores')
            ->join('students', 'scores.student_id', '=', 'students.id')
            ->join('users', 'students.user_id', '=', 'users.id')
            ->join('exams', 'scores.exam_id', '=', 'exams.id')
            ->join('subjects', 'exams.subject_id', '=', 'subjects.id')
            ->where('students.class_id', $data['class_id'])
            ->where('exams.class_id', $data['class_id'])
            ->where('exams.semester', $data['semester'])
            ->where('exams.academic_year', $data['academic_year'])
            ->select(
                'students.student_code',
                'users.name as student_name',
                'subjects.code as subject_code',
                'subjects.name as subject_name',
                'scores.midterm_score',
                'scores.final_score',
                'scores.average_score',
                'scores.grade'
            )
            ->orderBy('students.student_code')
            ->orderBy('subjects.code')
            ->get();

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Transcript');
        $sheet->fromArray([
            [
                'Student Code',
                'Student Name',
                'Subject Code',
                'Subject Name',
                'Midterm',
                'Final',
                'Average',
                'Grade',
                'Semester',
                'Academic Year',
            ],
        ], null, 'A1');

        $rowIndex = 2;
        foreach ($rows as $row) {
            $sheet->fromArray([
                $row->student_code,
                $row->student_name,
                $row->subject_code,
                $row->subject_name,
                $row->midterm_score,
                $row->final_score,
                $row->average_score,
                $row->grade,
                $data['semester'],
                $data['academic_year'],
            ], null, 'A' . $rowIndex);
            $rowIndex++;
        }

        $filename = 'transcript_class_' . $data['class_id'] . '_' . $data['semester'] . '_' . $data['academic_year'] . '.xlsx';
        $writer = new Xlsx($spreadsheet);

        return response()->streamDownload(function () use ($writer) {
            $writer->save('php://output');
        }, $filename, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }

    public function importTranscript(Request $request)
    {
        $data = $request->validate([
            'class_id' => ['required', 'exists:classes,id'],
            'semester' => ['required', 'string', 'max:20'],
            'academic_year' => ['required', 'string', 'max:20'],
            'file' => ['required', 'file', 'mimes:xlsx,xls'],
        ]);

        $students = Student::where('class_id', $data['class_id'])
            ->get()
            ->keyBy('student_code');
        $subjects = Subject::all()->keyBy('code');
        $exams = Exam::where('class_id', $data['class_id'])
            ->where('semester', $data['semester'])
            ->where('academic_year', $data['academic_year'])
            ->get()
            ->keyBy('subject_id');
        $rule = GradingRule::active()->first();

        $spreadsheet = IOFactory::load($data['file']->getRealPath());
        $rows = $spreadsheet->getActiveSheet()->toArray(null, true, true, true);

        $stats = ['imported' => 0, 'skipped' => 0];

        DB::transaction(function () use ($rows, $students, $subjects, $exams, $data, $rule, &$stats, $request) {
            foreach ($rows as $index => $row) {
                if ($index === 1) {
                    continue;
                }

                $studentCode = trim((string) ($row['A'] ?? ''));
                $subjectCode = trim((string) ($row['C'] ?? ''));
                if ($studentCode === '' || $subjectCode === '') {
                    $stats['skipped']++;
                    continue;
                }

                $rowSemester = trim((string) ($row['I'] ?? ''));
                $rowYear = trim((string) ($row['J'] ?? ''));
                if ($rowSemester !== '' && $rowSemester !== $data['semester']) {
                    $stats['skipped']++;
                    continue;
                }
                if ($rowYear !== '' && $rowYear !== $data['academic_year']) {
                    $stats['skipped']++;
                    continue;
                }

                $student = $students->get($studentCode);
                $subject = $subjects->get($subjectCode);
                if (! $student || ! $subject) {
                    $stats['skipped']++;
                    continue;
                }

                $exam = $exams->get($subject->id);
                if (! $exam || ! $exam->isScoreEntryOpen()) {
                    $stats['skipped']++;
                    continue;
                }

                $midterm = $this->normalizeScore($row['E'] ?? null);
                $final = $this->normalizeScore($row['F'] ?? null);

                if ($midterm === null && $final === null) {
                    $stats['skipped']++;
                    continue;
                }

                $score = Score::firstOrNew([
                    'exam_id' => $exam->id,
                    'student_id' => $student->id,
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
                    $average = $rule ? $rule->calculateAverage($midterm, $final) : round(($midterm * 0.4) + ($final * 0.6), 2);
                    $grade = $rule ? $rule->calculateGrade($average) : $this->defaultGrade($average);
                }

                $score->midterm_score = $midterm;
                $score->final_score = $final;
                $score->average_score = $average;
                $score->grade = $grade;
                $score->save();

                if ($this->hasChange($old, $score)) {
                    ScoreHistory::create([
                        'score_id' => $score->id,
                        'changed_by' => $request->user()->id,
                        'old_midterm_score' => $old['midterm_score'],
                        'old_final_score' => $old['final_score'],
                        'old_average_score' => $old['average_score'],
                        'old_grade' => $old['grade'],
                        'new_midterm_score' => $score->midterm_score,
                        'new_final_score' => $score->final_score,
                        'new_average_score' => $score->average_score,
                        'new_grade' => $score->grade,
                        'note' => 'report_import',
                    ]);
                }

                $stats['imported']++;
            }
        });

        return redirect()->route('admin.reports.index')
            ->with('status', 'Import done. Imported: ' . $stats['imported'] . ', Skipped: ' . $stats['skipped'] . '.');
    }

    private function validateTranscriptRequest(Request $request): array
    {
        return $request->validate([
            'class_id' => ['required', 'exists:classes,id'],
            'semester' => ['required', 'string', 'max:20'],
            'academic_year' => ['required', 'string', 'max:20'],
        ]);
    }

    private function normalizeScore($value): ?float
    {
        if ($value === '' || $value === null) {
            return null;
        }

        return round((float) $value, 2);
    }

    private function defaultGrade(float $average): string
    {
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
}
