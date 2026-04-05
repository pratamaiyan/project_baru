<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Daftar Keluhan</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">

<div class="max-w-6xl mx-auto mt-10 bg-white p-6 rounded-lg shadow">
    <h1 class="text-3xl font-bold mb-6">Daftar Keluhan</h1>

    <a href="/complaints/create" class="bg-green-500 text-white px-4 py-2 rounded hover:bg-green-600">+ Tambah Keluhan</a>

    @if(session('success'))
        <div class="bg-green-100 text-green-700 p-3 mt-4 rounded">{{ session('success') }}</div>
    @endif

    <div class="overflow-x-auto mt-4">
        <table class="w-full border border-gray-200">
            <thead class="bg-gray-200">
                <tr class="text-center">
                    <th class="p-2">No</th>
                    <th class="p-2">Customer</th>
                    <th class="p-2">Keluhan</th>
                    <th class="p-2">Status</th>
                    <th class="p-2">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($complaints as $index => $c)
                    <tr class="text-center border-t">
                        <td class="p-2">{{ $index + 1 }}</td>
                        <td class="p-2">{{ $c->customer->name }}</td>
                        <td class="p-2">{{ $c->complaint }}</td>
                        <td class="p-2">{{ $c->status }}</td>
                        <td class="p-2 space-x-2">
                            <a href="/complaints/{{ $c->id }}/edit" class="bg-yellow-400 px-3 py-1 rounded hover:bg-yellow-500">Edit</a>
                            <form action="/complaints/{{ $c->id }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="bg-red-500 text-white px-3 py-1 rounded hover:bg-red-600">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="p-4 text-center text-gray-500">Data keluhan belum tersedia</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

</body>
</html>