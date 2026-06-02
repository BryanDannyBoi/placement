<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Admin Registration</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <style>

        /* ================= LOADER ================= */

        #pageLoader {
            position: fixed;
            inset: 0;
            background:
                linear-gradient(
                    135deg,
                    #0f172a,
                    #1e293b,
                    #000000
                );
            display: flex;
            align-items: center;
            justify-content: center;
            flex-direction: column;
            z-index: 99999;
            transition: opacity 0.6s ease;
        }

        .loader-hidden {
            opacity: 0;
            pointer-events: none;
        }

        .loader-ring {
            width: 90px;
            height: 90px;
            border-radius: 9999px;
            border: 6px solid rgba(34, 197, 94, 0.15);
            border-top-color: #22c55e;
            animation: spin 1s linear infinite;
            position: relative;
        }

        .loader-ring::before {
            content: "";
            position: absolute;
            inset: 10px;
            border-radius: 9999px;
            border: 5px solid rgba(255,255,255,0.1);
            border-bottom-color: #4ade80;
            animation: spinReverse 1.2s linear infinite;
        }

        .loader-ring::after {
            content: "";
            position: absolute;
            inset: 24px;
            background: #22c55e;
            border-radius: 9999px;
            animation: pulse 1.5s ease-in-out infinite;
            box-shadow:
                0 0 20px #22c55e,
                0 0 40px #22c55e;
        }

        @keyframes spin {
            100% {
                transform: rotate(360deg);
            }
        }

        @keyframes spinReverse {
            100% {
                transform: rotate(-360deg);
            }
        }

        @keyframes pulse {
            0%,100% {
                transform: scale(0.9);
                opacity: 0.7;
            }

            50% {
                transform: scale(1.15);
                opacity: 1;
            }
        }

        .floating-shape {
            position: absolute;
            border-radius: 9999px;
            filter: blur(50px);
            opacity: 0.25;
            animation: float 8s ease-in-out infinite;
        }

        .shape1 {
            width: 260px;
            height: 260px;
            background: #22c55e;
            top: 10%;
            left: 10%;
        }

        .shape2 {
            width: 220px;
            height: 220px;
            background: #16a34a;
            bottom: 10%;
            right: 10%;
            animation-delay: 2s;
        }

        @keyframes float {
            0%,100% {
                transform: translateY(0px);
            }

            50% {
                transform: translateY(-25px);
            }
        }

        /* ================= CARD ANIMATION ================= */

        .register-card {
            animation: fadeUp 1s ease;
        }

        @keyframes fadeUp {

            from {
                opacity: 0;
                transform: translateY(30px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }

        }

        /* ================= INPUT EFFECT ================= */

        .input-field {
            transition: all 0.3s ease;
        }

        .input-field:focus {
            transform: scale(1.02);
            box-shadow:
                0 0 0 4px rgba(34,197,94,0.15);
        }

        /* ================= BUTTON EFFECT ================= */

        .register-btn {
            position: relative;
            overflow: hidden;
        }

        .register-btn::before {
            content: "";
            position: absolute;
            top: 0;
            left: -120%;
            width: 120%;
            height: 100%;
            background:
                linear-gradient(
                    90deg,
                    transparent,
                    rgba(255,255,255,0.4),
                    transparent
                );
            transition: 0.7s;
        }

        .register-btn:hover::before {
            left: 120%;
        }

    </style>

</head>

<body class="bg-gradient-to-br from-gray-900 via-gray-800 to-black min-h-screen flex items-center justify-center px-4 sm:px-6 lg:px-8 py-8 overflow-hidden">

<!-- ================= PAGE LOADER ================= -->

<div id="pageLoader">

    <div class="floating-shape shape1"></div>

    <div class="floating-shape shape2"></div>

    <div class="loader-ring"></div>

    <h2 class="text-white text-2xl font-bold mt-8 tracking-wide">
        Loading Admin Portal...
    </h2>

    <p class="text-green-300 mt-2 text-sm">
        Preparing secure registration access
    </p>

</div>

<!-- ================= REGISTRATION CARD ================= -->

<div class="register-card bg-white/95 backdrop-blur-lg rounded-3xl shadow-[0_20px_80px_rgba(0,0,0,0.5)] p-6 sm:p-8 md:p-10 w-full max-w-md border border-white/30">

    <!-- HEADER -->
    <div class="text-center mb-8">

        <div class="w-20 h-20 mx-auto rounded-full bg-gradient-to-r from-green-500 to-emerald-600 flex items-center justify-center text-white text-3xl shadow-lg mb-5 animate-pulse">

            🛡️

        </div>

        <h2 class="text-2xl sm:text-3xl md:text-4xl font-extrabold bg-gradient-to-r from-green-600 to-emerald-700 bg-clip-text text-transparent">

            Admin Registration

        </h2>

        <p class="text-gray-500 mt-3 text-sm sm:text-base leading-relaxed">
            Create a secure admin account for placement management
        </p>

    </div>

    <!-- ERROR MESSAGE -->
    @if($errors->any())

        <div class="bg-red-100 border border-red-300 text-red-800 p-3 rounded-xl mb-4 text-sm sm:text-base shadow">

            {{ $errors->first() }}

        </div>

    @endif

    <!-- REGISTRATION FORM -->
    <form method="POST"
          action="{{ route('admin.register') }}"
          id="registerForm">

        @csrf

        <!-- NAME -->
        <div class="mb-5">

            <label class="block font-semibold text-gray-700 mb-2 text-sm sm:text-base">
                Name
            </label>

            <input type="text"
                   name="name"
                   class="input-field w-full border border-gray-300 rounded-2xl p-3 text-sm sm:text-base focus:ring-2 focus:ring-green-600 focus:outline-none"
                   placeholder="Enter full name"
                   required>

        </div>

        <!-- EMAIL -->
        <div class="mb-5">

            <label class="block font-semibold text-gray-700 mb-2 text-sm sm:text-base">
                Email
            </label>

            <input type="email"
                   name="email"
                   class="input-field w-full border border-gray-300 rounded-2xl p-3 text-sm sm:text-base focus:ring-2 focus:ring-green-600 focus:outline-none"
                   placeholder="Enter admin email"
                   required>

        </div>

        <!-- PASSWORD -->
        <div class="mb-5">

            <label class="block font-semibold text-gray-700 mb-2 text-sm sm:text-base">
                Password
            </label>

            <input type="password"
                   name="password"
                   class="input-field w-full border border-gray-300 rounded-2xl p-3 text-sm sm:text-base focus:ring-2 focus:ring-green-600 focus:outline-none"
                   placeholder="Create password"
                   required>

        </div>

        <!-- CONFIRM PASSWORD -->
        <div class="mb-6">

            <label class="block font-semibold text-gray-700 mb-2 text-sm sm:text-base">
                Confirm Password
            </label>

            <input type="password"
                   name="password_confirmation"
                   class="input-field w-full border border-gray-300 rounded-2xl p-3 text-sm sm:text-base focus:ring-2 focus:ring-green-600 focus:outline-none"
                   placeholder="Confirm password"
                   required>

        </div>

        <!-- REGISTER BUTTON -->
        <button type="submit"
                id="registerBtn"
                class="register-btn w-full bg-gradient-to-r from-green-600 to-emerald-700 text-white py-3 rounded-2xl font-semibold text-base sm:text-lg hover:scale-[1.02] transition duration-300 shadow-xl flex items-center justify-center gap-3">

            <span id="btnText">
                Register Admin
            </span>

            <!-- BUTTON SPINNER -->
            <svg id="btnSpinner"
                 class="hidden animate-spin h-5 w-5 text-white"
                 xmlns="http://www.w3.org/2000/svg"
                 fill="none"
                 viewBox="0 0 24 24">

                <circle class="opacity-25"
                        cx="12"
                        cy="12"
                        r="10"
                        stroke="currentColor"
                        stroke-width="4">
                </circle>

                <path class="opacity-75"
                      fill="currentColor"
                      d="M4 12a8 8 0 018-8v8H4z">
                </path>

            </svg>

        </button>

    </form>

    <!-- BACK LINK -->
    <div class="text-center mt-6">

        <a href="{{ route('admin.login') }}"
           class="text-blue-600 font-semibold hover:text-blue-800 hover:underline transition text-sm sm:text-base">

            ← Back to Admin Login

        </a>

    </div>

</div>

<!-- ================= SCRIPT ================= -->

<script>

    // ================= PAGE LOADER =================

    window.addEventListener('load', function () {

        setTimeout(() => {

            document.getElementById('pageLoader')
                .classList.add('loader-hidden');

        }, 1200);

    });

    // ================= FORM BUTTON SPINNER =================

    document.getElementById('registerForm')
        .addEventListener('submit', function () {

            document.getElementById('btnText')
                .innerText = 'Creating Account...';

            document.getElementById('btnSpinner')
                .classList.remove('hidden');

            document.getElementById('registerBtn')
                .disabled = true;

        });

</script>

</body>
</html>