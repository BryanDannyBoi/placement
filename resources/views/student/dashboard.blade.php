<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard | Placement System</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <style>

        body.dark-mode {
            background-color: #111827 !important;
            color: white;
        }

        .dark-mode nav {
            background-color: #030712 !important;
        }

        .dark-mode .dashboard-card {
            background-color: #1f2937;
            color: white;
        }

        .dark-mode .dashboard-card h3 {
            color: white !important;
        }

        .dark-mode .dashboard-card p {
            color: #d1d5db !important;
        }

        .dark-mode .section-title {
            color: #60a5fa !important;
        }

        .dark-mode .section-subtitle {
            color: #d1d5db !important;
        }

        .dark-mode .success-box {
            background-color: #14532d !important;
            color: #bbf7d0 !important;
        }

        /* ================= PAGE LOADER ================= */

        #pageLoader {
            position: fixed;
            inset: 0;
            background: linear-gradient(to bottom right, #dbeafe, #ffffff, #bfdbfe);
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 99999;
            transition: opacity 0.5s ease;
        }

        .loader-hidden {
            opacity: 0;
            pointer-events: none;
        }

        .loader-box {
            text-align: center;
        }

        .loader-ring {
            width: 70px;
            height: 70px;
            border: 6px solid #bfdbfe;
            border-top: 6px solid #2563eb;
            border-radius: 50%;
            animation: spin 1s linear infinite;
            margin: auto;
        }

        .loader-text {
            margin-top: 18px;
            font-size: 18px;
            font-weight: bold;
            color: #1d4ed8;
            letter-spacing: 1px;
        }

        @keyframes spin {
            100% {
                transform: rotate(360deg);
            }
        }

    </style>
</head>

