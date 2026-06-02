<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Notification;

use Illuminate\Http\Request;
use App\Models\Job;
use App\Models\Company;

class JobController extends Controller
{
    // =========================================
    // ADMIN - VIEW ALL JOBS
    // =========================================
    public function index()
    {
        $jobs = Job::with('company')
            ->latest()
            ->paginate(5);

        return view('jobs.index', compact('jobs'));
    }

    // =========================================
    // ADMIN - SHOW CREATE FORM
    // =========================================
    public function create()
    {
        $companies = Company::all();

        return view('jobs.create', compact('companies'));
    }

    // =========================================
    // ADMIN - STORE JOB
    // =========================================
    public function store(Request $request)
    {
        $request->validate([

            'company_id'       => 'required|exists:companies,id',

            'title'            => 'required|string|max:255',

            'location'         => 'required|string|max:255',

            'eligibility_cgpa' => 'required|numeric|min:0|max:10',

            'salary'           => 'nullable|string|max:255',

            'description'      => 'nullable|string',

            'last_date'        => 'required|date',

        ]);

        // ✅ CREATE JOB
        $job = Job::create([

            'company_id'       => $request->company_id,

            'title'            => $request->title,

            'location'         => $request->location,

            'eligibility_cgpa' => $request->eligibility_cgpa,

            'salary'           => $request->salary,

            'description'      => $request->description,

            'last_date'        => $request->last_date,

        ]);

        // ✅ LOAD COMPANY
        $job->load('company');

        // ✅ GET ALL STUDENTS
        $students = User::where('role', 'student')->get();

        // ✅ SEND NOTIFICATION TO ALL STUDENTS
        foreach ($students as $student) {

            Notification::create([

                'student_id' => $student->id,

                'subject' => 'New Job Posted',

                'message' =>
                    "A new job has been posted.\n\n" .

                    "Job Title: {$job->title}\n" .

                    "Company: {$job->company->name}\n" .

                    "Location: {$job->location}\n" .

                    "Eligibility CGPA: {$job->eligibility_cgpa}\n" .

                    "Last Date: {$job->last_date}",

                'is_read' => false,

            ]);
        }

        return redirect()
            ->route('jobs.index')
            ->with('success', 'Job created successfully.');
    }

    // =========================================
    // ADMIN - EDIT JOB FORM
    // =========================================
    public function edit(Job $job)
    {
        $companies = Company::all();

        return view('jobs.edit', compact('job', 'companies'));
    }

    // =========================================
    // ADMIN - UPDATE JOB
    // =========================================
    public function update(Request $request, Job $job)
    {
        $request->validate([

            'company_id'       => 'required|exists:companies,id',

            'title'            => 'required|string|max:255',

            'location'         => 'required|string|max:255',

            'eligibility_cgpa' => 'required|numeric|min:0|max:10',

            'salary'           => 'nullable|string|max:255',

            'description'      => 'nullable|string',

            'last_date'        => 'required|date',

        ]);

        $job->update([

            'company_id'       => $request->company_id,

            'title'            => $request->title,

            'location'         => $request->location,

            'eligibility_cgpa' => $request->eligibility_cgpa,

            'salary'           => $request->salary,

            'description'      => $request->description,

            'last_date'        => $request->last_date,

        ]);

        return redirect()
            ->route('jobs.index')
            ->with('success', 'Job updated successfully.');
    }

    // =========================================
    // ADMIN - DELETE JOB
    // =========================================
    public function destroy(Job $job)
    {
        $job->delete();

        return redirect()
            ->route('jobs.index')
            ->with('success', 'Job deleted successfully.');
    }

    // =========================================
    // STUDENT - VIEW AVAILABLE JOBS
    // =========================================
    // =========================================
// STUDENT - VIEW AVAILABLE JOBS
// =========================================
public function studentJobs(Request $request)
{
    $search = $request->search;

    $filter = $request->filter;

    $jobs = Job::with('company')

        ->when($search, function ($query) use ($search, $filter) {

            // ALL FILTER
            if ($filter == 'all' || !$filter) {

                $query->where(function ($q) use ($search) {

                    $q->where('title', 'LIKE', "%{$search}%")
                      ->orWhere('location', 'LIKE', "%{$search}%")
                      ->orWhere('salary', 'LIKE', "%{$search}%")
                      ->orWhere('eligibility_cgpa', 'LIKE', "%{$search}%")
                      ->orWhereHas('company', function ($company) use ($search) {

                          $company->where('name', 'LIKE', "%{$search}%");

                      });

                });

            }

            // TITLE FILTER
            elseif ($filter == 'title') {

                $query->where('title', 'LIKE', "%{$search}%");

            }

            // COMPANY FILTER
            elseif ($filter == 'company') {

                $query->whereHas('company', function ($company) use ($search) {

                    $company->where('name', 'LIKE', "%{$search}%");

                });

            }

            // LOCATION FILTER
            elseif ($filter == 'location') {

                $query->where('location', 'LIKE', "%{$search}%");

            }

            // SALARY FILTER
            elseif ($filter == 'salary') {

                $query->where('salary', 'LIKE', "%{$search}%");

            }

            // CGPA FILTER
            elseif ($filter == 'cgpa') {

                $query->where('eligibility_cgpa', 'LIKE', "%{$search}%");

            }

        })

        ->latest()
        ->paginate(3)
        ->withQueryString();

    return view('jobs.student-jobs', compact('jobs'));
}
}