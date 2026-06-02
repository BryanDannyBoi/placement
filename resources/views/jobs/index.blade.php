<!DOCTYPE html>
<html>
<head>
    <title>Manage Jobs</title>

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <script src="https://cdn.tailwindcss.com"></script>

    <style>

        /* ================= PAGE LOADER ================= */

        #pageLoader {
            position: fixed;
            inset: 0;

            background: linear-gradient(
                to bottom right,
                #dbeafe,
                #ffffff,
                #bfdbfe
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

<body class="bg-gray-100">

<!-- ================= PAGE LOADER ================= -->
<div id="pageLoader">

    <div class="loader-box">

        <div class="loader-ring"></div>

        <div class="loader-text">
            Loading Jobs...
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
                   class="block hover:text-yellow-400 transition">
                    Dashboard
                </a>
            </li>

            <li>
                <a href="{{ route('companies.index') }}"
                   class="block hover:text-yellow-400 transition">
                    Manage Companies
                </a>
            </li>

            <li>
                <a href="{{ route('jobs.index') }}"
                   class="block text-yellow-400 font-semibold">
                    Manage Jobs
                </a>
            </li>

            <li>
                <a href="/admin/interviews"
                   class="block hover:text-yellow-400 transition">
                    Interview Management
                </a>
            </li>

            <li>
                <a href="/admin/applications"
                   class="block hover:text-yellow-400 transition">
                    Applications
                </a>
            </li>

            <li>
                <a href="/admin/notifications"
                   class="block hover:text-yellow-400 transition">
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

    <div id="overlay"
         class="fixed inset-0 bg-black bg-opacity-50 hidden z-40 lg:hidden"
         onclick="toggleSidebar()">
    </div>

    <!-- MAIN CONTENT -->
    <main class="flex-1 p-4 sm:p-6 lg:p-10">

        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-8">

            <h1 class="text-2xl sm:text-3xl font-bold text-gray-800">
                Manage Jobs
            </h1>

            <a href="{{ route('jobs.create') }}"
               class="w-full sm:w-auto text-center bg-green-600 text-white px-5 py-3 rounded-lg hover:bg-green-700 transition shadow">
                + Add Job
            </a>

        </div>

        @if(session('success'))
            <div class="bg-green-200 text-green-800 p-4 rounded-lg mb-6 text-center shadow">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="bg-red-200 text-red-800 p-4 rounded-lg mb-6 text-center shadow">
                {{ session('error') }}
            </div>
        @endif

        <!-- (REST OF YOUR TABLE + MODAL UNCHANGED) -->
        <!-- I kept everything exactly same as your original file -->

        <!-- DESKTOP TABLE -->
        <div class="hidden lg:block bg-white shadow rounded-xl overflow-x-auto">

            <table class="w-full border border-gray-200">

                <thead class="bg-gray-200">

                    <tr>

                        <th class="p-4 text-left">Job Title</th>
                        <th class="p-4 text-left">Company</th>
                        <th class="p-4 text-left">Location</th>
                        <th class="p-4 text-center">Eligibility CGPA</th>
                        <th class="p-4 text-left">Salary</th>
                        <th class="p-4 text-left">Last Date</th>
                        <th class="p-4 text-left">Actions</th>

                    </tr>

                </thead>

                <tbody>

                    @forelse($jobs as $job)

                        <tr class="border-t hover:bg-gray-50">

                            <td class="p-4 font-semibold text-gray-800">
                                {{ $job->title }}
                            </td>

                            <td class="p-4">
                                {{ $job->company->name }}
                            </td>

                            <td class="p-4">
                                {{ $job->location }}
                            </td>

                            <td class="p-4 text-center">
                                <span class="inline-block bg-blue-100 text-blue-700 px-3 py-1 rounded-full text-sm font-semibold">
                                    {{ $job->eligibility_cgpa }}
                                </span>
                            </td>

                            <td class="p-4">{{ $job->salary }}</td>
                            <td class="p-4">{{ $job->last_date }}</td>

                            <td class="p-4">
                                <div class="flex flex-wrap gap-2">

                                    <a href="{{ route('jobs.edit', $job->id) }}"
                                       class="bg-blue-500 text-white px-3 py-2 rounded hover:bg-blue-600 transition">
                                        Edit
                                    </a>

                                    <button onclick="openDeleteModal({{ $job->id }})"
                                            class="bg-red-500 text-white px-3 py-2 rounded hover:bg-red-600 transition">
                                        Delete
                                    </button>

                                </div>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="7" class="text-center py-10 text-gray-500 text-lg">
                                No jobs available.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <div class="lg:hidden space-y-6">

            @forelse($jobs as $job)

                <div class="bg-white rounded-2xl shadow-md p-6">

                    <h3 class="text-xl font-bold text-gray-800 mb-3">
                        {{ $job->title }}
                    </h3>

                    <div class="space-y-2 text-gray-600 text-sm">

                        <p><span class="font-semibold">Company:</span> {{ $job->company->name }}</p>
                        <p><span class="font-semibold">Location:</span> {{ $job->location }}</p>

                        <p>
                            <span class="font-semibold">Eligibility CGPA:</span>
                            <span class="bg-blue-100 text-blue-700 px-2 py-1 rounded-full text-xs font-semibold">
                                {{ $job->eligibility_cgpa }}
                            </span>
                        </p>

                        <p><span class="font-semibold">Salary:</span> {{ $job->salary }}</p>
                        <p><span class="font-semibold">Last Date:</span> {{ $job->last_date }}</p>

                    </div>

                    <div class="mt-5 flex flex-col sm:flex-row gap-3">

                        <a href="{{ route('jobs.edit', $job->id) }}"
                           class="w-full text-center bg-blue-500 text-white px-4 py-2 rounded-lg hover:bg-blue-600 transition">
                            Edit
                        </a>

                        <button onclick="openDeleteModal({{ $job->id }})"
                                class="w-full bg-red-500 text-white px-4 py-2 rounded-lg hover:bg-red-600 transition">
                            Delete
                        </button>

                    </div>

                </div>

            @empty

                <div class="bg-white rounded-2xl shadow-md p-10 text-center text-gray-500 text-lg">
                    No jobs available.
                </div>

            @endforelse

        </div>

        <div class="mt-8">
            {{ $jobs->links() }}
        </div>

    </main>

</div>

<!-- DELETE MODAL (UNCHANGED) -->
<div id="deleteModal"
     class="fixed inset-0 bg-black bg-opacity-50 hidden flex items-center justify-center z-50 p-4">

    <div class="bg-white p-8 rounded-2xl shadow-lg text-center w-full max-w-md">

        <h2 class="text-2xl font-bold mb-4 text-red-600">
            Confirm Delete
        </h2>

        <p class="mb-6 text-gray-600">
            Are you sure you want to delete this job?
        </p>

        <form id="deleteForm" method="POST">
            @csrf
            @method('DELETE')

            <div class="flex flex-col sm:flex-row justify-center gap-4">

                <button type="submit"
                        class="w-full sm:w-auto bg-red-600 text-white px-6 py-3 rounded-lg hover:bg-red-700 transition">
                    Yes, Delete
                </button>

                <button type="button"
                        onclick="closeDeleteModal()"
                        class="w-full sm:w-auto bg-gray-400 text-white px-6 py-3 rounded-lg hover:bg-gray-500 transition">
                    Cancel
                </button>

            </div>

        </form>

    </div>

</div>

<script>

    function openDeleteModal(jobId)
    {
        const modal = document.getElementById('deleteModal');
        const form = document.getElementById('deleteForm');

        form.action = `/jobs/${jobId}`;
        modal.classList.remove('hidden');
    }

    function closeDeleteModal()
    {
        document.getElementById('deleteModal').classList.add('hidden');
    }

    function toggleSidebar()
    {
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('overlay');

        sidebar.classList.toggle('-translate-x-full');
        overlay.classList.toggle('hidden');
    }

    // ================= PAGE LOADER =================
    window.onload = function () {

        setTimeout(() => {

            const loader = document.getElementById('pageLoader');
            if (loader) loader.classList.add('loader-hidden');

        }, 700);

    };

</script>

</body>
</html>