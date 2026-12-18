<x-app-layout>
    <x-slot name="header"><h2>Daftar Kategori</h2></x-slot>
    <div class="py-6"><div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        @if(session('success'))<div class="bg-green-100 text-green-800 p-3 rounded mb-4">{{ session('success') }}</div>@endif
        @if(session('error'))<div class="bg-red-100 text-red-800 p-3 rounded mb-4">{{ session('error') }}</div>@endif
        <form method="GET" class="flex gap-2 mb-4">
            <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Cari kategori..." class="border rounded p-2 flex-1">
            <button class="bg-gray-800 text-white px-4 py-2 rounded">Cari</button>
        </form>
        <a href="{{ route('categories.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded">+ Tambah Kategori</a>
        <table class="w-full bg-white mt-4 rounded shadow"><thead><tr><th class="p-3 text-left">Nama</th><th class="p-3 text-left">Deskripsi</th><th class="p-3 text-left">Aksi</th></tr></thead>
        <tbody>@foreach($categories as $c)<tr class="border-t"><td class="p-3">{{ $c->nama }}</td><td class="p-3">{{ $c->deskripsi }}</td>
        <td class="p-3 flex gap-2"><a href="{{ route('categories.show', $c->id) }}" class="text-green-600">Lihat</a><a href="{{ route('categories.edit', $c->id) }}" class="text-blue-600">Edit</a>
        <form action="{{ route('categories.destroy', $c->id) }}" method="POST" onsubmit="return confirm('Yakin hapus?')">@csrf @method('DELETE')<button class="text-red-600">Hapus</button></form></td></tr>@endforeach</tbody></table>
        <div class="mt-4">{{ $categories->links() }}</div>
    </div></div>
</x-app-layout>