<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use App\Models\Comment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CommentController extends Controller
{
    /**
     * Store a newly created comment in storage.
     */
    public function store(Request $request, Ticket $ticket)
    {
        $user = Auth::user();

        // Check authorization: user must be ticket owner or admin
        if (!$user->is_admin && $ticket->user_id !== $user->id) {
            abort(403, 'Anda tidak berhak menambah komentar pada laporan ini');
        }

        $validated = $request->validate([
            'message' => 'required|string',
        ]);

        Comment::create([
            'ticket_id' => $ticket->id,
            'user_id' => $user->id,
            'message' => $validated['message'],
        ]);

        return redirect()->route('tickets.show', $ticket)->with('success', 'Komentar berhasil ditambahkan!');
    }

    /**
     * Delete a comment.
     */
    public function destroy(Comment $comment)
    {
        $user = Auth::user();

        // Only comment author or admin can delete
        if ($comment->user_id !== $user->id && !$user->is_admin) {
            abort(403, 'Anda tidak berhak menghapus komentar ini');
        }

        $ticketId = $comment->ticket_id;
        $comment->delete();

        return redirect()->route('tickets.show', $ticketId)->with('success', 'Komentar berhasil dihapus!');
    }
}
