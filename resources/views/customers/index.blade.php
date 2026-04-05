<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Daftar Customer</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
<div class="max-w-5xl mx-auto mt-10 bg-white p-6 rounded-lg shadow">
    <h1 class="text-2xl font-bold mb-4">Daftar Customer</h1>
    <a href="/customers/create" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">+ Tambah Customer</a>

    @if(session('success'))
        <div class="bg-green-100 text-green-700 p-3 mt-4 rounded">{{ session('success') }}</div>
    @endif

    <div class="overflow-x-auto mt-4">
        <table class="w-full border border-gray-200">
            <thead class="bg-gray-200">
                <tr>
                    <th class="p-2">No</th>
                    <th class="p-2">Nama</th>
                    <th class="p-2">Phone</th>
                    <th class="p-2">Email</th>
                    <th class="p-2">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($customers as $index => $c)
                    <tr class="text-center border-t">
                        <td class="p-2">{{ $index + 1 }}</td>
                        <td class="p-2">{{ $c->name }}</td>
                        <td class="p-2">{{ $c->phone }}</td>
                        <td class="p-2">{{ $c->email }}</td>
                        <td class="p-2 space-x-2">
                            <a href="/customers/{{ $c->id }}/edit" class="bg-yellow-400 px-3 py-1 rounded hover:bg-yellow-500">Edit</a>
                            <form action="/customers/{{ $c->id }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="bg-red-500 text-white px-3 py-1 rounded hover:bg-red-600">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="p-4 text-center text-gray-500">Data customer belum tersedia</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
</body>
</html>