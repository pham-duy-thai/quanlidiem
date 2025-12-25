<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\TeacherAssignment;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function rankings(Request $request)
    {
        $user = $request->user();
        if (! $this->canViewReports($user)) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        $semester = $request->query('semester');
        $academicYear = $request->query('academic_year');
        $classId = $request->query('class_id');

        $classFilter = $this->resolveClassFilter($user, $classId);
        if ($classFilter === false) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        $query = DB::table('scores')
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
            ->when($semester, fn ($q) => $q->where('exams.semester', $semester))
            ->when($academicYear, fn ($q) => $q->where('exams.academic_year', $academicYear));

        if (is_array($classFilter)) {
            $query->whereIn('students.class_id', $classFilter);
        } elseif ($classFilter) {
            $query->where('students.class_id', $classFilter);
        }

        $rankings = $query->groupBy('students.student_code', 'users.name')
            ->orderByDesc('gpa')
            ->limit(50)
            ->get();

        return response()->json([
            'semester' => $semester,
            'academic_year' => $academicYear,
            'class_id' => $classFilter === true ? null : $classFilter,
            'items' => $rankings,
        ]);
    }

    public function subjectStats(Request $request)
    {
        $user = $request->user();
        if (! $this->canViewReports($user)) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        $semester = $request->query('semester');
        $academicYear = $request->query('academic_year');
        $classId = $request->query('class_id');

        $classFilter = $this->resolveClassFilter($user, $classId);
        if ($classFilter === false) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        $query = DB::table('scores')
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
            ->when($semester, fn ($q) => $q->where('exams.semester', $semester))
            ->when($academicYear, fn ($q) => $q->where('exams.academic_year', $academicYear));

        if (is_array($classFilter)) {
            $query->whereIn('exams.class_id', $classFilter);
        } elseif ($classFilter) {
            $query->where('exams.class_id', $classFilter);
        }

        $stats = $query->groupBy('subjects.code', 'subjects.name')
            ->orderBy('subjects.code')
            ->get();

        return response()->json([
            'semester' => $semester,
            'academic_year' => $academicYear,
            'class_id' => $classFilter === true ? null : $classFilter,
            'items' => $stats,
        ]);
    }

    private function canViewReports(?User $user): bool
    {
        if (! $user) {
            return false;
        }

        return in_array($user->role, [User::ROLE_ADMIN, User::ROLE_TEACHER], true);
    }

    private function resolveClassFilter(User $user, $classId)
    {
        if ($user->role === User::ROLE_ADMIN) {
            return $classId ?: true;
        }

        $teacher = $user->teacher;
        if (! $teacher) {
            return false;
        }

        $classIds = TeacherAssignment::where('teacher_id', $teacher->id)
            ->pluck('class_id')
            ->unique()
            ->values()
            ->all();

        if (empty($classIds)) {
            return false;
        }

        if ($classId) {
            return in_array((int) $classId, $classIds, true) ? (int) $classId : false;
        }

        return $classIds;
    }
}
