<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\StudentProfileController;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\JobController;
use App\Http\Controllers\ApplicationController;
use App\Http\Controllers\InterviewController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\SavedJobController;
use App\Http\Controllers\AssessmentController;
use App\Http\Controllers\ActivityController;
use App\Http\Controllers\ResumeController;
use App\Http\Controllers\ResumeBuilderController;

/*
|--------------------------------------------------------------------------
| HOME
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('home');
})->name('home');

/*
|--------------------------------------------------------------------------
| AUTH ROUTES
|--------------------------------------------------------------------------
*/

// REGISTER
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);

// LOGIN
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

// ADMIN LOGIN
Route::get('/admin-login', [AuthController::class, 'showAdminLogin'])->name('admin.login');
Route::post('/admin-login', [AuthController::class, 'adminLogin']);

// ADMIN REGISTER
Route::get('/admin-register', [AuthController::class, 'showAdminRegister'])->name('admin.register');
Route::post('/admin-register', [AuthController::class, 'adminRegister']);

// LOGOUT
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

/*
|--------------------------------------------------------------------------
| PASSWORD RESET (SESSION BASED)
|--------------------------------------------------------------------------
*/

Route::get('/forgot-password', [AuthController::class, 'showForgotPassword'])
    ->name('password.request');

Route::post('/forgot-password', [AuthController::class, 'checkEmail'])
    ->name('password.check');

Route::get('/reset-password-form', [AuthController::class, 'showResetForm'])
    ->name('password.reset.form');

Route::post('/reset-password', [AuthController::class, 'updatePassword'])
    ->name('password.update');

/*
|--------------------------------------------------------------------------
| DASHBOARD
|--------------------------------------------------------------------------
*/

Route::get('/dashboard', function () {

    if (!Auth::check()) {
        return redirect()->route('login');
    }

    return Auth::user()->role === 'admin'
        ? redirect()->route('admin.dashboard')
        : redirect()->route('student.dashboard');

})->name('dashboard');

