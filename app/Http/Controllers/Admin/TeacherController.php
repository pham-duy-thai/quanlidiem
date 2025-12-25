<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Teacher;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class TeacherController extends Controller
{
    public function index()
    {
        $teachers = Teacher::with('user')->orderByDesc('id')->get();

        return view('admin.teachers.index', compact('teachers'));
    }

    public function create()
    {
        return view('admin.teachers.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
            'teacher_code' => ['required', 'string', 'max:50', 'unique:teachers,teacher_code'],
            'department' => ['nullable', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30'],
        ]);

        DB::transaction(function () use ($data) {
            $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => Hash::make($data['password']),
                'role' => User::ROLE_TEACHER,
            ]);

            Teacher::create([
                'user_id' => $user->id,
                'teacher_code' => $data['teacher_code'],
                'department' => $data['department'] ?? null,
                'phone' => $data['phone'] ?? null,
            ]);
        });

        return redirect()->route('admin.teachers.index')->with('status', 'Teacher created successfully.');
    }

    public function edit(Teacher $teacher)
    {
        $teacher->load('user');

        return view('admin.teachers.edit', compact('teacher'));
    }

    public function update(Request $request, Teacher $teacher)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($teacher->user_id),
            ],
            'password' => ['nullable', 'string', 'min:6', 'confirmed'],
            'teacher_code' => [
                'required',
                'string',
                'max:50',
                Rule::unique('teachers', 'teacher_code')->ignore($teacher->id),
            ],
            'department' => ['nullable', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30'],
        ]);

        DB::transaction(function () use ($teacher, $data) {
            $user = $teacher->user;
            $user->name = $data['name'];
            $user->email = $data['email'];
            if (! empty($data['password'])) {
                $user->password = Hash::make($data['password']);
            }
            $user->save();

            $teacher->update([
                'teacher_code' => $data['teacher_code'],
                'department' => $data['department'] ?? null,
                'phone' => $data['phone'] ?? null,
            ]);
        });

        return redirect()->route('admin.teachers.index')->with('status', 'Teacher updated successfully.');
    }

    public function destroy(Teacher $teacher)
    {
        DB::transaction(function () use ($teacher) {
            $user = $teacher->user;
            if ($user) {
                $user->delete();
            } else {
                $teacher->delete();
            }
        });

        return redirect()->route('admin.teachers.index')->with('status', 'Teacher deleted successfully.');
    }

    public function export()
    {
        $teachers = Teacher::with('user')->orderBy('teacher_code')->get();

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Teachers');
        $sheet->fromArray([
            ['Teacher Code', 'Name', 'Email', 'Department', 'Phone'],
        ], null, 'A1');

        $row = 2;
        foreach ($teachers as $teacher) {
            $sheet->fromArray([
                $teacher->teacher_code,
                $teacher->user?->name,
                $teacher->user?->email,
                $teacher->department,
                $teacher->phone,
            ], null, 'A' . $row);
            $row++;
        }

        $writer = new Xlsx($spreadsheet);
        $filename = 'teachers.xlsx';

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

        $spreadsheet = IOFactory::load($data['file']->getRealPath());
        $rows = $spreadsheet->getActiveSheet()->toArray(null, true, true, true);

        $created = 0;
        $updated = 0;
        $skipped = 0;

        DB::transaction(function () use ($rows, &$created, &$updated, &$skipped) {
            foreach ($rows as $index => $row) {
                if ($index === 1) {
                    continue;
                }

                $teacherCode = trim((string) ($row['A'] ?? ''));
                $name = trim((string) ($row['B'] ?? ''));
                $email = trim((string) ($row['C'] ?? ''));
                $department = trim((string) ($row['D'] ?? '')) ?: null;
                $phone = trim((string) ($row['E'] ?? '')) ?: null;

                if ($teacherCode === '' || $name === '' || $email === '') {
                    $skipped++;
                    continue;
                }

                $teacher = Teacher::where('teacher_code', $teacherCode)->first();
                $existingUser = User::where('email', $email)->first();

                if ($teacher) {
                    $user = $teacher->user;
                    if ($existingUser && $existingUser->id !== $user->id) {
                        $skipped++;
                        continue;
                    }

                    $user->update([
                        'name' => $name,
                        'email' => $email,
                    ]);

                    $teacher->update([
                        'department' => $department,
                        'phone' => $phone,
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
                    'role' => User::ROLE_TEACHER,
                ]);

                Teacher::create([
                    'user_id' => $user->id,
                    'teacher_code' => $teacherCode,
                    'department' => $department,
                    'phone' => $phone,
                ]);

                $created++;
            }
        });

        return redirect()
            ->route('admin.teachers.index')
            ->with('status', "Import done. Created: {$created}, Updated: {$updated}, Skipped: {$skipped}.");
    }
}
