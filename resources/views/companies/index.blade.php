<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Companies</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <style>

        /* ================= PAGE LOADER ================= */

        #pageLoader {
            position: fixed;
            inset: 0;

            /* ✅ UPDATED COLOR THEME (matches dashboard modules) */
            background: linear-gradient(
                to bottom right,
                #fef9c3,  /* yellow */
                #dbeafe,  /* blue */
                #dcfce7,  /* green */
                #ede9fe   /* purple */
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
            border: 6px solid #fecaca;
            border-top: 6px solid #dc2626;
            border-radius: 50%;
            animation: spin 1s linear infinite;
            margin: auto;
        }

        .loader-text {
            margin-top: 18px;
            font-size: 18px;
            font-weight: bold;
            color: #b91c1c;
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
            Loading Companies...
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
                   class="block hover:text-yellow-400 transition">
                    Dashboard
                </a>
            </li>

            <li>
                <a href="{{ route('companies.index') }}"
                   class="block text-yellow-400 font-semibold">
                    Manage Companies
                </a>
            </li>

            <li>
                <a href="{{ route('jobs.index') }}"
                   class="block hover:text-yellow-400 transition">
                    Manage Jobs
                </a>
            </li>

            <li>
                <a href="/admin/interviews"
                   class="block hover:text-yellow-400 transition">
                    Interview Management
                </a>
            </li>

            <li>
                <a href="/admin/applications"
                   class="block hover:text-yellow-400 transition">
                    Applications
                </a>
            </li>

            <li>
                <a href="/admin/notifications"
                   class="block hover:text-yellow-400 transition">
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
         onclick="toggleSidebar()">
    </div>

    <!-- MAIN CONTENT -->
    <main class="flex-1 p-4 sm:p-6 lg:p-10">

        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-8">

            <h1 class="text-2xl sm:text-3xl font-bold text-gray-800">
                Manage Companies
            </h1>

            <a href="{{ route('companies.create') }}"
               class="w-full sm:w-auto text-center bg-green-600 text-white px-5 py-3 rounded-lg hover:bg-green-700 transition shadow">
                + Add Company
            </a>

        </div>

        @if(session('success'))

            <div class="bg-green-200 text-green-800 p-4 rounded-lg mb-6 text-center shadow">
                {{ session('success') }}
            </div>

        @endif

        <div class="hidden lg:block bg-white shadow rounded-xl overflow-x-auto">

            <table class="w-full border border-gray-200">

                <thead class="bg-gray-200">

                    <tr>
                        <th class="p-4 text-left">Name</th>
                        <th class="p-4 text-left">Email</th>
                        <th class="p-4 text-left">Location</th>
                        <th class="p-4 text-left">Actions</th>
                    </tr>

                </thead>

                <tbody>

                    @foreach($companies as $company)

                        <tr class="border-t hover:bg-gray-50 transition">

                            <td class="p-4 font-semibold text-gray-800">
                                {{ $company->name }}
                            </td>

                            <td class="p-4 break-all text-gray-600">
                                {{ $company->email }}
                            </td>

                            <td class="p-4 text-gray-600">
                                {{ $company->location }}
                            </td>

                            <td class="p-4">

                                <div class="flex flex-wrap gap-2">

                                    <a href="{{ route('companies.edit', $company->id) }}"
                                       class="bg-blue-500 text-white px-3 py-2 rounded hover:bg-blue-600 transition">
                                        Edit
                                    </a>

                                    <a href="{{ route('companies.stats', $company->id) }}"
                                       class="bg-yellow-400 text-black px-3 py-2 rounded hover:bg-yellow-500 transition font-semibold">
                                        Stats
                                    </a>

                                    <form action="{{ route('companies.destroy', $company->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Are you sure you want to delete this company?');">

                                        @csrf
                                        @method('DELETE')

                                        <button class="bg-red-500 text-white px-3 py-2 rounded hover:bg-red-600 transition">
                                            Delete
                                        </button>

                                    </form>

                                </div>

                            </td>

                        </tr>

                    @endforeach

                </tbody>

            </table>

        </div>

        <div class="lg:hidden space-y-6">

            @foreach($companies as $company)

                <div class="bg-white rounded-2xl shadow-md p-6">

                    <h3 class="text-xl font-bold text-gray-800 mb-3">
                        {{ $company->name }}
                    </h3>

                    <div class="space-y-2 text-gray-600 text-sm">

                        <p>
                            <span class="font-semibold">Email:</span>
                            <span class="break-all">{{ $company->email }}</span>
                        </p>

                        <p>
                            <span class="font-semibold">Location:</span>
                            {{ $company->location }}
                        </p>

                    </div>

                    <div class="mt-5 flex flex-col sm:flex-row gap-3">

                        <a href="{{ route('companies.edit', $company->id) }}"
                           class="w-full text-center bg-blue-500 text-white px-4 py-2 rounded-lg hover:bg-blue-600 transition">
                            Edit
                        </a>

                        <a href="{{ route('companies.stats', $company->id) }}"
                           class="w-full text-center bg-yellow-400 text-black px-4 py-2 rounded-lg hover:bg-yellow-500 transition font-semibold">
                            Stats
                        </a>

                    </div>

                    <form action="{{ route('companies.destroy', $company->id) }}"
                          method="POST"
                          class="mt-3"
                          onsubmit="return confirm('Are you sure you want to delete this company?');">

                        @csrf
                        @method('DELETE')

                        <button class="w-full bg-red-500 text-white px-4 py-2 rounded-lg hover:bg-red-600 transition">
                            Delete
                        </button>

                    </form>

                </div>

            @endforeach

        </div>

    </main>

</div>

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

            const loader = document.getElementById('pageLoader');
            if (loader) {
                loader.classList.add('loader-hidden');
            }

        }, 700);

    };

</script>

</body>
</html>