<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\SupportTicket;
use App\Models\Messages;
use Illuminate\Support\Facades\Auth;

class SupportController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show all tickets
     */
    public function index(Request $request)
    {
        $query = SupportTicket::with('user');

        // Search by query
        if ($request->q) {
            $query->where('subject', 'like', '%' . $request->q . '%')
                  ->orWhere('message', 'like', '%' . $request->q . '%');
        }

        // Filter by date range
        if ($request->from) {
            $query->whereDate('created_at', '>=', $request->from);
        }
        if ($request->to) {
            $query->whereDate('created_at', '<=', $request->to);
        }

        $tickets = $query->orderBy('created_at', 'desc')->paginate(10);

        return view('admin.support.index', compact('tickets'));
    }

    /**
     * Show single ticket with replies
     */
    public function show($id)
    {
        $ticket = SupportTicket::with('user')->findOrFail($id);

        $messages = Messages::where('ticket_id', $ticket->id)
            ->with('sender')      // message sender
            ->orderBy('created_at', 'asc')
            ->get();

        return view('admin.support.show', compact('ticket', 'messages'));
    }

    /**
     * Store a new ticket
     */
    public function store(Request $request)
    {
        $request->validate([
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
        ]);

        SupportTicket::create([
            'tenant_id' => null,
            'user_id'   => Auth::id(),
            'subject'   => $request->subject,
            'message'   => $request->message,
            'status'    => 'open',
        ]);

        return redirect()->route('admin.support.index')->with('success', 'Ticket created successfully.');
    }

    /**
     * Update ticket (edit subject, message, status)
     */
    public function update(Request $request, $id)
    {
        $ticket = SupportTicket::findOrFail($id);

        $request->validate([
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
            'status'  => 'required|in:open,pending,closed',
        ]);

        $ticket->update([
            'subject' => $request->subject,
            'message' => $request->message,
            'status'  => $request->status,
        ]);

        return redirect()->route('admin.support.show', $id)->with('success', 'Ticket updated successfully.');
    }

    /**
     * Close ticket
     */
    public function close($id)
    {
        $ticket = SupportTicket::findOrFail($id);
        $ticket->update(['status' => 'closed']);

        return redirect()->route('admin.support.index')->with('success', 'Ticket closed successfully.');
    }

    /**
     * Add reply to ticket
     */
    public function reply(Request $request, $id)
    {
        $ticket = SupportTicket::findOrFail($id);

        $request->validate([
            'message' => 'required|string',
        ]);

        // Create reply message
        Messages::create([
            'ticket_id'   => $ticket->id,
            'subject'     => $ticket->subject,
            'sender_id'   => Auth::id(),
            'receiver_id' => $ticket->user_id,   // admin -> user
            'body'        => $request->message,
            'read'        => 0,
        ]);

        // Update ticket status
        if ($ticket->status != 'closed') {
            $ticket->update(['status' => 'pending']);
        }

        return redirect()->route('admin.support.show', $id)->with('success', 'Reply added successfully.');
    }
}
