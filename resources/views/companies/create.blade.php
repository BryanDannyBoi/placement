<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Company</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <style>

        /* ================= PAGE LOADER ================= */

        #pageLoader {
            position: fixed;
            inset: 0;

            /* GREEN THEME (as requested) */
            background: linear-gradient(
                to bottom right,
                #dcfce7,
                #ffffff,
                #bbf7d0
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
            border: 6px solid #bbf7d0;
            border-top: 6px solid #16a34a;
            border-radius: 50%;
            animation: spin 1s linear infinite;
            margin: auto;
        }

        .loader-text {
            margin-top: 18px;
            font-size: 18px;
            font-weight: bold;
            color: #15803d;
            letter-spacing: 1px;
        }

        @keyframes spin {
            100% {
                transform: rotate(360deg);
            }
        }

    </style>
</head>

<body class="bg-gradient-to-br from-green-50 to-gray-100 min-h-screen flex items-center justify-center px-4 py-8">

<!-- ================= PAGE LOADER ================= -->
<div id="pageLoader">

    <div class="loader-box">

        <div class="loader-ring"></div>

        <div class="loader-text">
            Loading Add Company...
        </div>

    </div>

</div>

<div class="bg-white w-full max-w-3xl rounded-2xl shadow-xl p-6 sm:p-8 md:p-10">

    <!-- Header -->
    <div class="text-center mb-8">
        <h2 class="text-2xl sm:text-3xl md:text-4xl font-extrabold text-gray-800">
            Add Company
        </h2>
        <p class="text-gray-500 mt-2 text-sm sm:text-base">
            Enter company details to add new recruiters to the placement system
        </p>
    </div>

    <!-- Form -->
    <form method="POST" action="{{ route('companies.store') }}" class="space-y-6">
        @csrf

        <!-- Company Name -->
        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-2">
                Company Name
            </label>
            <input 
                type="text" 
                name="name" 
                placeholder="Enter company name"
                class="w-full border border-gray-300 focus:border-green-500 focus:ring-2 focus:ring-green-200 p-3 rounded-xl outline-none transition"
                required
            >
        </div>

        <!-- Email -->
        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-2">
                Email
            </label>
            <input 
                type="email" 
                name="email" 
                placeholder="Enter company email"
                class="w-full border border-gray-300 focus:border-green-500 focus:ring-2 focus:ring-green-200 p-3 rounded-xl outline-none transition"
                required
            >
        </div>

        <!-- Location -->
        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-2">
                Location
            </label>
            <input 
                type="text" 
                name="location" 
                placeholder="Enter company location"
                class="w-full border border-gray-300 focus:border-green-500 focus:ring-2 focus:ring-green-200 p-3 rounded-xl outline-none transition"
                required
            >
        </div>

        <!-- Description -->
        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-2">
                Description
            </label>
            <textarea 
                name="description" 
                rows="4"
                placeholder="Enter company description"
                class="w-full border border-gray-300 focus:border-green-500 focus:ring-2 focus:ring-green-200 p-3 rounded-xl outline-none transition resize-none"
            ></textarea>
        </div>

        <!-- Buttons -->
        <div class="flex flex-col sm:flex-row gap-4 pt-4">
            <button 
                type="submit"
                class="w-full sm:w-auto flex-1 bg-green-600 hover:bg-green-700 text-white font-semibold py-3 rounded-xl shadow-md transition"
            >
                Save Company
            </button>

            <a 
                href="{{ route('companies.index') }}"
                class="w-full sm:w-auto flex-1 text-center bg-gray-200 hover:bg-gray-300 text-gray-700 font-semibold py-3 rounded-xl transition"
            >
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