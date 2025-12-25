<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Appeal;
use App\Models\Score;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AppealController extends Controller
{
    public function index(Request $request)
    {
        $student = $request->user()?->student;
        if (! $student) {
            abort(403);
        }

        $appeals = Appeal::with(['score.exam.subject'])
            ->where('student_id', $student->id)
            ->orderByDesc('id')
            ->get();

        return view('student.appeals.index', compact('appeals'));
    }

    public function create(Request $request)
    {
        $student = $request->user()?->student;
        if (! $student) {
            abort(403);
        }

        $scores = Score::with(['exam.subject'])
            ->where('student_id', $student->id)
            ->orderByDesc('id')
            ->get();

        return view('student.appeals.create', compact('scores'));
    }

    public function store(Request $request)
    {
        $student = $request->user()?->student;
        if (! $student) {
            abort(403);
        }

        $data = $request->validate([
            'score_id' => [
                'required',
                Rule::exists('scores', 'id')->where('student_id', $student->id),
            ],
            'reason' => ['required', 'string', 'max:1000'],
        ]);

        $exists = Appeal::where('score_id', $data['score_id'])
            ->where('status', 'pending')
            ->exists();

        if ($exists) {
            return back()->withErrors(['score_id' => 'You already submitted an appeal for this score.']);
        }

        Appeal::create([
            'score_id' => $data['score_id'],
            'student_id' => $student->id,
            'reason' => $data['reason'],
            'status' => 'pending',
        ]);

        return redirect()->route('student.appeals.index')->with('status', 'Appeal submitted successfully.');
    }
}
