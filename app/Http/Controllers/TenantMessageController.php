<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Messages;
use App\Models\lease;
use Illuminate\Support\Facades\Auth;

class TenantMessageController extends Controller
{
    public function index()
    {
        $userId = auth()->id();

        // Pata landlord wa tenant
        $lease = Lease::where('tenant_id', $userId)->first();
        $landlordId = $lease->landlord_id ?? null;

        // Retrieve all messages between tenant and landlord
        $messages = Messages::where(function($q) use ($userId, $landlordId) {
            $q->where('sender_id', $userId)
              ->where('receiver_id', $landlordId);
        })->orWhere(function($q) use ($userId, $landlordId) {
            $q->where('sender_id', $landlordId)
              ->where('receiver_id', $userId);
        })->orderBy('created_at', 'asc')
          ->get();

        return view('tenant.messages.index', compact('messages', 'landlordId'));
    }

    public function send(Request $request)
    {
        $request->validate([
            'receiver_id' => 'required|exists:users,id',
            'body' => 'required|string',
        ]);

        Messages::create([
            'sender_id' => Auth::id(),
            //'ticket_id' => 1,
            'receiver_id' => $request->receiver_id,
            'body' => $request->body,
        ]);

        return back();
    }
}
