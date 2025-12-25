<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use App\Models\Student;
use App\Models\TeacherAssignment;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class NotificationController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $notifications = Notification::where('user_id', $user->id)
            ->orderByDesc('id')
            ->get();

        Notification::where('user_id', $user->id)
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        return view('notifications.index', compact('notifications'));
    }

    public function create(Request $request)
    {
        $user = $request->user();
        if (! in_array($user->role, [User::ROLE_ADMIN, User::ROLE_TEACHER], true)) {
            abort(403);
        }

        $students = $this->resolveRecipients($user);

        return view('notifications.create', compact('students'));
    }

    public function store(Request $request)
    {
        $user = $request->user();
        if (! in_array($user->role, [User::ROLE_ADMIN, User::ROLE_TEACHER], true)) {
            abort(403);
        }

        $data = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'body' => ['nullable', 'string', 'max:2000'],
            'type' => ['nullable', 'string', 'in:info,success,warning,danger'],
            'student_ids' => ['required', 'array', 'min:1'],
            'student_ids.*' => ['integer', 'exists:students,id'],
        ]);

        $allowedStudentIds = $this->resolveRecipients($user)->pluck('id')->all();
        $allowedLookup = array_flip($allowedStudentIds);
        foreach ($data['student_ids'] as $studentId) {
            if (! isset($allowedLookup[$studentId])) {
                throw ValidationException::withMessages([
                    'student_ids' => 'You can only notify assigned students.',
                ]);
            }
        }

        $students = Student::with('user')
            ->whereIn('id', $data['student_ids'])
            ->get();

        DB::transaction(function () use ($students, $data, $user) {
            foreach ($students as $student) {
                if (! $student->user_id) {
                    continue;
                }
                Notification::create([
                    'user_id' => $student->user_id,
                    'created_by' => $user->id,
                    'title' => $data['title'],
                    'body' => $data['body'] ?? null,
                    'type' => $data['type'] ?? 'info',
                ]);
            }
        });

        return redirect()->route('notifications.index')->with('status', 'Notification sent.');
    }

    private function resolveRecipients(User $user)
    {
        if ($user->role === User::ROLE_ADMIN) {
            return Student::with('user')
                ->orderBy('student_code')
                ->get();
        }

        $teacher = $user->teacher;
        if (! $teacher) {
            return collect();
        }

        $classIds = TeacherAssignment::where('teacher_id', $teacher->id)
            ->pluck('class_id')
            ->unique()
            ->all();

        if (empty($classIds)) {
            return collect();
        }

        return Student::with('user')
            ->whereIn('class_id', $classIds)
            ->orderBy('student_code')
            ->get();
    }
}
