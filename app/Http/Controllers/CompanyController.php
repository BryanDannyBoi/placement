<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;
use App\Models\Company;
use App\Models\Job;
use App\Models\Application;
use App\Models\Interview;

class CompanyController extends Controller
{
    public function index()
    {
        $companies = Company::all();
        return view('companies.index', compact('companies'));
    }

    public function create()
    {
        return view('companies.create');
    }

   public function store(Request $request)
{
    $request->validate([
        'name' => 'required',
        'email' => 'required|email',
        'location' => 'required',
        'description' => 'nullable',
    ]);

    Company::create($request->all());

    return redirect()->route('companies.index')
        ->with('success', 'Company added successfully.');
}

    public function edit(Company $company)
    {
        return view('companies.edit', compact('company'));
    }
   public function stats($id)
{
    $company = Company::findOrFail($id);

    // Total jobs posted
    $jobs = Job::where('company_id', $company->id)->get();
    $jobIds = $jobs->pluck('id');

    $totalJobs = $jobs->count();

    $totalApplications = Application::whereIn('job_id', $jobIds)->count();

    $acceptedStudents = Application::whereIn('job_id', $jobIds)
        ->where('status', 'accepted')
        ->count();

    $rejectedStudents = Application::whereIn('job_id', $jobIds)
        ->where('status', 'rejected')
        ->count();

    $pendingStudents = Application::whereIn('job_id', $jobIds)
        ->where('status', 'pending')
        ->count();

    // Job-wise stats
    $jobStats = [];

    foreach ($jobs as $job) {
        $jobStats[] = [
            'title' => $job->title,

            'applications' => Application::where('job_id', $job->id)->count(),

            'selected' => Application::where('job_id', $job->id)
                ->where('status', 'accepted')
                ->count(),

            'rejected' => Application::where('job_id', $job->id)
                ->where('status', 'rejected')
                ->count(),

            'pending' => Application::where('job_id', $job->id)
                ->where('status', 'pending')
                ->count(),

            // Assuming interview table stores job_id
            'interviews' => Interview::where('job_id', $job->id)->count(),
        ];
    }

    return view('companies.stats', compact(
        'company',
        'totalJobs',
        'totalApplications',
        'acceptedStudents',
        'rejectedStudents',
        'pendingStudents',
        'jobStats'
    ));
}
    public function update(Request $request, Company $company)
    {
        $company->update($request->all());

        return redirect()->route('companies.index')
            ->with('success', 'Company updated successfully');
    }

    public function destroy(Company $company)
    {
        $company->delete();

        return redirect()->route('companies.index')
            ->with('success', 'Company deleted successfully');
    }
}