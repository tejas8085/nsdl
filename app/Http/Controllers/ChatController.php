<?php
namespace App\Http\Controllers;

use App\Models\ChatMessage;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class ChatController extends Controller
{
    public function index()
    {
        $users = User::all();
        return view('admin.live_chat.index', compact('users'));
    }

    public function fetchMessages($receiverId)
    {
        $messages = ChatMessage::where(function($q) use ($receiverId) {
            $q->where('sender_id', auth()->id())
              ->where('receiver_id', $receiverId);
        })->orWhere(function($q) use ($receiverId) {
            $q->where('sender_id', $receiverId)
              ->where('receiver_id', auth()->id());
        })->orderBy('created_at')->get();

        return response()->json($messages);
    }

    public function sendMessage(Request $request)
    {
        $message = ChatMessage::create([
            'sender_id' => auth()->id(),
            'receiver_id' => $request->receiver_id,
            'message' => $request->message,
        ]);

        // Send WhatsApp notification
        $whatsappUrl = config('services.whatsapp.url');
        $whatsappToken = config('services.whatsapp.token');

        Http::withToken($whatsappToken)->post("$whatsappUrl/messages", [
            'to' => $message->receiver->phone, // assuming you have phone column
            'text' => [
                'body' => "You’ve received a new message from " . auth()->user()->name . ": " . $message->message,
            ]
        ]);

        // Broadcast (for live update)
        broadcast(new \App\Events\NewChatMessage($message))->toOthers();

        return response()->json($message);
    }
}
