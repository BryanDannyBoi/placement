<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Assessments</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <style>

        /* ================= PAGE LOADER ================= */

        #pageLoader {
            position: fixed;
            inset: 0;
            background: linear-gradient(to bottom right, #fef9c3, #ffffff, #fde68a);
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
            border-top: 6px solid #ca8a04;
            border-radius: 50%;
            animation: spin 1s linear infinite;
            margin: auto;
        }

        .loader-text {
            margin-top: 18px;
            font-size: 18px;
            font-weight: bold;
            color: #a16207;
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
            Loading Assessments...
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
                   class="block text-yellow-400 font-semibold">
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
                Manage Assessments
            </h1>

        </div>

        <!-- SUCCESS MESSAGE -->
        @if(session('success'))

            <div class="bg-green-200 text-green-800 p-4 rounded-lg mb-6 text-center shadow">
                {{ session('success') }}
            </div>

        @endif

        <!-- ADD QUESTION FORM -->
        <div class="bg-white rounded-2xl shadow-lg p-6 mb-8">

            <h2 class="text-2xl font-bold text-gray-800 mb-6">
                Add New Question
            </h2>

            <form method="POST"
                  action="{{ route('admin.assessments.store') }}">

                @csrf

                <!-- TYPE -->
                <div class="mb-4">

                    <label class="block text-gray-700 font-semibold mb-2">
                        Assessment Type
                    </label>

                    <select name="type"
                            class="w-full p-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-400">

                        <option value="">
                            Select Type
                        </option>

                        <option value="aptitude">
                            Aptitude
                        </option>

                        <option value="technical">
                            Technical
                        </option>

                        <option value="logical">
                            Logical
                        </option>

                    </select>

                </div>

                <!-- QUESTION -->
                <div class="mb-4">

                    <label class="block text-gray-700 font-semibold mb-2">
                        Question
                    </label>

                    <input type="text"
                           name="question"
                           placeholder="Enter question"
                           class="w-full p-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-400">

                </div>

                <!-- OPTIONS -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">

                    <input type="text"
                           name="option_a"
                           placeholder="Option A"
                           class="w-full p-3 border border-gray-300 rounded-lg">

                    <input type="text"
                           name="option_b"
                           placeholder="Option B"
                           class="w-full p-3 border border-gray-300 rounded-lg">

                    <input type="text"
                           name="option_c"
                           placeholder="Option C"
                           class="w-full p-3 border border-gray-300 rounded-lg">

                    <input type="text"
                           name="option_d"
                           placeholder="Option D"
                           class="w-full p-3 border border-gray-300 rounded-lg">

                </div>

                <!-- CORRECT ANSWER -->
                <div class="mb-6">

                    <label class="block text-gray-700 font-semibold mb-2">
                        Correct Answer
                    </label>

                    <select name="correct_answer"
                            class="w-full p-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-400">

                        <option value="">
                            Select Correct Answer
                        </option>

                        <option value="A">A</option>
                        <option value="B">B</option>
                        <option value="C">C</option>
                        <option value="D">D</option>

                    </select>

                </div>

                <!-- BUTTON -->
                <button class="w-full bg-green-600 text-white py-3 rounded-lg hover:bg-green-700 transition shadow font-semibold">
                    Add Question
                </button>

            </form>

        </div>

        <!-- QUESTIONS LIST -->
        <div class="bg-white rounded-2xl shadow-lg p-6">

            <h2 class="text-2xl font-bold text-gray-800 mb-6">
                All Questions
            </h2>

            <!-- DESKTOP TABLE -->
            <div class="hidden lg:block overflow-x-auto">

                <table class="w-full border border-gray-200">

                    <thead class="bg-gray-200">

                        <tr>

                            <th class="p-4 text-left">
                                Question
                            </th>

                            <th class="p-4 text-left">
                                Type
                            </th>

                            <th class="p-4 text-left">
                                Correct Answer
                            </th>

                            <th class="p-4 text-left">
                                Actions
                            </th>

                        </tr>

                    </thead>

                    <tbody>

                        @foreach($questions as $q)

                            <tr class="border-t hover:bg-gray-50 transition">

                                <td class="p-4 font-semibold text-gray-800">
                                    {{ $q->question }}
                                </td>

                                <td class="p-4 text-gray-600 capitalize">
                                    {{ $q->type }}
                                </td>

                                <td class="p-4 text-gray-600">
                                    {{ $q->correct_answer }}
                                </td>

                                <td class="p-4">

                                    <div class="flex flex-wrap gap-2">

                                        <!-- EDIT -->
                                        <a href="/admin/assessments/edit/{{ $q->id }}"
                                           class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600 transition">
                                            Edit
                                        </a>

                                        <!-- DELETE -->
                                        <a href="/admin/assessments/delete/{{ $q->id }}"
                                           class="bg-red-500 text-white px-4 py-2 rounded hover:bg-red-600 transition"
                                           onclick="return confirm('Delete this question?')">
                                            Delete
                                        </a>

                                    </div>

                                </td>

                            </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>

            <!-- MOBILE CARDS -->
            <div class="lg:hidden space-y-6">

                @foreach($questions as $q)

                    <div class="bg-gray-50 border rounded-2xl p-5 shadow-sm">

                        <h3 class="text-lg font-bold text-gray-800 mb-3">
                            {{ $q->question }}
                        </h3>

                        <div class="space-y-2 text-sm text-gray-600">

                            <p>
                                <span class="font-semibold">
                                    Type:
                                </span>

                                {{ $q->type }}
                            </p>

                            <p>
                                <span class="font-semibold">
                                    Correct Answer:
                                </span>

                                {{ $q->correct_answer }}
                            </p>

                        </div>

                        <!-- ACTIONS -->
                        <div class="mt-5 flex flex-col sm:flex-row gap-3">

                            <!-- EDIT -->
                            <a href="/admin/assessments/edit/{{ $q->id }}"
                               class="w-full text-center bg-blue-500 text-white px-4 py-2 rounded-lg hover:bg-blue-600 transition">
                                Edit
                            </a>

                            <!-- DELETE -->
                            <a href="/admin/assessments/delete/{{ $q->id }}"
                               class="w-full text-center bg-red-500 text-white px-4 py-2 rounded-lg hover:bg-red-600 transition"
                               onclick="return confirm('Delete this question?')">
                                Delete
                            </a>

                        </div>

                    </div>

                @endforeach

            </div>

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