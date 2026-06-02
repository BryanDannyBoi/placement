<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

use App\Models\Resume;
use App\Models\ResumeEducation;
use App\Models\ResumeExperience;
use App\Models\ResumeSkill;
use App\Models\ResumeCertification;
use App\Models\ResumeTemplate;
use App\Models\StudentProfile;

class ResumeBuilderController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | RESUME BUILDER PAGE
    |--------------------------------------------------------------------------
    */

    public function index()
    {
        $userId = Auth::id();

        /*
        |--------------------------------------------------------------------------
        | STUDENT PROFILE
        |--------------------------------------------------------------------------
        */

        $studentProfile = StudentProfile::where(
            'user_id',
            $userId
        )->first();

        /*
        |--------------------------------------------------------------------------
        | GET OR CREATE RESUME
        |--------------------------------------------------------------------------
        */

        $resume = Resume::firstOrCreate(

            ['user_id' => $userId],

            [

                'title' => 'My Resume',

                'template_id' => 1,

                'full_name' =>
                    Auth::user()->name,

                'email' =>
                    Auth::user()->email,

                'phone' =>
                    $studentProfile->phone ?? '',

            ]
        );

        /*
        |--------------------------------------------------------------------------
        | AUTO UPDATE EMPTY VALUES
        |--------------------------------------------------------------------------
        */

        if (!$resume->full_name) {

            $resume->full_name = Auth::user()->name;

        }

        if (!$resume->email) {

            $resume->email = Auth::user()->email;

        }

        if (!$resume->phone && $studentProfile) {

            $resume->phone = $studentProfile->phone;

        }

        $resume->save();

        /*
        |--------------------------------------------------------------------------
        | LOAD ALL DATA
        |--------------------------------------------------------------------------
        */

        $educations = ResumeEducation::where(
            'resume_id',
            $resume->id
        )->latest()->get();

        $experiences = ResumeExperience::where(
            'resume_id',
            $resume->id
        )->latest()->get();

        $skills = ResumeSkill::where(
            'resume_id',
            $resume->id
        )->latest()->get();

       $certifications = ResumeCertification::where(
    'resume_id',
    $resume->id
)->latest()->get();

/*
|--------------------------------------------------------------------------
| FALLBACK TO STUDENT PROFILE CERTIFICATIONS
|--------------------------------------------------------------------------
*/

if(
    $certifications->count() == 0 &&
    $studentProfile &&
    !empty($studentProfile->certifications)
) {

    $profileCertifications =
        is_array($studentProfile->certifications)
        ? $studentProfile->certifications
        : json_decode($studentProfile->certifications, true);

    if(is_array($profileCertifications)) {

        foreach($profileCertifications as $certificate) {

            $certifications->push((object)[

                'certificate_name' =>
                    basename($certificate),

                'certificate_file' =>
                    asset('storage/' . $certificate)

            ]);
        }
    }
}


        $templates = ResumeTemplate::where(
            'is_active',
            true
        )->get();

        return view(
            'student.resume-builder.index',
            compact(
                'resume',
                'educations',
                'experiences',
                'skills',
                'certifications',
                'templates',
                'studentProfile'
            )
        );
    }

    /*
    |--------------------------------------------------------------------------
    | AUTO SAVE RESUME
    |--------------------------------------------------------------------------
    */

    public function autoSave(Request $request)
    {
        try {

            /*
            |--------------------------------------------------------------------------
            | GET OR CREATE RESUME
            |--------------------------------------------------------------------------
            */

            $resume = Resume::firstOrCreate(
                [
                    'user_id' => Auth::id()
                ],
                [
                    'title' => 'My Resume'
                ]
            );

            /*
            |--------------------------------------------------------------------------
            | SAVE BASIC DETAILS
            |--------------------------------------------------------------------------
            */

            $resume->full_name =
                $request->full_name;

            $resume->email =
                $request->email;

            $resume->phone =
                $request->phone;

            $resume->address =
                $request->address;

            $resume->summary =
                $request->summary;

            /*
            |--------------------------------------------------------------------------
            | TEMPLATE
            |--------------------------------------------------------------------------
            */

            if ($request->filled('template')) {

                $resume->template =
                    $request->template;

            }

            /*
            |--------------------------------------------------------------------------
            | PROFILE PHOTO
            |--------------------------------------------------------------------------
            */

            if ($request->hasFile('profile_photo')) {

                $photoPath = $request
                    ->file('profile_photo')
                    ->store(
                        'resume_photos',
                        'public'
                    );

                $resume->profile_photo =
                    'storage/' . $photoPath;
            }

            /*
            |--------------------------------------------------------------------------
            | SAVE RESUME
            |--------------------------------------------------------------------------
            */

            $resume->save();

            /*
            |--------------------------------------------------------------------------
            | SAVE SKILLS
            |--------------------------------------------------------------------------
            */

            if ($request->filled('skills')) {

                ResumeSkill::where(
                    'resume_id',
                    $resume->id
                )->delete();

                $skills = explode(
                    ',',
                    $request->skills
                );

                foreach ($skills as $skill) {

                    $skill = trim($skill);

                    if (!empty($skill)) {

                        ResumeSkill::create([

                            'resume_id' =>
                                $resume->id,

                            'skill_name' =>
                                $skill

                        ]);
                    }
                }
            }

            /*
            |--------------------------------------------------------------------------
            | SAVE CERTIFICATIONS
            |--------------------------------------------------------------------------
            */

            if ($request->filled('certifications')) {

                ResumeCertification::where(
                    'resume_id',
                    $resume->id
                )->delete();

                $certifications = explode(
                    ',',
                    $request->certifications
                );

                foreach ($certifications as $certificate) {

                    $certificate = trim($certificate);

                    if (!empty($certificate)) {

                        ResumeCertification::create([

                            'resume_id' =>
                                $resume->id,

                            'certificate_name' =>
                                $certificate

                        ]);
                    }
                }
            }

            /*
            |--------------------------------------------------------------------------
            | SAVE EDUCATIONS
            |--------------------------------------------------------------------------
            */

            if ($request->has('educations')) {

                ResumeEducation::where(
                    'resume_id',
                    $resume->id
                )->delete();

                $educations =
                    json_decode(
                        $request->educations,
                        true
                    );

                if (is_array($educations)) {

                    foreach ($educations as $education) {

                        ResumeEducation::create([

                            'resume_id' =>
                                $resume->id,

                            'institution' =>
                                $education['institution'] ?? '',

                            'degree' =>
                                $education['degree'] ?? '',

                            'year' =>
                                $education['year'] ?? '',

                            'percentage' =>
                                $education['percentage'] ?? ''

                        ]);
                    }
                }
            }

            /*
            |--------------------------------------------------------------------------
            | SAVE EXPERIENCES
            |--------------------------------------------------------------------------
            */

            if ($request->has('experiences')) {

                ResumeExperience::where(
                    'resume_id',
                    $resume->id
                )->delete();

                $experiences =
                    json_decode(
                        $request->experiences,
                        true
                    );

                if (is_array($experiences)) {

                    foreach ($experiences as $experience) {

                        ResumeExperience::create([

                            'resume_id' =>
                                $resume->id,

                            'company' =>
                                $experience['company'] ?? '',

                            'position' =>
                                $experience['position'] ?? '',

                            'duration' =>
                                $experience['duration'] ?? '',

                            'description' =>
                                $experience['description'] ?? ''

                        ]);
                    }
                }
            }

            /*
            |--------------------------------------------------------------------------
            | SUCCESS RESPONSE
            |--------------------------------------------------------------------------
            */

            return response()->json([

                'success' => true,

                'message' =>
                    'Resume auto-saved successfully',

                'profile_photo' =>
                    $resume->profile_photo
                        ? asset($resume->profile_photo)
                        : null

            ]);

        } catch (\Exception $e) {

            return response()->json([

                'success' => false,

                'message' => $e->getMessage(),

                'line' => $e->getLine()

            ], 500);
        }
    }

    /*
    |--------------------------------------------------------------------------
    | ADD EDUCATION
    |--------------------------------------------------------------------------
    */

    public function addEducation(Request $request)
    {
        $request->validate([

            'resume_id' => 'required',

            'institution' => 'required',

            'degree' => 'required'

        ]);

        ResumeEducation::create([

            'resume_id' => $request->resume_id,

            'institution' => $request->institution,

            'degree' => $request->degree,

            'field_of_study' => $request->field_of_study,

            'start_year' => $request->start_year,

            'end_year' => $request->end_year,

            'grade' => $request->grade,

            'description' => $request->description

        ]);

        return back()->with(
            'success',
            'Education added successfully'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | DELETE EDUCATION
    |--------------------------------------------------------------------------
    */

    public function deleteEducation($id)
    {
        ResumeEducation::findOrFail($id)->delete();

        return back()->with(
            'success',
            'Education deleted successfully'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | ADD EXPERIENCE
    |--------------------------------------------------------------------------
    */

    public function addExperience(Request $request)
    {
        $request->validate([

            'resume_id' => 'required',

            'company_name' => 'required',

            'job_title' => 'required'

        ]);

        ResumeExperience::create([

            'resume_id' => $request->resume_id,

            'company_name' => $request->company_name,

            'job_title' => $request->job_title,

            'start_date' => $request->start_date,

            'end_date' => $request->end_date,

            'currently_working' =>
                $request->currently_working ? true : false,

            'description' => $request->description

        ]);

        return back()->with(
            'success',
            'Experience added successfully'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | DELETE EXPERIENCE
    |--------------------------------------------------------------------------
    */

    public function deleteExperience($id)
    {
        ResumeExperience::findOrFail($id)->delete();

        return back()->with(
            'success',
            'Experience deleted successfully'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | ADD SKILL
    |--------------------------------------------------------------------------
    */

    public function addSkill(Request $request)
    {
        $request->validate([

            'resume_id' => 'required',

            'skill_name' => 'required'

        ]);

        ResumeSkill::create([

            'resume_id' => $request->resume_id,

            'skill_name' => $request->skill_name,

            'skill_level' => $request->skill_level

        ]);

        return back()->with(
            'success',
            'Skill added successfully'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | DELETE SKILL
    |--------------------------------------------------------------------------
    */

    public function deleteSkill($id)
    {
        ResumeSkill::findOrFail($id)->delete();

        return back()->with(
            'success',
            'Skill deleted successfully'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | ADD CERTIFICATION
    |--------------------------------------------------------------------------
    */

public function addCertification(Request $request)
{
    $request->validate([

        'resume_id' => 'required',

        'certificate_name' => 'required',

        'certificate_file' => 'required|file|mimes:jpg,jpeg,png,webp,pdf|max:5120'

    ]);

    $filePath = null;

    if($request->hasFile('certificate_file')) {

        $uploadedFile = $request->file('certificate_file')
            ->store('certificates', 'public');

        $filePath = 'storage/' . $uploadedFile;

    }

    ResumeCertification::create([

        'resume_id' => $request->resume_id,

        'certificate_name' => $request->certificate_name,

        'certificate_file' => $filePath

    ]);

    return back()->with(
        'success',
        'Certification added successfully'
    );
}

    /*
    |--------------------------------------------------------------------------
    | DELETE CERTIFICATION
    |--------------------------------------------------------------------------
    */

    public function deleteCertification($id)
    {
        ResumeCertification::findOrFail($id)->delete();

        return back()->with(
            'success',
            'Certification deleted successfully'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | RESUME PREVIEW
    |--------------------------------------------------------------------------
    */

    public function preview()
    {
        $resume = Resume::where(
            'user_id',
            Auth::id()
        )->first();

        if (!$resume) {

            return redirect()->back();
        }

        $educations = ResumeEducation::where(
            'resume_id',
            $resume->id
        )->get();

        $experiences = ResumeExperience::where(
            'resume_id',
            $resume->id
        )->get();

        $skills = ResumeSkill::where(
            'resume_id',
            $resume->id
        )->get();

        $certifications = ResumeCertification::where(
            'resume_id',
            $resume->id
        )->get();

        return view(
            'student.resume-builder.preview',
            compact(
                'resume',
                'educations',
                'experiences',
                'skills',
                'certifications'
            )
        );
    }
}