<?php
namespace App\Http\Controllers;
use App\Models\Ticket;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class TicketController extends Controller
{
    public function index(Request $request)
    {
        $query = Ticket::with(['category','user'])->latest();
        if ($request->search) {
            $query->where('judul','like','%'.$request->search.'%');
        }
        $tickets = $query->paginate(10)->withQueryString();
        return view('tickets.index', compact('tickets'));
    }
    public function create()
    {
        $categories = Category::all();
        return view('tickets.create', compact('categories'));
    }
    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul'=>'required|string|max:255',
            'deskripsi'=>'required|string',
            'category_id'=>'required|exists:categories,id',
            'prioritas'=>'required|in:rendah,sedang,tinggi',
            'lampiran'=>'nullable|file|max:5120|mimes:jpg,jpeg,png,pdf,doc,docx',
        ]);
        $validated['user_id'] = auth()->id();
        $validated['status'] = 'baru';
        if ($request->hasFile('lampiran')) {
            $validated['lampiran'] = $request->file('lampiran')->store('lampiran', 'local');
        }
        Ticket::create($validated);
        return redirect()->route('tickets.index')->with('success','Ticket berhasil dibuat!');
    }
    public function show(Ticket $ticket){ return view('tickets.show', compact('ticket')); }
    public function edit(Ticket $ticket)
    {
        $categories = Category::all();
        return view('tickets.edit', compact('ticket','categories'));
    }
    public function update(Request $request, Ticket $ticket)
    {
        $validated = $request->validate([
            'judul'=>'required|string|max:255',
            'deskripsi'=>'required|string',
            'category_id'=>'required|exists:categories,id',
            'prioritas'=>'required|in:rendah,sedang,tinggi',
            'status'=>'required|in:baru,diproses,selesai,ditutup',
            'lampiran'=>'nullable|file|max:5120|mimes:jpg,jpeg,png,pdf,doc,docx',
        ]);
        if ($request->hasFile('lampiran')) {
            if ($ticket->lampiran) Storage::disk('local')->delete($ticket->lampiran);
            $validated['lampiran'] = $request->file('lampiran')->store('lampiran', 'local');
        }
        $ticket->update($validated);
        return redirect()->route('tickets.index')->with('success','Ticket berhasil diupdate!');
    }
    public function destroy(Ticket $ticket)
    {
        // FIX BUG: Hanya pemilik atau admin yang boleh hapus
        if (auth()->id() !== $ticket->user_id && auth()->user()->role !== 'admin') {
            abort(403, 'Tidak diizinkan menghapus tiket orang lain');
        }
        if ($ticket->lampiran) Storage::disk('local')->delete($ticket->lampiran);
        $ticket->delete();
        return redirect()->route('tickets.index')->with('success','Ticket berhasil dihapus!');
    }
    public function download(Ticket $ticket)
    {
        // Hanya pemilik atau admin yang boleh download
        if (auth()->id() !== $ticket->user_id && auth()->user()->role !== 'admin') {
            abort(403, 'Tidak diizinkan');
        }
        if (!$ticket->lampiran || !Storage::disk('local')->exists($ticket->lampiran)) {
            return back()->with('error','File tidak ditemukan!');
        }
        return Storage::disk('local')->download($ticket->lampiran);
    }
}