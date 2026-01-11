<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

class TicketController extends Controller
{
    /**
     * Display a listing of tickets.
     */
    public function index()
    {
        $user = Auth::user();

        if ($user->is_admin) {
            $tickets = Ticket::with('user', 'category')->latest()->paginate(10);
        } else {
            $tickets = Ticket::where('user_id', $user->id)
                ->with('user', 'category')
                ->latest()
                ->paginate(10);
        }

        return view('tickets.index', compact('tickets'));
    }

    /**
     * Show the form for creating a new ticket.
     */
    public function create()
    {
        $categories = Category::all();
        return view('tickets.create', compact('categories'));
    }

    /**
     * Store a newly created ticket in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'location' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ], [
            'image.max' => 'Ukuran file maksimal 2 MB',
            'image.mimes' => 'Format file harus jpg atau png',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('tickets', 'public');
        }

        Ticket::create([
            'user_id' => Auth::id(),
            'category_id' => $validated['category_id'],
            'title' => $validated['title'],
            'description' => $validated['description'],
            'location' => $validated['location'],
            'image_path' => $imagePath,
            'status' => 'pending',
        ]);

        return redirect()->route('tickets.index')->with('success', 'Laporan berhasil dibuat!');
    }

    /**
     * Display the specified ticket.
     */
    public function show(Ticket $ticket)
    {
        $user = Auth::user();

        // Check authorization
        if (!$user->is_admin && $ticket->user_id !== $user->id) {
            abort(403, 'Anda tidak berhak mengakses laporan ini');
        }

        $ticket->load('user', 'category', 'comments.user');
        return view('tickets.show', compact('ticket'));
    }

    /**
     * Show the form for editing a ticket's status.
     */
    public function edit(Ticket $ticket)
    {
        $user = Auth::user();

        // Only admin can edit tickets
        if (!$user->is_admin) {
            abort(403, 'Hanya admin yang dapat mengubah status laporan');
        }

        return view('tickets.edit', compact('ticket'));
    }

    /**
     * Update the ticket's status in storage.
     */
    public function update(Request $request, Ticket $ticket)
    {
        $user = Auth::user();

        // Only admin can update tickets
        if (!$user->is_admin) {
            abort(403, 'Hanya admin yang dapat mengubah status laporan');
        }

        $validated = $request->validate([
            'status' => 'required|in:pending,in_progress,resolved',
        ]);

        $ticket->update(['status' => $validated['status']]);

        return redirect()->route('tickets.show', $ticket)->with('success', 'Status laporan berhasil diubah!');
    }

    /**
     * Delete is not allowed - status should be changed instead.
     */
    public function destroy(Ticket $ticket)
    {
        abort(403, 'Laporan tidak boleh dihapus. Ubah status laporan menjadi Resolved sebaliknya.');
    }
}
