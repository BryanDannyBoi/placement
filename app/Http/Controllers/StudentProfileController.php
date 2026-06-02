<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\StudentProfile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class StudentProfileController extends Controller
{
    public function index()
    {
        $profile = StudentProfile::where('user_id', Auth::id())->first();

        return view('student-profile.index', compact('profile'));
    }

    public function create()
    {
        return view('student-profile.create');
    }

public function store(Request $request)
{
    $request->validate([

        'register_no' => 'required|unique:student_profiles,register_no',
        'department'  => 'required|string|max:255',
        'cgpa'        => 'required|numeric|min:0|max:10',
        'skills'      => 'required|string',
        'phone'       => 'required|string|max:15',

        // NEW
        'profile_photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',

        'resume'             => 'nullable|file|mimes:pdf,doc,docx|max:2048',
        'tenth_marksheet'    => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
        'twelfth_marksheet'  => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',

        'certifications.*'   => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',

    ]);

    $resumePath = null;
    $tenthPath = null;
    $twelfthPath = null;
    $profilePhotoPath = null;

    $certificationPaths = [];

    // PROFILE PHOTO
    if ($request->hasFile('profile_photo')) {

        $profilePhotoPath = $request->file('profile_photo')
            ->store('profile_photos', 'public');
    }

    // RESUME
    if ($request->hasFile('resume')) {

        $resumePath = $request->file('resume')
            ->store('resumes', 'public');
    }

    // 10TH
    if ($request->hasFile('tenth_marksheet')) {

        $tenthPath = $request->file('tenth_marksheet')
            ->store('marksheets', 'public');
    }

    // 12TH
    if ($request->hasFile('twelfth_marksheet')) {

        $twelfthPath = $request->file('twelfth_marksheet')
            ->store('marksheets', 'public');
    }

    // CERTIFICATIONS
    if ($request->hasFile('certifications')) {

        foreach ($request->file('certifications') as $file) {

            $certificationPaths[] = $file
                ->store('certifications', 'public');
        }
    }

    StudentProfile::create([

        'user_id'            => Auth::id(),
        'register_no'        => $request->register_no,
        'department'         => $request->department,
        'cgpa'               => $request->cgpa,
        'skills'             => $request->skills,
        'phone'              => $request->phone,

        // NEW
        'profile_photo'      => $profilePhotoPath,

        'resume'             => $resumePath,
        'tenth_marksheet'    => $tenthPath,
        'twelfth_marksheet'  => $twelfthPath,

        'certifications'     => $certificationPaths,

    ]);

    return redirect()->route('student-profile.index')
        ->with('success', 'Profile created successfully');
}

    public function edit(StudentProfile $studentProfile)
    {
        if ($studentProfile->user_id !== Auth::id()) {

            abort(403, 'Unauthorized');
        }

        return view('student-profile.edit', compact('studentProfile'));
    }

   public function update(Request $request, StudentProfile $studentProfile)
{
    if ($studentProfile->user_id !== Auth::id()) {

        abort(403, 'Unauthorized');
    }

    $request->validate([

        'register_no' => 'required|unique:student_profiles,register_no,' . $studentProfile->id,
        'department'  => 'required|string|max:255',
        'cgpa'        => 'required|numeric|min:0|max:10',
        'skills'      => 'required|string',
        'phone'       => 'required|string|max:15',

        // NEW
        'profile_photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',

        'resume'             => 'nullable|file|mimes:pdf,doc,docx|max:2048',
        'tenth_marksheet'    => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
        'twelfth_marksheet'  => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',

        'certifications.*'   => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',

    ]);

    $data = $request->only([

        'register_no',
        'department',
        'cgpa',
        'skills',
        'phone'

    ]);

    // PROFILE PHOTO
    if ($request->hasFile('profile_photo')) {

        if ($studentProfile->profile_photo) {

            Storage::disk('public')
                ->delete($studentProfile->profile_photo);
        }

        $data['profile_photo'] = $request->file('profile_photo')
            ->store('profile_photos', 'public');
    }

    // RESUME
    if ($request->hasFile('resume')) {

        if ($studentProfile->resume) {

            Storage::disk('public')
                ->delete($studentProfile->resume);
        }

        $data['resume'] = $request->file('resume')
            ->store('resumes', 'public');
    }

    // 10TH
    if ($request->hasFile('tenth_marksheet')) {

        if ($studentProfile->tenth_marksheet) {

            Storage::disk('public')
                ->delete($studentProfile->tenth_marksheet);
        }

        $data['tenth_marksheet'] = $request->file('tenth_marksheet')
            ->store('marksheets', 'public');
    }

    // 12TH
    if ($request->hasFile('twelfth_marksheet')) {

        if ($studentProfile->twelfth_marksheet) {

            Storage::disk('public')
                ->delete($studentProfile->twelfth_marksheet);
        }

        $data['twelfth_marksheet'] = $request->file('twelfth_marksheet')
            ->store('marksheets', 'public');
    }

    // CERTIFICATIONS
    if ($request->hasFile('certifications')) {

        if ($studentProfile->certifications) {

            foreach ($studentProfile->certifications as $oldFile) {

                Storage::disk('public')->delete($oldFile);
            }
        }

        $certificationPaths = [];

        foreach ($request->file('certifications') as $file) {

            $certificationPaths[] = $file
                ->store('certifications', 'public');
        }

        $data['certifications'] = $certificationPaths;
    }

    $studentProfile->update($data);

    return redirect()->route('student-profile.index')
        ->with('success', 'Profile updated successfully');
}

    // =====================================
// ADMIN - VIEW ALL STUDENTS
// =====================================
public function adminStudents()
{
    if (Auth::user()->role !== 'admin') {
        abort(403);
    }

    $students = StudentProfile::latest()->get();

    return view('admin.students.index', compact('students'));
}

// =====================================
// ADMIN - VIEW SINGLE STUDENT
// =====================================
public function adminStudentShow($id)
{
    if (Auth::user()->role !== 'admin') {
        abort(403);
    }

    $student = StudentProfile::findOrFail($id);

    return view('admin.students.show', compact('student'));
}

// =====================================
// VERIFY CERTIFICATE
// =====================================
public function verifyCertificate($id, $index)
{
    if (Auth::user()->role !== 'admin') {
        abort(403);
    }

    $student = StudentProfile::findOrFail($id);

    $status = $student->certificate_status ?? [];

    $status[$index] = 'verified';

    $student->update([

        'certificate_status' => $status,
        'verified_at' => now(),

    ]);

    return back()->with('success', 'Certificate verified successfully');
}

// =====================================
// REJECT CERTIFICATE
// =====================================
public function rejectCertificate(Request $request, $id, $index)
{
    if (Auth::user()->role !== 'admin') {
        abort(403);
    }

    $student = StudentProfile::findOrFail($id);

    $status = $student->certificate_status ?? [];

    $status[$index] = 'rejected';

    $student->update([

        'certificate_status' => $status,

        'verification_remark' => $request->verification_remark,

    ]);

    return back()->with('success', 'Certificate rejected');
}

    public function destroy(StudentProfile $studentProfile)
    {
        if ($studentProfile->user_id !== Auth::id()) {

            abort(403, 'Unauthorized');
        }

        $studentProfile->delete();

        return redirect()->route('student-profile.index')
            ->with('success', 'Profile deleted successfully');
    }
}