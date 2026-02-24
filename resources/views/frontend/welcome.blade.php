<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Service Booking System</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-50 text-gray-800">

<!-- Navbar -->
<nav class="bg-white shadow fixed top-0 w-full z-50">
    <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
        <h1 class="text-2xl font-bold text-blue-700">ServiceHub</h1>

        <div class="hidden md:flex space-x-8 items-center">
            <a href="#" class="hover:text-blue-700">Home</a>
            <a href="#services" class="hover:text-blue-700">Services</a>
            <a href="#how" class="hover:text-blue-700">How It Works</a>
            <a href="#contact" class="hover:text-blue-700">Contact</a>
            <a href="/login" class="px-4 py-2 bg-blue-700 text-white rounded-lg hover:bg-blue-800">
                Login
            </a>
        </div>
    </div>
</nav>

<!-- Hero Section -->
<section class="h-[550px] bg-cover bg-center flex items-center justify-center mt-20"
         style="background-image: url('https://images.unsplash.com/photo-1581578731548-c64695cc6952');">

    <div class="bg-black/50 px-10 py-12 rounded-xl text-center text-white">
        <h2 class="text-4xl md:text-5xl font-extrabold mb-4">
            Book Trusted Services Easily
        </h2>
        <p class="text-lg md:text-xl mb-8">
            Cleaning, Plumbing, Electrical & more at your fingertips
        </p>
        <a href="/register"
           class="px-8 py-3 bg-blue-600 rounded-lg text-lg font-semibold hover:bg-blue-700">
            Get Started
        </a>
    </div>
</section>

<!-- Services Section -->
<section id="services" class="py-20">
    <div class="max-w-7xl mx-auto px-6">
        <h3 class="text-3xl md:text-4xl font-bold text-center mb-12">
            Our Services
        </h3>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">

            <div class="bg-white p-8 rounded-xl shadow hover:-translate-y-2 transition">
                <h4 class="text-xl font-semibold mb-3">🧹 Home Cleaning</h4>
                <p class="text-gray-600">
                    Professional cleaning services for homes and offices with trained staff.
                </p>
            </div>

            <div class="bg-white p-8 rounded-xl shadow hover:-translate-y-2 transition">
                <h4 class="text-xl font-semibold mb-3">🔧 Plumbing</h4>
                <p class="text-gray-600">
                    Fix leaks, pipes, and bathroom fittings quickly and reliably.
                </p>
            </div>

            <div class="bg-white p-8 rounded-xl shadow hover:-translate-y-2 transition">
                <h4 class="text-xl font-semibold mb-3">⚡ Electrical</h4>
                <p class="text-gray-600">
                    Electrical installation, repairs, and maintenance by certified technicians.
                </p>
            </div>

            <div class="bg-white p-8 rounded-xl shadow hover:-translate-y-2 transition">
                <h4 class="text-xl font-semibold mb-3">🚚 Delivery</h4>
                <p class="text-gray-600">
                    Fast and secure delivery services for packages and documents.
                </p>
            </div>

            <div class="bg-white p-8 rounded-xl shadow hover:-translate-y-2 transition">
                <h4 class="text-xl font-semibold mb-3">🛠 Maintenance</h4>
                <p class="text-gray-600">
                    Regular maintenance services to keep your home and office running smoothly.
                </p>
            </div>

            <div class="bg-white p-8 rounded-xl shadow hover:-translate-y-2 transition">
                <h4 class="text-xl font-semibold mb-3">📦 Other Services</h4>
                <p class="text-gray-600">
                    Multiple on-demand services tailored to your daily needs.
                </p>
            </div>

        </div>
    </div>
</section>

<!-- How It Works -->
<section id="how" class="py-20 bg-gray-100">
    <div class="max-w-6xl mx-auto px-6 text-center">
        <h3 class="text-3xl md:text-4xl font-bold mb-12">How It Works</h3>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">

            <div class="bg-white p-8 rounded-xl shadow">
                <h4 class="text-xl font-semibold mb-3">1️⃣ Choose Service</h4>
                <p class="text-gray-600">Select the service you need from our platform.</p>
            </div>

            <div class="bg-white p-8 rounded-xl shadow">
                <h4 class="text-xl font-semibold mb-3">2️⃣ Book Online</h4>
                <p class="text-gray-600">Pick date and time that suits you best.</p>
            </div>

            <div class="bg-white p-8 rounded-xl shadow">
                <h4 class="text-xl font-semibold mb-3">3️⃣ Get Service</h4>
                <p class="text-gray-600">Our professional provider completes the task.</p>
            </div>

        </div>
    </div>
</section>

<!-- Contact Section -->
<section id="contact" class="py-20">
    <div class="max-w-lg mx-auto bg-white rounded-xl shadow p-10 text-center">
        <h3 class="text-3xl font-bold mb-4">Need Help?</h3>
        <p class="text-gray-600 mb-6">
            Contact our support team for assistance and enquiries.
        </p>
        <a href="/contact"
           class="px-6 py-3 bg-blue-700 text-white rounded-lg hover:bg-blue-800">
            Contact Us
        </a>
    </div>
</section>

<!-- Footer -->
<footer class="bg-gray-900 text-white py-6 text-center">
    <p>© 2025 ServiceHub. All rights reserved.</p>
</footer>

</body>
</html>
