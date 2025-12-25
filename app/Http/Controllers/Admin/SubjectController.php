<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Subject;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class SubjectController extends Controller
{
    public function index()
    {
        $subjects = Subject::orderByDesc('id')->get();

        return view('admin.subjects.index', compact('subjects'));
    }

    public function create()
    {
        return view('admin.subjects.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'code' => ['required', 'string', 'max:50', 'unique:subjects,code'],
            'name' => ['required', 'string', 'max:255'],
            'credits' => ['required', 'integer', 'min:1', 'max:20'],
        ]);

        Subject::create($data);

        return redirect()->route('admin.subjects.index')->with('status', 'Subject created successfully.');
    }

    public function edit(Subject $subject)
    {
        return view('admin.subjects.edit', compact('subject'));
    }

    public function update(Request $request, Subject $subject)
    {
        $data = $request->validate([
            'code' => [
                'required',
                'string',
                'max:50',
                Rule::unique('subjects', 'code')->ignore($subject->id),
            ],
            'name' => ['required', 'string', 'max:255'],
            'credits' => ['required', 'integer', 'min:1', 'max:20'],
        ]);

        $subject->update($data);

        return redirect()->route('admin.subjects.index')->with('status', 'Subject updated successfully.');
    }

    public function destroy(Subject $subject)
    {
        $subject->delete();

        return redirect()->route('admin.subjects.index')->with('status', 'Subject deleted successfully.');
    }

    public function export()
    {
        $subjects = Subject::orderBy('code')->get();

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Subjects');
        $sheet->fromArray([
            ['Code', 'Name', 'Credits'],
        ], null, 'A1');

        $row = 2;
        foreach ($subjects as $subject) {
            $sheet->fromArray([
                $subject->code,
                $subject->name,
                $subject->credits,
            ], null, 'A' . $row);
            $row++;
        }

        $writer = new Xlsx($spreadsheet);
        $filename = 'subjects.xlsx';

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
            $credits = (int) ($row['C'] ?? 0);

            if ($code === '' || $name === '' || $credits <= 0) {
                $skipped++;
                continue;
            }

            $subject = Subject::where('code', $code)->first();
            if ($subject) {
                $subject->update([
                    'name' => $name,
                    'credits' => $credits,
                ]);
                $updated++;
                continue;
            }

            Subject::create([
                'code' => $code,
                'name' => $name,
                'credits' => $credits,
            ]);
            $created++;
        }

        return redirect()
            ->route('admin.subjects.index')
            ->with('status', "Import done. Created: {$created}, Updated: {$updated}, Skipped: {$skipped}.");
    }
}
