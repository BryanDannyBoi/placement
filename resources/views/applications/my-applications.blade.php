<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Applications</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <style>

        /* =========================
           PAGE LOADER
        ========================== */

        #pageLoader {
            position: fixed;
            inset: 0;
            background: linear-gradient(to bottom right, #faf5ff, #ffffff, #f3e8ff);
            z-index: 99999;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-direction: column;
            transition: opacity 0.5s ease;
        }

        .loader-ring {
            position: relative;
            width: 110px;
            height: 110px;
        }

        .loader-ring span {
            position: absolute;
            inset: 0;
            border-radius: 50%;
            border: 5px solid transparent;
            animation: rotate 2s linear infinite;
        }

        .loader-ring span:nth-child(1) {
            border-top-color: #7e22ce;
        }

        .loader-ring span:nth-child(2) {
            border-right-color: #a855f7;
            animation-duration: 3s;
        }

        .loader-ring span:nth-child(3) {
            border-bottom-color: #c084fc;
            animation-duration: 1.5s;
        }

        .loader-center {
            position: absolute;
            inset: 22px;
            background: white;
            border-radius: 9999px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 0 30px rgba(168, 85, 247, 0.3);
        }

        .loader-dot {
            width: 18px;
            height: 18px;
            border-radius: 9999px;
            background: #9333ea;
            animation: pulse 1s infinite ease-in-out;
        }

        .loading-text {
            margin-top: 28px;
            color: #6b21a8;
            font-weight: 700;
            letter-spacing: 1px;
            font-size: 18px;
            animation: fadeText 1.5s infinite;
        }

        @keyframes rotate {
            100% {
                transform: rotate(360deg);
            }
        }

        @keyframes pulse {

            0%, 100% {
                transform: scale(1);
                opacity: 1;
            }

            50% {
                transform: scale(1.5);
                opacity: 0.5;
            }
        }

        @keyframes fadeText {

            0%, 100% {
                opacity: 1;
            }

            50% {
                opacity: 0.4;
            }
        }

        /* =========================
           BUTTON SPINNER
        ========================== */

        .btn-loading {
            position: relative;
            pointer-events: none;
            opacity: 0.85;
        }

        .btn-loading::after {
            content: "";
            width: 18px;
            height: 18px;
            border: 3px solid rgba(255,255,255,0.4);
            border-top-color: white;
            border-radius: 50%;
            position: absolute;
            right: 14px;
            top: 50%;
            transform: translateY(-50%);
            animation: spin 0.7s linear infinite;
        }

        @keyframes spin {
            to {
                transform: translateY(-50%) rotate(360deg);
            }
        }

    </style>

</head>

<body class="bg-gradient-to-br from-purple-50 via-white to-purple-100 min-h-screen">

<!-- =========================
     PAGE LOADER
========================= -->

<div id="pageLoader">

    <div class="loader-ring">

        <span></span>
        <span></span>
        <span></span>

        <div class="loader-center">
            <div class="loader-dot"></div>
        </div>

    </div>

    <div class="loading-text">
        Loading Applications...
    </div>

</div>

<!-- NAVBAR -->
<nav class="bg-purple-700 text-white shadow-lg sticky top-0 z-50">

    <div class="max-w-7xl mx-auto px-4 sm:px-6 py-4 flex flex-col sm:flex-row justify-between items-center gap-4">

        <h1 class="text-xl sm:text-2xl md:text-3xl font-bold text-center sm:text-left">
            My Applications
        </h1>

        <a href="{{ route('student.dashboard') }}"
           class="bg-white text-purple-700 px-4 sm:px-5 py-2 rounded-lg font-semibold hover:bg-purple-100 transition text-sm sm:text-base w-full sm:w-auto text-center">

            Dashboard

        </a>

    </div>

</nav>

