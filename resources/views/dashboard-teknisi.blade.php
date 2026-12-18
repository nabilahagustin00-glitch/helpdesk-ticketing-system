<x-app-layout>
    <x-slot name="header">
        <h2>Dashboard Teknisi</h2>
    </x-slot>
    <div class="p-6">
        <h1>Selamat Datang Teknisi - {{ auth()->user()->name }}</h1>
        <p>Role: {{ auth()->user()->role }}</p>
        <p>Di sini teknisi bisa lihat tiket yang ditugaskan ke dia.</p>
    </div>
</x-app-layout>