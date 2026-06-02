<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | Placement System</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <style>

        /* ================= DARK MODE ================= */

        body.dark-mode {
            background-color: #111827 !important;
            color: white;
        }

        .dark-mode nav {
            background-color: #030712 !important;
        }

        .dark-mode .card {
            background-color: #1f2937 !important;
            color: white;
        }

        .dark-mode .card h3 {
            color: white !important;
        }

        .dark-mode .card p {
            color: #d1d5db !important;
        }

        .dark-mode .title {
            color: #f87171 !important;
        }

        .dark-mode .subtitle {
            color: #d1d5db !important;
        }

        /* ================= PAGE LOADER ================= */

        #pageLoader {
            position: fixed;
            inset: 0;
            background: linear-gradient(to bottom right, #fee2e2, #ffffff, #fecaca);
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
            border: 6px solid #fecaca;
            border-top: 6px solid #dc2626;
            border-radius: 50%;
            animation: spin 1s linear infinite;
            margin: auto;
        }

        .loader-text {
            margin-top: 18px;
            font-size: 18px;
            font-weight: bold;
            color: #b91c1c;
            letter-spacing: 1px;
        }

        @keyframes spin {
            100% {
                transform: rotate(360deg);
            }
        }

    </style>
</head>

<body id="body" class="bg-gray-100 min-h-screen transition-all duration-300">

<!-- ================= PAGE LOADER ================= -->

<div id="pageLoader">

    <div class="loader-box">

        <div class="loader-ring"></div>

        <div class="loader-text">
            Loading Admin Dashboard...
        </div>

    </div>

</div>

<!-- NAVBAR -->
<nav class="bg-red-800 text-white shadow-lg transition-all duration-300">

    <div class="max-w-7xl mx-auto px-4 sm:px-6 py-4 flex flex-col sm:flex-row justify-between items-center gap-4">

        <h1 class="text-xl sm:text-2xl font-bold text-center sm:text-left">
            Campus Placement System
        </h1>

        <div class="flex flex-col sm:flex-row items-center gap-4 sm:gap-6 w-full sm:w-auto">

            <span class="font-medium text-sm sm:text-base">
                Welcome, Admin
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

    <div class="bg-green-200 text-green-800 p-4 rounded-lg text-center shadow">

        {{ session('success') }}

    </div>

</div>

@endif

