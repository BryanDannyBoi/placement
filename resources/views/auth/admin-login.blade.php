<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Admin Login</title>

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

        @keyframes glowPulse {

            0%, 100% {
                box-shadow: 0 0 20px rgba(255,255,255,0.08);
            }

            50% {
                box-shadow: 0 0 40px rgba(34,197,94,0.25);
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

        .admin-card {

            animation: glowPulse 4s infinite;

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

<body class="bg-gradient-to-br from-gray-900 via-gray-800 to-black min-h-screen flex items-center justify-center px-4 sm:px-6 lg:px-8 overflow-hidden relative">

    <!-- BACKGROUND EFFECTS -->

    <div class="absolute top-0 left-0 w-72 h-72 bg-green-500 opacity-10 rounded-full blur-3xl floating-blob"></div>

    <div class="absolute bottom-0 right-0 w-80 h-80 bg-emerald-400 opacity-10 rounded-full blur-3xl floating-blob"
         style="animation-delay: 2s;">
    </div>

    <div class="absolute top-1/2 left-1/2 w-96 h-96 bg-white opacity-5 rounded-full blur-3xl floating-blob"
         style="animation-delay: 4s;">
    </div>

    <!-- LOGIN CARD -->

    <div class="admin-card bg-white/95 rounded-3xl shadow-2xl p-6 sm:p-8 md:p-10 w-full max-w-md border border-white/20 relative z-10">

        <!-- HEADER -->

        <div class="text-center mb-8">

            <!-- ICON -->

            <div class="w-20 h-20 mx-auto mb-5 rounded-full bg-gradient-to-r from-gray-800 to-black flex items-center justify-center shadow-xl">

                <svg xmlns="http://www.w3.org/2000/svg"
                     class="h-10 w-10 text-green-400"
                     fill="none"
                     viewBox="0 0 24 24"
                     stroke="currentColor">

                    <path stroke-linecap="round"
                          stroke-linejoin="round"
                          stroke-width="2"
                          d="M12 11c0 1.657-1.343 3-3 3s-3-1.343-3-3 1.343-3 3-3 3 1.343 3 3zm0 0v1m0-1c0-1.657 1.343-3 3-3s3 1.343 3 3-1.343 3-3 3m-6 0h6m-9 7h12a2 2 0 002-2v-1a4 4 0 00-4-4H8a4 4 0 00-4 4v1a2 2 0 002 2z" />

                </svg>

            </div>

            <h2 class="text-3xl sm:text-4xl font-extrabold bg-gradient-to-r from-gray-800 to-green-600 bg-clip-text text-transparent">

                Admin Login

            </h2>

            <p class="text-gray-500 mt-3 text-sm sm:text-base leading-relaxed">

                Secure access to the placement administration panel

            </p>

        </div>

        <!-- ERROR MESSAGE -->

        @if($errors->any())

            <div class="bg-red-100 border border-red-300 text-red-800 p-3 rounded-xl mb-4 text-sm sm:text-base shadow-sm">

                {{ $errors->first() }}

            </div>

        @endif

        <!-- LOGIN FORM -->

        <form method="POST"
              action="{{ route('admin.login') }}"
              id="adminLoginForm">

            @csrf

            <!-- EMAIL -->

            <div class="mb-5">

                <label class="block font-semibold text-gray-700 mb-2 text-sm sm:text-base">

                    Email

                </label>

                <input type="email"
                       name="email"
                       class="w-full border border-gray-300 rounded-2xl p-4 text-sm sm:text-base focus:ring-2 focus:ring-green-500 focus:outline-none transition shadow-sm hover:shadow-md"
                       placeholder="Enter admin email"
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
                       placeholder="Enter password"
                       required>

            </div>

            <!-- LOGIN BUTTON -->

            <button type="submit"
                    id="loginBtn"
                    class="w-full bg-gradient-to-r from-gray-800 to-black text-white py-4 rounded-2xl font-bold text-base sm:text-lg hover:scale-[1.02] hover:shadow-2xl transition duration-300 shadow-lg flex items-center justify-center gap-3">

                <span id="btnText">

                    Login as Admin

                </span>

                <!-- LOADER -->

                <div id="btnLoader"
                     class="loader-ring hidden">
                </div>

            </button>

        </form>

        <!-- LINKS -->

        <div class="text-center mt-6 space-y-3">

            <!-- STUDENT LOGIN -->

            <div>

                <a href="{{ route('login') }}"
                   class="text-blue-600 font-semibold hover:underline text-sm sm:text-base">

                    Student Login

                </a>

            </div>

            <!-- ADMIN REGISTER -->

            <div class="flex flex-col items-center gap-2">

                <a href="{{ route('admin.register') }}"
                   class="text-green-600 font-semibold hover:underline text-sm sm:text-base">

                    Register as Admin

                </a>

                <a href="{{ route('password.request') }}"
                   class="text-sm text-blue-600 hover:underline">

                    Forgot Password?

                </a>

            </div>

        </div>

    </div>

    <!-- SCRIPT -->

    <script>

        // =========================================
        // BUTTON LOADING EFFECT
        // =========================================

        document.getElementById('adminLoginForm')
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
                    'Authenticating...';

                loader.classList.remove('hidden');

            });

    </script>

</body>
</html>