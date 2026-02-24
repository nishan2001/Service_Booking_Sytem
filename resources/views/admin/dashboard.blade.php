@extends('admin.Layout')

@section('title', 'Dashboard')

@section('content')
    <h1 class="text-3xl font-bold mb-6">Welcome, {{ Auth::user()->name }}!</h1>

    <!-- Dashboard Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="bg-white p-6 rounded-xl shadow hover:shadow-lg transition">
            <h2 class="text-xl font-semibold mb-2">Total Users</h2>
            <p class="text-gray-600 text-3xl">150</p>
        </div>
        <div class="bg-white p-6 rounded-xl shadow hover:shadow-lg transition">
            <h2 class="text-xl font-semibold mb-2">Total Services</h2>
            <p class="text-gray-600 text-3xl">25</p>
        </div>
        <div class="bg-white p-6 rounded-xl shadow hover:shadow-lg transition">
            <h2 class="text-xl font-semibold mb-2">Bookings Today</h2>
            <p class="text-gray-600 text-3xl">10</p>
        </div>
    </div>

    <!-- Recent Bookings Table -->
    <div class="bg-white p-6 rounded-xl shadow">
        <h2 class="text-2xl font-semibold mb-4">Recent Bookings</h2>
        <table class="min-w-full table-auto border-collapse border border-gray-200">
            <thead class="bg-gray-100">
                <tr>
                    <th class="border px-4 py-2 text-left">#</th>
                    <th class="border px-4 py-2 text-left">User</th>
                    <th class="border px-4 py-2 text-left">Service</th>
                    <th class="border px-4 py-2 text-left">Date</th>
                    <th class="border px-4 py-2 text-left">Status</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td class="border px-4 py-2">1</td>
                    <td class="border px-4 py-2">John Doe</td>
                    <td class="border px-4 py-2">Home Cleaning</td>
                    <td class="border px-4 py-2">2026-01-04</td>
                    <td class="border px-4 py-2 text-green-600 font-semibold">Completed</td>
                </tr>
                <tr>
                    <td class="border px-4 py-2">2</td>
                    <td class="border px-4 py-2">Jane Smith</td>
                    <td class="border px-4 py-2">Delivery</td>
                    <td class="border px-4 py-2">2026-01-04</td>
                    <td class="border px-4 py-2 text-yellow-600 font-semibold">Pending</td>
                </tr>
                <!-- More dummy rows -->
            </tbody>
        </table>
    </div>
@endsection
