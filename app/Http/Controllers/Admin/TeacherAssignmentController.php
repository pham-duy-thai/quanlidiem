<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SchoolClass;
use App\Models\Subject;
use App\Models\Teacher;
use App\Models\TeacherAssignment;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TeacherAssignmentController extends Controller
{
    public function index()
    {
        $assignments = TeacherAssignment::with(['teacher.user', 'subject', 'classroom'])
            ->orderByDesc('id')
            ->get();

        return view('admin.assignments.index', compact('assignments'));
    }

    public function create()
    {
        $teachers = Teacher::with('user')->orderByDesc('id')->get();
        $subjects = Subject::orderBy('name')->get();
        $classes = SchoolClass::orderBy('name')->get();

        return view('admin.assignments.create', compact('teachers', 'subjects', 'classes'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'teacher_id' => [
                'required',
                'exists:teachers,id',
                Rule::unique('teacher_assignments', 'teacher_id')
                    ->where(fn ($query) => $query
                        ->where('subject_id', $request->subject_id)
                        ->where('class_id', $request->class_id)
                        ->where('semester', $request->semester)
                        ->where('academic_year', $request->academic_year)
                    ),
            ],
            'subject_id' => ['required', 'exists:subjects,id'],
            'class_id' => ['required', 'exists:classes,id'],
            'semester' => ['nullable', 'string', 'max:20'],
            'academic_year' => ['nullable', 'string', 'max:20'],
        ], [
            'teacher_id.unique' => 'This assignment already exists.',
        ]);

        TeacherAssignment::create([
            'teacher_id' => $data['teacher_id'],
            'subject_id' => $data['subject_id'],
            'class_id' => $data['class_id'],
            'semester' => $data['semester'] ?? null,
            'academic_year' => $data['academic_year'] ?? null,
        ]);

        return redirect()->route('admin.assignments.index')->with('status', 'Assignment created successfully.');
    }

    public function edit(TeacherAssignment $assignment)
    {
        $teachers = Teacher::with('user')->orderByDesc('id')->get();
        $subjects = Subject::orderBy('name')->get();
        $classes = SchoolClass::orderBy('name')->get();

        return view('admin.assignments.edit', compact('assignment', 'teachers', 'subjects', 'classes'));
    }

    public function update(Request $request, TeacherAssignment $assignment)
    {
        $data = $request->validate([
            'teacher_id' => [
                'required',
                'exists:teachers,id',
                Rule::unique('teacher_assignments', 'teacher_id')
                    ->where(fn ($query) => $query
                        ->where('subject_id', $request->subject_id)
                        ->where('class_id', $request->class_id)
                        ->where('semester', $request->semester)
                        ->where('academic_year', $request->academic_year)
                    )
                    ->ignore($assignment->id),
            ],
            'subject_id' => ['required', 'exists:subjects,id'],
            'class_id' => ['required', 'exists:classes,id'],
            'semester' => ['nullable', 'string', 'max:20'],
            'academic_year' => ['nullable', 'string', 'max:20'],
        ], [
            'teacher_id.unique' => 'This assignment already exists.',
        ]);

        $assignment->update([
            'teacher_id' => $data['teacher_id'],
            'subject_id' => $data['subject_id'],
            'class_id' => $data['class_id'],
            'semester' => $data['semester'] ?? null,
            'academic_year' => $data['academic_year'] ?? null,
        ]);

        return redirect()->route('admin.assignments.index')->with('status', 'Assignment updated successfully.');
    }

    public function destroy(TeacherAssignment $assignment)
    {
        $assignment->delete();

        return redirect()->route('admin.assignments.index')->with('status', 'Assignment deleted successfully.');
    }
}
