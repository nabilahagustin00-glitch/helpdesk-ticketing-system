<x-app-layout>
    <x-slot name="header"><h2>Tambah Kategori</h2></x-slot>
    <div class="py-6"><div class="max-w-7xl mx-auto sm:px-6 lg:px-8 bg-white p-6 rounded shadow">
        <form action="{{ route('categories.store') }}" method="POST">@csrf
        <label>Nama</label><input type="text" name="nama" class="w-full border rounded p-2 mb-4" required>
        <label>Deskripsi</label><textarea name="deskripsi" class="w-full border rounded p-2 mb-4"></textarea>
        <button class="bg-blue-600 text-white px-4 py-2 rounded">Simpan</button>
        </form>
    </div></div>
</x-app-layout>