<!-- MAIN CONTENT -->
<div class="max-w-7xl mx-auto px-4 sm:px-6 py-8 sm:py-12">

    <!-- PAGE HEADER -->
    <div class="text-center mb-8 sm:mb-10">

        <h2 class="text-3xl sm:text-4xl font-extrabold text-purple-700 mb-3">
            Applied Jobs
        </h2>

        <p class="text-gray-600 text-sm sm:text-base md:text-lg max-w-2xl mx-auto">
            Track your placement applications, company responses, interview schedules, and current status updates.
        </p>

    </div>

    <!-- DESKTOP TABLE VIEW -->
    <div class="hidden md:block bg-white rounded-2xl shadow-xl overflow-hidden">

        <div class="overflow-x-auto">

            <table class="w-full border-collapse">

                <thead>

                    <tr class="bg-purple-600 text-white">

                        <th class="p-4 text-left">
                            Job Title
                        </th>

                        <th class="p-4 text-left">
                            Company
                        </th>

                        <th class="p-4 text-center">
                            Status
                        </th>

                        <th class="p-4 text-center">
                            Applied Date
                        </th>

                        <th class="p-4 text-center">
                            Interview Status
                        </th>

                        <th class="p-4 text-center">
                            Action
                        </th>

                    </tr>

                </thead>

                <tbody>

                    @forelse($applications as $application)

                        <tr class="border-b hover:bg-purple-50 transition">

                            <!-- JOB TITLE -->
                            <td class="p-4 font-semibold text-gray-800">
                                {{ $application->job->title }}
                            </td>

                            <!-- COMPANY -->
                            <td class="p-4 text-gray-700">
                                {{ $application->job->company->name }}
                            </td>

                            <!-- STATUS -->
                            <td class="p-4 text-center">

                                @php
                                    $status = strtolower($application->status ?? 'pending');
                                @endphp

                                <span class="
                                    px-4 py-2 rounded-full text-sm font-semibold

                                    {{ $status == 'accepted' ? 'bg-green-200 text-green-800' : '' }}

                                    {{ $status == 'rejected' ? 'bg-red-200 text-red-800' : '' }}

                                    {{ $status == 'pending' ? 'bg-yellow-200 text-yellow-800' : '' }}

                                    {{ $status == 'interview' ? 'bg-blue-200 text-blue-800' : '' }}

                                    {{ $status == 'withdrawn' ? 'bg-gray-300 text-gray-800' : '' }}
                                ">

                                    {{ ucfirst($application->status ?? 'Pending') }}

                                </span>

                            </td>

                            <!-- APPLIED DATE -->
                            <td class="p-4 text-center text-gray-700">
                                {{ $application->created_at->format('d M Y') }}
                            </td>

                            <!-- INTERVIEW STATUS -->
                            <td class="p-4 text-center">

                                @if($application->interview)

                                    @php
                                        $dateTime = \Carbon\Carbon::parse(
                                            $application->interview->interview_date . ' ' .
                                            $application->interview->interview_time
                                        );

                                        $endTime = $dateTime->copy()->addDay();
                                    @endphp

                                    <div class="flex flex-col items-center">

                                        <span class="text-blue-700 font-semibold text-sm">
                                            {{ $dateTime->format('d M Y - h:i A') }}
                                        </span>

                                        @if(now()->greaterThan($endTime))

                                            <span class="text-red-600 text-xs font-semibold mt-1">
                                                Interview Ended
                                            </span>

                                        @else

                                            <span class="countdown text-xs text-gray-500 mt-1"
                                                  data-date="{{ $dateTime }}">
                                            </span>

                                        @endif

                                    </div>

                                @else

                                    <span class="text-gray-500 font-medium">
                                        N/A
                                    </span>

                                @endif

                            </td>

                            <!-- WITHDRAW BUTTON -->
                            <td class="p-4 text-center">

                                <button
                                    type="button"
                                    onclick="openModal({{ $application->id }})"
                                    class="bg-red-500 text-white px-3 py-2 rounded-lg hover:bg-red-600 transition text-sm">

                                    Withdraw

                                </button>

                                <form id="form-{{ $application->id }}"
                                      method="POST"
                                      action="{{ route('applications.withdraw', $application->id) }}"
                                      class="hidden">

                                    @csrf
                                    @method('DELETE')

                                </form>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="6"
                                class="p-8 text-center text-gray-500 text-lg">

                                No applications submitted yet.

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

    <!-- MOBILE CARD VIEW -->
    <div class="md:hidden space-y-6">

        @forelse($applications as $application)

            @php
                $status = strtolower($application->status ?? 'pending');
            @endphp

            <div class="bg-white rounded-2xl shadow-lg p-6 hover:shadow-xl transition">

                <!-- TITLE -->
                <div class="mb-4 text-center">

                    <h3 class="text-xl font-bold text-purple-700">
                        {{ $application->job->title }}
                    </h3>

                    <p class="text-gray-600 mt-1">
                        {{ $application->job->company->name }}
                    </p>

                </div>

                <div class="space-y-4 text-center">

                    <!-- STATUS -->
                    <div>

                        <span class="font-semibold text-gray-700">
                            Status:
                        </span>

                        <div class="mt-2">

                            <span class="
                                px-4 py-2 rounded-full text-sm font-semibold

                                {{ $status == 'accepted' ? 'bg-green-200 text-green-800' : '' }}

                                {{ $status == 'rejected' ? 'bg-red-200 text-red-800' : '' }}

                                {{ $status == 'pending' ? 'bg-yellow-200 text-yellow-800' : '' }}

                                {{ $status == 'interview' ? 'bg-blue-200 text-blue-800' : '' }}

                                {{ $status == 'withdrawn' ? 'bg-gray-300 text-gray-800' : '' }}
                            ">

                                {{ ucfirst($application->status ?? 'Pending') }}

                            </span>

                        </div>

                    </div>

                    <!-- APPLIED DATE -->
                    <div>

                        <span class="font-semibold text-gray-700">
                            Applied Date:
                        </span>

                        <p class="text-gray-600 mt-1">
                            {{ $application->created_at->format('d M Y') }}
                        </p>

                    </div>

                    <!-- INTERVIEW STATUS -->
                    <div>

                        <span class="font-semibold text-gray-700">
                            Interview Status:
                        </span>

                        @if($application->interview)

                            @php
                                $dateTime = \Carbon\Carbon::parse(
                                    $application->interview->interview_date . ' ' .
                                    $application->interview->interview_time
                                );

                                $endTime = $dateTime->copy()->addDay();
                            @endphp

                            <div class="mt-2">

                                <p class="text-blue-700 font-semibold">
                                    {{ $dateTime->format('d M Y - h:i A') }}
                                </p>

                                @if(now()->greaterThan($endTime))

                                    <p class="text-red-600 text-sm font-semibold mt-1">
                                        Interview Ended
                                    </p>

                                @else

                                    <p class="countdown text-sm text-gray-500 mt-1"
                                       data-date="{{ $dateTime }}">
                                    </p>

                                @endif

                            </div>

                        @else

                            <p class="text-gray-500 mt-1">
                                N/A
                            </p>

                        @endif

                    </div>

                    <!-- WITHDRAW BUTTON -->
                    <button
                        type="button"
                        onclick="openModal({{ $application->id }})"
                        class="w-full mt-4 bg-red-500 text-white px-4 py-2 rounded-lg hover:bg-red-600 transition">

                        Withdraw Application

                    </button>

                    <form id="form-{{ $application->id }}"
                          method="POST"
                          action="{{ route('applications.withdraw', $application->id) }}"
                          class="hidden">

                        @csrf
                        @method('DELETE')

                    </form>

                </div>

            </div>

        @empty

            <div class="bg-white rounded-2xl shadow-lg p-8 text-center">

                <p class="text-gray-500 text-lg">
                    No applications submitted yet.
                </p>

            </div>

        @endforelse

    </div>

    <!-- PAGINATION -->
    @if($applications->hasPages())

        <div class="mt-10 flex justify-center">

            <div class="bg-white px-6 py-4 rounded-2xl shadow-lg">

                {{ $applications->links() }}

            </div>

        </div>

    @endif

