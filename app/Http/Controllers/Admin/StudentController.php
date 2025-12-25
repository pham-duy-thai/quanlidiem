<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class StudentController extends Controller
{
    public function index()
    {
        $students = Student::with(['user', 'classroom'])->orderByDesc('id')->get();

        return view('admin.students.index', compact('students'));
    }

    public function create()
    {
        $classes = SchoolClass::orderBy('name')->get();

        return view('admin.students.create', compact('classes'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
            'student_code' => ['required', 'string', 'max:50', 'unique:students,student_code'],
            'class_id' => ['nullable', 'exists:classes,id'],
            'date_of_birth' => ['nullable', 'date'],
            'gender' => ['nullable', 'string', 'max:20'],
            'phone' => ['nullable', 'string', 'max:30'],
            'address' => ['nullable', 'string', 'max:255'],
        ]);

        DB::transaction(function () use ($data) {
            $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => Hash::make($data['password']),
                'role' => User::ROLE_STUDENT,
            ]);

            Student::create([
                'user_id' => $user->id,
                'class_id' => $data['class_id'] ?? null,
                'student_code' => $data['student_code'],
                'date_of_birth' => $data['date_of_birth'] ?? null,
                'gender' => $data['gender'] ?? null,
                'phone' => $data['phone'] ?? null,
                'address' => $data['address'] ?? null,
            ]);
        });

        return redirect()->route('admin.students.index')->with('status', 'Student created successfully.');
    }

    public function edit(Student $student)
    {
        $student->load('user');
        $classes = SchoolClass::orderBy('name')->get();

        return view('admin.students.edit', compact('student', 'classes'));
    }

    public function update(Request $request, Student $student)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($student->user_id),
            ],
            'password' => ['nullable', 'string', 'min:6', 'confirmed'],
            'student_code' => [
                'required',
                'string',
                'max:50',
                Rule::unique('students', 'student_code')->ignore($student->id),
            ],
            'class_id' => ['nullable', 'exists:classes,id'],
            'date_of_birth' => ['nullable', 'date'],
            'gender' => ['nullable', 'string', 'max:20'],
            'phone' => ['nullable', 'string', 'max:30'],
            'address' => ['nullable', 'string', 'max:255'],
        ]);

        DB::transaction(function () use ($student, $data) {
            $user = $student->user;
            $user->name = $data['name'];
            $user->email = $data['email'];
            if (! empty($data['password'])) {
                $user->password = Hash::make($data['password']);
            }
            $user->save();

            $student->update([
                'class_id' => $data['class_id'] ?? null,
                'student_code' => $data['student_code'],
                'date_of_birth' => $data['date_of_birth'] ?? null,
                'gender' => $data['gender'] ?? null,
                'phone' => $data['phone'] ?? null,
                'address' => $data['address'] ?? null,
            ]);
        });

        return redirect()->route('admin.students.index')->with('status', 'Student updated successfully.');
    }

    public function destroy(Student $student)
    {
        DB::transaction(function () use ($student) {
            $user = $student->user;
            if ($user) {
                $user->delete();
            } else {
                $student->delete();
            }
        });

        return redirect()->route('admin.students.index')->with('status', 'Student deleted successfully.');
    }

    public function export()
    {
        $students = Student::with(['user', 'classroom'])
            ->orderBy('student_code')
            ->get();

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Students');
        $sheet->fromArray([
            ['Student Code', 'Name', 'Email', 'Class Code', 'Class Name', 'Gender', 'Date of Birth', 'Phone', 'Address'],
        ], null, 'A1');

        $row = 2;
        foreach ($students as $student) {
            $sheet->fromArray([
                $student->student_code,
                $student->user?->name,
                $student->user?->email,
                $student->classroom?->code,
                $student->classroom?->name,
                $student->gender,
                $student->date_of_birth?->format('Y-m-d'),
                $student->phone,
                $student->address,
            ], null, 'A' . $row);
            $row++;
        }

        $writer = new Xlsx($spreadsheet);
        $filename = 'students.xlsx';

        return response()->streamDownload(function () use ($writer) {
            $writer->save('php://output');
        }, $filename, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }

    public function import(Request $request)
    {
        $data = $request->validate([
            'file' => ['required', 'file', 'mimes:xlsx,xls'],
        ]);

        $classes = SchoolClass::all()->keyBy('code');

        $spreadsheet = IOFactory::load($data['file']->getRealPath());
        $rows = $spreadsheet->getActiveSheet()->toArray(null, true, true, true);

        $created = 0;
        $updated = 0;
        $skipped = 0;

        DB::transaction(function () use ($rows, $classes, &$created, &$updated, &$skipped) {
            foreach ($rows as $index => $row) {
                if ($index === 1) {
                    continue;
                }

                $studentCode = trim((string) ($row['A'] ?? ''));
                $name = trim((string) ($row['B'] ?? ''));
                $email = trim((string) ($row['C'] ?? ''));
                $classCode = trim((string) ($row['D'] ?? ''));
                $gender = trim((string) ($row['F'] ?? '')) ?: null;
                $dob = trim((string) ($row['G'] ?? '')) ?: null;
                $phone = trim((string) ($row['H'] ?? '')) ?: null;
                $address = trim((string) ($row['I'] ?? '')) ?: null;

                if ($studentCode === '' || $name === '' || $email === '') {
                    $skipped++;
                    continue;
                }

                $classId = $classCode !== '' && $classes->has($classCode)
                    ? $classes->get($classCode)->id
                    : null;

                $student = Student::where('student_code', $studentCode)->first();
                $existingUser = User::where('email', $email)->first();

                if ($student) {
                    $user = $student->user;
                    if ($existingUser && $existingUser->id !== $user->id) {
                        $skipped++;
                        continue;
                    }

                    $user->update([
                        'name' => $name,
                        'email' => $email,
                    ]);

                    $student->update([
                        'class_id' => $classId,
                        'gender' => $gender,
                        'date_of_birth' => $dob ?: null,
                        'phone' => $phone,
                        'address' => $address,
                    ]);

                    $updated++;
                    continue;
                }

                if ($existingUser) {
                    $skipped++;
                    continue;
                }

                $user = User::create([
                    'name' => $name,
                    'email' => $email,
                    'password' => Hash::make('password'),
                    'role' => User::ROLE_STUDENT,
                ]);

                Student::create([
                    'user_id' => $user->id,
                    'class_id' => $classId,
                    'student_code' => $studentCode,
                    'gender' => $gender,
                    'date_of_birth' => $dob ?: null,
                    'phone' => $phone,
                    'address' => $address,
                ]);

                $created++;
            }
        });

        return redirect()
            ->route('admin.students.index')
            ->with('status', "Import done. Created: {$created}, Updated: {$updated}, Skipped: {$skipped}.");
    }
}
