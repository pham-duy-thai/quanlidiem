<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ScoreHistory;

class ScoreHistoryController extends Controller
{
    public function index()
    {
        $histories = ScoreHistory::with(['score.student.user', 'score.exam.subject', 'changer'])
            ->orderByDesc('id')
            ->get();

        return view('admin.score_histories.index', compact('histories'));
    }
}