</div>

<!-- ================= CUSTOM MODAL ================= -->

<div id="confirmModal"
     class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50 backdrop-blur-sm">

    <div class="bg-white rounded-2xl shadow-xl p-6 w-[90%] max-w-md text-center animate-pulse">

        <h2 class="text-xl font-bold text-gray-800 mb-3">
            Confirm Action
        </h2>

        <p class="text-gray-600 mb-6">
            Are you sure you want to withdraw your application?
        </p>

        <div class="flex justify-center gap-4">

            <button onclick="closeModal()"
                    class="px-4 py-2 bg-gray-300 rounded-lg hover:bg-gray-400 transition">

                Cancel

            </button>

            <button id="confirmBtn"
                    class="px-4 py-2 bg-red-500 text-white rounded-lg hover:bg-red-600 transition">

                Yes, Withdraw

            </button>

        </div>

    </div>

</div>

<!-- ================= SCRIPT ================= -->

<script>

    // =========================
    // PAGE LOADER
    // =========================

    window.addEventListener('load', function () {

        const loader =
            document.getElementById('pageLoader');

        loader.style.opacity = '0';

        setTimeout(() => {

            loader.style.display = 'none';

        }, 500);

    });

    // =========================
    // GLOBAL BUTTON SPINNER
    // =========================

    document.querySelectorAll('button').forEach(button => {

        button.addEventListener('click', function () {

            if (
                this.id !== 'confirmBtn' &&
                !this.hasAttribute('onclick')
            ) {

                this.classList.add('btn-loading');

            }

        });

    });

    let selectedId = null;

    // ================= MODAL =================

    function openModal(id) {

        selectedId = id;

        document.getElementById('confirmModal')
            .classList.remove('hidden');

        document.getElementById('confirmModal')
            .classList.add('flex');

    }

    function closeModal() {

        document.getElementById('confirmModal')
            .classList.add('hidden');

        document.getElementById('confirmModal')
            .classList.remove('flex');

        selectedId = null;

    }

    document.getElementById('confirmBtn')
        .addEventListener('click', function () {

            this.classList.add('btn-loading');

            if (selectedId) {

                document.getElementById('form-' + selectedId)
                    .submit();

            }

        });

    // ================= COUNTDOWN TIMER =================

    function updateCountdowns() {

        const countdowns =
            document.querySelectorAll('.countdown');

        countdowns.forEach(el => {

            const targetDate =
                new Date(el.dataset.date).getTime();

            const now =
                new Date().getTime();

            const distance =
                targetDate - now;

            if (distance <= 0) {

                el.innerHTML =
                    "Interview Started";

                return;
            }

            const days = Math.floor(
                distance / (1000 * 60 * 60 * 24)
            );

            const hours = Math.floor(
                (distance % (1000 * 60 * 60 * 24))
                / (1000 * 60 * 60)
            );

            const minutes = Math.floor(
                (distance % (1000 * 60 * 60))
                / (1000 * 60)
            );

            const seconds = Math.floor(
                (distance % (1000 * 60))
                / 1000
            );

            el.innerHTML =
                `Interview in: ${days}d ${hours}h ${minutes}m ${seconds}s`;

        });

    }

    updateCountdowns();

    setInterval(updateCountdowns, 1000);

</script>

</body>
</html>