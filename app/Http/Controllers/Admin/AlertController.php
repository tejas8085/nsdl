<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Alert;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use App\Models\User;


class AlertController extends Controller
{
    public function index()
    {
        $alerts = Alert::orderByDesc('created_at')->get();
        return view('admin.alerts.index', compact('alerts'));
    }
public function store(Request $request)
{
    $validated = $request->validate([
        'title' => 'required|string|max:255',
        'description' => 'nullable|string',
        'target_roles' => 'required|array',
        'type' => 'required|array',
        'status' => 'required|in:active,inactive',
        'start_time' => 'nullable|date',
        'end_time' => 'nullable|date|after_or_equal:start_time',
    ]);

    $alert = Alert::create($validated);

    // ✅ Fetch users with target roles
    $users = User::whereIn('role', $alert->target_roles)->get();

    // ✅ WhatsApp & Email API config
    $whatsappUrl = config('services.whatsapp.url');
    $whatsappToken = config('services.whatsapp.token');

    foreach ($users as $user) {
        $message = "*{$alert->title}*\n\n{$alert->description}\n\n"
         . "Visit: https://www.mytpipay.com";

        // --- WhatsApp Notification ---
        if (in_array('whatsapp', $alert->type) && $user->phone && $whatsappUrl && $whatsappToken) {
            $phone = strlen($user->phone) === 10 ? '91' . $user->phone : $user->phone;

            try {
                $response = Http::timeout(10)->post($whatsappUrl, [
                    'api_token' => $whatsappToken,
                    'mobile'    => $phone,
                    'message'   => $message,
                    'image'     => 'https://i.ibb.co/DPZzVdFB/tpipay-nsdl-logo.jpg',
                ]);

                Log::info('Alert WhatsApp message sent', [
                    'phone' => $phone,
                    'response_status' => $response->status(),
                    'response_body' => $response->body(),
                ]);
            } catch (\Exception $e) {
                Log::error('WhatsApp Alert API error', [
                    'message' => $e->getMessage(),
                    'phone'   => $phone,
                ]);
            }
        }

        // --- Email Notification ---
        if (in_array('email', $alert->type) && $user->email) {
            try {
                Mail::send('emails.alert_notification', [
                    'user'  => $user,
                    'alert' => $alert,
                ], function ($mail) use ($user, $alert) {
                    $mail->to($user->email)
                         ->subject("📢 New Alert: {$alert->title}");
                });
            } catch (\Exception $e) {
                Log::error('Alert email sending error: ' . $e->getMessage());
            }
        }
    }

    return redirect()
        ->route('admin.alerts.index')
        ->with('success', 'Alert created and notifications sent successfully.');
}


public function update(Request $request, Alert $alert)
{
    $validated = $request->validate([
        'title' => 'required|string|max:255',
        'description' => 'nullable|string',
        'target_roles' => 'required|array',
        'type' => 'required|array',
        'status' => 'required|in:active,inactive',
        'start_time' => 'nullable|date',
        'end_time' => 'nullable|date|after_or_equal:start_time',
    ]);

    // Ensure type and target_roles are stored as JSON
    $validated['target_roles'] = array_values($validated['target_roles']);
    $validated['type'] = array_values($validated['type']);

    $alert->update($validated);

    return redirect()->route('admin.alerts.index')->with('success', 'Alert updated successfully.');
}


public function create()
{
    // Optional: redirect to index or show modal
    return redirect()->route('admin.alerts.create');
}

    public function edit(Alert $alert)
    {
        return view('admin.alerts.edit', compact('alert'));
    }

    

    public function destroy(Alert $alert)
    {
        $alert->delete();
        return redirect()->route('admin.alerts.index')->with('success', 'Alert deleted successfully.');
    }

    public function toggleStatus(Alert $alert)
    {
        $alert->status = $alert->status === 'active' ? 'inactive' : 'active';
        $alert->save();

        return response()->json([
            'success' => true,
            'new_status' => $alert->status,
        ]);
    }
}