<body id="body" class="min-h-screen transition-all duration-300 bg-gray-100">

    <!-- ================= PAGE LOADER ================= -->

    <div id="pageLoader">

        <div class="loader-box">

            <div class="loader-ring"></div>

            <div class="loader-text">
                Loading Dashboard...
            </div>

        </div>

    </div>

    <!-- NAVBAR -->
    <nav class="bg-blue-800 text-white shadow-lg transition-all duration-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 py-4 flex flex-col sm:flex-row justify-between items-center gap-4">

            <h1 class="text-xl sm:text-2xl font-bold text-center sm:text-left">
                Campus Placement System
            </h1>

            <div class="flex flex-col sm:flex-row items-center gap-4 sm:gap-6 w-full sm:w-auto">

                <span class="font-medium text-sm sm:text-base text-center">
                    Welcome, {{ Auth::user()->name }}
                </span>

                <!-- DARK MODE TOGGLE -->
                <div class="flex items-center gap-3">

                    <span class="text-sm font-medium">
                        Light
                    </span>

                    <label class="relative inline-flex items-center cursor-pointer">

                        <input type="checkbox"
                               id="darkToggle"
                               class="sr-only peer"
                               onchange="toggleDarkMode()">

                        <div class="w-14 h-7 bg-gray-300 rounded-full
                                    peer peer-checked:bg-blue-600
                                    transition-all duration-300">

                        </div>

                        <div class="absolute left-1 top-1 bg-white w-5 h-5 rounded-full
                                    transition-all duration-300
                                    peer-checked:translate-x-7">

                        </div>

                    </label>

                    <span class="text-sm font-medium">
                        Dark
                    </span>

                </div>

                <!-- RECENT ACTIVITY -->
                <a href="{{ route('student.recent.activity') }}"
                   class="bg-yellow-400 text-black px-4 py-2 rounded-lg hover:bg-yellow-500 transition font-semibold text-sm sm:text-base">

                    Recent Activity

                </a>

                <!-- LOGOUT -->
                <form method="POST"
                      action="{{ route('logout') }}"
                      class="w-full sm:w-auto">

                    @csrf

                    <button type="submit"
                        class="w-full sm:w-auto bg-red-500 px-4 py-2 rounded hover:bg-red-600 transition">
                        Logout
                    </button>

                </form>

            </div>
        </div>
    </nav>

    <!-- SUCCESS MESSAGE -->
    @if(session('success'))

        <div class="max-w-6xl mx-auto mt-6 px-4">

            <div class="success-box bg-green-200 text-green-800 p-4 rounded-lg text-center shadow transition-all duration-300">
                {{ session('success') }}
            </div>

        </div>

    @endif

    @php

        $unreadNotifications = \App\Models\Notification::where(
            'student_id',
            Auth::id()
        )
        ->where('is_read', false)
        ->count();

    @endphp

    <!-- MAIN CONTENT -->
    <div class="max-w-7xl mx-auto py-8 sm:py-10 px-4 sm:px-6">

        <!-- PAGE TITLE -->
        <div class="text-center mb-10 sm:mb-12">

            <h2 class="section-title text-3xl sm:text-4xl font-extrabold text-blue-700 mb-2 transition-all duration-300">
                Student Dashboard
            </h2>

            <p class="section-subtitle text-gray-600 text-sm sm:text-lg transition-all duration-300">
                Manage your profile, explore jobs, track applications, and stay updated.
            </p>

        </div>

        <!-- ================= DASHBOARD GRID ================= -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 sm:gap-8">

            <!-- PROFILE -->
            <div class="dashboard-card bg-white rounded-2xl shadow-lg p-6 sm:p-8 text-center hover:shadow-2xl transition-all duration-300">

                <div class="text-blue-600 text-4xl sm:text-5xl mb-4">
                    👤
                </div>

                <h3 class="text-xl sm:text-2xl font-bold text-gray-800 mb-3">
                    My Profile
                </h3>

                <p class="text-gray-600 mb-6 text-sm sm:text-base">
                    Create and update your academic details and personal information.
                </p>

                <a href="{{ route('student-profile.index') }}"
                   class="inline-block w-full bg-blue-600 text-white px-4 py-3 rounded-lg hover:bg-blue-700 transition">

                    Go to Profile

                </a>

            </div>

            <!-- JOBS -->
            <div class="dashboard-card bg-white rounded-2xl shadow-lg p-6 sm:p-8 text-center hover:shadow-2xl transition-all duration-300">

                <div class="text-green-600 text-4xl sm:text-5xl mb-4">
                    💼
                </div>

                <h3 class="text-xl sm:text-2xl font-bold text-gray-800 mb-3">
                    Available Jobs
                </h3>

                <p class="text-gray-600 mb-6 text-sm sm:text-base">
                    Browse available placement opportunities and apply.
                </p>

                <a href="{{ route('student.jobs') }}"
                   class="inline-block w-full bg-green-600 text-white px-4 py-3 rounded-lg hover:bg-green-700 transition">

                    View Jobs

                </a>

            </div>

            <!-- APPLICATIONS -->
            <div class="dashboard-card bg-white rounded-2xl shadow-lg p-6 sm:p-8 text-center hover:shadow-2xl transition-all duration-300">

                <div class="text-purple-600 text-4xl sm:text-5xl mb-4">
                    📄
                </div>

                <h3 class="text-xl sm:text-2xl font-bold text-gray-800 mb-3">
                    My Applications
                </h3>

                <p class="text-gray-600 mb-6 text-sm sm:text-base">
                    Track your applied jobs and placement progress.
                </p>

                <a href="{{ route('my.applications') }}"
                   class="inline-block w-full bg-purple-600 text-white px-4 py-3 rounded-lg hover:bg-purple-700 transition">

                    My Applications

                </a>

            </div>

            <!-- RESUME BUILDER -->
            <div class="dashboard-card bg-white rounded-2xl shadow-lg p-6 sm:p-8 text-center hover:shadow-2xl transition-all duration-300">

                <div class="text-cyan-600 text-4xl sm:text-5xl mb-4">
                    📑
                </div>

                <h3 class="text-xl sm:text-2xl font-bold text-gray-800 mb-3">
                    Resume Builder
                </h3>

                <p class="text-gray-600 mb-6 text-sm sm:text-base">
                    Build professional resumes quickly for placements and internships.
                </p>

                <a href="/student/resume-builder"
                   class="inline-block w-full bg-cyan-600 text-white px-4 py-3 rounded-lg hover:bg-cyan-700 transition">

                    Build Resume

                </a>

            </div>

            <!-- INTERVIEWS -->
            <div class="dashboard-card bg-white rounded-2xl shadow-lg p-6 sm:p-8 text-center hover:shadow-2xl transition-all duration-300">

                <div class="text-red-600 text-4xl sm:text-5xl mb-4">
                    🗓️
                </div>

                <h3 class="text-xl sm:text-2xl font-bold text-gray-800 mb-3">
                    Interview Schedule
                </h3>

                <p class="text-gray-600 mb-6 text-sm sm:text-base">
                    View your upcoming interview dates, company details, and venue information.
                </p>

                <a href="/student/interviews"
                   class="inline-block w-full bg-red-600 text-white px-4 py-3 rounded-lg hover:bg-red-700 transition">

                    View Interviews

                </a>

            </div>

            <!-- EMAIL NOTIFICATIONS -->
            <div class="dashboard-card relative bg-white rounded-2xl shadow-lg p-6 sm:p-8 text-center hover:shadow-2xl transition-all duration-300">

                @if($unreadNotifications > 0)

                    <div class="absolute top-4 right-4 bg-red-500 text-white text-xs font-bold px-3 py-1 rounded-full shadow">

                        {{ $unreadNotifications }}

                    </div>

                @endif

                <div class="text-indigo-600 text-4xl sm:text-5xl mb-4">
                    📧
                </div>

                <h3 class="text-xl sm:text-2xl font-bold text-gray-800 mb-3">
                    Email Notifications
                </h3>

                <p class="text-gray-600 mb-6 text-sm sm:text-base">
                    Receive important updates from admin about jobs, interviews, and applications.
                </p>

                <a href="/student/notifications"
                   class="inline-block w-full bg-indigo-600 text-white px-4 py-3 rounded-lg hover:bg-indigo-700 transition">

                    View Emails

                </a>

            </div>

            <!-- ASSESSMENTS -->
            <div class="dashboard-card bg-white rounded-2xl shadow-lg p-6 sm:p-8 text-center hover:shadow-2xl transition-all duration-300">

                <div class="text-yellow-600 text-4xl sm:text-5xl mb-4">
                    🧠
                </div>

                <h3 class="text-xl sm:text-2xl font-bold text-gray-800 mb-3">
                    Assessments
                </h3>

                <p class="text-gray-600 mb-6 text-sm sm:text-base">
                    Test your skills with mock tests and evaluate your placement readiness.
                </p>

                <a href="/student/assessments"
                   class="inline-block w-full bg-yellow-500 text-white px-4 py-3 rounded-lg hover:bg-yellow-600 transition">

                    Start Tests

                </a>

            </div>

            <!-- RECENT ACTIVITY CARD -->
            <div class="dashboard-card bg-white rounded-2xl shadow-lg p-6 sm:p-8 text-center hover:shadow-2xl transition-all duration-300">

                <div class="text-pink-600 text-4xl sm:text-5xl mb-4">
                    📊
                </div>

                <h3 class="text-xl sm:text-2xl font-bold text-gray-800 mb-3">
                    Recent Activity
                </h3>

                <p class="text-gray-600 mb-6 text-sm sm:text-base">
                    Check your latest placement activities, updates, and actions.
                </p>

                <a href="{{ route('student.recent.activity') }}"
                   class="inline-block w-full bg-pink-600 text-white px-4 py-3 rounded-lg hover:bg-pink-700 transition">

                    View Activity

                </a>

            </div>

        </div>

        <!-- ADMIN SECTION -->
        @if(Auth::user()->role === 'admin')

            <div class="mt-16">

                <div class="text-center mb-10">

                    <h2 class="section-title text-3xl sm:text-4xl font-extrabold text-red-700 mb-2 transition-all duration-300">
                        Admin Dashboard
                    </h2>

                    <p class="section-subtitle text-gray-600 text-sm sm:text-lg transition-all duration-300">
                        Manage companies, jobs, and communication efficiently.
                    </p>

                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 sm:gap-8">

                    <!-- COMPANIES -->
                    <div class="dashboard-card bg-white rounded-2xl shadow-lg p-6 sm:p-8 text-center hover:shadow-2xl transition-all duration-300">

                        <div class="text-yellow-500 text-4xl sm:text-5xl mb-4">
                            🏢
                        </div>

                        <h3 class="text-xl sm:text-2xl font-bold text-gray-800 mb-3">
                            Manage Companies
                        </h3>

                        <p class="text-gray-600 mb-6 text-sm sm:text-base">
                            Add and manage recruiting companies.
                        </p>

                        <a href="{{ route('companies.index') }}"
                           class="inline-block w-full bg-yellow-500 text-white px-4 py-3 rounded-lg hover:bg-yellow-600 transition">

                            Companies

                        </a>

                    </div>

                    <!-- JOB MANAGEMENT -->
                    <div class="dashboard-card bg-white rounded-2xl shadow-lg p-6 sm:p-8 text-center hover:shadow-2xl transition-all duration-300">

                        <div class="text-red-500 text-4xl sm:text-5xl mb-4">
                            📢
                        </div>

                        <h3 class="text-xl sm:text-2xl font-bold text-gray-800 mb-3">
                            Manage Jobs
                        </h3>

                        <p class="text-gray-600 mb-6 text-sm sm:text-base">
                            Post, edit, and control job listings.
                        </p>

                        <a href="{{ route('jobs.index') }}"
                           class="inline-block w-full bg-red-600 text-white px-4 py-3 rounded-lg hover:bg-red-700 transition">

                            Manage Jobs

                        </a>

                    </div>

                    <!-- EMAIL NOTIFICATIONS -->
                    <div class="dashboard-card bg-white rounded-2xl shadow-lg p-6 sm:p-8 text-center hover:shadow-2xl transition-all duration-300">

                        <div class="text-indigo-600 text-4xl sm:text-5xl mb-4">
                            📨
                        </div>

                        <h3 class="text-xl sm:text-2xl font-bold text-gray-800 mb-3">
                            Email Notifications
                        </h3>

                        <p class="text-gray-600 mb-6 text-sm sm:text-base">
                            Send email notifications to students regarding jobs, interviews, and applications.
                        </p>

                        <a href="/admin/notifications"
                           class="inline-block w-full bg-indigo-600 text-white px-4 py-3 rounded-lg hover:bg-indigo-700 transition">

                            Send Emails

                        </a>

                    </div>

                </div>

            </div>

        @endif

    </div>

    <!-- DARK MODE + LOADER SCRIPT -->
    <script>

        function toggleDarkMode() {

            const body = document.getElementById('body');
            const toggle = document.getElementById('darkToggle');

            body.classList.toggle('dark-mode');

            if (body.classList.contains('dark-mode')) {

                localStorage.setItem('darkMode', 'enabled');
                toggle.checked = true;

            } else {

                localStorage.setItem('darkMode', 'disabled');
                toggle.checked = false;

            }

        }

        // LOAD SAVED MODE
        window.onload = function () {

            const darkMode = localStorage.getItem('darkMode');

            if (darkMode === 'enabled') {

                document.getElementById('body').classList.add('dark-mode');

                document.getElementById('darkToggle').checked = true;

            }

            // HIDE LOADER
            setTimeout(() => {

                document.getElementById('pageLoader')
                    .classList.add('loader-hidden');

            }, 700);

        };

    </script>

</body>
</html>