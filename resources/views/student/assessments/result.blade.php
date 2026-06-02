<!DOCTYPE html>
<html>
<head>
    <title>Result</title>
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

<body class="bg-gray-100 flex items-center justify-center min-h-screen">

<!-- PAGE LOADER -->
<div id="page-loader">
    <div class="loader-spinner"></div>
</div>

<div class="bg-white p-8 rounded shadow text-center">

    <h1 class="text-3xl font-bold mb-4">
        Your Result
    </h1>

    <p class="text-xl">

        Score:
        <span class="font-bold text-green-600">
            {{ $score }}
        </span>

        / {{ $total }}

    </p>

    <a href="/student/assessments"
       class="mt-6 inline-block bg-blue-600 text-white px-4 py-2 rounded">

        Back to Assessments

    </a>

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