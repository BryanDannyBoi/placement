<!DOCTYPE html>
<html>
<head>
    <title>Forgot Password</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="flex items-center justify-center min-h-screen bg-gray-100">

<div class="bg-white p-8 rounded-xl shadow w-96">

    <h2 class="text-2xl font-bold mb-4 text-center text-blue-700">
        Forgot Password
    </h2>

    @if(session('error'))
        <p class="text-red-600 mb-2 text-center">{{ session('error') }}</p>
    @endif

    <form method="POST" action="{{ route('password.check') }}">
        @csrf

        <input type="email"
               name="email"
               placeholder="Enter registered email"
               class="w-full border p-3 rounded mb-4"
               required>

        <button class="w-full bg-blue-600 text-white p-3 rounded">
            Continue
        </button>

    </form>

</div>

</body>
</html>