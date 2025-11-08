<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Ticket;

class TicketController extends Controller
{
    public function create()
    {
        return view('tickets.create');
    }

    public function store(Request $request)
{
    $request->validate([
        'subject' => 'required|string|max:255',
        'message' => 'required|string',
    ]);

    Ticket::create([
        'user_id' => auth()->id(),
        'subject' => $request->subject,
        'message' => $request->message,   // ✅ corrected here
        'status'  => 'open',
    ]);

    return redirect()
        ->route('enduser.dashboard')
        ->with('success', '✅ Ticket raised successfully!');
}
public function show($id)
    {
        $ticket = Ticket::findOrFail($id);
        return view('tickets.show', compact('ticket'));
    }
}
