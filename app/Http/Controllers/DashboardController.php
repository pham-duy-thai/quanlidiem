<?php

namespace App\Http\Controllers;

use App\Models\Appeal;
use App\Models\SchoolClass;
use App\Models\Score;
use App\Models\Student;
use App\Models\Subject;
use App\Models\Teacher;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        return match ($user->role) {
            User::ROLE_ADMIN => $this->adminDashboard($user),
            User::ROLE_TEACHER => view('dashboards.teacher', ['user' => $user]),
            default => view('dashboards.student', ['user' => $user]),
        };
    }

    private function adminDashboard(User $user)
    {
        $counts = [
            'students' => Student::count(),
            'teachers' => Teacher::count(),
            'subjects' => Subject::count(),
            'classes' => SchoolClass::count(),
            'appeals_pending' => Appeal::where('status', 'pending')->count(),
        ];

        $subjectAverages = Score::query()
            ->select('subjects.name', DB::raw('AVG(scores.average_score) as avg_score'))
            ->join('exams', 'scores.exam_id', '=', 'exams.id')
            ->join('subjects', 'exams.subject_id', '=', 'subjects.id')
            ->whereNotNull('scores.average_score')
            ->groupBy('subjects.name')
            ->orderByDesc('avg_score')
            ->limit(6)
            ->get();

        $chartLabels = $subjectAverages->pluck('name')->values();
        $chartData = $subjectAverages->pluck('avg_score')->map(fn ($val) => round((float) $val, 2))->values();

        $topStudents = DB::table('scores')
            ->join('students', 'scores.student_id', '=', 'students.id')
            ->join('users', 'students.user_id', '=', 'users.id')
            ->join('exams', 'scores.exam_id', '=', 'exams.id')
            ->join('subjects', 'exams.subject_id', '=', 'subjects.id')
            ->select('students.id', 'users.name', DB::raw('SUM(scores.average_score * subjects.credits) / SUM(subjects.credits) as gpa'))
            ->whereNotNull('scores.average_score')
            ->groupBy('students.id', 'users.name')
            ->orderByDesc('gpa')
            ->limit(5)
            ->get();

        return view('dashboards.admin', [
            'user' => $user,
            'counts' => $counts,
            'chartLabels' => $chartLabels,
            'chartData' => $chartData,
            'topStudents' => $topStudents,
        ]);
    }
}
