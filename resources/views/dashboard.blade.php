<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            {{-- Statistik dari API --}}
            <div class="grid grid-cols-3 gap-4 mb-6">
                <div class="bg-white p-6 rounded-lg shadow-sm text-center">
                    <p class="text-gray-500 text-sm">Total Tiket</p>
                    <p id="total-tiket" class="text-3xl font-bold">-</p>
                </div>
                <div class="bg-white p-6 rounded-lg shadow-sm text-center">
                    <p class="text-gray-500 text-sm">Open</p>
                    <p id="total-open" class="text-3xl font-bold text-red-500">-</p>
                </div>
                <div class="bg-white p-6 rounded-lg shadow-sm text-center">
                    <p class="text-gray-500 text-sm">Closed</p>
                    <p id="total-closed" class="text-3xl font-bold text-green-500">-</p>
                </div>
            </div>

            {{-- Tabel Tiket dari API --}}
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h3 class="font-semibold text-lg mb-4">Daftar Tiket (dari API v1)</h3>
                    <p id="loading" class="text-gray-500">Loading data dari API...</p>
                    <p id="error" class="text-red-500 hidden">Gagal ambil data. Pastikan php artisan serve jalan.</p>

                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b">
                                <th class="py-2">ID</th>
                                <th class="py-2">Judul</th>
                                <th class="py-2">Status</th>
                                <th class="py-2">Prioritas</th>
                                <th class="py-2">Pelapor</th>
                            </tr>
                        </thead>
                        <tbody id="ticket-list"></tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>

    <script>
        async function loadTickets() {
            try {
                const res = await fetch('http://127.0.0.1:8000/api/v1/tickets', {
                    headers: { 'Accept': 'application/json' }
                });
                const json = await res.json();

                // Karena pake paginate, datanya ada di json.data.data
                const tickets = json.data.data ?? json.data;

                document.getElementById('loading').style.display = 'none';

                document.getElementById('total-tiket').textContent = tickets.length;
                document.getElementById('total-open').textContent = tickets.filter(t => t.status === 'open').length;
                document.getElementById('total-closed').textContent = tickets.filter(t => t.status === 'closed').length;

                const tbody = document.getElementById('ticket-list');
                tbody.innerHTML = tickets.map(t => `
                    <tr class="border-b">
                        <td class="py-2">#${t.id}</td>
                        <td class="py-2 font-medium">${t.judul}</td>
                        <td class="py-2"><span class="px-2 py-1 rounded bg-gray-100 text-xs">${t.status}</span></td>
                        <td class="py-2">${t.prioritas ?? '-'}</td>
                        <td class="py-2">${t.pelapor ?? '-'}</td>
                    </tr>
                `).join('');

            } catch (e) {
                document.getElementById('loading').style.display = 'none';
                document.getElementById('error').classList.remove('hidden');
            }
        }
        loadTickets();
    </script>
</x-app-layout>