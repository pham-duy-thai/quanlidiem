<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GradingRule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class GradingRuleController extends Controller
{
    public function index()
    {
        $rules = GradingRule::orderByDesc('id')->get();

        return view('admin.grading_rules.index', compact('rules'));
    }

    public function create()
    {
        return view('admin.grading_rules.create');
    }

    public function store(Request $request)
    {
        $data = $this->validateRule($request);

        DB::transaction(function () use ($data) {
            if ($data['is_active']) {
                GradingRule::query()->where('is_active', true)->update(['is_active' => false]);
            }

            GradingRule::create($data);
        });

        return redirect()->route('admin.grading-rules.index')->with('status', 'Grading rule created.');
    }

    public function edit(GradingRule $gradingRule)
    {
        return view('admin.grading_rules.edit', compact('gradingRule'));
    }

    public function update(Request $request, GradingRule $gradingRule)
    {
        $data = $this->validateRule($request);

        DB::transaction(function () use ($data, $gradingRule) {
            if ($data['is_active']) {
                GradingRule::query()
                    ->where('is_active', true)
                    ->where('id', '!=', $gradingRule->id)
                    ->update(['is_active' => false]);
            }

            $gradingRule->update($data);
        });

        return redirect()->route('admin.grading-rules.index')->with('status', 'Grading rule updated.');
    }

    public function destroy(GradingRule $gradingRule)
    {
        if ($gradingRule->is_active) {
            return back()->withErrors(['rule' => 'Cannot delete an active grading rule.']);
        }

        $gradingRule->delete();

        return redirect()->route('admin.grading-rules.index')->with('status', 'Grading rule deleted.');
    }

    private function validateRule(Request $request): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'midterm_weight' => ['required', 'numeric', 'min:0', 'max:100'],
            'final_weight' => ['required', 'numeric', 'min:0', 'max:100'],
            'grade_a_min' => ['required', 'numeric', 'min:0', 'max:10'],
            'grade_b_min' => ['required', 'numeric', 'min:0', 'max:10'],
            'grade_c_min' => ['required', 'numeric', 'min:0', 'max:10'],
            'grade_d_min' => ['required', 'numeric', 'min:0', 'max:10'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $midtermWeight = (float) $data['midterm_weight'];
        $finalWeight = (float) $data['final_weight'];
        if ($midtermWeight > 1 || $finalWeight > 1) {
            $midtermWeight = $midtermWeight / 100;
            $finalWeight = $finalWeight / 100;
        }

        if (($midtermWeight + $finalWeight) <= 0) {
            throw ValidationException::withMessages([
                'midterm_weight' => 'Total weight must be greater than 0.',
            ]);
        }

        $data['midterm_weight'] = round($midtermWeight, 2);
        $data['final_weight'] = round($finalWeight, 2);
        $data['is_active'] = (bool) ($data['is_active'] ?? false);

        if (
            $data['grade_a_min'] < $data['grade_b_min']
            || $data['grade_b_min'] < $data['grade_c_min']
            || $data['grade_c_min'] < $data['grade_d_min']
        ) {
            throw ValidationException::withMessages([
                'grade_a_min' => 'Grade thresholds must be in descending order.',
            ]);
        }

        return $data;
    }
}
