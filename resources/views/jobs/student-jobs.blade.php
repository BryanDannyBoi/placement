<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Available Jobs</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <style>

    /* PAGE LOADER */

    #pageLoader {
        position: fixed;
        inset: 0;
        background: rgba(255,255,255,0.9);
        backdrop-filter: blur(8px);
        z-index: 99999;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-direction: column;
        transition: opacity 0.5s ease;
    }

    .loader-ring {
        width: 90px;
        height: 90px;
        border: 8px solid #d1fae5;
        border-top: 8px solid #16a34a;
        border-radius: 50%;
        animation: spin 1s linear infinite;
        box-shadow: 0 0 30px rgba(22,163,74,0.4);
    }

    .loader-text {
        margin-top: 20px;
        font-size: 20px;
        font-weight: bold;
        color: #15803d;
        letter-spacing: 1px;
        animation: pulse 1.5s infinite;
    }

    @keyframes spin {
        100% {
            transform: rotate(360deg);
        }
    }

    @keyframes pulse {
        0%,100% {
            opacity: 1;
        }

        50% {
            opacity: 0.5;
        }
    }

</style>
</head>

<body class="bg-gray-100 min-h-screen">

<!-- NAVBAR -->
<nav class="bg-green-700 text-white shadow-lg">

    <div class="max-w-7xl mx-auto px-4 sm:px-6 py-4 flex flex-col sm:flex-row justify-between items-center gap-4">

        <!-- TITLE -->
        <h1 class="text-2xl sm:text-3xl font-bold text-center sm:text-left">
            Available Jobs
        </h1>

        <!-- NAV BUTTONS -->
        <div class="flex gap-3 w-full sm:w-auto justify-center sm:justify-end">

            <a href="{{ route('jobs.saved') }}"
               class="bg-yellow-400 text-black px-4 py-2 rounded-lg font-semibold hover:bg-yellow-500 transition">
                Saved Jobs
            </a>

            <a href="{{ route('student.dashboard') }}"
               class="bg-white text-green-700 px-5 py-2 rounded-lg hover:bg-gray-200 transition font-semibold shadow">
                Dashboard
            </a>

        </div>

    </div>

</nav>

<!-- MAIN CONTAINER -->
<div class="max-w-7xl mx-auto mt-8 sm:mt-10 px-4 sm:px-6">

    <!-- SUCCESS MESSAGE -->
    @if(session('success'))

        <div class="bg-green-200 text-green-800 p-4 rounded-xl shadow mb-6 text-center font-semibold">
            {{ session('success') }}
        </div>

    @endif

    <!-- ERROR MESSAGE -->
    @if(session('error'))

        <div class="bg-red-200 text-red-800 p-4 rounded-xl shadow mb-6 text-center font-semibold">
            {{ session('error') }}
        </div>

    @endif

    <!-- SEARCH + FILTER -->
    <div class="bg-white rounded-2xl shadow-lg p-4 sm:p-6 mb-8">

        <form method="GET"
              action="{{ route('student.jobs') }}">

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">

                <!-- SEARCH -->
                <input
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Search title, company, location, salary, or CGPA..."
                    class="w-full p-4 border rounded-xl shadow-sm focus:outline-none focus:ring-2 focus:ring-green-500"
                >

                <!-- FILTER -->
                <select
                    name="filter"
                    class="w-full p-4 border rounded-xl shadow-sm focus:outline-none focus:ring-2 focus:ring-green-500"
                >

                    <option value="all"
                        {{ request('filter') == 'all' ? 'selected' : '' }}>
                        All
                    </option>

                    <option value="title"
                        {{ request('filter') == 'title' ? 'selected' : '' }}>
                        Job Title
                    </option>

                    <option value="company"
                        {{ request('filter') == 'company' ? 'selected' : '' }}>
                        Company
                    </option>

                    <option value="location"
                        {{ request('filter') == 'location' ? 'selected' : '' }}>
                        Location
                    </option>

                    <option value="salary"
                        {{ request('filter') == 'salary' ? 'selected' : '' }}>
                        Salary
                    </option>

                    <option value="cgpa"
                        {{ request('filter') == 'cgpa' ? 'selected' : '' }}>
                        Eligibility CGPA
                    </option>

                </select>

                <!-- BUTTONS -->
                <div class="flex gap-2">

                    <button
                        type="submit"
                        class="w-full bg-green-600 text-white rounded-xl px-4 py-4 hover:bg-green-700 transition font-semibold shadow"
                    >
                        Search
                    </button>

                    <a href="{{ route('student.jobs') }}"
                       class="w-full text-center bg-gray-700 text-white rounded-xl px-4 py-4 hover:bg-gray-800 transition font-semibold shadow">

                        Reset

                    </a>

                </div>

            </div>

        </form>

    </div>

    <!-- JOB GRID -->
    <div id="jobsContainer"
         class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 sm:gap-8">

        @forelse($jobs as $job)

            @php

                $studentCgpa = optional(auth()->user()->studentProfile)->cgpa ?? 0;

                $eligibleCgpa = $job->eligibility_cgpa ?? 0;

                $isEligible = $studentCgpa >= $eligibleCgpa;

            @endphp

            <!-- JOB CARD -->
            <div class="job-card bg-white rounded-2xl shadow-lg p-5 sm:p-6 hover:shadow-2xl transition">

                <!-- TITLE -->
                <h2 class="text-xl sm:text-2xl font-bold text-green-700 mb-4 text-center sm:text-left">
                    {{ $job->title }}
                </h2>

                <!-- DETAILS -->
                <div class="space-y-3 text-gray-700 text-sm sm:text-base mb-6">

                    <p>
                        <strong>Company:</strong>
                        {{ $job->company->name }}
                    </p>

                    <p>
                        <strong>Location:</strong>
                        {{ $job->location }}
                    </p>

                    <p>
                        <strong>Salary:</strong>
                        {{ $job->salary ?? 'Not Mentioned' }}
                    </p>

                    <p>
                        <strong>Eligibility CGPA:</strong>
                        {{ $job->eligibility_cgpa }}
                    </p>

                    <p>
                        <strong>Your CGPA:</strong>
                        {{ $studentCgpa }}
                    </p>

                    <p>
                        <strong>Last Date:</strong>
                        {{ $job->last_date }}
                    </p>

                    @if($job->description)

                        <p>
                            <strong>Description:</strong>
                            {{ $job->description }}
                        </p>

                    @endif

                </div>

                <!-- ELIGIBILITY STATUS -->
                @if($isEligible)

                    <div class="bg-green-100 text-green-700 text-center py-2 rounded-lg font-semibold mb-5">
                        Eligible to Apply
                    </div>

                @else

                    <div class="bg-red-100 text-red-700 text-center py-2 rounded-lg font-semibold mb-5">
                        Not Eligible
                    </div>

                @endif

                <!-- ACTION BUTTONS -->
                <div class="space-y-3">

                    <!-- APPLY BUTTON -->
                    @if($isEligible)

                        <button
    onclick="showButtonLoader(this); openApplyModal('{{ $job->id }}', '{{ $job->company->name }}', '{{ $job->title }}')"                            class="w-full bg-green-600 text-white py-3 rounded-xl hover:bg-green-700 transition font-semibold shadow"
                        >
                            Apply Now
                        </button>

                    @else

                        <button
                            disabled
                            class="w-full bg-gray-400 text-white py-3 rounded-xl cursor-not-allowed font-semibold shadow"
                        >
                            Not Eligible
                        </button>

                    @endif

                    <!-- SAVE JOB -->
                    <form action="{{ route('jobs.save', $job->id) }}"
                          method="POST">

                        @csrf

                        <button
    onclick="showButtonLoader(this)"
    class="w-full bg-blue-600
                            Save Job

                        </button>

                    </form>

                </div>

                <!-- HIDDEN APPLY FORM -->
                <form id="applyForm{{ $job->id }}"
                      action="{{ route('job.apply', $job->id) }}"
                      method="POST"
                      class="hidden">

                    @csrf

                </form>

            </div>

        @empty

            <!-- EMPTY STATE -->
            <div class="col-span-full text-center text-gray-600 text-lg sm:text-xl">

                No jobs available currently.

            </div>

        @endforelse

    </div>

    <!-- PAGINATION -->
    @if($jobs->hasPages())

        <div class="mt-10 flex justify-center">

            <div class="bg-white px-6 py-4 rounded-2xl shadow-lg">

                {{ $jobs->links() }}

            </div>

        </div>

    @endif

