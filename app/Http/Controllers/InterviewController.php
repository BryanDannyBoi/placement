<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Interview;
use App\Models\Application;
use App\Models\Notification;
use App\Models\User;
use Carbon\Carbon;

class InterviewController extends Controller
{
    // =========================================
    // ADMIN - SHOW CREATE FORM
    // =========================================
    public function create()
    {
        $jobs = \App\Models\Job::with('company')->get();

        return view('admin.interviews.create', compact('jobs'));
    }

    // =========================================
    // ADMIN - STORE INTERVIEW
    // =========================================
    public function store(Request $request)
    {
        $request->validate([
            'job_id'          => 'required|exists:jobs,id',
            'company_name'    => 'required|string',
            'job_title'       => 'required|string',
            'interview_date'  => 'required|date',
            'interview_time'  => 'required',
            'mode'            => 'required|string',
            'location'        => 'required|string',
            'notes'           => 'nullable|string',
        ]);

        $interview = Interview::create([
            'job_id'         => $request->job_id,
            'company_name'   => $request->company_name,
            'job_title'      => $request->job_title,
            'interview_date' => $request->interview_date,
            'interview_time' => $request->interview_time,
            'mode'           => $request->mode,
            'location'       => $request->location,
            'notes'          => $request->notes,
        ]);

        $acceptedStudentIds = Application::where('job_id', $request->job_id)
            ->where('status', 'accepted')
            ->pluck('user_id');

        $students = User::whereIn('id', $acceptedStudentIds)->get();

        $formattedDate = Carbon::parse($request->interview_date)->format('d M Y');
        $formattedTime = Carbon::parse($request->interview_time)->format('h:i A');

        foreach ($students as $student) {

            Notification::create([
                'student_id' => $student->id,
                'subject' => 'Interview Scheduled - ' . $request->job_title,
                'message' =>
                    "Dear {$student->name},\n\n" .
                    "Congratulations! Your interview has been scheduled successfully.\n\n" .
                    "Company: {$request->company_name}\n" .
                    "Job Title: {$request->job_title}\n" .
                    "Date: {$formattedDate}\n" .
                    "Time: {$formattedTime}\n" .
                    "Mode: {$request->mode}\n" .
                    "Location: {$request->location}\n\n" .
                    "Notes:\n" .
                    ($request->notes ?: 'No additional instructions.') .
                    "\n\nBest Regards,\nPlacement Cell",
            ]);
        }

        return redirect('/admin/interviews/create')
            ->with('success', 'Interview scheduled successfully and notifications sent.');
    }

    // =========================================
    // ADMIN - VIEW INTERVIEWS
    // =========================================
    public function indexAdmin()
    {
        $interviews = Interview::latest()->get();

        return view('admin.interviews.index', compact('interviews'));
    }

    // =========================================
    // STUDENT - VIEW INTERVIEWS
    // =========================================
    public function studentView()
    {
        $userId = auth()->id();

        $jobIds = Application::where('user_id', $userId)
            ->pluck('job_id');

        $interviews = Interview::whereIn('job_id', $jobIds)
            ->orderBy('interview_date', 'asc')
            ->get();

        return view('student.interviews.index', compact('interviews'));
    }

    // =========================================
    // GET INTERVIEW DETAILS (AJAX)
    // =========================================
    public function getInterviewDetails($jobId)
    {
        $interview = Interview::where('job_id', $jobId)
            ->latest()
            ->first();

        if (!$interview) {
            return response()->json(['success' => false]);
        }

        return response()->json([
            'success' => true,
            'interview' => [
                'interview_date' => Carbon::parse($interview->interview_date)->format('d M Y'),
                'interview_time' => Carbon::parse($interview->interview_time)->format('h:i A'),
                'mode' => $interview->mode,
                'location' => $interview->location,
                'notes' => $interview->notes,
                'feedback' => $interview->feedback ?? null,
                'rating' => $interview->rating ?? null,
            ]
        ]);
    }

    // =========================================
// SHOW FEEDBACK FORM
// =========================================
public function showFeedbackForm($id)
{
    $interview = Interview::findOrFail($id);

    return view('admin.interviews.feedback', compact('interview'));
}

    // =========================================
    // ⭐ FEEDBACK FEATURE (NEW ONLY)
    // =========================================
    public function addFeedback(Request $request, $id)
    {
        $request->validate([
            'feedback' => 'nullable|string',
            'rating'   => 'nullable|integer|min:1|max:5'
        ]);

        $interview = Interview::findOrFail($id);

        $interview->update([
            'feedback' => $request->feedback,
            'rating'    => $request->rating
        ]);

        return back()->with('success', 'Feedback submitted successfully!');
    }

    // =========================================
    // DELETE INTERVIEW
    // =========================================
    public function destroy($id)
    {
        $interview = Interview::findOrFail($id);
        $interview->delete();

        return back()->with('success', 'Interview deleted successfully.');
    }
}