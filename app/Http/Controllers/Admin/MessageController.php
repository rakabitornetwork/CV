<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Message;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class MessageController extends Controller
{
    /**
     * List incoming contact messages.
     */
    public function index(): View
    {
        return view('admin.messages.index', [
            'messages' => Message::query()->latest()->paginate(15),
        ]);
    }

    /**
     * Show a message and mark it as read.
     */
    public function show(Message $message): View
    {
        if (! $message->is_read) {
            $message->update(['is_read' => true]);
        }

        return view('admin.messages.show', ['message' => $message]);
    }

    /**
     * Toggle the read status of a message.
     */
    public function toggle(Message $message): RedirectResponse
    {
        $message->update(['is_read' => ! $message->is_read]);

        return back()->with('success', $message->is_read ? 'Pesan ditandai sudah dibaca.' : 'Pesan ditandai belum dibaca.');
    }

    /**
     * Delete a message.
     */
    public function destroy(Message $message): RedirectResponse
    {
        $message->delete();

        return to_route('admin.messages.index')->with('success', 'Pesan berhasil dihapus.');
    }
}
