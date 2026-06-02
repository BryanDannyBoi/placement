<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use Illuminate\Support\Facades\Auth;

use App\Models\Resume;
use App\Models\ResumeEducation;
use App\Models\ResumeExperience;
use App\Models\ResumeSkill;
use App\Models\ResumeCertification;
use App\Models\StudentProfile;

class ResumeController extends Controller
{
    // =====================================================
    // RESUME BUILDER PAGE
    // =====================================================

    public function index()
{
    $resume = Resume::with([
        'educations',
        'experiences',
        'skills',
        'certifications'
    ])
    ->where('user_id', Auth::id())
    ->latest()
    ->first();

    $studentProfile = StudentProfile::where(
        'user_id',
        Auth::id()
    )->first();

    /*
    |--------------------------------------------------------------------------
    | AUTO CREATE RESUME IF NOT EXISTS
    |--------------------------------------------------------------------------
    */

    if (!$resume) {

        $resume = Resume::create([

            'user_id' => Auth::id(),

            'title' => 'My Resume',

            'template' => 'modern',

            'full_name' => Auth::user()->name,

            'email' => Auth::user()->email,

            'phone' => $studentProfile->phone ?? '',

            'objective' => '',

        ]);
    }

    return view(
        'student.resume-builder.index',
        compact(
            'resume',
            'studentProfile'
        )
    );
}

    // =====================================================
    // SAVE RESUME
    // =====================================================

    public function save(Request $request)
    {
        // ==========================================
        // CREATE OR UPDATE RESUME
        // ==========================================

        $resume = Resume::updateOrCreate(

            [
                'user_id' => Auth::id()
            ],

            [
                'title' => $request->title,
                'template' => $request->template,

                'full_name' => $request->full_name,
                'email' => $request->email,
                'phone' => $request->phone,
                'address' => $request->address,

                'linkedin' => $request->linkedin,
                'github' => $request->github,
                'portfolio' => $request->portfolio,

                'objective' => $request->objective,
            ]
        );

        // ==========================================
        // CLEAR OLD DATA
        // ==========================================

        ResumeEducation::where('resume_id', $resume->id)->delete();

        ResumeExperience::where('resume_id', $resume->id)->delete();

        ResumeSkill::where('resume_id', $resume->id)->delete();

        ResumeCertification::where('resume_id', $resume->id)->delete();

        // ==========================================
        // SAVE EDUCATIONS
        // ==========================================

        if ($request->educations) {

            foreach ($request->educations as $edu) {

                ResumeEducation::create([

                    'resume_id' => $resume->id,

                    'institution' => $edu['institution'] ?? '',
                    'degree' => $edu['degree'] ?? '',
                    'field' => $edu['field'] ?? '',
                    'start_year' => $edu['start_year'] ?? '',
                    'end_year' => $edu['end_year'] ?? '',
                    'cgpa' => $edu['cgpa'] ?? '',

                ]);
            }
        }

        // ==========================================
        // SAVE EXPERIENCES
        // ==========================================

        if ($request->experiences) {

            foreach ($request->experiences as $exp) {

                ResumeExperience::create([

                    'resume_id' => $resume->id,

                    'company' => $exp['company'] ?? '',
                    'role' => $exp['role'] ?? '',
                    'start_date' => $exp['start_date'] ?? null,
                    'end_date' => $exp['end_date'] ?? null,
                    'description' => $exp['description'] ?? '',

                ]);
            }
        }

        // ==========================================
        // SAVE SKILLS
        // ==========================================

        if ($request->skills) {

            foreach ($request->skills as $skill) {

                if (!empty($skill['skill_name'])) {

                    ResumeSkill::create([

                        'resume_id' => $resume->id,

                        'skill_name' => $skill['skill_name']

                    ]);
                }
            }
        }

        // ==========================================
        // SAVE CERTIFICATIONS
        // ==========================================

        if ($request->certifications) {

            foreach ($request->certifications as $cert) {

                ResumeCertification::create([

                    'resume_id' => $resume->id,

                    'certification_name' =>
                        $cert['certification_name'] ?? '',

                    'issuer' =>
                        $cert['issuer'] ?? '',

                    'year' =>
                        $cert['year'] ?? '',

                ]);
            }
        }

        return response()->json([

            'success' => true,

            'message' => 'Resume saved successfully.'

        ]);
    }

    // =====================================================
    // PREVIEW PAGE
    // =====================================================

    public function preview($id)
    {
        $resume = Resume::with([
            'educations',
            'experiences',
            'skills',
            'certifications'
        ])->findOrFail($id);

        return view(
            'student.resume-builder.preview',
            compact('resume')
        );
    }

    // =====================================================
    // DOWNLOAD PDF
    // =====================================================

    public function download($id)
    {
        $resume = Resume::with([
            'educations',
            'experiences',
            'skills',
            'certifications'
        ])->findOrFail($id);

        return view(
            'student.resume-builder.preview',
            compact('resume')
        );
    }
}