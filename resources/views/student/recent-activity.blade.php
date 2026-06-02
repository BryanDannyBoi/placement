<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Recent Activity</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <style>

        /* PAGE LOADER */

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

<body class="bg-gray-100 min-h-screen">

<!-- PAGE LOADER -->
<div id="page-loader">
    <div class="loader-spinner"></div>
</div>

<!-- NAVBAR -->
<nav class="bg-yellow-500 text-black shadow-lg">

    <div class="max-w-7xl mx-auto px-4 sm:px-6 py-4 flex flex-col sm:flex-row justify-between items-center gap-4">

        <h1 class="text-2xl sm:text-3xl font-bold">
            Recent Activity
        </h1>

        <a href="{{ route('student.dashboard') }}"
           class="bg-black text-white px-5 py-2 rounded-lg hover:bg-gray-800 transition font-semibold">

            Back to Dashboard

        </a>

    </div>

</nav>

<!-- MAIN -->
<div class="max-w-6xl mx-auto py-8 px-4 sm:px-6">

    <!-- TITLE -->
    <div class="text-center mb-10">

        <h2 class="text-3xl sm:text-4xl font-extrabold text-yellow-600 mb-3">
            Activity Timeline
        </h2>

        <p class="text-gray-600 text-sm sm:text-lg">
            View your latest placement activities and updates.
        </p>

    </div>

    <!-- ACTIVITIES -->
    <div class="space-y-6">

        @forelse($notifications as $notification)

            <div class="bg-white rounded-2xl shadow-lg p-5 sm:p-6 border-l-8
                @if(str_contains(strtolower($notification->subject), 'accepted'))
                    border-green-500
                @elseif(str_contains(strtolower($notification->subject), 'rejected'))
                    border-red-500
                @elseif(str_contains(strtolower($notification->subject), 'interview'))
                    border-yellow-500
                @else
                    border-blue-500
                @endif
            ">

                <!-- TOP -->
                <div class="flex flex-col md:flex-row md:justify-between md:items-center gap-3 mb-4">

                    <h3 class="text-xl sm:text-2xl font-bold text-gray-800">
                        {{ $notification->subject }}
                    </h3>

                    <span class="text-sm text-gray-500">
                        {{ $notification->created_at->format('d M Y, h:i A') }}
                    </span>

                </div>

                <!-- MESSAGE -->
                <div class="text-gray-700 whitespace-pre-line leading-relaxed">

                    {{ $notification->message }}

                </div>

            </div>

        @empty

            <!-- EMPTY -->
            <div class="bg-white rounded-2xl shadow-lg p-10 text-center">

                <div class="text-6xl mb-4">
                    📭
                </div>

                <h3 class="text-3xl font-bold text-gray-700 mb-3">
                    No Recent Activity
                </h3>

                <p class="text-gray-500">
                    Your latest placement activities will appear here.
                </p>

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