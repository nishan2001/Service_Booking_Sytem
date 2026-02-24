@extends('user.layout')

@section('title', 'Dashboard')

@section('content')
    <h1 class="text-3xl font-bold mb-6">Welcome, {{ Auth::user()->name }}!</h1>

    <!-- User Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="bg-white p-6 rounded-xl shadow hover:shadow-lg transition">
            <h2 class="text-xl font-semibold mb-2">Total Bookings</h2>
            <p class="text-gray-600 text-3xl">5</p>
        </div>
        <div class="bg-white p-6 rounded-xl shadow hover:shadow-lg transition">
            <h2 class="text-xl font-semibold mb-2">Pending Bookings</h2>
            <p class="text-gray-600 text-3xl">2</p>
        </div>
        <div class="bg-white p-6 rounded-xl shadow hover:shadow-lg transition">
            <h2 class="text-xl font-semibold mb-2">Completed Bookings</h2>
            <p class="text-gray-600 text-3xl">3</p>
        </div>
    </div>

    <!-- My Bookings Table -->
    <div class="bg-white p-6 rounded-xl shadow">
        <h2 class="text-2xl font-semibold mb-4">My Bookings</h2>
        <table class="min-w-full table-auto border-collapse border border-gray-200">
            <thead class="bg-gray-100">
                <tr>
                    <th class="border px-4 py-2 text-left">#</th>
                    <th class="border px-4 py-2 text-left">Service</th>
                    <th class="border px-4 py-2 text-left">Date</th>
                    <th class="border px-4 py-2 text-left">Status</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td class="border px-4 py-2">1</td>
                    <td class="border px-4 py-2">Home Cleaning</td>
                    <td class="border px-4 py-2">2026-01-04</td>
                    <td class="border px-4 py-2 text-green-600 font-semibold">Completed</td>
                </tr>
                <tr>
                    <td class="border px-4 py-2">2</td>
                    <td class="border px-4 py-2">Delivery</td>
                    <td class="border px-4 py-2">2026-01-05</td>
                    <td class="border px-4 py-2 text-yellow-600 font-semibold">Pending</td>
                </tr>
                <!-- Add more bookings dynamically later -->
            </tbody>
        </table>
    </div>
@endsection
