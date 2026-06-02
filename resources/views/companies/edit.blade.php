<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Company</title>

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

<body class="bg-gradient-to-br from-blue-50 to-gray-100 min-h-screen flex items-center justify-center px-4 py-8">

<!-- ================= PAGE LOADER ================= -->
<div id="pageLoader">

    <div class="loader-box">

        <div class="loader-ring"></div>

        <div class="loader-text">
            Loading Edit Company...
        </div>

    </div>

</div>

<div class="bg-white w-full max-w-3xl rounded-2xl shadow-xl p-6 sm:p-8 md:p-10">

    <!-- Header -->
    <div class="text-center mb-8">
        <h2 class="text-2xl sm:text-3xl md:text-4xl font-extrabold text-gray-800">
            Edit Company
        </h2>
        <p class="text-gray-500 mt-2 text-sm sm:text-base">
            Update company details for your placement system
        </p>
    </div>

    <!-- Form -->
    <form method="POST" action="{{ route('companies.update', $company->id) }}" class="space-y-6">
        @csrf
        @method('PUT')

        <!-- Company Name -->
        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-2">
                Company Name
            </label>
            <input 
                type="text"
                name="name"
                value="{{ $company->name }}"
                placeholder="Enter company name"
                class="w-full border border-gray-300 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 p-3 rounded-xl outline-none transition"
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
                value="{{ $company->email }}"
                placeholder="Enter company email"
                class="w-full border border-gray-300 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 p-3 rounded-xl outline-none transition"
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
                value="{{ $company->location }}"
                placeholder="Enter company location"
                class="w-full border border-gray-300 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 p-3 rounded-xl outline-none transition"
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
                class="w-full border border-gray-300 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 p-3 rounded-xl outline-none transition resize-none"
            >{{ $company->description }}</textarea>
        </div>

        <!-- Buttons -->
        <div class="flex flex-col sm:flex-row gap-4 pt-4">
            <button 
                type="submit"
                class="w-full sm:w-auto flex-1 bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 rounded-xl shadow-md transition"
            >
                Update Company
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