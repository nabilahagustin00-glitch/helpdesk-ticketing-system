<x-app-layout>
    <x-slot name="header"><h2>Detail Kategori</h2></x-slot>
    <div class="py-6"><div class="max-w-7xl mx-auto sm:px-6 lg:px-8 bg-white p-6 rounded shadow">
        <p><b>Nama:</b> {{ $category->nama }}</p>
        <p><b>Deskripsi:</b> {{ $category->deskripsi }}</p>
        <a href="{{ route('categories.index') }}" class="text-blue-600">Kembali</a>
    </div></div>
</x-app-layout>