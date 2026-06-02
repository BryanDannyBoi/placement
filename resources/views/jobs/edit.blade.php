<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Job</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <style>

        /* ================= PAGE LOADER ================= */

        #pageLoader {
            position: fixed;
            inset: 0;

            /* BLUE THEME */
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

<body class="bg-gray-100 min-h-screen py-6 px-4 sm:px-6 flex items-center justify-center">

<!-- ================= PAGE LOADER ================= -->
<div id="pageLoader">

    <div class="loader-box">

        <div class="loader-ring"></div>

        <div class="loader-text">
            Loading Edit Job...
        </div>

    </div>

</div>

<div class="bg-white p-6 sm:p-8 md:p-10 rounded-2xl shadow-lg w-full max-w-3xl">

    <!-- TITLE -->
    <h2 class="text-3xl sm:text-4xl font-bold text-center text-blue-700 mb-8">
        Edit Job
    </h2>

    <!-- SUCCESS MESSAGE -->
    @if(session('success'))

        <div class="bg-green-100 text-green-700 p-4 rounded-lg mb-6 text-center">
            {{ session('success') }}
        </div>

    @endif

    <!-- ERROR MESSAGE -->
    @if($errors->any())

        <div class="bg-red-100 text-red-700 p-4 rounded-xl mb-6">

            <ul class="list-disc pl-5 space-y-1">

                @foreach($errors->all() as $error)

                    <li>{{ $error }}</li>

                @endforeach

            </ul>

        </div>

    @endif

    <!-- FORM -->
    <form method="POST"
          action="{{ route('jobs.update', $job->id) }}">

        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

            <!-- COMPANY -->
            <div class="md:col-span-2">

                <label class="block font-semibold text-gray-700 mb-2">
                    Company
                </label>

                <select name="company_id"
                        required
                        class="w-full border border-gray-300 p-3 rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none">

                    <option value="">
                        Select Company
                    </option>

                    @foreach($companies as $company)

                        <option value="{{ $company->id }}"
                            {{ $job->company_id == $company->id ? 'selected' : '' }}>
                            {{ $company->name }}
                        </option>

                    @endforeach

                </select>

            </div>

            <!-- JOB TITLE -->
            <div class="md:col-span-2">

                <label class="block font-semibold text-gray-700 mb-2">
                    Job Title
                </label>

                <input type="text"
                       name="title"
                       value="{{ old('title', $job->title) }}"
                       placeholder="Enter job title"
                       required
                       class="w-full border border-gray-300 p-3 rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none">

            </div>

            <!-- DESCRIPTION -->
            <div class="md:col-span-2">

                <label class="block font-semibold text-gray-700 mb-2">
                    Description
                </label>

                <textarea name="description"
                          rows="4"
                          placeholder="Enter job description"
                          class="w-full border border-gray-300 p-3 rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none">{{ old('description', $job->description) }}</textarea>

            </div>

            <!-- SALARY -->
            <div>

                <label class="block font-semibold text-gray-700 mb-2">
                    Salary
                </label>

                <input type="text"
                       name="salary"
                       value="{{ old('salary', $job->salary) }}"
                       placeholder="Example: 6 LPA"
                       class="w-full border border-gray-300 p-3 rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none">

            </div>

            <!-- LOCATION -->
            <div>

                <label class="block font-semibold text-gray-700 mb-2">
                    Location
                </label>

                <input type="text"
                       name="location"
                       value="{{ old('location', $job->location) }}"
                       placeholder="Enter location"
                       required
                       class="w-full border border-gray-300 p-3 rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none">

            </div>

            <!-- CGPA -->
            <div>

                <label class="block font-semibold text-gray-700 mb-2">
                    Eligibility Criteria (Minimum CGPA)
                </label>

                <input type="number"
                       step="0.01"
                       min="0"
                       max="10"
                       name="eligibility_cgpa"
                       value="{{ old('eligibility_cgpa', $job->eligibility_cgpa) }}"
                       placeholder="Example: 7.5"
                       required
                       class="w-full border border-gray-300 p-3 rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none">

            </div>

            <!-- LAST DATE -->
            <div>

                <label class="block font-semibold text-gray-700 mb-2">
                    Last Date
                </label>

                <input type="date"
                       name="last_date"
                       value="{{ old('last_date', $job->last_date) }}"
                       required
                       class="w-full border border-gray-300 p-3 rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none">

            </div>

        </div>

        <!-- BUTTONS -->
        <div class="mt-8 flex flex-col sm:flex-row gap-4">

            <button
                class="w-full bg-blue-600 text-white py-3 rounded-lg hover:bg-blue-700 transition font-semibold shadow-md">

                Update Job

            </button>

            <a href="{{ route('jobs.index') }}"
               class="w-full text-center bg-gray-500 text-white py-3 rounded-lg hover:bg-gray-600 transition font-semibold shadow-md">

                Cancel

            </a>

        </div>

    </form>

</div>

<script>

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