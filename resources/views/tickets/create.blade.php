<x-app-layout>
    <x-slot name="header"><h2>Buat Ticket</h2></x-slot>
    <div class="py-6"><div class="max-w-7xl mx-auto sm:px-6 lg:px-8 bg-white p-6 rounded shadow">
        <form action="{{ route('tickets.store') }}" method="POST" enctype="multipart/form-data">@csrf
        <label>Judul</label><input type="text" name="judul" class="w-full border rounded p-2 mb-4" required>
        <label>Kategori</label><select name="category_id" class="w-full border rounded p-2 mb-4">@foreach($categories as $c)<option value="{{ $c->id }}">{{ $c->nama }}</option>@endforeach</select>
        <label>Prioritas</label><select name="prioritas" class="w-full border rounded p-2 mb-4"><option value="rendah">Rendah</option><option value="sedang">Sedang</option><option value="tinggi">Tinggi</option></select>
        <label>Deskripsi</label><textarea name="deskripsi" class="w-full border rounded p-2 mb-4" required></textarea>
        <label>Lampiran (JPG/PNG/PDF/DOC, maks 5MB)</label><input type="file" name="lampiran" class="w-full border rounded p-2 mb-4">
        <button class="bg-blue-600 text-white px-4 py-2 rounded">Simpan</button>
        </form>
    </div></div>
</x-app-layout>