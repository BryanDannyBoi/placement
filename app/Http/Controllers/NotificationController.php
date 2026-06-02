<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Notification;
use App\Models\Application;
use App\Models\Job;

class NotificationController extends Controller
{
    /**
     * =========================================
     * ADMIN NOTIFICATION PAGE
     * =========================================
     */
    public function adminNotifications(Request $request)
    {
        $jobs = Job::with('company')->get();

        $selectedJobId = $request->job_id;
        $applicationStatus = $request->status;

        // DEFAULT
        $recipientType = 'all_students';

        // AUTO SELECT BASED ON STATUS
        if ($applicationStatus === 'accepted') {

            $recipientType = 'accepted_students';

        } elseif ($applicationStatus === 'rejected') {

            $recipientType = 'rejected_students';

        } elseif ($applicationStatus === 'Applied') {

            $recipientType = 'selected_students';
        }

        return view('admin.notifications.index', compact(
            'jobs',
            'selectedJobId',
            'recipientType'
        ));
    }


   // =========================================
// STUDENT NOTIFICATION PAGE
// =========================================
public function studentNotifications()
{
    $notifications = Notification::where(
            'student_id',
            auth()->id()
        )
        ->latest()
        ->get();

    // ✅ MARK AS READ
    Notification::where(
            'student_id',
            auth()->id()
        )
        ->where('is_read', false)
        ->update([
            'is_read' => true
        ]);

    return view(
        'student.notifications',
        compact('notifications')
    );
}


    /**
     * =========================================
     * SEND NOTIFICATIONS
     * =========================================
     */
    public function sendNotification(Request $request)
    {
        $request->validate([

            'recipient_type' => 'required',

            'subject' =>
                'required|string|max:255',

            'message' =>
                'required|string',

            'job_id' =>
                'nullable|exists:jobs,id',

        ]);

        $students = collect();

        $jobId = $request->job_id;

        /**
         * =====================================
         * ALL STUDENTS
         * =====================================
         */
        if ($request->recipient_type === 'all_students') {

            // JOB SPECIFIC
            if ($jobId) {

                $studentIds = Application::where(
                        'job_id',
                        $jobId
                    )
                    ->pluck('user_id');

                $students = User::whereIn(
                        'id',
                        $studentIds
                    )
                    ->get();

            } else {

                // ALL STUDENTS
                $students = User::where(
                        'role',
                        'student'
                    )
                    ->get();
            }
        }

        /**
         * =====================================
         * ACCEPTED STUDENTS
         * =====================================
         */
        elseif ($request->recipient_type === 'accepted_students') {

            $studentIds = Application::where(
                    'status',
                    'accepted'
                )
                ->when($jobId, function ($query) use ($jobId) {

                    return $query->where(
                        'job_id',
                        $jobId
                    );

                })
                ->pluck('user_id');

            $students = User::whereIn(
                    'id',
                    $studentIds
                )
                ->get();
        }

        /**
         * =====================================
         * REJECTED STUDENTS
         * =====================================
         */
        elseif ($request->recipient_type === 'rejected_students') {

            $studentIds = Application::where(
                    'status',
                    'rejected'
                )
                ->when($jobId, function ($query) use ($jobId) {

                    return $query->where(
                        'job_id',
                        $jobId
                    );

                })
                ->pluck('user_id');

            $students = User::whereIn(
                    'id',
                    $studentIds
                )
                ->get();
        }

        /**
         * =====================================
         * INTERVIEW STUDENTS
         * =====================================
         */
        elseif ($request->recipient_type === 'interview_students') {

            // ACCEPTED STUDENTS
            // WHO SHOULD RECEIVE INTERVIEW DETAILS

            $studentIds = Application::where(
                    'status',
                    'accepted'
                )
                ->when($jobId, function ($query) use ($jobId) {

                    return $query->where(
                        'job_id',
                        $jobId
                    );

                })
                ->pluck('user_id');

            $students = User::whereIn(
                    'id',
                    $studentIds
                )
                ->get();
        }

        /**
         * =====================================
         * SELECTED STUDENTS
         * =====================================
         */
        elseif ($request->recipient_type === 'selected_students') {

            $studentIds = Application::where(
                    'status',
                    'accepted'
                )
                ->when($jobId, function ($query) use ($jobId) {

                    return $query->where(
                        'job_id',
                        $jobId
                    );

                })
                ->pluck('user_id');

            $students = User::whereIn(
                    'id',
                    $studentIds
                )
                ->get();
        }

        /**
         * =====================================
         * ADD JOB DETAILS
         * =====================================
         */
        $jobDetails = '';

        if ($jobId) {

            $job = Job::with('company')
                ->find($jobId);

            if ($job) {

                $jobDetails =
                    "\n\n====================" .
                    "\nJOB DETAILS" .
                    "\n====================" .

                    "\nJob Title: {$job->title}" .
                    "\nCompany: {$job->company->name}";
            }
        }

        /**
         * =====================================
         * STORE NOTIFICATIONS
         * =====================================
         */
        foreach ($students as $student) {

            Notification::create([

                'student_id' => $student->id,

                'subject' => $request->subject,

                'message' =>
                    $request->message .
                    $jobDetails,

            ]);
        }

        return back()->with(
            'success',
            'Email notifications sent successfully.'
        );
    }
    // =========================================
// STUDENT - RECENT ACTIVITY
// =========================================
public function recentActivity()
{
    $notifications = \App\Models\Notification::where(
        'student_id',
        auth()->id()
    )
    ->latest()
    ->take(20)
    ->get();

    return view(
        'student.recent-activity',
        compact('notifications')
    );
}
}