<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Notifications | Student Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>

    <style>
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
            border: 6px solid #e0e7ff;
            border-top: 6px solid #4f46e5;
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
    </style>
</head>

<body class="bg-gradient-to-br from-indigo-50 via-white to-indigo-100 min-h-screen">

<!-- PAGE LOADER -->
<div id="page-loader">
    <div class="loader-spinner"></div>
</div>

<!-- NAVBAR -->
<nav class="bg-indigo-700 text-white shadow-lg sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 py-4 flex flex-col sm:flex-row justify-between items-center gap-4">

        <h1 class="text-xl sm:text-2xl md:text-3xl font-bold">
            Email Notifications
        </h1>

        <a href="/student/dashboard"
           class="bg-white text-indigo-700 px-4 py-2 rounded-lg font-semibold hover:bg-indigo-100 transition">
            Back to Dashboard
        </a>

    </div>
</nav>

<!-- MAIN -->
<div class="max-w-6xl mx-auto py-8 px-4">

    <div class="text-center mb-8">
        <h2 class="text-4xl font-extrabold text-indigo-700">My Notifications</h2>
        <p class="text-gray-600 mt-2">Click any email to read full message</p>
    </div>

    <div class="bg-white rounded-2xl shadow-lg overflow-hidden">

        @forelse($notifications as $notification)

            <div
                onclick="openModal(`{{ $notification->subject }}`, `{{ addslashes($notification->message) }}`, `{{ $notification->created_at->format('d M Y, h:i A') }}`)"
                class="cursor-pointer flex justify-between items-center px-6 py-4 border-b hover:bg-gray-50 transition
                @if(str_contains(strtolower($notification->subject), 'accepted'))
                    border-l-4 border-green-500
                @elseif(str_contains(strtolower($notification->subject), 'rejected'))
                    border-l-4 border-red-500
                @elseif(str_contains(strtolower($notification->subject), 'interview'))
                    border-l-4 border-yellow-500
                @else
                    border-l-4 border-indigo-500
                @endif
                "
            >

                <!-- LEFT -->
                <div class="min-w-0">
                    <h3 class="font-bold text-gray-800 truncate">
                        {{ $notification->subject }}
                    </h3>

                    <p class="text-sm text-gray-500 truncate">
                        {{ \Illuminate\Support\Str::limit($notification->message, 80) }}
                    </p>
                </div>

                <!-- RIGHT -->
                <span class="text-xs text-gray-500 whitespace-nowrap">
                    {{ $notification->created_at->format('d M Y') }}
                </span>

            </div>

        @empty

            <div class="p-10 text-center text-gray-500">
                📭 No Notifications Yet
            </div>

        @endforelse

    </div>
</div>

<!-- MODAL -->
<div id="modal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">

    <div class="bg-white w-full max-w-2xl rounded-xl shadow-xl p-6 relative">

        <button onclick="closeModal()" class="absolute top-3 right-4 text-gray-500 text-2xl">
            &times;
        </button>

        <h2 id="modal-subject" class="text-2xl font-bold text-indigo-700 mb-2"></h2>

        <p id="modal-date" class="text-sm text-gray-500 mb-4"></p>

        <div id="modal-message" class="text-gray-700 whitespace-pre-line leading-relaxed"></div>

    </div>
</div>

<!-- SCRIPT -->
<script>

    window.addEventListener('load', function () {
        document.getElementById('page-loader').style.display = 'none';
    });

    function openModal(subject, message, date) {
        document.getElementById('modal-subject').innerText = subject;
        document.getElementById('modal-message').innerText = message;
        document.getElementById('modal-date').innerText = date;

        document.getElementById('modal').classList.remove('hidden');
    }

    function closeModal() {
        document.getElementById('modal').classList.add('hidden');
    }

    // close when clicking outside
    document.getElementById('modal').addEventListener('click', function(e) {
        if (e.target === this) {
            closeModal();
        }
    });

</script>

</body>
</html>