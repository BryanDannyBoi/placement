<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Interview Schedule</title>
    <script src="https://cdn.tailwindcss.com"></script>

    <style>

        /* ================= PAGE LOADER ================= */

        #page-loader {
            position: fixed;
            inset: 0;
            background: white;
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 99999;
            transition: opacity 0.5s ease;
        }

        .loader-spinner {
            width: 60px;
            height: 60px;
            border: 6px solid #dbeafe;
            border-top: 6px solid #2563eb;
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {

            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(360deg);
            }

        }

    </style>

</head>

<body class="bg-gradient-to-br from-blue-50 via-white to-blue-100 min-h-screen">

<!-- PAGE LOADER -->
<div id="page-loader">
    <div class="loader-spinner"></div>
</div>

<!-- NAVBAR -->
<nav class="bg-blue-700 text-white shadow-lg sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 py-4 flex flex-col sm:flex-row justify-between items-center gap-4">

        <h1 class="text-xl sm:text-2xl md:text-3xl font-bold text-center sm:text-left">
            Interview Schedule
        </h1>

        <a href="/student/dashboard"
           class="bg-white text-blue-700 px-4 sm:px-5 py-2 rounded-lg font-semibold hover:bg-blue-100 transition text-sm sm:text-base w-full sm:w-auto text-center">
            Back
        </a>

    </div>
</nav>

<!-- MAIN CONTENT -->
<div class="max-w-7xl mx-auto py-8 sm:py-10 px-4 sm:px-6">

    <!-- PAGE TITLE -->
    <div class="text-center mb-8 sm:mb-10">
        <h2 class="text-3xl sm:text-4xl font-extrabold text-blue-700 mb-3">
            Your Relevant Interviews
        </h2>

        <p class="text-gray-600 text-sm sm:text-base md:text-lg max-w-3xl mx-auto">
            Stay updated with all scheduled interviews based on your job applications.
        </p>
    </div>

    <!-- SUCCESS MESSAGE -->
    @if(session('success'))
        <div class="bg-green-200 text-green-800 p-4 rounded-xl text-center mb-6 shadow">
            {{ session('success') }}
        </div>
    @endif

    <!-- SEARCH + FILTER -->
    <div class="mb-8 grid grid-cols-1 md:grid-cols-3 gap-4">

        <!-- Search Box -->
        <input
            type="text"
            id="interviewSearch"
            placeholder="Search by company, job title, or location..."
            class="p-4 border rounded-xl shadow focus:outline-none focus:ring-2 focus:ring-blue-500 w-full"
            onkeyup="filterInterviews()"
        >

        <!-- Filter Dropdown -->
        <select
            id="filterType"
            class="p-4 border rounded-xl shadow focus:outline-none focus:ring-2 focus:ring-blue-500 w-full"
            onchange="filterInterviews()"
        >
            <option value="all">All</option>
            <option value="company">Company</option>
            <option value="job">Job Title</option>
            <option value="location">Location</option>
            <option value="mode">Mode</option>
        </select>

        <!-- Reset -->
        <button
            onclick="resetFilters()"
            class="bg-gray-700 text-white rounded-xl px-4 py-3 hover:bg-gray-800 transition w-full">
            Reset Filters
        </button>

    </div>

    <!-- NOT FOUND -->
    <div id="notFoundMessage"
         class="hidden text-center text-red-600 text-xl sm:text-2xl font-bold mt-10 mb-8">
        Not Found
    </div>

    <!-- DESKTOP TABLE -->
    <div class="hidden lg:block bg-white shadow-xl rounded-2xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full border-collapse">

                <thead class="bg-blue-600 text-white">
                    <tr>
                        <th class="p-4 text-left">Company</th>
                        <th class="p-4 text-left">Job Title</th>
                        <th class="p-4 text-left">Date</th>
                        <th class="p-4 text-left">Time</th>
                        <th class="p-4 text-left">Mode</th>
                        <th class="p-4 text-left">Location</th>
                        <th class="p-4 text-left">Notes</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($interviews as $i)
                        <tr class="border-t hover:bg-blue-50 transition interview-row"
                            data-company="{{ strtolower($i->company_name) }}"
                            data-job="{{ strtolower($i->job_title) }}"
                            data-location="{{ strtolower($i->location) }}"
                            data-mode="{{ strtolower($i->mode) }}">

                            <td class="p-4">{{ $i->company_name }}</td>

                            <td class="p-4 font-semibold text-gray-800">
                                {{ $i->job_title }}
                            </td>

                            <td class="p-4">
                                {{ \Carbon\Carbon::parse($i->interview_date)->format('d M Y') }}
                            </td>

                            <td class="p-4">
                                {{ \Carbon\Carbon::parse($i->interview_time)->format('h:i A') }}
                            </td>

                            <td class="p-4">
                                @if(strtolower($i->mode) == 'online')
                                    <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-sm font-semibold">
                                        Online
                                    </span>
                                @else
                                    <span class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full text-sm font-semibold">
                                        Offline
                                    </span>
                                @endif
                            </td>

                            <td class="p-4">{{ $i->location }}</td>

                            <td class="p-4">
                                {{ $i->notes ?? 'N/A' }}
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="p-8 text-center text-gray-500 text-lg">
                                No interviews scheduled for your applications yet.
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>
    </div>

    <!-- MOBILE CARD VIEW -->
    <div class="lg:hidden space-y-6">

        @forelse($interviews as $i)

            <div class="bg-white rounded-2xl shadow-lg p-6 interview-row"
                 data-company="{{ strtolower($i->company_name) }}"
                 data-job="{{ strtolower($i->job_title) }}"
                 data-location="{{ strtolower($i->location) }}"
                 data-mode="{{ strtolower($i->mode) }}">

                <div class="text-center mb-4">
                    <h3 class="text-2xl font-bold text-blue-700">
                        {{ $i->job_title }}
                    </h3>

                    <p class="text-gray-600 font-medium mt-1">
                        {{ $i->company_name }}
                    </p>
                </div>

                <div class="space-y-3 text-center text-sm sm:text-base">

                    <p>
                        <span class="font-semibold text-gray-700">Date:</span>
                        {{ \Carbon\Carbon::parse($i->interview_date)->format('d M Y') }}
                    </p>

                    <p>
                        <span class="font-semibold text-gray-700">Time:</span>
                        {{ \Carbon\Carbon::parse($i->interview_time)->format('h:i A') }}
                    </p>

                    <p>
                        <span class="font-semibold text-gray-700">Mode:</span>
                        @if(strtolower($i->mode) == 'online')
                            <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-sm font-semibold">
                                Online
                            </span>
                        @else
                            <span class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full text-sm font-semibold">
                                Offline
                            </span>
                        @endif
                    </p>

                    <p>
                        <span class="font-semibold text-gray-700">Location:</span>
                        {{ $i->location }}
                    </p>

                    <p>
                        <span class="font-semibold text-gray-700">Notes:</span>
                        {{ $i->notes ?? 'N/A' }}
                    </p>

                </div>

            </div>

        @empty

            <div class="bg-white rounded-2xl shadow-lg p-8 text-center text-gray-500">
                No interviews scheduled for your applications yet.
            </div>

        @endforelse

    </div>

