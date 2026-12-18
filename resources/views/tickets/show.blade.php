<x-app-layout>
    <x-slot name="header"><h2>Detail Ticket</h2></x-slot>
    <div class="py-6"><div class="max-w-7xl mx-auto sm:px-6 lg:px-8 bg-white p-6 rounded shadow">
        <p><b>Judul:</b> {{ $ticket->judul }}</p>
        <p><b>Kategori:</b> {{ $ticket->category->nama ?? '-' }}</p>
        <p><b>Status:</b> {{ $ticket->status }}</p>
        <p><b>Prioritas:</b> {{ $ticket->prioritas }}</p>
        <p><b>Deskripsi:</b> {{ $ticket->deskripsi }}</p>
        @if($ticket->lampiran)<p><b>Lampiran:</b> <a href="{{ route('tickets.download', $ticket->id) }}" class="text-blue-600 underline">Download Lampiran</a></p>@endif
        <br><a href="{{ route('tickets.index') }}" class="text-blue-600">Kembali</a>
    </div></div>
</x-app-layout>