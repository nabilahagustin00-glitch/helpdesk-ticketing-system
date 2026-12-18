<x-app-layout>
    <x-slot name="header">
        <h2>Dashboard User</h2>
    </x-slot>
    <div class="p-6">
        <h1>Selamat Datang User - {{ auth()->user()->name }}</h1>
        <p>Role: {{ auth()->user()->role }}</p>
        <p>Di sini user bisa buat tiket baru dan lihat tiketnya sendiri.</p>
    </div>
</x-app-layout>
