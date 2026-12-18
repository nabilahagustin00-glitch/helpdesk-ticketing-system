<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\TicketResource;
use App\Models\Ticket;
use Illuminate\Http\Request;

class TicketController extends Controller
{
    public function index()
    {
        $tickets = Ticket::with(['category', 'user'])->latest()->paginate(10);

        return response()->json([
            'success' => true,
            'message' => 'Daftar tiket berhasil diambil',
            'data' => TicketResource::collection($tickets),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'status' => 'sometimes|in:open,in_progress,closed',
            'prioritas' => 'nullable|in:rendah,sedang,tinggi',
            'category_id' => 'nullable|exists:categories,id',
            'lampiran' => 'nullable|string',
        ]);

        $validated['user_id'] = 1; // sementara, nanti pake auth

        $ticket = Ticket::create($validated);
        $ticket->load(['category', 'user']);

        return response()->json([
            'success' => true,
            'message' => 'Tiket berhasil dibuat',
            'data' => new TicketResource($ticket),
        ], 201);
    }

    public function show(string $id)
    {
        $ticket = Ticket::with(['category', 'user'])->find($id);

        if (!$ticket) {
            return response()->json([
                'success' => false,
                'message' => 'Tiket tidak ditemukan',
                'data' => null,
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Detail tiket berhasil diambil',
            'data' => new TicketResource($ticket),
        ]);
    }

    public function update(Request $request, string $id)
    {
        $ticket = Ticket::find($id);

        if (!$ticket) {
            return response()->json([
                'success' => false,
                'message' => 'Tiket tidak ditemukan',
                'data' => null,
            ], 404);
        }

        $validated = $request->validate([
            'judul' => 'sometimes|string|max:255',
            'deskripsi' => 'sometimes|string',
            'status' => 'sometimes|in:open,in_progress,closed',
            'prioritas' => 'nullable|in:rendah,sedang,tinggi',
            'category_id' => 'nullable|exists:categories,id',
            'lampiran' => 'nullable|string',
        ]);

        $ticket->update($validated);
        $ticket->load(['category', 'user']);

        return response()->json([
            'success' => true,
            'message' => 'Tiket berhasil diupdate',
            'data' => new TicketResource($ticket),
        ]);
    }

    public function destroy(string $id)
    {
        $ticket = Ticket::find($id);

        if (!$ticket) {
            return response()->json([
                'success' => false,
                'message' => 'Tiket tidak ditemukan',
                'data' => null,
            ], 404);
        }

        $ticket->delete();

        return response()->json([
            'success' => true,
            'message' => 'Tiket berhasil dihapus',
            'data' => null,
        ]);
    }
}
