<x-app-layout>
    <x-slot name="header"><h2>Edit Ticket</h2></x-slot>
    <div class="py-6"><div class="max-w-7xl mx-auto sm:px-6 lg:px-8 bg-white p-6 rounded shadow">
        <form action="{{ route('tickets.update', $ticket->id) }}" method="POST" enctype="multipart/form-data">@csrf @method('PUT')
        <label>Judul</label><input type="text" name="judul" value="{{ $ticket->judul }}" class="w-full border rounded p-2 mb-4" required>
        <label>Kategori</label><select name="category_id" class="w-full border rounded p-2 mb-4">@foreach($categories as $c)<option value="{{ $c->id }}" {{ $ticket->category_id == $c->id ? 'selected' : '' }}>{{ $c->nama }}</option>@endforeach</select>
        <label>Prioritas</label><select name="prioritas" class="w-full border rounded p-2 mb-4"><option value="rendah" {{ $ticket->prioritas == 'rendah' ? 'selected' : '' }}>Rendah</option><option value="sedang" {{ $ticket->prioritas == 'sedang' ? 'selected' : '' }}>Sedang</option><option value="tinggi" {{ $ticket->prioritas == 'tinggi' ? 'selected' : '' }}>Tinggi</option></select>
        <label>Status</label><select name="status" class="w-full border rounded p-2 mb-4"><option value="baru" {{ $ticket->status == 'baru' ? 'selected' : '' }}>Baru</option><option value="diproses" {{ $ticket->status == 'diproses' ? 'selected' : '' }}>Diproses</option><option value="selesai" {{ $ticket->status == 'selesai' ? 'selected' : '' }}>Selesai</option><option value="ditutup" {{ $ticket->status == 'ditutup' ? 'selected' : '' }}>Ditutup</option></select>
        <label>Deskripsi</label><textarea name="deskripsi" class="w-full border rounded p-2 mb-4" required>{{ $ticket->deskripsi }}</textarea>
        @if($ticket->lampiran)<p class="mb-2">Lampiran lama: <a href="{{ route('tickets.download', $ticket->id) }}" class="text-blue-600 underline">Download</a></p>@endif
        <label>Lampiran Baru (kosongkan kalau tidak ganti)</label><input type="file" name="lampiran" class="w-full border rounded p-2 mb-4">
        <button class="bg-blue-600 text-white px-4 py-2 rounded">Update</button>
        </form>
    </div></div>
</x-app-layout>

