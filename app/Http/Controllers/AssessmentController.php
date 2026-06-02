<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Assessment;
use App\Models\AssessmentResult; // ✅ NEW ADDED
use Illuminate\Support\Facades\Auth; // ✅ NEW ADDED

class AssessmentController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | 📌 STUDENT SIDE (UNCHANGED)
    |--------------------------------------------------------------------------
    */

    // Main page
    public function index()
    {
        return view('student.assessments.index');
    }

    // Aptitude test
    public function aptitude()
    {
        $questions = Assessment::where('type', 'aptitude')->get();

        return view('student.assessments.test', compact('questions'))
            ->with('type', 'aptitude');
    }

    // Technical test
    public function technical()
    {
        $questions = Assessment::where('type', 'technical')->get();

        return view('student.assessments.test', compact('questions'))
            ->with('type', 'technical');
    }

    // Logical test
    public function logical()
    {
        $questions = Assessment::where('type', 'logical')->get();

        return view('student.assessments.test', compact('questions'))
            ->with('type', 'logical');
    }

    // Submit test (UPDATED ONLY - SAFE ADDITION)
    public function submit(Request $request)
    {
        $score = 0;
        $total = 0;

        if ($request->has('answers')) {
            foreach ($request->answers as $question_id => $answer) {

                $question = Assessment::find($question_id);

                if ($question) {
                    $total++;

                    if ($question->correct_answer == $answer) {
                        $score++;
                    }
                }
            }
        }

        // ✅ SAVE RESULT IN DATABASE (NEW ADDITION)
        AssessmentResult::create([
            'user_id' => Auth::id(),
            'type' => $request->type ?? 'unknown',
            'score' => $score,
            'total' => $total
        ]);

        return view('student.assessments.result', compact('score', 'total'));
    }

    /*
    |--------------------------------------------------------------------------
    | 🧠 ADMIN SIDE (UNCHANGED)
    |--------------------------------------------------------------------------
    */

    // Admin index page
    public function adminIndex()
    {
        $questions = Assessment::latest()->get();

        return view('admin.assessments.index', compact('questions'));
    }

    // Store question
    public function store(Request $request)
    {
        $request->validate([
            'type' => 'required',
            'question' => 'required',
            'option_a' => 'required',
            'option_b' => 'required',
            'option_c' => 'required',
            'option_d' => 'required',
            'correct_answer' => 'required'
        ]);

        Assessment::create([
            'type' => $request->type,
            'question' => $request->question,
            'option_a' => $request->option_a,
            'option_b' => $request->option_b,
            'option_c' => $request->option_c,
            'option_d' => $request->option_d,
            'correct_answer' => $request->correct_answer
        ]);

        return back()->with('success', 'Question added successfully!');
    }

    // Show edit form
    public function edit($id)
    {
        $question = Assessment::findOrFail($id);

        return view('admin.assessments.edit', compact('question'));
    }

    // Update question
    public function update(Request $request, $id)
    {
        $request->validate([
            'type' => 'required',
            'question' => 'required',
            'option_a' => 'required',
            'option_b' => 'required',
            'option_c' => 'required',
            'option_d' => 'required',
            'correct_answer' => 'required'
        ]);

        $question = Assessment::findOrFail($id);

        $question->update([
            'type' => $request->type,
            'question' => $request->question,
            'option_a' => $request->option_a,
            'option_b' => $request->option_b,
            'option_c' => $request->option_c,
            'option_d' => $request->option_d,
            'correct_answer' => $request->correct_answer
        ]);

        return redirect()->route('admin.assessments')
            ->with('success', 'Question updated successfully!');
    }

    // Delete question
    public function destroy($id)
    {
        $question = Assessment::findOrFail($id);
        $question->delete();

        return back()->with('success', 'Question deleted successfully!');
    }
}