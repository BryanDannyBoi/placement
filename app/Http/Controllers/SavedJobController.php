<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SavedJob;
use App\Models\Job;
use Illuminate\Support\Facades\Auth;

class SavedJobController extends Controller
{
    // SAVE JOB
    public function save(Job $job)
    {
        SavedJob::firstOrCreate([
            'user_id' => Auth::id(),
            'job_id' => $job->id
        ]);

        return back()->with('success', 'Job saved successfully');
    }

    // UNSAVE JOB
    public function unsave(Job $job)
    {
        SavedJob::where('user_id', Auth::id())
            ->where('job_id', $job->id)
            ->delete();

        return back()->with('success', 'Job removed from saved list');
    }

    // VIEW SAVED JOBS
    public function index()
    {
        $savedJobs = SavedJob::with('job.company')
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('jobs.saved-jobs', compact('savedJobs'));
    }
}