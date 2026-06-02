<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Saved Jobs</title>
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
            border: 6px solid #fef3c7;
            border-top: 6px solid #f59e0b;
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

<body class="bg-gray-100 min-h-screen">

<!-- PAGE LOADER -->
<div id="page-loader">
    <div class="loader-spinner"></div>
</div>

<!-- NAVBAR -->
<nav class="bg-yellow-500 text-black shadow-lg">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 py-4 flex flex-col sm:flex-row justify-between items-center gap-4">

        <!-- TITLE -->
        <h1 class="text-2xl sm:text-3xl font-bold text-center sm:text-left">
            Saved Jobs
        </h1>

        <!-- NAV BUTTONS -->
        <div class="flex gap-3 w-full sm:w-auto justify-center sm:justify-end">

            <a href="{{ route('student.jobs') }}"
               class="bg-white text-yellow-600 px-5 py-2 rounded-lg hover:bg-gray-200 transition font-semibold shadow text-center">
                Available Jobs
            </a>

            <a href="{{ route('student.dashboard') }}"
               class="bg-black text-white px-5 py-2 rounded-lg hover:bg-gray-800 transition font-semibold shadow text-center">
                Dashboard
            </a>

        </div>

    </div>
</nav>

<!-- MAIN CONTAINER -->
<div class="max-w-7xl mx-auto mt-8 sm:mt-10 px-4 sm:px-6">

    <!-- SAVED JOBS GRID -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 sm:gap-8">

        @forelse($savedJobs as $saved)

            <div class="bg-white rounded-2xl shadow-lg p-5 sm:p-6 hover:shadow-2xl transition">

                <!-- JOB TITLE -->
                <h2 class="text-xl sm:text-2xl font-bold text-yellow-600 mb-4 text-center sm:text-left">
                    {{ $saved->job->title }}
                </h2>

                <!-- JOB DETAILS -->
                <div class="space-y-2 text-gray-700 text-sm sm:text-base mb-6">

                    <p>
                        <strong>Company:</strong>
                        {{ $saved->job->company->name }}
                    </p>

                    <p>
                        <strong>Location:</strong>
                        {{ $saved->job->location }}
                    </p>

                </div>

                <!-- ACTION BUTTONS -->
                <div class="space-y-3">

                    <!-- APPLY NOW -->
                    <form action="{{ route('job.apply', $saved->job->id) }}"
                          method="POST">
                        @csrf

                        <button
                            class="w-full bg-green-600 text-white py-3 rounded-xl hover:bg-green-700 transition font-semibold shadow">
                            Apply Now
                        </button>
                    </form>

                    <!-- REMOVE -->
                    <form action="{{ route('jobs.unsave', $saved->job->id) }}"
                          method="POST">
                        @csrf
                        @method('DELETE')

                        <button
                            class="w-full bg-red-500 text-white py-3 rounded-xl hover:bg-red-600 transition font-semibold shadow">
                            Remove Saved Job
                        </button>
                    </form>

                </div>

            </div>

        @empty

            <!-- EMPTY STATE -->
            <div class="col-span-full">

                <div class="bg-white rounded-2xl shadow-lg p-10 text-center">

                    <h2 class="text-2xl sm:text-3xl font-bold text-gray-700 mb-4">
                        No Saved Jobs Yet
                    </h2>

                    <p class="text-gray-500 text-base sm:text-lg mb-6">
                        Start saving jobs to view them later.
                    </p>

                    <a href="{{ route('student.jobs') }}"
                       class="inline-block bg-yellow-500 text-black px-6 py-3 rounded-xl hover:bg-yellow-600 transition font-semibold shadow">
                        Browse Jobs
                    </a>

                </div>

            </div>

        @endforelse

    </div>

</div>

<!-- PAGE LOADER SCRIPT -->
<script>

    window.addEventListener('load', function () {

        const loader =
            document.getElementById('page-loader');

        loader.style.opacity = '0';

        setTimeout(() => {

            loader.style.display = 'none';

        }, 500);

    });

</script>

</body>
</html>