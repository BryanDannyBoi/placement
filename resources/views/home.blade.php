<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Campus Placement Management System</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-blue-500 via-indigo-600 to-purple-700 min-h-screen flex items-center justify-center px-4 sm:px-6 lg:px-8">

    <!-- Main Card -->
    <div class="bg-white w-full max-w-xl rounded-2xl shadow-2xl p-6 sm:p-8 md:p-10 text-center">

        <!-- Logo / Header -->
        <div class="mb-6">
            <h1 class="text-2xl sm:text-3xl md:text-4xl font-extrabold text-blue-700 leading-tight">
                Campus Placement Management System
            </h1>

            <p class="text-gray-600 mt-3 text-sm sm:text-base md:text-lg">
                Choose your portal to continue
            </p>
        </div>

        <!-- Buttons -->
        <div class="space-y-4">

            <!-- Student Login -->
            <a href="{{ route('login') }}"
               class="block w-full bg-blue-600 text-white py-3 sm:py-4 rounded-xl font-semibold text-base sm:text-lg hover:bg-blue-700 transition duration-300 shadow-md">
                Student Login
            </a>

            <!-- Admin Login -->
            <a href="{{ route('admin.login') }}"
               class="block w-full bg-gray-800 text-white py-3 sm:py-4 rounded-xl font-semibold text-base sm:text-lg hover:bg-black transition duration-300 shadow-md">
                Admin Login
            </a>

        </div>

        <!-- Optional Footer -->
        <div class="mt-8 text-xs sm:text-sm text-gray-500">
            Empowering students and recruiters through smarter placement management.
        </div>

    </div>

</body>
</html>