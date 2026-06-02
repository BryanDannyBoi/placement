<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Assessments | Student</title>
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

<!-- NAV -->
<nav class="bg-blue-800 text-white p-4 flex justify-between items-center">
    <h1 class="text-xl font-bold">Assessments</h1>

    <a href="/student/dashboard"
       class="bg-white text-blue-800 px-4 py-2 rounded">
        Back
    </a>
</nav>

<div class="max-w-6xl mx-auto p-6">

    <!-- HEADER -->
    <div class="text-center mb-10">

        <h2 class="text-3xl font-bold text-gray-800">
            Skill Assessments & Mock Tests
        </h2>

        <p class="text-gray-600 mt-2">
            Improve your placement readiness by practicing tests
        </p>

    </div>

    <!-- TEST CARDS -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

        <!-- Aptitude -->
        <div class="bg-white p-6 rounded-xl shadow hover:shadow-lg transition text-center">

            <div class="text-4xl mb-3">
                🧮
            </div>

            <h3 class="text-xl font-bold mb-2">
                Aptitude Test
            </h3>

            <p class="text-gray-600 mb-4">
                Quantitative, reasoning & problem solving
            </p>

            <a href="/student/assessments/aptitude"
               class="bg-blue-600 text-white px-4 py-2 rounded w-full block">

                Start Test

            </a>

        </div>

        <!-- Technical -->
        <div class="bg-white p-6 rounded-xl shadow hover:shadow-lg transition text-center">

            <div class="text-4xl mb-3">
                💻
            </div>

            <h3 class="text-xl font-bold mb-2">
                Technical Test
            </h3>

            <p class="text-gray-600 mb-4">
                C, Java, PHP, SQL basics
            </p>

            <a href="/student/assessments/technical"
               class="bg-green-600 text-white px-4 py-2 rounded w-full block">

                Start Test

            </a>

        </div>

        <!-- Logical -->
        <div class="bg-white p-6 rounded-xl shadow hover:shadow-lg transition text-center">

            <div class="text-4xl mb-3">
                🧠
            </div>

            <h3 class="text-xl font-bold mb-2">
                Logical Reasoning
            </h3>

            <p class="text-gray-600 mb-4">
                Puzzles, patterns, and thinking skills
            </p>

            <a href="/student/assessments/logical"
               class="bg-purple-600 text-white px-4 py-2 rounded w-full block">

                Start Test

            </a>

        </div>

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