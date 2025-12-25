<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SchoolClass;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class SchoolClassController extends Controller
{
    public function index()
    {
        $classes = SchoolClass::orderByDesc('id')->get();

        return view('admin.classes.index', compact('classes'));
    }

    public function create()
    {
        return view('admin.classes.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'code' => ['required', 'string', 'max:50', 'unique:classes,code'],
            'name' => ['required', 'string', 'max:255'],
            'academic_year' => ['nullable', 'string', 'max:20'],
        ]);

        SchoolClass::create($data);

        return redirect()->route('admin.classes.index')->with('status', 'Class created successfully.');
    }

    public function edit(SchoolClass $class)
    {
        return view('admin.classes.edit', ['class' => $class]);
    }

    public function update(Request $request, SchoolClass $class)
    {
        $data = $request->validate([
            'code' => [
                'required',
                'string',
                'max:50',
                Rule::unique('classes', 'code')->ignore($class->id),
            ],
            'name' => ['required', 'string', 'max:255'],
            'academic_year' => ['nullable', 'string', 'max:20'],
        ]);

        $class->update($data);

        return redirect()->route('admin.classes.index')->with('status', 'Class updated successfully.');
    }

    public function destroy(SchoolClass $class)
    {
        $class->delete();

        return redirect()->route('admin.classes.index')->with('status', 'Class deleted successfully.');
    }

    public function export()
    {
        $classes = SchoolClass::orderBy('code')->get();

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Classes');
        $sheet->fromArray([
            ['Code', 'Name', 'Academic Year'],
        ], null, 'A1');

        $row = 2;
        foreach ($classes as $class) {
            $sheet->fromArray([
                $class->code,
                $class->name,
                $class->academic_year,
            ], null, 'A' . $row);
            $row++;
        }

        $writer = new Xlsx($spreadsheet);
        $filename = 'classes.xlsx';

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

        foreach ($rows as $index => $row) {
            if ($index === 1) {
                continue;
            }

            $code = trim((string) ($row['A'] ?? ''));
            $name = trim((string) ($row['B'] ?? ''));
            $year = trim((string) ($row['C'] ?? '')) ?: null;

            if ($code === '' || $name === '') {
                $skipped++;
                continue;
            }

            $class = SchoolClass::where('code', $code)->first();
            if ($class) {
                $class->update([
                    'name' => $name,
                    'academic_year' => $year,
                ]);
                $updated++;
                continue;
            }

            SchoolClass::create([
                'code' => $code,
                'name' => $name,
                'academic_year' => $year,
            ]);
            $created++;
        }

        return redirect()
            ->route('admin.classes.index')
            ->with('status', "Import done. Created: {$created}, Updated: {$updated}, Skipped: {$skipped}.");
    }
}
