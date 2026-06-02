<!DOCTYPE html>
<html>
<head>
    <title>Reset Password</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="flex items-center justify-center min-h-screen bg-gray-100">

<div class="bg-white p-8 rounded-xl shadow-lg w-96">

    <h2 class="text-2xl font-bold mb-4 text-center text-green-700">
        Reset Password
    </h2>

    <!-- SUCCESS MESSAGE -->
    @if(session('success'))
        <p class="text-green-600 mb-3 text-center font-medium">
            {{ session('success') }}
        </p>
    @endif

    <!-- ERROR MESSAGE -->
    @if(session('error'))
        <p class="text-red-600 mb-3 text-center font-medium">
            {{ session('error') }}
        </p>
    @endif

    <!-- CHECK SESSION EMAIL ID -->
    @php
        $email = session('reset_user_email');
    @endphp

    @if(!$email)

        <p class="text-red-500 text-center font-medium">
            Session expired or email not found.
        </p>

        <a href="{{ route('password.request') }}"
           class="block text-center mt-4 text-blue-600 underline">
            Go back to Forgot Password
        </a>

    @else

        <p class="text-sm text-gray-600 text-center mb-4">
            Reset password for: <b>{{ $email }}</b>
        </p>

        <form method="POST" action="{{ route('password.update') }}">
            @csrf

            <!-- hidden email -->
            <input type="hidden" name="email" value="{{ $email }}">

            <input type="password"
                   name="password"
                   placeholder="New Password"
                   class="w-full border p-3 rounded mb-4 focus:outline-none focus:ring-2 focus:ring-green-400"
                   required>

            <input type="password"
                   name="password_confirmation"
                   placeholder="Confirm Password"
                   class="w-full border p-3 rounded mb-4 focus:outline-none focus:ring-2 focus:ring-green-400"
                   required>

            <button class="w-full bg-green-600 text-white p-3 rounded hover:bg-green-700 transition">
                Update Password
            </button>

        </form>

    @endif

</div>

</body>
</html>