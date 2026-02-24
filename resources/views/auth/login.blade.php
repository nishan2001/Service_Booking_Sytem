<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | ServiceHub</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 flex items-center justify-center min-h-screen">

    <div class="w-full max-w-md bg-white rounded-2xl shadow-lg p-8">
        
        <!-- Title -->
        <div class="text-center mb-6">
            <h1 class="text-3xl font-bold text-blue-700">ServiceHub</h1>
            <p class="text-gray-500 mt-2">Login to your account</p>
        </div>

        <!-- Login Form -->
        <form method="POST" action="{{ route('login') }}" class="space-y-5">
            @csrf

            <!-- Email -->
            <div>
                <label class="block text-gray-600 font-medium mb-1">
                    Email Address
                </label>
                <input type="email" name="email" required
                       class="w-full px-4 py-3 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-600">
            </div>

            <!-- Password -->
            <div>
                <label class="block text-gray-600 font-medium mb-1">
                    Password
                </label>
                <input type="password" name="password" required
                       class="w-full px-4 py-3 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-600">
            </div>

            <!-- Remember Me -->
            <div class="flex items-center justify-between text-sm">
                <label class="flex items-center space-x-2">
                    <input type="checkbox" name="remember" class="rounded border-gray-300">
                    <span>Remember me</span>
                </label>

                <a href="#" class="text-blue-600 hover:underline">
                    Forgot password?
                </a>
            </div>

            <!-- Submit Button -->
            <button type="submit"
                    class="w-full py-3 bg-blue-700 text-white rounded-lg font-semibold hover:bg-blue-800 transition">
                Login
            </button>
        </form>

        <!-- Register Link -->
        <p class="text-center text-gray-600 mt-6">
            Don’t have an account?
            <a href="/register" class="text-blue-700 font-medium hover:underline">
                Register
            </a>
        </p>

        <!-- Back to Home -->
        <div class="text-center mt-4">
            <a href="/" class="text-gray-500 hover:text-blue-600 text-sm">
                ← Back to Home
            </a>
        </div>

    </div>

</body>
</html>
