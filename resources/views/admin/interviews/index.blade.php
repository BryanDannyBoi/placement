<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Interviews</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <style>

        /* ================= PAGE LOADER ================= */

        #pageLoader {
            position: fixed;
            inset: 0;
            background: linear-gradient(to bottom right, #f3e8ff, #ffffff, #e9d5ff);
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
            border: 6px solid #d8b4fe;
            border-top: 6px solid #7e22ce;
            border-radius: 50%;
            animation: spin 1s linear infinite;
            margin: auto;
        }

        .loader-text {
            margin-top: 18px;
            font-size: 18px;
            font-weight: bold;
            color: #6b21a8;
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
            Loading Manage Interviews...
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
         onclick="toggleSidebar()"></div>

    <!-- MAIN CONTENT -->
    <main class="flex-1 p-4 sm:p-6 lg:p-10">

        <!-- HEADER -->
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-8">

            <div>

                <h1 class="text-2xl sm:text-3xl font-bold text-gray-800">
                    Manage Interviews
                </h1>

                <p class="text-gray-600 mt-2 text-sm sm:text-base">
                    View, organize and manage all scheduled interviews
                </p>

            </div>

            <a href="/admin/interviews/create"
               class="w-full sm:w-auto text-center bg-green-600 text-white px-5 py-3 rounded-xl hover:bg-green-700 transition shadow">

                + Schedule Interview

            </a>

        </div>

        <!-- SUCCESS MESSAGE -->
        @if(session('success'))

            <div class="bg-green-100 border border-green-300 text-green-800 p-4 rounded-xl mb-6 shadow text-center">

                {{ session('success') }}

            </div>

        @endif

        <!-- INTERVIEW GRID -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">

            @foreach($interviews as $i)

                <div class="bg-white rounded-2xl shadow-md p-6 hover:shadow-xl transition duration-300 border border-gray-100">

                    <!-- TOP -->
                    <div class="flex justify-between items-start mb-4">

                        <div>

                            <h2 class="text-xl font-bold text-gray-800">
                                {{ $i->company_name }}
                            </h2>

                            <p class="text-gray-500 text-sm mt-1">
                                {{ $i->job_title }}
                            </p>

                        </div>

                        <span class="px-3 py-1 rounded-full text-xs font-semibold
                            {{ $i->mode == 'Online'
                                ? 'bg-blue-100 text-blue-700'
                                : 'bg-purple-100 text-purple-700' }}">

                            {{ $i->mode }}

                        </span>

                    </div>

                    <!-- DETAILS -->
                    <div class="space-y-3 text-sm text-gray-700 mb-5">

                        <div class="flex justify-between">
                            <span class="font-semibold">Date</span>
                            <span>{{ $i->interview_date }}</span>
                        </div>

                        <div class="flex justify-between">
                            <span class="font-semibold">Time</span>
                            <span>{{ $i->interview_time }}</span>
                        </div>

                    </div>

                    <!-- FEEDBACK DISPLAY -->
                    @if($i->rating || $i->feedback)

                        <div class="bg-gray-50 border border-gray-200 rounded-xl p-4 mb-5">

                            <h3 class="font-bold text-gray-800 mb-2">
                                Feedback Summary
                            </h3>

                            @if($i->rating)

                                <p class="text-sm text-yellow-600 font-semibold mb-2">
                                    Rating: ⭐ {{ $i->rating }}/5
                                </p>

                            @endif

                            @if($i->feedback)

                                <p class="text-sm text-gray-700 leading-relaxed">
                                    {{ $i->feedback }}
                                </p>

                            @endif

                        </div>

                    @endif

                    <!-- ACTIONS -->
                    <div class="flex flex-col gap-3">

                        <!-- DELETE -->
                        <a href="/admin/interviews/delete/{{ $i->id }}"
                           onclick="return confirm('Delete this interview?')"
                           class="block text-center bg-red-500 text-white px-4 py-2 rounded-lg hover:bg-red-600 transition">

                            Delete Interview

                        </a>

                        <!-- FEEDBACK BUTTON -->
                        <button
                            onclick="openFeedbackModal(
                                '{{ $i->id }}',
                                '{{ $i->rating }}',
                                `{{ $i->feedback }}`
                            )"

                            class="block w-full text-center bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700 transition">

                            {{ $i->feedback ? 'Update Feedback' : 'Interview Feedback' }}

                        </button>

                    </div>

                </div>

            @endforeach

        </div>

    </main>

</div>

<!-- FEEDBACK MODAL -->
<div id="feedbackModal"
     class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4">

    <div class="bg-white w-full max-w-lg rounded-2xl shadow-2xl overflow-hidden">

        <!-- HEADER -->
        <div class="bg-indigo-600 text-white px-6 py-4 flex justify-between items-center">

            <h2 class="text-xl font-bold">
                Interview Feedback
            </h2>

            <button onclick="closeFeedbackModal()"
                    class="text-white text-2xl leading-none hover:text-gray-200">

                ×

            </button>

        </div>

        <!-- BODY -->
        <div class="p-6">

            <form id="feedbackForm" method="POST">

                @csrf

                <input type="hidden"
                       name="interview_id"
                       id="interview_id">

                <!-- RATING -->
                <div class="mb-5">

                    <label class="block font-semibold text-gray-700 mb-2">
                        Rating (1–5)
                    </label>

                    <input type="number"
                           name="rating"
                           id="rating"
                           min="1"
                           max="5"
                           class="w-full p-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500">

                </div>

                <!-- FEEDBACK -->
                <div class="mb-6">

                    <label class="block font-semibold text-gray-700 mb-2">
                        Feedback
                    </label>

                    <textarea name="feedback"
                              id="feedback"
                              rows="5"
                              placeholder="Enter interview feedback here..."
                              class="w-full p-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500 resize-none"></textarea>

                </div>

                <!-- BUTTONS -->
                <div class="flex justify-end gap-3">

                    <button type="button"
                            onclick="closeFeedbackModal()"
                            class="px-5 py-2 bg-gray-400 text-white rounded-lg hover:bg-gray-500 transition">

                        Cancel

                    </button>

                    <button type="submit"
                            class="px-5 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition">

                        Save Feedback

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

<!-- JS -->
<script>

function toggleSidebar() {

    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('overlay');

    sidebar.classList.toggle('-translate-x-full');
    overlay.classList.toggle('hidden');
}

// OPEN FEEDBACK MODAL
function openFeedbackModal(id, rating = '', feedback = '') {

    document.getElementById('feedbackModal')
        .classList.remove('hidden');

    document.getElementById('interview_id').value = id;

    document.getElementById('rating').value = rating ?? '';

    document.getElementById('feedback').value = feedback ?? '';

    document.getElementById('feedbackForm').action =
        `/admin/interviews/${id}/feedback`;
}

// CLOSE FEEDBACK MODAL
function closeFeedbackModal() {

    document.getElementById('feedbackModal')
        .classList.add('hidden');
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