<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Profiles</title>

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
            border: 6px solid #bfdbfe;
            border-top: 6px solid #3b82f6;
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
            Loading Student Profiles...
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
                   class="block text-yellow-400 font-semibold">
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
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-8">

            <div>

                <h1 class="text-2xl sm:text-3xl font-bold text-gray-800">
                    Student Profiles
                </h1>

                <p class="text-gray-600 mt-2">
                    View all registered students
                </p>

            </div>

            <a href="{{ route('admin.dashboard') }}"
               class="w-full sm:w-auto text-center bg-indigo-600 text-white px-5 py-3 rounded-lg hover:bg-indigo-700 transition shadow">
                Back Dashboard
            </a>

        </div>

        <!-- DESKTOP TABLE -->
        <div class="hidden lg:block bg-white shadow rounded-xl overflow-x-auto">

            <table class="w-full border border-gray-200">

                <thead class="bg-gray-200">

                    <tr>

                        <th class="p-4 text-left">
                            Student Name
                        </th>

                        <th class="p-4 text-left">
                            Department
                        </th>

                        <th class="p-4 text-left">
                            Register No
                        </th>

                        <th class="p-4 text-left">
                            CGPA
                        </th>

                        <th class="p-4 text-left">
                            Actions
                        </th>

                    </tr>

                </thead>

                <tbody>

                    @foreach($students as $student)

                        <tr class="border-t hover:bg-gray-50 transition">

                            <!-- NAME -->
                            <td class="p-4 font-semibold text-gray-800">
                                {{ $student->user->name }}
                            </td>

                            <!-- DEPARTMENT -->
                            <td class="p-4 text-gray-600">
                                {{ $student->department }}
                            </td>

                            <!-- REGISTER NO -->
                            <td class="p-4 text-gray-600">
                                {{ $student->register_no }}
                            </td>

                            <!-- CGPA -->
                            <td class="p-4 text-gray-600">
                                {{ $student->cgpa }}
                            </td>

                            <!-- ACTION -->
                            <td class="p-4">

                                <a href="{{ route('admin.students.show', $student->id) }}"
                                   class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600 transition">

                                    View Profile

                                </a>

                            </td>

                        </tr>

                    @endforeach

                </tbody>

            </table>

        </div>

        <!-- MOBILE CARDS -->
        <div class="lg:hidden space-y-6">

            @foreach($students as $student)

                <div class="bg-white rounded-2xl shadow-md p-6">

                    <!-- STUDENT NAME -->
                    <h3 class="text-xl font-bold text-gray-800 mb-3">
                        {{ $student->user->name }}
                    </h3>

                    <!-- DETAILS -->
                    <div class="space-y-2 text-gray-600 text-sm">

                        <p>
                            <span class="font-semibold">
                                Department:
                            </span>

                            {{ $student->department }}
                        </p>

                        <p>
                            <span class="font-semibold">
                                Register No:
                            </span>

                            {{ $student->register_no }}
                        </p>

                        <p>
                            <span class="font-semibold">
                                CGPA:
                            </span>

                            {{ $student->cgpa }}
                        </p>

                    </div>

                    <!-- ACTION BUTTON -->
                    <div class="mt-5">

                        <a href="{{ route('admin.students.show', $student->id) }}"
                           class="w-full block text-center bg-blue-500 text-white px-4 py-2 rounded-lg hover:bg-blue-600 transition">

                            View Full Profile

                        </a>

                    </div>

                </div>

            @endforeach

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