<?php

namespace App\Http\Controllers;

use App\Models\EnduserNotes;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class EnduserNoteController extends Controller
{
    /**
     * Display all notes (for admin view)
     */
    public function index()
{
    $user = auth()->user();

    if ($user->role === 'superadmin') {
        // Superadmin sees all notes
        $notes = EnduserNotes::with(['enduser', 'creator'])
            ->orderBy('created_at', 'desc')
            ->get();
    } else {
        // Other users see only their own notes
        $notes = EnduserNotes::with(['enduser', 'creator'])
            ->where('created_by', $user->id)
            ->orderBy('created_at', 'desc')
            ->get();
    }

    return view('admin.enduser.mynotes', compact('notes'));
}


    /**
     * Show form to create a new note
     */
    public function create()
    {
        // Fetch all Endusers & Resellers with phone numbers
        $users = User::whereIn('role', ['enduser', 'reseller'])
            ->select('id', 'name', 'phone as mobile', 'role') // ✅ FIXED HERE
            ->orderBy('name')
            ->get();

        return view('admin.enduser.create', compact('users'));
    }
    
    
 public function store(Request $request)
{
    $request->validate([
        'enduser_id'  => 'required|exists:users,id',
        'subject'     => 'required|string|max:255',
        'description' => 'required|string',
    ]);

    // --- Create Note ---
    $note = EnduserNotes::create([
        'enduser_id'  => $request->enduser_id,
        'subject'     => $request->subject,
        'description' => $request->description,
        'created_by'  => auth()->id(), // important: tracks who created the note
    ]);

    $user = $note->enduser;

    // --- WhatsApp Notification ---
    $whatsappUrl   = config('services.whatsapp.url');
    $whatsappToken = config('services.whatsapp.token');

    if ($user->phone && $whatsappUrl && $whatsappToken) {
        $phone = strlen($user->phone) === 10 ? '91'.$user->phone : $user->phone;

        $whatsAppMessage = "Dear {$user->name},\n\n"
            . "As discussed earlier, we request you to please review the following:\n\n"
            . "*Subject:* {$note->subject}\n"
            . "*Details:* {$note->description}\n\n"
            . "For any assistance, please reach out to us.\n\n"
            . "Support:\n📧 support@tpipay.ai\n📞 +91 9040888400\n🌐 https://nsdl.tpipay.ai/";

        $imageUrl = "https://i.ibb.co/DPZzVdFB/tpipay-nsdl-logo.jpg";

        try {
            $response = \Illuminate\Support\Facades\Http::timeout(10)->post($whatsappUrl, [
                'api_token' => $whatsappToken,
                'mobile'    => $phone,
                'message'   => $whatsAppMessage,
                'image'     => $imageUrl,
            ]);

            \Illuminate\Support\Facades\Log::info('WhatsApp Note Notification Sent', [
                'phone' => $phone,
                'message' => $whatsAppMessage,
                'response_status' => $response->status(),
                'response_body' => $response->body(),
            ]);
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('WhatsApp API Error (Note)', [
                'message' => $e->getMessage(),
                'phone' => $phone,
                'content' => $whatsAppMessage,
            ]);
        }
    }

    // --- Email Notification ---
    if ($user->email) {
        try {
            $emailContent = view('emails.note_created', [
                'user' => $user,
                'subject' => $note->subject,
                'description' => $note->description,
            ])->render();

            \Illuminate\Support\Facades\Mail::html($emailContent, function ($mail) use ($user) {
                $mail->to($user->email)
                     ->subject('Request Regarding Your Account');
            });
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Email sending error (Note): '.$e->getMessage());
        }
    }

    // --- Redirect Back ---
    return redirect()
        ->route('admin.enduser.mynotes')
        ->with('success', 'Note created and notifications sent successfully!');
}

}
