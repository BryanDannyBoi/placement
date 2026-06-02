<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Application;
use App\Models\Job;
use App\Models\StudentProfile;
use Illuminate\Support\Facades\Auth;

class ApplicationController extends Controller
{
    // =========================================
    // STUDENT APPLY FOR JOB
    // =========================================
    public function apply($jobId)
    {
        $user = Auth::user();

        $job = Job::findOrFail($jobId);

        $profile = StudentProfile::where('user_id', $user->id)->first();

        if (!$profile) {
            return redirect()->back()->with(
                'error',
                'Please complete your student profile first.'
            );
        }

        if ($profile->cgpa === null) {
            return redirect()->back()->with(
                'error',
                'Please add your CGPA before applying.'
            );
        }

        if ($profile->cgpa < $job->eligibility_cgpa) {
            return redirect()->back()->with(
                'error',
                'You are not eligible for this job. Required CGPA is ' . $job->eligibility_cgpa
            );
        }

        $alreadyApplied = Application::where('user_id', $user->id)
            ->where('job_id', $jobId)
            ->exists();

        if ($alreadyApplied) {
            return redirect()->back()->with(
                'error',
                'You have already applied for this job.'
            );
        }

        Application::create([
            'user_id' => $user->id,
            'job_id'  => $jobId,
            'status'  => 'pending',
        ]);

        return redirect()->back()->with(
            'success',
            'Application submitted successfully.'
        );
    }

    // =========================================
    // STUDENT - MY APPLICATIONS
    // =========================================
  public function myApplications()
{
    $applications = Application::with(['job.company', 'interview'])
        ->where('user_id', auth()->id())
        ->latest()
        ->paginate(5);

    return view('applications.my-applications', compact('applications'));
}

    // =========================================
    // ADMIN - VIEW APPLICATIONS
    // =========================================
    public function adminIndex()
    {
        $applications = Application::with(['user', 'job.company'])
            ->latest()
            ->paginate(10);

        return view('admin.applications.index', compact('applications'));
    }

    // =========================================
    // ACCEPT APPLICATION
    // =========================================
    public function accept($id)
    {
        $application = Application::findOrFail($id);
        $application->status = 'accepted';
        $application->save();

        return redirect()->back()->with(
            'success',
            'Application accepted successfully.'
        );
    }

    // =========================================
    // REJECT APPLICATION
    // =========================================
    public function reject($id)
    {
        $application = Application::findOrFail($id);
        $application->status = 'rejected';
        $application->save();

        return redirect()->back()->with(
            'success',
            'Application rejected successfully.'
        );
    }

    // =========================================
    // STUDENT - WITHDRAW APPLICATION (NEW)
    // =========================================
    public function withdraw($id)
    {
        $application = Application::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        // prevent withdrawal after final decision
        if (in_array($application->status, ['accepted', 'rejected'])) {
            return redirect()->back()->with(
                'error',
                'You cannot withdraw this application now.'
            );
        }

        $application->status = 'withdrawn';
        $application->save();

        return redirect()->back()->with(
            'success',
            'Application withdrawn successfully.'
        );
    }
}