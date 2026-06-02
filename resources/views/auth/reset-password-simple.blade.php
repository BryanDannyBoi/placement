<!DOCTYPE html>
<html>
<head>
    <title>Reset Password</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="flex items-center justify-center min-h-screen bg-gray-100">

<div class="bg-white p-8 rounded-xl shadow w-96">

    <h2 class="text-xl font-bold mb-4 text-center">
        Reset Password
    </h2>

    <form method="POST" action="{{ route('password.update') }}">
        @csrf

        <input type="hidden" name="email" value="{{ $email }}">

        <input type="password"
               name="password"
               placeholder="New Password"
               class="w-full border p-3 rounded mb-3"
               required>

        <input type="password"
               name="password_confirmation"
               placeholder="Confirm Password"
               class="w-full border p-3 rounded mb-4"
               required>

        <button class="w-full bg-green-600 text-white p-3 rounded">
            Update Password
        </button>

    </form>

</div>

</body>
</html>