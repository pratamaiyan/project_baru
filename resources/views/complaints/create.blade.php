<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Tambah Keluhan</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">

<div class="max-w-xl mx-auto mt-10 bg-white p-6 rounded-lg shadow">
    <h1 class="text-2xl font-bold mb-4">Tambah Keluhan</h1>

    @if ($errors->any())
        <div class="bg-red-100 text-red-700 p-3 mb-4 rounded">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>• {{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="/complaints" method="POST">
        @csrf

        <div class="mb-4">
            <label class="block mb-1 font-semibold">Customer</label>
            <select name="customer_id" class="w-full border p-2 rounded">
                <option value="">-- Pilih Customer --</option>
                @foreach($customers as $customer)
                    <option value="{{ $customer->id }}">{{ $customer->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-4">
            <label class="block mb-1 font-semibold">Keluhan</label>
            <textarea name="complaint" class="w-full border p-2 rounded"></textarea>
        </div>

        <div class="mb-4">
            <label class="block mb-1 font-semibold">Status</label>
            <select name="status" class="w-full border p-2 rounded">
                <option value="Pending">Pending</option>
                <option value="Selesai">Selesai</option>
            </select>
        </div>

        <div class="flex justify-between">
            <!-- KEMBALI KE DASHBOARD -->
            <a href="{{ route('dashboard') }}" class="bg-gray-400 text-white px-4 py-2 rounded hover:bg-gray-500">
                ← Dashboard
            </a>

            <button type="submit" class="bg-green-500 text-white px-4 py-2 rounded hover:bg-green-600">
                Simpan
            </button>
        </div>
    </form>
</div>

</body>
</html>