</div>

<!-- SCRIPT -->
<script>

    // ================= PAGE LOADER =================

    window.addEventListener('load', function () {

        const loader =
            document.getElementById('page-loader');

        loader.style.opacity = '0';

        setTimeout(() => {

            loader.style.display = 'none';

        }, 500);

    });

    // ================= SEARCH FILTER =================

    function filterInterviews() {

        const searchValue =
            document.getElementById('interviewSearch')
            .value
            .toLowerCase();

        const filterType =
            document.getElementById('filterType')
            .value;

        const rows =
            document.querySelectorAll('.interview-row');

        const notFound =
            document.getElementById('notFoundMessage');

        let visibleCount = 0;

        rows.forEach(row => {

            const company =
                row.dataset.company;

            const job =
                row.dataset.job;

            const location =
                row.dataset.location;

            const mode =
                row.dataset.mode;

            let match = false;

            if (filterType === 'all') {

                match =
                    company.includes(searchValue) ||
                    job.includes(searchValue) ||
                    location.includes(searchValue) ||
                    mode.includes(searchValue);

            }

            else if (filterType === 'company') {

                match =
                    company.includes(searchValue);

            }

            else if (filterType === 'job') {

                match =
                    job.includes(searchValue);

            }

            else if (filterType === 'location') {

                match =
                    location.includes(searchValue);

            }

            else if (filterType === 'mode') {

                match =
                    mode.includes(searchValue);

            }

            if (match) {

                row.style.display = "";

                visibleCount++;

            }

            else {

                row.style.display = "none";

            }

        });

        if (visibleCount === 0) {

            notFound.classList.remove('hidden');

        }

        else {

            notFound.classList.add('hidden');

        }

    }

    function resetFilters() {

        document.getElementById('interviewSearch').value = "";

        document.getElementById('filterType').value = "all";

        filterInterviews();

    }

</script>

</body>
</html>