/*
|--------------------------------------------------------------------------
| PROTECTED ROUTES
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->group(function () {

    // STUDENT DASHBOARD
    Route::get('/student/dashboard', function () {

        if (Auth::user()->role !== 'student') abort(403);

        return view('student.dashboard');

    })->name('student.dashboard');

    // ADMIN DASHBOARD
    Route::get('/admin/dashboard', function () {

        if (Auth::user()->role !== 'admin') abort(403);

        return view('admin.dashboard');

    })->name('admin.dashboard');

    /*
    |--------------------------------------------------------------------------
    | PROFILE
    |--------------------------------------------------------------------------
    */

    Route::resource('student-profile', StudentProfileController::class);

    /*
    |--------------------------------------------------------------------------
    | ADMIN STUDENT PROFILES
    |--------------------------------------------------------------------------
    */

    Route::get('/admin/students', [StudentProfileController::class, 'adminStudents'])
        ->name('admin.students');

    Route::get('/admin/students/{id}', [StudentProfileController::class, 'adminStudentShow'])
        ->name('admin.students.show');

    Route::post('/admin/students/{id}/verify-certificate/{index}',
        [StudentProfileController::class, 'verifyCertificate'])
        ->name('admin.students.verify.certificate');

    Route::post('/admin/students/{id}/reject-certificate/{index}',
        [StudentProfileController::class, 'rejectCertificate'])
        ->name('admin.students.reject.certificate');

    /*
    |--------------------------------------------------------------------------
    | COMPANIES
    |--------------------------------------------------------------------------
    */

    Route::resource('companies', CompanyController::class);

    Route::get('/companies/{id}/stats', [CompanyController::class, 'stats'])
        ->name('companies.stats');

    /*
    |--------------------------------------------------------------------------
    | JOBS
    |--------------------------------------------------------------------------
    */

    Route::resource('jobs', JobController::class);

    Route::get('/student/jobs', [JobController::class, 'studentJobs'])
        ->name('student.jobs');

    /*
    |--------------------------------------------------------------------------
    | APPLICATIONS
    |--------------------------------------------------------------------------
    */

    Route::post('/apply/{jobId}', [ApplicationController::class, 'apply'])
        ->name('job.apply');

    Route::get('/my-applications', [ApplicationController::class, 'myApplications'])
        ->name('my.applications');

    Route::get('/admin/applications', [ApplicationController::class, 'adminIndex'])
        ->name('admin.applications');

    Route::post('/admin/applications/{id}/accept', [ApplicationController::class, 'accept'])
        ->name('admin.applications.accept');

    Route::post('/admin/applications/{id}/reject', [ApplicationController::class, 'reject'])
        ->name('admin.applications.reject');

    // ✅ NEW: WITHDRAW APPLICATION (ADDED ONLY)
    Route::delete('/applications/{id}/withdraw', [ApplicationController::class, 'withdraw'])
        ->name('applications.withdraw');

    /*
    |--------------------------------------------------------------------------
    | INTERVIEWS
    |--------------------------------------------------------------------------
    */

    Route::get('/student/interviews', [InterviewController::class, 'studentView'])
        ->name('student.interviews');

    Route::get('/admin/interviews', [InterviewController::class, 'indexAdmin'])
        ->name('admin.interviews');

    Route::get('/admin/interviews/create', [InterviewController::class, 'create'])
        ->name('admin.interviews.create');

    Route::post('/admin/interviews/store', [InterviewController::class, 'store'])
        ->name('admin.interviews.store');

    Route::get('/admin/interviews/delete/{id}', [InterviewController::class, 'destroy'])
        ->name('admin.interviews.delete');

    Route::get('/admin/interviews/{id}/feedback', [InterviewController::class, 'showFeedbackForm'])
        ->name('admin.interviews.feedback.form');

    Route::post('/admin/interviews/{id}/feedback', [InterviewController::class, 'addFeedback'])
        ->name('admin.interviews.feedback');

    /*
    |--------------------------------------------------------------------------
    | NOTIFICATIONS
    |--------------------------------------------------------------------------
    */

    Route::get('/admin/notifications', [NotificationController::class, 'adminNotifications'])
        ->name('admin.notifications');

    Route::post('/admin/notifications/send', [NotificationController::class, 'sendNotification'])
        ->name('admin.notifications.send');

    Route::get('/student/notifications', [NotificationController::class, 'studentNotifications'])
        ->name('student.notifications');


        /*
|--------------------------------------------------------------------------
| RECENT ACTIVITY
|--------------------------------------------------------------------------
*/

Route::get('/student/recent-activity', [NotificationController::class, 'recentActivity'])
    ->name('student.recent.activity');
    /*
    |--------------------------------------------------------------------------
    | SAVED JOBS
    |--------------------------------------------------------------------------
    */

    Route::post('/jobs/{job}/save', [SavedJobController::class, 'save'])
        ->name('jobs.save');

    Route::delete('/jobs/{job}/unsave', [SavedJobController::class, 'unsave'])
        ->name('jobs.unsave');

    Route::get('/saved-jobs', [SavedJobController::class, 'index'])
        ->name('jobs.saved');

    /*
    |--------------------------------------------------------------------------
    | 🧠 ASSESSMENTS MODULE
    |--------------------------------------------------------------------------
    */

    Route::get('/student/assessments', [AssessmentController::class, 'index'])
        ->name('student.assessments');

    Route::get('/student/assessments/aptitude', [AssessmentController::class, 'aptitude'])
        ->name('student.assessments.aptitude');

    Route::get('/student/assessments/technical', [AssessmentController::class, 'technical'])
        ->name('student.assessments.technical');

    Route::get('/student/assessments/logical', [AssessmentController::class, 'logical'])
        ->name('student.assessments.logical');

    Route::post('/student/assessments/submit', [AssessmentController::class, 'submit'])
        ->name('student.assessments.submit');

    Route::get('/admin/assessments', [AssessmentController::class, 'adminIndex'])
        ->name('admin.assessments');

    Route::get('/admin/assessments/edit/{id}', [AssessmentController::class, 'edit'])
        ->name('admin.assessments.edit');

    Route::post('/admin/assessments/update/{id}', [AssessmentController::class, 'update'])
        ->name('admin.assessments.update');

    Route::get('/admin/assessments/delete/{id}', [AssessmentController::class, 'destroy'])
        ->name('admin.assessments.delete');

    Route::post('/admin/assessments/store', [AssessmentController::class, 'store'])
        ->name('admin.assessments.store');

        Route::get('/student/activities', [ActivityController::class, 'index'])
    ->name('student.activities');

    /*
|--------------------------------------------------------------------------
| RESUME BUILDER
|--------------------------------------------------------------------------
*/

