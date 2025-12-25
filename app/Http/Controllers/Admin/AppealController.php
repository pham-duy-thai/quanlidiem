<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Appeal;
use Illuminate\Http\Request;

class AppealController extends Controller
{
    public function index()
    {
        $appeals = Appeal::with(['student.user', 'score.exam.subject'])
            ->orderByDesc('id')
            ->get();

        return view('admin.appeals.index', compact('appeals'));
    }

    public function edit(Appeal $appeal)
    {
        $appeal->load(['student.user', 'score.exam.subject']);

        return view('admin.appeals.edit', compact('appeal'));
    }

    public function update(Request $request, Appeal $appeal)
    {
        $data = $request->validate([
            'status' => ['required', 'string', 'max:30'],
            'response' => ['nullable', 'string', 'max:1000'],
        ]);

        $appeal->update([
            'status' => $data['status'],
            'response' => $data['response'],
            'resolved_by' => $request->user()->id,
            'resolved_at' => now(),
        ]);

        return redirect()->route('admin.appeals.index')->with('status', 'Appeal updated successfully.');
    }
}
