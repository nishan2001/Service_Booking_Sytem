<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') | ServiceHub</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen">

    <!-- Sidebar -->
    <div class="flex">
        <aside class="w-64 bg-blue-700 text-white flex flex-col min-h-screen">
            <div class="p-6 text-2xl font-bold border-b border-blue-800">ServiceHub</div>
            <nav class="flex-1 p-4 space-y-2">
                <a href="{{ route('user.userdashboard') }}" class="block px-4 py-2 rounded hover:bg-blue-600">Dashboard</a>
                <a href="#" class="block px-4 py-2 rounded hover:bg-blue-600">Book a Service</a>
                <a href="#" class="block px-4 py-2 rounded hover:bg-blue-600">My Bookings</a>
                <form action="{{ route('logout') }}" method="POST" class="mt-4">
                    @csrf
                    <button type="submit" class="w-full text-left px-4 py-2 rounded hover:bg-red-600 bg-red-500">Logout</button>
                </form>
            </nav>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 p-8">
            @yield('content')
        </main>
    </div>

</body>
</html>
