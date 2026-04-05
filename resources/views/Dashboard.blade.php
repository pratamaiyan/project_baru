<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
<div class="max-w-6xl mx-auto mt-10">
    <h1 class="text-3xl font-bold mb-6">Dashboard</h1>

    <!-- NOTIFIKASI SUCCESS -->
    @if(session('success'))
        <div class="bg-green-100 text-green-700 p-3 mb-4 rounded">
            {{ session('success') }}
        </div>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-white p-6 rounded-lg shadow">
            <h2 class="text-gray-500">Total Customer</h2>
            <p class="text-3xl font-bold text-blue-500">{{ $totalCustomer }}</p>
        </div>
        <div class="bg-white p-6 rounded-lg shadow">
            <h2 class="text-gray-500">Total Keluhan</h2>
            <p class="text-3xl font-bold text-green-500">{{ $totalComplaint }}</p>
        </div>
        <div class="bg-white p-6 rounded-lg shadow">
            <h2 class="text-gray-500">Keluhan Pending</h2>
            <p class="text-3xl font-bold text-red-500">{{ $pending }}</p>
        </div>
    </div>

    <div class="mt-8 space-x-3">
        <a href="/customers" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">Kelola Customer</a>
        <a href="/complaints" class="bg-green-500 text-white px-4 py-2 rounded hover:bg-green-600">Kelola Keluhan</a>
    </div>
</div>
</body>
</html>