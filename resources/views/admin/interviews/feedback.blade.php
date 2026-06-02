<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Interview Feedback</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <style>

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
            border: 6px solid #93c5fd;
            border-top: 6px solid #1d4ed8;
            border-radius: 50%;
            animation: spin 1s linear infinite;
            margin: auto;
        }

        .loader-text {
            margin-top: 18px;
            font-size: 18px;
            font-weight: bold;
            color: #1e3a8a;
            letter-spacing: 1px;
        }

        @keyframes spin {
            100% {
                transform: rotate(360deg);
            }
        }

    </style>

</head>

<body class="bg-gray-100">

<!-- ================= PAGE LOADER ================= -->

<div id="pageLoader">

    <div class="loader-box">

        <div class="loader-ring"></div>

        <div class="loader-text">
            Loading Interview Feedback...
        </div>

    </div>

</div>

<div class="flex flex-col lg:flex-row min-h-screen">

    <!-- MOBILE HEADER -->
    <div class="lg:hidden bg-gray-900 text-white flex justify-between items-center p-4">

        <h2 class="text-xl font-bold">
            Admin Panel
        </h2>

        <button onclick="toggleSidebar()"
                class="bg-gray-700 px-3 py-2 rounded">
            ☰
        </button>

    </div>

    <!-- SIDEBAR -->
    <aside id="sidebar"
           class="w-64 bg-gray-900 text-white p-6 fixed lg:static inset-y-0 left-0 transform -translate-x-full lg:translate-x-0 transition-transform duration-300 z-50 lg:block">

        <div class="flex justify-between items-center lg:block">

            <h2 class="text-2xl font-bold mb-8">
                Admin Panel
            </h2>

            <button onclick="toggleSidebar()"
                    class="lg:hidden text-white text-2xl">
                ✕
            </button>

        </div>

        <ul class="space-y-4">

            <li>
                <a href="{{ route('admin.dashboard') }}"
                   class="block hover:text-yellow-400">
                    Dashboard
                </a>
            </li>

            <li>
                <a href="{{ route('companies.index') }}"
                   class="block hover:text-yellow-400">
                    Manage Companies
                </a>
            </li>

            <li>
                <a href="{{ route('jobs.index') }}"
                   class="block hover:text-yellow-400">
                    Manage Jobs
                </a>
            </li>

            <li>
                <a href="/admin/interviews/create"
                   class="block hover:text-yellow-400">
                    Schedule Interview
                </a>
            </li>

            <li>
                <a href="/admin/interviews"
                   class="block text-yellow-400 font-semibold">
                    Manage Interviews
                </a>
            </li>

            <li>
                <a href="/admin/applications"
                   class="block hover:text-yellow-400">
                    Applications
                </a>
            </li>

            <li>
                <a href="/admin/notifications"
                   class="block hover:text-yellow-400">
                    Email Notifications
                </a>
            </li>

            <li>
                <a href="/admin/assessments"
                   class="block hover:text-yellow-400">
                    Assessments
                </a>
            </li>

            <li>
                <a href="/admin/students"
                   class="block hover:text-yellow-400">
                    Student Profiles
                </a>
            </li>

        </ul>

        <form method="POST"
              action="{{ route('logout') }}"
              class="mt-10">

            @csrf

            <button class="w-full bg-red-500 px-4 py-2 rounded-lg hover:bg-red-600 transition">
                Logout
            </button>

        </form>

    </aside>

    <!-- OVERLAY -->
    <div id="overlay"
         class="fixed inset-0 bg-black bg-opacity-50 hidden z-40 lg:hidden"
         onclick="toggleSidebar()">
    </div>

    <!-- MAIN CONTENT -->
    <main class="flex-1 p-4 sm:p-6 lg:p-10">

        <!-- PAGE HEADER -->
        <div class="mb-8">

            <h1 class="text-2xl sm:text-3xl font-bold text-indigo-700">
                Interview Feedback
            </h1>

            <p class="text-gray-600 mt-2 text-sm sm:text-base">
                Submit interview performance feedback and rating
            </p>

        </div>

        <!-- SUCCESS MESSAGE -->
        @if(session('success'))

            <div class="bg-green-200 text-green-800 p-4 rounded-xl mb-6 shadow text-center">
                {{ session('success') }}
            </div>

        @endif

        <!-- INTERVIEW DETAILS CARD -->
        <div class="bg-white rounded-2xl shadow-lg p-6 mb-6 border border-gray-100">

            <div class="flex flex-col md:flex-row md:justify-between md:items-center gap-4">

                <div>

                    <h2 class="text-2xl font-bold text-gray-800">
                        {{ $interview->company_name }}
                    </h2>

                    <p class="text-gray-500 mt-1">
                        {{ $interview->job_title }}
                    </p>

                </div>

                <span class="px-4 py-2 rounded-full text-sm font-semibold w-fit
                    {{ $interview->mode == 'Online' ? 'bg-blue-100 text-blue-700' : 'bg-purple-100 text-purple-700' }}">

                    {{ $interview->mode }}

                </span>

            </div>

            <!-- DETAILS GRID -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mt-6">

                <div class="bg-gray-50 p-4 rounded-xl">
                    <p class="text-sm text-gray-500">
                        Interview Date
                    </p>

                    <p class="font-bold text-gray-800 mt-1">
                        {{ $interview->interview_date }}
                    </p>
                </div>

                <div class="bg-gray-50 p-4 rounded-xl">
                    <p class="text-sm text-gray-500">
                        Interview Time
                    </p>

                    <p class="font-bold text-gray-800 mt-1">
                        {{ $interview->interview_time }}
                    </p>
                </div>

            </div>

        </div>

        <!-- FEEDBACK FORM -->
        <div class="bg-white rounded-2xl shadow-lg p-6 sm:p-8 border border-gray-100">

            <form method="POST"
                  action="{{ route('admin.interviews.feedback', $interview->id) }}">

                @csrf

                <!-- RATING -->
                <div class="mb-6">

                    <label class="block font-semibold mb-2 text-gray-700">
                        Interview Rating
                    </label>

                    <input type="number"
                           name="rating"
                           min="1"
                           max="5"
                           value="{{ old('rating', $interview->rating) }}"
                           placeholder="Enter rating between 1 and 5"
                           required
                           class="w-full p-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500">

                </div>

                <!-- FEEDBACK -->
                <div class="mb-6">

                    <label class="block font-semibold mb-2 text-gray-700">
                        Feedback Comments
                    </label>

                    <textarea name="feedback"
                              rows="6"
                              placeholder="Enter detailed interview feedback..."
                              class="w-full p-4 border border-gray-300 rounded-xl resize-none focus:outline-none focus:ring-2 focus:ring-indigo-500">{{ old('feedback', $interview->feedback) }}</textarea>

                </div>

                <!-- BUTTONS -->
                <div class="flex flex-col sm:flex-row gap-4">

                    <button type="submit"
                            class="bg-indigo-600 text-white px-8 py-3 rounded-xl hover:bg-indigo-700 transition shadow w-full sm:w-auto">

                        Submit Feedback

                    </button>

                    <a href="/admin/interviews"
                       class="bg-gray-200 text-gray-800 px-8 py-3 rounded-xl hover:bg-gray-300 transition text-center w-full sm:w-auto">

                        Back to Interviews

                    </a>

                </div>

            </form>

        </div>

    </main>

</div>

<!-- JAVASCRIPT -->
<script>

    function toggleSidebar() {

        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('overlay');

        sidebar.classList.toggle('-translate-x-full');
        overlay.classList.toggle('hidden');

    }

    // ================= PAGE LOADER =================

    window.onload = function () {

        setTimeout(() => {

            document.getElementById('pageLoader')
                .classList.add('loader-hidden');

        }, 700);

    };

</script>

</body>
</html>