<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Schedule Interview</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <style>

        /* ================= PAGE LOADER ================= */

        #pageLoader {
            position: fixed;
            inset: 0;
            background: linear-gradient(to bottom right, #dcfce7, #ffffff, #bbf7d0);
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
            border: 6px solid #bbf7d0;
            border-top: 6px solid #16a34a;
            border-radius: 50%;
            animation: spin 1s linear infinite;
            margin: auto;
        }

        .loader-text {
            margin-top: 18px;
            font-size: 18px;
            font-weight: bold;
            color: #15803d;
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
            Loading Schedule Interview...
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
                   class="block text-yellow-400 font-semibold">
                    Schedule Interview
                </a>
            </li>

            <li>
                <a href="/admin/interviews"
                    class="block hover:text-yellow-400">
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

            <h1 class="text-2xl sm:text-3xl font-bold text-blue-700">
                Schedule Interview
            </h1>

            <p class="text-gray-600 mt-2 text-sm sm:text-base">
                Create and manage interview schedules for applicants
            </p>

        </div>

        <!-- SUCCESS MESSAGE -->
        @if(session('success'))

            <div class="bg-green-200 text-green-800 p-4 rounded-xl mb-6 shadow text-center">
                {{ session('success') }}
            </div>

        @endif

        <!-- FORM CARD -->
        <div class="bg-white p-5 sm:p-8 rounded-2xl shadow-lg w-full max-w-4xl">

            <form method="POST"
                  action="/admin/interviews/store">

                @csrf

                <!-- JOB SELECTION -->
                <div class="mb-5">

                    <label class="block font-semibold mb-2 text-gray-700">
                        Select Job
                    </label>

                    <select name="job_id"
                            id="jobSelect"
                            onchange="fillJobDetails()"
                            class="w-full p-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500"
                            required>

                        <option value="">
                            -- Select Job --
                        </option>

                        @foreach($jobs as $job)

                            <option
                                value="{{ $job->id }}"
                                data-company="{{ $job->company->name }}"
                                data-title="{{ $job->title }}">

                                {{ $job->title }} - {{ $job->company->name }}

                            </option>

                        @endforeach

                    </select>

                </div>

                <!-- COMPANY + TITLE -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5 mb-5">

                    <!-- COMPANY -->
                    <div>

                        <label class="block font-semibold mb-2 text-gray-700">
                            Company Name
                        </label>

                        <input type="text"
                               name="company_name"
                               id="companyName"
                               placeholder="Company Name"
                               readonly
                               class="w-full p-3 border border-gray-300 rounded-xl bg-gray-100">

                    </div>

                    <!-- JOB TITLE -->
                    <div>

                        <label class="block font-semibold mb-2 text-gray-700">
                            Job Title
                        </label>

                        <input type="text"
                               name="job_title"
                               id="jobTitle"
                               placeholder="Job Title"
                               readonly
                               class="w-full p-3 border border-gray-300 rounded-xl bg-gray-100">

                    </div>

                </div>

                <!-- DATE + TIME -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5 mb-5">

                    <!-- DATE -->
                    <div>

                        <label class="block font-semibold mb-2 text-gray-700">
                            Interview Date
                        </label>

                        <input type="date"
                               name="interview_date"
                               class="w-full p-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500"
                               required>

                    </div>

                    <!-- TIME -->
                    <div>

                        <label class="block font-semibold mb-2 text-gray-700">
                            Interview Time
                        </label>

                        <input type="time"
                               name="interview_time"
                               class="w-full p-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500"
                               required>

                    </div>

                </div>

                <!-- MODE -->
                <div class="mb-5">

                    <label class="block font-semibold mb-2 text-gray-700">
                        Interview Mode
                    </label>

                    <select name="mode"
                            class="w-full p-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500"
                            required>

                        <option value="Online">
                            Online
                        </option>

                        <option value="Offline">
                            Offline
                        </option>

                    </select>

                </div>

                <!-- LOCATION -->
                <div class="mb-5">

                    <label class="block font-semibold mb-2 text-gray-700">
                        Location / Meeting Link
                    </label>

                    <input type="text"
                           name="location"
                           placeholder="Location or meeting URL"
                           class="w-full p-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500"
                           required>

                </div>

                <!-- NOTES -->
                <div class="mb-6">

                    <label class="block font-semibold mb-2 text-gray-700">
                        Notes
                    </label>

                    <textarea name="notes"
                              rows="5"
                              placeholder="Additional interview notes"
                              class="w-full p-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 resize-none"></textarea>

                </div>

                <!-- SUBMIT BUTTON -->
                <button class="w-full sm:w-auto bg-blue-600 text-white px-8 py-3 rounded-xl hover:bg-blue-700 transition shadow">

                    Schedule Interview

                </button>

            </form>

        </div>

    </main>

</div>

<!-- JAVASCRIPT -->
<script>

    function fillJobDetails() {

        const select = document.getElementById('jobSelect');
        const selectedOption = select.options[select.selectedIndex];

        const company = selectedOption.getAttribute('data-company');
        const title = selectedOption.getAttribute('data-title');

        document.getElementById('companyName').value = company || '';
        document.getElementById('jobTitle').value = title || '';

    }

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