<!-- MAIN CONTENT -->
<div class="max-w-7xl mx-auto py-8 sm:py-10 px-4 sm:px-6">

    <!-- TITLE -->
    <div class="text-center mb-10 sm:mb-12">

        <h2 class="title text-3xl sm:text-4xl font-extrabold text-red-700 mb-2">

            Admin Dashboard

        </h2>

        <p class="subtitle text-gray-600 text-sm sm:text-lg">

            Manage companies, jobs, interviews, assessments, students, and placement activities.

        </p>

    </div>

    <!-- ================= ROW 1 ================= -->

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 sm:gap-8 mb-8">

        <!-- COMPANIES -->
        <div class="card bg-white rounded-2xl shadow-lg p-6 sm:p-8 text-center hover:shadow-2xl transition">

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

        <!-- JOBS -->
        <div class="card bg-white rounded-2xl shadow-lg p-6 sm:p-8 text-center hover:shadow-2xl transition">

            <div class="text-blue-600 text-4xl sm:text-5xl mb-4">
                📢
            </div>

            <h3 class="text-xl sm:text-2xl font-bold text-gray-800 mb-3">
                Manage Jobs
            </h3>

            <p class="text-gray-600 mb-6 text-sm sm:text-base">
                Post, edit, and manage job listings.
            </p>

            <a href="{{ route('jobs.index') }}"
               class="inline-block w-full bg-blue-600 text-white px-4 py-3 rounded-lg hover:bg-blue-700 transition">

                Jobs

            </a>

        </div>

        <!-- APPLICATIONS -->
        <div class="card bg-white rounded-2xl shadow-lg p-6 sm:p-8 text-center hover:shadow-2xl transition">

            <div class="text-green-600 text-4xl sm:text-5xl mb-4">
                📄
            </div>

            <h3 class="text-xl sm:text-2xl font-bold text-gray-800 mb-3">
                Applications
            </h3>

            <p class="text-gray-600 mb-6 text-sm sm:text-base">
                Manage student job applications.
            </p>

            <a href="{{ route('admin.applications') }}"
               class="inline-block w-full bg-green-600 text-white px-4 py-3 rounded-lg hover:bg-green-700 transition">

                Applications

            </a>

        </div>

    </div>

    <!-- ================= ROW 2 ================= -->

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 sm:gap-8">

        <!-- INTERVIEWS -->
        <div class="card bg-white rounded-2xl shadow-lg p-6 sm:p-8 text-center hover:shadow-2xl transition">

            <div class="text-purple-600 text-4xl sm:text-5xl mb-4">
                🗓️
            </div>

            <h3 class="text-xl sm:text-2xl font-bold text-gray-800 mb-3">
                Interviews
            </h3>

            <p class="text-gray-600 mb-6 text-sm sm:text-base">
                Schedule and manage interviews.
            </p>

            <a href="{{ route('admin.interviews') }}"
               class="inline-block w-full bg-purple-600 text-white px-4 py-3 rounded-lg hover:bg-purple-700 transition">

                Interviews

            </a>

        </div>

        <!-- NOTIFICATIONS -->
        <div class="card bg-white rounded-2xl shadow-lg p-6 sm:p-8 text-center hover:shadow-2xl transition">

            <div class="text-indigo-600 text-4xl sm:text-5xl mb-4">
                📧
            </div>

            <h3 class="text-xl sm:text-2xl font-bold text-gray-800 mb-3">
                Notifications
            </h3>

            <p class="text-gray-600 mb-6 text-sm sm:text-base">
                Send updates to students.
            </p>

            <a href="{{ route('admin.notifications') }}"
               class="inline-block w-full bg-indigo-600 text-white px-4 py-3 rounded-lg hover:bg-indigo-700 transition">

                Notifications

            </a>

        </div>

        <!-- ASSESSMENTS -->
        <div class="card bg-white rounded-2xl shadow-lg p-6 sm:p-8 text-center hover:shadow-2xl transition">

            <div class="text-yellow-600 text-4xl sm:text-5xl mb-4">
                🧠
            </div>

            <h3 class="text-xl sm:text-2xl font-bold text-gray-800 mb-3">
                Assessments
            </h3>

            <p class="text-gray-600 mb-6 text-sm sm:text-base">
                Create MCQs, manage tests, and evaluate students.
            </p>

            <a href="{{ route('admin.assessments') }}"
               class="inline-block w-full bg-yellow-500 text-white px-4 py-3 rounded-lg hover:bg-yellow-600 transition">

                Manage Assessments

            </a>

        </div>

        <!-- STUDENTS -->
        <div class="card bg-white rounded-2xl shadow-lg p-6 sm:p-8 text-center hover:shadow-2xl transition">

            <div class="text-cyan-600 text-4xl sm:text-5xl mb-4">
                🎓
            </div>

            <h3 class="text-xl sm:text-2xl font-bold text-gray-800 mb-3">
                Student Profiles
            </h3>

            <p class="text-gray-600 mb-6 text-sm sm:text-base">
                View student details, resumes, marksheets, and certifications.
            </p>

            <a href="{{ route('admin.students') }}"
               class="inline-block w-full bg-cyan-600 text-white px-4 py-3 rounded-lg hover:bg-cyan-700 transition">

                View Students

            </a>

        </div>

    </div>

</div>

<!-- ================= DARK MODE + LOADER SCRIPT ================= -->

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

    // LOAD SAVED MODE + HIDE LOADER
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