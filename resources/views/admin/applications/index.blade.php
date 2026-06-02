<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Applications | Admin Panel</title>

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
            Loading Applications...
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
                   class="block hover:text-yellow-400">
                    Manage Interviews
                </a>
            </li>

            <li>
                <a href="/admin/applications"
                   class="block text-yellow-400 font-semibold">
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

            <h1 class="text-2xl sm:text-3xl font-bold text-gray-800">
                Student Applications
            </h1>

            <p class="text-gray-600 mt-2 text-sm sm:text-base">
                Manage student applications, approvals, rejections and notifications
            </p>

        </div>

        <!-- SUCCESS MESSAGE -->
        @if(session('success'))

            <div class="bg-green-200 text-green-800 p-4 rounded-xl mb-6 shadow text-center">

                {{ session('success') }}

            </div>

        @endif

        <!-- FILTER + SEARCH -->
        <div class="bg-white p-5 sm:p-6 rounded-2xl shadow mb-6 border border-gray-200">

            <form method="GET"
                  action="{{ route('admin.applications') }}"
                  id="searchForm">

                <div class="grid grid-cols-1 lg:grid-cols-12 gap-4">

                    <!-- SEARCH -->
                    <div class="lg:col-span-5">

                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Search Applications
                        </label>

                        <input type="text"
                               name="search"
                               id="liveSearch"
                               value="{{ request('search') }}"
                               placeholder="Type student, job, company, or status..."
                               class="w-full border border-gray-300 rounded-xl px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:outline-none">

                    </div>

                    <!-- FILTER -->
                    <div class="lg:col-span-3">

                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Filter By
                        </label>

                        <select name="filter"
                                id="filterSelect"
                                class="w-full border border-gray-300 rounded-xl px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:outline-none">

                            <option value="">
                                Select Filter
                            </option>

                            <option value="student"
                                {{ request('filter') == 'student' ? 'selected' : '' }}>
                                Student Name
                            </option>

                            <option value="job"
                                {{ request('filter') == 'job' ? 'selected' : '' }}>
                                Job Title
                            </option>

                            <option value="company"
                                {{ request('filter') == 'company' ? 'selected' : '' }}>
                                Company
                            </option>

                            <option value="status"
                                {{ request('filter') == 'status' ? 'selected' : '' }}>
                                Status
                            </option>

                        </select>

                    </div>

                    <!-- SEARCH BUTTON -->
                    <div class="lg:col-span-2 flex items-end">

                        <button type="submit"
                                class="w-full bg-blue-600 text-white font-semibold px-4 py-3 rounded-xl hover:bg-blue-700 transition shadow">

                            Search

                        </button>

                    </div>

                    <!-- RESET BUTTON -->
                    <div class="lg:col-span-2 flex items-end">

                        <a href="{{ route('admin.applications') }}"
                           class="block w-full text-center bg-gray-600 text-white font-semibold px-4 py-3 rounded-xl hover:bg-gray-700 transition shadow">

                            Reset

                        </a>

                    </div>

                </div>

            </form>

        </div>

        <!-- DESKTOP TABLE -->
        <div class="hidden lg:block bg-white shadow rounded-2xl overflow-x-auto">

            <table class="w-full border border-gray-200">

                <thead class="bg-gray-200">
                    <tr>
                        <th class="p-4 text-left">Student Name</th>
                        <th class="p-4 text-left">Job Title</th>
                        <th class="p-4 text-left">Company</th>
                        <th class="p-4 text-left">Status</th>
                        <th class="p-4 text-left">Actions</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($applications as $app)

                        <tr class="border-t hover:bg-gray-50 transition">

                            <td class="p-4 font-medium text-gray-800">
                                {{ $app->student->name ?? 'N/A' }}
                            </td>

                            <td class="p-4">
                                {{ $app->job->title ?? 'N/A' }}
                            </td>

                            <td class="p-4">
                                {{ $app->job->company->name ?? 'N/A' }}
                            </td>

                            <td class="p-4">

                                @if(strtolower($app->status) == 'pending')
                                    <span class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full text-sm font-semibold">Pending</span>
                                @elseif(strtolower($app->status) == 'accepted')
                                    <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-sm font-semibold">Accepted</span>
                                @elseif(strtolower($app->status) == 'withdrawn')
                                    <span class="bg-orange-100 text-orange-700 px-3 py-1 rounded-full text-sm font-semibold">Withdrawn</span>
                                @else
                                    <span class="bg-red-100 text-red-700 px-3 py-1 rounded-full text-sm font-semibold">Rejected</span>
                                @endif

                            </td>

                            <td class="p-4">

                                @if(strtolower($app->status) == 'withdrawn')

                                    <div class="flex gap-2">
                                        <button disabled class="bg-gray-400 px-3 py-2 rounded">Accept</button>
                                        <button disabled class="bg-gray-400 px-3 py-2 rounded">Reject</button>
                                        <button disabled class="bg-gray-400 px-3 py-2 rounded">Send Mail</button>
                                    </div>

                                @else

                                    <div class="flex gap-2">

                                        <form method="POST" action="/admin/applications/{{ $app->id }}/accept">
                                            @csrf
                                            <button class="bg-green-600 text-white px-3 py-2 rounded">Accept</button>
                                        </form>

                                        <form method="POST" action="/admin/applications/{{ $app->id }}/reject">
                                            @csrf
                                            <button class="bg-red-600 text-white px-3 py-2 rounded">Reject</button>
                                        </form>

                                        <a class="bg-yellow-500 text-white px-3 py-2 rounded"
                                           href="{{ route('admin.notifications', [
                                                'application_id' => $app->id,
                                                'job_id' => $app->job->id,
                                                'status' => $app->status
                                           ]) }}">
                                            Send Mail
                                        </a>

                                    </div>

                                @endif

                            </td>

                        </tr>

                    @empty
                        <tr>
                            <td colspan="5" class="p-6 text-center text-gray-500">
                                No applications found.
                            </td>
                        </tr>
                    @endforelse

                </tbody>
            </table>
        </div>

        <!-- MOBILE CARDS -->
        <div class="lg:hidden space-y-6">

            @forelse($applications as $app)
                <div class="bg-white rounded-2xl shadow-md p-5">

                    <h2 class="text-xl font-bold text-gray-800">
                        {{ $app->student->name ?? 'N/A' }}
                    </h2>

                    <p class="text-gray-500 text-sm mt-1">
                        {{ $app->job->title ?? 'N/A' }}
                    </p>

                </div>
            @empty
                <div class="bg-white p-10 text-center text-gray-500">
                    No applications found.
                </div>
            @endforelse

        </div>

        <div class="mt-8">
            {{ $applications->appends(request()->query())->links() }}
        </div>

    </main>

</div>

<!-- JAVASCRIPT -->
<script>

    // ================= PAGE LOADER =================

    window.onload = function () {

        setTimeout(() => {

            document.getElementById('pageLoader')
                .classList.add('loader-hidden');

        }, 700);

    };

    function toggleSidebar() {

        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('overlay');

        sidebar.classList.toggle('-translate-x-full');
        overlay.classList.toggle('hidden');

    }

</script>

</body>
</html>