<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Company Statistics</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <style>

        /* ================= PAGE LOADER ================= */

        #pageLoader {
            position: fixed;
            inset: 0;

            /* YELLOW THEME */
            background: linear-gradient(
                to bottom right,
                #fef9c3,
                #ffffff,
                #fde68a
            );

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
            border: 6px solid #fde68a;
            border-top: 6px solid #f59e0b;
            border-radius: 50%;
            animation: spin 1s linear infinite;
            margin: auto;
        }

        .loader-text {
            margin-top: 18px;
            font-size: 18px;
            font-weight: bold;
            color: #b45309;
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
            Loading Company Statistics...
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

            <li><a href="{{ route('admin.dashboard') }}" class="block hover:text-yellow-400 transition">Dashboard</a></li>

            <li><a href="{{ route('companies.index') }}" class="block text-yellow-400 font-semibold">Manage Companies</a></li>

            <li><a href="{{ route('jobs.index') }}" class="block hover:text-yellow-400 transition">Manage Jobs</a></li>

            <li><a href="/admin/interviews" class="block hover:text-yellow-400 transition">Interview Management</a></li>

            <li><a href="/admin/applications" class="block hover:text-yellow-400 transition">Applications</a></li>

            <li><a href="/admin/notifications" class="block hover:text-yellow-400 transition">Email Notifications</a></li>

            <li><a href="/admin/assessments" class="block hover:text-yellow-400">Assessments</a></li>

            <li><a href="/admin/students" class="block hover:text-yellow-400">Student Profiles</a></li>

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

        <div class="flex flex-col lg:flex-row lg:justify-between lg:items-center gap-4 mb-8">

            <div>

                <h1 class="text-2xl sm:text-3xl font-bold text-gray-800">
                    {{ $company->name }} - Statistics
                </h1>

                <p class="text-gray-600 mt-2 text-sm md:text-base">
                    Company performance overview
                </p>

            </div>

            <a href="{{ route('companies.index') }}"
               class="w-full sm:w-auto text-center bg-blue-600 text-white px-5 py-3 rounded-lg hover:bg-blue-700 transition shadow">
                Back to Companies
            </a>

        </div>

        <!-- STATS CARDS -->
        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5 mb-10">

            <div class="bg-white shadow rounded-2xl p-6 border-l-4 border-blue-500 hover:shadow-lg transition">
                <h3 class="text-gray-500 text-sm font-semibold">Total Jobs Posted</h3>
                <p class="text-3xl font-bold text-blue-600 mt-3">{{ $totalJobs ?? 0 }}</p>
            </div>

            <div class="bg-white shadow rounded-2xl p-6 border-l-4 border-green-500 hover:shadow-lg transition">
                <h3 class="text-gray-500 text-sm font-semibold">Total Applications</h3>
                <p class="text-3xl font-bold text-green-600 mt-3">{{ $totalApplications ?? 0 }}</p>
            </div>

            <div class="bg-white shadow rounded-2xl p-6 border-l-4 border-yellow-500 hover:shadow-lg transition">
                <h3 class="text-gray-500 text-sm font-semibold">Students Accepted</h3>
                <p class="text-3xl font-bold text-yellow-500 mt-3">{{ $acceptedStudents ?? 0 }}</p>
            </div>

            <div class="bg-white shadow rounded-2xl p-6 border-l-4 border-red-500 hover:shadow-lg transition">
                <h3 class="text-gray-500 text-sm font-semibold">Students Rejected</h3>
                <p class="text-3xl font-bold text-red-500 mt-3">{{ $rejectedStudents ?? 0 }}</p>
            </div>

        </div>

        <div class="bg-white shadow rounded-2xl p-6 mb-10 border-l-4 border-purple-500">

            <h2 class="text-lg md:text-xl font-bold text-gray-800 mb-3">
                Pending Applications
            </h2>

            <p class="text-4xl font-bold text-purple-600">
                {{ $pendingStudents ?? 0 }}
            </p>

        </div>

        <!-- JOB PERFORMANCE -->
        <div class="bg-white shadow rounded-2xl p-4 md:p-6">

            <div class="mb-6">
                <h2 class="text-2xl font-bold text-gray-800">
                    Job-wise Performance
                </h2>
                <p class="text-gray-500 mt-1 text-sm">
                    Detailed analytics for every posted job
                </p>
            </div>

            <div class="hidden lg:block overflow-x-auto">

                <table class="w-full border border-gray-200 rounded-lg overflow-hidden">

                    <thead class="bg-gray-200">
                        <tr>
                            <th class="p-4 text-left">Job Title</th>
                            <th class="p-4 text-left">Applications</th>
                            <th class="p-4 text-left">Selected</th>
                            <th class="p-4 text-left">Rejected</th>
                            <th class="p-4 text-left">Pending</th>
                            <th class="p-4 text-left">Interviews</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($jobStats as $job)

                            <tr class="border-t hover:bg-gray-50 transition">

                                <td class="p-4 font-semibold text-gray-800">{{ $job['title'] }}</td>
                                <td class="p-4 text-blue-600 font-bold">{{ $job['applications'] }}</td>
                                <td class="p-4 text-green-600 font-bold">{{ $job['selected'] }}</td>
                                <td class="p-4 text-red-600 font-bold">{{ $job['rejected'] }}</td>
                                <td class="p-4 text-purple-600 font-bold">{{ $job['pending'] }}</td>
                                <td class="p-4 text-yellow-600 font-bold">{{ $job['interviews'] }}</td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="6" class="p-6 text-center text-gray-500">
                                    No jobs available for this company yet.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </main>

</div>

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

            const loader = document.getElementById('pageLoader');
            if (loader) {
                loader.classList.add('loader-hidden');
            }

        }, 700);

    };

</script>

</body>
</html>