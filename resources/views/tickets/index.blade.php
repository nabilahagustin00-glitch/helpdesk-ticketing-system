<x-app-layout>
    <x-slot name="header"><h2>Daftar Ticket</h2></x-slot>
    <div class="py-6"><div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        @if(session('success'))<div class="bg-green-100 p-3 rounded mb-4">{{ session('success') }}</div>@endif
        @if(session('error'))<div class="bg-red-100 p-3 rounded mb-4">{{ session('error') }}</div>@endif
        <form method="GET" class="flex gap-2 mb-4">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari judul ticket..." class="border rounded p-2 flex-1">
            <button class="bg-gray-800 text-white px-4 py-2 rounded">Cari</button>
        </form>
        <a href="{{ route('tickets.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded">+ Buat Ticket</a>
        <table class="w-full bg-white mt-4 rounded shadow"><thead><tr><th class="p-3 text-left">Judul</th><th class="p-3 text-left">Kategori</th><th class="p-3 text-left">Status</th><th class="p-3 text-left">Prioritas</th><th class="p-3 text-left">Aksi</th></tr></thead>
        <tbody>@foreach($tickets as $t)<tr class="border-t"><td class="p-3">{{ $t->judul }}</td><td class="p-3">{{ $t->category->nama ?? '-' }}</td><td class="p-3">{{ $t->status }}</td><td class="p-3">{{ $t->prioritas }}</td>
        <td class="p-3 flex gap-2"><a href="{{ route('tickets.show', $t->id) }}" class="text-green-600">Lihat</a><a href="{{ route('tickets.edit', $t->id) }}" class="text-blue-600">Edit</a>
        <form action="{{ route('tickets.destroy', $t->id) }}" method="POST" onsubmit="return confirm('Yakin hapus?')">@csrf @method('DELETE')<button class="text-red-600">Hapus</button></form></td></tr>@endforeach</tbody></table>
        <div class="mt-4">{{ $tickets->links() }}</div>
    </div></div>
</x-app-layout>