</div>

<!-- APPLY MODAL -->
<div id="applyModal"
     class="fixed inset-0 bg-black bg-opacity-50 hidden flex items-center justify-center z-50 p-4">

    <div class="bg-white rounded-2xl shadow-2xl p-6 sm:p-8 max-w-lg w-full text-center">

        <!-- TITLE -->
        <h2 class="text-2xl sm:text-3xl font-bold text-green-700 mb-4">

            Application Submitted

        </h2>

        <!-- MESSAGE -->
        <p id="applyMessage"
           class="text-gray-700 text-base sm:text-lg mb-6 leading-relaxed"></p>

        <!-- BUTTONS -->
        <div class="flex flex-col sm:flex-row justify-center gap-4">

            <!-- OK -->
            <button id="confirmApplyBtn"
                    class="w-full sm:w-auto bg-green-600 text-white px-6 py-3 rounded-lg hover:bg-green-700 transition font-semibold">

                OK

            </button>

            <!-- CANCEL -->
            <button onclick="closeApplyModal()"
                    class="w-full sm:w-auto bg-gray-400 text-white px-6 py-3 rounded-lg hover:bg-gray-500 transition font-semibold">

                Cancel

            </button>

        </div>

    </div>

</div>

<script>

    let selectedJobId = null;

    // =========================================
    // OPEN APPLY MODAL
    // =========================================
    function openApplyModal(jobId, companyName, jobTitle) {

        selectedJobId = jobId;

        document.getElementById('applyMessage').innerText =
            `You have successfully applied for ${companyName} as ${jobTitle}. Please wait for further updates from the placement cell.`;

        document.getElementById('applyModal')
            .classList.remove('hidden');

    }

    // =========================================
    // CLOSE MODAL
    // =========================================
    function closeApplyModal() {

        document.getElementById('applyModal')
            .classList.add('hidden');

        selectedJobId = null;

    }

    // =========================================
    // SUBMIT APPLICATION
    // =========================================
    document.getElementById('confirmApplyBtn')
        .addEventListener('click', function () {

            if (selectedJobId) {

                document.getElementById(
                    `applyForm${selectedJobId}`
                ).submit();

            }

        });

        
    // PAGE LOAD

    window.addEventListener('load', () => {

        const loader =
            document.getElementById('pageLoader');

        loader.style.opacity = '0';

        setTimeout(() => {

            loader.style.display = 'none';

        }, 500);

    });

    // BUTTON LOADER

    function showButtonLoader(button) {

        button.disabled = true;

        button.innerHTML = `
            <div class="flex items-center justify-center gap-2">
                <div class="w-5 h-5 border-2 border-white border-t-transparent rounded-full animate-spin"></div>
                Processing...
            </div>
        `;

    }


</script>

</body>

<!-- PAGE LOADER -->

<div id="pageLoader">

    <div class="loader-ring"></div>

    <div class="loader-text">
        Loading Jobs...
    </div>

</div>
</html>