Route::get('/student/resume-builder', [ResumeController::class, 'index'])
    ->name('student.resume.builder');

Route::post('/student/resume/save', [ResumeController::class, 'save'])
    ->name('student.resume.save');

Route::get('/student/resume/preview/{id}', [ResumeController::class, 'preview'])
    ->name('student.resume.preview');

Route::get('/student/resume/download/{id}', [ResumeController::class, 'download'])
    ->name('student.resume.download');

    /*
|--------------------------------------------------------------------------
| STUDENT RESUME BUILDER
|--------------------------------------------------------------------------
*/

Route::get(
    '/student/resume-builder',
    [ResumeBuilderController::class, 'index']
)->name('student.resume.builder');

/*
|--------------------------------------------------------------------------
| AUTO SAVE
|--------------------------------------------------------------------------
*/

Route::post(
    '/student/resume-builder/auto-save',
    [ResumeBuilderController::class, 'autoSave']
)->name('resume.auto.save');

/*
|--------------------------------------------------------------------------
| EDUCATION
|--------------------------------------------------------------------------
*/

Route::post(
    '/student/resume-builder/education/add',
    [ResumeBuilderController::class, 'addEducation']
)->name('resume.education.add');

Route::get(
    '/student/resume-builder/education/delete/{id}',
    [ResumeBuilderController::class, 'deleteEducation']
)->name('resume.education.delete');

/*
|--------------------------------------------------------------------------
| EXPERIENCE
|--------------------------------------------------------------------------
*/

Route::post(
    '/student/resume-builder/experience/add',
    [ResumeBuilderController::class, 'addExperience']
)->name('resume.experience.add');

Route::get(
    '/student/resume-builder/experience/delete/{id}',
    [ResumeBuilderController::class, 'deleteExperience']
)->name('resume.experience.delete');

/*
|--------------------------------------------------------------------------
| SKILLS
|--------------------------------------------------------------------------
*/

Route::post(
    '/student/resume-builder/skill/add',
    [ResumeBuilderController::class, 'addSkill']
)->name('resume.skill.add');

Route::get(
    '/student/resume-builder/skill/delete/{id}',
    [ResumeBuilderController::class, 'deleteSkill']
)->name('resume.skill.delete');

/*
|--------------------------------------------------------------------------
| CERTIFICATIONS
|--------------------------------------------------------------------------
*/

Route::post(
    '/student/resume-builder/certification/add',
    [ResumeBuilderController::class, 'addCertification']
)->name('resume.certification.add');

Route::get(
    '/student/resume-builder/certification/delete/{id}',
    [ResumeBuilderController::class, 'deleteCertification']
)->name('resume.certification.delete');

/*
|--------------------------------------------------------------------------
| PREVIEW
|--------------------------------------------------------------------------
*/

Route::get(
    '/student/resume-builder/preview',
    [ResumeBuilderController::class, 'preview']
)->name('resume.preview');


Route::post(
    '/student/resume-builder/autosave',
    [ResumeBuilderController::class, 'autoSave']
);

Route::post(
    '/student/resume-builder/certification/add',
    [ResumeBuilderController::class, 'addCertification']
)->name('student.resume-builder.certification.add');

Route::delete(
    '/student/resume-builder/certification/delete/{id}',
    [ResumeBuilderController::class, 'deleteCertification']
)->name('student.resume-builder.certification.delete');



});