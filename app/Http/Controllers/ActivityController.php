<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Activity;
use Illuminate\Support\Facades\Auth;

class ActivityController extends Controller
{
    // =========================================
    // STUDENT RECENT ACTIVITIES
    // =========================================
    public function index()
    {
        $activities = Activity::where('user_id', Auth::id())
            ->latest()
            ->paginate(15);

        return view('student.activities.index', compact('activities'));
    }
}