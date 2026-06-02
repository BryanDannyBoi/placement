<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Assessment Question</title>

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
            Loading Edit Assessment...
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
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-8">

            <h1 class="text-2xl sm:text-3xl font-bold text-gray-800">
                Edit Question
            </h1>

            <a href="/admin/assessments"
               class="w-full sm:w-auto text-center bg-gray-700 text-white px-5 py-3 rounded-lg hover:bg-gray-800 transition shadow">
                ← Back to Assessments
            </a>

        </div>

        <!-- FORM CARD -->
        <div class="bg-white rounded-2xl shadow-lg p-6 lg:p-8 max-w-4xl">

            <form method="POST"
                  action="/admin/assessments/update/{{ $question->id }}">

                @csrf

                <!-- TYPE -->
                <div class="mb-5">

                    <label class="block text-gray-700 font-semibold mb-2">
                        Assessment Type
                    </label>

                    <select name="type"
                            class="w-full p-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-400">

                        <option value="aptitude"
                            {{ $question->type == 'aptitude' ? 'selected' : '' }}>
                            Aptitude
                        </option>

                        <option value="technical"
                            {{ $question->type == 'technical' ? 'selected' : '' }}>
                            Technical
                        </option>

                        <option value="logical"
                            {{ $question->type == 'logical' ? 'selected' : '' }}>
                            Logical
                        </option>

                    </select>

                </div>

                <!-- QUESTION -->
                <div class="mb-5">

                    <label class="block text-gray-700 font-semibold mb-2">
                        Question
                    </label>

                    <input type="text"
                           name="question"
                           value="{{ $question->question }}"
                           class="w-full p-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-400">

                </div>

                <!-- OPTIONS -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-5">

                    <div>

                        <label class="block text-gray-700 font-semibold mb-2">
                            Option A
                        </label>

                        <input type="text"
                               name="option_a"
                               value="{{ $question->option_a }}"
                               class="w-full p-3 border border-gray-300 rounded-lg">

                    </div>

                    <div>

                        <label class="block text-gray-700 font-semibold mb-2">
                            Option B
                        </label>

                        <input type="text"
                               name="option_b"
                               value="{{ $question->option_b }}"
                               class="w-full p-3 border border-gray-300 rounded-lg">

                    </div>

                    <div>

                        <label class="block text-gray-700 font-semibold mb-2">
                            Option C
                        </label>

                        <input type="text"
                               name="option_c"
                               value="{{ $question->option_c }}"
                               class="w-full p-3 border border-gray-300 rounded-lg">

                    </div>

                    <div>

                        <label class="block text-gray-700 font-semibold mb-2">
                            Option D
                        </label>

                        <input type="text"
                               name="option_d"
                               value="{{ $question->option_d }}"
                               class="w-full p-3 border border-gray-300 rounded-lg">

                    </div>

                </div>

                <!-- CORRECT ANSWER -->
                <div class="mb-8">

                    <label class="block text-gray-700 font-semibold mb-2">
                        Correct Answer
                    </label>

                    <select name="correct_answer"
                            class="w-full p-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-400">

                        <option value="A"
                            {{ $question->correct_answer == 'A' ? 'selected' : '' }}>
                            A
                        </option>

                        <option value="B"
                            {{ $question->correct_answer == 'B' ? 'selected' : '' }}>
                            B
                        </option>

                        <option value="C"
                            {{ $question->correct_answer == 'C' ? 'selected' : '' }}>
                            C
                        </option>

                        <option value="D"
                            {{ $question->correct_answer == 'D' ? 'selected' : '' }}>
                            D
                        </option>

                    </select>

                </div>

                <!-- BUTTON -->
                <button class="w-full bg-blue-600 text-white py-3 rounded-lg hover:bg-blue-700 transition shadow font-semibold">
                    Update Question
                </button>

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