<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Student Register</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <style>

        /* =========================
           CUSTOM ANIMATIONS
        ========================= */

        @keyframes floatAnimation {

            0%, 100% {
                transform: translateY(0px);
            }

            50% {
                transform: translateY(-18px);
            }

        }

        @keyframes glowAnimation {

            0%, 100% {
                box-shadow: 0 0 25px rgba(59,130,246,0.15);
            }

            50% {
                box-shadow: 0 0 45px rgba(59,130,246,0.35);
            }

        }

        @keyframes spinLoader {

            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(360deg);
            }

        }

        .floating-shape {

            animation: floatAnimation 6s ease-in-out infinite;

        }

        .register-card {

            animation: glowAnimation 4s infinite;

            backdrop-filter: blur(12px);

        }

        .loader-ring {

            width: 22px;
            height: 22px;
            border: 3px solid rgba(255,255,255,0.3);
            border-top: 3px solid white;
            border-radius: 50%;
            animation: spinLoader 0.8s linear infinite;

        }

    </style>

</head>

<body class="bg-gradient-to-br from-blue-200 via-blue-100 to-indigo-200 min-h-screen flex items-center justify-center px-4 sm:px-6 lg:px-8 py-8 overflow-hidden relative">

    <!-- BACKGROUND DECOR -->

    <div class="absolute top-0 left-0 w-72 h-72 bg-blue-300 opacity-20 rounded-full blur-3xl floating-shape"></div>

    <div class="absolute bottom-0 right-0 w-80 h-80 bg-indigo-400 opacity-20 rounded-full blur-3xl floating-shape"
         style="animation-delay: 2s;">
    </div>

    <div class="absolute top-1/2 left-1/2 w-96 h-96 bg-cyan-300 opacity-10 rounded-full blur-3xl floating-shape"
         style="animation-delay: 4s;">
    </div>

    <!-- REGISTRATION CARD -->

    <div class="register-card bg-white/90 shadow-2xl rounded-3xl p-6 sm:p-8 md:p-10 w-full max-w-md border border-white/50 relative z-10">

        <!-- HEADER -->

        <div class="text-center mb-8">

            <!-- ICON -->

            <div class="w-20 h-20 mx-auto mb-5 rounded-full bg-gradient-to-r from-blue-500 to-indigo-600 flex items-center justify-center shadow-xl">

                <svg xmlns="http://www.w3.org/2000/svg"
                     class="h-10 w-10 text-white"
                     fill="none"
                     viewBox="0 0 24 24"
                     stroke="currentColor">

                    <path stroke-linecap="round"
                          stroke-linejoin="round"
                          stroke-width="2"
                          d="M18 9v3m0 0v3m0-3h3m-3 0h-3M5 20h14a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />

                </svg>

            </div>

            <h2 class="text-3xl sm:text-4xl font-extrabold bg-gradient-to-r from-blue-600 to-indigo-700 bg-clip-text text-transparent">

                Student Registration

            </h2>

            <p class="text-gray-600 mt-3 text-sm sm:text-base leading-relaxed">

                Create your account to access placement opportunities

            </p>

        </div>

        <!-- ERROR MESSAGE -->

        @if($errors->any())

            <div class="bg-red-100 border border-red-300 text-red-800 p-3 rounded-xl mb-4 text-sm sm:text-base shadow-sm">

                {{ $errors->first() }}

            </div>

        @endif

        <!-- REGISTRATION FORM -->

        <form method="POST"
              action="{{ url('/register') }}"
              id="registerForm">

            @csrf

            <!-- NAME -->

            <div class="mb-5">

                <label class="block font-semibold text-gray-700 mb-2 text-sm sm:text-base">

                    Name

                </label>

                <input type="text"
                       name="name"
                       class="w-full border border-gray-300 rounded-2xl p-4 text-sm sm:text-base focus:ring-2 focus:ring-blue-500 focus:outline-none transition shadow-sm hover:shadow-md"
                       placeholder="Enter your full name"
                       required>

            </div>

            <!-- EMAIL -->

            <div class="mb-5">

                <label class="block font-semibold text-gray-700 mb-2 text-sm sm:text-base">

                    Email

                </label>

                <input type="email"
                       name="email"
                       class="w-full border border-gray-300 rounded-2xl p-4 text-sm sm:text-base focus:ring-2 focus:ring-blue-500 focus:outline-none transition shadow-sm hover:shadow-md"
                       placeholder="Enter your email"
                       required>

            </div>

            <!-- PASSWORD -->

            <div class="mb-5">

                <label class="block font-semibold text-gray-700 mb-2 text-sm sm:text-base">

                    Password

                </label>

                <input type="password"
                       name="password"
                       class="w-full border border-gray-300 rounded-2xl p-4 text-sm sm:text-base focus:ring-2 focus:ring-blue-500 focus:outline-none transition shadow-sm hover:shadow-md"
                       placeholder="Create a password"
                       required>

            </div>

            <!-- CONFIRM PASSWORD -->

            <div class="mb-6">

                <label class="block font-semibold text-gray-700 mb-2 text-sm sm:text-base">

                    Confirm Password

                </label>

                <input type="password"
                       name="password_confirmation"
                       class="w-full border border-gray-300 rounded-2xl p-4 text-sm sm:text-base focus:ring-2 focus:ring-blue-500 focus:outline-none transition shadow-sm hover:shadow-md"
                       placeholder="Confirm your password"
                       required>

            </div>

            <!-- REGISTER BUTTON -->

            <button type="submit"
                    id="registerBtn"
                    class="w-full bg-gradient-to-r from-blue-600 to-indigo-700 text-white py-4 rounded-2xl font-bold text-base sm:text-lg hover:scale-[1.02] hover:shadow-2xl transition duration-300 shadow-lg flex items-center justify-center gap-3">

                <span id="btnText">

                    Register

                </span>

                <!-- LOADER -->

                <div id="btnLoader"
                     class="loader-ring hidden">
                </div>

            </button>

            <!-- LOGIN LINK -->

            <p class="text-center mt-6 text-sm sm:text-base text-gray-600">

                Already have an account?

                <a href="{{ url('/login') }}"
                   class="text-blue-700 font-bold hover:underline">

                    Login

                </a>

            </p>

        </form>

    </div>

    <!-- SCRIPT -->

    <script>

        // =========================================
        // BUTTON LOADING EFFECT
        // =========================================

        document.getElementById('registerForm')
            .addEventListener('submit', function () {

                const btn =
                    document.getElementById('registerBtn');

                const btnText =
                    document.getElementById('btnText');

                const loader =
                    document.getElementById('btnLoader');

                btn.disabled = true;

                btn.classList.add(
                    'opacity-90',
                    'cursor-not-allowed'
                );

                btnText.innerText =
                    'Creating Account...';

                loader.classList.remove('hidden');

            });

    </script>

</body>
</html>