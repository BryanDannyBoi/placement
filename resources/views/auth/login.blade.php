<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Student Login</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <style>

        /* ===============================
           CUSTOM ANIMATIONS
        =============================== */

        @keyframes floatBlob {

            0%, 100% {
                transform: translateY(0px) scale(1);
            }

            50% {
                transform: translateY(-20px) scale(1.05);
            }

        }

        @keyframes pulseGlow {

            0%, 100% {
                box-shadow: 0 0 20px rgba(34, 197, 94, 0.2);
            }

            50% {
                box-shadow: 0 0 40px rgba(34, 197, 94, 0.45);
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

        .floating-blob {

            animation: floatBlob 6s ease-in-out infinite;

        }

        .login-card {

            animation: pulseGlow 4s infinite;

            backdrop-filter: blur(10px);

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

<body class="bg-gradient-to-br from-green-200 via-green-100 to-emerald-200 min-h-screen flex items-center justify-center px-4 sm:px-6 lg:px-8 overflow-hidden relative">

    <!-- BACKGROUND DECORATION -->

    <div class="absolute top-10 left-10 w-40 h-40 bg-green-300 opacity-30 rounded-full blur-3xl floating-blob"></div>

    <div class="absolute bottom-10 right-10 w-52 h-52 bg-emerald-400 opacity-20 rounded-full blur-3xl floating-blob"
         style="animation-delay: 2s;">
    </div>

    <div class="absolute top-1/2 left-1/2 w-72 h-72 bg-lime-300 opacity-10 rounded-full blur-3xl floating-blob"
         style="animation-delay: 4s;">
    </div>

    <!-- LOGIN CARD -->

    <div class="login-card bg-white/90 shadow-2xl rounded-3xl p-6 sm:p-8 md:p-10 w-full max-w-md border border-white/50 relative z-10">

        <!-- HEADER -->

        <div class="text-center mb-8">

            <!-- ICON -->

            <div class="w-20 h-20 mx-auto mb-5 rounded-full bg-gradient-to-r from-green-500 to-emerald-500 flex items-center justify-center shadow-xl">

                <svg xmlns="http://www.w3.org/2000/svg"
                     class="h-10 w-10 text-white"
                     fill="none"
                     viewBox="0 0 24 24"
                     stroke="currentColor">

                    <path stroke-linecap="round"
                          stroke-linejoin="round"
                          stroke-width="2"
                          d="M5.121 17.804A13.937 13.937 0 0112 16c2.5 0 4.847.655 6.879 1.804M15 11a3 3 0 11-6 0 3 3 0 016 0z" />

                </svg>

            </div>

            <h2 class="text-3xl sm:text-4xl font-extrabold bg-gradient-to-r from-green-600 to-emerald-600 bg-clip-text text-transparent">

                Student Login

            </h2>

            <p class="text-gray-600 mt-3 text-sm sm:text-base">

                Access your placement dashboard

            </p>

        </div>

        <!-- SUCCESS MESSAGE -->

        @if(session('success'))

            <div class="bg-green-100 border border-green-300 text-green-800 p-3 mb-4 rounded-xl text-sm sm:text-base shadow-sm">

                {{ session('success') }}

            </div>

        @endif

        <!-- ERROR MESSAGE -->

        @if($errors->any())

            <div class="bg-red-100 border border-red-300 text-red-800 p-3 mb-4 rounded-xl text-sm sm:text-base shadow-sm">

                {{ $errors->first() }}

            </div>

        @endif

        <!-- LOGIN FORM -->

        <form method="POST"
              action="{{ url('/login') }}"
              id="loginForm">

            @csrf

            <!-- EMAIL -->

            <div class="mb-5">

                <label class="block font-semibold text-gray-700 mb-2 text-sm sm:text-base">

                    Email

                </label>

                <input type="email"
                       name="email"
                       class="w-full border border-gray-300 rounded-2xl p-4 text-sm sm:text-base focus:ring-2 focus:ring-green-500 focus:outline-none transition shadow-sm hover:shadow-md"
                       placeholder="Enter your email"
                       required>

            </div>

            <!-- PASSWORD -->

            <div class="mb-6">

                <label class="block font-semibold text-gray-700 mb-2 text-sm sm:text-base">

                    Password

                </label>

                <input type="password"
                       name="password"
                       class="w-full border border-gray-300 rounded-2xl p-4 text-sm sm:text-base focus:ring-2 focus:ring-green-500 focus:outline-none transition shadow-sm hover:shadow-md"
                       placeholder="Enter your password"
                       required>

            </div>

            <!-- LOGIN BUTTON -->

            <button type="submit"
                    id="loginBtn"
                    class="w-full bg-gradient-to-r from-green-600 to-emerald-600 text-white py-4 rounded-2xl font-bold text-base sm:text-lg hover:scale-[1.02] hover:shadow-2xl transition duration-300 shadow-lg flex items-center justify-center gap-3">

                <span id="btnText">

                    Login

                </span>

                <!-- LOADING SPINNER -->

                <div id="btnLoader"
                     class="loader-ring hidden">
                </div>

            </button>

            <!-- LINKS -->

            <div class="text-center mt-6 space-y-3">

                <p class="text-sm sm:text-base text-gray-600">

                    Don't have an account?

                    <a href="{{ url('/register') }}"
                       class="text-green-700 font-bold hover:underline">

                        Register

                    </a>

                </p>

                <a href="{{ route('password.request') }}"
                   class="inline-block text-sm text-blue-600 hover:underline font-semibold">

                    Forgot Password?

                </a>

            </div>

        </form>

    </div>

    <!-- SCRIPT -->

    <script>

        // =========================================
        // BUTTON LOADING SPINNER
        // =========================================

        document.getElementById('loginForm')
            .addEventListener('submit', function () {

                const btn =
                    document.getElementById('loginBtn');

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
                    'Logging In...';

                loader.classList.remove('hidden');

            });

    </script>

</body>
</html>