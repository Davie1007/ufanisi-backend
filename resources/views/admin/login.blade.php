<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Login — Ufanisi Foundation</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 h-screen flex items-center justify-center">
<div class="bg-white p-8 rounded-lg shadow-md w-full max-w-sm">
    <h2 class="text-2xl font-bold text-center mb-2 text-pink-600">Ufanisi Admin</h2>
    <p class="text-sm text-gray-500 text-center mb-6">Sign in to manage the foundation</p>

    @if ($errors->any())
    <div class="bg-red-100 text-red-700 p-3 rounded mb-4 text-sm">
        {{ $errors->first() }}
    </div>
    @endif

    <form method="POST" action="{{ route('admin.login.submit') }}">
        @csrf
        <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-2">Email</label>
            <input type="email" name="email" value="{{ old('email') }}" required autofocus
                   class="w-full px-3 py-2 border rounded focus:outline-none focus:border-pink-500">
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-2">Password</label>
            <input type="password" name="password" required
                   class="w-full px-3 py-2 border rounded focus:outline-none focus:border-pink-500">
        </div>

        <label class="flex items-center mb-6 text-sm">
            <input type="checkbox" name="remember" class="mr-2">
            Remember me
        </label>

        <button type="submit"
                class="w-full bg-pink-600 text-white font-bold py-2 rounded hover:bg-pink-700 transition">
            Sign In
        </button>
    </form>
</div>
</body>
</html>
