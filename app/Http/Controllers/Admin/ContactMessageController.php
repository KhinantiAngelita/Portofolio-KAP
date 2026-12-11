<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use Illuminate\Http\Request;

class ContactMessageController extends Controller
{
    public function index(Request $request)
    {
        $query = ContactMessage::latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        } else {
            $query->where('status', '!=', 'archived');
        }

        $messages  = $query->paginate(15)->withQueryString();
        $unreadCount = ContactMessage::unread()->count();

        return view('admin.messages.index', compact('messages', 'unreadCount'));
    }

    public function show(ContactMessage $message)
    {
        // Auto-mark as read when opened
        if ($message->status === 'unread') {
            $message->update([
                'status'  => 'read',
                'read_at' => now(),
            ]);
        }

        return response()->json([
            'id'         => $message->id,
            'name'       => $message->name,
            'email'      => $message->email,
            'service'    => $message->service,
            'budget'     => $message->budget,
            'message'    => $message->message,
            'status'     => $message->status,
            'reply_note' => $message->reply_note,
            'created_at' => $message->created_at->format('d M Y, H:i'),
        ]);
    }

    public function updateStatus(Request $request, ContactMessage $message)
    {
        $request->validate([
            'status' => ['required', 'in:unread,read,replied,archived'],
        ]);

        $message->update(['status' => $request->status]);

        return back()->with('success', 'Message status updated.');
    }

    public function saveNote(Request $request, ContactMessage $message)
    {
        $request->validate([
            'reply_note' => ['nullable', 'string', 'max:2000'],
        ]);

        $message->update(['reply_note' => $request->reply_note]);

        if ($request->expectsJson()) {
            return response()->json(['ok' => true, 'reply_note' => $message->reply_note]);
        }

        return back()->with('success', 'Note saved.');
    }

    public function destroy(ContactMessage $message)
    {
        $message->delete();
        return back()->with('success', 'Message deleted.');
    }

    public function bulkAction(Request $request)
    {
        $request->validate([
            'action' => ['required', 'in:read,archived,delete'],
            'ids'    => ['required', 'array'],
            'ids.*'  => ['integer'],
        ]);

        $messages = ContactMessage::whereIn('id', $request->ids);

        match ($request->action) {
            'read'     => $messages->update(['status' => 'read', 'read_at' => now()]),
            'archived' => $messages->update(['status' => 'archived']),
            'delete'   => $messages->delete(),
        };

        return back()->with('success', 'Bulk action applied.');
    }
}